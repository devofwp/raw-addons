export function initSourceCode(root) {
  root.querySelectorAll('.raw-addons-source-code[data-sc]').forEach((wrap) => {
    if (wrap._scBound) return;
    wrap._scBound = true;

    let cfg = {};
    try { cfg = JSON.parse(wrap.dataset.sc); } catch (_) {}

    const copyText   = cfg.copyText   || 'Copy';
    const copiedText = cfg.copiedText || 'Copied!';

    const btn      = wrap.querySelector('.sc-copy-btn');
    const label    = wrap.querySelector('.sc-copy-label');
    const codeEl   = wrap.querySelector('.sc-pre code');

    if (!btn || !codeEl) return;

    const done = () => {
      if (label) label.textContent = copiedText;
      btn.classList.add('is-copied');
      setTimeout(() => {
        if (label) label.textContent = copyText;
        btn.classList.remove('is-copied');
      }, 2000);
    };

    // navigator.clipboard exists only on HTTPS (and localhost); plain-HTTP
    // sites fall back to the older selection-based copy.
    const legacyCopy = (text) => {
      const ta = document.createElement('textarea');
      ta.value = text;
      ta.setAttribute('readonly', '');
      ta.style.position = 'fixed';
      ta.style.top = '-1000px';
      document.body.appendChild(ta);
      ta.select();
      let ok = false;
      try { ok = document.execCommand('copy'); } catch (_) {}
      ta.remove();
      return ok;
    };

    btn.addEventListener('click', () => {
      const text = codeEl.textContent || '';

      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(done, () => { if (legacyCopy(text)) done(); });
      } else if (legacyCopy(text)) {
        done();
      }
    });
  });
}
