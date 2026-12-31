@extends('layouts.app')

@section('title', 'HR Operations')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">HR Operations</h1>
      <span class="status-pill status-recorded khmer">ប្រតិបត្តិការធនធានមនុស្ស</span>
    </div>
    <div class="breadcrumb">Dashboard / HR Operations</div>
  </div>

  <div class="panel-card">
    <div class="panel-header-blue"><span>Log HR Operation Item (Interviews, Onboarding, HR Requests, Reports)</span></div>
    <form method="POST" action="{{ route('operations.store') }}" class="panel-body">
      @csrf
      <div class="form-grid-4">
        <div class="field">
          <label for="op-date">Date <span style="color:#dc3545;">*</span></label>
          <input type="date" id="op-date" name="log_date" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="field">
          <label for="op-cat">Category <span style="color:#dc3545;">*</span></label>
          <select id="op-cat" name="category" required>
            <option value="interview">Candidate Interview</option>
            <option value="onboarding">New Employee Onboarding</option>
            <option value="hr_request">HR Request Completed</option>
            <option value="daily_report">Daily HR Report Submitted</option>
          </select>
        </div>
        <div class="field">
          <label for="op-title">Title / Task <span style="color:#dc3545;">*</span></label>
          <input type="text" id="op-title" name="title" required placeholder="e.g. Interview for Sales role">
        </div>
        <div class="field">
          <label for="op-person">Candidate / Employee</label>
          <input type="text" id="op-person" name="reference_person" placeholder="Optional name">
        </div>
      </div>

      <div class="form-grid-2">
        <div class="field">
          <label for="op-status">Status</label>
          <select id="op-status" name="status">
            <option value="completed">Completed</option>
            <option value="pending">Pending</option>
          </select>
        </div>
        <div class="field">
          <label for="op-notes">Notes</label>
          <input type="text" id="op-notes" name="notes" placeholder="Optional remarks">
        </div>
      </div>

      <button type="submit" class="btn btn-primary">+ Log HR Operation</button>
    </form>
  </div>

  <div class="panel-card">
    <div class="panel-header-light">
      <span>Operations Log</span>
      <form method="GET" action="{{ route('operations.index') }}" class="toolbar-group">
        <select name="category" style="padding:0.35rem 0.6rem; border:1px solid #ced4da; border-radius:4px;" aria-label="Filter category">
          <option value="">All Categories</option>
          <option value="interview" @selected(request('category') === 'interview')>Interviews</option>
          <option value="onboarding" @selected(request('category') === 'onboarding')>Onboarding</option>
          <option value="hr_request" @selected(request('category') === 'hr_request')>HR Requests</option>
          <option value="daily_report" @selected(request('category') === 'daily_report')>Daily Reports</option>
        </select>
        <button type="submit" class="btn btn-outline btn-sm">Filter</button>
      </form>
    </div>

    <div tabindex="0" role="region" aria-label="HR operations logs" class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th scope="col">Date</th>
            <th scope="col">Category</th>
            <th scope="col">Title</th>
            <th scope="col">Reference</th>
            <th scope="col">Status</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($logs as $log)
            <tr>
              <td>{{ $log->log_date->format('Y-m-d') }}</td>
              <td><span class="status-pill status-recorded">{{ ucfirst(str_replace('_', ' ', $log->category)) }}</span></td>
              <td><strong>{{ $log->title }}</strong>@if($log->notes)<div class="emp-sub">{{ $log->notes }}</div>@endif</td>
              <td>{{ $log->reference_person ?? '—' }}</td>
              <td>
                <span class="status-pill {{ $log->status === 'completed' ? 'status-achieved' : 'status-monitor' }}">
                  {{ ucfirst($log->status) }}
                </span>
              </td>
              <td style="white-space:nowrap;">
                <form method="POST" action="{{ route('operations.toggle', $log) }}" style="display:inline;">
                  @csrf @method('PATCH')
                  <button type="submit" class="btn btn-outline btn-sm">Toggle</button>
                </form>
                <form method="POST" action="{{ route('operations.destroy', $log) }}" style="display:inline;" onsubmit="return confirm('Delete this log?');">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">&times;</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center; padding:1.5rem; color:#6c757d;">No HR operations logged yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="panel-body pagination-wrap" style="padding-top:0.25rem;">{{ $logs->links() }}</div>
  </div>
@endsection
