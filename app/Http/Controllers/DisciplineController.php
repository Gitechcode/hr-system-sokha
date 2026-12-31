<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\DisciplineCase;
use App\Models\Employee;
use App\Support\HrProcedures;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DisciplineController extends Controller
{
    public function index(Request $request): View
    {
        $query = DisciplineCase::with(['employee.department', 'employee.branch', 'recorder'])
            ->orderByDesc('incident_date')
            ->orderByDesc('id');

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('hr_procedure')) {
            $query->where('hr_procedure', $request->input('hr_procedure'));
        }

        return view('discipline.index', [
            'cases' => $query->paginate(20)->withQueryString(),
            'employees' => Employee::whereIn('status', ['active', 'probation'])->orderBy('full_name')->get(),
            'prefillEmployeeId' => $request->input('employee_id'),
            'prefillNote' => $request->input('note'),
            'prefillCategory' => $request->input('category', 'internal_rule'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validStatuses = implode(',', array_keys(HrProcedures::disciplineStatuses()));
        $validActions = implode(',', array_keys(HrProcedures::disciplineActions()));

        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'incident_date' => ['required', 'date'],
            'category' => ['required', 'in:internal_rule,phone_usage,dress_code,conduct,other'],
            'severity' => ['required', 'in:low,medium,high'],
            'hr_procedure' => ['nullable', "in:{$validActions}"],
            'meeting_date' => ['nullable', 'date'],
            'description' => ['required', 'string', 'max:1000'],
            'action_taken' => ['nullable', 'string', 'max:500'],
            'expected_improvement' => ['nullable', 'string', 'max:500'],
            'status' => ['required', "in:{$validStatuses}"],
        ]);

        $warningRef = !empty($validated['hr_procedure'])
            ? 'WL-' . date('Ymd', strtotime($validated['incident_date'])) . '-' . str_pad((string) (DisciplineCase::max('id') + 1), 3, '0', STR_PAD_LEFT)
            : null;

        DisciplineCase::create([
            'employee_id' => $validated['employee_id'],
            'incident_date' => $validated['incident_date'],
            'category' => $validated['category'],
            'severity' => $validated['severity'],
            'hr_procedure' => $validated['hr_procedure'] ?? null,
            'warning_ref' => $warningRef,
            'meeting_date' => $validated['meeting_date'] ?? null,
            'description' => $validated['description'],
            'action_taken' => $validated['action_taken'] ?? null,
            'expected_improvement' => $validated['expected_improvement'] ?? null,
            'status' => $validated['status'],
            'followed_up_date' => $validated['status'] !== 'open' ? $validated['incident_date'] : null,
            'recorded_by' => Auth::id(),
        ]);

        return back()->with('success', 'Disciplinary case & HR procedure recorded.');
    }

    public function updateStatus(Request $request, DisciplineCase $disciplineCase): RedirectResponse
    {
        $validStatuses = implode(',', array_keys(HrProcedures::disciplineStatuses()));

        $validated = $request->validate([
            'status' => ['required', "in:{$validStatuses}"],
            'action_taken' => ['nullable', 'string', 'max:500'],
        ]);

        $mapToProcedure = [
            'meeting_scheduled' => 'call_meeting',
            'warning_issued' => 'written_warning_1',
            'final_warning' => 'final_warning',
            'pip' => 'pip',
            'investigation' => 'investigation',
            'suspended' => 'suspension',
        ];

        $updates = [
            'status' => $validated['status'],
            'action_taken' => $validated['action_taken'] ?? $disciplineCase->action_taken,
            'followed_up_date' => $validated['status'] !== 'open' ? Carbon::today()->toDateString() : null,
        ];

        if (isset($mapToProcedure[$validated['status']])) {
            $updates['hr_procedure'] = $mapToProcedure[$validated['status']];
            if (!$disciplineCase->warning_ref) {
                $updates['warning_ref'] = 'WL-' . $disciplineCase->incident_date->format('Ymd') . '-' . str_pad((string) $disciplineCase->id, 3, '0', STR_PAD_LEFT);
            }
        }

        $disciplineCase->update($updates);

        return back()->with('success', 'Disciplinary case HR status updated.');
    }

    public function printLetter(DisciplineCase $disciplineCase): View
    {
        $disciplineCase->load('employee.department', 'employee.branch');
        $company = CompanySetting::current();
        $actionInfo = HrProcedures::actionInfo($disciplineCase->hr_procedure ?: 'written_warning_1');
        $allStatuses = HrProcedures::disciplineStatuses();
        $statusInfo = $allStatuses[$disciplineCase->status] ?? ['en' => ucfirst($disciplineCase->status), 'km' => $disciplineCase->status, 'badge' => 'status-pending'];

        return view('letters.hr_notice', [
            'company' => $company,
            'refNo' => $disciplineCase->warning_ref ?: ('WL-' . $disciplineCase->incident_date->format('Ymd') . '-' . str_pad((string) $disciplineCase->id, 3, '0', STR_PAD_LEFT)),
            'issueDate' => $disciplineCase->incident_date->format('Y-m-d'),
            'employee' => $disciplineCase->employee,
            'actionInfo' => $actionInfo,
            'statusInfo' => $statusInfo,
            'incidentDescription' => $disciplineCase->description,
            'actionTaken' => $disciplineCase->action_taken ?: 'Formal HR progressive discipline procedure per company internal regulations.',
            'expectedImprovement' => $disciplineCase->expected_improvement ?: 'Comply fully with company internal rules, attendance standards, and assigned duties immediately.',
            'deadline' => $disciplineCase->meeting_date ? $disciplineCase->meeting_date->format('Y-m-d') : 'Immediate / As scheduled',
            'meetingDate' => $disciplineCase->meeting_date ? $disciplineCase->meeting_date->format('Y-m-d') : null,
            'owner' => 'HR Department',
            'backUrl' => route('discipline.index'),
        ]);
    }

    public function destroy(DisciplineCase $disciplineCase): RedirectResponse
    {
        $disciplineCase->delete();

        return back()->with('success', 'Disciplinary case deleted.');
    }
}
