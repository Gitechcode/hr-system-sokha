@extends('layouts.app')

@section('title', 'Attendances')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">Attendances &amp; Daily KPIs</h1>
      <span class="status-pill status-recorded khmer">វត្តមាន និងលទ្ធផលការងារប្រចាំថ្ងៃ</span>
      <a href="{{ route('scan.index') }}" target="_blank" rel="noopener" class="pill-action pill-green">Scan Check-In Kiosk</a>
      <a href="{{ route('shifts.index') }}" class="pill-action pill-navy">Manage Shifts</a>
    </div>
    <div class="breadcrumb">Dashboard / Attendances / {{ $date }}</div>
  </div>

  <!-- 1-Click Rotating Shift Bar (Easy switch 8AM-5PM <-> 10AM-7PM <-> Flexible!) -->
  <div class="panel-card" style="padding:0.75rem 1rem; background:#eff6ff; border-color:#bfdbfe;">
    <form method="POST" action="{{ route('attendances.apply-shift') }}" style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.75rem;">
      @csrf
      <input type="hidden" name="work_date" value="{{ $date }}">
      <input type="hidden" name="branch_id" value="{{ $selectedBranchId }}">
      <div class="khmer" style="font-size:0.86rem; color:#1e3a8a;">
        <strong>1-Click Switch Shift / ប្ដូរវេនការងារថ្ងៃនេះទាំងអស់:</strong>
        Switch all staff from 8AM–5PM to 10AM–7PM (or Flexible) and auto-recalculate late minutes!
      </div>
      <div style="display:flex; gap:0.5rem; align-items:center; flex-wrap:wrap;">
        <select name="shift_id" style="padding:0.38rem 0.65rem; border:1px solid #93c5fd; border-radius:4px; background:#fff;" aria-label="Choose shift to apply to all">
          @foreach($shifts as $sh)
            <option value="{{ $sh->id }}">{{ $sh->name_en }} ({{ $sh->displayHours() }})</option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Apply Shift to All</button>
      </div>
    </form>
  </div>

  <div class="panel-card">
    <div class="panel-header-light">
      <search>
        <form method="GET" action="{{ route('attendances.index') }}" class="toolbar-group">
          <label for="att-date" style="font-weight:600; font-size:0.84rem;">Date:</label>
          <input type="date" id="att-date" name="date" value="{{ $date }}" style="padding:0.4rem 0.65rem; border:1px solid #ced4da; border-radius:4px;">

          <label for="att-branch" style="font-weight:600; font-size:0.84rem;">Branch:</label>
          <select id="att-branch" name="branch_id" style="padding:0.4rem 0.65rem; border:1px solid #ced4da; border-radius:4px;">
            <option value="">All Branches</option>
            @foreach($branches as $b)
              <option value="{{ $b->id }}" @selected($selectedBranchId === $b->id)>{{ $b->name_en }}</option>
            @endforeach
          </select>

          <button type="submit" class="btn btn-primary btn-sm">Load Date</button>
        </form>
      </search>

      <form method="POST" action="{{ route('attendances.init') }}">
        @csrf
        <input type="hidden" name="work_date" value="{{ $date }}">
        <button type="submit" class="btn btn-success btn-sm">Initialize Missing as Present</button>
      </form>
    </div>

    <form method="POST" action="{{ route('attendances.save') }}">
      @csrf
      <input type="hidden" name="work_date" value="{{ $date }}">

      <div tabindex="0" role="region" aria-label="Daily attendance entry table" class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th scope="col">Employee</th>
              <th scope="col">Shift / វេន</th>
              <th scope="col" style="text-align:center;">Sched</th>
              <th scope="col">Status</th>
              <th scope="col">Check In</th>
              <th scope="col">Check Out</th>
              <th scope="col">Late (min)</th>
              <th scope="col" style="text-align:center;">Early<br>Out</th>
              <th scope="col" style="text-align:center;">Tasks</th>
              <th scope="col" style="text-align:center;">KPI</th>
              <th scope="col" style="text-align:center;">Report</th>
              <th scope="col">Notes</th>
            </tr>
          </thead>
          <tbody>
            @foreach($employees as $emp)
              @php
                $att = $attendances->get($emp->id);
                $rowShiftId = $att?->shift_id ?? $emp->default_shift_id;
              @endphp
              <tr>
                <td style="min-width:170px;">
                  <div class="emp-name-bold">{{ $emp->full_name }}</div>
                  <div class="emp-sub">{{ $emp->employee_code }} &bull; {{ $emp->branch?->name_en ?? 'HQ' }}</div>
                </td>
                <td>
                  <select name="rows[{{ $emp->id }}][shift_id]" style="padding:0.28rem; border:1px solid #ced4da; border-radius:4px; font-size:0.78rem; max-width:135px;" aria-label="Shift {{ $emp->full_name }}">
                    @foreach($shifts as $sh)
                      <option value="{{ $sh->id }}" @selected($rowShiftId === $sh->id)>{{ $sh->code }} ({{ $sh->displayHours() }})</option>
                    @endforeach
                  </select>
                </td>
                <td style="text-align:center;">
                  <input type="checkbox" name="rows[{{ $emp->id }}][is_scheduled]" value="1" @checked($att ? $att->is_scheduled : $emp->is_scheduled_default) aria-label="Scheduled {{ $emp->full_name }}">
                </td>
                <td>
                  <select name="rows[{{ $emp->id }}][status]" style="padding:0.3rem; border:1px solid #ced4da; border-radius:4px;" aria-label="Status {{ $emp->full_name }}">
                    @foreach(['present' => 'Present', 'late' => 'Late', 'absent' => 'Absent', 'leave' => 'Leave', 'day_off' => 'Dayoff', 'holiday' => 'Holiday'] as $val => $lbl)
                      <option value="{{ $val }}" @selected(($att?->status ?? 'present') === $val)>{{ $lbl }}</option>
                    @endforeach
                  </select>
                </td>
                <td>
                  <input type="time" name="rows[{{ $emp->id }}][check_in]" value="{{ $att?->check_in }}" style="padding:0.28rem; border:1px solid #ced4da; border-radius:4px;" aria-label="Check in {{ $emp->full_name }}">
                </td>
                <td>
                  <input type="time" name="rows[{{ $emp->id }}][check_out]" value="{{ $att?->check_out }}" style="padding:0.28rem; border:1px solid #ced4da; border-radius:4px;" aria-label="Check out {{ $emp->full_name }}">
                </td>
                <td>
                  <input type="number" min="0" name="rows[{{ $emp->id }}][late_minutes]" value="{{ $att?->late_minutes ?? 0 }}" style="width:62px; padding:0.28rem; border:1px solid #ced4da; border-radius:4px; text-align:center;" aria-label="Late minutes {{ $emp->full_name }}">
                </td>
                <td style="text-align:center;">
                  <input type="checkbox" name="rows[{{ $emp->id }}][early_departure_unauthorized]" value="1" @checked($att?->early_departure_unauthorized) aria-label="Unauthorized early departure {{ $emp->full_name }}">
                </td>
                <td style="text-align:center;">
                  <input type="number" min="0" name="rows[{{ $emp->id }}][tasks_completed]" value="{{ $att?->tasks_completed ?? 0 }}" style="width:56px; padding:0.28rem; border:1px solid #ced4da; border-radius:4px; text-align:center;" aria-label="Tasks completed {{ $emp->full_name }}">
                </td>
                <td style="text-align:center;">
                  <input type="checkbox" name="rows[{{ $emp->id }}][achieved_daily_kpi]" value="1" @checked($att?->achieved_daily_kpi) aria-label="Achieved KPI {{ $emp->full_name }}">
                </td>
                <td style="text-align:center;">
                  <input type="checkbox" name="rows[{{ $emp->id }}][report_submitted]" value="1" @checked($att?->report_submitted) aria-label="Report submitted {{ $emp->full_name }}">
                </td>
                <td>
                  <input type="text" name="rows[{{ $emp->id }}][notes]" value="{{ $att?->notes }}" placeholder="Optional note" style="min-width:110px; padding:0.28rem 0.45rem; border:1px solid #ced4da; border-radius:4px;" aria-label="Notes {{ $emp->full_name }}">
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="panel-body" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem; background:#f8fafc; border-top:1px solid #dee2e6;">
        <label style="display:flex; align-items:center; gap:0.45rem; font-size:0.84rem; color:#1e293b; font-weight:600;">
          <input type="checkbox" name="auto_calc_late" value="1" checked>
          Auto-calculate Late minutes from each row's Shift (uncheck for manual override)
        </label>
        <div style="display:flex; gap:0.5rem;">
          <a href="{{ route('dashboard', ['date' => $date]) }}" class="btn btn-outline">View Dashboard</a>
          <button type="submit" class="btn btn-primary">Save Attendance Sheet</button>
        </div>
      </div>
    </form>
  </div>
@endsection
