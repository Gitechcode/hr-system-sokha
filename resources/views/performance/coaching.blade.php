@extends('layouts.app')

@section('title', 'Coaching (1-2-1)')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">Staff Coaching (1-2-1)</h1>
      <span class="status-pill status-recorded khmer">ការបង្វឹកបុគ្គលិកម្នាក់ទល់ម្នាក់</span>
    </div>
    <div class="breadcrumb">Dashboard / Coaching</div>
  </div>

  <div class="panel-card">
    <div class="panel-header-blue"><span>Log 1-2-1 Coaching Session</span></div>
    <form method="POST" action="{{ route('coaching.store') }}" class="panel-body">
      @csrf
      <div class="form-grid-4">
        <div class="field">
          <label for="coach-emp">Employee <span style="color:#dc3545;">*</span></label>
          <select id="coach-emp" name="employee_id" required>
            @foreach($employees as $emp)
              <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="coach-date">Session Date <span style="color:#dc3545;">*</span></label>
          <input type="date" id="coach-date" name="session_date" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="field">
          <label for="coach-name">Coach / Supervisor <span style="color:#dc3545;">*</span></label>
          <input type="text" id="coach-name" name="coach_name" value="{{ Auth::user()->name }}" required>
        </div>
        <div class="field">
          <label for="coach-status">Status</label>
          <select id="coach-status" name="status">
            <option value="completed">Completed</option>
            <option value="planned">Planned</option>
          </select>
        </div>
      </div>

      <div class="form-grid-3">
        <div class="field">
          <label for="coach-topic">Topic <span style="color:#dc3545;">*</span></label>
          <input type="text" id="coach-topic" name="topic" required placeholder="e.g. Punctuality & Daily KPI">
        </div>
        <div class="field">
          <label for="coach-sum">Summary</label>
          <input type="text" id="coach-sum" name="summary" placeholder="Key discussion points">
        </div>
        <div class="field">
          <label for="coach-plan">Action Plan</label>
          <input type="text" id="coach-plan" name="action_plan" placeholder="Next steps agreed">
        </div>
      </div>

      <button type="submit" class="btn btn-primary">+ Save Coaching Session</button>
    </form>
  </div>

  <div class="panel-card">
    <div class="panel-header-light"><span>Coaching History</span></div>
    <div tabindex="0" role="region" aria-label="Coaching sessions" class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th scope="col">Date</th>
            <th scope="col">Employee</th>
            <th scope="col">Coach</th>
            <th scope="col">Topic</th>
            <th scope="col">Action Plan</th>
            <th scope="col">Status</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($sessions as $s)
            <tr>
              <td>{{ $s->session_date->format('Y-m-d') }}</td>
              <td><div class="emp-name-bold">{{ $s->employee?->full_name }}</div></td>
              <td>{{ $s->coach_name }}</td>
              <td>
                <strong>{{ $s->topic }}</strong>
                @if($s->summary)<div class="emp-sub">{{ $s->summary }}</div>@endif
              </td>
              <td>{{ $s->action_plan ?? '—' }}</td>
              <td>
                <span class="status-pill {{ $s->status === 'completed' ? 'status-achieved' : 'status-monitor' }}">
                  {{ ucfirst($s->status) }}
                </span>
              </td>
              <td>
                <form method="POST" action="{{ route('coaching.destroy', $s) }}" onsubmit="return confirm('Delete this session?');">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-outline btn-sm">&times;</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" style="text-align:center; padding:1.5rem; color:#6c757d;">No coaching sessions yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="panel-body pagination-wrap" style="padding-top:0.25rem;">{{ $sessions->links() }}</div>
  </div>
@endsection
