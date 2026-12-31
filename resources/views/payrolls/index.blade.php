@extends('layouts.app')

@section('title', 'Payrolls')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">Monthly Payroll</h1>
      <span class="status-pill status-achieved khmer">ប្រាក់បៀវត្សរ៍ប្រចាំខែ</span>
      <a href="{{ route('payrolls.export.csv', ['month' => $month]) }}" class="pill-action pill-green">Export Payroll CSV</a>
    </div>
    <div class="breadcrumb">Dashboard / Payrolls / {{ $month }}</div>
  </div>

  <!-- Summary Stat Cards -->
  <div class="stat-cards-grid" style="grid-template-columns: repeat(4, minmax(0, 1fr)); margin-block-end:1.15rem;">
    <div class="stat-card bg-blue" style="min-height:90px;">
      <div class="stat-card-label">Base Salaries</div>
      <div class="stat-card-value">${{ number_format($totals['base'], 2) }}</div>
    </div>
    <div class="stat-card bg-green" style="min-height:90px;">
      <div class="stat-card-label">Allowances &amp; OT</div>
      <div class="stat-card-value">${{ number_format($totals['allowance'] + $totals['ot_pay'] + $totals['bonus'], 2) }}</div>
    </div>
    <div class="stat-card bg-red" style="min-height:90px;">
      <div class="stat-card-label">Deductions (Late/Unpaid)</div>
      <div class="stat-card-value">-${{ number_format($totals['deductions'], 2) }}</div>
    </div>
    <div class="stat-card bg-slate" style="min-height:90px; background:#142c50;">
      <div class="stat-card-label">Total Net Payroll</div>
      <div class="stat-card-value">${{ number_format($totals['net'], 2) }}</div>
    </div>
  </div>

  <div class="panel-card">
    <div class="panel-header-light">
      <form method="GET" action="{{ route('payrolls.index') }}" class="toolbar-group">
        <label for="pay-month" style="font-weight:700;">Month:</label>
        <input type="month" id="pay-month" name="month" value="{{ $month }}" style="padding:0.38rem 0.65rem; border:1px solid #ced4da; border-radius:4px;">
        <button type="submit" class="btn btn-outline btn-sm">Load Month</button>
      </form>

      <div class="toolbar-group">
        <form method="POST" action="{{ route('payrolls.generate') }}">
          @csrf
          <input type="hidden" name="payroll_month" value="{{ $month }}">
          <button type="submit" class="btn btn-primary btn-sm">&#9889; Generate / Recalculate Payroll ({{ $month }})</button>
        </form>
        @if($payrolls->isNotEmpty())
          <form method="POST" action="{{ route('payrolls.mark-paid') }}" onsubmit="return confirm('Mark ALL employees as PAID for {{ $month }}?');">
            @csrf
            <input type="hidden" name="month" value="{{ $month }}">
            <button type="submit" class="btn btn-success btn-sm">Mark All Paid</button>
          </form>
        @endif
      </div>
    </div>

    <div tabindex="0" role="region" aria-label="Monthly payroll table" class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th>Employee</th>
            <th style="text-align:right;">Base ($)</th>
            <th style="text-align:right;">Allowance</th>
            <th style="text-align:right;">OT Pay</th>
            <th style="text-align:right;">Late / Unpaid Ded</th>
            <th style="text-align:center;">Bonus ($)</th>
            <th style="text-align:center;">Other Ded ($)</th>
            <th style="text-align:right;">Net Salary</th>
            <th>Status &amp; Save</th>
            <th>Payslip</th>
          </tr>
        </thead>
        <tbody>
          @forelse($payrolls as $p)
            <tr>
              <td>
                <div class="emp-name-bold">{{ $p->employee?->full_name }}</div>
                <div class="emp-sub">{{ $p->employee?->employee_code }} &bull; {{ $p->employee?->department?->name_en }}</div>
              </td>
              <td style="text-align:right;">${{ number_format($p->base_salary, 2) }}</td>
              <td style="text-align:right;">${{ number_format($p->allowance, 2) }}</td>
              <td style="text-align:right;">
                ${{ number_format($p->ot_pay, 2) }}
                @if($p->ot_hours > 0)<div class="emp-sub">{{ $p->ot_hours }} hrs</div>@endif
              </td>
              <td style="text-align:right; color:#b91c1c;">
                -${{ number_format($p->late_deduction + $p->unpaid_leave_deduction, 2) }}
                <div class="emp-sub">{{ $p->late_minutes_total }}m late / {{ $p->unpaid_leave_days }}d</div>
              </td>
              <td style="text-align:center;">
                <input type="number" step="0.01" min="0" name="bonus" form="pay-form-{{ $p->id }}" value="{{ $p->bonus }}" style="width:72px; padding:0.24rem; border:1px solid #ced4da; border-radius:4px; text-align:right;" aria-label="Bonus {{ $p->employee?->full_name }}">
              </td>
              <td style="text-align:center;">
                <input type="number" step="0.01" min="0" name="other_deduction" form="pay-form-{{ $p->id }}" value="{{ $p->other_deduction }}" style="width:72px; padding:0.24rem; border:1px solid #ced4da; border-radius:4px; text-align:right;" aria-label="Other deduction {{ $p->employee?->full_name }}">
              </td>
              <td style="text-align:right;">
                <strong style="color:#0f172a;">${{ number_format($p->net_salary, 2) }}</strong>
              </td>
              <td style="white-space:nowrap;">
                <form id="pay-form-{{ $p->id }}" method="POST" action="{{ route('payrolls.update', $p) }}" style="display:flex; gap:0.25rem; align-items:center;">
                  @csrf @method('PATCH')
                  <select name="status" style="padding:0.24rem; border:1px solid #ced4da; border-radius:4px; font-size:0.78rem;" aria-label="Payroll status {{ $p->employee?->full_name }}">
                    <option value="draft" @selected($p->status === 'draft')>Draft</option>
                    <option value="approved" @selected($p->status === 'approved')>Approved</option>
                    <option value="paid" @selected($p->status === 'paid')>Paid</option>
                  </select>
                  <button type="submit" class="btn btn-primary btn-sm" style="padding:0.22rem 0.45rem;">OK</button>
                </form>
              </td>
              <td>
                <a href="{{ route('payrolls.payslip', $p) }}" target="_blank" rel="noopener" class="btn btn-navy btn-sm">Payslip</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="10" style="text-align:center; padding:2rem; color:#64748b;">
                No payroll generated for <strong>{{ $month }}</strong> yet. Click <strong>Generate / Recalculate Payroll</strong> above!
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
