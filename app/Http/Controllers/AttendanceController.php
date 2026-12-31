<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $branchId = $request->filled('branch_id') ? (int) $request->input('branch_id') : null;

        $empQuery = Employee::with(['branch', 'department', 'defaultShift'])
            ->whereIn('status', ['active', 'probation'])
            ->orderBy('employee_code');
        if ($branchId) {
            $empQuery->where('branch_id', $branchId);
        }
        $employees = $empQuery->get();

        $attendances = Attendance::with('shift')
            ->whereDate('work_date', $date)
            ->get()
            ->keyBy('employee_id');

        $shifts = Shift::where('is_active', true)->orderByDesc('is_default')->orderBy('start_time')->get();

        return view('attendances.index', [
            'date' => $date,
            'employees' => $employees,
            'attendances' => $attendances,
            'branches' => Branch::where('is_active', true)->orderBy('name_en')->get(),
            'shifts' => $shifts,
            'selectedBranchId' => $branchId,
        ]);
    }

    public function bulkSave(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'work_date' => ['required', 'date'],
            'rows' => ['required', 'array'],
        ]);

        $date = $validated['work_date'];
        $autoCalc = $request->boolean('auto_calc_late', true);
        $shiftsMap = Shift::all()->keyBy('id');

        foreach ($validated['rows'] as $employeeId => $row) {
            $status = $row['status'] ?? 'present';
            $shiftId = !empty($row['shift_id']) ? (int) $row['shift_id'] : null;
            $shift = $shiftId ? $shiftsMap->get($shiftId) : null;
            $checkIn = !empty($row['check_in']) ? $row['check_in'] : null;
            $checkOut = !empty($row['check_out']) ? $row['check_out'] : null;
            $lateMinutes = (int) ($row['late_minutes'] ?? 0);
            $tag = null;

            if (in_array($status, ['present', 'late'], true) && $checkIn) {
                if ($autoCalc && $shift) {
                    $calc = $shift->calculatePunctuality($checkIn);
                    $status = $calc['status'];
                    $lateMinutes = $calc['late_minutes'];
                    $tag = $calc['check_in_tag'];
                } else {
                    $tag = ($lateMinutes > 0 || $status === 'late') ? 'late' : ($checkIn <= '07:50' ? 'early' : 'good');
                }
            }

            $existing = Attendance::where('employee_id', (int) $employeeId)
                ->whereDate('work_date', $date)
                ->first();

            $payload = [
                'employee_id' => (int) $employeeId,
                'work_date' => $date,
                'shift_id' => $shiftId,
                'is_scheduled' => isset($row['is_scheduled']),
                'status' => $status,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'check_in_tag' => $tag,
                'late_minutes' => $lateMinutes,
                'early_departure_unauthorized' => isset($row['early_departure_unauthorized']),
                'report_submitted' => isset($row['report_submitted']),
                'tasks_completed' => (int) ($row['tasks_completed'] ?? 0),
                'achieved_daily_kpi' => isset($row['achieved_daily_kpi']),
                'notes' => $row['notes'] ?? null,
                'recorded_by' => Auth::id(),
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                Attendance::create($payload);
            }
        }

        return redirect()
            ->route('attendances.index', ['date' => $date])
            ->with('success', 'Attendance & shift-based late calculations saved! Dashboard updated automatically.');
    }

    public function applyShift(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'work_date' => ['required', 'date'],
            'shift_id' => ['required', 'exists:shifts,id'],
            'branch_id' => ['nullable', 'exists:branches,id'],
        ]);

        $shift = Shift::findOrFail((int) $validated['shift_id']);
        $date = $validated['work_date'];

        $empQuery = Employee::whereIn('status', ['active', 'probation']);
        if (!empty($validated['branch_id'])) {
            $empQuery->where('branch_id', (int) $validated['branch_id']);
        }
        $employees = $empQuery->get();

        foreach ($employees as $emp) {
            $att = Attendance::where('employee_id', $emp->id)->whereDate('work_date', $date)->first();
            if (!$att) {
                Attendance::create([
                    'employee_id' => $emp->id,
                    'work_date' => $date,
                    'shift_id' => $shift->id,
                    'is_scheduled' => $emp->is_scheduled_default,
                    'status' => 'present',
                    'check_in' => $shift->start_time,
                    'check_in_tag' => 'good',
                    'late_minutes' => 0,
                    'recorded_by' => Auth::id(),
                ]);
            } else {
                $updates = ['shift_id' => $shift->id];
                if ($att->check_in && in_array($att->status, ['present', 'late'], true)) {
                    $calc = $shift->calculatePunctuality($att->check_in);
                    $updates['status'] = $calc['status'];
                    $updates['late_minutes'] = $calc['late_minutes'];
                    $updates['check_in_tag'] = $calc['check_in_tag'];
                }
                $att->update($updates);
            }
        }

        return redirect()
            ->route('attendances.index', ['date' => $date, 'branch_id' => $validated['branch_id'] ?? null])
            ->with('success', "Switched all staff on {$date} to \"{$shift->name_en}\" ({$shift->displayHours()}) & recalculated late minutes!");
    }

    public function quickMarkAllPresent(Request $request): RedirectResponse
    {
        $date = $request->input('work_date', Carbon::today()->toDateString());
        $defaultShift = Shift::defaultShift();
        $employees = Employee::whereIn('status', ['active', 'probation'])->where('is_scheduled_default', true)->get();

        foreach ($employees as $emp) {
            $exists = Attendance::where('employee_id', $emp->id)->whereDate('work_date', $date)->exists();
            if (!$exists) {
                $shift = $emp->defaultShift ?: $defaultShift;
                Attendance::create([
                    'employee_id' => $emp->id,
                    'work_date' => $date,
                    'shift_id' => $shift?->id,
                    'is_scheduled' => true,
                    'status' => 'present',
                    'check_in' => $shift?->start_time ?? $emp->shift_start ?? '08:00',
                    'check_in_tag' => 'good',
                    'late_minutes' => 0,
                    'tasks_completed' => 0,
                    'achieved_daily_kpi' => false,
                    'report_submitted' => false,
                    'recorded_by' => Auth::id(),
                ]);
            }
        }

        return redirect()
            ->route('attendances.index', ['date' => $date])
            ->with('success', 'Initialized missing attendance rows as Present.');
    }
}
