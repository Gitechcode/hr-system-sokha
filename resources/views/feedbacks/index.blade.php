@extends('layouts.app')

@section('title', 'Staff Feedback')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">Staff Feedback &amp; Requests</h1>
      <span class="status-pill status-recorded khmer">មតិយោបល់ និងសំណើបុគ្គលិក</span>
      @if($openCount > 0)<span class="status-pill status-monitor">Open: {{ $openCount }}</span>@endif
    </div>
    <div class="breadcrumb">Dashboard / Feedback</div>
  </div>

  <div class="panel-card">
    <div class="panel-header-blue"><span>Submit Feedback / Internal Request</span></div>
    <form method="POST" action="{{ route('feedbacks.store') }}" class="panel-body">
      @csrf
      <div class="form-grid-4">
        <div class="field">
          <label for="fb-emp">Employee (Optional)</label>
          <select id="fb-emp" name="employee_id">
            <option value="">Anonymous / មិនបញ្ចេញឈ្មោះ</option>
            @foreach($employees as $emp)
              <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="fb-date">Date *</label>
          <input type="date" id="fb-date" name="submitted_date" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="field">
          <label for="fb-cat">Category *</label>
          <select id="fb-cat" name="category" required>
            <option value="suggestion">Suggestion / សំណូមពរ</option>
            <option value="equipment">Equipment / សម្ភារៈ</option>
            <option value="welfare">Welfare / សុខុមាលភាព</option>
            <option value="complaint">Complaint / បណ្តឹង</option>
            <option value="other">Other / ផ្សេងៗ</option>
          </select>
        </div>
        <div class="field">
          <label for="fb-prio">Priority *</label>
          <select id="fb-prio" name="priority">
            <option value="low">Low</option>
            <option value="medium" selected>Medium</option>
            <option value="high">High</option>
          </select>
        </div>
      </div>

      <div class="form-grid-2">
        <div class="field"><label for="fb-subj">Subject *</label><input type="text" id="fb-subj" name="subject" required placeholder="Short title"></div>
        <div class="field"><label for="fb-msg">Message *</label><input type="text" id="fb-msg" name="message" required placeholder="Details of feedback or request"></div>
      </div>

      <button type="submit" class="btn btn-primary">+ Submit Feedback</button>
    </form>
  </div>

  <div class="panel-card">
    <div class="panel-header-light"><span>Feedback Inbox</span></div>
    <div tabindex="0" role="region" aria-label="Feedback list" class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th>Date</th>
            <th>Employee</th>
            <th>Category &amp; Priority</th>
            <th>Subject &amp; Message</th>
            <th>HR Response &amp; Status</th>
            <th>Delete</th>
          </tr>
        </thead>
        <tbody>
          @forelse($feedbacks as $fb)
            <tr>
              <td>{{ $fb->submitted_date->format('Y-m-d') }}</td>
              <td>{{ $fb->employee?->full_name ?? 'Anonymous' }}</td>
              <td>
                <div>{{ ucfirst($fb->category) }}</div>
                <span class="status-pill {{ $fb->priority === 'high' ? 'status-action' : ($fb->priority === 'medium' ? 'status-monitor' : 'status-recorded') }}">{{ ucfirst($fb->priority) }}</span>
              </td>
              <td>
                <strong>{{ $fb->subject }}</strong>
                <div class="emp-sub">{{ $fb->message }}</div>
              </td>
              <td style="min-width:250px;">
                <form method="POST" action="{{ route('feedbacks.respond', $fb) }}" style="display:flex; flex-direction:column; gap:0.3rem;">
                  @csrf @method('PATCH')
                  <input type="text" name="hr_response" value="{{ $fb->hr_response }}" placeholder="Write HR response..." style="padding:0.28rem 0.45rem; border:1px solid #ced4da; border-radius:4px; font-size:0.8rem;">
                  <div style="display:flex; gap:0.3rem;">
                    <select name="status" style="padding:0.22rem; border:1px solid #ced4da; border-radius:4px; font-size:0.78rem;">
                      @foreach(['open', 'reviewed', 'resolved'] as $st)
                        <option value="{{ $st }}" @selected($fb->status === $st)>{{ ucfirst($st) }}</option>
                      @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm" style="padding:0.2rem 0.5rem;">Save</button>
                  </div>
                </form>
              </td>
              <td>
                <form method="POST" action="{{ route('feedbacks.destroy', $fb) }}" onsubmit="return confirm('Delete feedback?');">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-outline btn-sm">&times;</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center; padding:1.5rem; color:#64748b;">No feedback yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="panel-body pagination-wrap" style="padding-top:0.25rem;">{{ $feedbacks->links() }}</div>
  </div>
@endsection
