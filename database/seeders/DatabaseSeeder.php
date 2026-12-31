<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Branch;
use App\Models\CoachingSession;
use App\Models\CompanySetting;
use App\Models\CorrectiveAction;
use App\Models\DailyHrReport;
use App\Models\Department;
use App\Models\DisciplineCase;
use App\Models\Employee;
use App\Models\HrIndicator;
use App\Models\HrOperationLog;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Company Settings
        $company = CompanySetting::firstOrCreate([], [
            'company_name' => 'Sokha HR Company',
            'company_name_km' => 'ក្រុមហ៊ុន សុខា',
            'company_code' => 'SHR-2026',
            'default_prepared_by' => 'HR Officer',
            'default_work_start' => '08:00',
            'default_work_end' => '17:00',
            'late_grace_minutes' => 0,
            'phone' => '+855 23 900 123',
            'email' => 'hr@sokhacompany.local',
            'address' => 'Phnom Penh, Cambodia',
        ]);

        // 2. Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@hrsystem.local'],
            [
                'name' => 'Sokha Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'job_title' => 'HR Manager',
                'preferred_locale' => 'both',
            ]
        );

        $officer = User::firstOrCreate(
            ['email' => 'officer@hrsystem.local'],
            [
                'name' => 'HR Officer',
                'password' => Hash::make('password'),
                'role' => 'officer',
                'job_title' => 'HR Officer',
                'preferred_locale' => 'both',
            ]
        );

        // 3. Branches
        $branchesData = [
            ['code' => 'HQ-PP', 'name_en' => 'Phnom Penh HQ', 'name_km' => 'សាខាកណ្តាល ភ្នំពេញ', 'location' => 'Phnom Penh'],
            ['code' => 'BR-SR', 'name_en' => 'Siem Reap Branch', 'name_km' => 'សាខា សៀមរាប', 'location' => 'Siem Reap'],
            ['code' => 'BR-BB', 'name_en' => 'Battambang Branch', 'name_km' => 'សាខា បាត់ដំបង', 'location' => 'Battambang'],
        ];
        $branches = [];
        foreach ($branchesData as $b) {
            $branches[$b['code']] = Branch::firstOrCreate(['code' => $b['code']], $b);
        }

        // 4. Departments
        $deptsData = [
            ['code' => 'OPS', 'name_en' => 'Operations', 'name_km' => 'ប្រតិបត្តិការ', 'manager_name' => 'Chan Dara'],
            ['code' => 'SLS', 'name_en' => 'Sales & Marketing', 'name_km' => 'ផ្នែកលក់ និងទីផ្សារ', 'manager_name' => 'Srey Leak'],
            ['code' => 'FIN', 'name_en' => 'Finance & Accounting', 'name_km' => 'ហិរញ្ញវត្ថុ និងគណនេយ្យ', 'manager_name' => 'Vanna Piseth'],
            ['code' => 'IT', 'name_en' => 'Information Technology', 'name_km' => 'ព័ត៌មានវិទ្យា', 'manager_name' => 'Rithy Sovann'],
            ['code' => 'HR', 'name_en' => 'Human Resources', 'name_km' => 'ធនធានមនុស្ស', 'manager_name' => 'Sokha Admin'],
            ['code' => 'CS', 'name_en' => 'Customer Service', 'name_km' => 'សេវាកម្មអតិថិជន', 'manager_name' => 'Bopha Kim'],
        ];
        $depts = [];
        foreach ($deptsData as $d) {
            $depts[$d['code']] = Department::firstOrCreate(['code' => $d['code']], $d);
        }

        // 5. Leave Types (exact 5 types from Daily_HR_Dashboard_Khmer_English.xlsx)
        $leaveTypesData = [
            ['code' => 'annual', 'name_km' => 'ច្បាប់ឈប់សម្រាកប្រចាំឆ្នាំ', 'name_en' => 'Annual leave', 'default_days_per_year' => 18, 'is_paid' => true, 'sort_order' => 1],
            ['code' => 'sick', 'name_km' => 'ច្បាប់ឈប់សម្រាកពេលឈឺ', 'name_en' => 'Sick leave', 'default_days_per_year' => 7, 'is_paid' => true, 'sort_order' => 2],
            ['code' => 'special', 'name_km' => 'ច្បាប់ឈប់សម្រាកពិសេស', 'name_en' => 'Special leave', 'default_days_per_year' => 7, 'is_paid' => true, 'sort_order' => 3],
            ['code' => 'maternity', 'name_km' => 'ច្បាប់ឈប់សម្រាកមាតុភាព', 'name_en' => 'Maternity leave', 'default_days_per_year' => 90, 'is_paid' => true, 'sort_order' => 4],
            ['code' => 'unpaid', 'name_km' => 'ច្បាប់ឈប់សម្រាកគ្មានប្រាក់ឈ្នួល', 'name_en' => 'Unpaid leave', 'default_days_per_year' => 0, 'is_paid' => false, 'sort_order' => 5],
        ];
        $leaveTypes = [];
        foreach ($leaveTypesData as $lt) {
            $leaveTypes[$lt['code']] = LeaveType::firstOrCreate(['code' => $lt['code']], $lt);
        }

        // 6. All 20 HR Indicators (verbatim from Daily_HR_Dashboard_Khmer_English.xlsx)
        $indicatorsData = [
            // Section A: Workforce & Attendance
            ['code' => 'scheduled_employees', 'number' => 1, 'section_code' => 'A', 'section_name_km' => 'ក. កម្លាំងពលកម្ម និងវត្តមាន', 'section_name_en' => 'Workforce & Attendance', 'name_km' => 'បុគ្គលិកតាមកាលវិភាគ', 'name_en' => 'Scheduled employees', 'unit_km' => 'នាក់', 'unit_en' => 'Staff', 'direction' => 'Info', 'default_target' => 20, 'sort_order' => 1],
            ['code' => 'employees_present', 'number' => 2, 'section_code' => 'A', 'section_name_km' => 'ក. កម្លាំងពលកម្ម និងវត្តមាន', 'section_name_en' => 'Workforce & Attendance', 'name_km' => 'បុគ្គលិកមានវត្តមាន', 'name_en' => 'Employees present', 'unit_km' => 'នាក់', 'unit_en' => 'Staff', 'direction' => 'Min', 'default_target' => 18, 'sort_order' => 2],
            ['code' => 'employees_on_time', 'number' => 3, 'section_code' => 'A', 'section_name_km' => 'ក. កម្លាំងពលកម្ម និងវត្តមាន', 'section_name_en' => 'Workforce & Attendance', 'name_km' => 'បុគ្គលិកមកទាន់ម៉ោង', 'name_en' => 'Employees on time', 'unit_km' => 'នាក់', 'unit_en' => 'Staff', 'direction' => 'Min', 'default_target' => 17, 'sort_order' => 3],
            ['code' => 'late_arrivals', 'number' => 4, 'section_code' => 'A', 'section_name_km' => 'ក. កម្លាំងពលកម្ម និងវត្តមាន', 'section_name_en' => 'Workforce & Attendance', 'name_km' => 'បុគ្គលិកមកយឺត', 'name_en' => 'Late arrivals', 'unit_km' => 'នាក់', 'unit_en' => 'Staff', 'direction' => 'Max', 'default_target' => 0, 'sort_order' => 4],
            ['code' => 'total_late_duration', 'number' => 5, 'section_code' => 'A', 'section_name_km' => 'ក. កម្លាំងពលកម្ម និងវត្តមាន', 'section_name_en' => 'Workforce & Attendance', 'name_km' => 'រយៈពេលមកយឺតសរុប', 'name_en' => 'Total late duration', 'unit_km' => 'នាទី', 'unit_en' => 'Minutes', 'direction' => 'Max', 'default_target' => 0, 'sort_order' => 5],
            ['code' => 'unauthorized_early_departures', 'number' => 6, 'section_code' => 'A', 'section_name_km' => 'ក. កម្លាំងពលកម្ម និងវត្តមាន', 'section_name_en' => 'Workforce & Attendance', 'name_km' => 'ចេញមុនម៉ោងដោយគ្មានការអនុញ្ញាត', 'name_en' => 'Unauthorized early departures', 'unit_km' => 'ករណី', 'unit_en' => 'Cases', 'direction' => 'Max', 'default_target' => 0, 'sort_order' => 6],
            ['code' => 'unauthorized_absence', 'number' => 7, 'section_code' => 'A', 'section_name_km' => 'ក. កម្លាំងពលកម្ម និងវត្តមាន', 'section_name_en' => 'Workforce & Attendance', 'name_km' => 'អវត្តមានដោយគ្មានការអនុញ្ញាត', 'name_en' => 'Unauthorized absence', 'unit_km' => 'នាក់', 'unit_en' => 'Staff', 'direction' => 'Max', 'default_target' => 0, 'sort_order' => 7],

            // Section B: Leave Management
            ['code' => 'leave_requests_processed', 'number' => 8, 'section_code' => 'B', 'section_name_km' => 'ខ. ការគ្រប់គ្រងការឈប់សម្រាក', 'section_name_en' => 'Leave Management', 'name_km' => 'សំណើឈប់សម្រាកដែលបានដោះស្រាយ', 'name_en' => 'Leave requests processed', 'unit_km' => 'សំណើ', 'unit_en' => 'Requests', 'direction' => 'Min', 'default_target' => 2, 'sort_order' => 8],
            ['code' => 'leave_requests_authorized', 'number' => 9, 'section_code' => 'B', 'section_name_km' => 'ខ. ការគ្រប់គ្រងការឈប់សម្រាក', 'section_name_en' => 'Leave Management', 'name_km' => 'សំណើឈប់សម្រាកដែលបានអនុម័តត្រឹមត្រូវ', 'name_en' => 'Leave requests properly authorized', 'unit_km' => 'សំណើ', 'unit_en' => 'Requests', 'direction' => 'Min', 'default_target' => 2, 'sort_order' => 9],

            // Section C: Staff Discipline
            ['code' => 'internal_rule_violations', 'number' => 10, 'section_code' => 'C', 'section_name_km' => 'គ. វិន័យបុគ្គលិក', 'section_name_en' => 'Staff Discipline', 'name_km' => 'ការបំពានបទបញ្ជាផ្ទៃក្នុង', 'name_en' => 'Internal rule violations', 'unit_km' => 'ករណី', 'unit_en' => 'Cases', 'direction' => 'Max', 'default_target' => 0, 'sort_order' => 10],
            ['code' => 'unauthorized_phone_usage', 'number' => 11, 'section_code' => 'C', 'section_name_km' => 'គ. វិន័យបុគ្គលិក', 'section_name_en' => 'Staff Discipline', 'name_km' => 'ការប្រើទូរស័ព្ទដោយគ្មានការអនុញ្ញាត', 'name_en' => 'Unauthorized phone usage', 'unit_km' => 'ករណី', 'unit_en' => 'Cases', 'direction' => 'Max', 'default_target' => 0, 'sort_order' => 11],
            ['code' => 'disciplinary_cases_followed_up', 'number' => 12, 'section_code' => 'C', 'section_name_km' => 'គ. វិន័យបុគ្គលិក', 'section_name_en' => 'Staff Discipline', 'name_km' => 'ករណីវិន័យដែលបានតាមដាន', 'name_en' => 'Disciplinary cases followed up', 'unit_km' => 'ករណី', 'unit_en' => 'Cases', 'direction' => 'Min', 'default_target' => 2, 'sort_order' => 12],

            // Section D: Staff Performance
            ['code' => 'daily_tasks_completed', 'number' => 13, 'section_code' => 'D', 'section_name_km' => 'ឃ. លទ្ធផលការងារបុគ្គលិក', 'section_name_en' => 'Staff Performance', 'name_km' => 'ការងារប្រចាំថ្ងៃដែលបានបញ្ចប់', 'name_en' => 'Daily tasks completed', 'unit_km' => 'ការងារ', 'unit_en' => 'Tasks', 'direction' => 'Min', 'default_target' => 50, 'sort_order' => 13],
            ['code' => 'staff_achieving_kpis', 'number' => 14, 'section_code' => 'D', 'section_name_km' => 'ឃ. លទ្ធផលការងារបុគ្គលិក', 'section_name_en' => 'Staff Performance', 'name_km' => 'បុគ្គលិកសម្រេច KPI ប្រចាំថ្ងៃ', 'name_en' => 'Staff achieving daily KPIs', 'unit_km' => 'នាក់', 'unit_en' => 'Staff', 'direction' => 'Min', 'default_target' => 17, 'sort_order' => 14],
            ['code' => 'staff_submitting_reports', 'number' => 15, 'section_code' => 'D', 'section_name_km' => 'ឃ. លទ្ធផលការងារបុគ្គលិក', 'section_name_en' => 'Staff Performance', 'name_km' => 'បុគ្គលិកបានដាក់របាយការណ៍ប្រចាំថ្ងៃ', 'name_en' => 'Staff submitting daily reports', 'unit_km' => 'នាក់', 'unit_en' => 'Staff', 'direction' => 'Min', 'default_target' => 17, 'sort_order' => 15],
            ['code' => 'staff_coaching_sessions', 'number' => 16, 'section_code' => 'D', 'section_name_km' => 'ឃ. លទ្ធផលការងារបុគ្គលិក', 'section_name_en' => 'Staff Performance', 'name_km' => 'ការបង្វឹកបុគ្គលិកម្នាក់ទល់ម្នាក់', 'name_en' => 'Staff coaching (1-2-1)', 'unit_km' => 'លើក', 'unit_en' => 'Sessions', 'direction' => 'Min', 'default_target' => 2, 'sort_order' => 16],

            // Section E: HR Operations
            ['code' => 'candidate_interviews', 'number' => 17, 'section_code' => 'E', 'section_name_km' => 'ង. ប្រតិបត្តិការធនធានមនុស្ស', 'section_name_en' => 'HR Operations', 'name_km' => 'បេក្ខជនដែលបានសម្ភាស', 'name_en' => 'Candidate interviews completed', 'unit_km' => 'បេក្ខជន', 'unit_en' => 'Candidates', 'direction' => 'Min', 'default_target' => 3, 'sort_order' => 17],
            ['code' => 'new_employee_onboarding', 'number' => 18, 'section_code' => 'E', 'section_name_km' => 'ង. ប្រតិបត្តិការធនធានមនុស្ស', 'section_name_en' => 'HR Operations', 'name_km' => 'ការណែនាំបុគ្គលិកថ្មី', 'name_en' => 'New employee onboarding', 'unit_km' => 'នាក់', 'unit_en' => 'Staff', 'direction' => 'Min', 'default_target' => 1, 'sort_order' => 18],
            ['code' => 'hr_requests_completed', 'number' => 19, 'section_code' => 'E', 'section_name_km' => 'ង. ប្រតិបត្តិការធនធានមនុស្ស', 'section_name_en' => 'HR Operations', 'name_km' => 'សំណើ HR ដែលបានបញ្ចប់', 'name_en' => 'HR requests completed', 'unit_km' => 'សំណើ', 'unit_en' => 'Requests', 'direction' => 'Min', 'default_target' => 5, 'sort_order' => 19],
            ['code' => 'daily_hr_report_submitted', 'number' => 20, 'section_code' => 'E', 'section_name_km' => 'ង. ប្រតិបត្តិការធនធានមនុស្ស', 'section_name_en' => 'HR Operations', 'name_km' => 'របាយការណ៍ HR ប្រចាំថ្ងៃដែលបានដាក់', 'name_en' => 'Daily HR report submitted', 'unit_km' => 'របាយការណ៍', 'unit_en' => 'Report', 'direction' => 'Min', 'default_target' => 1, 'sort_order' => 20],
        ];
        foreach ($indicatorsData as $ind) {
            HrIndicator::updateOrCreate(['code' => $ind['code']], $ind);
        }

        // 7. Seed 20 Employees
        $employeesSpec = [
            ['EMP-001', 'SRENG SREYNATH', 'ស្រេង ស្រីណាត', 'HQ-PP', 'SLS', 'Sale Executive', 'បុគ្គលិកលក់', 'female'],
            ['EMP-002', 'MORM SOKCHEA', 'មុំ សុខជា', 'HQ-PP', 'OPS', 'Operations Staff', 'បុគ្គលិកប្រតិបត្តិការ', 'male'],
            ['EMP-003', 'LONG THANNAT', 'ឡុង ថាន់ណាត', 'HQ-PP', 'IT', 'System Specialist', 'អ្នកជំនាញប្រព័ន្ធ', 'male'],
            ['EMP-004', 'CHAN DARA', 'ចាន់ ដារ៉ា', 'HQ-PP', 'OPS', 'Operations Lead', 'ប្រធានប្រតិបត្តិការ', 'male'],
            ['EMP-005', 'SREY LEAK', 'ស្រី លក្ខណ៍', 'HQ-PP', 'SLS', 'Sales Supervisor', 'ប្រធានក្រុមលក់', 'female'],
            ['EMP-006', 'VANNA PISETH', 'វណ្ណា ពិសិដ្ឋ', 'HQ-PP', 'FIN', 'Senior Accountant', 'គណនេយ្យករជាន់ខ្ពស់', 'male'],
            ['EMP-007', 'RITHY SOVANN', 'រិទ្ធី សុវណ្ណ', 'HQ-PP', 'IT', 'Web Developer', 'អ្នកអភិវឌ្ឍន៍គេហទំព័រ', 'male'],
            ['EMP-008', 'BOPHA KIM', 'បុប្ផា គឹម', 'HQ-PP', 'CS', 'Customer Care Lead', 'ប្រធានសេវាកម្មអតិថិជន', 'female'],
            ['EMP-009', 'CHEA RATTANA', 'ជា រតនា', 'BR-SR', 'SLS', 'Branch Sales', 'បុគ្គលិកលក់សាខា', 'female'],
            ['EMP-010', 'MEAS SOKHA', 'មាស សុខា', 'BR-SR', 'OPS', 'Store Keeper', 'អ្នករក្សាឃ្លាំង', 'male'],
            ['EMP-011', 'NEANG SOPHEAP', 'នាង សុភាព', 'BR-SR', 'CS', 'Support Agent', 'ភ្នាក់ងារគាំទ្រ', 'female'],
            ['EMP-012', 'HENG VIRAK', 'ហេង វិរៈ', 'BR-BB', 'OPS', 'Field Officer', 'មន្ត្រីប្រចាំតំបន់', 'male'],
            ['EMP-013', 'KIM SREYNEANG', 'គឹម ស្រីនាង', 'BR-BB', 'FIN', 'Accountant', 'គណនេយ្យករ', 'female'],
            ['EMP-014', 'PHAN BUNTHOEUN', 'ផាន ប៊ុនធឿន', 'HQ-PP', 'OPS', 'Logistics Officer', 'មន្ត្រីដឹកជញ្ជូន', 'male'],
            ['EMP-015', 'SOK CHANDY', 'សុខ ចាន់ឌី', 'HQ-PP', 'HR', 'HR Assistant', 'ជំនួយការ HR', 'female'],
            ['EMP-016', 'OUK SAMNANG', 'អ៊ុក សំណាង', 'BR-SR', 'SLS', 'Sales Representative', 'តំណាងផ្នែកលក់', 'male'],
            ['EMP-017', 'LENG MALY', 'ឡេង ម៉ាលី', 'BR-BB', 'CS', 'Receptionist', 'អ្នកទទួលភ្ញៀវ', 'female'],
            ['EMP-018', 'LY SOPHANITH', 'លី សុផានិត', 'HQ-PP', 'SLS', 'Sales Executive', 'បុគ្គលិកលក់', 'male'],
            ['EMP-019', 'MOTH PUTUTDOM', 'ម៉ុត ពុទ្ធឧត្តម', 'HQ-PP', 'FIN', 'Finance Analyst', 'អ្នកវិភាគហិរញ្ញវត្ថុ', 'male'],
            ['EMP-020', 'YOU SEA', 'យូ សៀ', 'BR-BB', 'OPS', 'Operations Assistant', 'ជំនួយការប្រតិបត្តិការ', 'male'],
        ];

        $employees = [];
        foreach ($employeesSpec as $idx => $spec) {
            $employees[] = Employee::firstOrCreate(
                ['employee_code' => $spec[0]],
                [
                    'full_name' => $spec[1],
                    'full_name_km' => $spec[2],
                    'branch_id' => $branches[$spec[3]]->id,
                    'department_id' => $depts[$spec[4]]->id,
                    'position' => $spec[5],
                    'position_km' => $spec[6],
                    'gender' => $spec[7],
                    'phone' => '012 ' . str_pad((string)(200 + $idx * 17), 3, '0', STR_PAD_LEFT) . ' ' . str_pad((string)(410 + $idx * 23), 3, '0', STR_PAD_LEFT),
                    'email' => strtolower(str_replace(' ', '.', $spec[1])) . '@sokha.local',
                    'hire_date' => Carbon::today()->subMonths(6 + $idx * 2)->toDateString(),
                    'status' => 'active',
                    'is_scheduled_default' => true,
                    'shift_start' => '08:00',
                    'shift_end' => '17:00',
                ]
            );
        }

        // Only seed daily operational sample records if none exist yet for today
        $today = Carbon::today()->toDateString();
        if (Attendance::whereDate('work_date', $today)->exists()) {
            return;
        }

        // 8. Seed 6 previous days of history for trend charts
        for ($d = 6; $d >= 1; $d--) {
            $date = Carbon::today()->subDays($d)->toDateString();
            $lateCount = $d % 3 === 0 ? 1 : ($d % 2 === 0 ? 2 : 0);
            $absentCount = $d === 4 ? 1 : 0;

            foreach ($employees as $i => $emp) {
                if ($i < $absentCount) {
                    Attendance::create([
                        'employee_id' => $emp->id,
                        'work_date' => $date,
                        'is_scheduled' => true,
                        'status' => 'absent',
                        'tasks_completed' => 0,
                        'achieved_daily_kpi' => false,
                        'report_submitted' => false,
                        'recorded_by' => $officer->id,
                    ]);
                } elseif ($i < $absentCount + $lateCount) {
                    $lateMin = 10 + ($i * 5);
                    Attendance::create([
                        'employee_id' => $emp->id,
                        'work_date' => $date,
                        'is_scheduled' => true,
                        'status' => 'late',
                        'check_in' => sprintf('08:%02d', $lateMin),
                        'check_out' => '17:05',
                        'check_in_tag' => 'late',
                        'late_minutes' => $lateMin,
                        'tasks_completed' => 2,
                        'achieved_daily_kpi' => true,
                        'report_submitted' => true,
                        'recorded_by' => $officer->id,
                    ]);
                } else {
                    $inMin = 42 + ($i % 15);
                    Attendance::create([
                        'employee_id' => $emp->id,
                        'work_date' => $date,
                        'is_scheduled' => true,
                        'status' => 'present',
                        'check_in' => sprintf('07:%02d', $inMin),
                        'check_out' => '17:02',
                        'check_in_tag' => $inMin < 55 ? 'early' : 'good',
                        'late_minutes' => 0,
                        'tasks_completed' => $i % 3 === 0 ? 3 : 2,
                        'achieved_daily_kpi' => $i !== 14,
                        'report_submitted' => true,
                        'recorded_by' => $officer->id,
                    ]);
                }
            }

            DailyHrReport::create([
                'report_date' => $date,
                'company_name' => $company->company_name,
                'prepared_by' => 'HR Officer',
                'status' => 'submitted',
                'submitted_at' => Carbon::parse($date . ' 17:30:00'),
            ]);
        }

        // 9. Seed TODAY matching Excel "Completed Example" EXACTLY:
        //    - 20 scheduled
        //    - 17 present (14 on time + 3 late totaling 45 min)
        //    - 1 unauthorized early departure
        //    - 1 unauthorized absence (EMP-018)
        //    - 2 approved leave (EMP-019 Annual, EMP-020 Sick)
        //    WAIT: Notice 17 + 1 + 2 = 20! Every employee has a clean status!
        //    - Daily tasks completed = 48 (target 50 -> 96.0% Monitor)
        //    - Staff achieving daily KPIs = 15 (target 17 -> 88.2% Action required)
        //    - Staff submitting daily reports = 16 (target 17 -> 94.1% Action required)
        $todayTasks = [3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 2, 2, 2]; // Sum = 14*3 + 3*2 = 48!

        for ($i = 0; $i < 14; $i++) {
            $checkInMin = 38 + $i;
            $tag = $checkInMin <= 50 ? 'early' : 'good';
            Attendance::create([
                'employee_id' => $employees[$i]->id,
                'work_date' => $today,
                'is_scheduled' => true,
                'status' => 'present',
                'check_in' => sprintf('07:%02d', $checkInMin),
                'check_out' => $i === 13 ? '15:20' : null,
                'check_in_tag' => $tag,
                'late_minutes' => 0,
                'early_departure_unauthorized' => $i === 13, // 1 unauthorized early departure
                'report_submitted' => true, // 14 so far
                'tasks_completed' => $todayTasks[$i],
                'achieved_daily_kpi' => true, // 14 so far
                'notes' => $i === 13 ? 'Left early without supervisor approval' : null,
                'recorded_by' => $officer->id,
            ]);
        }

        // 3 Late arrivals totaling 45 minutes (10 + 15 + 20 = 45)
        $lateData = [
            [14, '08:10', 10, true, true],   // KPI #15, Report #15
            [15, '08:15', 15, false, true],  // Report #16
            [16, '08:20', 20, false, false], // neither -> total KPI=15, Report=16!
        ];
        foreach ($lateData as [$idx, $ci, $mins, $kpi, $rep]) {
            Attendance::create([
                'employee_id' => $employees[$idx]->id,
                'work_date' => $today,
                'is_scheduled' => true,
                'status' => 'late',
                'check_in' => $ci,
                'check_out' => null,
                'check_in_tag' => 'late',
                'late_minutes' => $mins,
                'early_departure_unauthorized' => false,
                'report_submitted' => $rep,
                'tasks_completed' => $todayTasks[$idx],
                'achieved_daily_kpi' => $kpi,
                'notes' => "Arrived {$mins} minutes late",
                'recorded_by' => $officer->id,
            ]);
        }

        // 1 Unauthorized absence (EMP-018)
        Attendance::create([
            'employee_id' => $employees[17]->id,
            'work_date' => $today,
            'is_scheduled' => true,
            'status' => 'absent',
            'tasks_completed' => 0,
            'achieved_daily_kpi' => false,
            'report_submitted' => false,
            'notes' => 'Unexcused absence - pending HR contact',
            'recorded_by' => $officer->id,
        ]);

        // 2 Approved leave (EMP-019 Annual, EMP-020 Sick)
        Attendance::create([
            'employee_id' => $employees[18]->id,
            'work_date' => $today,
            'is_scheduled' => true,
            'status' => 'leave',
            'tasks_completed' => 0,
            'achieved_daily_kpi' => false,
            'report_submitted' => false,
            'notes' => 'Approved Annual leave',
            'recorded_by' => $officer->id,
        ]);
        Attendance::create([
            'employee_id' => $employees[19]->id,
            'work_date' => $today,
            'is_scheduled' => true,
            'status' => 'leave',
            'tasks_completed' => 0,
            'achieved_daily_kpi' => false,
            'report_submitted' => false,
            'notes' => 'Approved Sick leave',
            'recorded_by' => $officer->id,
        ]);

        // 10. Leave Requests (2 processed & properly authorized today)
        LeaveRequest::create([
            'employee_id' => $employees[18]->id,
            'leave_type_id' => $leaveTypes['annual']->id,
            'start_date' => $today,
            'end_date' => $today,
            'days_count' => 1,
            'reason' => 'Family event in province',
            'status' => 'approved',
            'properly_authorized' => true,
            'processed_date' => $today,
            'processed_by' => $admin->id,
            'authorization_notes' => 'Signed by Department Manager',
        ]);
        LeaveRequest::create([
            'employee_id' => $employees[19]->id,
            'leave_type_id' => $leaveTypes['sick']->id,
            'start_date' => $today,
            'end_date' => $today,
            'days_count' => 1,
            'reason' => 'Fever and medical checkup',
            'status' => 'approved',
            'properly_authorized' => true,
            'processed_date' => $today,
            'processed_by' => $admin->id,
            'authorization_notes' => 'Medical note provided',
        ]);

        // 11. Discipline Cases (2 internal rule violations, 1 unauthorized phone usage, 2 followed up)
        DisciplineCase::create([
            'employee_id' => $employees[13]->id,
            'incident_date' => $today,
            'category' => 'internal_rule',
            'severity' => 'medium',
            'description' => 'Left workstation early without supervisor approval.',
            'action_taken' => 'Verbal warning issued and logged.',
            'status' => 'followed_up',
            'followed_up_date' => $today,
            'recorded_by' => $officer->id,
        ]);
        DisciplineCase::create([
            'employee_id' => $employees[15]->id,
            'incident_date' => $today,
            'category' => 'internal_rule',
            'severity' => 'low',
            'description' => 'Missed uniform badge compliance during morning briefing.',
            'action_taken' => 'Reminded policy; replacement badge requested.',
            'status' => 'followed_up',
            'followed_up_date' => $today,
            'recorded_by' => $officer->id,
        ]);
        DisciplineCase::create([
            'employee_id' => $employees[16]->id,
            'incident_date' => $today,
            'category' => 'phone_usage',
            'severity' => 'low',
            'description' => 'Unauthorized personal mobile phone use during peak service hours.',
            'action_taken' => 'Scheduled brief reminder with team lead.',
            'status' => 'open',
            'recorded_by' => $officer->id,
        ]);

        // 12. Coaching Sessions (2 completed today)
        CoachingSession::create([
            'employee_id' => $employees[14]->id,
            'session_date' => $today,
            'coach_name' => 'HR Officer',
            'topic' => 'Time management & morning punctuality',
            'summary' => 'Reviewed commute challenges and agreed on buffer time.',
            'action_plan' => 'Check in 10 min before shift for next 2 weeks.',
            'status' => 'completed',
            'recorded_by' => $officer->id,
        ]);
        CoachingSession::create([
            'employee_id' => $employees[15]->id,
            'session_date' => $today,
            'coach_name' => 'Chan Dara',
            'topic' => 'Daily KPI prioritization',
            'summary' => 'Identified bottlenecks slowing task completion.',
            'action_plan' => 'Use morning task checklist.',
            'status' => 'completed',
            'recorded_by' => $admin->id,
        ]);

        // 13. HR Operations Logs (3 interviews, 1 onboarding, 5 HR requests, 1 daily report)
        foreach (['Sokha Lim - Sales Exec', 'Davin Prak - Accountant', 'Kosal Nhem - IT Support'] as $cand) {
            HrOperationLog::create([
                'log_date' => $today,
                'category' => 'interview',
                'title' => 'Candidate interview completed',
                'reference_person' => $cand,
                'status' => 'completed',
                'recorded_by' => $officer->id,
            ]);
        }
        HrOperationLog::create([
            'log_date' => $today,
            'category' => 'onboarding',
            'title' => 'New employee orientation & system setup',
            'reference_person' => 'Sreyneang Meas (Probation)',
            'status' => 'completed',
            'recorded_by' => $officer->id,
        ]);
        foreach ([
            'Employment certificate issued',
            'Staff ID card replacement',
            'Payroll inquiry resolved',
            'Shift swap approval processed',
            'Insurance enrollment form submitted',
        ] as $req) {
            HrOperationLog::create([
                'log_date' => $today,
                'category' => 'hr_request',
                'title' => $req,
                'status' => 'completed',
                'recorded_by' => $officer->id,
            ]);
        }
        HrOperationLog::create([
            'log_date' => $today,
            'category' => 'daily_report',
            'title' => 'Daily HR Dashboard compiled & submitted',
            'reference_person' => 'Management',
            'status' => 'completed',
            'recorded_by' => $officer->id,
        ]);

        // 14. Today's Daily HR Report + 2 Corrective Actions from Excel Example
        $report = DailyHrReport::create([
            'report_date' => $today,
            'company_name' => $company->company_name,
            'prepared_by' => 'HR Officer',
            'status' => 'submitted',
            'submitted_at' => Carbon::now(),
            'notes' => 'Auto-populated from live HR attendance, leave, discipline, performance, and operations records.',
        ]);

        CorrectiveAction::create([
            'daily_hr_report_id' => $report->id,
            'report_date' => $today,
            'problem_action' => 'Investigate lateness; coach staff',
            'owner' => 'HR Officer',
            'deadline' => 'Today',
            'status' => 'Open',
            'priority' => 'high',
            'created_by' => $officer->id,
        ]);

        CorrectiveAction::create([
            'daily_hr_report_id' => $report->id,
            'report_date' => $today,
            'problem_action' => 'Contact absent employee',
            'owner' => 'HR Officer',
            'deadline' => 'Today',
            'status' => 'Open',
            'priority' => 'high',
            'created_by' => $officer->id,
        ]);
    }
}
