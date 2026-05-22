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

    btn.addEventListener('click', () => {
      const text = codeEl.textContent || '';
      if (!navigator.clipboard) return;

      navigator.clipboard.writeText(text).then(() => {
        if (label) label.textContent = copiedText;
        btn.classList.add('is-copied');
        setTimeout(() => {
          if (label) label.textContent = copyText;
          btn.classList.remove('is-copied');
        }, 2000);
      });
    });
  });
}
