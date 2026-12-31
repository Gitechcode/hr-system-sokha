@extends('layouts.app')

@section('title', 'Public Holidays')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">Public &amp; Company Holidays</h1>
      <span class="status-pill status-achieved khmer">ថ្ងៃឈប់សម្រាកបុណ្យជាតិ</span>
    </div>
    <div class="breadcrumb">Dashboard / Holidays / {{ $year }}</div>
  </div>

  <div class="panel-card">
    <div class="panel-header-blue"><span>Add Holiday / បន្ថែមថ្ងៃឈប់សម្រាក</span></div>
    <form method="POST" action="{{ route('holidays.store') }}" class="panel-body">
      @csrf
      <div class="form-grid-4">
        <div class="field">
          <label for="hol-date">Date *</label>
          <input type="date" id="hol-date" name="holiday_date" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="field">
          <label for="hol-en">Holiday Name (EN) *</label>
          <input type="text" id="hol-en" name="name_en" required placeholder="e.g. Company Retreat">
        </div>
        <div class="field">
          <label for="hol-km">Holiday Name (KM)</label>
          <input type="text" id="hol-km" name="name_km" class="khmer" placeholder="ឈ្មោះថ្ងៃឈប់សម្រាក">
        </div>
        <div class="field" style="display:flex; align-items:center; gap:0.5rem; padding-top:1.5rem;">
          <input type="checkbox" id="hol-rec" name="is_recurring" value="1">
          <label for="hol-rec" style="margin:0;">Recurring every year</label>
        </div>
      </div>
      <button type="submit" class="btn btn-primary">+ Save Holiday</button>
    </form>
  </div>

  <div class="panel-card">
    <div class="panel-header-light">
      <span>Holiday Calendar ({{ $year }})</span>
      <span class="emp-sub">Total: {{ $holidays->count() }} holidays</span>
    </div>
    <div tabindex="0" role="region" aria-label="Holiday list" class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th scope="col" style="width:130px;">Date</th>
            <th scope="col">Holiday Name (EN / KM)</th>
            <th scope="col" style="width:130px;">Type</th>
            <th scope="col" style="width:90px;">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($holidays as $h)
            <tr>
              <td><strong>{{ $h->holiday_date->format('Y-m-d') }}</strong><div class="emp-sub">{{ $h->holiday_date->format('D') }}</div></td>
              <td>
                <div style="font-weight:700;">{{ $h->name_en }}</div>
                @if($h->name_km)<div class="emp-sub khmer">{{ $h->name_km }}</div>@endif
              </td>
              <td>
                <span class="status-pill {{ $h->is_recurring ? 'status-recorded' : 'status-monitor' }}">
                  {{ $h->is_recurring ? 'Annual / ប្រចាំឆ្នាំ' : 'Fixed Date' }}
                </span>
              </td>
              <td>
                <form method="POST" action="{{ route('holidays.destroy', $h) }}" onsubmit="return confirm('Delete this holiday?');">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">&times;</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" style="text-align:center; padding:1.5rem; color:#64748b;">No holidays found for {{ $year }}.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
