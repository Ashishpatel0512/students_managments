// ═══════════════════════════════════════════════════════
//  EduVault — Main JavaScript
//  Handles: tabs, confirm-delete, score coloring,
//           CSRF-aware fetch, sidebar, form UX
// ═══════════════════════════════════════════════════════

// ── CSRF helper for fetch() calls ─────────────────────
function csrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
}

async function apiFetch(url, options = {}) {
  const defaults = {
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': csrfToken(),
      'Accept': 'application/json',
    },
  };
  const res = await fetch(url, { ...defaults, ...options, headers: { ...defaults.headers, ...(options.headers ?? {}) } });
  if (!res.ok) {
    const body = await res.json().catch(() => ({ message: 'Request failed' }));
    throw new Error(body.message ?? 'Request failed');
  }
  return res.json();
}

// ── TABS ──────────────────────────────────────────────
function switchTab(btn, paneId) {
  const container = btn.closest('[data-tabs]');
  if (!container) return;
  container.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  container.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
  btn.classList.add('active');
  const pane = document.getElementById(paneId);
  if (pane) pane.classList.add('active');
}

// ── CONFIRM DELETE ────────────────────────────────────
function confirmDelete(form, name) {
  const msg = `Delete "${name}"?\n\nThis action cannot be undone and will remove all associated grades and attendance records.`;
  if (window.confirm(msg)) form.submit();
}

// ── SCORE INPUT COLORING ──────────────────────────────
function colorScore(input) {
  const v = parseFloat(input.value);
  if (isNaN(v)) { input.style.color = 'var(--muted)'; return; }
  if (v >= 90)      input.style.color = 'var(--success)';
  else if (v >= 70) input.style.color = 'var(--primary)';
  else if (v >= 60) input.style.color = 'var(--warning)';
  else              input.style.color = 'var(--danger)';
}

// ── AUTO-SUBMIT on select change ─────────────────────
document.querySelectorAll('[data-auto-submit]').forEach(el => {
  el.addEventListener('change', () => el.closest('form')?.submit());
});

// ── SCORE INPUTS (init + live) ───────────────────────
document.querySelectorAll('.score-input').forEach(inp => {
  colorScore(inp);
  inp.addEventListener('input', () => colorScore(inp));
});

// ── SIDEBAR MOBILE TOGGLE ─────────────────────────────
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebarOverlay');
if (sidebar && overlay) {
  // Close sidebar when overlay is clicked
  overlay.addEventListener('click', () => {
    sidebar.classList.remove('open');
    overlay.classList.remove('active');
  });
  // Show overlay when sidebar opens on mobile
  const observer = new MutationObserver(() => {
    const isOpen = sidebar.classList.contains('open');
    overlay.style.display = isOpen && window.innerWidth < 768 ? 'block' : 'none';
  });
  observer.observe(sidebar, { attributes: true, attributeFilter: ['class'] });
}

// ── FLASH AUTO-DISMISS ────────────────────────────────
document.querySelectorAll('.flash-zone [role="alert"]').forEach(el => {
  setTimeout(() => {
    el.style.transition = 'opacity 0.4s ease';
    el.style.opacity = '0';
    setTimeout(() => el.remove(), 420);
  }, 5000);
});

// ── ATTENDANCE RADIO STYLING ──────────────────────────
function styleAttendanceRadios() {
  const COLOR_MAP = {
    Present: 'badge-green',
    Absent:  'badge-red',
    Late:    'badge-amber',
    Excused: 'badge-teal',
  };

  document.querySelectorAll('.att-radio-group').forEach(group => {
    const radios = group.querySelectorAll('input[type="radio"]');
    radios.forEach(radio => {
      const lbl = group.querySelector(`label[for="${radio.id}"] .status-lbl`);
      if (!lbl) return;
      const apply = () => {
        group.querySelectorAll('.status-lbl').forEach(l => {
          l.className = 'badge status-lbl badge-gray';
          l.style.opacity = '0.45';
        });
        lbl.className = `badge status-lbl ${COLOR_MAP[radio.value] ?? 'badge-gray'}`;
        lbl.style.opacity = '1';
      };
      if (radio.checked) apply();
      radio.addEventListener('change', apply);
    });
  });
}
styleAttendanceRadios();

// ── KEYBOARD: Escape closes any open sidebar ──────────
document.addEventListener('keydown', e => {
  if (e.key === 'Escape' && sidebar?.classList.contains('open')) {
    sidebar.classList.remove('open');
    overlay?.classList.remove('active');
  }
});

// ── INLINE GRADE SAVE (blur on score-input in grades page) ──
document.querySelectorAll('form.grade-inline-form .score-input').forEach(input => {
  let originalValue = input.value;
  input.addEventListener('focus', () => { originalValue = input.value; });
  input.addEventListener('blur', () => {
    if (input.value !== originalValue) {
      input.closest('form.grade-inline-form')?.submit();
    }
  });
  // Also submit on Enter
  input.addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); input.blur(); }
  });
});

// ── CLIENT-SIDE FORM VALIDATION FEEDBACK ─────────────
document.querySelectorAll('form[novalidate]').forEach(form => {
  form.addEventListener('submit', e => {
    const requiredFields = form.querySelectorAll('[required]');
    let firstInvalid = null;
    requiredFields.forEach(field => {
      if (!field.value.trim()) {
        field.classList.add('is-invalid');
        if (!firstInvalid) firstInvalid = field;
      } else {
        field.classList.remove('is-invalid');
      }
    });
    if (firstInvalid) {
      e.preventDefault();
      firstInvalid.focus();
      firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  });

  // Clear invalid state on input
  form.querySelectorAll('.form-control, .form-select').forEach(field => {
    field.addEventListener('input', () => field.classList.remove('is-invalid'));
    field.addEventListener('change', () => field.classList.remove('is-invalid'));
  });
});

// ── SESSION TIMEOUT WARNING ────────────────────────────
// Warn user 2 minutes before 120-minute session expires
(function sessionWarning() {
  const SESSION_MINUTES = 120;
  const WARN_BEFORE     = 2;
  const warnMs = (SESSION_MINUTES - WARN_BEFORE) * 60 * 1000;

  if (warnMs > 0 && document.getElementById('sidebar')) { // only on authenticated pages
    setTimeout(() => {
      const stay = window.confirm(
        'Your session is about to expire in 2 minutes.\n\nClick OK to stay signed in, or Cancel to sign out now.'
      );
      if (!stay) {
        document.querySelector('form[action*="logout"]')?.submit();
      } else {
        // Ping the server to refresh session
        fetch(window.location.href, { method: 'HEAD', credentials: 'same-origin' });
      }
    }, warnMs);
  }
})();
