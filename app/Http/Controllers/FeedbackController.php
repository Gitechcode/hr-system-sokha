<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function index(Request $request): View
    {
        $query = Feedback::with(['employee.department', 'handler'])
            ->orderByDesc('submitted_date')
            ->orderByDesc('id');

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return view('feedbacks.index', [
            'feedbacks' => $query->paginate(20)->withQueryString(),
            'employees' => Employee::whereIn('status', ['active', 'probation'])->orderBy('full_name')->get(),
            'openCount' => Feedback::where('status', 'open')->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['nullable', 'exists:employees,id'],
            'submitted_date' => ['required', 'date'],
            'category' => ['required', 'in:suggestion,complaint,equipment,welfare,other'],
            'priority' => ['required', 'in:low,medium,high'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:1500'],
        ]);

        Feedback::create(array_merge($validated, ['status' => 'open']));

        return back()->with('success', 'Feedback / request submitted.');
    }

    public function respond(Request $request, Feedback $feedback): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,reviewed,resolved'],
            'hr_response' => ['nullable', 'string', 'max:1000'],
        ]);

        $feedback->update([
            'status' => $validated['status'],
            'hr_response' => $validated['hr_response'] ?? $feedback->hr_response,
            'handled_by' => Auth::id(),
        ]);

        return back()->with('success', 'Feedback status & response updated.');
    }

    public function destroy(Feedback $feedback): RedirectResponse
    {
        $feedback->delete();

        return back()->with('success', 'Feedback deleted.');
    }
}
