@extends('layouts.app')

@section('title', 'Staff Discipline')

@section('content')
  @php
    $hrActions = \App\Support\HrProcedures::disciplineActions();
    $discStatuses = \App\Support\HrProcedures::disciplineStatuses();
  @endphp

  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">Staff Discipline &amp; HR Procedures</h1>
      <span class="status-pill status-action khmer">វិន័យ និងនីតិវិធី HR សកលលោក</span>
    </div>
    <div class="breadcrumb">Dashboard / Discipline</div>
  </div>

  <!-- Global HR Progressive Discipline Process Bar -->
  <div class="panel-card" style="padding:0.75rem 1rem;">
    <div style="font-weight:700; font-size:0.84rem; margin-block-end:0.45rem; color:#142c50;">
      Global HR Progressive Discipline Steps / ដំណាក់កាលនីតិវិធី HR សកលលោក
    </div>
    <div style="display:flex; flex-wrap:wrap; gap:0.4rem; align-items:center;">
      <span class="status-pill status-recorded khmer">1. កោះហៅជួប / Call Meeting</span>
      <span>&rarr;</span>
      <span class="status-pill status-recorded khmer">2. ណែនាំផ្ទាល់មាត់ / Verbal Counseling</span>
      <span>&rarr;</span>
      <span class="status-pill status-monitor khmer">3. លិខិតព្រមានទី១ / 1st Written Warning</span>
      <span>&rarr;</span>
      <span class="status-pill status-action khmer">4. លិខិតព្រមានចុងក្រោយ / Final Warning</span>
      <span>&rarr;</span>
      <span class="status-pill status-monitor khmer">5. ផែនការ PIP</span>
      <span>&rarr;</span>
      <span class="status-pill status-action khmer">6. ព្យួរការងារ / Suspension</span>
      <span>&rarr;</span>
      <span class="status-pill status-action khmer">7. ពិនិត្យបញ្ចប់កិច្ចសន្យា / Termination Review</span>
    </div>
  </div>

  <div class="panel-card">
    <div class="panel-header-blue"><span>Record Disciplinary Case / ចេញលិខិតព្រមាន ឬកោះហៅជួប</span></div>
    <form method="POST" action="{{ route('discipline.store') }}" class="panel-body">
      @csrf
      <div class="form-grid-4">
        <div class="field">
          <label for="disc-emp">Employee <span style="color:#dc3545;">*</span></label>
          <select id="disc-emp" name="employee_id" required>
            @foreach($employees as $emp)
              <option value="{{ $emp->id }}" @selected($prefillEmployeeId == $emp->id)>{{ $emp->full_name }} ({{ $emp->employee_code }})</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="disc-date">Incident Date <span style="color:#dc3545;">*</span></label>
          <input type="date" id="disc-date" name="incident_date" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="field">
          <label for="disc-cat">Category <span style="color:#dc3545;">*</span></label>
          <select id="disc-cat" name="category" required>
            <option value="internal_rule" @selected($prefillCategory === 'internal_rule')>Internal rule violation / បំពានបទបញ្ជាផ្ទៃក្នុង</option>
            <option value="phone_usage" @selected($prefillCategory === 'phone_usage')>Unauthorized phone usage / ប្រើទូរស័ព្ទខុសវិន័យ</option>
            <option value="dress_code" @selected($prefillCategory === 'dress_code')>Dress code / ឯកសណ្ឋាន</option>
            <option value="conduct" @selected($prefillCategory === 'conduct')>Conduct / អាកប្បកិរិយា</option>
            <option value="other" @selected($prefillCategory === 'other')>Other / ផ្សេងៗ</option>
          </select>
        </div>
        <div class="field">
          <label for="disc-sev">Severity</label>
          <select id="disc-sev" name="severity">
            <option value="low">Low / ស្រាល</option>
            <option value="medium" selected>Medium / មធ្យម</option>
            <option value="high">High / ធ្ងន់ធ្ងរ</option>
          </select>
        </div>
      </div>

      <div class="form-grid-3">
        <div class="field">
          <label for="disc-proc">HR Procedure / នីតិវិធី HR</label>
          <select id="disc-proc" name="hr_procedure" class="khmer">
            <option value="">— Select Procedure / ជ្រើសនីតិវិធី —</option>
            @foreach($hrActions as $code => $meta)
              <option value="{{ $code }}">{{ $meta['km'] }} / {{ $meta['en'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="disc-st">Status / ស្ថានភាព</label>
          <select id="disc-st" name="status" class="khmer">
            @foreach($discStatuses as $stKey => $meta)
              <option value="{{ $stKey }}">{{ $meta['km'] }} / {{ $meta['en'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="disc-meet">Meeting / Review Date</label>
          <input type="date" id="disc-meet" name="meeting_date">
        </div>
      </div>

      <div class="form-grid-3">
        <div class="field">
          <label for="disc-desc">Description / ពិពណ៌នាបញ្ហា <span style="color:#dc3545;">*</span></label>
          <input type="text" id="disc-desc" name="description" value="{{ old('description', $prefillNote) }}" required placeholder="Brief description of incident">
        </div>
        <div class="field">
          <label for="disc-act">Action Taken / វិធានការ</label>
          <input type="text" id="disc-act" name="action_taken" placeholder="e.g. Scheduled meeting, issued warning letter">
        </div>
        <div class="field">
          <label for="disc-exp">Expected Improvement / ការកែលម្អដែលរំពឹងទុក</label>
          <input type="text" id="disc-exp" name="expected_improvement" placeholder="e.g. Arrive on time for next 30 days">
        </div>
      </div>

      <button type="submit" class="btn btn-primary">+ Record Case / រក្សាទុកករណី</button>
    </form>
  </div>

  <div class="panel-card">
    <div class="panel-header-light"><span>Disciplinary Cases Log</span></div>
    <div tabindex="0" role="region" aria-label="Disciplinary cases" class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th scope="col">Date / Ref</th>
            <th scope="col">Employee</th>
            <th scope="col">Category &amp; Severity</th>
            <th scope="col">HR Procedure / Description</th>
            <th scope="col">HR Status (Update)</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($cases as $case)
            @php
              $procMeta = \App\Support\HrProcedures::actionInfo($case->hr_procedure);
            @endphp
            <tr>
              <td style="white-space:nowrap;">
                <div><strong>{{ $case->incident_date->format('Y-m-d') }}</strong></div>
                @if($case->warning_ref)
                  <div class="override-dot" style="margin-inline-start:0; background:#e0f2fe; color:#0369a1;">{{ $case->warning_ref }}</div>
                @endif
              </td>
              <td>
                <div class="emp-name-bold">{{ $case->employee?->full_name }}</div>
                <div class="emp-sub">{{ $case->employee?->department?->name_en }}</div>
              </td>
              <td>
                <div>{{ ucfirst(str_replace('_', ' ', $case->category)) }}</div>
                <span class="status-pill {{ $case->severity === 'high' ? 'status-action' : ($case->severity === 'medium' ? 'status-monitor' : 'status-recorded') }}" style="margin-top:0.2rem;">
                  {{ ucfirst($case->severity) }}
                </span>
              </td>
              <td>
                @if($case->hr_procedure)
                  <div style="margin-bottom:0.25rem;">
                    <span class="status-pill {{ $procMeta['badge'] }} khmer">{{ $procMeta['km'] }} / {{ $procMeta['en'] }}</span>
                  </div>
                @endif
                <div>{{ $case->description }}</div>
                @if($case->action_taken)<div class="emp-sub"><strong>Action:</strong> {{ $case->action_taken }}</div>@endif
                @if($case->meeting_date)<div class="emp-sub"><strong>Meeting:</strong> {{ $case->meeting_date->format('Y-m-d') }}</div>@endif
              </td>
              <td style="min-width:190px;">
                <form method="POST" action="{{ route('discipline.status', $case) }}" style="display:flex; gap:0.25rem; align-items:center;">
                  @csrf @method('PATCH')
                  <label for="case-st-{{ $case->id }}" class="visually-hidden">HR status for {{ $case->employee?->full_name }}</label>
                  <select id="case-st-{{ $case->id }}" name="status" class="khmer" style="padding:0.25rem; font-size:0.78rem; border:1px solid #ced4da; border-radius:4px; max-width:155px;">
                    @foreach($discStatuses as $stKey => $meta)
                      <option value="{{ $stKey }}" @selected($case->status === $stKey)>{{ $meta['km'] }} / {{ $meta['en'] }}</option>
                    @endforeach
                  </select>
                  <button type="submit" class="btn btn-primary btn-sm" style="padding:0.22rem 0.45rem;">OK</button>
                </form>
              </td>
              <td style="white-space:nowrap;">
                <a href="{{ route('discipline.letter', $case) }}" target="_blank" rel="noopener" class="btn btn-navy btn-sm" title="Print official bilingual Warning Letter / Meeting Notice">
                  Print Letter
                </a>
                <form method="POST" action="{{ route('discipline.destroy', $case) }}" style="display:inline;" onsubmit="return confirm('Delete this case?');">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-outline btn-sm">&times;</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center; padding:1.5rem; color:#6c757d;">No disciplinary cases recorded.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="panel-body pagination-wrap" style="padding-top:0.25rem;">{{ $cases->links() }}</div>
  </div>
@endsection
