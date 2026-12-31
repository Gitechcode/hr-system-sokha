@extends('layouts.app')

@section('title', $employee->full_name . ' — Profile')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">{{ $employee->full_name }}</h1>
      <span class="status-pill {{ $employee->status === 'active' ? 'status-achieved' : 'status-monitor' }}">{{ ucfirst($employee->status) }}</span>
      <a href="{{ route('employees.edit', $employee) }}" class="pill-action">Edit Profile</a>
      <a href="{{ route('discipline.index', ['employee_id' => $employee->id]) }}" class="pill-action pill-navy">+ HR Action / Warning</a>
      <a href="{{ route('employees.index') }}" class="btn btn-outline btn-sm">&larr; Directory</a>
    </div>
    <div class="breadcrumb">Dashboard / Employees / {{ $employee->employee_code }}</div>
  </div>

  <div class="dashboard-hero-grid" style="grid-template-columns: 280px 1fr;">
    <!-- Left Card: QR Badge + Quick Info -->
    <div class="panel-card" style="text-align:center; padding:1rem;">
      <img src="{{ $qrSvg }}" alt="QR badge for {{ $employee->full_name }}" style="width:165px; height:165px; border:1px solid #e2e8f0; border-radius:6px; padding:5px; margin:0 auto;">
      <div style="font-weight:800; font-size:1.1rem; color:#142c50; margin-top:0.5rem;">{{ $employee->employee_code }}</div>
      @if($employee->full_name_km)<div class="khmer" style="font-weight:600; color:#334155;">{{ $employee->full_name_km }}</div>@endif
      <div class="emp-sub">{{ $employee->position }}</div>
      <div style="margin-top:0.75rem; text-align:left; font-size:0.82rem; border-top:1px solid #e2e8f0; padding-top:0.7rem;">
        <div><strong>Branch:</strong> {{ $employee->branch?->name_en ?? '—' }}</div>
        <div><strong>Dept:</strong> {{ $employee->department?->name_en ?? '—' }}</div>
        <div><strong>Shift:</strong> {{ $employee->defaultShift?->displayHours() ?? 'Flexible' }}</div>
        <div><strong>Phone:</strong> {{ $employee->phone ?? '—' }}</div>
        <div><strong>Email:</strong> {{ $employee->email ?? '—' }}</div>
        <div><strong>Base Salary:</strong> ${{ number_format($employee->base_salary, 2) }} (+${{ number_format($employee->allowance, 2) }})</div>
      </div>
    </div>

    <!-- Right Tabs / Summary Sections -->
    <div>
      <div class="panel-card">
        <div class="panel-header-blue"><span>Recent Attendance (Last 14 Days)</span></div>
        <div class="table-wrapper" style="max-height:260px;">
          <table class="data-table">
            <thead><tr><th>Date</th><th>Shift</th><th>Status</th><th>In / Out</th><th>Late</th><th>Tasks</th><th>KPI</th></tr></thead>
            <tbody>
              @forelse($employee->attendances as $a)
                <tr>
                  <td>{{ $a->work_date->format('Y-m-d') }}</td>
                  <td>{{ $a->shift?->code ?? '—' }}</td>
                  <td><span class="status-pill {{ $a->status === 'present' ? 'status-achieved' : ($a->status === 'late' ? 'status-monitor' : 'status-action') }}">{{ ucfirst($a->status) }}</span></td>
                  <td>{{ $a->check_in ?? '—' }} / {{ $a->check_out ?? '—' }}</td>
                  <td>{{ $a->late_minutes }}m</td>
                  <td>{{ $a->tasks_completed }}</td>
                  <td>{{ $a->achieved_daily_kpi ? 'Yes' : 'No' }}</td>
                </tr>
              @empty
                <tr><td colspan="7" style="text-align:center; padding:1rem; color:#64748b;">No attendance records.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="split-panels">
        <div class="panel-card">
          <div class="panel-header-light"><span>Disciplinary Cases &amp; Warnings ({{ $employee->disciplineCases->count() }})</span></div>
          <div class="table-wrapper">
            <table class="data-table">
              <thead><tr><th>Date</th><th>Issue</th><th>Action</th></tr></thead>
              <tbody>
                @forelse($employee->disciplineCases as $dc)
                  <tr>
                    <td style="white-space:nowrap;">{{ $dc->incident_date->format('Y-m-d') }}</td>
                    <td>{{ $dc->description }}</td>
                    <td><a href="{{ route('discipline.letter', $dc) }}" target="_blank" class="btn btn-navy btn-sm">Letter</a></td>
                  </tr>
                @empty
                  <tr><td colspan="3" style="text-align:center; padding:1rem; color:#0d8a3e;">Clean record!</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        <div class="panel-card">
          <div class="panel-header-light"><span>Leave &amp; Overtime History</span></div>
          <div class="table-wrapper">
            <table class="data-table">
              <thead><tr><th>Type</th><th>Date</th><th>Qty</th><th>Status</th></tr></thead>
              <tbody>
                @foreach($employee->leaveRequests as $lv)
                  <tr>
                    <td>Leave ({{ $lv->leaveType?->name_en }})</td>
                    <td>{{ $lv->start_date->format('Y-m-d') }}</td>
                    <td>{{ $lv->days_count }}d</td>
                    <td>{{ ucfirst($lv->status) }}</td>
                  </tr>
                @endforeach
                @foreach($employee->overtimes as $ot)
                  <tr>
                    <td>Overtime</td>
                    <td>{{ $ot->ot_date->format('Y-m-d') }}</td>
                    <td>{{ $ot->hours }}h</td>
                    <td>{{ ucfirst($ot->status) }}</td>
                  </tr>
                @endforeach
                @if($employee->leaveRequests->isEmpty() && $employee->overtimes->isEmpty())
                  <tr><td colspan="4" style="text-align:center; padding:1rem; color:#64748b;">No leave or OT records.</td></tr>
                @endif
              </tbody>
            </table>
          </div>
        </div>
      </div>

      @if($employee->payrolls->isNotEmpty())
        <div class="panel-card" style="margin-top:1rem;">
          <div class="panel-header-light"><span>Recent Payslips</span></div>
          <div class="table-wrapper">
            <table class="data-table">
              <thead><tr><th>Month</th><th>Base</th><th>OT</th><th>Deductions</th><th>Net Salary</th><th>Status</th><th>Payslip</th></tr></thead>
              <tbody>
                @foreach($employee->payrolls as $p)
                  <tr>
                    <td><strong>{{ $p->payroll_month }}</strong></td>
                    <td>${{ number_format($p->base_salary, 2) }}</td>
                    <td>${{ number_format($p->ot_pay, 2) }}</td>
                    <td style="color:#b91c1c;">-${{ number_format($p->late_deduction + $p->unpaid_leave_deduction + $p->other_deduction, 2) }}</td>
                    <td><strong>${{ number_format($p->net_salary, 2) }}</strong></td>
                    <td>{{ ucfirst($p->status) }}</td>
                    <td><a href="{{ route('payrolls.payslip', $p) }}" target="_blank" class="btn btn-navy btn-sm">Print</a></td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      @endif
    </div>
  </div>
@endsection
