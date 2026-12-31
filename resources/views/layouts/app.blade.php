<!DOCTYPE html>
<html lang="{{ $uiLocale === 'km' ? 'km' : 'en' }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Dashboard') | {{ $navCompany->company_name ?? 'HR System Sokha' }}</title>
  <link rel="stylesheet" href="{{ asset('css/hr-system.css') }}">
  @stack('styles')
</head>
<body>
  <a href="#main-content" class="skip-link">Skip to main content</a>

  <div class="app-shell">
    <!-- Left Dark Charcoal Sidebar (CheckinMe-inspired) -->
    <aside id="app-sidebar" class="sidebar" aria-label="Sidebar">
      <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <div class="brand-logo" aria-hidden="true">HR</div>
        <div class="brand-meta">
          <div class="brand-name">{{ $navCompany->company_name ?? 'Sokha HR Company' }}</div>
          <div class="brand-code">Code: {{ $navCompany->company_code ?? 'SHR-2026' }}</div>
        </div>
      </a>

      <div class="sidebar-search">
        <label for="sidebar-search-input" class="visually-hidden">Search menu</label>
        <input type="search" id="sidebar-search-input" placeholder="Search" autocomplete="off">
      </div>

      <nav class="sidebar-nav" aria-label="Primary">
        <ul id="sidebar-menu">
          <li class="sidebar-item">
            <a href="{{ route('dashboard') }}" class="sidebar-link" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 13l4-4"/><circle cx="12" cy="12" r="9"/></svg>
              <span>Dashboard</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a href="{{ route('employees.index') }}" class="sidebar-link" @if(request()->routeIs('employees.*')) aria-current="page" @endif>
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
              <span>Employees</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a href="{{ route('attendances.index') }}" class="sidebar-link" @if(request()->routeIs('attendances.*')) aria-current="page" @endif>
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              <span>Attendances</span>
              <span class="sidebar-badge badge-blue">Live</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a href="{{ route('radar.index') }}" class="sidebar-link" @if(request()->routeIs('radar.*')) aria-current="page" @endif>
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/><line x1="12" y1="12" x2="19" y2="5"/></svg>
              <span>Staff Radar</span>
              <span class="sidebar-badge badge-gold">New</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a href="{{ route('scan.index') }}" class="sidebar-link" target="_blank" rel="noopener">
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
              <span>Scan Check-In</span>
              <span class="sidebar-badge badge-gold">QR</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a href="{{ route('staff.app') }}" class="sidebar-link" target="_blank" rel="noopener">
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="6" y="2" width="12" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
              <span>Staff Mobile App</span>
              <span class="sidebar-badge badge-blue">App</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a href="{{ route('shifts.index') }}" class="sidebar-link" @if(request()->routeIs('shifts.*')) aria-current="page" @endif>
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              <span>Shifts</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a href="{{ route('holidays.index') }}" class="sidebar-link" @if(request()->routeIs('holidays.*')) aria-current="page" @endif>
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>
              <span>Holidays</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a href="{{ route('leaves.index') }}" class="sidebar-link" @if(request()->routeIs('leaves.*')) aria-current="page" @endif>
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="18" y1="8" x2="23" y2="13"/><line x1="23" y1="8" x2="18" y2="13"/></svg>
              <span>Leave</span>
              @if(($navPendingLeaves ?? 0) > 0)<span class="sidebar-badge badge-gold">{{ $navPendingLeaves }}</span>@endif
            </a>
          </li>

          <li class="sidebar-item">
            <a href="{{ route('overtimes.index') }}" class="sidebar-link" @if(request()->routeIs('overtimes.*')) aria-current="page" @endif>
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
              <span>Overtime</span>
              @if(($navPendingOts ?? 0) > 0)<span class="sidebar-badge badge-gold">{{ $navPendingOts }}</span>@endif
            </a>
          </li>

          <li class="sidebar-item">
            <a href="{{ route('discipline.index') }}" class="sidebar-link" @if(request()->routeIs('discipline.*')) aria-current="page" @endif>
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              <span>Discipline</span>
              <span class="sidebar-badge badge-gold">New</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a href="{{ route('coaching.index') }}" class="sidebar-link" @if(request()->routeIs('coaching.*')) aria-current="page" @endif>
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
              <span>Coaching (1-2-1)</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a href="{{ route('operations.index') }}" class="sidebar-link" @if(request()->routeIs('operations.*')) aria-current="page" @endif>
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
              <span>HR Operations</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a href="{{ route('payrolls.index') }}" class="sidebar-link" @if(request()->routeIs('payrolls.*')) aria-current="page" @endif>
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
              <span>Payrolls</span>
              <span class="sidebar-badge badge-gold">New</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a href="{{ route('feedbacks.index') }}" class="sidebar-link" @if(request()->routeIs('feedbacks.*')) aria-current="page" @endif>
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              <span>Feedback</span>
              @if(($navOpenFeedbacks ?? 0) > 0)<span class="sidebar-badge badge-blue">{{ $navOpenFeedbacks }}</span>@endif
            </a>
          </li>

          <li class="sidebar-item">
            @php $isSetup = request()->routeIs('setup.*') || request()->routeIs('settings.*') || request()->routeIs('users.*'); @endphp
            <button type="button" class="sidebar-group-btn" aria-expanded="{{ $isSetup ? 'true' : 'false' }}" aria-controls="submenu-setup">
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
              <span>Setup</span>
              <span class="sidebar-chevron" aria-hidden="true">&#8250;</span>
            </button>
            <ul id="submenu-setup" class="sidebar-submenu" @if(!$isSetup) hidden @endif>
              <li>
                <a href="{{ route('setup.index') }}" class="sidebar-link" @if(request()->routeIs('setup.*')) aria-current="page" @endif>
                  <span>Branches &amp; Depts</span>
                </a>
              </li>
              <li>
                <a href="{{ route('settings.index') }}" class="sidebar-link" @if(request()->routeIs('settings.*')) aria-current="page" @endif>
                  <span>Company &amp; KPI Targets</span>
                </a>
              </li>
              <li>
                <a href="{{ route('users.index') }}" class="sidebar-link" @if(request()->routeIs('users.*')) aria-current="page" @endif>
                  <span>User Accounts</span>
                </a>
              </li>
              <li>
                <a href="{{ route('employees.badges') }}" class="sidebar-link" target="_blank" rel="noopener">
                  <span>Staff QR ID Badges</span>
                </a>
              </li>
            </ul>
          </li>

          <li class="sidebar-item">
            <a href="{{ route('reports.index') }}" class="sidebar-link" @if(request()->routeIs('reports.*')) aria-current="page" @endif>
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
              <span>Reports</span>
            </a>
          </li>
        </ul>
      </nav>

      <div class="sidebar-footer">
        Daily HR System v1.0<br>
        Laravel 12 &bull; SQLite
      </div>
    </aside>

    <!-- Main Column -->
    <div class="main-col">
      <header class="topbar">
        <div class="topbar-left">
          <button type="button" id="sidebar-toggle" class="icon-btn" aria-label="Toggle sidebar" aria-controls="app-sidebar" aria-expanded="true">
            <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
          </button>
          <span class="khmer" style="font-size:0.84rem; color:#495057; font-weight:600;">
            @if($uiLocale === 'km')
              {{ $navCompany->company_name_km ?? 'ប្រព័ន្ធធនធានមនុស្ស' }}
            @elseif($uiLocale === 'en')
              {{ $navCompany->company_name ?? 'HR Management System' }}
            @else
              {{ $navCompany->company_name_km ?? 'ប្រព័ន្ធធនធានមនុស្ស' }} / {{ $navCompany->company_name ?? 'Sokha HR' }}
            @endif
          </span>
        </div>

        <div class="topbar-right">
          <form method="POST" action="{{ route('locale.switch') }}" class="locale-switcher" aria-label="Language display mode">
            @csrf
            <button type="submit" name="locale" value="both" class="locale-btn {{ $uiLocale === 'both' ? 'is-active' : '' }}" title="Khmer + English">KM/EN</button>
            <button type="submit" name="locale" value="en" class="locale-btn {{ $uiLocale === 'en' ? 'is-active' : '' }}" title="English">EN</button>
            <button type="submit" name="locale" value="km" class="locale-btn {{ $uiLocale === 'km' ? 'is-active' : '' }}" title="Khmer">ខ្មែរ</button>
          </form>

          <div class="user-chip">
            <span class="user-avatar" aria-hidden="true">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</span>
            <span>{{ Auth::user()->name ?? 'User' }}</span>
          </div>

          <button type="button" id="fullscreen-toggle" class="icon-btn" aria-label="Toggle fullscreen">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
          </button>

          <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm">Logout</button>
          </form>
        </div>
      </header>

      <main id="main-content" class="main-content">
        @if(session('success'))
          <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if($errors->any())
          <div class="alert alert-error" role="alert">
            <strong>Please check the following:</strong>
            <ul style="margin:0.35rem 0 0; padding-inline-start:1.25rem;">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </main>

      <footer class="app-footer">
        <div>Powered by <strong>{{ $navCompany->company_name ?? 'HR System Sokha' }}</strong> &mdash; Daily HR Dashboard (Khmer / English)</div>
        <div style="display:flex; gap:1rem;">
          <a href="{{ route('dashboard.export.xlsx') }}">Export Excel</a>
          <a href="{{ route('dashboard.export.csv') }}">Export CSV</a>
          <a href="{{ route('dashboard.print') }}" target="_blank" rel="noopener">Print Report</a>
          <a href="{{ route('settings.index') }}">KPI Targets</a>
        </div>
      </footer>
    </div>
  </div>

  <script src="{{ asset('js/hr-system.js') }}"></script>
  @stack('scripts')
</body>
</html>
