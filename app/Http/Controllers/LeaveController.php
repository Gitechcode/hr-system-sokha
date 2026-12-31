<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LeaveController extends Controller
{
    public function index(Request $request): View
    {
        $query = LeaveRequest::with(['employee.department', 'leaveType', 'processor'])
            ->orderByDesc('start_date')
            ->orderByDesc('id');

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('leave_type_id')) {
            $query->where('leave_type_id', (int) $request->input('leave_type_id'));
        }

        return view('leaves.index', [
            'leaves' => $query->paginate(20)->withQueryString(),
            'employees' => Employee::whereIn('status', ['active', 'probation', 'on_leave'])->orderBy('full_name')->get(),
            'leaveTypes' => LeaveType::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'leave_type_id' => ['required', 'exists:leave_types,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:pending,approved,rejected'],
            'authorization_notes' => ['nullable', 'string', 'max:300'],
        ]);

        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);
        $daysCount = $start->diffInDays($end) + 1;
        $properlyAuthorized = $request->boolean('properly_authorized') && $validated['status'] === 'approved';

        $leave = LeaveRequest::create([
            'employee_id' => $validated['employee_id'],
            'leave_type_id' => $validated['leave_type_id'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'days_count' => $daysCount,
            'reason' => $validated['reason'] ?? null,
            'status' => $validated['status'],
            'properly_authorized' => $properlyAuthorized,
            'processed_date' => in_array($validated['status'], ['approved', 'rejected'], true) ? Carbon::today()->toDateString() : null,
            'processed_by' => in_array($validated['status'], ['approved', 'rejected'], true) ? Auth::id() : null,
            'authorization_notes' => $validated['authorization_notes'] ?? null,
        ]);

        if ($leave->status === 'approved') {
            $this->syncLeaveToAttendance($leave);
        }

        return back()->with('success', 'Leave request saved successfully.');
    }

    public function updateStatus(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected,cancelled'],
            'authorization_notes' => ['nullable', 'string', 'max:300'],
        ]);

        $properlyAuthorized = $validated['status'] === 'approved' && $request->boolean('properly_authorized', true);

        $leaveRequest->update([
            'status' => $validated['status'],
            'properly_authorized' => $properlyAuthorized,
            'processed_date' => in_array($validated['status'], ['approved', 'rejected'], true) ? Carbon::today()->toDateString() : null,
            'processed_by' => Auth::id(),
            'authorization_notes' => $validated['authorization_notes'] ?? $leaveRequest->authorization_notes,
        ]);

        if ($leaveRequest->status === 'approved') {
            $this->syncLeaveToAttendance($leaveRequest);
        }

        return back()->with('success', 'Leave request status updated.');
    }

    public function destroy(LeaveRequest $leaveRequest): RedirectResponse
    {
        $leaveRequest->delete();

        return back()->with('success', 'Leave request deleted.');
    }

    private function syncLeaveToAttendance(LeaveRequest $leave): void
    {
        $leaveTypeName = $leave->leaveType?->name_en ?? 'Approved leave';
        $period = CarbonPeriod::create($leave->start_date, $leave->end_date);

        foreach ($period as $day) {
            $dayStr = $day->toDateString();
            $existing = Attendance::where('employee_id', $leave->employee_id)
                ->whereDate('work_date', $dayStr)
                ->first();
            $payload = [
                'employee_id' => $leave->employee_id,
                'work_date' => $dayStr,
                'is_scheduled' => true,
                'status' => 'leave',
                'notes' => $leaveTypeName,
                'recorded_by' => Auth::id(),
            ];
            if ($existing) {
                $existing->update($payload);
            } else {
                Attendance::create($payload);
            }
        }
    }
}
