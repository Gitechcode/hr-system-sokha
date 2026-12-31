<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DisciplineController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\OvertimeController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PerformanceController;
use App\Http\Controllers\RadarController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScanCheckInController;
use App\Http\Controllers\SetupController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\StaffAppController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

// Public Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/locale', [AuthController::class, 'switchLocale'])->name('locale.switch');

// Staff Scan Check-In Kiosk (accessible on entrance tablet / staff phones)
Route::get('/scan', [ScanCheckInController::class, 'index'])->name('scan.index');
Route::post('/scan/submit', [ScanCheckInController::class, 'submit'])->name('scan.submit');

// Staff Mobile App UI (PWA-ready self-service portal)
Route::get('/staff', [StaffAppController::class, 'index'])->name('staff.app');
Route::post('/staff/punch', [StaffAppController::class, 'punch'])->name('staff.punch');
Route::post('/staff/traffic', [StaffAppController::class, 'traffic'])->name('staff.traffic');
Route::post('/staff/leave', [StaffAppController::class, 'storeLeave'])->name('staff.leave');
Route::post('/staff/smart-leave', [StaffAppController::class, 'smartLeave'])->name('staff.smart-leave');
Route::post('/staff/kudos', [StaffAppController::class, 'sendKudos'])->name('staff.kudos');
Route::post('/staff/spin', [StaffAppController::class, 'spinWheel'])->name('staff.spin');
Route::post('/staff/overtime', [StaffAppController::class, 'storeOvertime'])->name('staff.overtime');
Route::post('/staff/feedback', [StaffAppController::class, 'storeFeedback'])->name('staff.feedback');

// Authenticated HR System Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Main Dashboard (CheckinMe style + Daily HR Dashboard 20 KPIs)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::post('/dashboard/save', [DashboardController::class, 'saveReport'])->name('dashboard.save');
    Route::post('/dashboard/sync', [DashboardController::class, 'syncAuto'])->name('dashboard.sync');

    // Corrective Actions (Section G)
    Route::post('/corrective-actions', [DashboardController::class, 'storeCorrectiveAction'])->name('corrective.store');
    Route::patch('/corrective-actions/{correctiveAction}', [DashboardController::class, 'updateCorrectiveAction'])->name('corrective.update');
    Route::get('/corrective-actions/{correctiveAction}/letter', [DashboardController::class, 'printCorrectiveLetter'])->name('corrective.letter');
    Route::delete('/corrective-actions/{correctiveAction}', [DashboardController::class, 'destroyCorrectiveAction'])->name('corrective.destroy');

    // Exports & Printing
    Route::get('/dashboard/export-xlsx', [DashboardController::class, 'exportXlsx'])->name('dashboard.export.xlsx');
    Route::get('/dashboard/export-csv', [DashboardController::class, 'exportCsv'])->name('dashboard.export.csv');
    Route::get('/dashboard/print', [DashboardController::class, 'printReport'])->name('dashboard.print');

    // Employees CRUD, 360° Profile & Printable QR ID Badges
    Route::get('employees/badges', [ScanCheckInController::class, 'badges'])->name('employees.badges');
    Route::resource('employees', EmployeeController::class);

    // Attendances & Daily KPI / Task Recording
    Route::get('/radar', [RadarController::class, 'index'])->name('radar.index');
    Route::post('/radar/kudos', [RadarController::class, 'sendAppreciation'])->name('radar.kudos');
    Route::post('/radar/status', [RadarController::class, 'quickStatus'])->name('radar.status');
    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::post('/attendances/save', [AttendanceController::class, 'bulkSave'])->name('attendances.save');
    Route::post('/attendances/apply-shift', [AttendanceController::class, 'applyShift'])->name('attendances.apply-shift');
    Route::post('/attendances/init-present', [AttendanceController::class, 'quickMarkAllPresent'])->name('attendances.init');

    // Flexible / Rotating Shifts Management
    Route::get('/shifts', [ShiftController::class, 'index'])->name('shifts.index');
    Route::post('/shifts', [ShiftController::class, 'store'])->name('shifts.store');
    Route::patch('/shifts/{shift}/default', [ShiftController::class, 'setDefault'])->name('shifts.default');
    Route::post('/shifts/{shift}/apply-today', [ShiftController::class, 'applyToday'])->name('shifts.apply-today');
    Route::delete('/shifts/{shift}', [ShiftController::class, 'destroy'])->name('shifts.destroy');

    // Leave Management
    Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index');
    Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');
    Route::patch('/leaves/{leaveRequest}/status', [LeaveController::class, 'updateStatus'])->name('leaves.status');
    Route::delete('/leaves/{leaveRequest}', [LeaveController::class, 'destroy'])->name('leaves.destroy');

    // Staff Discipline
    Route::get('/discipline', [DisciplineController::class, 'index'])->name('discipline.index');
    Route::post('/discipline', [DisciplineController::class, 'store'])->name('discipline.store');
    Route::patch('/discipline/{disciplineCase}/status', [DisciplineController::class, 'updateStatus'])->name('discipline.status');
    Route::get('/discipline/{disciplineCase}/letter', [DisciplineController::class, 'printLetter'])->name('discipline.letter');
    Route::delete('/discipline/{disciplineCase}', [DisciplineController::class, 'destroy'])->name('discipline.destroy');

    // Coaching (1-2-1) & HR Operations
    Route::get('/coaching', [PerformanceController::class, 'coaching'])->name('coaching.index');
    Route::post('/coaching', [PerformanceController::class, 'storeCoaching'])->name('coaching.store');
    Route::delete('/coaching/{coachingSession}', [PerformanceController::class, 'destroyCoaching'])->name('coaching.destroy');

    Route::get('/operations', [PerformanceController::class, 'operations'])->name('operations.index');
    Route::post('/operations', [PerformanceController::class, 'storeOperation'])->name('operations.store');
    Route::patch('/operations/{hrOperationLog}/toggle', [PerformanceController::class, 'toggleOperation'])->name('operations.toggle');
    Route::delete('/operations/{hrOperationLog}', [PerformanceController::class, 'destroyOperation'])->name('operations.destroy');

    // Public & Company Holidays
    Route::get('/holidays', [HolidayController::class, 'index'])->name('holidays.index');
    Route::post('/holidays', [HolidayController::class, 'store'])->name('holidays.store');
    Route::delete('/holidays/{holiday}', [HolidayController::class, 'destroy'])->name('holidays.destroy');

    // Overtime Management
    Route::get('/overtimes', [OvertimeController::class, 'index'])->name('overtimes.index');
    Route::post('/overtimes', [OvertimeController::class, 'store'])->name('overtimes.store');
    Route::patch('/overtimes/{overtime}/status', [OvertimeController::class, 'updateStatus'])->name('overtimes.status');
    Route::delete('/overtimes/{overtime}', [OvertimeController::class, 'destroy'])->name('overtimes.destroy');

    // Monthly Payroll & Printable Payslips
    Route::get('/payrolls', [PayrollController::class, 'index'])->name('payrolls.index');
    Route::post('/payrolls/generate', [PayrollController::class, 'generate'])->name('payrolls.generate');
    Route::post('/payrolls/mark-paid', [PayrollController::class, 'markAllPaid'])->name('payrolls.mark-paid');
    Route::patch('/payrolls/{payroll}', [PayrollController::class, 'update'])->name('payrolls.update');
    Route::get('/payrolls/{payroll}/payslip', [PayrollController::class, 'payslip'])->name('payrolls.payslip');
    Route::get('/payrolls/export-csv', [PayrollController::class, 'exportCsv'])->name('payrolls.export.csv');

    // Employee Feedback & Internal Requests
    Route::get('/feedbacks', [FeedbackController::class, 'index'])->name('feedbacks.index');
    Route::post('/feedbacks', [FeedbackController::class, 'store'])->name('feedbacks.store');
    Route::patch('/feedbacks/{feedback}/respond', [FeedbackController::class, 'respond'])->name('feedbacks.respond');
    Route::delete('/feedbacks/{feedback}', [FeedbackController::class, 'destroy'])->name('feedbacks.destroy');

    // User Accounts Management
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
    Route::patch('/users/{user}', [UserManagementController::class, 'updateRole'])->name('users.update');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');

    // Reports & Trends
    Route::get('/reports', [ReportController::class, 'trends'])->name('reports.index');

    // Setup: Branches, Departments, Company Settings & Default Targets
    Route::get('/setup', [SetupController::class, 'index'])->name('setup.index');
    Route::post('/setup/branches', [SetupController::class, 'storeBranch'])->name('setup.branches.store');
    Route::delete('/setup/branches/{branch}', [SetupController::class, 'destroyBranch'])->name('setup.branches.destroy');
    Route::post('/setup/departments', [SetupController::class, 'storeDepartment'])->name('setup.departments.store');
    Route::delete('/setup/departments/{department}', [SetupController::class, 'destroyDepartment'])->name('setup.departments.destroy');

    Route::get('/settings', [ReportController::class, 'settings'])->name('settings.index');
    Route::post('/settings', [ReportController::class, 'updateSettings'])->name('settings.update');
    Route::post('/settings/targets', [ReportController::class, 'updateIndicatorTargets'])->name('settings.targets');
});
