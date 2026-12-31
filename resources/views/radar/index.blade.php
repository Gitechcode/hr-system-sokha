@extends('layouts.app')

@section('title', 'Live Office Floor')

@push('styles')
<style>
  /* Brand Colors (same palette as Dashboard, completely unique layout & design!) */
  :root {
    --b-green: #0d8a3e;
    --b-yellow: #f5c000;
    --b-red: #db3b48;
    --b-blue: #0070b8;
    --b-sky: #2f96e2;
    --b-slate: #6c757d;
    --b-ink: #1f2933;
    --b-muted: #64748b;
  }

  /* 1. Sleek Single-Row Command Ribbon (replaces cloned KPI boxes!) */
  .cmd-ribbon {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 0.72rem 1rem;
    margin-bottom: 1rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
  }
  .cmd-filters {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.4rem;
  }
  .cf-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.36rem;
    padding: 0.32rem 0.68rem;
    border-radius: 999px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    color: var(--b-ink);
    font: inherit;
    font-size: 0.76rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.14s ease;
  }
  .cf-chip:hover { border-color: #94a3b8; }
  .cf-chip svg { width: 14px; height: 14px; flex-shrink: 0; }
  .cf-chip .cf-n {
    padding: 0 0.4rem;
    border-radius: 999px;
    background: #fff;
    font-size: 0.7rem;
  }
  .cf-chip[data-filter="working"] { color: var(--b-green); }
  .cf-chip[data-filter="late"] { color: #9c7a00; }
  .cf-chip[data-filter="missing"] { color: var(--b-red); }
  .cf-chip[data-filter="done"] { color: var(--b-slate); }
  .cf-chip[data-filter="off"] { color: var(--b-blue); }

  .cf-chip[data-filter="all"].active { background: var(--b-blue); border-color: var(--b-blue); color: #fff; }
  .cf-chip[data-filter="working"].active { background: var(--b-green); border-color: var(--b-green); color: #fff; }
  .cf-chip[data-filter="late"].active { background: var(--b-yellow); border-color: var(--b-yellow); color: #212529; }
  .cf-chip[data-filter="missing"].active { background: var(--b-red); border-color: var(--b-red); color: #fff; }
  .cf-chip[data-filter="done"].active { background: var(--b-slate); border-color: var(--b-slate); color: #fff; }
  .cf-chip[data-filter="off"].active { background: var(--b-sky); border-color: var(--b-sky); color: #fff; }
  .cf-chip.active .cf-n { background: rgba(255, 255, 255, 0.25); color: inherit; }

  .cmd-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.45rem;
  }
  .cmd-in {
    padding: 0.34rem 0.65rem;
    border: 1px solid #cbd5e1;
    border-radius: 999px;
    font-size: 0.78rem;
    background: #f8fafc;
    color: var(--b-ink);
  }
  .cmd-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.34rem;
    padding: 0.36rem 0.8rem;
    border-radius: 999px;
    border: 0;
    font: inherit;
    font-size: 0.76rem;
    font-weight: 700;
    cursor: pointer;
    transition: transform 0.12s ease, opacity 0.12s ease;
  }
  .cmd-btn:hover { opacity: 0.92; }
  .cmd-btn:active { transform: scale(0.96); }
  .cmd-btn-yellow { background: var(--b-yellow); color: #212529; }
  .cmd-btn-blue { background: var(--b-blue); color: #fff; }
  .cmd-btn-ghost { background: #eef2f6; color: var(--b-ink); }

  /* 2. Unique Asymmetric Stage: Blueprint Floorplan (Left) + Live Feed Rail (Right) */
  .radar-stage {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 308px;
    gap: 1rem;
    align-items: start;
  }
  @media (max-width: 1120px) {
    .radar-stage { grid-template-columns: 1fr; }
  }

  /* Architectural Dot-Grid Office Blueprint Canvas */
  .blueprint-canvas {
    background-color: #f8fafc;
    background-image: radial-gradient(#cfd8e3 1px, transparent 1px);
    background-size: 18px 18px;
    border: 1px solid #dbe4ee;
    border-radius: 16px;
    padding: 1rem;
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    gap: 0.9rem;
  }
  @media (max-width: 780px) {
    .blueprint-canvas { grid-template-columns: 1fr; }
    .pod-span-8, .pod-span-4, .pod-span-6 { grid-column: 1 / -1 !important; }
  }

  .pod-span-8 { grid-column: span 8; }
  .pod-span-4 { grid-column: span 4; }
  .pod-span-6 { grid-column: span 6; }

  .room-pod {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 0.85rem 0.95rem 1rem;
    box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
    transition: opacity 0.18s ease, transform 0.18s ease, border-color 0.18s ease;
    position: relative;
  }
  .room-pod.dimmed { opacity: 0.35; }
  .room-pod.p-working { border-top: 3px solid var(--b-green); }
  .room-pod.p-missing { border-top: 3px solid var(--b-red); background: #fff9f9; }
  .room-pod.p-late { border-top: 3px solid var(--b-yellow); }
  .room-pod.p-done { border-top: 3px solid var(--b-slate); }
  .room-pod.p-off { border-top: 3px solid var(--b-blue); }

  .pod-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.72rem;
  }
  .pod-label {
    display: flex;
    align-items: center;
    gap: 0.45rem;
  }
  .pod-ico {
    width: 30px;
    height: 30px;
    border-radius: 9px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
  }
  .p-working .pod-ico { background: rgba(13, 138, 62, 0.12); color: var(--b-green); }
  .p-missing .pod-ico { background: rgba(219, 59, 72, 0.12); color: var(--b-red); }
  .p-late .pod-ico { background: rgba(245, 192, 0, 0.22); color: #9c7a00; }
  .p-done .pod-ico { background: rgba(108, 117, 125, 0.14); color: var(--b-slate); }
  .p-off .pod-ico { background: rgba(0, 112, 184, 0.12); color: var(--b-blue); }

  .pod-title { font-size: 0.86rem; font-weight: 800; color: var(--b-ink); line-height: 1.15; }
  .pod-km { font-size: 0.67rem; color: var(--b-muted); }
  .pod-badge {
    font-size: 0.7rem;
    font-weight: 800;
    padding: 0.14rem 0.5rem;
    border-radius: 999px;
    background: #f1f5f9;
    color: var(--b-ink);
  }
  .p-missing .pod-badge { background: rgba(219, 59, 72, 0.12); color: var(--b-red); }
  .p-working .pod-badge { background: rgba(13, 138, 62, 0.12); color: var(--b-green); }

  .desk-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 0.6rem;
  }
  .staff-chip {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.22rem;
    width: 72px;
    padding: 0.35rem 0.2rem;
    border-radius: 12px;
    border: 1px solid transparent;
    background: transparent;
    cursor: pointer;
    font: inherit;
    color: var(--b-ink);
    transition: background 0.14s ease, transform 0.14s ease, border-color 0.14s ease;
  }
  .staff-chip:hover {
    background: #fff;
    border-color: #cbd5e1;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(15, 23, 42, 0.06);
  }
  .chip-ava {
    position: relative;
    width: 46px;
    height: 46px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-weight: 800;
    font-size: 0.8rem;
    background: #f1f5f9;
    border: 2.5px solid #cbd5e1;
  }
  .chip-ava img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; }
  .p-working .chip-ava { border-color: var(--b-green); color: var(--b-green); background: #eef9f2; }
  .p-missing .chip-ava { border-color: var(--b-red); color: var(--b-red); background: #fdf0f1; }
  .p-late .chip-ava { border-color: var(--b-yellow); color: #8c6d00; background: #fffbe6; }
  .p-done .chip-ava { border-color: var(--b-slate); color: var(--b-slate); background: #f1f3f5; }
  .p-off .chip-ava { border-color: var(--b-blue); color: var(--b-blue); background: #eaf3fb; }

  .chip-dot-mood {
    position: absolute;
    bottom: -2px;
    right: -3px;
    font-size: 0.78rem;
    background: #fff;
    border-radius: 50%;
    line-height: 1;
    padding: 1px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.16);
  }
  .chip-name {
    font-size: 0.71rem;
    font-weight: 700;
    max-width: 70px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .chip-time {
    font-size: 0.62rem;
    font-weight: 600;
    color: var(--b-muted);
    font-variant-numeric: tabular-nums;
    margin-top: -2px;
  }
  .spot-flash {
    outline: 3px solid var(--b-yellow) !important;
    background: #fffdf0 !important;
  }

  /* Right Rail: Distinct Minimal Live Feed (NOT Dashboard blue headers!) */
  .live-rail {
    display: flex;
    flex-direction: column;
    gap: 0.9rem;
  }
  .rail-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 0.9rem 1rem;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
  }
  .rail-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 0.82rem;
    font-weight: 800;
    color: var(--b-ink);
    margin-bottom: 0.7rem;
  }
  .rail-title-left { display: flex; align-items: center; gap: 0.4rem; }

  .health-seg {
    display: flex;
    height: 8px;
    border-radius: 999px;
    overflow: hidden;
    background: #f1f5f9;
    gap: 2px;
    margin-top: 0.4rem;
  }

  .star-item {
    display: flex;
    align-items: center;
    gap: 0.62rem;
    padding: 0.48rem 0.5rem;
    border-radius: 10px;
    border: 0;
    background: transparent;
    width: 100%;
    text-align: left;
    font: inherit;
    color: inherit;
    cursor: pointer;
    transition: background 0.12s ease;
  }
  .star-item:hover { background: #f8fafc; }
  .star-rank {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-size: 0.7rem;
    font-weight: 800;
    flex-shrink: 0;
  }
  .sr-1 { background: rgba(245, 192, 0, 0.24); color: #8c6d00; }
  .sr-2 { background: rgba(108, 117, 125, 0.18); color: var(--b-slate); }
  .sr-3 { background: rgba(0, 112, 184, 0.14); color: var(--b-blue); }

  .star-ava {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #eaf3fb;
    color: var(--b-blue);
    display: grid;
    place-items: center;
    font-size: 0.72rem;
    font-weight: 800;
    overflow: hidden;
    flex-shrink: 0;
  }
  .star-ava img { width: 100%; height: 100%; object-fit: cover; }

  /* Clean Vertical Arrival Feed (zero overlapping dots!) */
  .arrival-list {
    max-height: 295px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 0.15rem;
  }
  .arr-row {
    display: flex;
    align-items: center;
    gap: 0.58rem;
    padding: 0.42rem 0.45rem;
    border-radius: 8px;
    border: 0;
    background: transparent;
    width: 100%;
    text-align: left;
    font: inherit;
    color: var(--b-ink);
    cursor: pointer;
    position: relative;
  }
  .arr-row:hover { background: #f8fafc; }
  .arr-time {
    font-size: 0.71rem;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
    width: 40px;
    color: var(--b-green);
    flex-shrink: 0;
  }
  .arr-time.late { color: #b45309; }
  .arr-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--b-green);
    flex-shrink: 0;
  }
  .arr-dot.late { background: var(--b-yellow); }

  /* Crisp Spot-Check Dialog */
  dialog#spot-dialog {
    width: min(440px, calc(100% - 24px));
    max-width: 100%;
    margin: auto;
    padding: 0;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    background: #fff;
    color: var(--b-ink);
    box-shadow: 0 24px 64px rgba(15, 23, 42, 0.25);
    overflow: auto;
  }
  dialog#spot-dialog:modal { overscroll-behavior: contain; }
  dialog#spot-dialog::backdrop {
    background: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(3px);
    overflow: hidden;
    overscroll-behavior: contain;
  }
  .sd-top {
    padding: 1rem 1.15rem 0.85rem;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 0.75rem;
  }
  .sd-close {
    width: 32px; height: 32px; border-radius: 999px; border: 0;
    background: #f1f5f9; color: var(--b-slate); font-size: 1.15rem; cursor: pointer;
  }
  .sd-body { padding: 1rem 1.15rem 1.15rem; }
  .sd-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.5rem; margin-bottom: 0.8rem; }
  .sd-stat { background: #f8fafc; border-radius: 10px; padding: 0.55rem; text-align: center; }
  .sd-stat strong { display: block; font-size: 0.98rem; color: var(--b-ink); }
  .sd-stat span { font-size: 0.66rem; color: var(--b-muted); }
  .quick-status-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.45rem; margin-top: 0.5rem; }
  #hr-confetti { position: fixed; inset: 0; pointer-events: none; z-index: 10000; }
</style>
@endpush

@section('content')
  <canvas id="hr-confetti" aria-hidden="true"></canvas>

  <div class="page-header" style="margin-bottom:0.75rem;">
    <div class="page-title-wrap">
      <h1 class="page-title">Live Office Floor</h1>
      <span class="status-pill status-achieved khmer">ផែនទីការិយាល័យផ្ទាល់</span>
    </div>
    <div class="breadcrumb">Dashboard &bull; Staff Radar &bull; {{ $date }}</div>
  </div>

  <!-- 1. Compact Floating Command Ribbon (Brand Colors + Clean SVG Icons!) -->
  <section class="cmd-ribbon" aria-label="Floor controls and filters">
    <div class="cmd-filters" role="group" aria-label="Filter room">
      <button type="button" class="cf-chip active" data-filter="all">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
        <span>All</span><span class="cf-n">{{ $counts['all'] }}</span>
      </button>
      <button type="button" class="cf-chip" data-filter="working">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><polyline points="9 12 11 14 15 10"/></svg>
        <span>At Work</span><span class="cf-n">{{ $zones['working']->count() }}</span>
      </button>
      <button type="button" class="cf-chip" data-filter="late">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>
        <span>Late</span><span class="cf-n">{{ $zones['late']->count() }}</span>
      </button>
      <button type="button" class="cf-chip" data-filter="missing">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <span>Missing</span><span class="cf-n">{{ $zones['missing']->count() }}</span>
      </button>
      <button type="button" class="cf-chip" data-filter="done">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        <span>Done</span><span class="cf-n">{{ $zones['done']->count() }}</span>
      </button>
      <button type="button" class="cf-chip" data-filter="off">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/></svg>
        <span>Off</span><span class="cf-n">{{ $zones['off']->count() }}</span>
      </button>
    </div>

    <div class="cmd-actions">
      <form method="GET" action="{{ route('radar.index') }}" style="display:flex; gap:0.35rem; align-items:center;">
        <input type="date" name="date" value="{{ $date }}" class="cmd-in" aria-label="Date" onchange="this.form.submit()">
        <select name="branch_id" class="cmd-in" aria-label="Branch" onchange="this.form.submit()">
          <option value="">All Branches</option>
          @foreach($branches as $b)
            <option value="{{ $b->id }}" @selected($selectedBranchId === $b->id)>{{ $b->name_en }}</option>
          @endforeach
        </select>
      </form>
      <input type="search" id="floor-search" placeholder="Find staff..." class="cmd-in" style="width:140px;" aria-label="Find staff">
      <button type="button" id="celebrate-btn" class="cmd-btn cmd-btn-ghost">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--b-green)" stroke-width="2.3"><path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 16.8l-6.2 4.5 2.4-7.4L2 9.4h7.6z"/></svg>
        <span>Celebrate</span>
      </button>
      <button type="button" id="random-spot-btn" class="cmd-btn cmd-btn-yellow">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <span>Spot Check</span>
      </button>
    </div>
  </section>

  <!-- 2. Asymmetric Stage: Interactive Dot-Grid Floorplan (Left) + Live Rail (Right) -->
  <div class="radar-stage">
    <section class="blueprint-canvas" aria-label="Interactive office floorplan">
      @php
        $podLayout = [
          [
            'key' => 'working', 'span' => 'pod-span-8', 'cls' => 'p-working',
            'title' => 'Main Workspace', 'km' => 'កំពុងធ្វើការផ្ទាល់',
            'icon' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
          ],
          [
            'key' => 'missing', 'span' => 'pod-span-4', 'cls' => 'p-missing',
            'title' => 'Missing Alert', 'km' => 'មិនទាន់ឃើញ',
            'icon' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
          ],
          [
            'key' => 'done', 'span' => 'pod-span-6', 'cls' => 'p-done',
            'title' => 'Done Lounge', 'km' => 'ចប់វេន',
            'icon' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
          ],
          [
            'key' => 'late', 'span' => 'pod-span-6', 'cls' => 'p-late',
            'title' => 'On the Way / Late', 'km' => 'យឺត ឬស្ទះផ្លូវ',
            'icon' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>',
          ],
          [
            'key' => 'off', 'span' => 'pod-span-12', 'cls' => 'p-off',
            'title' => 'Out of Office (Leave / Dayoff)', 'km' => 'ឈប់សម្រាក',
            'icon' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
          ],
        ];
      @endphp

      @foreach($podLayout as $pl)
        @php $list = $zones[$pl['key']]; @endphp
        <div class="room-pod {{ $pl['span'] }} {{ $pl['cls'] }}" data-zone="{{ $pl['key'] }}" @if($pl['span'] === 'pod-span-12') style="grid-column: 1 / -1;" @endif>
          <div class="pod-head">
            <div class="pod-label">
              <div class="pod-ico" aria-hidden="true">{!! $pl['icon'] !!}</div>
              <div>
                <div class="pod-title">{{ $pl['title'] }}</div>
                <div class="pod-km khmer">{{ $pl['km'] }}</div>
              </div>
            </div>
            <span class="pod-badge">{{ $list->count() }}</span>
          </div>

          <div class="desk-grid">
            @forelse($list as $c)
              <button type="button"
                class="staff-chip js-open-spot js-filterable"
                data-search="{{ strtolower($c['name'] . ' ' . $c['code'] . ' ' . $c['position']) }}"
                data-bucket="{{ $c['bucket'] }}"
                data-card="{{ json_encode($c) }}">
                <div class="chip-ava">
                  @if($c['photo_url'])
                    <img src="{{ $c['photo_url'] }}" alt="{{ $c['name'] }}">
                  @else
                    {{ $c['initials'] }}
                  @endif
                  @if($c['mood_emoji'])<span class="chip-dot-mood" aria-hidden="true">{{ $c['mood_emoji'] }}</span>@endif
                </div>
                <div class="chip-name">{{ Str::title(strtolower(explode(' ', $c['name'])[0])) }}</div>
                <div class="chip-time">{{ $c['check_in'] ?? ($c['status_label'] === 'Missing' ? 'No log' : $c['status_label']) }}</div>
              </button>
            @empty
              <div style="font-size:0.78rem; color:var(--b-muted); padding:0.5rem 0;">All clear — no staff here.</div>
            @endforelse
          </div>
        </div>
      @endforeach
    </section>

    <!-- Right Rail: Team Pulse, Top 3 Stars & Clean Chronological Arrival Ticker -->
    <aside class="live-rail" aria-label="Team spotlight and arrival feed">
      <!-- Segmented Floor Health Bar -->
      <div class="rail-card">
        <div class="rail-title">
          <span class="rail-title-left">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--b-sky)" stroke-width="2.3"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            Team Pulse
          </span>
          <span style="color:var(--b-blue);">{{ $avgScore }}/100</span>
        </div>
        @php $tot = max(1, $counts['all']); @endphp
        <div class="health-seg" aria-label="Attendance distribution bar">
          <div style="width:{{ round($zones['working']->count() / $tot * 100) }}%; background:var(--b-green);" title="At Work"></div>
          <div style="width:{{ round($zones['done']->count() / $tot * 100) }}%; background:var(--b-slate);" title="Done"></div>
          <div style="width:{{ round($zones['late']->count() / $tot * 100) }}%; background:var(--b-yellow);" title="Late"></div>
          <div style="width:{{ round($zones['missing']->count() / $tot * 100) }}%; background:var(--b-red);" title="Missing"></div>
          <div style="width:{{ round($zones['off']->count() / $tot * 100) }}%; background:var(--b-blue);" title="Off"></div>
        </div>
        <div style="display:flex; justify-content:space-between; font-size:0.68rem; color:var(--b-muted); margin-top:0.42rem;">
          <span>{{ $zones['working']->count() + $zones['done']->count() }} checked in</span>
          <span>{{ $zones['missing']->count() }} need check</span>
        </div>
      </div>

      <!-- Top 3 Stars -->
      <div class="rail-card">
        <div class="rail-title">
          <span class="rail-title-left">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#c99700" stroke-width="2.3"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/></svg>
            Top 3 Stars
          </span>
          <span style="font-size:0.68rem; color:var(--b-muted); font-weight:600;">Score + Streak</span>
        </div>
        @foreach($podium as $idx => $p)
          <button type="button" class="star-item js-open-spot" data-card="{{ json_encode($p) }}">
            <span class="star-rank sr-{{ $idx + 1 }}">{{ $idx + 1 }}</span>
            <span class="star-ava">
              @if($p['photo_url'])<img src="{{ $p['photo_url'] }}" alt="{{ $p['name'] }}">@else {{ $p['initials'] }} @endif
            </span>
            <div style="flex:1; min-width:0;">
              <div style="font-size:0.78rem; font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $p['name'] }}</div>
              <div style="font-size:0.68rem; color:var(--b-muted);">{{ $p['streak'] }}d streak &bull; Lv.{{ $p['level'] }}</div>
            </div>
            <strong style="font-size:0.78rem; color:var(--b-green);">{{ $p['score'] }}</strong>
          </button>
        @endforeach
      </div>

      <!-- Clean Vertical Arrival Feed (zero overlapping dots!) -->
      <div class="rail-card">
        <div class="rail-title">
          <span class="rail-title-left">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--b-green)" stroke-width="2.3"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
            Arrival Log
          </span>
          <span style="font-size:0.68rem; color:var(--b-muted); font-weight:600;">{{ $timelineItems->count() }} today</span>
        </div>
        <div class="arrival-list">
          @foreach($timelineItems as $ti)
            <button type="button" class="arr-row js-open-spot" data-card="{{ json_encode($ti) }}">
              <span class="arr-time {{ $ti['bucket'] === 'late' ? 'late' : '' }}">{{ $ti['check_in'] }}</span>
              <span class="arr-dot {{ $ti['bucket'] === 'late' ? 'late' : '' }}"></span>
              <span style="font-size:0.76rem; font-weight:600; flex:1; min-width:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                {{ Str::title(strtolower($ti['name'])) }}
              </span>
              <span style="font-size:0.72rem; color:var(--b-muted);">
                @if($ti['photo_url'])<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--b-sky)" stroke-width="2.2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>@elseif($ti['method'] === 'fingerprint')<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--b-green)" stroke-width="2.2"><path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/><path d="M2 12a10 10 0 0 1 18-6"/></svg>@endif
              </span>
            </button>
          @endforeach
        </div>
      </div>
    </aside>
  </div>

  <!-- Crisp Spot-Check Dialog (Brand Colors, Clean White Layout) -->
  <dialog id="spot-dialog" closedby="any" aria-labelledby="sd-name">
    <div class="sd-top">
      <div>
        <h1 id="sd-name" style="margin:0; font-size:1.08rem; font-weight:800;">Staff Name</h1>
        <div id="sd-sub" style="font-size:0.76rem; color:var(--b-muted); margin-top:2px;"></div>
      </div>
      <button type="button" id="sd-close-btn" class="sd-close" aria-label="Close">&times;</button>
    </div>

    <div class="sd-body">
      <div id="sd-photo-wrap" style="display:none; margin-bottom:0.85rem; border-radius:10px; overflow:hidden; background:#1f2933;">
        <img id="sd-photo" src="" alt="Face check-in photo" style="width:100%; max-height:210px; object-fit:cover; display:block;">
      </div>

      <div class="sd-stats">
        <div class="sd-stat"><strong id="sd-score">0</strong><span>Trust Score</span></div>
        <div class="sd-stat"><strong id="sd-streak">0d</strong><span>Streak</span></div>
        <div class="sd-stat"><strong id="sd-level">Lv.1</strong><span>Level</span></div>
      </div>

      <div id="sd-details" style="font-size:0.8rem; color:var(--b-ink); background:#f8fafc; padding:0.72rem 0.88rem; border-radius:10px; line-height:1.58;"></div>

      <div style="font-size:0.72rem; font-weight:700; color:var(--b-muted); margin-top:0.85rem;">Quick Update Status:</div>
      <div class="quick-status-row">
        <form method="POST" action="{{ route('radar.status') }}">
          @csrf
          <input type="hidden" name="employee_id" class="js-qs-emp" value="">
          <input type="hidden" name="work_date" value="{{ $date }}">
          <input type="hidden" name="status" value="present">
          <button type="submit" class="cmd-btn" style="width:100%; justify-content:center; background:var(--b-green); color:#fff;">Present</button>
        </form>
        <form method="POST" action="{{ route('radar.status') }}">
          @csrf
          <input type="hidden" name="employee_id" class="js-qs-emp" value="">
          <input type="hidden" name="work_date" value="{{ $date }}">
          <input type="hidden" name="status" value="leave">
          <button type="submit" class="cmd-btn" style="width:100%; justify-content:center; background:var(--b-blue); color:#fff;">Leave</button>
        </form>
        <form method="POST" action="{{ route('radar.status') }}">
          @csrf
          <input type="hidden" name="employee_id" class="js-qs-emp" value="">
          <input type="hidden" name="work_date" value="{{ $date }}">
          <input type="hidden" name="status" value="absent">
          <button type="submit" class="cmd-btn" style="width:100%; justify-content:center; background:var(--b-red); color:#fff;">Absent</button>
        </form>
      </div>

      <form method="POST" action="{{ route('radar.kudos') }}" style="margin-top:0.78rem; display:flex; gap:0.45rem;">
        @csrf
        <input type="hidden" id="sd-kudos-emp" name="to_employee_id" value="">
        <input type="text" name="message" placeholder="Send HR praise (+25 XP)..." class="cmd-in khmer" style="flex:1;">
        <button type="submit" class="cmd-btn cmd-btn-yellow">Praise</button>
      </form>

      <div style="display:flex; gap:0.5rem; margin-top:0.75rem;">
        <a id="sd-profile-link" href="#" class="cmd-btn cmd-btn-blue" style="flex:1; justify-content:center; text-decoration:none;">360° Profile</a>
        <a id="sd-action-link" href="#" class="cmd-btn cmd-btn-ghost" style="flex:1; justify-content:center; text-decoration:none; color:var(--b-red);">HR Action</a>
      </div>
    </div>
  </dialog>

  <script>
    // Room filter chips (spotlight chosen room)
    const chips = document.querySelectorAll('.cf-chip');
    const pods = document.querySelectorAll('.room-pod');
    chips.forEach((chip) => {
      chip.addEventListener('click', () => {
        chips.forEach((c) => c.classList.remove('active'));
        chip.classList.add('active');
        const target = chip.dataset.filter;
        pods.forEach((pod) => {
          pod.classList.toggle('dimmed', target !== 'all' && pod.dataset.zone !== target);
        });
      });
    });

    // Live search across blueprint chips
    document.getElementById('floor-search')?.addEventListener('input', (e) => {
      const q = e.target.value.trim().toLowerCase();
      document.querySelectorAll('.js-filterable').forEach((el) => {
        el.style.display = (!q || (el.dataset.search || '').includes(q)) ? '' : 'none';
      });
    });

    // Spot-Check Dialog
    const sd = document.getElementById('spot-dialog');
    const sdClose = document.getElementById('sd-close-btn');

    function openSpotCheck(data) {
      document.getElementById('sd-name').textContent = `${data.name} ${data.mood_emoji || ''}`;
      document.getElementById('sd-sub').textContent = `${data.code} • ${data.position} • ${data.branch}`;
      document.getElementById('sd-score').textContent = `${data.score}/100`;
      document.getElementById('sd-streak').textContent = `${data.streak}d`;
      document.getElementById('sd-level').textContent = `Lv.${data.level}`;
      document.getElementById('sd-kudos-emp').value = data.id;
      document.querySelectorAll('.js-qs-emp').forEach((el) => { el.value = data.id; });
      document.getElementById('sd-profile-link').href = data.profile_url;
      document.getElementById('sd-action-link').href = data.action_url;

      const pw = document.getElementById('sd-photo-wrap');
      const pi = document.getElementById('sd-photo');
      if (data.photo_url) { pi.src = data.photo_url; pw.style.display = 'block'; }
      else { pw.style.display = 'none'; }

      const methodTxt = data.method === 'fingerprint' ? 'Fingerprint / Biometric'
        : (data.method === 'face_scan' ? 'Face Scan' : (data.method ? 'QR Code' : '—'));
      const detailsEl = document.getElementById('sd-details');
      detailsEl.textContent = '';
      const addRow = (label, value, color = '') => {
        const div = document.createElement('div');
        const strong = document.createElement('strong');
        strong.textContent = label + ' ';
        if (color) strong.style.color = color;
        div.appendChild(strong);
        div.appendChild(document.createTextNode(value));
        detailsEl.appendChild(div);
      };
      addRow('Status:', data.status_label);
      addRow('Time:', `${data.check_in || '--:--'} – ${data.check_out || '--:--'}`);
      addRow('Method:', `${methodTxt}${data.used_late_pass ? ' (Late Pass)' : ''}`);
      addRow('Perks:', `${data.late_pass} Late Pass • ${data.kudos} Kudos`);
      if (data.daily_goal) addRow("Today's Focus:", `${data.goal_done ? '✓' : '○'} ${data.daily_goal}`);
      if (data.mood_watch) addRow('Care Alert:', 'Tired/unwell 3 consecutive days.', '#db3b48');

      sd.showModal();
    }

    document.querySelectorAll('.js-open-spot').forEach((el) => {
      el.addEventListener('click', () => openSpotCheck(JSON.parse(el.dataset.card)));
    });

    document.getElementById('random-spot-btn')?.addEventListener('click', () => {
      const tokens = Array.from(document.querySelectorAll('.staff-chip'));
      const checked = tokens.filter((t) => t.dataset.bucket === 'on_floor' || t.dataset.bucket === 'late');
      const pool = checked.length ? checked : tokens;
      if (!pool.length) return;
      const pick = pool[Math.floor(Math.random() * pool.length)];
      tokens.forEach((t) => t.classList.remove('spot-flash'));
      pick.scrollIntoView({ behavior: 'smooth', block: 'center' });
      pick.classList.add('spot-flash');
      setTimeout(() => openSpotCheck(JSON.parse(pick.dataset.card)), 280);
    });

    function hrConfetti() {
      const canvas = document.getElementById('hr-confetti');
      if (!canvas) return;
      const ctx = canvas.getContext('2d');
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
      const colors = ['#0070b8', '#0d8a3e', '#f5c000', '#db3b48', '#2f96e2'];
      const pieces = Array.from({ length: 100 }, () => ({
        x: canvas.width / 2 + (Math.random() - 0.5) * 260,
        y: 120,
        vx: (Math.random() - 0.5) * 14,
        vy: Math.random() * -8 - 2,
        s: Math.random() * 8 + 4,
        c: colors[Math.floor(Math.random() * colors.length)],
        r: Math.random() * Math.PI,
        vr: (Math.random() - 0.5) * 0.22,
        life: 1,
      }));
      const tick = () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        let alive = false;
        for (const p of pieces) {
          p.vy += 0.26; p.x += p.vx; p.y += p.vy; p.r += p.vr; p.life -= 0.012;
          if (p.life > 0) {
            alive = true;
            ctx.save(); ctx.globalAlpha = p.life; ctx.translate(p.x, p.y); ctx.rotate(p.r);
            ctx.fillStyle = p.c; ctx.fillRect(-p.s/2, -p.s/2, p.s, p.s*0.6); ctx.restore();
          }
        }
        if (alive) requestAnimationFrame(tick); else ctx.clearRect(0, 0, canvas.width, canvas.height);
      };
      requestAnimationFrame(tick);
    }
    document.getElementById('celebrate-btn')?.addEventListener('click', hrConfetti);

    sdClose?.addEventListener('click', () => sd.close());
    if (sd && !('closedBy' in HTMLDialogElement.prototype)) {
      const outR = (e) => {
        const r = sd.getBoundingClientRect();
        return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
      };
      let pOutR = false;
      sd.addEventListener('pointerdown', (e) => { pOutR = outR(e); });
      sd.addEventListener('pointerup', (e) => { if (pOutR && outR(e)) sd.close(); });
    }
  </script>
@endsection
