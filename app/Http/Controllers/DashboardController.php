<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\CorrectiveAction;
use App\Models\DailyHrIndicatorValue;
use App\Models\DailyHrReport;
use App\Services\DailyHrDashboardService;
use App\Services\ExcelExportService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function __construct(
        protected DailyHrDashboardService $dashboardService,
        protected ExcelExportService $excelExportService
    ) {
    }

    public function index(Request $request): View
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $date = Carbon::today()->toDateString();
        }

        $branchId = $request->filled('branch_id') ? (int) $request->input('branch_id') : null;
        $branches = Branch::where('is_active', true)->orderBy('name_en')->get();
        $data = $this->dashboardService->getDashboardData($date, $branchId);
        $employees = \App\Models\Employee::whereIn('status', ['active', 'probation'])->orderBy('full_name')->get();

        // Traffic Heads-Up alerts for selected date (staff on the way, not yet punched in)
        $trafficAlerts = \App\Models\Attendance::with('employee')
            ->whereDate('work_date', $date)
            ->whereNotNull('traffic_eta_minutes')
            ->whereNull('check_in')
            ->get();

        // Silent Care Alerts: staff who logged tired/unwell mood in 3+ consecutive recent check-ins
        $careAlerts = collect();
        foreach ($employees as $emp) {
            $recentMoods = \App\Models\Attendance::where('employee_id', $emp->id)
                ->whereNotNull('mood')
                ->orderByDesc('work_date')
                ->limit(3)
                ->pluck('mood');
            if ($recentMoods->count() === 3 && $recentMoods->every(fn ($m) => in_array($m, ['tired', 'unwell'], true))) {
                $careAlerts->push([
                    'employee' => $emp,
                    'last_mood' => $recentMoods->first(),
                ]);
            }
        }

        // Team Kudos leaderboard for current month
        $monthPrefix = substr($date, 0, 7);
        $topKudos = \App\Models\Kudos::with('receiver')
            ->where('kudos_date', 'like', $monthPrefix . '%')
            ->selectRaw('to_employee_id, COUNT(*) as total')
            ->groupBy('to_employee_id')
            ->orderByDesc('total')
            ->limit(3)
            ->get();

        return view('dashboard.index', array_merge($data, [
            'branches' => $branches,
            'selectedBranchId' => $branchId,
            'activeEmployeesList' => $employees,
            'trafficAlerts' => $trafficAlerts,
            'careAlerts' => $careAlerts,
            'topKudos' => $topKudos,
        ]));
    }

    public function saveReport(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'report_date' => ['required', 'date'],
            'company_name' => ['required', 'string', 'max:150'],
            'prepared_by' => ['required', 'string', 'max:150'],
            'report_status' => ['nullable', 'in:draft,submitted'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'targets' => ['nullable', 'array'],
            'actuals' => ['nullable', 'array'],
            'overrides' => ['nullable', 'array'],
        ]);

        $report = DailyHrReport::whereDate('report_date', $validated['report_date'])->first();
        if (!$report) {
            $report = DailyHrReport::create([
                'report_date' => $validated['report_date'],
                'company_name' => $validated['company_name'],
                'prepared_by' => $validated['prepared_by'],
                'status' => 'draft',
            ]);
        }
        $status = $validated['report_status'] ?? $report->status;

        $report->update([
            'company_name' => $validated['company_name'],
            'prepared_by' => $validated['prepared_by'],
            'status' => $status,
            'submitted_at' => $status === 'submitted' ? ($report->submitted_at ?? now()) : null,
            'notes' => $validated['notes'] ?? null,
        ]);

        $autoActuals = $this->dashboardService->computeAutoActuals($validated['report_date']);

        foreach ($validated['targets'] ?? [] as $indicatorId => $targetVal) {
            $actualInput = $validated['actuals'][$indicatorId] ?? null;
            $isOverride = isset($validated['overrides'][$indicatorId]) && $validated['overrides'][$indicatorId] === '1';

            $indicator = \App\Models\HrIndicator::find((int) $indicatorId);
            if (!$indicator) {
                continue;
            }

            $autoVal = (float) ($autoActuals[$indicator->code] ?? 0);
            $actualNumeric = ($actualInput !== null && $actualInput !== '') ? (float) $actualInput : null;

            // Detect manual change automatically if actual differs from live auto value
            if ($actualNumeric !== null && abs($actualNumeric - $autoVal) > 0.001) {
                $isOverride = true;
            }

            DailyHrIndicatorValue::updateOrCreate(
                [
                    'daily_hr_report_id' => $report->id,
                    'hr_indicator_id' => $indicator->id,
                ],
                [
                    'target_value' => ($targetVal !== null && $targetVal !== '') ? (float) $targetVal : null,
                    'actual_value' => $isOverride ? $actualNumeric : $autoVal,
                    'is_manual_override' => $isOverride,
                ]
            );
        }

        return redirect()
            ->route('dashboard', ['date' => $validated['report_date']])
            ->with('success', 'Daily HR Dashboard saved successfully! / ផ្ទាំងត្រួតពិនិត្យធនធានមនុស្សប្រចាំថ្ងៃត្រូវបានរក្សាទុក។');
    }

    public function syncAuto(Request $request): RedirectResponse
    {
        $date = $request->input('report_date', Carbon::today()->toDateString());
        $report = DailyHrReport::whereDate('report_date', $date)->first();

        if ($report) {
            $report->indicatorValues()->update([
                'is_manual_override' => false,
                'actual_value' => null,
            ]);
        }

        return redirect()
            ->route('dashboard', ['date' => $date])
            ->with('success', 'Synced all 20 indicators from live HR records! / បានធ្វើសមកាលកម្មទិន្នន័យស្វ័យប្រវត្តិ។');
    }

    public function storeCorrectiveAction(Request $request): RedirectResponse
    {
        $validStatuses = implode(',', \App\Support\HrProcedures::statusKeys());
        $validProcedures = implode(',', array_keys(\App\Support\HrProcedures::disciplineActions()));

        $validated = $request->validate([
            'report_date' => ['required', 'date'],
            'employee_id' => ['nullable', 'exists:employees,id'],
            'problem_action' => ['required', 'string', 'max:255'],
            'owner' => ['required', 'string', 'max:120'],
            'deadline' => ['required', 'string', 'max:100'],
            'status' => ['required', "in:{$validStatuses}"],
            'hr_procedure' => ['nullable', "in:{$validProcedures}"],
            'priority' => ['nullable', 'in:low,medium,high'],
        ]);

        $report = DailyHrReport::whereDate('report_date', $validated['report_date'])->first();
        if (!$report) {
            $report = DailyHrReport::create([
                'report_date' => $validated['report_date'],
                'company_name' => 'Sokha HR Company',
                'prepared_by' => Auth::user()->name ?? 'HR Officer',
                'status' => 'draft',
            ]);
        }

        $needsRef = in_array($validated['hr_procedure'] ?? '', ['written_warning_1', 'final_warning', 'call_meeting', 'pip', 'suspension', 'termination_review'], true)
            || in_array($validated['status'], ['Written Warning (1st)', 'Final Written Warning', 'Call for Meeting', 'PIP', 'Suspension', 'Termination Review'], true);
        $warningRef = $needsRef
            ? 'HR-' . date('Ymd', strtotime($validated['report_date'])) . '-' . str_pad((string) (CorrectiveAction::max('id') + 1), 3, '0', STR_PAD_LEFT)
            : null;

        CorrectiveAction::create([
            'daily_hr_report_id' => $report->id,
            'employee_id' => $validated['employee_id'] ?? null,
            'report_date' => $validated['report_date'],
            'problem_action' => $validated['problem_action'],
            'owner' => $validated['owner'],
            'deadline' => $validated['deadline'],
            'status' => $validated['status'],
            'hr_procedure' => $validated['hr_procedure'] ?? null,
            'warning_ref' => $warningRef,
            'priority' => $validated['priority'] ?? 'medium',
            'created_by' => Auth::id(),
        ]);

        return back()->with('success', 'Corrective action / HR procedure saved.');
    }

    public function updateCorrectiveAction(Request $request, CorrectiveAction $correctiveAction): RedirectResponse
    {
        $validStatuses = implode(',', \App\Support\HrProcedures::statusKeys());

        $validated = $request->validate([
            'status' => ['required', "in:{$validStatuses}"],
            'resolution_notes' => ['nullable', 'string', 'max:500'],
        ]);

        // Auto-assign HR procedure & ref code when escalated to a formal HR notice
        $mapStatusToProcedure = [
            'Call for Meeting' => 'call_meeting',
            'Verbal Counseling' => 'verbal_counseling',
            'Written Warning (1st)' => 'written_warning_1',
            'Final Written Warning' => 'final_warning',
            'PIP' => 'pip',
            'HR Investigation' => 'investigation',
            'Suspension' => 'suspension',
            'Termination Review' => 'termination_review',
        ];

        $updates = $validated;
        if (isset($mapStatusToProcedure[$validated['status']])) {
            $updates['hr_procedure'] = $mapStatusToProcedure[$validated['status']];
            if (!$correctiveAction->warning_ref) {
                $updates['warning_ref'] = 'HR-' . $correctiveAction->report_date->format('Ymd') . '-' . str_pad((string) $correctiveAction->id, 3, '0', STR_PAD_LEFT);
            }
        }

        $correctiveAction->update($updates);

        return back()->with('success', 'HR status updated / ស្ថានភាព HR ត្រូវបានកែប្រែ។');
    }

    public function printCorrectiveLetter(CorrectiveAction $correctiveAction): View
    {
        $correctiveAction->load('employee.department', 'employee.branch');
        $company = \App\Models\CompanySetting::current();

        $procedureCode = $correctiveAction->hr_procedure ?: 'call_meeting';
        $actionInfo = \App\Support\HrProcedures::actionInfo($procedureCode);
        $statusInfo = \App\Support\HrProcedures::statusInfo($correctiveAction->status);

        return view('letters.hr_notice', [
            'company' => $company,
            'refNo' => $correctiveAction->warning_ref ?: ('HR-' . $correctiveAction->report_date->format('Ymd') . '-' . str_pad((string) $correctiveAction->id, 3, '0', STR_PAD_LEFT)),
            'issueDate' => $correctiveAction->report_date->format('Y-m-d'),
            'employee' => $correctiveAction->employee,
            'actionInfo' => $actionInfo,
            'statusInfo' => $statusInfo,
            'incidentDescription' => $correctiveAction->problem_action,
            'actionTaken' => $correctiveAction->resolution_notes ?: 'Please follow up with HR Department as instructed.',
            'expectedImprovement' => 'Meet company policy, punctuality, and daily KPI expectations.',
            'deadline' => $correctiveAction->deadline,
            'meetingDate' => null,
            'owner' => $correctiveAction->owner,
            'backUrl' => route('dashboard', ['date' => $correctiveAction->report_date->toDateString()]),
        ]);
    }

    public function destroyCorrectiveAction(CorrectiveAction $correctiveAction): RedirectResponse
    {
        $correctiveAction->delete();

        return back()->with('success', 'Corrective action deleted.');
    }

    public function exportXlsx(Request $request): StreamedResponse
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $branchId = $request->filled('branch_id') ? (int) $request->input('branch_id') : null;

        return $this->excelExportService->exportDailyDashboardXlsx($date, $branchId);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $branchId = $request->filled('branch_id') ? (int) $request->input('branch_id') : null;

        return $this->excelExportService->exportDailyDashboardCsv($date, $branchId);
    }

    public function printReport(Request $request): View
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $branchId = $request->filled('branch_id') ? (int) $request->input('branch_id') : null;
        $data = $this->dashboardService->getDashboardData($date, $branchId);

        return view('dashboard.print', $data);
    }
}
