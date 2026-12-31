<?php

namespace App\Http\Controllers;

use App\Models\CoachingSession;
use App\Models\Employee;
use App\Models\HrOperationLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PerformanceController extends Controller
{
    public function coaching(): View
    {
        return view('performance.coaching', [
            'sessions' => CoachingSession::with('employee.department')
                ->orderByDesc('session_date')
                ->orderByDesc('id')
                ->paginate(20),
            'employees' => Employee::whereIn('status', ['active', 'probation'])->orderBy('full_name')->get(),
        ]);
    }

    public function storeCoaching(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'session_date' => ['required', 'date'],
            'coach_name' => ['required', 'string', 'max:120'],
            'topic' => ['required', 'string', 'max:200'],
            'summary' => ['nullable', 'string', 'max:1000'],
            'action_plan' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:planned,completed'],
        ]);

        CoachingSession::create(array_merge($validated, ['recorded_by' => Auth::id()]));

        return back()->with('success', 'Coaching (1-2-1) session recorded.');
    }

    public function destroyCoaching(CoachingSession $coachingSession): RedirectResponse
    {
        $coachingSession->delete();

        return back()->with('success', 'Coaching session deleted.');
    }

    public function operations(Request $request): View
    {
        $query = HrOperationLog::orderByDesc('log_date')->orderByDesc('id');
        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        return view('performance.operations', [
            'logs' => $query->paginate(25)->withQueryString(),
        ]);
    }

    public function storeOperation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'log_date' => ['required', 'date'],
            'category' => ['required', 'in:interview,onboarding,hr_request,daily_report'],
            'title' => ['required', 'string', 'max:200'],
            'reference_person' => ['nullable', 'string', 'max:150'],
            'status' => ['required', 'in:pending,completed'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        HrOperationLog::create(array_merge($validated, ['recorded_by' => Auth::id()]));

        return back()->with('success', 'HR Operation log recorded.');
    }

    public function toggleOperation(HrOperationLog $hrOperationLog): RedirectResponse
    {
        $hrOperationLog->update([
            'status' => $hrOperationLog->status === 'completed' ? 'pending' : 'completed',
        ]);

        return back()->with('success', 'Operation status updated.');
    }

    public function destroyOperation(HrOperationLog $hrOperationLog): RedirectResponse
    {
        $hrOperationLog->delete();

        return back()->with('success', 'Operation log deleted.');
    }
}
