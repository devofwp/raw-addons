export function initAgeGate(root) {
  root.querySelectorAll('.raw-addons-age-gate[data-ag]').forEach((wrap) => {
    if (wrap._agBound) return;
    wrap._agBound = true;

    let cfg = {};
    try { cfg = JSON.parse(wrap.dataset.ag); } catch (_) {}

    const { minAge = 18, useDob = false, remember = 'session', redirectUrl = '', widgetId = '' } = cfg;

    const storageKey = 'raw_ag_verified_' + widgetId;

    const overlay    = wrap.querySelector('.ag-overlay');
    const enterBtn   = wrap.querySelector('.ag-enter-btn');
    const exitBtn    = wrap.querySelector('.ag-exit-btn');
    const dobError   = wrap.querySelector('.ag-dob-error');
    const dobMonth   = wrap.querySelector('.ag-dob-month');
    const dobDay     = wrap.querySelector('.ag-dob-day');
    const dobYear    = wrap.querySelector('.ag-dob-year');

    if (!overlay) return;

    const grant = () => {
      overlay.setAttribute('hidden', '');
      if (remember === 'session') {
        try { sessionStorage.setItem(storageKey, '1'); } catch (_) {}
      } else if (remember === 'local') {
        try {
          const expires = Date.now() + 30 * 24 * 60 * 60 * 1000;
          localStorage.setItem(storageKey, JSON.stringify({ v: 1, e: expires }));
        } catch (_) {}
      }
    };

    const deny = () => {
      if (redirectUrl) {
        window.location.href = redirectUrl;
      }
    };

    // Check if already verified
    let isVerified = false;
    if (remember === 'session') {
      isVerified = !!sessionStorage.getItem(storageKey);
    } else if (remember === 'local') {
      try {
        const stored = JSON.parse(localStorage.getItem(storageKey) || 'null');
        isVerified = stored && stored.e > Date.now();
      } catch (_) {}
    }

    if (isVerified) {
      overlay.setAttribute('hidden', '');
      return;
    }

    // Show overlay
    overlay.removeAttribute('hidden');

    const validateDob = () => {
      if (!dobMonth || !dobDay || !dobYear) return true;
      const m = parseInt(dobMonth.value, 10);
      const d = parseInt(dobDay.value, 10);
      const y = parseInt(dobYear.value, 10);
      if (!m || !d || !y || y < 1900) return false;
      const dob  = new Date(y, m - 1, d);
      const now  = new Date();
      let age = now.getFullYear() - dob.getFullYear();
      const mo = now.getMonth() - dob.getMonth();
      if (mo < 0 || (mo === 0 && now.getDate() < dob.getDate())) age--;
      return age >= minAge;
    };

    if (enterBtn) {
      enterBtn.addEventListener('click', () => {
        if (useDob) {
          if (!validateDob()) {
            if (dobError) dobError.removeAttribute('hidden');
            return;
          }
        }
        if (dobError) dobError.setAttribute('hidden', '');
        grant();
      });
    }

    if (exitBtn) {
      exitBtn.addEventListener('click', deny);
    }

    // Trap focus inside overlay
    overlay.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') deny();
    });

    // Auto-focus first interactive element
    const firstFocusable = overlay.querySelector('button, input, [tabindex="0"]');
    if (firstFocusable) firstFocusable.focus();
  });
}
