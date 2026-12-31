<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\CoachingSession;
use App\Models\CompanySetting;
use App\Models\CorrectiveAction;
use App\Models\DailyHrIndicatorValue;
use App\Models\DailyHrReport;
use App\Models\DisciplineCase;
use App\Models\Employee;
use App\Models\HrIndicator;
use App\Models\HrOperationLog;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DailyHrDashboardService
{
    /**
     * Evaluate a single indicator row using the exact formula from Daily_HR_Dashboard_Khmer_English.xlsx:
     *   Actual / Target = (target == 0 || missing) ? null : actual / target
     *   Gap             = missing ? null : actual - target
     *   Status          = Info -> Recorded | (Min && actual>=target) or (Max && actual<=target) -> Achieved
     *                     | abs(actual-target) <= target*0.05 -> Monitor | else -> Action required
     */
    public function evaluate(?float $target, ?float $actual, string $direction): array
    {
        if ($target === null || $actual === null) {
            return [
                'ratio' => null,
                'ratio_display' => '',
                'gap' => null,
                'gap_display' => '',
                'status_code' => 'pending',
                'status_km' => 'រង់ចាំបញ្ចូល',
                'status_en' => 'Pending',
                'status_badge' => 'status-pending',
            ];
        }

        $ratio = ($target != 0.0) ? ($actual / $target) : null;
        $ratioDisplay = $ratio !== null ? number_format($ratio * 100, 1) . '%' : '—';
        $gap = $actual - $target;
        $gapDisplay = $gap > 0 ? '+' . $this->formatNum($gap) : $this->formatNum($gap);

        if ($direction === 'Info') {
            return [
                'ratio' => $ratio,
                'ratio_display' => $ratioDisplay,
                'gap' => $gap,
                'gap_display' => $gapDisplay,
                'status_code' => 'recorded',
                'status_km' => 'បានកត់ត្រា',
                'status_en' => 'Recorded',
                'status_badge' => 'status-recorded',
            ];
        }

        $achieved = ($direction === 'Min' && $actual >= $target)
            || ($direction === 'Max' && $actual <= $target);

        if ($achieved) {
            return [
                'ratio' => $ratio,
                'ratio_display' => $ratioDisplay,
                'gap' => $gap,
                'gap_display' => $gapDisplay,
                'status_code' => 'achieved',
                'status_km' => 'សម្រេច',
                'status_en' => 'Achieved',
                'status_badge' => 'status-achieved',
            ];
        }

        if ($target > 0 && abs($actual - $target) <= ($target * 0.05)) {
            return [
                'ratio' => $ratio,
                'ratio_display' => $ratioDisplay,
                'gap' => $gap,
                'gap_display' => $gapDisplay,
                'status_code' => 'monitor',
                'status_km' => 'តាមដាន',
                'status_en' => 'Monitor',
                'status_badge' => 'status-monitor',
            ];
        }

        return [
            'ratio' => $ratio,
            'ratio_display' => $ratioDisplay,
            'gap' => $gap,
            'gap_display' => $gapDisplay,
            'status_code' => 'action',
            'status_km' => 'ត្រូវកែលម្អ',
            'status_en' => 'Action required',
            'status_badge' => 'status-action',
        ];
    }

    /**
     * Compute live operational actuals for a given date (and optional branch filter).
     */
    public function computeAutoActuals(string $date, ?int $branchId = null): array
    {
        $empIds = null;
        if ($branchId) {
            $empIds = Employee::where('branch_id', $branchId)->pluck('id');
        }

        $attendanceQuery = Attendance::whereDate('work_date', $date);
        if ($empIds !== null) {
            $attendanceQuery->whereIn('employee_id', $empIds);
        }
        $attendances = $attendanceQuery->get();

        $hasAttendanceRecords = $attendances->isNotEmpty();

        if ($hasAttendanceRecords) {
            $scheduled = $attendances->where('is_scheduled', true)->count();
            $present = $attendances->whereIn('status', ['present', 'late'])->count();
            $onTime = $attendances->where('status', 'present')->where('late_minutes', 0)->count();
            $late = $attendances->filter(fn ($a) => $a->status === 'late' || $a->late_minutes > 0)->count();
            $lateMinutes = (int) $attendances->sum('late_minutes');
            $earlyDepart = $attendances->where('early_departure_unauthorized', true)->count();
            $absent = $attendances->where('status', 'absent')->count();
            $tasksCompleted = (int) $attendances->sum('tasks_completed');
            $kpiAchieved = $attendances->where('achieved_daily_kpi', true)->count();
            $reportsSubmitted = $attendances->where('report_submitted', true)->count();
        } else {
            $defaultEmpQuery = Employee::whereIn('status', ['active', 'probation'])->where('is_scheduled_default', true);
            if ($branchId) {
                $defaultEmpQuery->where('branch_id', $branchId);
            }
            $scheduled = $defaultEmpQuery->count();
            $present = 0;
            $onTime = 0;
            $late = 0;
            $lateMinutes = 0;
            $earlyDepart = 0;
            $absent = 0;
            $tasksCompleted = 0;
            $kpiAchieved = 0;
            $reportsSubmitted = 0;
        }

        // Leave management
        $leaveProcessedQuery = LeaveRequest::whereIn('status', ['approved', 'rejected'])
            ->where(function ($q) use ($date) {
                $q->whereDate('processed_date', $date)
                    ->orWhere(function ($sq) use ($date) {
                        $sq->whereNull('processed_date')
                            ->whereDate('start_date', '<=', $date)
                            ->whereDate('end_date', '>=', $date);
                    });
            });
        if ($empIds !== null) {
            $leaveProcessedQuery->whereIn('employee_id', $empIds);
        }
        $leaveProcessed = $leaveProcessedQuery->count();

        $leaveAuthorizedQuery = LeaveRequest::where('status', 'approved')
            ->where('properly_authorized', true)
            ->where(function ($q) use ($date) {
                $q->whereDate('processed_date', $date)
                    ->orWhere(function ($sq) use ($date) {
                        $sq->whereDate('start_date', '<=', $date)
                            ->whereDate('end_date', '>=', $date);
                    });
            });
        if ($empIds !== null) {
            $leaveAuthorizedQuery->whereIn('employee_id', $empIds);
        }
        $leaveAuthorized = $leaveAuthorizedQuery->count();

        // Discipline
        $disciplineQuery = DisciplineCase::whereDate('incident_date', $date);
        if ($empIds !== null) {
            $disciplineQuery->whereIn('employee_id', $empIds);
        }
        $disciplines = $disciplineQuery->get();

        $internalViolations = $disciplines->where('category', 'internal_rule')->count();
        $phoneViolations = $disciplines->where('category', 'phone_usage')->count();

        $followedUpQuery = DisciplineCase::where('status', '!=', 'open')
            ->where(function ($q) use ($date) {
                $q->whereDate('followed_up_date', $date)
                    ->orWhereDate('incident_date', $date);
            });
        if ($empIds !== null) {
            $followedUpQuery->whereIn('employee_id', $empIds);
        }
        $disciplineFollowedUp = $followedUpQuery->count();

        // Coaching
        $coachingQuery = CoachingSession::whereDate('session_date', $date)->where('status', 'completed');
        if ($empIds !== null) {
            $coachingQuery->whereIn('employee_id', $empIds);
        }
        $coachingSessions = $coachingQuery->count();

        // HR Operations
        $ops = HrOperationLog::whereDate('log_date', $date)->where('status', 'completed')->get();
        $interviews = $ops->where('category', 'interview')->count();
        $onboarding = $ops->where('category', 'onboarding')->count();
        $hrRequests = $ops->where('category', 'hr_request')->count();
        $dailyReportSubmitted = $ops->where('category', 'daily_report')->count() > 0
            || DailyHrReport::whereDate('report_date', $date)->where('status', 'submitted')->exists()
            ? 1
            : 0;

        return [
            'scheduled_employees' => $scheduled,
            'employees_present' => $present,
            'employees_on_time' => $onTime,
            'late_arrivals' => $late,
            'total_late_duration' => $lateMinutes,
            'unauthorized_early_departures' => $earlyDepart,
            'unauthorized_absence' => $absent,
            'leave_requests_processed' => $leaveProcessed,
            'leave_requests_authorized' => $leaveAuthorized,
            'internal_rule_violations' => $internalViolations,
            'unauthorized_phone_usage' => $phoneViolations,
            'disciplinary_cases_followed_up' => $disciplineFollowedUp,
            'daily_tasks_completed' => $tasksCompleted,
            'staff_achieving_kpis' => $kpiAchieved,
            'staff_submitting_reports' => $reportsSubmitted,
            'staff_coaching_sessions' => $coachingSessions,
            'candidate_interviews' => $interviews,
            'new_employee_onboarding' => $onboarding,
            'hr_requests_completed' => $hrRequests,
            'daily_hr_report_submitted' => $dailyReportSubmitted,
        ];
    }

    /**
     * Build complete dashboard payload for a date & optional branch filter.
     */
    public function getDashboardData(string $date, ?int $branchId = null): array
    {
        $company = CompanySetting::current();
        $report = DailyHrReport::whereDate('report_date', $date)->first();
        if (!$report) {
            $report = DailyHrReport::create([
                'report_date' => $date,
                'company_name' => $company->company_name,
                'prepared_by' => $company->default_prepared_by,
                'status' => 'draft',
            ]);
        }

        $indicators = HrIndicator::where('is_active', true)->orderBy('sort_order')->get();
        $storedValues = DailyHrIndicatorValue::where('daily_hr_report_id', $report->id)
            ->get()
            ->keyBy('hr_indicator_id');

        $autoActuals = $this->computeAutoActuals($date, $branchId);

        $sections = [];
        $summaryCounts = [
            'achieved' => 0,
            'monitor' => 0,
            'action' => 0,
            'recorded' => 0,
            'pending' => 0,
        ];

        foreach ($indicators as $indicator) {
            $stored = $storedValues->get($indicator->id);
            $autoActual = $autoActuals[$indicator->code] ?? 0;

            $target = $stored?->target_value !== null ? (float) $stored->target_value : $indicator->default_target;

            // Use manual override only if explicitly overridden and viewing all branches
            $useManual = !$branchId && $stored && $stored->is_manual_override && $stored->actual_value !== null;
            $actual = $useManual ? (float) $stored->actual_value : (float) $autoActual;

            $eval = $this->evaluate($target, $actual, $indicator->direction);
            $summaryCounts[$eval['status_code']]++;

            $row = [
                'indicator' => $indicator,
                'target' => $target,
                'actual' => $actual,
                'auto_actual' => (float) $autoActual,
                'is_manual_override' => $useManual,
                'eval' => $eval,
                'notes' => $stored?->notes,
            ];

            $secKey = $indicator->section_code;
            if (!isset($sections[$secKey])) {
                $sections[$secKey] = [
                    'code' => $secKey,
                    'name_km' => $indicator->section_name_km,
                    'name_en' => $indicator->section_name_en,
                    'rows' => [],
                ];
            }
            $sections[$secKey]['rows'][] = $row;
        }

        // Section F: Approved Leave Breakdown (Information Only)
        $leaveTypes = LeaveType::orderBy('sort_order')->get();
        $approvedLeaveQuery = LeaveRequest::with('employee')
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date);
        if ($branchId) {
            $approvedLeaveQuery->whereHas('employee', fn ($q) => $q->where('branch_id', $branchId));
        }
        $approvedLeaves = $approvedLeaveQuery->get();

        $leaveBreakdown = [];
        $totalLeaveStaff = 0;
        $totalLeaveDays = 0.0;
        foreach ($leaveTypes as $lt) {
            $items = $approvedLeaves->where('leave_type_id', $lt->id);
            $staffCount = $items->pluck('employee_id')->unique()->count();
            $personDays = (float) $items->count(); // 1 person-day per overlapping date
            $leaveBreakdown[] = [
                'type' => $lt,
                'staff' => $staffCount,
                'person_days' => $personDays,
            ];
            $totalLeaveStaff += $staffCount;
            $totalLeaveDays += $personDays;
        }

        // Live Attendance lists for the CheckinMe-style side-by-side panels
        $empQuery = Employee::with(['department', 'branch'])->whereIn('status', ['active', 'probation']);
        if ($branchId) {
            $empQuery->where('branch_id', $branchId);
        }
        $activeEmployees = $empQuery->orderBy('employee_code')->get();
        $attendanceMap = Attendance::whereDate('work_date', $date)
            ->get()
            ->keyBy('employee_id');

        $presentList = [];
        $exceptionList = []; // absents, leaves, day_off, holiday, not_started
        $cardStats = [
            'active_employees' => $activeEmployees->count(),
            'attendances' => 0,
            'request_leaves' => 0,
            'absents' => 0,
            'not_started' => 0,
            'holiday' => 0,
            'dayoff' => 0,
        ];

        $pendingLeavesQuery = LeaveRequest::where('status', 'pending')
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date);
        if ($branchId) {
            $pendingLeavesQuery->whereHas('employee', fn ($q) => $q->where('branch_id', $branchId));
        }
        $cardStats['request_leaves'] = $pendingLeavesQuery->count();

        foreach ($activeEmployees as $emp) {
            $att = $attendanceMap->get($emp->id);
            if (!$att) {
                $cardStats['not_started']++;
                $exceptionList[] = [
                    'employee' => $emp,
                    'status' => 'not_started',
                    'label' => 'Not Yet Started',
                    'note' => 'No check-in yet',
                ];
                continue;
            }

            if (in_array($att->status, ['present', 'late'], true)) {
                $cardStats['attendances']++;
                $presentList[] = [
                    'employee' => $emp,
                    'attendance' => $att,
                ];
            } elseif ($att->status === 'absent') {
                $cardStats['absents']++;
                $exceptionList[] = [
                    'employee' => $emp,
                    'status' => 'absent',
                    'label' => 'Absent',
                    'note' => $att->notes ?: 'Unauthorized absence',
                ];
            } elseif ($att->status === 'leave') {
                $leaveItem = $approvedLeaves->firstWhere('employee_id', $emp->id);
                $exceptionList[] = [
                    'employee' => $emp,
                    'status' => 'leave',
                    'label' => $leaveItem?->leaveType?->name_en ?? 'Approved Leave',
                    'note' => $leaveItem?->reason ?: ($att->notes ?: 'Approved leave'),
                ];
            } elseif ($att->status === 'holiday') {
                $cardStats['holiday']++;
                $exceptionList[] = [
                    'employee' => $emp,
                    'status' => 'holiday',
                    'label' => 'Holiday',
                    'note' => $att->notes ?: 'Public holiday',
                ];
            } else {
                $cardStats['dayoff']++;
                $exceptionList[] = [
                    'employee' => $emp,
                    'status' => 'day_off',
                    'label' => 'Dayoff',
                    'note' => $att->notes ?: 'Scheduled day off',
                ];
            }
        }

        // Section G: Corrective actions for this date
        $correctiveActions = CorrectiveAction::with('employee')
            ->whereDate('report_date', $date)
            ->orderByDesc('id')
            ->get();

        return [
            'date' => $date,
            'company' => $company,
            'report' => $report,
            'sections' => $sections,
            'summaryCounts' => $summaryCounts,
            'leaveBreakdown' => $leaveBreakdown,
            'totalLeaveStaff' => $totalLeaveStaff,
            'totalLeaveDays' => $totalLeaveDays,
            'correctiveActions' => $correctiveActions,
            'cardStats' => $cardStats,
            'presentList' => $presentList,
            'exceptionList' => $exceptionList,
            'autoActuals' => $autoActuals,
        ];
    }

    /**
     * Multi-day trend dataset for Reports & Analytics page.
     */
    public function getTrendData(int $days = 7, string $endDate = null): array
    {
        $end = $endDate ? Carbon::parse($endDate) : Carbon::today();
        $series = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $d = $end->copy()->subDays($i)->toDateString();
            $actuals = $this->computeAutoActuals($d);
            $scheduled = $actuals['scheduled_employees'];
            $present = $actuals['employees_present'];
            $attendanceRate = $scheduled > 0 ? round(($present / $scheduled) * 100, 1) : 0;
            $onTimeRate = $present > 0 ? round(($actuals['employees_on_time'] / $present) * 100, 1) : 0;

            $series[] = [
                'date' => $d,
                'label' => Carbon::parse($d)->format('d M'),
                'scheduled' => $scheduled,
                'present' => $present,
                'late' => $actuals['late_arrivals'],
                'late_minutes' => $actuals['total_late_duration'],
                'absent' => $actuals['unauthorized_absence'],
                'attendance_rate' => $attendanceRate,
                'on_time_rate' => $onTimeRate,
                'tasks' => $actuals['daily_tasks_completed'],
                'kpi_staff' => $actuals['staff_achieving_kpis'],
                'violations' => $actuals['internal_rule_violations'] + $actuals['unauthorized_phone_usage'],
            ];
        }

        return $series;
    }

    public function formatNum(float|int $value): string
    {
        return floor($value) == $value ? (string) (int) $value : number_format($value, 1);
    }
}
