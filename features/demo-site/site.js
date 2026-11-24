/* Raw Addons demo site: the toast after a Copy, and the header shadow once scrolled.
   Copying, the widget index filter and the style nav are the widgets' own scripts
   (Panel Header, Icon Card Grid, Anchor Nav). */
(function () {
	'use strict';

	/* ---------- toast ---------- */
	let toastTimer;
	function toast(html, ok) {
		let el = document.querySelector('.rd-toast');
		if (!el) {
			el = document.createElement('div');
			el.className = 'rd-toast';
			el.setAttribute('role', 'status');
			el.setAttribute('aria-live', 'polite');
			document.body.appendChild(el);
		}
		el.innerHTML = html;
		el.classList.toggle('is-error', !ok);
		el.classList.add('is-on');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(() => el.classList.remove('is-on'), ok ? 6000 : 4000);
	}

	// Panel Header's Copy action reports here.
	document.addEventListener('raw-addons:copied', (ev) => {
		const d = ev.detail || {};
		if (d.ok) {
			toast('<i class="lucide-circle-check" aria-hidden="true"></i><div><b>Copied to your clipboard.</b><br>In your Elementor editor, right-click and choose <b>Raw Addons Live Paste</b>.</div>', true);
		} else if (d.empty) {
			toast('<b>Nothing to copy here.</b> Reload the page and try again.', false);
		} else {
			toast('<b>Your browser blocked the clipboard.</b> Allow clipboard access and try again.', false);
		}
	});

	/* ---------- header: shadow once scrolled ---------- */
	const onScroll = () => document.body.classList.toggle('rd-scrolled', window.scrollY > 8);
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();
})();
