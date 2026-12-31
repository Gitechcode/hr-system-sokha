<!DOCTYPE html>
<html lang="km">
<head>
  <meta charset="utf-8">
  <title>Payslip {{ $payroll->payroll_month }} — {{ $payroll->employee?->full_name }}</title>
  <link rel="stylesheet" href="{{ asset('css/hr-system.css') }}">
  <style>
    body { background: #eef2f6; padding: 1.5rem; }
    .slip {
      max-width: 720px; margin: 0 auto; background: #fff;
      border: 1px solid #cbd5e1; border-top: 8px solid #142c50;
      padding: 2rem; box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    }
    .slip-head {
      display: flex; justify-content: space-between; align-items: flex-start;
      border-bottom: 3px solid #d8b45c; padding-bottom: 1rem; margin-bottom: 1.25rem;
    }
    .slip-table { width: 100%; border-collapse: collapse; margin-bottom: 1.25rem; font-size: 0.9rem; }
    .slip-table th, .slip-table td { border: 1px solid #cbd5e1; padding: 0.52rem 0.75rem; }
    .slip-table th { background: #f1f5f9; text-align: left; }
    .net-box {
      background: #142c50; color: #fff; padding: 0.95rem 1.25rem; border-radius: 6px;
      display: flex; justify-content: space-between; align-items: center; font-size: 1.2rem; font-weight: 800;
    }
    .print-bar { max-width: 720px; margin: 0 auto 1rem; display: flex; justify-content: flex-end; gap: 0.5rem; }
    @media print { body { background: #fff; padding: 0; } .print-bar { display: none; } .slip { box-shadow: none; border: 0; border-top: 6px solid #142c50; } }
  </style>
</head>
<body>
  <div class="print-bar no-print">
    <button type="button" onclick="window.print()" class="btn btn-navy">Print Payslip (បោះពុម្ព)</button>
    <a href="{{ route('payrolls.index', ['month' => $payroll->payroll_month]) }}" class="btn btn-outline">&larr; Back</a>
  </div>

  <article class="slip">
    <header class="slip-head">
      <div>
        <div class="khmer" style="font-size:1.15rem; font-weight:800; color:#142c50;">{{ $company->company_name_km }}</div>
        <div style="font-weight:700;">{{ $company->company_name }}</div>
        <div class="emp-sub">{{ $company->address }} &bull; {{ $company->phone }}</div>
      </div>
      <div style="text-align:right;">
        <div class="khmer" style="font-size:1.1rem; font-weight:800; color:#142c50;">ប័ណ្ណបើកប្រាក់បៀវត្សរ៍ / PAYSLIP</div>
        <div><strong>Month:</strong> {{ $payroll->payroll_month }}</div>
        <div><span class="status-pill {{ $payroll->status === 'paid' ? 'status-achieved' : 'status-monitor' }}">{{ strtoupper($payroll->status) }}</span></div>
      </div>
    </header>

    <table class="slip-table">
      <tr>
        <th style="width:24%;">Employee</th>
        <td><strong>{{ $payroll->employee?->full_name }}</strong> @if($payroll->employee?->full_name_km)<span class="khmer">({{ $payroll->employee->full_name_km }})</span>@endif</td>
        <th style="width:20%;">Code</th>
        <td>{{ $payroll->employee?->employee_code }}</td>
      </tr>
      <tr>
        <th>Position</th>
        <td>{{ $payroll->employee?->position }}</td>
        <th>Department</th>
        <td>{{ $payroll->employee?->department?->name_en }}</td>
      </tr>
    </table>

    <table class="slip-table">
      <thead>
        <tr><th>Earnings / ប្រាក់ចំណូល</th><th style="text-align:right; width:140px;">Amount ($)</th></tr>
      </thead>
      <tbody>
        <tr><td>Base Salary / ប្រាក់ខែគោល</td><td style="text-align:right;">${{ number_format($payroll->base_salary, 2) }}</td></tr>
        <tr><td>Allowance / ប្រាក់ឧបត្ថម្ភ</td><td style="text-align:right;">${{ number_format($payroll->allowance, 2) }}</td></tr>
        <tr><td>Overtime Pay ({{ $payroll->ot_hours }} hrs) / ប្រាក់ថែមម៉ោង</td><td style="text-align:right;">${{ number_format($payroll->ot_pay, 2) }}</td></tr>
        <tr><td>Bonus / ប្រាក់រង្វាន់</td><td style="text-align:right;">${{ number_format($payroll->bonus, 2) }}</td></tr>
      </tbody>
    </table>

    <table class="slip-table">
      <thead>
        <tr><th>Deductions / ការកាត់ប្រាក់</th><th style="text-align:right; width:140px;">Amount ($)</th></tr>
      </thead>
      <tbody>
        <tr><td>Late Deduction ({{ $payroll->late_minutes_total }} min) / កាត់មកយឺត</td><td style="text-align:right; color:#b91c1c;">-${{ number_format($payroll->late_deduction, 2) }}</td></tr>
        <tr><td>Unpaid Leave ({{ $payroll->unpaid_leave_days }} days) / ច្បាប់គ្មានប្រាក់ឈ្នួល</td><td style="text-align:right; color:#b91c1c;">-${{ number_format($payroll->unpaid_leave_deduction, 2) }}</td></tr>
        <tr><td>Other Deductions / ការកាត់ផ្សេងៗ</td><td style="text-align:right; color:#b91c1c;">-${{ number_format($payroll->other_deduction, 2) }}</td></tr>
      </tbody>
    </table>

    <div class="net-box">
      <span class="khmer">ប្រាក់ខែសុទ្ធ / NET SALARY</span>
      <span style="color:#d8b45c;">${{ number_format($payroll->net_salary, 2) }}</span>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:2rem; margin-top:3rem; text-align:center; font-size:0.84rem;">
      <div>
        <div style="border-top:1px solid #334155; padding-top:0.4rem;">Employee Signature / ហត្ថលេខាបុគ្គលិក</div>
      </div>
      <div>
        <div style="border-top:1px solid #334155; padding-top:0.4rem;">HR / Finance Approved / អ្នកអនុម័ត</div>
      </div>
    </div>
  </article>
</body>
</html>
