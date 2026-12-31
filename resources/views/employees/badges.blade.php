<!DOCTYPE html>
<html lang="km">
<head>
  <meta charset="utf-8">
  <title>Printable Staff QR ID Badges | {{ $company->company_name }}</title>
  <link rel="stylesheet" href="{{ asset('css/hr-system.css') }}">
  <style>
    body { background: #f1f5f9; padding: 1.25rem; }
    .badge-toolbar {
      max-width: 1100px; margin: 0 auto 1rem; display: flex; flex-wrap: wrap;
      justify-content: space-between; align-items: center; gap: 0.75rem;
    }
    .badges-grid {
      max-width: 1100px; margin: 0 auto;
      display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem;
    }
    .id-badge {
      background: #fff; border: 1px solid #cbd5e1; border-radius: 8px;
      overflow: hidden; text-align: center; page-break-inside: avoid;
      box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }
    .id-badge-top {
      background: #142c50; color: #fff; padding: 0.65rem 0.5rem;
      border-bottom: 3px solid #d8b45c;
    }
    .id-badge-body { padding: 0.9rem 0.75rem; }
    .id-qr { width: 138px; height: 138px; margin: 0.45rem auto; display: block; border: 1px solid #e2e8f0; border-radius: 4px; padding: 4px; }
    @media print {
      body { background: #fff; padding: 0.25rem; }
      .no-print { display: none !important; }
      .badges-grid { grid-template-columns: repeat(3, 1fr); gap: 0.6rem; }
      .id-badge { box-shadow: none; border-color: #94a3b8; }
    }
    @media (max-width: 820px) { .badges-grid { grid-template-columns: repeat(2, 1fr); } }
  </style>
</head>
<body>
  <div class="badge-toolbar no-print">
    <div>
      <h1 style="margin:0; font-size:1.3rem;">Staff QR ID Badges / ប័ណ្ណស្កេន QR បុគ្គលិក</h1>
      <div class="emp-sub">Scan any badge at <code>{{ url('/scan') }}</code> to Check In / Check Out</div>
    </div>
    <div style="display:flex; gap:0.5rem; align-items:center;">
      <form method="GET" action="{{ route('employees.badges') }}" style="display:flex; gap:0.4rem;">
        <select name="branch_id" style="padding:0.35rem 0.6rem; border:1px solid #ced4da; border-radius:4px;">
          <option value="">All Branches</option>
          @foreach($branches as $b)
            <option value="{{ $b->id }}" @selected($selectedBranchId === $b->id)>{{ $b->name_en }}</option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-outline btn-sm">Filter</button>
      </form>
      <button type="button" onclick="window.print()" class="btn btn-navy btn-sm">Print Badges</button>
      <a href="{{ route('employees.index') }}" class="btn btn-outline btn-sm">&larr; Employees</a>
    </div>
  </div>

  <div class="badges-grid">
    @foreach($employees as $emp)
      <div class="id-badge">
        <div class="id-badge-top">
          <div style="font-weight:800; font-size:0.86rem;">{{ $company->company_name }}</div>
          <div class="khmer" style="font-size:0.72rem; opacity:0.88;">{{ $company->company_name_km }}</div>
        </div>
        <div class="id-badge-body">
          <div style="font-weight:800; font-size:0.98rem; color:#0f172a;">{{ $emp->full_name }}</div>
          @if($emp->full_name_km)<div class="khmer" style="font-size:0.82rem; color:#475569;">{{ $emp->full_name_km }}</div>@endif
          <div style="font-size:0.78rem; color:#64748b; margin-top:0.15rem;">{{ $emp->position }}</div>
          <img src="{{ $qrImages[$emp->id] }}" alt="QR badge for {{ $emp->full_name }}" class="id-qr">
          <div style="font-weight:800; font-size:0.92rem; color:#142c50; letter-spacing:0.06em;">{{ $emp->employee_code }}</div>
          <div style="font-size:0.72rem; color:#64748b;">{{ $emp->branch?->name_en ?? 'HQ' }} &bull; {{ $emp->defaultShift?->displayHours() ?? 'Flexible' }}</div>
        </div>
      </div>
    @endforeach
  </div>
</body>
</html>
