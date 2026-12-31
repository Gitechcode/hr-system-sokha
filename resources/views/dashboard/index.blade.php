@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">Dashboard</h1>
      <a href="{{ route('dashboard.export.xlsx', ['date' => $date, 'branch_id' => $selectedBranchId]) }}" class="pill-action pill-green">
        <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Export Excel
      </a>
      <a href="{{ route('dashboard.export.csv', ['date' => $date, 'branch_id' => $selectedBranchId]) }}" class="pill-action">
        Export CSV
      </a>
      <a href="{{ route('dashboard.print', ['date' => $date, 'branch_id' => $selectedBranchId]) }}" target="_blank" rel="noopener" class="pill-action pill-navy">
        Print Report
      </a>
      <a href="{{ route('radar.index', ['date' => $date, 'branch_id' => $selectedBranchId]) }}" class="pill-action" style="background:#1d4ed8; color:#fff;">
        📡 Live Staff Radar
      </a>
    </div>
    <div class="breadcrumb">Dashboard &bull; {{ $date }}</div>
  </div>

  <!-- CheckinMe-style Hero: Left Filter Column + Vibrant Solid Stat Cards -->
  <section class="dashboard-hero-grid" aria-label="Filters and workforce summary">
    <search class="filter-panel">
      <form method="GET" action="{{ route('dashboard') }}">
        <div class="filter-heading">Filter <span class="req" aria-hidden="true">*</span></div>
        <div class="field">
          <label for="filter-date" class="visually-hidden">Date</label>
          <input type="date" id="filter-date" name="date" value="{{ $date }}" required>
        </div>

        <div class="field">
          <label for="filter-branch">Branch</label>
          <select id="filter-branch" name="branch_id">
            <option value="">All Branches</option>
            @foreach($branches as $b)
              <option value="{{ $b->id }}" @selected($selectedBranchId === $b->id)>{{ $b->name_en }}</option>
            @endforeach
          </select>
        </div>

        <div style="display:flex; gap:0.5rem;">
          <button type="submit" class="btn btn-primary" style="flex:1;">Apply Filter</button>
          <a href="{{ route('dashboard') }}" class="btn btn-outline">Today</a>
        </div>
      </form>
    </search>

    <div class="stat-cards-grid">
      <div class="stat-card bg-blue">
        <div>
          <div class="stat-card-label">Active Employees</div>
          @if($uiLocale !== 'en')<div class="stat-card-sublabel khmer">បុគ្គលិកសកម្ម</div>@endif
        </div>
        <div class="stat-card-value">{{ $cardStats['active_employees'] }}</div>
        <svg class="stat-card-icon" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
      </div>

      <div class="stat-card bg-green">
        <div>
          <div class="stat-card-label">Attendances</div>
          @if($uiLocale !== 'en')<div class="stat-card-sublabel khmer">បុគ្គលិកមានវត្តមាន</div>@endif
        </div>
        <div class="stat-card-value">{{ $cardStats['attendances'] }}</div>
        <svg class="stat-card-icon" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
      </div>

      <div class="stat-card bg-yellow">
        <div>
          <div class="stat-card-label">Request Leaves</div>
          @if($uiLocale !== 'en')<div class="stat-card-sublabel khmer">សំណើឈប់សម្រាក</div>@endif
        </div>
        <div class="stat-card-value">{{ $cardStats['request_leaves'] }}</div>
        <svg class="stat-card-icon" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
      </div>

      <div class="stat-card bg-red">
        <div>
          <div class="stat-card-label">Absents</div>
          @if($uiLocale !== 'en')<div class="stat-card-sublabel khmer">អវត្តមាន</div>@endif
        </div>
        <div class="stat-card-value">{{ $cardStats['absents'] }}</div>
        <svg class="stat-card-icon" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
      </div>

      <div class="stat-card bg-slate">
        <div>
          <div class="stat-card-label">Not Yet Started</div>
          @if($uiLocale !== 'en')<div class="stat-card-sublabel khmer">មិនទាន់ចូល</div>@endif
        </div>
        <div class="stat-card-value">{{ $cardStats['not_started'] }}</div>
        <svg class="stat-card-icon" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
      </div>

      <div class="stat-card bg-green">
        <div>
          <div class="stat-card-label">Holiday</div>
          @if($uiLocale !== 'en')<div class="stat-card-sublabel khmer">ថ្ងៃឈប់សម្រាក</div>@endif
        </div>
        <div class="stat-card-value">{{ $cardStats['holiday'] }}</div>
        <svg class="stat-card-icon" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
      </div>

      <div class="stat-card bg-blue">
        <div>
          <div class="stat-card-label">Dayoff</div>
          @if($uiLocale !== 'en')<div class="stat-card-sublabel khmer">ថ្ងៃសម្រាក</div>@endif
        </div>
        <div class="stat-card-value">{{ $cardStats['dayoff'] }}</div>
        <svg class="stat-card-icon" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
      </div>
    </div>
  </section>

  <!-- Joyful HR Pulse Strip: Traffic Heads-Up, Silent Care Alerts & Team Kudos -->
  @if($trafficAlerts->isNotEmpty() || $careAlerts->isNotEmpty() || $topKudos->isNotEmpty())
    <section aria-label="Team pulse and kudos" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:0.85rem; margin-bottom:1.15rem;">
      @if($trafficAlerts->isNotEmpty())
        <div class="panel-card" style="padding:0.85rem 1rem; margin:0; border-left:4px solid #f59e0b; background:#fffbeb;">
          <div style="font-size:0.82rem; font-weight:700; color:#92400e; margin-bottom:0.35rem;">🚦 Traffic Heads-Up ({{ $trafficAlerts->count() }})</div>
          @foreach($trafficAlerts as $ta)
            <div style="font-size:0.78rem; color:#78350f; margin-top:0.18rem;">
              <strong>{{ $ta->employee?->full_name }}</strong> — ETA +{{ $ta->traffic_eta_minutes }}m
            </div>
          @endforeach
        </div>
      @endif

      @if($careAlerts->isNotEmpty())
        <div class="panel-card" style="padding:0.85rem 1rem; margin:0; border-left:4px solid #e11d48; background:#fff1f2;">
          <div style="font-size:0.82rem; font-weight:700; color:#9f1239; margin-bottom:0.35rem;">💛 Silent Care Check ({{ $careAlerts->count() }})</div>
          @foreach($careAlerts as $ca)
            <div style="font-size:0.78rem; color:#881337; margin-top:0.18rem;">
              {{ \App\Models\Attendance::moodEmoji($ca['last_mood']) }} <strong>{{ $ca['employee']->full_name }}</strong> — tired/unwell 3 days in a row
            </div>
          @endforeach
        </div>
      @endif

      @if($topKudos->isNotEmpty())
        <div class="panel-card" style="padding:0.85rem 1rem; margin:0; border-left:4px solid #0284c7; background:#f0f9ff;">
          <div style="font-size:0.82rem; font-weight:700; color:#075985; margin-bottom:0.35rem;">☕ Top Team Helpers (Kudos)</div>
          <div style="display:flex; flex-wrap:wrap; gap:0.4rem;">
            @foreach($topKudos as $tk)
              <span style="background:#fff; border:1px solid #bae6fd; color:#0369a1; border-radius:999px; padding:0.18rem 0.58rem; font-size:0.74rem; font-weight:600;">
                {{ $tk->receiver?->full_name ?? 'Staff' }} &times; {{ $tk->total }}
              </span>
            @endforeach
          </div>
        </div>
      @endif
    </section>
  @endif

  <!-- Side-by-side Live Panels (Attendances & Absents/Leave/Holiday/Dayoff) -->
  <section class="split-panels" aria-label="Daily attendance lists">
    <div class="panel-card">
      <div class="panel-header-blue">
        <div class="title-group">
          <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><polyline points="9 16 11 18 15 14"/></svg>
          <span id="attendances-panel-title">Attendances ({{ count($presentList) }})</span>
        </div>
        <a href="{{ route('attendances.index', ['date' => $date, 'branch_id' => $selectedBranchId]) }}" class="btn btn-sm" style="background:rgba(255,255,255,0.2); color:#fff;">Edit Sheet</a>
      </div>

      <div tabindex="0" role="region" aria-labelledby="attendances-panel-title" class="table-wrapper table-scroll-fixed">
        <table class="data-table">
          <thead>
            <tr>
              <th scope="col" style="width:44px; text-align:center;">#</th>
              <th scope="col">Name</th>
              <th scope="col">Check</th>
            </tr>
          </thead>
          <tbody>
            @forelse($presentList as $idx => $item)
              @php $emp = $item['employee']; $att = $item['attendance']; @endphp
              <tr>
                <td style="text-align:center;">{{ $idx + 1 }}</td>
                <td>
                  <div class="emp-name-bold">
                    {{ $emp->full_name }}
                    @if($att->mood)<span title="Mood: {{ $att->mood }}">{{ \App\Models\Attendance::moodEmoji($att->mood) }}</span>@endif
                  </div>
                  <div class="emp-sub">{{ $emp->position }} ({{ $emp->branch?->name_en ?? 'HQ' }})</div>
                  @if($att->daily_goal)
                    <div class="emp-sub khmer" style="color:{{ $att->goal_done ? '#15803d' : '#475569' }};">
                      {{ $att->goal_done ? '✓' : '○' }} {{ $att->daily_goal }}
                    </div>
                  @endif
                </td>
                <td>
                  <div>
                    <span style="color:#6c757d;">In:</span>
                    {{ $date }} {{ $att->check_in ?? '--:--' }}
                    @if($att->check_in_tag === 'early')
                      <span class="tag-early">early</span>
                    @elseif($att->check_in_tag === 'late' || $att->late_minutes > 0)
                      <span class="tag-late">late ({{ $att->late_minutes }}m)</span>
                    @else
                      <span class="tag-good">good</span>
                    @endif
                    ({{ $emp->branch?->name_en ?? 'HQ' }})
                  </div>
                  <div>
                    <span style="color:#6c757d;">Out:</span>
                    @if($att->check_out)
                      {{ $att->check_out }}
                      @if($att->early_departure_unauthorized)
                        <span class="tag-late">early departure</span>
                      @endif
                    @else
                      ---
                    @endif
                  </div>
                  @if($att->check_in_method || $att->check_in_photo)
                    <div style="margin-top:0.2rem; display:flex; align-items:center; gap:0.4rem; flex-wrap:wrap; font-size:0.72rem;">
                      @if($att->check_in_method === 'fingerprint')
                        <span class="status-pill status-achieved" style="padding:0.08rem 0.42rem; font-size:0.68rem;">Fingerprint</span>
                      @elseif($att->check_in_method === 'face_scan')
                        <span class="status-pill status-recorded" style="padding:0.08rem 0.42rem; font-size:0.68rem;">Face Scan</span>
                      @elseif(in_array($att->check_in_method, ['qr_scan', 'mobile_qr'], true))
                        <span class="status-pill status-pending" style="padding:0.08rem 0.42rem; font-size:0.68rem;">QR</span>
                      @endif
                      @if($att->used_late_pass)
                        <span class="status-pill status-achieved" style="padding:0.08rem 0.42rem; font-size:0.68rem;">🎟 Late Pass</span>
                      @endif
                      @if($att->check_in_photo)
                        <a href="{{ asset($att->check_in_photo) }}" target="_blank" rel="noopener" style="color:#0073b7; font-weight:600; text-decoration:none;">View Photo</a>
                      @endif
                    </div>
                  @endif
                  @if($att->check_in_tag === 'late' || $att->late_minutes > 0 || $att->early_departure_unauthorized)
                    <div style="margin-top:0.25rem;">
                      <a href="{{ route('discipline.index', ['employee_id' => $emp->id, 'note' => ($att->early_departure_unauthorized ? 'Unauthorized early departure on ' : 'Late arrival (' . $att->late_minutes . ' min) on ') . $date]) }}" class="btn btn-outline btn-sm" style="padding:0.12rem 0.42rem; font-size:0.72rem; color:#991b1b; border-color:#fca5a5; background:#fef2f2;">
                        &#9888; HR Action
                      </a>
                    </div>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="3" style="text-align:center; color:#6c757d; padding:1.5rem;">No attendance recorded for this date yet.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-header-blue">
        <div class="title-group">
          <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="9" y1="12" x2="15" y2="18"/><line x1="15" y1="12" x2="9" y2="18"/></svg>
          <span id="exceptions-panel-title">Absents, Leave, Holiday, Dayoff ({{ count($exceptionList) }})</span>
        </div>
      </div>

      <div tabindex="0" role="region" aria-labelledby="exceptions-panel-title" class="table-wrapper table-scroll-fixed">
        <table class="data-table">
          <thead>
            <tr>
              <th scope="col" style="width:44px; text-align:center;">#</th>
              <th scope="col">Name</th>
              <th scope="col">Note</th>
            </tr>
          </thead>
          <tbody>
            @forelse($exceptionList as $idx => $ex)
              <tr>
                <td style="text-align:center;">{{ $idx + 1 }}</td>
                <td>
                  <div class="emp-name-bold">{{ $ex['employee']->full_name }}</div>
                  <div class="emp-sub">{{ $ex['employee']->position }} ({{ $ex['employee']->branch?->name_en ?? 'HQ' }})</div>
                </td>
                <td>
                  @if($ex['status'] === 'absent')
                    <span class="status-pill status-action">{{ $ex['label'] }}</span>
                    <div style="margin-top:0.25rem;">
                      <a href="{{ route('discipline.index', ['employee_id' => $ex['employee']->id, 'note' => 'Unauthorized absence on ' . $date]) }}" class="btn btn-outline btn-sm" style="padding:0.12rem 0.42rem; font-size:0.72rem; color:#991b1b; border-color:#fca5a5; background:#fef2f2;">
                        &#9888; HR Action
                      </a>
                    </div>
                  @elseif($ex['status'] === 'leave')
                    <span class="status-pill status-monitor">{{ $ex['label'] }}</span>
                  @else
                    <span class="status-pill status-pending">{{ $ex['label'] }}</span>
                  @endif
                  <div class="emp-sub" style="margin-top:2px;">{{ $ex['note'] }}</div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="3" style="text-align:center; color:#0d8a3e; padding:1.5rem; font-weight:600;">All scheduled staff present!</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- Full Bilingual Daily HR Dashboard (from Daily_HR_Dashboard_Khmer_English.xlsx) -->
  <section class="excel-card" aria-label="Daily HR KPI Dashboard">
    <div class="excel-title-bar">
      @if($uiLocale !== 'en')
        <h2 class="khmer">ផ្ទាំងត្រួតពិនិត្យធនធានមនុស្សប្រចាំថ្ងៃ — របាយការណ៍</h2>
      @endif
      @if($uiLocale !== 'km')
        <p>DAILY HR DASHBOARD | LIVE REPORTING &amp; KPI MATRIX</p>
      @endif
    </div>

    <form method="POST" action="{{ route('dashboard.save') }}">
      @csrf
      <input type="hidden" name="report_date" value="{{ $date }}">

      <div class="excel-meta-strip">
        <div class="field" style="margin:0;">
          <label for="meta-company">ក្រុមហ៊ុន / Company</label>
          <input type="text" id="meta-company" name="company_name" value="{{ $report->company_name }}" required>
        </div>
        <div class="field" style="margin:0;">
          <label for="meta-prepared">រៀបចំដោយ / Prepared by</label>
          <input type="text" id="meta-prepared" name="prepared_by" value="{{ $report->prepared_by }}" required>
        </div>
        <div class="field" style="margin:0;">
          <label for="meta-status">ស្ថានភាពរបាយការណ៍ / Report Status</label>
          <select id="meta-status" name="report_status">
            <option value="draft" @selected($report->status === 'draft')>Draft / ព្រាង</option>
            <option value="submitted" @selected($report->status === 'submitted')>Submitted / បានដាក់ជូន</option>
          </select>
        </div>
      </div>

      <div class="excel-instruction-bar khmer" style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.5rem;">
        <div>
          បញ្ចូលតួលេខគោលដៅ និងលទ្ធផលក្នុងក្រឡាពណ៌ខៀវ។ Max = តិចល្អ; Min = ច្រើនល្អ។
          @if($uiLocale !== 'km')
            <br><span style="font-weight:500;">Enter targets &amp; actuals in blue cells (auto-synced from live HR modules). Max = lower is better; Min = higher is better.</span>
          @endif
        </div>
        <div class="kpi-mini-row" style="margin:0;">
          <span class="status-pill status-achieved">Achieved: {{ $summaryCounts['achieved'] }}</span>
          <span class="status-pill status-monitor">Monitor: {{ $summaryCounts['monitor'] }}</span>
          <span class="status-pill status-action">Action: {{ $summaryCounts['action'] }}</span>
        </div>
      </div>

      <div tabindex="0" role="region" aria-label="20 HR Indicators table" class="table-wrapper">
        <table class="excel-table">
          <thead>
            <tr>
              <th scope="col" style="width:48px;">ល.រ.<br>No.</th>
              <th scope="col" style="min-width:260px; text-align:start;">សូចនាករធនធានមនុស្ស<br>HR indicator</th>
              <th scope="col" style="width:110px;">ឯកតា<br>Unit</th>
              <th scope="col" style="width:96px;">គោលដៅ<br>Target</th>
              <th scope="col" style="width:104px;">លទ្ធផលជាក់ស្តែង<br>Actual</th>
              <th scope="col" style="width:104px;">ធៀបគោលដៅ<br>Actual / target</th>
              <th scope="col" style="width:76px;">គម្លាត<br>Gap</th>
              <th scope="col" style="width:185px;">ស្ថានភាព<br>Status</th>
              <th scope="col" style="width:74px;">ទិសដៅ<br>Direction</th>
            </tr>
          </thead>
          <tbody>
            @foreach($sections as $section)
              <tr class="section-banner">
                <td colspan="9" class="khmer">
                  @if($uiLocale === 'en')
                    {{ $section['code'] }}. {{ $section['name_en'] }}
                  @elseif($uiLocale === 'km')
                    {{ $section['name_km'] }}
                  @else
                    {{ $section['name_km'] }} / {{ $section['name_en'] }}
                  @endif
                </td>
              </tr>
              @foreach($section['rows'] as $row)
                @php $ind = $row['indicator']; $ev = $row['eval']; @endphp
                <tr class="indicator-row" data-direction="{{ $ind->direction }}" data-auto="{{ $row['auto_actual'] }}">
                  <td style="text-align:center; font-weight:700;">{{ $ind->number }}</td>
                  <td>
                    @if($uiLocale !== 'en')<div class="khmer" style="font-weight:600;">{{ $ind->name_km }}</div>@endif
                    @if($uiLocale !== 'km')<div style="color:{{ $uiLocale === 'both' ? '#475569' : '#0f172a' }}; font-weight:{{ $uiLocale === 'en' ? '600' : '400' }};">{{ $ind->name_en }}</div>@endif
                    @if($row['is_manual_override'])
                      <span class="override-dot">Manual override (Auto: {{ $row['auto_actual'] }})</span>
                    @endif
                  </td>
                  <td style="text-align:center;" class="khmer">
                    @if($uiLocale === 'en') {{ $ind->unit_en }} @elseif($uiLocale === 'km') {{ $ind->unit_km }} @else {{ $ind->unit_km }} / {{ $ind->unit_en }} @endif
                  </td>
                  <td class="cell-input" style="text-align:center;">
                    <label for="target-{{ $ind->id }}" class="visually-hidden">Target for {{ $ind->name_en }}</label>
                    <input id="target-{{ $ind->id }}" type="number" step="any" name="targets[{{ $ind->id }}]" value="{{ $row['target'] }}" class="excel-num-input js-target">
                  </td>
                  <td class="cell-input" style="text-align:center;">
                    <label for="actual-{{ $ind->id }}" class="visually-hidden">Actual for {{ $ind->name_en }}</label>
                    <input id="actual-{{ $ind->id }}" type="number" step="any" name="actuals[{{ $ind->id }}]" value="{{ $row['actual'] }}" class="excel-num-input js-actual">
                    <input type="hidden" name="overrides[{{ $ind->id }}]" value="{{ $row['is_manual_override'] ? '1' : '0' }}" class="js-override">
                  </td>
                  <td class="js-ratio" style="text-align:center; font-weight:700;">{{ $ev['ratio_display'] }}</td>
                  <td class="js-gap" style="text-align:center; font-weight:700;">{{ $ev['gap_display'] }}</td>
                  <td class="js-status" style="text-align:center;">
                    <span class="status-pill {{ $ev['status_badge'] }} khmer">
                      @if($uiLocale === 'en') {{ $ev['status_en'] }} @elseif($uiLocale === 'km') {{ $ev['status_km'] }} @else {{ $ev['status_km'] }} / {{ $ev['status_en'] }} @endif
                    </span>
                  </td>
                  <td style="text-align:center;">
                    <span class="dir-badge dir-{{ $ind->direction }}">{{ $ind->direction }}</span>
                  </td>
                </tr>
              @endforeach
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="panel-body no-print" style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.75rem; background:#f8fafc; border-top:1px solid #cbd5e1;">
        <div style="font-size:0.82rem; color:#475569;">
          Tip: You can edit targets/actuals directly in blue cells, or click <strong>Reset Overrides &amp; Sync</strong> to pull live HR records.
        </div>
        <div style="display:flex; gap:0.5rem; flex-wrap:wrap; align-items:center;">
          <button type="submit" form="sync-auto-form" class="btn btn-outline">Reset Overrides &amp; Sync</button>
          <button type="submit" class="btn btn-navy">Save Daily HR Dashboard</button>
        </div>
      </div>
    </form>

    <form id="sync-auto-form" method="POST" action="{{ route('dashboard.sync') }}" class="visually-hidden">
      @csrf
      <input type="hidden" name="report_date" value="{{ $date }}">
    </form>
  </section>

  <!-- Section F (Approved Leave Breakdown) & Section G (Corrective Actions) -->
  <section class="split-panels split-equal-wide-right" aria-label="Approved leave breakdown and corrective actions">
    <div class="excel-card" style="margin-block-end:0;">
      <div class="excel-instruction-bar khmer">
        ច. ប្រភេទការឈប់សម្រាកដែលបានអនុម័ត (ព័ត៌មានប៉ុណ្ណោះ) / Approved leave breakdown (information only)
      </div>
      <div tabindex="0" role="region" aria-label="Approved leave breakdown" class="table-wrapper">
        <table class="excel-table">
          <thead>
            <tr>
              <th scope="col" style="text-align:start;">ប្រភេទការឈប់សម្រាក<br>Leave type</th>
              <th scope="col" style="width:105px;">ឯកតា<br>Unit</th>
              <th scope="col" style="width:90px;">បុគ្គលិក<br>Staff</th>
              <th scope="col" style="width:110px;">ចំនួនថ្ងៃសរុប<br>Person-days</th>
            </tr>
          </thead>
          <tbody>
            @foreach($leaveBreakdown as $item)
              <tr>
                <td>
                  @if($uiLocale !== 'en')<div class="khmer" style="font-weight:600;">{{ $item['type']->name_km }}</div>@endif
                  @if($uiLocale !== 'km')<div style="color:#475569;">{{ $item['type']->name_en }}</div>@endif
                </td>
                <td style="text-align:center;" class="khmer">ចំនួន / Count</td>
                <td class="cell-input" style="text-align:center; font-weight:700;">{{ $item['staff'] }}</td>
                <td class="cell-input" style="text-align:center; font-weight:700;">{{ $item['person_days'] }}</td>
              </tr>
            @endforeach
            <tr style="background:#f8fafc; font-weight:700;">
              <td colspan="2" class="khmer">សរុបការឈប់សម្រាកដែលបានអនុម័ត / Total approved leave</td>
              <td style="text-align:center;">{{ $totalLeaveStaff }}</td>
              <td style="text-align:center;">{{ $totalLeaveDays }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="excel-card" style="margin-block-end:0;">
      <div class="excel-instruction-bar khmer">
        ឆ. វិធានការកែលម្អ និងតាមដាន / G. Corrective actions &amp; follow-up
      </div>
      <div tabindex="0" role="region" aria-label="Corrective actions" class="table-wrapper">
        <table class="excel-table">
          <thead>
            <tr>
              <th scope="col" style="text-align:start;">បញ្ហា / វិធានការ<br>Problem / action</th>
              <th scope="col" style="white-space:nowrap;">អ្នកទទួលខុសត្រូវ<br>Owner</th>
              <th scope="col">កាលកំណត់<br>Deadline</th>
              <th scope="col">ស្ថានភាព<br>Status</th>
              <th scope="col" class="no-print" style="width:60px;">Action</th>
            </tr>
          </thead>
          <tbody>
            @php $hrStatuses = \App\Support\HrProcedures::statuses(); @endphp
            @forelse($correctiveActions as $action)
              @php
                $stMeta = $hrStatuses[$action->status] ?? ['en' => $action->status, 'km' => $action->status, 'badge' => 'status-pending'];
                $canPrintLetter = $action->hr_procedure || in_array($action->status, ['Call for Meeting', 'Verbal Counseling', 'Written Warning (1st)', 'Final Written Warning', 'PIP', 'HR Investigation', 'Suspension', 'Termination Review'], true);
              @endphp
              <tr>
                <td class="cell-input" style="font-weight:600;">
                  <div>{{ $action->problem_action }}</div>
                  @if($action->employee)
                    <div class="emp-sub">{{ $action->employee->full_name }} ({{ $action->employee->employee_code }})</div>
                  @endif
                  @if($action->warning_ref)
                    <span class="override-dot" style="margin-inline-start:0; background:#e0f2fe; color:#0369a1;">{{ $action->warning_ref }}</span>
                  @endif
                </td>
                <td class="cell-input">{{ $action->owner }}</td>
                <td class="cell-input" style="text-align:center;">{{ $action->deadline }}</td>
                <td class="cell-input" style="text-align:center;">
                  <form method="POST" action="{{ route('corrective.update', $action) }}" style="display:flex; flex-direction:column; gap:0.25rem; align-items:stretch;">
                    @csrf
                    @method('PATCH')
                    <label for="ca-status-{{ $action->id }}" class="visually-hidden">HR Status for {{ $action->problem_action }}</label>
                    <select id="ca-status-{{ $action->id }}" name="status" class="khmer" style="padding:0.22rem; font-size:0.75rem; border:1px solid #93c5fd; border-radius:3px;">
                      @foreach($hrStatuses as $stKey => $meta)
                        <option value="{{ $stKey }}" @selected($action->status === $stKey)>
                          @if($uiLocale === 'en') {{ $meta['en'] }} @elseif($uiLocale === 'km') {{ $meta['km'] }} @else {{ $meta['km'] }} / {{ $meta['en'] }} @endif
                        </option>
                      @endforeach
                    </select>
                    <div style="display:flex; gap:0.25rem; justify-content:center;">
                      <button type="submit" class="btn btn-primary btn-sm" style="padding:0.14rem 0.45rem; font-size:0.72rem;">Save</button>
                      @if($canPrintLetter)
                        <a href="{{ route('corrective.letter', $action) }}" target="_blank" rel="noopener" class="btn btn-navy btn-sm" style="padding:0.14rem 0.45rem; font-size:0.72rem;" title="Print formal HR warning/meeting letter">Letter</a>
                      @endif
                    </div>
                  </form>
                </td>
                <td class="no-print" style="text-align:center;">
                  <form method="POST" action="{{ route('corrective.destroy', $action) }}" onsubmit="return confirm('Delete this corrective action?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" style="padding:0.18rem 0.42rem;">&times;</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" style="text-align:center; color:#64748b; padding:1rem;">No corrective actions logged for {{ $date }}.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <form method="POST" action="{{ route('corrective.store') }}" class="panel-body no-print" style="border-top:1px solid #e2e8f0; background:#f8fafc;">
        @csrf
        <input type="hidden" name="report_date" value="{{ $date }}">
        <div style="font-weight:700; font-size:0.84rem; margin-block-end:0.5rem;">Add Corrective Action / វិធានការ HR</div>
        <div class="form-grid-2">
          <div class="field" style="margin:0;">
            <label for="ca-problem">Problem / Action</label>
            <input type="text" id="ca-problem" name="problem_action" required placeholder="e.g. Issue warning for repeated lateness">
          </div>
          <div class="field" style="margin:0;">
            <label for="ca-emp">Employee (Optional)</label>
            <select id="ca-emp" name="employee_id">
              <option value="">— General / Multiple Staff —</option>
              @foreach($activeEmployeesList as $empOpt)
                <option value="{{ $empOpt->id }}">{{ $empOpt->full_name }} ({{ $empOpt->employee_code }})</option>
              @endforeach
            </select>
          </div>
          <div class="field" style="margin:0;">
            <label for="ca-owner">Owner</label>
            <input type="text" id="ca-owner" name="owner" required value="HR Officer">
          </div>
          <div class="field" style="margin:0;">
            <label for="ca-deadline">Deadline</label>
            <input type="text" id="ca-deadline" name="deadline" required value="Today">
          </div>
          <div class="field" style="margin:0; grid-column: span 2;">
            <label for="ca-status-new">HR Status / នីតិវិធី HR សកលលោក</label>
            <select id="ca-status-new" name="status" class="khmer">
              @foreach($hrStatuses as $stKey => $meta)
                <option value="{{ $stKey }}">{{ $meta['km'] }} / {{ $meta['en'] }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-sm" style="margin-top:0.65rem;">+ Add Action / បន្ថែមវិធានការ</button>
      </form>
    </div>
  </section>
@endsection
