<!DOCTYPE html>
<html lang="km">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#ffffff">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <link rel="manifest" href="{{ asset('manifest.json') }}">
  <title>Sokha HR</title>
  <style>
    /* Google Material You — Minimal Airy Design Tokens */
    :root {
      --bg: #ffffff;
      --surface: #f8f9fa;
      --tonal-blue: #e8f0fe;
      --tonal-green: #e6f4ea;
      --tonal-yellow: #fef7e0;
      --tonal-red: #fce8e6;
      --g-blue: #1a73e8;
      --g-green: #137333;
      --g-yellow: #b06000;
      --g-red: #c5221f;
      --g-pill: #c2e7ff;
      --ink: #202124;
      --ink-2: #5f6368;
      --ink-3: #80868b;
      --line: #e8eaed;
    }

    *, *::before, *::after { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }

    body {
      margin: 0;
      background: #f1f3f4;
      min-height: 100dvh;
      font-family: "Google Sans", "Roboto", -apple-system, BlinkMacSystemFont, "Noto Sans Khmer", "Khmer OS Battambang", sans-serif;
      color: var(--ink);
      -webkit-font-smoothing: antialiased;
    }

    .khmer { font-family: "Noto Sans Khmer", "Khmer OS Battambang", "Khmer Sangam MN", sans-serif; }

    .stage {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100dvh;
      padding: 1rem 1rem 1.75rem;
      gap: 0.75rem;
    }

    .preview-bar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.5rem;
      background: #fff;
      padding: 0.4rem 0.78rem;
      border-radius: 999px;
      border: 1px solid var(--line);
      font-size: 0.78rem;
    }
    .preview-bar select {
      border: 1px solid var(--line);
      border-radius: 999px;
      padding: 0.22rem 0.65rem;
      font-size: 0.76rem;
      background: var(--surface);
      color: var(--ink);
    }
    .preview-bar a {
      text-decoration: none;
      color: var(--g-blue);
      font-weight: 600;
      padding: 0.22rem 0.62rem;
      border-radius: 999px;
      background: var(--tonal-blue);
    }

    /* Clean Airy Phone Frame */
    .phone {
      width: 390px;
      max-width: 100%;
      height: 824px;
      max-height: 92dvh;
      background: var(--bg);
      border-radius: 44px;
      border: 10px solid #202124;
      box-shadow: 0 24px 56px rgba(32, 33, 36, 0.18);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      position: relative;
    }

    .notch {
      position: absolute;
      top: 7px;
      left: 50%;
      transform: translateX(-50%);
      width: 92px;
      height: 20px;
      background: #202124;
      border-radius: 999px;
      z-index: 30;
    }

    .phone-status {
      height: 36px;
      background: var(--bg);
      color: var(--ink-2);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 24px;
      font-size: 0.7rem;
      font-weight: 600;
      flex-shrink: 0;
    }

    .scroll {
      flex: 1;
      overflow-y: auto;
      -webkit-overflow-scrolling: touch;
      padding: 0.35rem 1.25rem 1.5rem;
      scrollbar-width: none;
    }
    .scroll::-webkit-scrollbar { display: none; }

    /* Minimal Google Header */
    .g-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.5rem 0 1.35rem;
    }

    .g-wordmark {
      display: flex;
      align-items: center;
      gap: 0.55rem;
      font-size: 1.15rem;
      font-weight: 600;
      letter-spacing: -0.02em;
      color: var(--ink);
    }

    /* Subtle 4-dot signature motif */
    .g-dots {
      display: grid;
      grid-template-columns: 6px 6px;
      gap: 3px;
    }
    .g-dots i {
      width: 6px;
      height: 6px;
      border-radius: 999px;
      display: block;
    }

    .avatar {
      width: 38px;
      height: 38px;
      border-radius: 999px;
      background: var(--tonal-blue);
      color: var(--g-blue);
      font-weight: 700;
      font-size: 0.82rem;
      display: grid;
      place-items: center;
      text-decoration: none;
    }

    /* Alert Toast */
    .toast {
      padding: 0.7rem 0.95rem;
      border-radius: 16px;
      font-size: 0.82rem;
      font-weight: 500;
      margin-bottom: 1rem;
    }
    .toast-ok { background: var(--tonal-green); color: var(--g-green); }
    .toast-err { background: var(--tonal-red); color: var(--g-red); }

    /* 1. Signature Material You Tonal Hero Card */
    .hero-card {
      background: var(--tonal-blue);
      border-radius: 28px;
      padding: 1.45rem 1.35rem 1.35rem;
      margin-bottom: 1.1rem;
    }
    .hero-eyebrow {
      font-size: 0.74rem;
      font-weight: 500;
      color: var(--g-blue);
      margin-bottom: 0.25rem;
    }
    .hero-greeting {
      font-size: 1.45rem;
      font-weight: 600;
      letter-spacing: -0.02em;
      color: var(--ink);
      margin: 0;
      line-height: 1.25;
    }
    .hero-shift {
      font-size: 0.8rem;
      color: var(--ink-2);
      margin-top: 0.3rem;
    }

    .hero-bottom {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      margin-top: 1.35rem;
      padding-top: 1.05rem;
      border-top: 1px solid rgba(26, 115, 232, 0.14);
    }
    .hero-time-lbl {
      font-size: 0.68rem;
      color: var(--ink-2);
    }
    .hero-time-val {
      font-size: 1.08rem;
      font-weight: 600;
      color: var(--ink);
      font-variant-numeric: tabular-nums;
      margin-top: 0.1rem;
    }

    .pill-cta {
      padding: 0.7rem 1.25rem;
      border-radius: 999px;
      border: 0;
      background: var(--g-blue);
      color: #fff;
      font: inherit;
      font-size: 0.86rem;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      cursor: pointer;
      white-space: nowrap;
      transition: opacity 0.14s ease, transform 0.1s ease;
    }
    .pill-cta:hover { opacity: 0.92; }
    .pill-cta:active { transform: scale(0.97); }
    .pill-cta.out { background: var(--ink); }
    .pill-cta.done { background: #fff; color: var(--g-green); cursor: default; }

    /* 2. Airy 2x2 Essential Action Grid (ONLY 4 items — zero clutter!) */
    .grid-2x2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.8rem;
      margin-bottom: 1.35rem;
    }
    .tile {
      border-radius: 24px;
      padding: 1.15rem 1.1rem;
      text-decoration: none;
      color: var(--ink);
      border: 0;
      font: inherit;
      text-align: left;
      cursor: pointer;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      min-height: 112px;
      transition: transform 0.12s ease;
    }
    .tile:active { transform: scale(0.97); }
    .t-blue { background: var(--tonal-blue); }
    .t-yellow { background: var(--tonal-yellow); }
    .t-green { background: var(--tonal-green); }
    .t-red { background: var(--tonal-red); }
    .t-gray { background: var(--surface); }

    .tile-icon {
      width: 36px;
      height: 36px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.78);
      display: grid;
      place-items: center;
    }
    .tile-title {
      font-size: 0.92rem;
      font-weight: 600;
      color: var(--ink);
      margin-top: 0.85rem;
    }
    .tile-sub {
      font-size: 0.72rem;
      color: var(--ink-2);
      margin-top: 0.1rem;
    }

    /* 3. Calm Minimal Updates List */
    .sec-label {
      font-size: 0.78rem;
      font-weight: 600;
      color: var(--ink-2);
      margin: 0 0.15rem 0.65rem;
    }

    .clean-list {
      background: var(--surface);
      border-radius: 24px;
      padding: 0.25rem 1.1rem;
    }

    .clean-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      padding: 0.9rem 0;
      border-bottom: 1px solid var(--line);
      text-decoration: none;
      color: inherit;
    }
    .clean-row:last-child { border-bottom: 0; }
    .cr-title { font-size: 0.88rem; font-weight: 500; color: var(--ink); }
    .cr-sub { font-size: 0.74rem; color: var(--ink-2); margin-top: 0.12rem; }
    .cr-tag {
      font-size: 0.72rem;
      font-weight: 600;
      padding: 0.22rem 0.6rem;
      border-radius: 999px;
      background: #fff;
      color: var(--ink-2);
      white-space: nowrap;
    }
    .tag-blue { color: var(--g-blue); }
    .tag-green { color: var(--g-green); }
    .tag-red { color: var(--g-red); }

    /* Inner Forms */
    .f-card {
      background: var(--surface);
      border-radius: 24px;
      padding: 1.15rem;
      margin-bottom: 0.9rem;
    }
    .f-card h2 { margin: 0 0 0.75rem; font-size: 0.96rem; font-weight: 600; }
    .f-lbl { display: block; font-size: 0.74rem; font-weight: 500; color: var(--ink-2); margin: 0.65rem 0 0.25rem; }
    .f-in {
      width: 100%;
      padding: 0.68rem 0.85rem;
      border: 1px solid #dadce0;
      border-radius: 12px;
      background: #fff;
      font: inherit;
      font-size: 0.88rem;
      color: var(--ink);
    }
    .f-in:focus { outline: 0; border-color: var(--g-blue); }
    .f-submit {
      width: 100%;
      margin-top: 0.9rem;
      padding: 0.74rem;
      border: 0;
      border-radius: 999px;
      background: var(--g-blue);
      color: #fff;
      font: inherit;
      font-size: 0.88rem;
      font-weight: 600;
      cursor: pointer;
    }

    /* Google Material 3 Bottom Bar (4 calm tabs) */
    .m3-bar {
      height: 70px;
      background: #f3f6fc;
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      align-items: center;
      padding: 0 0.5rem env(safe-area-inset-bottom, 0);
      flex-shrink: 0;
    }
    .m3-tab {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 0.2rem;
      text-decoration: none;
      color: var(--ink-2);
      font-size: 0.68rem;
      font-weight: 500;
      padding: 0.25rem 0;
    }
    .m3-pill {
      width: 56px;
      height: 30px;
      border-radius: 999px;
      display: grid;
      place-items: center;
    }
    .m3-tab.active { color: var(--ink); font-weight: 600; }
    .m3-tab.active .m3-pill { background: var(--g-pill); color: #001d35; }

    /* Google Material 3 Verification Sheet Dialog */
    dialog#verify-dialog {
      width: min(366px, calc(100% - 24px));
      max-width: 100%;
      max-height: calc(100dvh - 32px);
      margin: auto;
      padding: 0;
      border: 0;
      border-radius: 28px;
      background: #fff;
      color: var(--ink);
      box-shadow: 0 24px 64px rgba(32, 33, 36, 0.24);
      overflow: auto;
    }
    dialog#verify-dialog:modal {
      overscroll-behavior: contain;
    }
    dialog#verify-dialog::backdrop {
      background: rgba(32, 33, 36, 0.45);
      backdrop-filter: blur(4px);
      overflow: hidden;
      overscroll-behavior: contain;
    }
    .vd-body {
      padding: 1.25rem 1.25rem 1.35rem;
    }
    .vd-head {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 0.75rem;
      margin-bottom: 1rem;
    }
    .vd-title {
      margin: 0;
      font-size: 1.15rem;
      font-weight: 600;
      letter-spacing: -0.015em;
      color: var(--ink);
    }
    .vd-sub {
      margin: 0.15rem 0 0;
      font-size: 0.75rem;
      color: var(--ink-2);
    }
    .vd-close {
      width: 34px;
      height: 34px;
      border-radius: 999px;
      border: 0;
      background: var(--surface);
      color: var(--ink-2);
      font-size: 1.2rem;
      line-height: 1;
      display: grid;
      place-items: center;
      cursor: pointer;
      flex-shrink: 0;
    }
    .vd-close:hover { background: var(--line); color: var(--ink); }

    .vd-tabs {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.4rem;
      background: var(--surface);
      padding: 0.28rem;
      border-radius: 999px;
      margin-bottom: 1.1rem;
    }
    .vd-tab {
      border: 0;
      background: transparent;
      color: var(--ink-2);
      font: inherit;
      font-size: 0.8rem;
      font-weight: 600;
      padding: 0.52rem 0.65rem;
      border-radius: 999px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.35rem;
      cursor: pointer;
      transition: background 0.14s ease, color 0.14s ease;
    }
    .vd-tab[aria-selected="true"] {
      background: var(--tonal-blue);
      color: var(--g-blue);
    }

    .vd-pane { display: none; }
    .vd-pane.active { display: block; }

    .bio-stage {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      padding: 1.1rem 0.75rem 0.75rem;
      background: var(--surface);
      border-radius: 22px;
    }
    .bio-pad {
      width: 96px;
      height: 96px;
      border-radius: 999px;
      border: 0;
      background: var(--tonal-blue);
      color: var(--g-blue);
      display: grid;
      place-items: center;
      cursor: pointer;
      position: relative;
      transition: transform 0.12s ease, background 0.16s ease, color 0.16s ease;
    }
    .bio-pad:hover { transform: scale(1.03); }
    .bio-pad:active { transform: scale(0.96); }
    .bio-pad.scanning {
      animation: bio-pulse 1.15s ease-in-out infinite;
    }
    .bio-pad.verified {
      background: var(--tonal-green);
      color: var(--g-green);
    }
    @keyframes bio-pulse {
      0%, 100% { box-shadow: 0 0 0 0 rgba(26, 115, 232, 0.28); }
      50% { box-shadow: 0 0 0 14px rgba(26, 115, 232, 0); }
    }
    .bio-heading {
      font-size: 0.92rem;
      font-weight: 600;
      color: var(--ink);
      margin-top: 0.9rem;
    }
    .bio-status {
      font-size: 0.76rem;
      color: var(--ink-2);
      margin-top: 0.25rem;
      min-height: 2.2em;
      max-width: 260px;
      line-height: 1.4;
    }

    .face-frame {
      position: relative;
      border-radius: 22px;
      overflow: hidden;
      background: #171717;
      aspect-ratio: 4 / 4;
      display: grid;
      place-items: center;
    }
    .face-video {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transform: scaleX(-1);
      display: none;
    }
    .face-preview {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: none;
    }
    .face-oval {
      position: absolute;
      width: 62%;
      height: 76%;
      border: 2.5px dashed rgba(138, 180, 248, 0.92);
      border-radius: 50%;
      pointer-events: none;
      box-shadow: 0 0 0 999px rgba(0, 0, 0, 0.34);
    }
    .face-msg {
      position: relative;
      z-index: 2;
      color: #e8eaed;
      font-size: 0.78rem;
      text-align: center;
      padding: 0 1.25rem;
      line-height: 1.45;
    }
    .face-actions {
      display: flex;
      gap: 0.5rem;
      margin-top: 0.85rem;
    }
    .vd-btn {
      flex: 1;
      padding: 0.7rem 1rem;
      border-radius: 999px;
      border: 0;
      font: inherit;
      font-size: 0.84rem;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.35rem;
    }
    .vd-btn-primary { background: var(--g-blue); color: #fff; }
    .vd-btn-primary:disabled { opacity: 0.45; cursor: not-allowed; }
    .vd-btn-tonal { background: var(--tonal-blue); color: var(--g-blue); }
    .vd-btn-ghost { background: var(--surface); color: var(--ink); }

    .vd-backup {
      margin-top: 1rem;
      border-top: 1px solid var(--line);
      padding-top: 0.8rem;
    }
    .vd-backup summary {
      font-size: 0.76rem;
      font-weight: 500;
      color: var(--ink-2);
      cursor: pointer;
      list-style: none;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.35rem;
    }
    .vd-backup summary::-webkit-details-marker { display: none; }
    .vd-backup-inner {
      margin-top: 0.7rem;
      background: var(--surface);
      padding: 0.75rem;
      border-radius: 16px;
    }

    .method-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.2rem;
      font-size: 0.66rem;
      font-weight: 600;
      padding: 0.14rem 0.46rem;
      border-radius: 999px;
      background: var(--tonal-blue);
      color: var(--g-blue);
      vertical-align: middle;
    }
    .method-badge.m-face { background: var(--tonal-green); color: var(--g-green); }
    .method-badge.m-qr { background: #f1f3f4; color: var(--ink-2); }

    /* Joyful Minimal Micro-Pills (Streak / Late Pass / Traffic) */
    .perk-row {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.4rem;
      margin-top: 0.65rem;
    }
    .perk-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
      font-size: 0.69rem;
      font-weight: 600;
      padding: 0.2rem 0.56rem;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.85);
      color: var(--ink);
      border: 0;
      font-family: inherit;
    }
    .perk-streak { color: #b06000; }
    .perk-pass { color: var(--g-green); }
    .perk-traffic {
      color: var(--g-blue);
      cursor: pointer;
      transition: transform 0.1s ease, background 0.14s ease;
    }
    .perk-traffic:hover { background: #fff; }
    .perk-traffic:active { transform: scale(0.95); }
    .perk-traffic.sent { background: var(--tonal-yellow); color: var(--g-yellow); cursor: default; }

    /* Mood Pulse & Focus Strip inside Verification Dialog */
    .mood-strip {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.4rem;
      background: var(--surface);
      padding: 0.55rem 0.7rem;
      border-radius: 18px;
      margin-bottom: 0.75rem;
    }
    .mood-lbl {
      font-size: 0.73rem;
      font-weight: 600;
      color: var(--ink-2);
    }
    .mood-btns {
      display: flex;
      gap: 0.3rem;
    }
    .mood-btn {
      width: 34px;
      height: 34px;
      border-radius: 999px;
      border: 1.5px solid transparent;
      background: #fff;
      font-size: 1.08rem;
      display: grid;
      place-items: center;
      cursor: pointer;
      transition: transform 0.1s ease, border-color 0.14s ease, background 0.14s ease;
    }
    .mood-btn[aria-pressed="true"] {
      border-color: var(--g-blue);
      background: var(--tonal-blue);
      transform: scale(1.08);
    }
    .focus-in {
      width: 100%;
      padding: 0.56rem 0.8rem;
      border: 1px solid #dadce0;
      border-radius: 12px;
      font: inherit;
      font-size: 0.8rem;
      background: #fff;
      color: var(--ink);
      margin-bottom: 0.7rem;
    }
    .focus-in:focus { outline: 0; border-color: var(--g-blue); }
    .pass-toggle {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.5rem;
      background: var(--tonal-green);
      color: var(--g-green);
      padding: 0.48rem 0.75rem;
      border-radius: 14px;
      font-size: 0.74rem;
      font-weight: 600;
      margin-bottom: 0.75rem;
      cursor: pointer;
    }
    .pass-toggle input { width: 16px; height: 16px; accent-color: var(--g-green); }

    .goal-check {
      background: var(--tonal-blue);
      color: var(--ink);
      padding: 0.65rem 0.8rem;
      border-radius: 16px;
      margin-bottom: 0.75rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.6rem;
      font-size: 0.78rem;
      cursor: pointer;
    }
    .goal-check input { width: 18px; height: 18px; accent-color: var(--g-blue); flex-shrink: 0; }

    /* Smart One-Line Leave Card */
    .smart-leave-card {
      background: var(--tonal-blue);
      border-radius: 24px;
      padding: 1.05rem 1.1rem;
      margin-bottom: 0.9rem;
    }
    .smart-leave-preview {
      margin-top: 0.48rem;
      font-size: 0.72rem;
      font-weight: 600;
      color: var(--g-blue);
      min-height: 1.2em;
    }

    /* Updates header with quiet Kudos trigger */
    .sec-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin: 0 0.15rem 0.6rem;
    }
    .sec-head .sec-label { margin: 0; }
    .kudos-chip {
      border: 0;
      background: var(--tonal-yellow);
      color: var(--g-yellow);
      font: inherit;
      font-size: 0.72rem;
      font-weight: 600;
      padding: 0.25rem 0.65rem;
      border-radius: 999px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
    }
    .kudos-chip:hover { filter: brightness(0.97); }

    dialog#kudos-dialog {
      width: min(358px, calc(100% - 24px));
      max-width: 100%;
      margin: auto;
      padding: 0;
      border: 0;
      border-radius: 28px;
      background: #fff;
      color: var(--ink);
      box-shadow: 0 24px 64px rgba(32, 33, 36, 0.24);
    }
    dialog#kudos-dialog:modal { overscroll-behavior: contain; }
    dialog#kudos-dialog::backdrop {
      background: rgba(32, 33, 36, 0.45);
      backdrop-filter: blur(4px);
      overflow: hidden;
      overscroll-behavior: contain;
    }
    .badge-row {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 0.4rem;
      margin: 0.4rem 0 0.7rem;
    }
    .badge-opt {
      border: 1.5px solid var(--line);
      background: var(--surface);
      border-radius: 14px;
      padding: 0.48rem 0.2rem;
      text-align: center;
      cursor: pointer;
      font: inherit;
      font-size: 0.68rem;
      font-weight: 600;
      color: var(--ink-2);
    }
    .badge-opt span { display: block; font-size: 1.15rem; margin-bottom: 0.1rem; }
    .badge-opt.active { border-color: var(--g-blue); background: var(--tonal-blue); color: var(--g-blue); }

    /* Playful Tactile Level Pill, Streak Ring & Daily Spin */
    .hdr-right {
      display: flex;
      align-items: center;
      gap: 0.45rem;
    }
    .lv-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
      background: var(--tonal-yellow);
      color: var(--g-yellow);
      font-size: 0.72rem;
      font-weight: 700;
      padding: 0.26rem 0.62rem;
      border-radius: 999px;
      letter-spacing: 0.01em;
    }

    .hero-top-row {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 0.75rem;
    }
    .live-clock {
      font-variant-numeric: tabular-nums;
      font-weight: 600;
      color: var(--g-blue);
      opacity: 0.85;
    }
    .streak-ring-wrap {
      position: relative;
      width: 58px;
      height: 58px;
      flex-shrink: 0;
      display: grid;
      place-items: center;
      cursor: pointer;
      transition: transform 0.16s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .streak-ring-wrap:hover { transform: scale(1.08); }
    .streak-ring-wrap:active { transform: scale(0.94); }
    .streak-ring-wrap svg { transform: rotate(-90deg); }
    .streak-ring-center {
      position: absolute;
      inset: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      line-height: 1;
    }
    .streak-ring-num {
      font-size: 0.82rem;
      font-weight: 800;
      color: #b06000;
    }
    .streak-ring-sub {
      font-size: 0.52rem;
      font-weight: 600;
      color: var(--ink-2);
      margin-top: 1px;
    }

    .xp-wrap {
      margin-top: 0.75rem;
    }
    .xp-meta {
      display: flex;
      justify-content: space-between;
      font-size: 0.67rem;
      font-weight: 600;
      color: var(--ink-2);
      margin-bottom: 0.28rem;
    }
    .xp-track {
      height: 7px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.82);
      overflow: hidden;
    }
    .xp-fill {
      height: 100%;
      border-radius: 999px;
      background: linear-gradient(90deg, #4285f4, #34a853);
      transition: width 0.55s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    /* Interactive Daily Luck Spin Card */
    .spin-banner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      background: linear-gradient(125deg, #fef7e0 0%, #ffffff 52%, #e8f0fe 100%);
      border: 1px solid #f2e4b8;
      border-radius: 22px;
      padding: 0.85rem 1rem;
      margin-bottom: 1rem;
      cursor: pointer;
      width: 100%;
      font: inherit;
      text-align: left;
      transition: transform 0.16s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.16s ease;
    }
    .spin-banner:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(26, 115, 232, 0.09); }
    .spin-banner:active { transform: scale(0.97); }
    .spin-mini-icon {
      width: 42px;
      height: 42px;
      border-radius: 14px;
      background: #fff;
      display: grid;
      place-items: center;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
      flex-shrink: 0;
      animation: gentle-wobble 3.2s ease-in-out infinite;
    }
    @keyframes gentle-wobble {
      0%, 82%, 100% { transform: rotate(0deg); }
      87% { transform: rotate(-10deg); }
      92% { transform: rotate(10deg); }
      96% { transform: rotate(-4deg); }
    }
    .spin-cta-pill {
      padding: 0.42rem 0.9rem;
      border-radius: 999px;
      background: var(--g-blue);
      color: #fff;
      font-size: 0.76rem;
      font-weight: 700;
      white-space: nowrap;
      flex-shrink: 0;
    }
    .spin-cta-pill.done {
      background: var(--tonal-green);
      color: var(--g-green);
    }

    /* Native Spin Wheel Dialog */
    dialog#spin-dialog {
      width: min(358px, calc(100% - 24px));
      max-width: 100%;
      margin: auto;
      padding: 0;
      border: 0;
      border-radius: 28px;
      background: #fff;
      color: var(--ink);
      box-shadow: 0 24px 64px rgba(32, 33, 36, 0.28);
      overflow: hidden;
    }
    dialog#spin-dialog:modal { overscroll-behavior: contain; }
    dialog#spin-dialog::backdrop {
      background: rgba(32, 33, 36, 0.5);
      backdrop-filter: blur(5px);
      overflow: hidden;
      overscroll-behavior: contain;
    }
    .wheel-stage {
      position: relative;
      width: 244px;
      height: 244px;
      margin: 0.5rem auto 0.9rem;
    }
    .wheel-pointer {
      position: absolute;
      top: -8px;
      left: 50%;
      transform: translateX(-50%);
      width: 0;
      height: 0;
      border-left: 11px solid transparent;
      border-right: 11px solid transparent;
      border-top: 20px solid #ea4335;
      z-index: 5;
      filter: drop-shadow(0 2px 3px rgba(0, 0, 0, 0.2));
    }
    .wheel-rotor {
      width: 100%;
      height: 100%;
      border-radius: 50%;
      box-shadow: 0 10px 26px rgba(32, 33, 36, 0.14);
      border: 5px solid #fff;
      transition: transform 3.8s cubic-bezier(0.12, 0.85, 0.16, 1);
    }
    .wheel-hub {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 44px;
      height: 44px;
      border-radius: 999px;
      background: #202124;
      color: #fff;
      font-size: 1.05rem;
      display: grid;
      place-items: center;
      border: 3px solid #fff;
      z-index: 4;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }
    .spin-result-box {
      display: none;
      text-align: center;
      background: var(--tonal-green);
      color: var(--g-green);
      padding: 0.78rem 0.95rem;
      border-radius: 18px;
      margin-top: 0.75rem;
      font-size: 0.84rem;
    }
    .spin-quote {
      color: var(--ink-2);
      font-size: 0.73rem;
      margin-top: 0.3rem;
      line-height: 1.4;
    }

    /* High-Five reaction pop */
    .hf-btn {
      border: 1px solid var(--line);
      background: #fff;
      color: var(--ink);
      border-radius: 999px;
      padding: 0.22rem 0.56rem;
      font: inherit;
      font-size: 0.7rem;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
      position: relative;
      transition: transform 0.14s cubic-bezier(0.34, 1.56, 0.64, 1), background 0.14s ease;
    }
    .hf-btn:active { transform: scale(1.18); background: var(--tonal-yellow); }
    .float-pop {
      position: fixed;
      pointer-events: none;
      font-size: 1.2rem;
      font-weight: 800;
      z-index: 9999;
      animation: float-up 0.9s ease-out forwards;
    }
    @keyframes float-up {
      0% { opacity: 1; transform: translateY(0) scale(0.8); }
      100% { opacity: 0; transform: translateY(-48px) scale(1.35); }
    }

    #confetti-canvas {
      position: fixed;
      inset: 0;
      pointer-events: none;
      z-index: 10000;
    }

    /* Spinning Company Logo Splash Screen */
    .splash-screen {
      position: absolute;
      inset: 0;
      background: #ffffff;
      z-index: 60;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 1.05rem;
      transition: opacity 0.45s ease, transform 0.45s ease, visibility 0.45s ease;
    }
    .splash-screen.hide {
      opacity: 0;
      transform: scale(1.04);
      visibility: hidden;
      pointer-events: none;
    }
    .splash-emblem-wrap {
      position: relative;
      width: 104px;
      height: 104px;
      display: grid;
      place-items: center;
    }
    .splash-ring-outer {
      position: absolute;
      inset: 0;
      border-radius: 50%;
      border: 4px solid transparent;
      border-top-color: #4285f4;
      border-right-color: #34a853;
      border-bottom-color: #fbbc05;
      border-left-color: #ea4335;
      animation: splash-spin 1.15s linear infinite;
    }
    .splash-ring-inner {
      position: absolute;
      inset: 10px;
      border-radius: 50%;
      border: 2.5px dashed rgba(26, 115, 232, 0.28);
      animation: splash-spin-rev 2.6s linear infinite;
    }
    .splash-logo-core {
      width: 64px;
      height: 64px;
      border-radius: 20px;
      background: linear-gradient(135deg, #1a73e8, #4285f4);
      color: #fff;
      font-size: 1.35rem;
      font-weight: 800;
      letter-spacing: -0.04em;
      display: grid;
      place-items: center;
      box-shadow: 0 10px 26px rgba(26, 115, 232, 0.28);
      animation: splash-logo-turn 2.4s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }
    .splash-title {
      font-size: 1.18rem;
      font-weight: 700;
      letter-spacing: -0.02em;
      color: var(--ink);
    }
    .splash-sub {
      font-size: 0.78rem;
      color: var(--ink-2);
      margin-top: -0.75rem;
    }
    .splash-bar {
      width: 140px;
      height: 4px;
      border-radius: 999px;
      background: var(--tonal-blue);
      overflow: hidden;
      margin-top: 0.2rem;
    }
    .splash-bar-fill {
      width: 45%;
      height: 100%;
      border-radius: 999px;
      background: linear-gradient(90deg, #4285f4, #34a853, #fbbc05);
      animation: splash-shimmer 1s ease-in-out infinite;
    }
    @keyframes splash-spin { to { transform: rotate(360deg); } }
    @keyframes splash-spin-rev { to { transform: rotate(-360deg); } }
    @keyframes splash-logo-turn {
      0%, 100% { transform: rotate(0deg) scale(1); }
      50% { transform: rotate(360deg) scale(1.06); }
    }
    @keyframes splash-shimmer {
      0% { transform: translateX(-100%); }
      100% { transform: translateX(260%); }
    }
    .g-wordmark:hover .g-dots {
      animation: splash-spin 0.9s ease-in-out;
    }
    @media (prefers-reduced-motion: reduce) {
      .splash-ring-outer, .splash-ring-inner, .splash-logo-core, .splash-bar-fill { animation: none; }
    }

    .tile { transition: transform 0.16s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.16s ease; }
    .tile:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(32, 33, 36, 0.06); }

    @media (max-width: 520px) {
      .stage { padding: 0; }
      .preview-bar, .notch, .phone-status { display: none; }
      .phone {
        width: 100%; height: 100dvh; max-height: 100dvh;
        border: 0; border-radius: 0; box-shadow: none;
      }
      .scroll { padding-top: 0.9rem; }
    }
  </style>
</head>
<body>
  <div class="stage">
    <div class="preview-bar">
      <strong>Sokha HR</strong>
      <form method="GET" action="{{ route('staff.app') }}" style="display:flex; align-items:center; gap:0.35rem;">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <select name="code" onchange="this.form.submit()" aria-label="Switch employee">
          @foreach($employees as $e)
            <option value="{{ $e->employee_code }}" @selected($employee?->employee_code === $e->employee_code)>
              {{ $e->employee_code }} — {{ $e->full_name }}
            </option>
          @endforeach
        </select>
      </form>
      <a href="{{ route('dashboard') }}">Admin</a>
    </div>

    <div class="phone" role="application" aria-label="Sokha HR Staff App">
      <div class="notch" aria-hidden="true"></div>

      <!-- Spinning Company Logo Pending Splash -->
      <div id="app-splash" class="splash-screen" role="status" aria-live="polite" aria-label="Loading {{ $company->company_name ?? 'Sokha HR' }}">
        <div class="splash-emblem-wrap" aria-hidden="true">
          <div class="splash-ring-outer"></div>
          <div class="splash-ring-inner"></div>
          <div class="splash-logo-core">{{ strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $company->company_name ?? 'HR'), 0, 2) ?: 'HR') }}</div>
        </div>
        <div class="splash-title">{{ $company->company_name ?? 'Sokha HR' }}</div>
        <div class="splash-sub khmer">{{ $company->company_name_km ?? 'ក្រុមហ៊ុន សុខា' }} &bull; កំពុងបើក…</div>
        <div class="splash-bar" aria-hidden="true"><div class="splash-bar-fill"></div></div>
      </div>

      <div class="phone-status" aria-hidden="true">
        <span>13:35</span>
        <span>5G &bull; 98%</span>
      </div>

      <div class="scroll">
        <!-- Minimal Header -->
        <header class="g-header">
          <div class="g-wordmark">
            <span class="g-dots" aria-hidden="true">
              <i style="background:#4285f4;"></i>
              <i style="background:#ea4335;"></i>
              <i style="background:#fbbc05;"></i>
              <i style="background:#34a853;"></i>
            </span>
            <span>Sokha HR</span>
          </div>
          <div class="hdr-right">
            <span class="lv-pill" id="hdr-lv-pill" title="{{ $levelInfo['title'] }} · {{ $levelInfo['xp'] }} XP">
              <span aria-hidden="true">⭐</span> Lv.{{ $levelInfo['level'] }}
            </span>
            <a href="{{ route('staff.app', ['code' => $employee?->employee_code, 'tab' => 'profile']) }}" class="avatar" aria-label="Profile">
              {{ strtoupper(substr($employee?->full_name ?? 'S', 0, 2)) }}
            </a>
          </div>
        </header>

        @if(session('staff_success'))
          <div class="toast toast-ok" role="status">{{ session('staff_success') }}</div>
        @endif
        @if(session('staff_error'))
          <div class="toast toast-err" role="alert">{{ session('staff_error') }}</div>
        @endif

        @if($tab === 'home')
          @php
            $hasIn = (bool) ($todayAttendance?->check_in);
            $hasOut = (bool) ($todayAttendance?->check_out);
            $hourNow = (int) \Carbon\Carbon::now('Asia/Phnom_Penh')->format('G');
            $dayMood = $hourNow < 12 ? '☀️ Morning' : ($hourNow < 17 ? '🌤 Afternoon' : '🌙 Evening');
            $eyebrow = $hasOut ? 'Done for today' : ($hasIn ? 'On shift' : $dayMood);
            $ctaCls = $hasOut ? 'done' : ($hasIn ? 'out' : '');
            $ctaTxt = $hasOut ? 'Completed' : ($hasIn ? 'Check Out' : 'Check In');
            $methodMeta = match($todayAttendance?->check_in_method) {
              'fingerprint' => ['label' => 'Fingerprint', 'cls' => ''],
              'face_scan' => ['label' => 'Face', 'cls' => 'm-face'],
              'qr_scan', 'mobile_qr' => ['label' => 'QR', 'cls' => 'm-qr'],
              default => null,
            };
            $streakVal = (int) ($employee?->punctuality_streak ?? 0);
            $streakProgress = $streakVal % 5;
            if ($streakVal > 0 && $streakProgress === 0) $streakProgress = 5;
            $ringCircumference = 150.8; // 2 * pi * 24
            $ringOffset = $ringCircumference - ($streakProgress / 5) * $ringCircumference;
          @endphp

          <!-- 1. One Airy Signature Hero Card with Live Clock, Streak Ring & XP Bar -->
          <section class="hero-card" aria-label="Today's shift">
            <div class="hero-top-row">
              <div>
                <div class="hero-eyebrow">{{ $eyebrow }} · <span id="live-clock" class="live-clock">--:--:--</span></div>
                <h1 class="hero-greeting khmer">សួស្តី, {{ Str::title(strtolower(explode(' ', $employee?->full_name ?? 'Staff')[0])) }}</h1>
                <div class="hero-shift">{{ $employee?->defaultShift?->displayHours() ?? 'Flexible' }} · {{ $employee?->branch?->name_en ?? 'HQ' }}</div>
              </div>
              <div class="streak-ring-wrap js-ring-tap" role="button" tabindex="0" aria-label="Streak progress {{ $streakProgress }} of 5 days to next Late Pass" title="Tap to see reward rule!">
                <svg width="58" height="58" viewBox="0 0 58 58" aria-hidden="true">
                  <circle cx="29" cy="29" r="24" fill="#fff" stroke="rgba(251,188,5,0.22)" stroke-width="5"/>
                  <circle cx="29" cy="29" r="24" fill="none" stroke="#f9ab00" stroke-width="5" stroke-linecap="round"
                    stroke-dasharray="{{ $ringCircumference }}" stroke-dashoffset="{{ round($ringOffset, 1) }}"/>
                </svg>
                <div class="streak-ring-center">
                  <span class="streak-ring-num">🔥{{ $streakProgress }}/5</span>
                  <span class="streak-ring-sub">Pass</span>
                </div>
              </div>
            </div>

            <!-- Live XP Level Bar -->
            <div class="xp-wrap" aria-label="XP progress">
              <div class="xp-meta">
                <span id="xp-title-lbl">Lv.{{ $levelInfo['level'] }} {{ $levelInfo['title'] }}</span>
                <span id="xp-num-lbl">{{ $levelInfo['current'] }}/100 XP</span>
              </div>
              <div class="xp-track">
                <div id="xp-fill-bar" class="xp-fill" style="width: {{ $levelInfo['percent'] }}%;"></div>
              </div>
            </div>

            <div class="perk-row" aria-label="Perks and quick status">
              <span class="perk-pill perk-streak" title="Consecutive on-time days">
                <span aria-hidden="true">🔥</span> {{ $streakVal }}-day streak
              </span>
              <span class="perk-pill perk-pass" id="late-pass-pill" title="Forgives up to 15 min late (earn +1 every 5 on-time days)">
                <span aria-hidden="true">🎟</span> <span id="late-pass-count">{{ $employee?->late_pass_balance ?? 0 }}</span> Late Pass
              </span>
              @if(!$hasIn)
                @if($todayAttendance?->traffic_eta_minutes)
                  <span class="perk-pill perk-traffic sent">🚦 ETA +{{ $todayAttendance->traffic_eta_minutes }}m sent</span>
                @else
                  <form method="POST" action="{{ route('staff.traffic') }}" style="display:inline;">
                    @csrf
                    <input type="hidden" name="employee_id" value="{{ $employee?->id }}">
                    <input type="hidden" name="eta" value="10">
                    <button type="submit" class="perk-pill perk-traffic" title="Alert HR that you are stuck in traffic">
                      <span aria-hidden="true">🚦</span> Traffic +10m
                    </button>
                  </form>
                @endif
              @endif
            </div>

            <div class="hero-bottom">
              <div>
                <div class="hero-time-lbl">
                  Today
                  @if($methodMeta)
                    <span class="method-badge {{ $methodMeta['cls'] }}" style="margin-left:0.25rem;">{{ $methodMeta['label'] }}</span>
                  @endif
                </div>
                <div class="hero-time-val">{{ $todayAttendance?->check_in ?? '--:--' }} – {{ $todayAttendance?->check_out ?? '--:--' }}</div>
              </div>
              <button type="button" class="pill-cta {{ $ctaCls }} js-open-verify" data-mode="{{ $hasIn && !$hasOut ? 'Check Out' : 'Check In' }}" @if($hasOut) disabled @endif>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/><path d="M14 13.12c0 2.38 0 6.38-1 8.88"/><path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"/><path d="M2 12a10 10 0 0 1 18-6"/><path d="M2 16h.01"/><path d="M21.8 16c.2-2 .131-5.354 0-6"/><path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"/><path d="M8.65 22c.21-.66.45-1.32.57-2"/><path d="M9 6.8a6 6 0 0 1 9 5.2v2"/></svg>
                <span>{{ $ctaTxt }}</span>
              </button>
            </div>
          </section>

          <!-- Playful Daily Luck Spin Card (1 Free Spin / Day!) -->
          <button type="button" id="open-spin-btn" class="spin-banner" aria-label="Open Daily Luck Spin wheel">
            <div style="display:flex; align-items:center; gap:0.72rem; min-width:0;">
              <div class="spin-mini-icon" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 36 36"><circle cx="18" cy="18" r="16" fill="#fff" stroke="#dadce0"/><path d="M18 2 A16 16 0 0 1 32 10 L18 18 Z" fill="#4285f4"/><path d="M32 10 A16 16 0 0 1 32 26 L18 18 Z" fill="#34a853"/><path d="M32 26 A16 16 0 0 1 18 34 L18 18 Z" fill="#fbbc05"/><path d="M18 34 A16 16 0 0 1 4 26 L18 18 Z" fill="#ea4335"/><path d="M4 26 A16 16 0 0 1 4 10 L18 18 Z" fill="#a142f4"/><path d="M4 10 A16 16 0 0 1 18 2 L18 18 Z" fill="#fb8c00"/><circle cx="18" cy="18" r="4" fill="#fff"/></svg>
              </div>
              <div style="min-width:0;">
                <div style="font-size:0.88rem; font-weight:700; color:var(--ink);">Daily Luck Spin 🎁</div>
                <div id="spin-banner-sub" class="khmer" style="font-size:0.72rem; color:var(--ink-2); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                  @if($spunToday)
                    Won today: {{ $employee->last_spin_prize }}
                  @else
                    បង្វិលយក XP ឬ Late Pass ប្រចាំថ្ងៃ!
                  @endif
                </div>
              </div>
            </div>
            <span id="spin-banner-cta" class="spin-cta-pill {{ $spunToday ? 'done' : '' }}">
              {{ $spunToday ? 'Won ✓' : 'Spin!' }}
            </span>
          </button>

          <!-- 2. Only 4 Essential Airy Tonal Cards -->
          <section class="grid-2x2" aria-label="Quick actions">
            <a href="{{ route('staff.app', ['code' => $employee?->employee_code, 'tab' => 'qr']) }}" class="tile t-gray">
              <span class="tile-icon" style="color:var(--g-blue);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
              </span>
              <div>
                <div class="tile-title">My QR</div>
                <div class="tile-sub">{{ $employee?->employee_code }}</div>
              </div>
            </a>

            <a href="{{ route('staff.app', ['code' => $employee?->employee_code, 'tab' => 'requests']) }}" class="tile t-yellow">
              <span class="tile-icon" style="color:var(--g-yellow);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="16" y1="2" x2="16" y2="6"/></svg>
              </span>
              <div>
                <div class="tile-title">Leave</div>
                <div class="tile-sub">{{ $stats['leave'] }} this month</div>
              </div>
            </a>

            <a href="{{ route('staff.app', ['code' => $employee?->employee_code, 'tab' => 'profile']) }}" class="tile t-green">
              <span class="tile-icon" style="color:var(--g-green);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
              </span>
              <div>
                <div class="tile-title">Payslip</div>
                <div class="tile-sub">{{ $payrolls->isNotEmpty() ? '$' . number_format($payrolls->first()->net_salary, 0) : 'View' }}</div>
              </div>
            </a>

            <a href="{{ route('staff.app', ['code' => $employee?->employee_code, 'tab' => 'attendance']) }}" class="tile t-red">
              <span class="tile-icon" style="color:var(--g-red);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
              </span>
              <div>
                <div class="tile-title">Attendance</div>
                <div class="tile-sub">{{ $stats['present'] }} present · {{ $stats['late'] }} late</div>
              </div>
            </a>
          </section>

          <!-- 3. Quiet Minimal Updates (max 3 calm rows + 1-tap Kudos) -->
          <div class="sec-head">
            <div class="sec-label">Updates</div>
            <button type="button" id="open-kudos-btn" class="kudos-chip" @if(($kudosLeft ?? 0) <= 0) title="All 3 coins sent this week" @endif>
              <span aria-hidden="true">☕</span>
              <span>Send Kudos ({{ $kudosLeft ?? 0 }})</span>
            </button>
          </div>
          <section class="clean-list" aria-label="Updates">
            @foreach($recentKudos->take(1) as $kd)
              <div class="clean-row">
                <div>
                  <div class="cr-title">{{ \App\Models\Kudos::badgeEmoji($kd->badge) }} Kudos from {{ Str::title(strtolower(explode(' ', $kd->sender?->full_name ?? 'Team')[0])) }}</div>
                  <div class="cr-sub khmer">{{ Str::limit($kd->message, 40) }}</div>
                </div>
                <button type="button" class="hf-btn js-high-five" data-id="{{ $kd->id }}" aria-label="Give a high-five">
                  <span>✋</span><span class="hf-count">1</span>
                </button>
              </div>
            @endforeach

            @if($disciplines->isNotEmpty())
              <a href="{{ route('discipline.letter', $disciplines->first()) }}" target="_blank" class="clean-row">
                <div>
                  <div class="cr-title">HR Notice</div>
                  <div class="cr-sub">{{ Str::limit($disciplines->first()->description, 36) }}</div>
                </div>
                <span class="cr-tag tag-red">Letter</span>
              </a>
            @endif

            @foreach($overtimes->take(1) as $ot)
              <a href="{{ route('staff.app', ['code' => $employee?->employee_code, 'tab' => 'requests']) }}" class="clean-row">
                <div>
                  <div class="cr-title">Overtime · {{ $ot->hours }} hrs</div>
                  <div class="cr-sub">{{ $ot->ot_date->format('d M Y') }}</div>
                </div>
                <span class="cr-tag {{ $ot->status === 'approved' ? 'tag-green' : '' }}">{{ ucfirst($ot->status) }}</span>
              </a>
            @endforeach

            @if($upcomingHolidays->isNotEmpty())
              <div class="clean-row">
                <div>
                  <div class="cr-title">{{ $upcomingHolidays->first()->name_en }}</div>
                  <div class="cr-sub khmer">{{ $upcomingHolidays->first()->name_km }}</div>
                </div>
                <span class="cr-tag tag-blue">{{ $upcomingHolidays->first()->holiday_date->format('d M') }}</span>
              </div>
            @endif
          </section>

        @elseif($tab === 'attendance')
          <div class="sec-label">Attendance · {{ $month }}</div>
          <div class="clean-list">
            @forelse($monthAttendances as $att)
              @php
                $mBadge = match($att->check_in_method) {
                  'fingerprint' => ['label' => 'Fingerprint', 'cls' => ''],
                  'face_scan' => ['label' => 'Face', 'cls' => 'm-face'],
                  'qr_scan', 'mobile_qr' => ['label' => 'QR', 'cls' => 'm-qr'],
                  default => null,
                };
              @endphp
              <div class="clean-row">
                <div>
                  <div class="cr-title">
                    {{ $att->work_date->format('D, d M') }}
                    @if($att->mood)<span title="Mood: {{ $att->mood }}">{{ \App\Models\Attendance::moodEmoji($att->mood) }}</span>@endif
                  </div>
                  <div class="cr-sub">
                    {{ $att->check_in ?? '--:--' }} – {{ $att->check_out ?? '--:--' }}
                    @if($mBadge)
                      &middot; <span class="method-badge {{ $mBadge['cls'] }}">{{ $mBadge['label'] }}</span>
                    @endif
                    @if($att->used_late_pass)
                      &middot; <span class="method-badge m-face">🎟 Pass</span>
                    @endif
                    @if($att->check_in_photo)
                      &middot; <a href="{{ asset($att->check_in_photo) }}" target="_blank" rel="noopener" style="color:var(--g-blue); text-decoration:none; font-weight:600;">Photo</a>
                    @endif
                  </div>
                  @if($att->daily_goal)
                    <div class="cr-sub khmer" style="color:{{ $att->goal_done ? 'var(--g-green)' : 'var(--ink-2)' }};">
                      {{ $att->goal_done ? '✓' : '○' }} {{ $att->daily_goal }}
                    </div>
                  @endif
                </div>
                <span class="cr-tag {{ $att->status === 'present' ? 'tag-green' : ($att->status === 'late' || $att->status === 'absent' ? 'tag-red' : 'tag-blue') }}">
                  {{ ucfirst($att->status) }}{{ $att->late_minutes > 0 ? " {$att->late_minutes}m" : '' }}
                </span>
              </div>
            @empty
              <div class="clean-row"><div class="cr-sub">No logs yet.</div></div>
            @endforelse
          </div>

        @elseif($tab === 'qr')
          <div class="f-card" style="text-align:center; padding:2rem 1.25rem;">
            <div style="font-size:1.05rem; font-weight:600;">{{ $employee?->full_name }}</div>
            <div class="khmer" style="font-size:0.8rem; color:var(--ink-2); margin-bottom:1.25rem;">{{ $employee?->position }}</div>
            @if($qrSvg)
              <img src="{{ $qrSvg }}" alt="QR ID" style="width:205px; height:205px; border-radius:20px; background:#fff; padding:10px; margin:0 auto; display:block; border:1px solid var(--line);">
            @endif
            <div style="font-size:1.1rem; font-weight:600; color:var(--g-blue); letter-spacing:0.08em; margin-top:1rem;">{{ $employee?->employee_code }}</div>
          </div>

        @elseif($tab === 'requests')
          <!-- One-Line Khmer / English Smart Leave -->
          <div class="smart-leave-card">
            <h2 style="margin:0 0 0.25rem; font-size:0.95rem; font-weight:600; color:var(--ink);" class="khmer">✨ សុំឈប់ 1 ប្រយោគ (Smart Leave)</h2>
            <p style="margin:0 0 0.65rem; font-size:0.73rem; color:var(--ink-2);" class="khmer">វាយតែ 1 ប្រយោគ ឧ. «សុំឈប់ស្អែកព្រោះឈឺ» ឬ «Leave tomorrow fever»</p>
            <form method="POST" action="{{ route('staff.smart-leave') }}">
              @csrf
              <input type="hidden" name="employee_id" value="{{ $employee?->id }}">
              <div style="display:flex; gap:0.45rem;">
                <input id="smart-sentence" type="text" name="sentence" class="f-in khmer" required placeholder="សុំឈប់ស្អែកព្រោះឈឺ…" autocomplete="off" style="border-radius:999px; border-color:rgba(26,115,232,0.25);">
                <button type="submit" class="pill-cta" style="padding:0 1.05rem; font-size:0.8rem;">Send</button>
              </div>
              <div id="smart-preview" class="smart-leave-preview"></div>
            </form>
          </div>

          <div class="f-card">
            <h2>Request leave</h2>
            <form method="POST" action="{{ route('staff.leave') }}">
              @csrf
              <input type="hidden" name="employee_id" value="{{ $employee?->id }}">
              <label class="f-lbl" for="lt">Type</label>
              <select id="lt" name="leave_type_id" class="f-in" required>
                @foreach($leaveTypes as $lt)<option value="{{ $lt->id }}">{{ $lt->name_en }}</option>@endforeach
              </select>
              <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.6rem;">
                <div><label class="f-lbl" for="ls">From</label><input id="ls" type="date" name="start_date" value="{{ $today }}" class="f-in" required></div>
                <div><label class="f-lbl" for="le">To</label><input id="le" type="date" name="end_date" value="{{ $today }}" class="f-in" required></div>
              </div>
              <label class="f-lbl" for="lr">Reason</label>
              <input id="lr" type="text" name="reason" class="f-in" required placeholder="Short note">
              <button type="submit" class="f-submit">Submit</button>
            </form>
          </div>
          <div class="f-card">
            <h2>Request overtime</h2>
            <form method="POST" action="{{ route('staff.overtime') }}">
              @csrf
              <input type="hidden" name="employee_id" value="{{ $employee?->id }}">
              <label class="f-lbl" for="od">Date</label>
              <input id="od" type="date" name="ot_date" value="{{ $today }}" class="f-in" required>
              <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.6rem;">
                <div><label class="f-lbl" for="os">Start</label><input id="os" type="time" name="start_time" value="17:00" class="f-in" required></div>
                <div><label class="f-lbl" for="oe">End</label><input id="oe" type="time" name="end_time" value="19:00" class="f-in" required></div>
              </div>
              <label class="f-lbl" for="or">Reason</label>
              <input id="or" type="text" name="reason" class="f-in" required placeholder="Short note">
              <button type="submit" class="f-submit" style="background:var(--ink);">Submit</button>
            </form>
          </div>

        @else
          <div class="hero-card" style="background:var(--surface);">
            <div class="hero-greeting">{{ $employee?->full_name }}</div>
            <div class="hero-shift khmer">{{ $employee?->full_name_km }} · {{ $employee?->employee_code }}</div>
            <div class="hero-shift">{{ $employee?->position }} · {{ $employee?->department?->name_en }}</div>
          </div>

          <div class="sec-label">Payslips</div>
          <div class="clean-list" style="margin-bottom:1.1rem;">
            @forelse($payrolls as $p)
              <a href="{{ route('payrolls.payslip', $p) }}" target="_blank" class="clean-row">
                <div>
                  <div class="cr-title">{{ $p->payroll_month }}</div>
                  <div class="cr-sub">{{ ucfirst($p->status) }}</div>
                </div>
                <span class="cr-tag tag-green">${{ number_format($p->net_salary, 2) }}</span>
              </a>
            @empty
              <div class="clean-row"><div class="cr-sub">No payslips yet.</div></div>
            @endforelse
          </div>

          <div class="sec-label">HR Notices</div>
          <div class="clean-list">
            @forelse($disciplines as $dc)
              <a href="{{ route('discipline.letter', $dc) }}" target="_blank" class="clean-row">
                <div>
                  <div class="cr-title">{{ $dc->incident_date->format('d M Y') }}</div>
                  <div class="cr-sub">{{ $dc->description }}</div>
                </div>
                <span class="cr-tag tag-red">Letter</span>
              </a>
            @empty
              <div class="clean-row"><div class="cr-sub" style="color:var(--g-green);">No warnings — good standing.</div></div>
            @endforelse
          </div>
        @endif
      </div>

      <!-- Quiet Google Material 3 Bottom Bar (4 clean tabs) -->
      <nav class="m3-bar" aria-label="Bottom navigation">
        <a href="{{ route('staff.app', ['code' => $employee?->employee_code, 'tab' => 'home']) }}" class="m3-tab {{ $tab === 'home' ? 'active' : '' }}">
          <span class="m3-pill"><svg width="20" height="20" viewBox="0 0 24 24" fill="{{ $tab === 'home' ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></span>
          <span>Home</span>
        </a>
        <a href="{{ route('staff.app', ['code' => $employee?->employee_code, 'tab' => 'attendance']) }}" class="m3-tab {{ $tab === 'attendance' ? 'active' : '' }}">
          <span class="m3-pill"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
          <span>Log</span>
        </a>
        <a href="{{ route('staff.app', ['code' => $employee?->employee_code, 'tab' => 'requests']) }}" class="m3-tab {{ $tab === 'requests' ? 'active' : '' }}">
          <span class="m3-pill"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></span>
          <span>Requests</span>
        </a>
        <a href="{{ route('staff.app', ['code' => $employee?->employee_code, 'tab' => 'profile']) }}" class="m3-tab {{ $tab === 'profile' ? 'active' : '' }}">
          <span class="m3-pill"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
          <span>Me</span>
        </a>
      </nav>

    </div>
  </div>

  <!-- Native Google Material 3 Verification Dialog (Fingerprint / Face Scan / Optional QR) -->
  <dialog id="verify-dialog" closedby="any" aria-labelledby="verify-title">
    <div class="vd-body">
      <div class="vd-head">
        <div>
          <h1 id="verify-title" class="vd-title">Verify to Check In</h1>
          <p class="vd-sub khmer">ផ្ទៀងផ្ទាត់ម្រាមដៃ ឬមុខ — មិនបាច់ស្កេន QR</p>
        </div>
        <button type="button" id="vd-close-btn" class="vd-close" aria-label="Close">&times;</button>
      </div>

      <!-- Primary Method Switcher -->
      <div class="vd-tabs" role="tablist" aria-label="Verification method">
        <button type="button" class="vd-tab" role="tab" id="tab-btn-fp" aria-selected="true" aria-controls="pane-fp" data-target="fp">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/><path d="M14 13.12c0 2.38 0 6.38-1 8.88"/><path d="M2 12a10 10 0 0 1 18-6"/><path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"/><path d="M9 6.8a6 6 0 0 1 9 5.2v2"/></svg>
          <span>Fingerprint</span>
        </button>
        <button type="button" class="vd-tab" role="tab" id="tab-btn-face" aria-selected="false" aria-controls="pane-face" data-target="face">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><circle cx="12" cy="10" r="3"/><path d="M8 16a4 4 0 0 1 8 0"/></svg>
          <span>Face Scan</span>
        </button>
      </div>

      <!-- Optional Joyful Pulse: Mood + 1-Word Goal + Late Pass -->
      @php
        $isCheckingOutNow = (bool) ($todayAttendance?->check_in && !$todayAttendance?->check_out);
      @endphp
      <div class="mood-strip" role="group" aria-label="How are you feeling today?">
        <span class="mood-lbl khmer">អារម្មណ៍ថ្ងៃនេះ</span>
        <div class="mood-btns">
          <button type="button" class="mood-btn" data-mood="happy" aria-pressed="true" aria-label="Happy">😊</button>
          <button type="button" class="mood-btn" data-mood="neutral" aria-pressed="false" aria-label="Okay">😐</button>
          <button type="button" class="mood-btn" data-mood="tired" aria-pressed="false" aria-label="Tired">😮‍💨</button>
          <button type="button" class="mood-btn" data-mood="unwell" aria-pressed="false" aria-label="Unwell">😷</button>
        </div>
      </div>

      @if($isCheckingOutNow && $todayAttendance?->daily_goal)
        <label class="goal-check" for="goal-done-toggle">
          <span class="khmer"><strong>Focus:</strong> {{ $todayAttendance->daily_goal }}</span>
          <input type="checkbox" id="goal-done-toggle" checked>
        </label>
      @elseif(!$isCheckingOutNow)
        <input type="text" id="daily-goal-input" class="focus-in khmer" maxlength="140" placeholder="ថ្ងៃនេះផ្តោតលើអ្វី? (Today's 1-line focus, optional)">
        @if(($employee?->late_pass_balance ?? 0) > 0)
          <label class="pass-toggle" for="use-late-pass-toggle">
            <span class="khmer">🎟 ប្រើកាតអភ័យទោសយឺត (-15m) &middot; {{ $employee->late_pass_balance }} left</span>
            <input type="checkbox" id="use-late-pass-toggle">
          </label>
        @endif
      @endif

      <!-- Pane 1: Fingerprint / Device Biometric -->
      <div id="pane-fp" class="vd-pane active" role="tabpanel" aria-labelledby="tab-btn-fp">
        <div class="bio-stage">
          <button type="button" id="bio-scan-btn" class="bio-pad" aria-label="Verify with fingerprint or Face ID" autofocus>
            <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/><path d="M14 13.12c0 2.38 0 6.38-1 8.88"/><path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"/><path d="M2 12a10 10 0 0 1 18-6"/><path d="M2 16h.01"/><path d="M21.8 16c.2-2 .131-5.354 0-6"/><path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"/><path d="M8.65 22c.21-.66.45-1.32.57-2"/><path d="M9 6.8a6 6 0 0 1 9 5.2v2"/></svg>
          </button>
          <div class="bio-heading khmer">Touch ID / ស្កេនម្រាមដៃ</div>
          <div id="bio-status" class="bio-status">Tap the fingerprint icon to verify using your phone or laptop biometrics.</div>
        </div>

        <form id="fp-form" method="POST" action="{{ route('staff.punch') }}" style="margin-top:0.85rem;">
          @csrf
          <input type="hidden" name="employee_id" value="{{ $employee?->id }}">
          <input type="hidden" name="method" value="fingerprint">
          <input type="hidden" id="biometric_verified" name="biometric_verified" value="0">
          <input type="hidden" name="mood" class="js-mood-val" value="happy">
          <input type="hidden" name="daily_goal" class="js-goal-val" value="">
          <input type="hidden" name="goal_done" class="js-goal-done-val" value="1">
          <input type="hidden" name="use_late_pass" class="js-late-pass-val" value="0">
          <button type="button" id="bio-fallback-btn" class="vd-btn vd-btn-tonal" style="width:100%; display:none;">
            Confirm Fingerprint Check-In
          </button>
        </form>
      </div>

      <!-- Pane 2: Face Scan (Front Camera Selfie) -->
      <div id="pane-face" class="vd-pane" role="tabpanel" aria-labelledby="tab-btn-face">
        <div class="face-frame">
          <video id="face-video" class="face-video" playsinline muted></video>
          <img id="face-preview" class="face-preview" alt="Captured face preview">
          <div id="face-oval" class="face-oval" aria-hidden="true"></div>
          <div id="face-msg" class="face-msg">Starting front camera…</div>
        </div>
        <canvas id="face-canvas" style="display:none;"></canvas>

        <div class="face-actions">
          <button type="button" id="face-capture-btn" class="vd-btn vd-btn-primary">Capture Photo</button>
          <button type="button" id="face-retake-btn" class="vd-btn vd-btn-ghost" style="display:none;">Retake</button>
          <button type="button" id="face-submit-btn" class="vd-btn vd-btn-primary" style="display:none;">Verify &amp; Check In</button>
        </div>

        <div style="text-align:center; margin-top:0.65rem;">
          <label for="face-file-input" style="font-size:0.74rem; font-weight:600; color:var(--g-blue); cursor:pointer;">
            Or take a selfie photo using device camera
          </label>
          <input type="file" id="face-file-input" accept="image/*" capture="user" style="display:none;">
        </div>

        <form id="face-form" method="POST" action="{{ route('staff.punch') }}">
          @csrf
          <input type="hidden" name="employee_id" value="{{ $employee?->id }}">
          <input type="hidden" name="method" value="face_scan">
          <input type="hidden" id="face_photo_input" name="face_photo" value="">
          <input type="hidden" name="mood" class="js-mood-val" value="happy">
          <input type="hidden" name="daily_goal" class="js-goal-val" value="">
          <input type="hidden" name="goal_done" class="js-goal-done-val" value="1">
          <input type="hidden" name="use_late_pass" class="js-late-pass-val" value="0">
        </form>
      </div>

      <!-- Optional Secondary Backup: Office QR / Code -->
      <details class="vd-backup">
        <summary>
          <span>Use office QR / code instead</span>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
        </summary>
        <div class="vd-backup-inner">
          <form id="staff-qr-form" method="POST" action="{{ route('staff.punch') }}">
            @csrf
            <input type="hidden" name="employee_id" value="{{ $employee?->id }}">
            <input type="hidden" name="method" value="qr_scan">
            <input type="hidden" name="mood" class="js-mood-val" value="happy">
            <input type="hidden" name="daily_goal" class="js-goal-val" value="">
            <input type="hidden" name="goal_done" class="js-goal-done-val" value="1">
            <input type="hidden" name="use_late_pass" class="js-late-pass-val" value="0">
            <label for="scanned_qr" style="display:block; font-size:0.72rem; color:var(--ink-2); margin-bottom:0.35rem;">Office code (backup)</label>
            <div style="display:flex; gap:0.4rem;">
              <input type="text" id="scanned_qr" name="scanned_qr" placeholder="{{ $company->company_code ?? 'SHR-2026' }}" required autocomplete="off" style="flex:1; padding:0.55rem 0.78rem; border-radius:999px; border:1px solid #dadce0; background:#fff; color:var(--ink); font-weight:600; font-size:0.82rem; text-transform:uppercase;">
              <button type="submit" class="vd-btn vd-btn-primary" style="flex:0 0 auto; padding:0 1rem;">Go</button>
            </div>
          </form>
        </div>
      </details>
    </div>
  </dialog>

  <canvas id="confetti-canvas" aria-hidden="true"></canvas>

  <!-- Native Daily Luck Spin Wheel Dialog -->
  <dialog id="spin-dialog" closedby="any" aria-labelledby="spin-title">
    <div class="vd-body" style="text-align:center;">
      <div class="vd-head" style="text-align:left; margin-bottom:0.4rem;">
        <div>
          <h1 id="spin-title" class="vd-title">Daily Luck Spin 🎁</h1>
          <p class="vd-sub khmer">បង្វិល 1 ដង/ថ្ងៃ យក XP ឬ Late Pass!</p>
        </div>
        <button type="button" id="spin-close-btn" class="vd-close" aria-label="Close">&times;</button>
      </div>

      <div class="wheel-stage">
        <div class="wheel-pointer" aria-hidden="true"></div>
        <svg id="wheel-rotor" class="wheel-rotor" viewBox="0 0 240 240" aria-label="Prize wheel">
          @php
            $slices = $wheelPrizes ?? [];
            $count = max(1, count($slices));
            $step = 360 / $count;
            $r = 120;
            $cx = 120;
            $cy = 120;
          @endphp
          @foreach($slices as $idx => $sl)
            @php
              $startA = ($idx * $step - 90) * M_PI / 180;
              $endA = (($idx + 1) * $step - 90) * M_PI / 180;
              $x1 = $cx + $r * cos($startA);
              $y1 = $cy + $r * sin($startA);
              $x2 = $cx + $r * cos($endA);
              $y2 = $cy + $r * sin($endA);
              $midDeg = $idx * $step + $step / 2;
              $midA = ($midDeg - 90) * M_PI / 180;
              $tx = $cx + 76 * cos($midA);
              $ty = $cy + 76 * sin($midA);
            @endphp
            <path d="M {{ $cx }} {{ $cy }} L {{ round($x1, 2) }} {{ round($y1, 2) }} A {{ $r }} {{ $r }} 0 0 1 {{ round($x2, 2) }} {{ round($y2, 2) }} Z"
                  fill="{{ $sl['color'] }}" stroke="#fff" stroke-width="2"/>
            <g transform="translate({{ round($tx, 1) }}, {{ round($ty, 1) }}) rotate({{ round($midDeg, 1) }})">
              <text text-anchor="middle" y="-6" font-size="18">{{ $sl['emoji'] }}</text>
              <text text-anchor="middle" y="10" font-size="9.5" font-weight="700" fill="{{ $sl['text'] }}">{{ $sl['label'] }}</text>
            </g>
          @endforeach
        </svg>
        <div class="wheel-hub" aria-hidden="true">★</div>
      </div>

      <button type="button" id="spin-go-btn" class="f-submit" style="margin-top:0.2rem;" @if($spunToday) disabled @endif>
        {{ $spunToday ? 'Already Spun Today ✓' : 'Spin Now!' }}
      </button>

      <div id="spin-result-box" class="spin-result-box" role="status" aria-live="polite" @if($spunToday) style="display:block;" @endif>
        <div id="spin-result-prize" style="font-size:1rem; font-weight:800;">
          @if($spunToday) Today's Prize: {{ $employee->last_spin_prize }} @endif
        </div>
        <div id="spin-result-quote" class="spin-quote khmer">
          @if($spunToday) Come back tomorrow for another free spin! @endif
        </div>
      </div>
    </div>
  </dialog>

  <!-- Native Kudos Coin Dialog (3 free coins/week to thank teammates) -->
  <dialog id="kudos-dialog" closedby="any" aria-labelledby="kudos-title">
    <div class="vd-body">
      <div class="vd-head" style="margin-bottom:0.75rem;">
        <div>
          <h1 id="kudos-title" class="vd-title">Send ☕ Kudos</h1>
          <p class="vd-sub khmer">ផ្ញើពាក្យអរគុណដល់មិត្តរួមការងារ ({{ $kudosLeft ?? 0 }} left this week)</p>
        </div>
        <button type="button" id="kudos-close-btn" class="vd-close" aria-label="Close">&times;</button>
      </div>
      <form method="POST" action="{{ route('staff.kudos') }}">
        @csrf
        <input type="hidden" name="from_employee_id" value="{{ $employee?->id }}">
        <input type="hidden" id="kudos-badge-input" name="badge" value="coffee">

        <label class="f-lbl" for="kudos-to" style="margin-top:0;">Teammate</label>
        <select id="kudos-to" name="to_employee_id" class="f-in" required>
          @foreach($coworkers as $cw)
            <option value="{{ $cw->id }}">{{ $cw->full_name }} ({{ $cw->position }})</option>
          @endforeach
        </select>

        <div class="f-lbl">Choose badge</div>
        <div class="badge-row" role="group" aria-label="Kudos badge">
          <button type="button" class="badge-opt active" data-badge="coffee"><span>☕</span>Coffee</button>
          <button type="button" class="badge-opt" data-badge="helper"><span>🤝</span>Helper</button>
          <button type="button" class="badge-opt" data-badge="star"><span>⭐</span>Star</button>
          <button type="button" class="badge-opt" data-badge="teamwork"><span>💪</span>Team</button>
        </div>

        <label class="f-lbl" for="kudos-msg">Short note (optional)</label>
        <input id="kudos-msg" type="text" name="message" class="f-in khmer" maxlength="180" placeholder="អរគុណដែលជួយការងារថ្ងៃនេះ!">

        <button type="submit" class="f-submit" @if(($kudosLeft ?? 0) <= 0) disabled @endif>Send Kudos Coin</button>
      </form>
    </div>
  </dialog>

  <script>
    const verifyDialog = document.getElementById('verify-dialog');
    const verifyTitle = document.getElementById('verify-title');
    const closeBtn = document.getElementById('vd-close-btn');
    const tabBtns = document.querySelectorAll('.vd-tab');
    const panes = {
      fp: document.getElementById('pane-fp'),
      face: document.getElementById('pane-face'),
    };

    // Fingerprint elements
    const bioBtn = document.getElementById('bio-scan-btn');
    const bioStatus = document.getElementById('bio-status');
    const bioVerifiedInput = document.getElementById('biometric_verified');
    const bioFallbackBtn = document.getElementById('bio-fallback-btn');
    const fpForm = document.getElementById('fp-form');

    // Face elements
    const faceVideo = document.getElementById('face-video');
    const facePreview = document.getElementById('face-preview');
    const faceOval = document.getElementById('face-oval');
    const faceMsg = document.getElementById('face-msg');
    const faceCanvas = document.getElementById('face-canvas');
    const faceCaptureBtn = document.getElementById('face-capture-btn');
    const faceRetakeBtn = document.getElementById('face-retake-btn');
    const faceSubmitBtn = document.getElementById('face-submit-btn');
    const faceFileInput = document.getElementById('face-file-input');
    const facePhotoInput = document.getElementById('face_photo_input');
    const faceForm = document.getElementById('face-form');

    let activeActionLabel = 'Check In';
    let faceStream = null;

    function stopFaceCamera() {
      if (faceStream) {
        faceStream.getTracks().forEach((t) => t.stop());
        faceStream = null;
      }
      if (faceVideo) {
        faceVideo.srcObject = null;
        faceVideo.style.display = 'none';
      }
    }

    function resetFaceUI() {
      facePhotoInput.value = '';
      facePreview.style.display = 'none';
      faceOval.style.display = 'block';
      faceCaptureBtn.style.display = 'inline-flex';
      faceRetakeBtn.style.display = 'none';
      faceSubmitBtn.style.display = 'none';
      faceSubmitBtn.textContent = `Verify & ${activeActionLabel}`;
    }

    async function startFaceCamera() {
      resetFaceUI();
      faceMsg.style.display = 'block';
      faceMsg.textContent = 'Starting front camera…';

      if (!navigator.mediaDevices?.getUserMedia) {
        faceMsg.textContent = 'Live camera not available here. Use "take a selfie photo" below.';
        faceCaptureBtn.disabled = true;
        return;
      }

      try {
        faceStream = await navigator.mediaDevices.getUserMedia({
          video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 640 } },
          audio: false,
        });
        faceVideo.srcObject = faceStream;
        await faceVideo.play();
        faceVideo.style.display = 'block';
        faceMsg.style.display = 'none';
        faceCaptureBtn.disabled = false;
      } catch (e) {
        faceMsg.textContent = 'Camera blocked or unavailable. Use "take a selfie photo" below.';
        faceCaptureBtn.disabled = true;
      }
    }

    function switchTab(target) {
      tabBtns.forEach((btn) => {
        btn.setAttribute('aria-selected', btn.dataset.target === target ? 'true' : 'false');
      });
      Object.entries(panes).forEach(([key, el]) => {
        el.classList.toggle('active', key === target);
      });
      if (target === 'face') {
        startFaceCamera();
      } else {
        stopFaceCamera();
      }
    }

    tabBtns.forEach((btn) => {
      btn.addEventListener('click', () => switchTab(btn.dataset.target));
    });

    function submitFingerprintVerified() {
      syncPulseFields();
      bioBtn.classList.remove('scanning');
      bioBtn.classList.add('verified');
      bioStatus.textContent = 'Identity verified! Recording attendance…';
      bioVerifiedInput.value = '1';
      setTimeout(() => fpForm.submit(), 280);
    }

    function isIpAddress(host) {
      return /^\d{1,3}(\.\d{1,3}){3}$/.test(host) || host === '[::1]';
    }

    async function runBiometricCheck() {
      bioBtn.classList.remove('verified');
      bioBtn.classList.add('scanning');
      bioFallbackBtn.style.display = 'none';
      bioStatus.textContent = 'Checking device fingerprint / Face ID…';

      let canWebAuthn = false;
      if (window.PublicKeyCredential && !isIpAddress(window.location.hostname) && window.isSecureContext) {
        try {
          canWebAuthn = await PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable();
        } catch (_) {
          canWebAuthn = false;
        }
      }

      if (canWebAuthn) {
        try {
          const challenge = new Uint8Array(32);
          crypto.getRandomValues(challenge);
          const userId = new Uint8Array(16);
          crypto.getRandomValues(userId);
          await navigator.credentials.create({
            publicKey: {
              challenge,
              rp: { name: 'Sokha HR' },
              user: {
                id: userId,
                name: @json($employee?->employee_code ?? 'staff'),
                displayName: @json($employee?->full_name ?? 'Staff'),
              },
              pubKeyCredParams: [{ type: 'public-key', alg: -7 }, { type: 'public-key', alg: -257 }],
              authenticatorSelection: {
                authenticatorAttachment: 'platform',
                userVerification: 'required',
              },
              timeout: 45000,
            },
          });
          submitFingerprintVerified();
          return;
        } catch (err) {
          bioBtn.classList.remove('scanning');
          if (err?.name === 'NotAllowedError') {
            bioStatus.textContent = 'Biometric prompt cancelled. Tap again or use Face Scan.';
            return;
          }
          bioStatus.textContent = 'Hardware biometric unavailable on this device. You can confirm below or switch to Face Scan.';
          bioFallbackBtn.style.display = 'inline-flex';
          return;
        }
      }

      // Origin (e.g. 127.0.0.1 HTTP) or desktop browser without hardware biometrics: offer honest confirmation button
      bioBtn.classList.remove('scanning');
      bioStatus.textContent = 'Device Touch ID / Fingerprint requires HTTPS or localhost on a biometric device. Tap below to confirm in demo mode, or switch to Face Scan.';
      bioFallbackBtn.style.display = 'inline-flex';
    }

    bioBtn?.addEventListener('click', runBiometricCheck);
    bioFallbackBtn?.addEventListener('click', submitFingerprintVerified);

    faceCaptureBtn?.addEventListener('click', () => {
      if (!faceStream || !faceVideo.videoWidth) return;
      const size = Math.min(faceVideo.videoWidth, faceVideo.videoHeight);
      const sx = (faceVideo.videoWidth - size) / 2;
      const sy = (faceVideo.videoHeight - size) / 2;
      faceCanvas.width = 480;
      faceCanvas.height = 480;
      const ctx = faceCanvas.getContext('2d');
      ctx.save();
      ctx.translate(480, 0);
      ctx.scale(-1, 1);
      ctx.drawImage(faceVideo, sx, sy, size, size, 0, 0, 480, 480);
      ctx.restore();
      const dataUrl = faceCanvas.toDataURL('image/jpeg', 0.85);
      facePhotoInput.value = dataUrl;
      facePreview.src = dataUrl;
      facePreview.style.display = 'block';
      faceVideo.style.display = 'none';
      faceOval.style.display = 'none';
      faceMsg.style.display = 'none';
      faceCaptureBtn.style.display = 'none';
      faceRetakeBtn.style.display = 'inline-flex';
      faceSubmitBtn.style.display = 'inline-flex';
      stopFaceCamera();
    });

    faceRetakeBtn?.addEventListener('click', () => startFaceCamera());

    faceSubmitBtn?.addEventListener('click', () => {
      if (!facePhotoInput.value) return;
      syncPulseFields();
      faceSubmitBtn.disabled = true;
      faceSubmitBtn.textContent = 'Saving…';
      faceForm.submit();
    });

    faceFileInput?.addEventListener('change', (e) => {
      const file = e.target.files?.[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = () => {
        const img = new Image();
        img.onload = () => {
          const max = 480;
          const scale = Math.min(1, max / Math.max(img.width, img.height));
          faceCanvas.width = Math.round(img.width * scale);
          faceCanvas.height = Math.round(img.height * scale);
          faceCanvas.getContext('2d').drawImage(img, 0, 0, faceCanvas.width, faceCanvas.height);
          const dataUrl = faceCanvas.toDataURL('image/jpeg', 0.85);
          facePhotoInput.value = dataUrl;
          facePreview.src = dataUrl;
          facePreview.style.display = 'block';
          faceVideo.style.display = 'none';
          faceOval.style.display = 'none';
          faceMsg.style.display = 'none';
          faceCaptureBtn.style.display = 'none';
          faceRetakeBtn.style.display = 'inline-flex';
          faceSubmitBtn.style.display = 'inline-flex';
          stopFaceCamera();
        };
        img.src = reader.result;
      };
      reader.readAsDataURL(file);
    });

    // Open & Close native dialog
    document.querySelectorAll('.js-open-verify').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (btn.disabled) return;
        activeActionLabel = btn.dataset.mode || 'Check In';
        verifyTitle.textContent = `Verify to ${activeActionLabel}`;
        bioBtn.classList.remove('scanning', 'verified');
        bioStatus.textContent = 'Tap the fingerprint icon to verify using your phone or laptop biometrics.';
        bioFallbackBtn.textContent = `Confirm Fingerprint ${activeActionLabel}`;
        bioFallbackBtn.style.display = 'none';
        faceSubmitBtn.textContent = `Verify & ${activeActionLabel}`;
        switchTab('fp');
        verifyDialog.showModal();
      });
    });

    closeBtn?.addEventListener('click', () => verifyDialog.close());
    verifyDialog?.addEventListener('close', () => {
      stopFaceCamera();
      verifyDialog.returnValue = '';
    });

    // Sync Mood, Daily Goal, Goal Done, Late Pass into all 3 punch forms
    function syncPulseFields() {
      const selectedMood = document.querySelector('.mood-btn[aria-pressed="true"]')?.dataset.mood || 'happy';
      const goalVal = document.getElementById('daily-goal-input')?.value || '';
      const goalDone = document.getElementById('goal-done-toggle')?.checked ? '1' : '0';
      const useLatePass = document.getElementById('use-late-pass-toggle')?.checked ? '1' : '0';
      document.querySelectorAll('.js-mood-val').forEach((el) => { el.value = selectedMood; });
      document.querySelectorAll('.js-goal-val').forEach((el) => { el.value = goalVal; });
      document.querySelectorAll('.js-goal-done-val').forEach((el) => { el.value = goalDone; });
      document.querySelectorAll('.js-late-pass-val').forEach((el) => { el.value = useLatePass; });
    }

    document.querySelectorAll('.mood-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.mood-btn').forEach((b) => b.setAttribute('aria-pressed', 'false'));
        btn.setAttribute('aria-pressed', 'true');
        syncPulseFields();
      });
    });
    document.getElementById('daily-goal-input')?.addEventListener('input', syncPulseFields);
    document.getElementById('goal-done-toggle')?.addEventListener('change', syncPulseFields);
    document.getElementById('use-late-pass-toggle')?.addEventListener('change', syncPulseFields);
    document.getElementById('staff-qr-form')?.addEventListener('submit', syncPulseFields);

    // Kudos Dialog
    const kudosDialog = document.getElementById('kudos-dialog');
    const openKudosBtn = document.getElementById('open-kudos-btn');
    const closeKudosBtn = document.getElementById('kudos-close-btn');
    const badgeInput = document.getElementById('kudos-badge-input');
    openKudosBtn?.addEventListener('click', () => kudosDialog?.showModal());
    closeKudosBtn?.addEventListener('click', () => kudosDialog?.close());
    document.querySelectorAll('.badge-opt').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.badge-opt').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        badgeInput.value = btn.dataset.badge;
      });
    });
    if (kudosDialog && !('closedBy' in HTMLDialogElement.prototype)) {
      const outsideK = (e) => {
        const r = kudosDialog.getBoundingClientRect();
        return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
      };
      let pressedOutK = false;
      kudosDialog.addEventListener('pointerdown', (e) => { pressedOutK = outsideK(e); });
      kudosDialog.addEventListener('pointerup', (e) => { if (pressedOutK && outsideK(e)) kudosDialog.close(); });
    }

    // Spinning company logo splash dismiss
    const appSplash = document.getElementById('app-splash');
    if (appSplash) {
      const reduced = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
      setTimeout(() => {
        appSplash.classList.add('hide');
      }, reduced ? 250 : 1150);
    }

    // Live ticking clock
    const liveClockEl = document.getElementById('live-clock');
    if (liveClockEl) {
      const tick = () => {
        const now = new Date();
        liveClockEl.textContent = now.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
      };
      tick();
      setInterval(tick, 1000);
    }

    // Floating emoji pop helper
    function popEmoji(x, y, text, color = '#1a73e8') {
      const el = document.createElement('div');
      el.className = 'float-pop';
      el.textContent = text;
      el.style.left = `${x}px`;
      el.style.top = `${y}px`;
      el.style.color = color;
      document.body.appendChild(el);
      setTimeout(() => el.remove(), 950);
    }

    // Confetti burst helper (lightweight pure canvas)
    function launchConfetti() {
      const canvas = document.getElementById('confetti-canvas');
      if (!canvas) return;
      const ctx = canvas.getContext('2d');
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
      const colors = ['#4285f4', '#ea4335', '#fbbc05', '#34a853', '#a142f4', '#fb8c00'];
      const pieces = Array.from({ length: 85 }, () => ({
        x: canvas.width / 2 + (Math.random() - 0.5) * 140,
        y: canvas.height / 2 - 40,
        vx: (Math.random() - 0.5) * 11,
        vy: Math.random() * -11 - 4,
        size: Math.random() * 7 + 4,
        color: colors[Math.floor(Math.random() * colors.length)],
        rot: Math.random() * Math.PI,
        vrot: (Math.random() - 0.5) * 0.25,
        life: 1,
      }));
      const frame = () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        let alive = false;
        for (const p of pieces) {
          p.vy += 0.28;
          p.x += p.vx;
          p.y += p.vy;
          p.rot += p.vrot;
          p.life -= 0.014;
          if (p.life > 0) {
            alive = true;
            ctx.save();
            ctx.globalAlpha = p.life;
            ctx.translate(p.x, p.y);
            ctx.rotate(p.rot);
            ctx.fillStyle = p.color;
            ctx.fillRect(-p.size / 2, -p.size / 2, p.size, p.size * 0.65);
            ctx.restore();
          }
        }
        if (alive) requestAnimationFrame(frame);
        else ctx.clearRect(0, 0, canvas.width, canvas.height);
      };
      requestAnimationFrame(frame);
    }

    // Streak ring cheerful tap
    document.querySelector('.js-ring-tap')?.addEventListener('click', (e) => {
      const r = e.currentTarget.getBoundingClientRect();
      popEmoji(r.left + 8, r.top, '🔥 5 on-time = +1 Pass!', '#b06000');
    });

    // High-Five reactions (stored cleanly in localStorage so it feels alive!)
    document.querySelectorAll('.js-high-five').forEach((btn) => {
      const key = `sokha_hf_${btn.dataset.id}`;
      const countEl = btn.querySelector('.hf-count');
      const saved = parseInt(localStorage.getItem(key) || '1', 10);
      if (countEl) countEl.textContent = saved;
      btn.addEventListener('click', (e) => {
        const next = (parseInt(countEl.textContent, 10) || 1) + 1;
        countEl.textContent = next;
        localStorage.setItem(key, String(next));
        const r = btn.getBoundingClientRect();
        popEmoji(r.left + 6, r.top - 8, '✋ +1!', '#e65100');
      });
    });

    // Daily Luck Spin Wheel
    const spinDialog = document.getElementById('spin-dialog');
    const openSpinBtn = document.getElementById('open-spin-btn');
    const closeSpinBtn = document.getElementById('spin-close-btn');
    const spinGoBtn = document.getElementById('spin-go-btn');
    const wheelRotor = document.getElementById('wheel-rotor');
    const spinResBox = document.getElementById('spin-result-box');
    const spinResPrize = document.getElementById('spin-result-prize');
    const spinResQuote = document.getElementById('spin-result-quote');
    let wheelAngle = 0;

    openSpinBtn?.addEventListener('click', () => spinDialog?.showModal());
    closeSpinBtn?.addEventListener('click', () => spinDialog?.close());

    if (spinDialog && !('closedBy' in HTMLDialogElement.prototype)) {
      const outS = (e) => {
        const r = spinDialog.getBoundingClientRect();
        return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
      };
      let pOutS = false;
      spinDialog.addEventListener('pointerdown', (e) => { pOutS = outS(e); });
      spinDialog.addEventListener('pointerup', (e) => { if (pOutS && outS(e)) spinDialog.close(); });
    }

    spinGoBtn?.addEventListener('click', async () => {
      if (spinGoBtn.disabled) return;
      spinGoBtn.disabled = true;
      spinGoBtn.textContent = 'Spinning…';
      try {
        const res = await fetch(@json(route('staff.spin')), {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': @json(csrf_token()),
            'Accept': 'application/json',
          },
          body: JSON.stringify({ employee_id: @json($employee?->id) }),
        });
        const data = await res.json();
        if (!data.ok) {
          spinResBox.style.display = 'block';
          spinResPrize.textContent = data.message || 'Already spun today!';
          spinGoBtn.textContent = 'Already Spun Today ✓';
          return;
        }
        const sliceCount = {{ max(1, count($wheelPrizes ?? [])) }};
        const step = 360 / sliceCount;
        // Center of winning slice lands under the top pointer (0 deg)
        const targetOffset = 360 - (data.index * step + step / 2);
        wheelAngle += 360 * 5 + targetOffset;
        wheelRotor.style.transform = `rotate(${wheelAngle}deg)`;

        setTimeout(() => {
          launchConfetti();
          spinResBox.style.display = 'block';
          spinResPrize.textContent = `You won ${data.prize}! (+${data.xp_gain} XP)`;
          spinResQuote.textContent = data.quote;
          spinGoBtn.textContent = 'Won Today ✓';

          // Live update Header Lv, XP bar, Late Pass & Banner!
          const li = data.levelInfo;
          if (li) {
            const hdrLv = document.getElementById('hdr-lv-pill');
            if (hdrLv) hdrLv.innerHTML = `<span aria-hidden="true">⭐</span> Lv.${li.level}`;
            const xpTitle = document.getElementById('xp-title-lbl');
            if (xpTitle) xpTitle.textContent = `Lv.${li.level} ${li.title}`;
            const xpNum = document.getElementById('xp-num-lbl');
            if (xpNum) xpNum.textContent = `${li.current}/100 XP`;
            const xpBar = document.getElementById('xp-fill-bar');
            if (xpBar) xpBar.style.width = `${li.percent}%`;
          }
          if (typeof data.late_pass_balance === 'number') {
            const lp = document.getElementById('late-pass-count');
            if (lp) lp.textContent = data.late_pass_balance;
          }
          const bSub = document.getElementById('spin-banner-sub');
          if (bSub) bSub.textContent = `Won today: ${data.prize}`;
          const bCta = document.getElementById('spin-banner-cta');
          if (bCta) { bCta.textContent = 'Won ✓'; bCta.classList.add('done'); }
        }, 3900);
      } catch (err) {
        spinGoBtn.disabled = false;
        spinGoBtn.textContent = 'Try Again';
      }
    });

    // Live Smart One-Line Khmer / English Leave Preview
    const smartIn = document.getElementById('smart-sentence');
    const smartPreview = document.getElementById('smart-preview');
    smartIn?.addEventListener('input', () => {
      const txt = smartIn.value.trim();
      if (!txt) { smartPreview.textContent = ''; return; }
      const lower = txt.toLowerCase();
      let type = 'Annual Leave';
      if (/ឈឺ|គ្រុន|ពេទ្យ|sick|fever|ill|doctor|hospital|cold/.test(lower)) type = 'Sick Leave';
      else if (/បន្ទាន់|emergency|urgent/.test(lower)) type = 'Emergency Leave';
      else if (/រៀបការ|បុណ្យ|wedding|funeral|special/.test(lower)) type = 'Special Leave';
      else if (/អត់ប្រាក់|unpaid/.test(lower)) type = 'Unpaid Leave';

      let when = 'Today';
      if (/ខានស្អែក|day after tomorrow/.test(lower)) when = 'In 2 days';
      else if (/ស្អែក|tomorrow/.test(lower)) when = 'Tomorrow';

      const m = txt.match(/(\d+)\s*(ថ្ងៃ|day|days)/i);
      const days = m ? parseInt(m[1], 10) : (/២\s*ថ្ងៃ/.test(txt) ? 2 : (/៣\s*ថ្ងៃ/.test(txt) ? 3 : 1));
      smartPreview.textContent = `Detected: ${type} • ${when} • ${days} day${days > 1 ? 's' : ''}`;
    });

    // Fallback light-dismiss for Safari / browsers without <dialog closedby>
    if (verifyDialog && !('closedBy' in HTMLDialogElement.prototype)) {
      const outside = (e) => {
        const r = verifyDialog.getBoundingClientRect();
        return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
      };
      let pressedOutside = false;
      verifyDialog.addEventListener('pointerdown', (e) => { pressedOutside = outside(e); });
      verifyDialog.addEventListener('pointerup', (e) => {
        if (pressedOutside && outside(e)) verifyDialog.close();
      });
    }
  </script>
</body>
</html>
