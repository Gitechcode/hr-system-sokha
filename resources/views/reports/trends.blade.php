@extends('layouts.app')

@section('title', 'Reports & Trends')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">Reports &amp; Trends</h1>
      <div class="toolbar-group">
        @foreach([7, 14, 30] as $opt)
          <a href="{{ route('reports.index', ['days' => $opt]) }}" class="btn {{ $days === $opt ? 'btn-primary' : 'btn-outline' }} btn-sm">Last {{ $opt }} days</a>
        @endforeach
      </div>
    </div>
    <div class="breadcrumb">Dashboard / Reports</div>
  </div>

  <div class="split-panels">
    <div class="panel-card">
      <div class="panel-header-blue"><span>Attendance Rate (%) — Last {{ $days }} Days</span></div>
      <div class="panel-body">
        <div class="chart-bars" role="img" aria-label="Attendance rate bar chart for the last {{ $days }} days">
          @foreach($trend as $pt)
            <div class="chart-col">
              <div class="chart-bar-val">{{ $pt['attendance_rate'] }}%</div>
              <div class="chart-bar bar-green" style="height: {{ max(6, $pt['attendance_rate'] * 1.3) }}px;"></div>
              <div class="chart-bar-label">{{ $pt['label'] }}</div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-header-blue"><span>Late Arrivals &amp; Absences — Last {{ $days }} Days</span></div>
      <div class="panel-body">
        @php $maxIssue = max(1, collect($trend)->map(fn($x) => $x['late'] + $x['absent'])->max()); @endphp
        <div class="chart-bars" role="img" aria-label="Late arrivals and absences bar chart">
          @foreach($trend as $pt)
            @php $issues = $pt['late'] + $pt['absent']; @endphp
            <div class="chart-col">
              <div class="chart-bar-val">{{ $issues }}</div>
              <div class="chart-bar {{ $issues > 0 ? 'bar-red' : '' }}" style="height: {{ max(6, ($issues / $maxIssue) * 130) }}px;"></div>
              <div class="chart-bar-label">{{ $pt['label'] }}</div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  <div class="panel-card">
    <div class="panel-header-light"><span>Daily Trend Summary</span></div>
    <div tabindex="0" role="region" aria-label="Daily trend table" class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th scope="col">Date</th>
            <th scope="col" style="text-align:center;">Scheduled</th>
            <th scope="col" style="text-align:center;">Present</th>
            <th scope="col" style="text-align:center;">Attendance %</th>
            <th scope="col" style="text-align:center;">On-Time %</th>
            <th scope="col" style="text-align:center;">Late (min)</th>
            <th scope="col" style="text-align:center;">Absent</th>
            <th scope="col" style="text-align:center;">Tasks Done</th>
            <th scope="col" style="text-align:center;">KPI Staff</th>
            <th scope="col" style="text-align:center;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach(array_reverse($trend) as $row)
            <tr>
              <td><strong>{{ $row['date'] }}</strong></td>
              <td style="text-align:center;">{{ $row['scheduled'] }}</td>
              <td style="text-align:center;">{{ $row['present'] }}</td>
              <td style="text-align:center;"><span class="status-pill {{ $row['attendance_rate'] >= 90 ? 'status-achieved' : 'status-monitor' }}">{{ $row['attendance_rate'] }}%</span></td>
              <td style="text-align:center;">{{ $row['on_time_rate'] }}%</td>
              <td style="text-align:center;">{{ $row['late'] }} ({{ $row['late_minutes'] }}m)</td>
              <td style="text-align:center;">{{ $row['absent'] }}</td>
              <td style="text-align:center;">{{ $row['tasks'] }}</td>
              <td style="text-align:center;">{{ $row['kpi_staff'] }}</td>
              <td style="text-align:center; white-space:nowrap;">
                <a href="{{ route('dashboard', ['date' => $row['date']]) }}" class="btn btn-outline btn-sm">Open</a>
                <a href="{{ route('dashboard.export.xlsx', ['date' => $row['date']]) }}" class="btn btn-success btn-sm">XLSX</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
