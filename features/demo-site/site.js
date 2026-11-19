/* Raw Addons demo site: Copy buttons, widget index filter, small niceties. */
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

	/* ---------- copy ---------- */
	let payloads = null;
	function getPayload(id) {
		if (!payloads) {
			const node = document.getElementById('rd-copy-data');
			try {
				payloads = node ? JSON.parse(node.textContent) : {};
			} catch (e) {
				payloads = {};
			}
		}
		return payloads[id];
	}

	// execCommand fallback: navigator.clipboard is missing on plain-http sites.
	function legacyCopy(text) {
		const ta = document.createElement('textarea');
		ta.value = text;
		ta.setAttribute('readonly', '');
		ta.style.cssText = 'position:fixed;top:-1000px;opacity:0';
		document.body.appendChild(ta);
		ta.select();
		let ok = false;
		try {
			ok = document.execCommand('copy');
		} catch (e) {
			ok = false;
		}
		ta.remove();
		return ok;
	}

	async function copyText(text) {
		if (navigator.clipboard && window.isSecureContext) {
			try {
				await navigator.clipboard.writeText(text);
				return true;
			} catch (e) {
				/* fall through */
			}
		}
		return legacyCopy(text);
	}

	document.addEventListener('click', async (ev) => {
		const btn = ev.target.closest('[data-rd-copy]');
		if (!btn) {
			return;
		}
		ev.preventDefault();
		const payload = getPayload(btn.getAttribute('data-rd-copy'));
		if (!payload) {
			toast('<b>Nothing to copy here.</b> Reload the page and try again.', false);
			return;
		}
		const ok = await copyText(JSON.stringify(payload));
		if (ok) {
			btn.classList.add('is-copied');
			btn.querySelector('span').textContent = 'Copied';
			setTimeout(() => {
				btn.classList.remove('is-copied');
				btn.querySelector('span').textContent = 'Copy';
			}, 2500);
			toast('<i class="lucide-circle-check" aria-hidden="true"></i><div><b>Copied to your clipboard.</b><br>In your Elementor editor, right-click and choose <b>Raw Addons Live Paste</b>.</div>', true);
		} else {
			toast('<b>Your browser blocked the clipboard.</b> Allow clipboard access and try again.', false);
		}
	});

	/* ---------- widget index: search, category and plan filters ---------- */
	const search = document.querySelector('[data-rd-search]');
	const index = document.querySelector('.rd-index');
	if (index) {
		let cat = 'all';
		let tier = 'all';
		const apply = () => {
			const q = (search ? search.value : '').trim().toLowerCase();
			let shown = 0;
			index.querySelectorAll('.rd-group').forEach((group) => {
				let inGroup = 0;
				const groupOn = 'all' === cat || group.dataset.group === cat;
				group.querySelectorAll('.rd-wcard').forEach((card) => {
					const on = groupOn && ('all' === tier || card.dataset.tier === tier) && (!q || card.dataset.name.includes(q));
					card.hidden = !on;
					inGroup += on ? 1 : 0;
				});
				group.hidden = 0 === inGroup;
				shown += inGroup;
			});
			const empty = index.querySelector('.rd-empty');
			if (empty) {
				empty.hidden = shown > 0;
			}
		};
		document.querySelectorAll('[data-rd-filter]').forEach((b) =>
			b.addEventListener('click', () => {
				cat = b.dataset.rdFilter;
				document.querySelectorAll('[data-rd-filter]').forEach((x) => x.classList.toggle('is-active', x === b));
				history.replaceState(null, '', 'all' === cat ? location.pathname : '#' + cat);
				apply();
			})
		);
		document.querySelectorAll('[data-rd-tier]').forEach((b) =>
			b.addEventListener('click', () => {
				tier = b.dataset.rdTier;
				document.querySelectorAll('[data-rd-tier]').forEach((x) => x.classList.toggle('is-active', x === b));
				apply();
			})
		);
		if (search) {
			search.addEventListener('input', apply);
		}
		// /widgets/#slider opens on that group.
		const hash = location.hash.slice(1);
		const chip = hash && document.querySelector('[data-rd-filter="' + CSS.escape(hash) + '"]');
		if (chip) {
			chip.click();
		}
	}

	// "/" focuses the widget search.
	document.addEventListener('keydown', (e) => {
		if ('/' === e.key && search && !/input|textarea|select/i.test(document.activeElement.tagName)) {
			e.preventDefault();
			search.focus();
		}
	});

	/* ---------- header: mobile menu ---------- */
	document.addEventListener('click', (e) => {
		const b = e.target.closest('[data-rd-burger]');
		if (b) {
			const open = document.body.classList.toggle('rd-menu-open');
			b.setAttribute('aria-expanded', open ? 'true' : 'false');
		} else if (document.body.classList.contains('rd-menu-open') && !e.target.closest('.rd-nav-wrap')) {
			document.body.classList.remove('rd-menu-open');
		}
	});

	/* ---------- header: shadow once scrolled ---------- */
	const header = document.querySelector('.rd-header');
	if (header) {
		const onScroll = () => document.body.classList.toggle('rd-scrolled', window.scrollY > 8);
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	/* ---------- style nav: mark the style in view ---------- */
	const nav = document.querySelector('.rd-stylenav');
	if (nav && 'IntersectionObserver' in window) {
		const links = new Map();
		nav.querySelectorAll('a').forEach((a) => links.set(a.getAttribute('href').slice(1), a));
		const io = new IntersectionObserver(
			(entries) => {
				entries.forEach((en) => {
					if (en.isIntersecting && links.has(en.target.id)) {
						links.forEach((a) => a.classList.remove('is-active'));
						const a = links.get(en.target.id);
						a.classList.add('is-active');
						nav.scrollTo({ left: a.offsetLeft - (nav.clientWidth - a.offsetWidth) / 2, behavior: 'smooth' });
					}
				});
			},
			{ rootMargin: '-45% 0px -50% 0px' }
		);
		links.forEach((a, id) => {
			const t = document.getElementById(id);
			if (t) {
				io.observe(t);
			}
		});
	}
})();
