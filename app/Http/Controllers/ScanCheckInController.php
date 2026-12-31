<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Branch;
use App\Models\CompanySetting;
use App\Models\Employee;
use App\Models\Shift;
use Carbon\Carbon;
use chillerlan\QRCode\QRCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ScanCheckInController extends Controller
{
    /**
     * Public / Staff-friendly Scan Check-In & Check-Out Kiosk Station.
     */
    public function index(Request $request): View
    {
        $today = Carbon::today()->toDateString();
        $company = CompanySetting::current();
        $shifts = Shift::where('is_active', true)->orderByDesc('is_default')->orderBy('start_time')->get();
        $selectedShiftId = $request->filled('shift_id') ? (int) $request->input('shift_id') : Shift::defaultShift()?->id;

        $todayAttendances = Attendance::with(['employee.department', 'shift'])
            ->whereDate('work_date', $today)
            ->get();

        $recentScans = $todayAttendances
            ->whereNotNull('check_in')
            ->sortByDesc('updated_at')
            ->take(20)
            ->values();

        $totalActive = Employee::whereIn('status', ['active', 'probation'])->count();
        $kioskStats = [
            'total_active' => $totalActive,
            'checked_in' => $todayAttendances->whereIn('status', ['present', 'late'])->count(),
            'on_time' => $todayAttendances->where('status', 'present')->where('late_minutes', 0)->count(),
            'late' => $todayAttendances->filter(fn ($a) => $a->status === 'late' || $a->late_minutes > 0)->count(),
            'checked_out' => $todayAttendances->whereNotNull('check_out')->count(),
        ];

        $qr = new QRCode();
        $kioskUrl = url('/scan' . ($selectedShiftId ? '?shift_id=' . $selectedShiftId : ''));
        $kioskQrSvg = $qr->render($kioskUrl);

        $employees = Employee::whereIn('status', ['active', 'probation'])
            ->orderBy('employee_code')
            ->get(['id', 'employee_code', 'full_name', 'full_name_km', 'position']);

        return view('scan.index', [
            'company' => $company,
            'today' => $today,
            'shifts' => $shifts,
            'selectedShiftId' => $selectedShiftId,
            'recentScans' => $recentScans,
            'kioskStats' => $kioskStats,
            'kioskQrSvg' => $kioskQrSvg,
            'kioskUrl' => $kioskUrl,
            'employees' => $employees,
        ]);
    }

    /**
     * Handle QR / Barcode / Employee Code Check-In or Check-Out.
     */
    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_code' => ['required', 'string', 'max:60'],
            'mode' => ['nullable', 'in:auto,check_in,check_out'],
            'shift_id' => ['nullable', 'exists:shifts,id'],
            'method' => ['nullable', 'in:qr_scan,kiosk_code,mobile_qr'],
        ]);

        $code = strtoupper(trim($validated['employee_code']));
        // Allow scanning either bare code (EMP-001) or prefixed code (HR:EMP-001)
        if (str_starts_with($code, 'HR:')) {
            $code = substr($code, 3);
        }

        $employee = Employee::with(['department', 'branch', 'defaultShift'])
            ->whereRaw('UPPER(employee_code) = ?', [$code])
            ->first();

        if (!$employee) {
            return back()->with('scan_error', "Employee code \"{$code}\" not found! / រកមិនឃើញអត្តលេខបុគ្គលិកនេះទេ។");
        }

        $now = Carbon::now('Asia/Phnom_Penh');
        $today = $now->toDateString();
        $timeNow = $now->format('H:i');

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('work_date', $today)
            ->first();

        // Determine active shift: explicit kiosk selection -> existing row shift -> employee default -> company default
        $shift = null;
        if (!empty($validated['shift_id'])) {
            $shift = Shift::find((int) $validated['shift_id']);
        } elseif ($attendance?->shift_id) {
            $shift = Shift::find($attendance->shift_id);
        } elseif ($employee->defaultShift) {
            $shift = $employee->defaultShift;
        } else {
            $shift = Shift::defaultShift();
        }

        $mode = $validated['mode'] ?? 'auto';
        $method = $validated['method'] ?? 'kiosk_code';

        $isCheckOut = $mode === 'check_out'
            || ($mode === 'auto' && $attendance && $attendance->check_in && !$attendance->check_out);

        if ($isCheckOut && $attendance) {
            $earlyOut = false;
            if ($shift && !$shift->is_flexible && $shift->end_time) {
                $shiftEnd = Carbon::createFromFormat('H:i', substr($shift->end_time, 0, 5));
                $actualOut = Carbon::createFromFormat('H:i', $timeNow);
                // Mark early departure if leaving > 15 min before shift end
                if ($actualOut->diffInMinutes($shiftEnd, false) > 15) {
                    $earlyOut = true;
                }
            }

            $attendance->update([
                'check_out' => $timeNow,
                'early_departure_unauthorized' => $earlyOut,
                'check_in_method' => $attendance->check_in_method ?: $method,
            ]);

            $msg = "CHECKED OUT at {$timeNow}" . ($earlyOut ? ' (Early departure noted)' : ' (Thank you!)');
            return back()->with('scan_result', [
                'type' => 'out',
                'employee' => $employee->full_name,
                'code' => $employee->employee_code,
                'time' => $timeNow,
                'shift' => $shift ? $shift->name_en . ' (' . $shift->displayHours() . ')' : 'Flexible',
                'tag' => $earlyOut ? 'early_out' : 'good',
                'message' => $msg,
            ]);
        }

        // Check-In flow with automatic Shift-based Late Calculation!
        $calc = $shift ? $shift->calculatePunctuality($timeNow) : [
            'status' => 'present',
            'late_minutes' => 0,
            'check_in_tag' => 'good',
        ];

        $payload = [
            'employee_id' => $employee->id,
            'work_date' => $today,
            'shift_id' => $shift?->id,
            'is_scheduled' => true,
            'status' => $calc['status'],
            'check_in' => $timeNow,
            'check_in_tag' => $calc['check_in_tag'],
            'check_in_method' => $method,
            'late_minutes' => $calc['late_minutes'],
            'recorded_by' => Auth::id(),
        ];

        if ($attendance) {
            $attendance->update($payload);
        } else {
            Attendance::create($payload);
        }

        $tagText = match ($calc['check_in_tag']) {
            'early' => 'Early / មកមុនម៉ោង',
            'late' => "Late {$calc['late_minutes']} min / មកយឺត {$calc['late_minutes']} នាទី",
            default => 'On Time / ទាន់ម៉ោង',
        };

        return back()->with('scan_result', [
            'type' => 'in',
            'employee' => $employee->full_name,
            'code' => $employee->employee_code,
            'time' => $timeNow,
            'shift' => $shift ? $shift->name_en . ' (' . $shift->displayHours() . ')' : 'Flexible',
            'tag' => $calc['check_in_tag'],
            'message' => "CHECKED IN at {$timeNow} — {$tagText}",
        ]);
    }

    /**
     * Printable QR ID Badges for all active employees.
     */
    public function badges(Request $request): View
    {
        $branchId = $request->filled('branch_id') ? (int) $request->input('branch_id') : null;
        $query = Employee::with(['branch', 'department', 'defaultShift'])
            ->whereIn('status', ['active', 'probation'])
            ->orderBy('employee_code');
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $employees = $query->get();
        $qr = new QRCode();
        $qrImages = [];
        foreach ($employees as $emp) {
            $qrImages[$emp->id] = $qr->render('HR:' . $emp->employee_code);
        }

        return view('employees.badges', [
            'company' => CompanySetting::current(),
            'employees' => $employees,
            'qrImages' => $qrImages,
            'branches' => Branch::where('is_active', true)->orderBy('name_en')->get(),
            'selectedBranchId' => $branchId,
        ]);
    }
}
