@extends('layouts.app')

@section('title', 'Shifts & Flexible Hours')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">Shifts &amp; Flexible Hours</h1>
      <span class="status-pill status-recorded khmer">វេនការងារ និងម៉ោងបត់បែន</span>
      <a href="{{ route('scan.index') }}" target="_blank" rel="noopener" class="pill-action pill-green">Open Scan Check-In</a>
    </div>
    <div class="breadcrumb">Dashboard / Shifts</div>
  </div>

  <div class="panel-card" style="padding:0.8rem 1rem; background:#eff6ff; border-color:#bfdbfe;">
    <strong style="color:#1e40af;">Easy Rotating Hours / ងាយស្រួលប្ដូរម៉ោងការងារ:</strong>
    <span class="khmer" style="color:#1e3a8a; font-size:0.86rem;">
      បង្កើតវេនការងារទុកជាមុន (ឧ. 8AM–5PM, 10AM–7PM, ឬ Flexible)។ ថ្ងៃណាប្ដូរម៉ោង គ្រាន់តែចុច <strong>Apply Today</strong> — ប្រព័ន្ធនឹងគណនានាទីយឺត (Late minutes) ដោយស្វ័យប្រវត្តិ!
    </span>
  </div>

  <!-- Shift Template Cards Grid -->
  <div class="stat-cards-grid" style="margin-block-end:1.25rem;">
    @foreach($shifts as $shift)
      <div class="panel-card" style="margin-block-end:0; border-top:4px solid {{ $shift->color }};">
        <div class="panel-body">
          <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:0.5rem;">
            <div>
              <div style="font-weight:700; font-size:1rem; color:#0f172a;">{{ $shift->name_en }}</div>
              @if($shift->name_km)<div class="emp-sub khmer">{{ $shift->name_km }}</div>@endif
            </div>
            @if($shift->is_default)
              <span class="status-pill status-achieved">Default</span>
            @elseif($shift->is_flexible)
              <span class="status-pill status-pending">Flexible</span>
            @endif
          </div>

          <div style="margin:0.8rem 0; font-size:1.15rem; font-weight:800; color:{{ $shift->color }};">
            {{ $shift->displayHours() }}
          </div>
          <div class="emp-sub" style="margin-bottom:0.85rem;">
            Code: <strong>{{ $shift->code }}</strong> &bull;
            Grace: <strong>{{ $shift->grace_minutes }} min</strong> &bull;
            Staff: <strong>{{ $shift->employees_count }}</strong>
          </div>

          <div style="display:flex; flex-wrap:wrap; gap:0.4rem;">
            <form method="POST" action="{{ route('shifts.apply-today', $shift) }}">
              @csrf
              <input type="hidden" name="work_date" value="{{ date('Y-m-d') }}">
              <button type="submit" class="btn btn-primary btn-sm">Apply Today</button>
            </form>
            @if(!$shift->is_default)
              <form method="POST" action="{{ route('shifts.default', $shift) }}">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-outline btn-sm">Set Default</button>
              </form>
              <form method="POST" action="{{ route('shifts.destroy', $shift) }}" onsubmit="return confirm('Delete shift {{ $shift->name_en }}?');">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">&times;</button>
              </form>
            @endif
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <!-- Add New Shift Template -->
  <div class="panel-card">
    <div class="panel-header-blue"><span>Create New Shift Template / បង្កើតវេនការងារថ្មី</span></div>
    <form method="POST" action="{{ route('shifts.store') }}" class="panel-body">
      @csrf
      <div class="form-grid-4">
        <div class="field">
          <label for="sh-code">Code *</label>
          <input type="text" id="sh-code" name="code" required placeholder="SH-0918">
        </div>
        <div class="field">
          <label for="sh-en">Shift Name (EN) *</label>
          <input type="text" id="sh-en" name="name_en" required placeholder="9AM–6PM Shift">
        </div>
        <div class="field">
          <label for="sh-km">Shift Name (KM)</label>
          <input type="text" id="sh-km" name="name_km" class="khmer" placeholder="វេន 9:00–18:00">
        </div>
        <div class="field">
          <label for="sh-color">Badge Color</label>
          <input type="color" id="sh-color" name="color" value="#0070b8" style="height:40px; padding:2px; width:100%;">
        </div>
      </div>

      <div class="form-grid-4">
        <div class="field">
          <label for="sh-start">Start Time</label>
          <input type="time" id="sh-start" name="start_time" value="09:00">
        </div>
        <div class="field">
          <label for="sh-end">End Time</label>
          <input type="time" id="sh-end" name="end_time" value="18:00">
        </div>
        <div class="field">
          <label for="sh-grace">Grace Period (min) *</label>
          <input type="number" id="sh-grace" name="grace_minutes" value="10" min="0" max="120" required>
        </div>
        <div class="field" style="display:flex; align-items:center; gap:0.5rem; padding-top:1.5rem;">
          <input type="checkbox" id="sh-flex" name="is_flexible" value="1">
          <label for="sh-flex" style="margin:0;">Flexible (no fixed late time)</label>
        </div>
      </div>

      <button type="submit" class="btn btn-primary">+ Save Shift Template</button>
    </form>
  </div>
@endsection
