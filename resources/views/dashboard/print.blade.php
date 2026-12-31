<!DOCTYPE html>
<html lang="km">
<head>
  <meta charset="utf-8">
  <title>Daily HR Dashboard — {{ $date }}</title>
  <link rel="stylesheet" href="{{ asset('css/hr-system.css') }}">
  <style>
    body { background: #fff; padding: 1.25rem; }
    .print-actions { display: flex; gap: 0.5rem; justify-content: flex-end; margin-bottom: 1rem; }
    @media print { .print-actions { display: none; } body { padding: 0; } }
  </style>
</head>
<body>
  <div class="print-actions no-print">
    <button type="button" onclick="window.print()" class="btn btn-navy">Print / Save PDF</button>
    <a href="{{ route('dashboard', ['date' => $date]) }}" class="btn btn-outline">Back to Dashboard</a>
  </div>

  <div class="excel-card">
    <div class="excel-title-bar">
      <h2 class="khmer">ផ្ទាំងត្រួតពិនិត្យធនធានមនុស្សប្រចាំថ្ងៃ — របាយការណ៍</h2>
      <p>DAILY HR DASHBOARD | REPORTING SUMMARY</p>
    </div>

    <div class="excel-meta-strip">
      <div><strong>ក្រុមហ៊ុន / Company:</strong> {{ $report->company_name }}</div>
      <div><strong>កាលបរិច្ឆេទ / Date:</strong> {{ $date }}</div>
      <div><strong>រៀបចំដោយ / Prepared by:</strong> {{ $report->prepared_by }}</div>
    </div>

    <table class="excel-table">
      <thead>
        <tr>
          <th style="width:45px;">ល.រ.<br>No.</th>
          <th style="text-align:start;">សូចនាករធនធានមនុស្ស / HR indicator</th>
          <th style="width:105px;">ឯកតា / Unit</th>
          <th style="width:80px;">គោលដៅ<br>Target</th>
          <th style="width:80px;">លទ្ធផល<br>Actual</th>
          <th style="width:90px;">Actual / Target</th>
          <th style="width:70px;">គម្លាត<br>Gap</th>
          <th style="width:170px;">ស្ថានភាព / Status</th>
          <th style="width:65px;">Direction</th>
        </tr>
      </thead>
      <tbody>
        @foreach($sections as $section)
          <tr class="section-banner">
            <td colspan="9" class="khmer">{{ $section['name_km'] }} / {{ $section['name_en'] }}</td>
          </tr>
          @foreach($section['rows'] as $row)
            @php $ind = $row['indicator']; $ev = $row['eval']; @endphp
            <tr>
              <td style="text-align:center;">{{ $ind->number }}</td>
              <td class="khmer">{{ $ind->name_km }}<br><span style="color:#475569;">{{ $ind->name_en }}</span></td>
              <td style="text-align:center;" class="khmer">{{ $ind->unit_km }} / {{ $ind->unit_en }}</td>
              <td style="text-align:center;" class="cell-input"><strong>{{ $row['target'] }}</strong></td>
              <td style="text-align:center;" class="cell-input"><strong>{{ $row['actual'] }}</strong></td>
              <td style="text-align:center;">{{ $ev['ratio_display'] }}</td>
              <td style="text-align:center;">{{ $ev['gap_display'] }}</td>
              <td style="text-align:center;" class="khmer">{{ $ev['status_km'] }} / {{ $ev['status_en'] }}</td>
              <td style="text-align:center;">{{ $ind->direction }}</td>
            </tr>
          @endforeach
        @endforeach
      </tbody>
    </table>

    <table class="excel-table" style="margin-top:0.75rem;">
      <tr class="section-banner">
        <td colspan="4" class="khmer">ច. ប្រភេទការឈប់សម្រាកដែលបានអនុម័ត / Approved leave breakdown (information only)</td>
      </tr>
      <thead>
        <tr>
          <th style="text-align:start;">Leave type</th>
          <th style="width:120px;">Unit</th>
          <th style="width:90px;">Staff</th>
          <th style="width:110px;">Person-days</th>
        </tr>
      </thead>
      <tbody>
        @foreach($leaveBreakdown as $item)
          <tr>
            <td class="khmer">{{ $item['type']->name_km }} / {{ $item['type']->name_en }}</td>
            <td style="text-align:center;">Count</td>
            <td style="text-align:center;">{{ $item['staff'] }}</td>
            <td style="text-align:center;">{{ $item['person_days'] }}</td>
          </tr>
        @endforeach
        <tr style="font-weight:700; background:#f8fafc;">
          <td colspan="2" class="khmer">សរុប / Total approved leave</td>
          <td style="text-align:center;">{{ $totalLeaveStaff }}</td>
          <td style="text-align:center;">{{ $totalLeaveDays }}</td>
        </tr>
      </tbody>
    </table>

    <table class="excel-table" style="margin-top:0.75rem;">
      <tr class="section-banner">
        <td colspan="4" class="khmer">ឆ. វិធានការកែលម្អ និងតាមដាន / Corrective actions &amp; follow-up</td>
      </tr>
      <thead>
        <tr>
          <th style="text-align:start;">Problem / action</th>
          <th style="width:140px;">Owner</th>
          <th style="width:110px;">Deadline</th>
          <th style="width:110px;">Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse($correctiveActions as $action)
          @php $stMeta = \App\Support\HrProcedures::statusInfo($action->status); @endphp
          <tr>
            <td>
              <strong>{{ $action->problem_action }}</strong>
              @if($action->employee)<div style="font-size:0.78rem; color:#475569;">{{ $action->employee->full_name }} ({{ $action->employee->employee_code }})</div>@endif
              @if($action->warning_ref)<div style="font-size:0.75rem; color:#0369a1;">Ref: {{ $action->warning_ref }}</div>@endif
            </td>
            <td>{{ $action->owner }}</td>
            <td style="text-align:center;">{{ $action->deadline }}</td>
            <td style="text-align:center;" class="khmer">
              <span class="status-pill {{ $stMeta['badge'] }}">{{ $stMeta['km'] }} / {{ $stMeta['en'] }}</span>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" style="text-align:center;">None</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</body>
</html>
