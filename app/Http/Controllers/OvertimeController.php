<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Overtime;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OvertimeController extends Controller
{
    public function index(Request $request): View
    {
        $query = Overtime::with(['employee.department', 'approver'])
            ->orderByDesc('ot_date')
            ->orderByDesc('id');

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return view('overtimes.index', [
            'overtimes' => $query->paginate(20)->withQueryString(),
            'employees' => Employee::whereIn('status', ['active', 'probation'])->orderBy('full_name')->get(),
            'pendingCount' => Overtime::where('status', 'pending')->count(),
            'approvedHoursMonth' => Overtime::where('status', 'approved')
                ->where('ot_date', 'like', date('Y-m') . '%')
                ->sum('hours'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'ot_date' => ['required', 'date'],
            'start_time' => ['required', 'string', 'max:10'],
            'end_time' => ['required', 'string', 'max:10'],
            'ot_type' => ['required', 'in:normal_1_5,night_2_0,holiday_2_0'],
            'reason' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $start = Carbon::createFromFormat('H:i', substr($validated['start_time'], 0, 5));
        $end = Carbon::createFromFormat('H:i', substr($validated['end_time'], 0, 5));
        $minutes = $start->diffInMinutes($end, false);
        if ($minutes <= 0) {
            $minutes += 24 * 60; // overnight OT
        }
        $hours = round($minutes / 60, 2);

        $multiplier = match ($validated['ot_type']) {
            'night_2_0', 'holiday_2_0' => 2.00,
            default => 1.50,
        };

        Overtime::create([
            'employee_id' => $validated['employee_id'],
            'ot_date' => $validated['ot_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'hours' => $hours,
            'ot_type' => $validated['ot_type'],
            'multiplier' => $multiplier,
            'reason' => $validated['reason'] ?? null,
            'status' => $validated['status'],
            'approved_by' => $validated['status'] === 'approved' ? Auth::id() : null,
        ]);

        return back()->with('success', "Overtime ({$hours} hrs) saved!");
    }

    public function updateStatus(Request $request, Overtime $overtime): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $overtime->update([
            'status' => $validated['status'],
            'approved_by' => $validated['status'] === 'approved' ? Auth::id() : null,
        ]);

        return back()->with('success', 'Overtime status updated.');
    }

    public function destroy(Overtime $overtime): RedirectResponse
    {
        $overtime->delete();

        return back()->with('success', 'Overtime record deleted.');
    }
}
