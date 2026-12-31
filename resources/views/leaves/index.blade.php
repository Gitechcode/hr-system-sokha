@extends('layouts.app')

@section('title', 'Leave Management')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">Leave Management</h1>
      <span class="status-pill status-recorded khmer">ការគ្រប់គ្រងការឈប់សម្រាក</span>
    </div>
    <div class="breadcrumb">Dashboard / Leave</div>
  </div>

  <div class="panel-card">
    <div class="panel-header-blue"><span>Submit / Record Leave Request</span></div>
    <form method="POST" action="{{ route('leaves.store') }}" class="panel-body">
      @csrf
      <div class="form-grid-4">
        <div class="field">
          <label for="leave-emp">Employee <span style="color:#dc3545;">*</span></label>
          <select id="leave-emp" name="employee_id" required>
            @foreach($employees as $emp)
              <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->employee_code }})</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="leave-type">Leave Type <span style="color:#dc3545;">*</span></label>
          <select id="leave-type" name="leave_type_id" required>
            @foreach($leaveTypes as $lt)
              <option value="{{ $lt->id }}">{{ $lt->name_en }} / {{ $lt->name_km }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="leave-start">Start Date <span style="color:#dc3545;">*</span></label>
          <input type="date" id="leave-start" name="start_date" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="field">
          <label for="leave-end">End Date <span style="color:#dc3545;">*</span></label>
          <input type="date" id="leave-end" name="end_date" value="{{ date('Y-m-d') }}" required>
        </div>
      </div>

      <div class="form-grid-3">
        <div class="field">
          <label for="leave-status">Status</label>
          <select id="leave-status" name="status">
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
          </select>
        </div>
        <div class="field">
          <label for="leave-reason">Reason</label>
          <input type="text" id="leave-reason" name="reason" placeholder="Reason for leave">
        </div>
        <div class="field" style="display:flex; align-items:center; gap:0.5rem; padding-top:1.5rem;">
          <input type="checkbox" id="leave-auth" name="properly_authorized" value="1" checked>
          <label for="leave-auth" style="margin:0;">Properly authorized (signed)</label>
        </div>
      </div>

      <button type="submit" class="btn btn-primary">+ Save Leave Request</button>
    </form>
  </div>

  <div class="panel-card">
    <div class="panel-header-light">
      <span>Leave Requests</span>
      <form method="GET" action="{{ route('leaves.index') }}" class="toolbar-group">
        <select name="status" style="padding:0.35rem 0.6rem; border:1px solid #ced4da; border-radius:4px;" aria-label="Filter by status">
          <option value="">All Statuses</option>
          @foreach(['pending', 'approved', 'rejected', 'cancelled'] as $st)
            <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-outline btn-sm">Filter</button>
      </form>
    </div>

    <div tabindex="0" role="region" aria-label="Leave requests list" class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th scope="col">Employee</th>
            <th scope="col">Leave Type</th>
            <th scope="col">Dates</th>
            <th scope="col">Days</th>
            <th scope="col">Reason</th>
            <th scope="col">Status</th>
            <th scope="col">Authorized</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($leaves as $lv)
            <tr>
              <td>
                <div class="emp-name-bold">{{ $lv->employee?->full_name }}</div>
                <div class="emp-sub">{{ $lv->employee?->department?->name_en }}</div>
              </td>
              <td class="khmer">{{ $lv->leaveType?->name_en }}<div class="emp-sub">{{ $lv->leaveType?->name_km }}</div></td>
              <td>{{ $lv->start_date->format('Y-m-d') }} to {{ $lv->end_date->format('Y-m-d') }}</td>
              <td style="text-align:center; font-weight:700;">{{ $lv->days_count }}</td>
              <td>{{ $lv->reason ?? '—' }}</td>
              <td>
                <span class="status-pill {{ $lv->status === 'approved' ? 'status-achieved' : ($lv->status === 'pending' ? 'status-monitor' : 'status-action') }}">
                  {{ ucfirst($lv->status) }}
                </span>
              </td>
              <td style="text-align:center;">{{ $lv->properly_authorized ? 'Yes' : 'No' }}</td>
              <td style="white-space:nowrap;">
                @if($lv->status === 'pending')
                  <form method="POST" action="{{ route('leaves.status', $lv) }}" style="display:inline;">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="approved">
                    <input type="hidden" name="properly_authorized" value="1">
                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                  </form>
                  <form method="POST" action="{{ route('leaves.status', $lv) }}" style="display:inline;">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="rejected">
                    <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                  </form>
                @endif
                <form method="POST" action="{{ route('leaves.destroy', $lv) }}" style="display:inline;" onsubmit="return confirm('Delete this leave request?');">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-outline btn-sm">&times;</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" style="text-align:center; color:#6c757d; padding:1.5rem;">No leave requests yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="panel-body pagination-wrap" style="padding-top:0.25rem;">{{ $leaves->links() }}</div>
  </div>
@endsection
