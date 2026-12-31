<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\CompanySetting;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Overtime;
use App\Models\Payroll;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PayrollController extends Controller
{
    public function index(Request $request): View
    {
        $month = $request->input('month', date('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        $payrolls = Payroll::with(['employee.department', 'employee.branch'])
            ->where('payroll_month', $month)
            ->orderBy('employee_id')
            ->get();

        $totals = [
            'base' => $payrolls->sum('base_salary'),
            'allowance' => $payrolls->sum('allowance'),
            'ot_pay' => $payrolls->sum('ot_pay'),
            'bonus' => $payrolls->sum('bonus'),
            'deductions' => $payrolls->sum('late_deduction') + $payrolls->sum('unpaid_leave_deduction') + $payrolls->sum('other_deduction'),
            'net' => $payrolls->sum('net_salary'),
        ];

        return view('payrolls.index', [
            'month' => $month,
            'payrolls' => $payrolls,
            'totals' => $totals,
        ]);
    }

    /**
     * 1-Click Auto-Generate Monthly Payroll for all active employees using:
     *   - base_salary & allowance from employee record
     *   - approved overtime hours * (base_salary / 208) * multiplier
     *   - unpaid leave days * (base_salary / 26)
     *   - late minutes * (hourly_rate / 60)
     */
    public function generate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'payroll_month' => ['required', 'regex:/^\d{4}-\d{2}$/'],
        ]);

        $month = $validated['payroll_month'];
        $employees = Employee::whereIn('status', ['active', 'probation'])->orderBy('employee_code')->get();
        $unpaidTypeIds = LeaveType::where('is_paid', false)->pluck('id');

        $count = 0;
        foreach ($employees as $emp) {
            $base = (float) ($emp->base_salary ?? 350);
            $allowance = (float) ($emp->allowance ?? 0);
            $hourlyRate = $base / 208; // Standard 26 days x 8 hrs
            $dailyRate = $base / 26;

            // Approved OT hours in month
            $ots = Overtime::where('employee_id', $emp->id)
                ->where('status', 'approved')
                ->where('ot_date', 'like', $month . '%')
                ->get();
            $otHours = (float) $ots->sum('hours');
            $otPay = round($ots->sum(fn ($ot) => $ot->hours * $hourlyRate * $ot->multiplier), 2);

            // Late minutes in month
            $lateMins = (int) Attendance::where('employee_id', $emp->id)
                ->where('work_date', 'like', $month . '%')
                ->sum('late_minutes');
            $lateDeduction = round(($lateMins / 60) * $hourlyRate, 2);

            // Unpaid leave days in month
            $unpaidDays = (float) LeaveRequest::where('employee_id', $emp->id)
                ->where('status', 'approved')
                ->whereIn('leave_type_id', $unpaidTypeIds)
                ->where('start_date', 'like', $month . '%')
                ->sum('days_count');
            $unpaidDeduction = round($unpaidDays * $dailyRate, 2);

            $existing = Payroll::where('payroll_month', $month)
                ->where('employee_id', $emp->id)
                ->first();

            $bonus = $existing?->bonus ?? 0;
            $otherDed = $existing?->other_deduction ?? 0;
            $net = round($base + $allowance + $otPay + $bonus - $lateDeduction - $unpaidDeduction - $otherDed, 2);

            Payroll::updateOrCreate(
                ['payroll_month' => $month, 'employee_id' => $emp->id],
                [
                    'base_salary' => $base,
                    'allowance' => $allowance,
                    'ot_hours' => $otHours,
                    'ot_pay' => $otPay,
                    'bonus' => $bonus,
                    'late_minutes_total' => $lateMins,
                    'late_deduction' => $lateDeduction,
                    'unpaid_leave_days' => $unpaidDays,
                    'unpaid_leave_deduction' => $unpaidDeduction,
                    'other_deduction' => $otherDed,
                    'net_salary' => max(0, $net),
                    'status' => $existing?->status ?? 'draft',
                    'generated_by' => Auth::id(),
                ]
            );
            $count++;
        }

        return redirect()
            ->route('payrolls.index', ['month' => $month])
            ->with('success', "Generated payroll for {$count} employees for {$month}! / បានគណនាប្រាក់បៀវត្សរ៍ {$count} នាក់។");
    }

    public function update(Request $request, Payroll $payroll): RedirectResponse
    {
        $validated = $request->validate([
            'bonus' => ['required', 'numeric', 'min:0'],
            'other_deduction' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,approved,paid'],
        ]);

        $net = $payroll->base_salary + $payroll->allowance + $payroll->ot_pay + (float) $validated['bonus']
            - $payroll->late_deduction - $payroll->unpaid_leave_deduction - (float) $validated['other_deduction'];

        $payroll->update([
            'bonus' => (float) $validated['bonus'],
            'other_deduction' => (float) $validated['other_deduction'],
            'net_salary' => max(0, round($net, 2)),
            'status' => $validated['status'],
            'paid_date' => $validated['status'] === 'paid' ? ($payroll->paid_date ?? date('Y-m-d')) : null,
        ]);

        return back()->with('success', 'Payroll row updated.');
    }

    public function markAllPaid(Request $request): RedirectResponse
    {
        $month = $request->input('month', date('Y-m'));
        Payroll::where('payroll_month', $month)->update([
            'status' => 'paid',
            'paid_date' => date('Y-m-d'),
        ]);

        return back()->with('success', "Marked all payrolls for {$month} as PAID.");
    }

    public function payslip(Payroll $payroll): View
    {
        $payroll->load(['employee.department', 'employee.branch']);

        return view('payrolls.payslip', [
            'payroll' => $payroll,
            'company' => CompanySetting::current(),
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $month = $request->input('month', date('Y-m'));
        $payrolls = Payroll::with('employee.department')
            ->where('payroll_month', $month)
            ->orderBy('employee_id')
            ->get();

        return response()->streamDownload(function () use ($payrolls, $month) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Payroll Month', $month]);
            fputcsv($out, ['Code', 'Employee Name', 'Department', 'Base Salary ($)', 'Allowance ($)', 'OT Hours', 'OT Pay ($)', 'Bonus ($)', 'Late Min', 'Late Ded ($)', 'Unpaid Leave Days', 'Unpaid Ded ($)', 'Other Ded ($)', 'Net Salary ($)', 'Status']);

            foreach ($payrolls as $p) {
                fputcsv($out, [
                    $p->employee?->employee_code,
                    $p->employee?->full_name,
                    $p->employee?->department?->name_en,
                    $p->base_salary,
                    $p->allowance,
                    $p->ot_hours,
                    $p->ot_pay,
                    $p->bonus,
                    $p->late_minutes_total,
                    $p->late_deduction,
                    $p->unpaid_leave_days,
                    $p->unpaid_leave_deduction,
                    $p->other_deduction,
                    $p->net_salary,
                    ucfirst($p->status),
                ]);
            }
            fclose($out);
        }, "Payroll_{$month}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
