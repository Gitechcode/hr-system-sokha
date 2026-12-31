@extends('layouts.app')

@section('title', 'Company & KPI Targets')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">Company &amp; KPI Targets</h1>
    </div>
    <div class="breadcrumb">Dashboard / Setup / Settings</div>
  </div>

  <div class="panel-card">
    <div class="panel-header-blue"><span>Company Profile &amp; Working Hours</span></div>
    <form method="POST" action="{{ route('settings.update') }}" class="panel-body">
      @csrf
      <div class="form-grid-3">
        <div class="field"><label for="set-name">Company Name (EN) *</label><input type="text" id="set-name" name="company_name" value="{{ $company->company_name }}" required></div>
        <div class="field"><label for="set-km">Company Name (KM)</label><input type="text" id="set-km" name="company_name_km" value="{{ $company->company_name_km }}" class="khmer"></div>
        <div class="field"><label for="set-code">Company Code *</label><input type="text" id="set-code" name="company_code" value="{{ $company->company_code }}" required></div>
        <div class="field"><label for="set-prep">Default Prepared By *</label><input type="text" id="set-prep" name="default_prepared_by" value="{{ $company->default_prepared_by }}" required></div>
        <div class="field"><label for="set-start">Work Start *</label><input type="time" id="set-start" name="default_work_start" value="{{ $company->default_work_start }}" required></div>
        <div class="field"><label for="set-end">Work End *</label><input type="time" id="set-end" name="default_work_end" value="{{ $company->default_work_end }}" required></div>
        <div class="field"><label for="set-grace">Late Grace (min) *</label><input type="number" min="0" id="set-grace" name="late_grace_minutes" value="{{ $company->late_grace_minutes }}" required></div>
        <div class="field"><label for="set-phone">Phone</label><input type="text" id="set-phone" name="phone" value="{{ $company->phone }}"></div>
        <div class="field"><label for="set-email">Email</label><input type="email" id="set-email" name="email" value="{{ $company->email }}"></div>
      </div>
      <div class="field"><label for="set-addr">Address</label><input type="text" id="set-addr" name="address" value="{{ $company->address }}"></div>
      <button type="submit" class="btn btn-primary">Save Company Settings</button>
    </form>
  </div>

  <div class="excel-card">
    <div class="excel-title-bar">
      <h2>Default Daily KPI Targets (All 20 Indicators)</h2>
    </div>
    <form method="POST" action="{{ route('settings.targets') }}">
      @csrf
      <div class="table-wrapper">
        <table class="excel-table">
          <thead>
            <tr>
              <th style="width:50px;">No.</th>
              <th style="text-align:start;">Indicator (KM / EN)</th>
              <th style="width:120px;">Unit</th>
              <th style="width:90px;">Direction</th>
              <th style="width:120px;">Default Target</th>
            </tr>
          </thead>
          <tbody>
            @foreach($indicators as $ind)
              <tr>
                <td style="text-align:center; font-weight:700;">{{ $ind->number }}</td>
                <td><strong class="khmer">{{ $ind->name_km }}</strong><br><span style="color:#475569;">{{ $ind->name_en }}</span></td>
                <td style="text-align:center;" class="khmer">{{ $ind->unit_km }} / {{ $ind->unit_en }}</td>
                <td style="text-align:center;"><span class="dir-badge dir-{{ $ind->direction }}">{{ $ind->direction }}</span></td>
                <td class="cell-input" style="text-align:center;">
                  <input type="number" step="any" name="default_targets[{{ $ind->id }}]" value="{{ $ind->default_target }}" class="excel-num-input" aria-label="Default target for {{ $ind->name_en }}">
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="panel-body" style="text-align:end; background:#f8fafc;">
        <button type="submit" class="btn btn-navy">Save Default KPI Targets</button>
      </div>
    </form>
  </div>
@endsection
