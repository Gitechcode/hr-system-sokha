<!DOCTYPE html>
<html lang="km">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Attendance Check-In | {{ $company->company_name }}</title>
  <style>
    :root {
      --bg: #f4f6f9;
      --surface: #ffffff;
      --ink: #1f2933;
      --ink-secondary: #495057;
      --ink-muted: #6c757d;
      --line: #dee2e6;
      --line-subtle: #f1f5f9;
      /* Exact Sokha HR Brand Palette */
      --b-blue: #0070b8;
      --b-sky: #2f96e2;
      --b-green: #0d8a3e;
      --b-yellow: #f5c000;
      --b-red: #db3b48;
      --b-slate: #6c757d;
      --radius: 14px;
    }

    *, *::before, *::after { box-sizing: border-box; }

    html, body {
      margin: 0;
      padding: 0;
      background-color: var(--bg);
      background-image: radial-gradient(#d5dfe9 1px, transparent 1px);
      background-size: 18px 18px;
      color: var(--ink);
      font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Inter", "Segoe UI", "Noto Sans Khmer", "Khmer OS Battambang", sans-serif;
      font-size: 14px;
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
    }

    .khmer {
      font-family: "Noto Sans Khmer", "Khmer OS Battambang", "Khmer Sangam MN", -apple-system, sans-serif;
    }

    /* Minimal Top Navigation */
    .topbar {
      height: 60px;
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--line);
      position: sticky;
      top: 0;
      z-index: 20;
    }

    .topbar-inner {
      max-width: 1120px;
      height: 100%;
      margin: 0 auto;
      padding: 0 1.5rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 0.65rem;
      text-decoration: none;
      color: var(--ink);
      font-weight: 600;
      font-size: 0.92rem;
    }

    .brand-mark {
      width: 30px;
      height: 30px;
      border-radius: 7px;
      background: var(--b-blue);
      color: #fff;
      display: grid;
      place-items: center;
      font-size: 0.74rem;
      font-weight: 800;
      letter-spacing: 0.02em;
    }

    .brand-sep { color: #cbd5e1; font-weight: 400; }
    .brand-sub { color: var(--b-blue); font-weight: 600; }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 0.45rem;
    }

    .nav-link {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      padding: 0.4rem 0.78rem;
      border-radius: 999px;
      border: 1px solid transparent;
      background: transparent;
      color: var(--ink-secondary);
      font: inherit;
      font-size: 0.82rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: background 0.14s ease, color 0.14s ease;
    }

    .nav-link:hover {
      background: var(--line-subtle);
      color: var(--ink);
    }

    .nav-link-outline {
      border-color: var(--b-blue);
      background: var(--b-blue);
      color: #fff;
    }
    .nav-link-outline:hover { background: #005d99; color: #fff; }

    /* Main Workspace */
    .page {
      max-width: 1120px;
      margin: 0 auto;
      padding: 3rem 1.5rem 3.5rem;
    }

    /* Toast Feedback Banner */
    .toast {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      padding: 0.85rem 1.1rem;
      border-radius: 12px;
      margin-bottom: 2rem;
      font-size: 0.88rem;
      border: 1px solid transparent;
    }
    .toast-ok { background: #eef9f2; border-color: #a7dfbc; color: var(--b-green); }
    .toast-warn { background: #fdf0f1; border-color: #f3c1c6; color: var(--b-red); }
    .toast strong { font-weight: 600; }

    /* Asymmetric Calm 2-Column Layout */
    .layout {
      display: grid;
      grid-template-columns: 440px 1fr;
      gap: 4rem;
      align-items: start;
    }

    /* Left Hero Clock */
    .clock-block {
      margin-bottom: 1.75rem;
    }

    .live-clock {
      font-size: 3.1rem;
      font-weight: 600;
      letter-spacing: -0.04em;
      line-height: 1;
      font-variant-numeric: tabular-nums;
      color: var(--ink);
    }

    .live-clock .sec {
      color: var(--b-blue);
      font-weight: 500;
      font-size: 2rem;
      margin-inline-start: 0.15rem;
    }

    .live-date {
      font-size: 0.92rem;
      color: var(--ink-secondary);
      margin-top: 0.5rem;
    }

    .summary-line {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.55rem;
      margin-top: 0.95rem;
      font-size: 0.82rem;
      color: var(--ink-secondary);
      font-variant-numeric: tabular-nums;
    }

    .summary-item {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
    }

    .summary-sep { color: #d1d5db; }

    .dot {
      width: 7px;
      height: 7px;
      border-radius: 999px;
      display: inline-block;
    }
    .dot-emerald { background: var(--b-green); }
    .dot-blue { background: var(--b-blue); }
    .dot-rose { background: var(--b-red); }
    .dot-gray { background: var(--b-slate); }

    /* Branded Primary Kiosk Card (distinct from Dashboard!) */
    .terminal-card {
      background: var(--surface);
      border: 1px solid #dbe4ee;
      border-top: 3.5px solid var(--b-blue);
      border-radius: var(--radius);
      padding: 1.5rem 1.55rem;
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    }

    /* Segmented Pill Control */
    .segmented {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      background: #f1f5f9;
      padding: 4px;
      border-radius: 999px;
      margin-bottom: 1.35rem;
    }

    .seg-btn {
      padding: 0.45rem 0.5rem;
      border: 0;
      border-radius: 999px;
      background: transparent;
      color: var(--ink-secondary);
      font: inherit;
      font-size: 0.82rem;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.14s ease, color 0.14s ease, box-shadow 0.14s ease;
    }

    .seg-btn[aria-selected="true"] {
      background: var(--b-blue);
      color: #fff;
      font-weight: 700;
      box-shadow: 0 2px 6px rgba(0, 112, 184, 0.25);
    }

    /* Form Controls */
    .field { margin-bottom: 1.15rem; }

    .label-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 0.4rem;
    }

    label {
      font-size: 0.8rem;
      font-weight: 500;
      color: var(--ink-secondary);
    }

    .label-hint {
      font-size: 0.74rem;
      color: var(--ink-muted);
    }

    .select,
    .code-input {
      width: 100%;
      border: 1px solid var(--line);
      border-radius: 9px;
      background: var(--surface);
      color: var(--ink);
      font: inherit;
      transition: border-color 0.14s ease, box-shadow 0.14s ease;
    }

    .select {
      padding: 0.6rem 0.8rem;
      font-size: 0.88rem;
      font-weight: 500;
    }

    .code-input {
      padding: 0.78rem 0.95rem 0.78rem 2.55rem;
      font-size: 1.12rem;
      font-weight: 600;
      letter-spacing: 0.05em;
      text-transform: uppercase;
    }

    .code-input::placeholder { color: #d1d5db; font-weight: 500; }

    .select:focus,
    .code-input:focus {
      outline: none;
      border-color: var(--b-blue);
      box-shadow: 0 0 0 3px rgba(0, 112, 184, 0.14);
    }

    .input-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }

    .input-icon {
      position: absolute;
      inset-inline-start: 0.85rem;
      color: var(--b-blue);
      pointer-events: none;
    }

    .btn-primary {
      width: 100%;
      margin-top: 0.2rem;
      padding: 0.78rem 1rem;
      border: 0;
      border-radius: 999px;
      background: var(--b-green);
      color: #fff;
      font: inherit;
      font-size: 0.9rem;
      font-weight: 700;
      cursor: pointer;
      transition: opacity 0.14s ease, transform 0.08s ease;
      box-shadow: 0 4px 12px rgba(13, 138, 62, 0.22);
    }
    .btn-primary:hover { opacity: 0.93; }
    .btn-primary:active { transform: scale(0.99); }

    .cam-btn {
      width: 100%;
      margin-top: 0.65rem;
      padding: 0.62rem 0.75rem;
      border: 1px solid #b8d8f2;
      border-radius: 999px;
      background: #eff7fd;
      color: var(--b-blue);
      font: inherit;
      font-size: 0.84rem;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.45rem;
      transition: background 0.14s ease, color 0.14s ease;
    }
    .cam-btn:hover { background: #dff0fc; color: #005892; }

    .viewfinder {
      display: none;
      margin-top: 0.75rem;
      border-radius: 10px;
      overflow: hidden;
      background: #000;
      border: 1px solid var(--line);
    }
    .viewfinder video { width: 100%; max-height: 220px; display: block; object-fit: cover; }

    /* Quiet Branded Mobile QR Card Underneath */
    .qr-footer {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-top: 1.15rem;
      padding: 0.9rem 1rem;
      background: var(--surface);
      border: 1px solid #dbe4ee;
      border-left: 4px solid var(--b-yellow);
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    .qr-box {
      width: 68px;
      height: 68px;
      padding: 4px;
      border-radius: 8px;
      background: var(--surface);
      border: 1px solid var(--line);
      flex-shrink: 0;
    }
    .qr-box img { width: 100%; height: 100%; display: block; }

    .qr-copy {
      font-size: 0.8rem;
      color: var(--ink-secondary);
      line-height: 1.45;
    }
    .qr-copy strong { color: var(--ink); font-weight: 700; display: block; }
    .qr-copy a {
      color: var(--b-blue);
      text-decoration: none;
      font-weight: 600;
    }
    .qr-copy a:hover { text-decoration: underline; }

    /* Right Column: Branded Floating Activity Feed Card */
    .feed-panel {
      background: var(--surface);
      border: 1px solid #dbe4ee;
      border-top: 3.5px solid var(--b-green);
      border-radius: var(--radius);
      padding: 1.15rem 1.25rem;
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    }

    .feed-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      padding-bottom: 0.9rem;
      border-bottom: 1px solid var(--line-subtle);
    }

    .feed-title {
      font-size: 0.92rem;
      font-weight: 700;
      color: var(--ink);
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .count-badge {
      font-size: 0.72rem;
      font-weight: 700;
      color: var(--b-green);
      background: rgba(13, 138, 62, 0.12);
      padding: 0.12rem 0.52rem;
      border-radius: 999px;
      font-variant-numeric: tabular-nums;
    }

    .search-input {
      width: 210px;
      padding: 0.38rem 0.78rem;
      border: 1px solid #cbd5e1;
      border-radius: 999px;
      background: #f8fafc;
      color: var(--ink);
      font: inherit;
      font-size: 0.82rem;
    }
    .search-input::placeholder { color: var(--ink-muted); }
    .search-input:focus { outline: none; border-color: var(--b-blue); }

    .feed-list {
      max-height: 560px;
      overflow-y: auto;
    }

    .feed-row {
      display: flex;
      align-items: center;
      gap: 0.85rem;
      padding: 0.78rem 0.35rem;
      border-bottom: 1px solid var(--line-subtle);
      transition: background 0.12s ease;
    }
    .feed-row:hover {
      background: #f8fafc;
      border-radius: 8px;
    }

    .avatar {
      width: 36px;
      height: 36px;
      border-radius: 999px;
      background: #eef4fa;
      color: var(--b-blue);
      border: 2px solid var(--b-blue);
      display: grid;
      place-items: center;
      font-size: 0.72rem;
      font-weight: 800;
      flex-shrink: 0;
    }
    .avatar.av-early { background: #eef9f2; color: var(--b-green); border-color: var(--b-green); }
    .avatar.av-late { background: #fdf0f1; color: var(--b-red); border-color: var(--b-red); }

    .row-main { flex: 1; min-width: 0; }

    .row-name {
      font-size: 0.88rem;
      font-weight: 600;
      color: var(--ink);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .row-sub {
      font-size: 0.76rem;
      color: var(--ink-muted);
      margin-top: 0.1rem;
      font-variant-numeric: tabular-nums;
    }

    .row-times {
      text-align: right;
      white-space: nowrap;
      font-variant-numeric: tabular-nums;
    }

    .time-main {
      font-size: 0.86rem;
      font-weight: 600;
      color: var(--ink);
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 0.45rem;
    }

    .time-out {
      font-size: 0.75rem;
      color: var(--ink-muted);
      margin-top: 0.1rem;
    }

    .status-text {
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
      font-size: 0.75rem;
      font-weight: 500;
    }
    .st-early { color: var(--b-green); font-weight: 600; }
    .st-good { color: var(--b-blue); font-weight: 600; }
    .st-late { color: var(--b-red); font-weight: 600; }

    .empty {
      padding: 3rem 1rem;
      text-align: center;
      color: var(--ink-muted);
      font-size: 0.86rem;
    }

    /* Responsive */
    @media (max-width: 920px) {
      .layout {
        grid-template-columns: 1fr;
        gap: 2.5rem;
      }
      .page { padding: 2rem 1.25rem; }
      .search-input { width: 150px; }
    }

    @media (max-width: 520px) {
      .live-clock { font-size: 2.4rem; }
      .live-clock .sec { font-size: 1.5rem; }
      .brand-sep, .brand-sub { display: none; }
      .feed-header { flex-wrap: wrap; }
      .search-input { width: 100%; }
    }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <a href="{{ route('scan.index') }}" class="brand">
        <span class="brand-mark" aria-hidden="true">HR</span>
        <span>{{ $company->company_name }}</span>
        <span class="brand-sep">/</span>
        <span class="brand-sub">Attendance</span>
      </a>

      <nav class="nav-links" aria-label="Quick links">
        <button type="button" id="sound-toggle" class="nav-link" aria-pressed="true">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--b-blue)" stroke-width="2.2" aria-hidden="true"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>
          <span id="sound-label">Sound on</span>
        </button>
        <a href="{{ route('staff.app') }}" class="nav-link">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--b-green)" stroke-width="2.2" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
          <span>Staff App</span>
        </a>
        <a href="{{ route('dashboard') }}" class="nav-link nav-link-outline">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
          <span>Dashboard</span>
        </a>
      </nav>
    </div>
  </header>

  <main class="page">
    @if(session('scan_result'))
      @php $res = session('scan_result'); $isWarn = in_array($res['tag'], ['late', 'early_out']); @endphp
      <div id="scan-feedback-banner" class="toast {{ $isWarn ? 'toast-warn' : 'toast-ok' }}" role="status" data-sound="{{ $isWarn ? 'warn' : 'ok' }}">
        <div><strong>{{ $res['employee'] }}</strong> ({{ $res['code'] }}) — {{ $res['message'] }}</div>
        <span style="font-size:0.78rem; opacity:0.85;">{{ $res['shift'] }}</span>
      </div>
    @endif

    @if(session('scan_error'))
      <div id="scan-feedback-banner" class="toast toast-warn" role="alert" data-sound="error">
        <div><strong>Not found:</strong> {{ session('scan_error') }}</div>
      </div>
    @endif

    <div class="layout">
      <!-- Left: Calm Clock + Focused Scan Card -->
      <section aria-label="Check-in terminal">
        <div class="clock-block">
          <div class="live-clock" aria-live="off">
            <span id="clock-hm">--:--</span><span id="clock-sec" class="sec">:--</span>
          </div>
          <div id="live-date" class="live-date">{{ \Carbon\Carbon::parse($today)->format('l, d F Y') }}</div>
          <div class="summary-line">
            <span class="summary-item"><span class="dot dot-emerald"></span><strong>{{ $kioskStats['checked_in'] }}</strong> / {{ $kioskStats['total_active'] }} checked in</span>
            <span class="summary-sep">·</span>
            <span class="summary-item"><span class="dot dot-blue"></span>{{ $kioskStats['on_time'] }} on time</span>
            <span class="summary-sep">·</span>
            <span class="summary-item"><span class="dot dot-rose"></span>{{ $kioskStats['late'] }} late</span>
          </div>
        </div>

        <div class="terminal-card">
          <form id="scan-form" method="POST" action="{{ route('scan.submit') }}">
            @csrf
            <input type="hidden" id="scan-method" name="method" value="kiosk_code">
            <input type="hidden" id="scan-mode" name="mode" value="auto">

            <div class="segmented" role="tablist" aria-label="Scan mode">
              <button type="button" class="seg-btn" data-mode="auto" role="tab" aria-selected="true">Auto</button>
              <button type="button" class="seg-btn" data-mode="check_in" role="tab" aria-selected="false">Check in</button>
              <button type="button" class="seg-btn" data-mode="check_out" role="tab" aria-selected="false">Check out</button>
            </div>

            <div class="field">
              <div class="label-row">
                <label for="kiosk-shift" class="khmer">Shift · វេនការងារ</label>
                <span class="label-hint">Late auto-calculated</span>
              </div>
              <select id="kiosk-shift" name="shift_id" class="select khmer">
                @foreach($shifts as $sh)
                  <option value="{{ $sh->id }}" @selected($selectedShiftId === $sh->id)>
                    {{ $sh->name_en }} · {{ $sh->displayHours() }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="field">
              <div class="label-row">
                <label for="employee_code" class="khmer">Employee ID or QR · អត្តលេខ</label>
                <span class="label-hint">Enter to submit</span>
              </div>
              <div class="input-wrap">
                <svg class="input-icon" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><line x1="7" y1="12" x2="17" y2="12"/></svg>
                <input type="text" id="employee_code" name="employee_code" list="employee-codes-list" class="code-input" placeholder="EMP-001" required autofocus autocomplete="off">
                <datalist id="employee-codes-list">
                  @foreach($employees as $emp)
                    <option value="{{ $emp->employee_code }}">{{ $emp->full_name }}</option>
                  @endforeach
                </datalist>
              </div>
            </div>

            <button type="submit" id="submit-btn" class="btn-primary">Check in / out</button>

            <button type="button" id="start-camera-btn" class="cam-btn">
              <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
              <span class="khmer">Scan with camera · ស្កេនតាមកាមេរ៉ា</span>
            </button>
            <button type="button" id="stop-camera-btn" class="cam-btn" style="display:none; color:#dc2626; border-color:#fecaca;">Stop camera</button>

            <div id="camera-status" style="font-size:0.76rem; color:#6b7280; text-align:center; margin-top:0.45rem;"></div>
            <div id="camera-box" class="viewfinder">
              <video id="camera-video" playsinline muted></video>
            </div>
          </form>
        </div>

        <div class="qr-footer">
          <div class="qr-box">
            <img src="{{ $kioskQrSvg }}" alt="QR code to open kiosk on phone">
          </div>
          <div class="qr-copy">
            <strong>Open on a phone</strong>
            Scan to check in from your mobile browser. Office code: <strong>{{ $company->company_code ?? 'SHR-2026' }}</strong>
            @auth
              <br><a href="{{ route('employees.badges') }}">Print staff QR badges →</a>
            @endauth
          </div>
        </div>
      </section>

      <!-- Right: Calm Hairline Activity Feed -->
      <section class="feed-panel" aria-label="Today's check-ins">
        <div class="feed-header">
          <div class="feed-title">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--b-green)" stroke-width="2.3" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
            <span>Today</span>
            <span class="count-badge">{{ $recentScans->count() }}</span>
          </div>
          <label for="feed-search" style="position:absolute; clip-path:inset(50%); width:1px; height:1px; overflow:hidden;">Search staff</label>
          <input type="search" id="feed-search" class="search-input" placeholder="Search name or ID…">
        </div>

        <div class="feed-list" id="scan-feed-list">
          @forelse($recentScans as $att)
            @php
              $tag = $att->check_in_tag ?: ($att->status === 'late' ? 'late' : 'good');
              $initials = strtoupper(substr($att->employee?->full_name ?? 'S', 0, 2));
              $dotClass = $tag === 'early' ? 'dot-emerald' : ($tag === 'late' ? 'dot-rose' : 'dot-blue');
              $stClass = $tag === 'early' ? 'st-early' : ($tag === 'late' ? 'st-late' : 'st-good');
              $avClass = $tag === 'early' ? 'av-early' : ($tag === 'late' ? 'av-late' : '');
            @endphp
            <div class="feed-row">
              <div class="avatar {{ $avClass }}" aria-hidden="true">{{ $initials }}</div>
              <div class="row-main">
                <div class="row-name">{{ $att->employee?->full_name }}</div>
                <div class="row-sub">{{ $att->employee?->employee_code }} · {{ $att->shift?->displayHours() ?? 'Default' }}</div>
              </div>
              <div class="row-times">
                <div class="time-main">
                  <span class="status-text {{ $stClass }}">
                    <span class="dot {{ $dotClass }}" aria-hidden="true"></span>
                    @if($tag === 'early') Early @elseif($tag === 'late') Late {{ $att->late_minutes }}m @else On time @endif
                  </span>
                  <span>{{ $att->check_in }}</span>
                </div>
                <div class="time-out">Out {{ $att->check_out ?? '—' }}</div>
              </div>
            </div>
          @empty
            <div class="empty">No check-ins recorded yet today.</div>
          @endforelse
        </div>
      </section>
    </div>
  </main>

  <script>
    // Calm Live Clock (Phnom Penh)
    function updateClock() {
      const now = new Date();
      const parts = now.toLocaleTimeString('en-GB', { hour12: false, timeZone: 'Asia/Phnom_Penh' }).split(':');
      document.getElementById('clock-hm').textContent = `${parts[0]}:${parts[1]}`;
      document.getElementById('clock-sec').textContent = `:${parts[2]}`;
      document.getElementById('live-date').textContent = now.toLocaleDateString('en-GB', {
        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'Asia/Phnom_Penh'
      });
    }
    updateClock();
    setInterval(updateClock, 1000);

    // Segmented Mode Toggle
    const modeInput = document.getElementById('scan-mode');
    const submitBtn = document.getElementById('submit-btn');
    const labels = { auto: 'Check in / out', check_in: 'Check in', check_out: 'Check out' };
    document.querySelectorAll('.seg-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        modeInput.value = btn.dataset.mode;
        submitBtn.textContent = labels[btn.dataset.mode] || 'Submit';
        document.querySelectorAll('.seg-btn').forEach((b) => b.setAttribute('aria-selected', String(b === btn)));
        document.getElementById('employee_code')?.focus();
      });
    });

    // Subtle Sound Toggle
    let soundOn = localStorage.getItem('kiosk_sound') !== 'off';
    const soundBtn = document.getElementById('sound-toggle');
    const soundLbl = document.getElementById('sound-label');
    function syncSound() {
      soundBtn.setAttribute('aria-pressed', String(soundOn));
      soundLbl.textContent = soundOn ? 'Sound on' : 'Muted';
    }
    syncSound();
    soundBtn.addEventListener('click', () => {
      soundOn = !soundOn;
      localStorage.setItem('kiosk_sound', soundOn ? 'on' : 'off');
      syncSound();
    });

    const fb = document.getElementById('scan-feedback-banner');
    if (fb && soundOn) {
      try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.connect(gain); gain.connect(ctx.destination);
        osc.frequency.value = fb.dataset.sound === 'ok' ? 880 : 420;
        gain.gain.setValueAtTime(0.06, ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.18);
        osc.start(); osc.stop(ctx.currentTime + 0.18);
      } catch (_) {}
    }

    // Live Search Filter
    document.getElementById('feed-search')?.addEventListener('input', (e) => {
      const q = e.target.value.trim().toLowerCase();
      document.querySelectorAll('#scan-feed-list .feed-row').forEach((row) => {
        row.style.display = !q || row.textContent.toLowerCase().includes(q) ? 'flex' : 'none';
      });
    });

    // Camera QR Scanner (native BarcodeDetector)
    const startBtn = document.getElementById('start-camera-btn');
    const stopBtn = document.getElementById('stop-camera-btn');
    const camBox = document.getElementById('camera-box');
    const video = document.getElementById('camera-video');
    const camStatus = document.getElementById('camera-status');
    const codeInput = document.getElementById('employee_code');
    const methodInput = document.getElementById('scan-method');
    const form = document.getElementById('scan-form');
    let stream = null, scanning = false;

    function stopCamera() {
      scanning = false;
      if (stream) { stream.getTracks().forEach(t => t.stop()); stream = null; }
      camBox.style.display = 'none';
      stopBtn.style.display = 'none';
      startBtn.style.display = 'inline-flex';
      camStatus.textContent = '';
    }
    stopBtn.addEventListener('click', stopCamera);

    startBtn.addEventListener('click', async () => {
      if (!('BarcodeDetector' in window)) {
        camStatus.textContent = 'Camera scanning works on Chrome/Edge/Android. You can use a USB scanner or enter an ID above.';
        return;
      }
      try {
        stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
        video.srcObject = stream;
        await video.play();
        camBox.style.display = 'block';
        startBtn.style.display = 'none';
        stopBtn.style.display = 'inline-flex';
        camStatus.textContent = 'Point camera at a staff QR badge…';
        scanning = true;

        const detector = new BarcodeDetector({ formats: ['qr_code'] });
        const loop = async () => {
          if (!scanning) return;
          try {
            const codes = await detector.detect(video);
            if (codes.length > 0) {
              codeInput.value = codes[0].rawValue.trim();
              methodInput.value = 'qr_scan';
              stopCamera();
              form.submit();
              return;
            }
          } catch (_) {}
          requestAnimationFrame(loop);
        };
        loop();
      } catch (err) {
        camStatus.textContent = 'Camera error: ' + err.message;
      }
    });
  </script>
</body>
</html>
