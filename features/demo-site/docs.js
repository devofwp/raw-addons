/* Raw Addons docs: sidebar filter + mobile toggle, "On this page" highlight, docs-home search. */
(function () {
	'use strict';

	// Sidebar filter
	var nav = document.querySelector('.rd-dnav');
	if (nav) {
		var toggle = nav.querySelector('.rd-dnav-toggle');
		if (toggle) {
			toggle.addEventListener('click', function () {
				var open = nav.classList.toggle('is-open');
				toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		}
		var input = nav.querySelector('[data-rd-dfilter]');
		var groups = Array.prototype.slice.call(nav.querySelectorAll('.rd-dnav-group'));
		var empty = nav.querySelector('.rd-dnav-empty');
		var initial = groups.map(function (g) { return g.open; });
		if (input) {
			input.addEventListener('input', function () {
				var q = input.value.trim().toLowerCase();
				var any = false;
				groups.forEach(function (g, i) {
					var hits = 0;
					g.querySelectorAll('li').forEach(function (li) {
						var a = li.querySelector('a');
						var show = !q || (a.getAttribute('data-rd-dname') || '').indexOf(q) !== -1;
						li.hidden = !show;
						if (show) hits++;
					});
					g.hidden = !hits;
					g.open = q ? hits > 0 : initial[i];
					if (hits) any = true;
				});
				if (empty) empty.hidden = any;
			});
		}
		var current = nav.querySelector('a.is-current');
		if (current && current.scrollIntoView && window.innerWidth > 900) {
			var box = nav.getBoundingClientRect();
			var r = current.getBoundingClientRect();
			if (r.bottom > box.bottom - 40) nav.scrollTop += r.top - box.top - box.height / 3;
		}
	}

	// "On this page": highlight the section in view
	var toc = document.querySelectorAll('.rd-dtoc a');
	if (toc.length && 'IntersectionObserver' in window) {
		var links = {};
		var targets = [];
		toc.forEach(function (a) {
			var id = decodeURIComponent(a.getAttribute('href').slice(1));
			var el = document.getElementById(id);
			if (el) { links[id] = a; targets.push(el); }
		});
		var visible = {};
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) { visible[e.target.id] = e.isIntersecting; });
			var first = null;
			for (var i = 0; i < targets.length; i++) {
				if (visible[targets[i].id]) { first = targets[i].id; break; }
			}
			if (!first) return;
			toc.forEach(function (a) { a.classList.remove('is-active'); });
			links[first].classList.add('is-active');
		}, { rootMargin: '-90px 0px -60% 0px' });
		targets.forEach(function (t) { io.observe(t); });
	}

	// Docs home search
	var search = document.querySelector('[data-rd-dsearch]');
	var dataEl = document.getElementById('rd-dsearch-data');
	if (search && dataEl) {
		var data = [];
		try { data = JSON.parse(dataEl.textContent); } catch (e) {}
		var list = document.querySelector('.rd-dhome-results');
		var active = -1;
		var esc = function (s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };
		var render = function () {
			var q = search.value.trim().toLowerCase();
			active = -1;
			if (!q) { list.hidden = true; return; }
			var hits = data.filter(function (d) { return (d.t + ' ' + d.d + ' ' + d.c).toLowerCase().indexOf(q) !== -1; })
				.sort(function (a, b) { return (b.t.toLowerCase().indexOf(q) === 0) - (a.t.toLowerCase().indexOf(q) === 0); })
				.slice(0, 8);
			list.innerHTML = hits.length
				? hits.map(function (d) { return '<li><a href="' + esc(d.u) + '"><b>' + esc(d.t) + '</b>' + (d.p ? '<span class="rd-dpro">Pro</span>' : '') + '<small>' + esc(d.c) + ' · ' + esc(d.d) + '</small></a></li>'; }).join('')
				: '<li class="is-empty">No widget matches that search.</li>';
			list.hidden = false;
		};
		search.addEventListener('input', render);
		search.addEventListener('keydown', function (e) {
			var items = list.querySelectorAll('a');
			if (!items.length) return;
			if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
				e.preventDefault();
				active = (active + (e.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length;
				items.forEach(function (a, i) { a.classList.toggle('is-active', i === active); });
			} else if (e.key === 'Enter') {
				var a = items[Math.max(active, 0)];
				if (a) window.location.href = a.href;
			}
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === '/' && document.activeElement !== search && !/input|textarea/i.test(document.activeElement.tagName)) {
				e.preventDefault();
				search.focus();
			}
		});
		document.addEventListener('click', function (e) { if (!e.target.closest('.rd-dhome-search')) list.hidden = true; });
	}
})();
