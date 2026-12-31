document.addEventListener('DOMContentLoaded', () => {
  // 1. Sidebar collapse toggle (desktop + mobile)
  const sidebar = document.getElementById('app-sidebar');
  const toggleBtn = document.getElementById('sidebar-toggle');
  if (sidebar && toggleBtn) {
    toggleBtn.addEventListener('click', () => {
      if (window.innerWidth <= 820) {
        const open = sidebar.classList.toggle('is-open-mobile');
        toggleBtn.setAttribute('aria-expanded', String(open));
      } else {
        const collapsed = sidebar.classList.toggle('is-collapsed');
        toggleBtn.setAttribute('aria-expanded', String(!collapsed));
      }
    });
  }

  // 2. Collapsible sidebar submenu groups
  document.querySelectorAll('.sidebar-group-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('aria-controls');
      const target = targetId ? document.getElementById(targetId) : null;
      if (!target) return;
      const expanded = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!expanded));
      target.hidden = expanded;
    });
  });

  // 3. Sidebar quick search filter
  const navSearch = document.getElementById('sidebar-search-input');
  if (navSearch) {
    navSearch.addEventListener('input', () => {
      const q = navSearch.value.trim().toLowerCase();
      document.querySelectorAll('#sidebar-menu .sidebar-item').forEach((item) => {
        const text = item.textContent.toLowerCase();
        item.hidden = q.length > 0 && !text.includes(q);
      });
    });
  }

  // 4. Fullscreen toggle
  const fsBtn = document.getElementById('fullscreen-toggle');
  if (fsBtn) {
    fsBtn.addEventListener('click', () => {
      if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen?.();
      } else {
        document.exitFullscreen?.();
      }
    });
  }

  // 5. Live Excel Formula Recalculation inside Daily HR Dashboard table
  document.querySelectorAll('.indicator-row').forEach((row) => {
    const targetInput = row.querySelector('.js-target');
    const actualInput = row.querySelector('.js-actual');
    const overrideInput = row.querySelector('.js-override');
    const ratioCell = row.querySelector('.js-ratio');
    const gapCell = row.querySelector('.js-gap');
    const statusCell = row.querySelector('.js-status');
    const direction = row.dataset.direction || 'Min';
    const autoVal = parseFloat(row.dataset.auto || '0');

    const fmt = (n) => (Math.floor(n) === n ? String(n) : n.toFixed(1));

    const recalc = (fromActual = false) => {
      const tRaw = targetInput?.value ?? '';
      const aRaw = actualInput?.value ?? '';
      if (fromActual && overrideInput) {
        const aParsed = parseFloat(aRaw);
        overrideInput.value = !Number.isNaN(aParsed) && Math.abs(aParsed - autoVal) > 0.001 ? '1' : '0';
      }

      if (tRaw === '' || aRaw === '') {
        if (ratioCell) ratioCell.textContent = '';
        if (gapCell) gapCell.textContent = '';
        if (statusCell) statusCell.innerHTML = '<span class="status-pill status-pending">Pending</span>';
        return;
      }

      const target = parseFloat(tRaw);
      const actual = parseFloat(aRaw);
      if (Number.isNaN(target) || Number.isNaN(actual)) return;

      if (ratioCell) {
        ratioCell.textContent = target !== 0 ? `${((actual / target) * 100).toFixed(1)}%` : '—';
      }
      const gap = actual - target;
      if (gapCell) {
        gapCell.textContent = gap > 0 ? `+${fmt(gap)}` : fmt(gap);
      }

      if (!statusCell) return;
      if (direction === 'Info') {
        statusCell.innerHTML = '<span class="status-pill status-recorded">បានកត់ត្រា / Recorded</span>';
      } else if ((direction === 'Min' && actual >= target) || (direction === 'Max' && actual <= target)) {
        statusCell.innerHTML = '<span class="status-pill status-achieved">សម្រេច / Achieved</span>';
      } else if (target > 0 && Math.abs(actual - target) <= target * 0.05) {
        statusCell.innerHTML = '<span class="status-pill status-monitor">តាមដាន / Monitor</span>';
      } else {
        statusCell.innerHTML = '<span class="status-pill status-action">ត្រូវកែលម្អ / Action required</span>';
      }
    };

    targetInput?.addEventListener('input', () => recalc(false));
    actualInput?.addEventListener('input', () => recalc(true));
  });

  // 6. Auto-dismiss success alert after 6 seconds
  const flash = document.querySelector('.alert-success');
  if (flash) {
    setTimeout(() => {
      flash.style.transition = 'opacity 0.4s ease';
      flash.style.opacity = '0';
      setTimeout(() => flash.remove(), 450);
    }, 6000);
  }
});
