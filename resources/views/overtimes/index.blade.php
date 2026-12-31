@extends('layouts.app')

@section('title', 'Overtime Management')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">Overtime Management</h1>
      <span class="status-pill status-monitor khmer">ការគ្រប់គ្រងម៉ោងបន្ថែម (OT)</span>
      <span class="status-pill status-achieved">Approved This Month: {{ number_format($approvedHoursMonth, 1) }} hrs</span>
      @if($pendingCount > 0)
        <span class="status-pill status-action">Pending: {{ $pendingCount }}</span>
      @endif
    </div>
    <div class="breadcrumb">Dashboard / Overtime</div>
  </div>

  <div class="panel-card">
    <div class="panel-header-blue"><span>Record / Request Overtime (OT)</span></div>
    <form method="POST" action="{{ route('overtimes.store') }}" class="panel-body">
      @csrf
      <div class="form-grid-4">
        <div class="field">
          <label for="ot-emp">Employee *</label>
          <select id="ot-emp" name="employee_id" required>
            @foreach($employees as $emp)
              <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->employee_code }})</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="ot-date">OT Date *</label>
          <input type="date" id="ot-date" name="ot_date" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="field">
          <label for="ot-start">Start Time *</label>
          <input type="time" id="ot-start" name="start_time" value="17:00" required>
        </div>
        <div class="field">
          <label for="ot-end">End Time *</label>
          <input type="time" id="ot-end" name="end_time" value="19:00" required>
        </div>
      </div>

      <div class="form-grid-3">
        <div class="field">
          <label for="ot-type">OT Rate Type *</label>
          <select id="ot-type" name="ot_type" required>
            <option value="normal_1_5">Normal OT (1.5x rate)</option>
            <option value="night_2_0">Night OT (2.0x rate)</option>
            <option value="holiday_2_0">Holiday / Sunday OT (2.0x rate)</option>
          </select>
        </div>
        <div class="field">
          <label for="ot-status">Status</label>
          <select id="ot-status" name="status">
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
          </select>
        </div>
        <div class="field">
          <label for="ot-reason">Reason</label>
          <input type="text" id="ot-reason" name="reason" placeholder="Project deadline, closing stock...">
        </div>
      </div>

      <button type="submit" class="btn btn-primary">+ Save Overtime Request</button>
    </form>
  </div>

  <div class="panel-card">
    <div class="panel-header-light">
      <span>Overtime Requests (feeds automatically into Payroll!)</span>
      <form method="GET" action="{{ route('overtimes.index') }}" class="toolbar-group">
        <select name="status" style="padding:0.35rem 0.6rem; border:1px solid #ced4da; border-radius:4px;" aria-label="Filter OT status">
          <option value="">All Statuses</option>
          @foreach(['pending', 'approved', 'rejected'] as $st)
            <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-outline btn-sm">Filter</button>
      </form>
    </div>

    <div tabindex="0" role="region" aria-label="Overtime list" class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th>Date</th>
            <th>Employee</th>
            <th>Time</th>
            <th style="text-align:center;">Hours</th>
            <th>Rate</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($overtimes as $ot)
            <tr>
              <td><strong>{{ $ot->ot_date->format('Y-m-d') }}</strong></td>
              <td>
                <div class="emp-name-bold">{{ $ot->employee?->full_name }}</div>
                <div class="emp-sub">{{ $ot->employee?->department?->name_en }}</div>
              </td>
              <td>{{ $ot->start_time }} – {{ $ot->end_time }}</td>
              <td style="text-align:center; font-weight:700;">{{ number_format($ot->hours, 2) }}</td>
              <td>{{ $ot->typeLabel() }}</td>
              <td>{{ $ot->reason ?? '—' }}</td>
              <td>
                <span class="status-pill {{ $ot->status === 'approved' ? 'status-achieved' : ($ot->status === 'pending' ? 'status-monitor' : 'status-action') }}">
                  {{ ucfirst($ot->status) }}
                </span>
              </td>
              <td style="white-space:nowrap;">
                @if($ot->status === 'pending')
                  <form method="POST" action="{{ route('overtimes.status', $ot) }}" style="display:inline;">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="approved">
                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                  </form>
                  <form method="POST" action="{{ route('overtimes.status', $ot) }}" style="display:inline;">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="rejected">
                    <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                  </form>
                @endif
                <form method="POST" action="{{ route('overtimes.destroy', $ot) }}" style="display:inline;" onsubmit="return confirm('Delete overtime record?');">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-outline btn-sm">&times;</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" style="text-align:center; padding:1.5rem; color:#64748b;">No overtime records yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="panel-body pagination-wrap" style="padding-top:0.25rem;">{{ $overtimes->links() }}</div>
  </div>
@endsection
