export function initTableOfContent(root) {
  root.querySelectorAll('.raw-addons-toc[data-toc]').forEach((toc) => {
    if (toc._tocBound) return;
    toc._tocBound = true;

    let cfg = {};
    try { cfg = JSON.parse(toc.dataset.toc); } catch (_) {}

    const selectors       = cfg.selectors || ['h2', 'h3'];
    const showNumbers     = cfg.showNumbers || false;
    const highlightActive = cfg.highlightActive !== false;
    const scrollOffset    = cfg.scrollOffset || 80;
    const collapsible     = toc.classList.contains('toc-collapsible');

    const list    = toc.querySelector('.toc-list');
    const listWrap= toc.querySelector('.toc-list-wrap');
    const toggle  = toc.querySelector('.toc-toggle');

    if (!list) return;

    // Scan the document (outside this widget) for matching headings
    const pageContent = document.body;
    const selectorStr = selectors.join(',');
    const headings    = Array.from(pageContent.querySelectorAll(selectorStr))
      .filter((h) => !toc.contains(h));

    if (!headings.length) {
      toc.style.display = 'none';
      return;
    }

    // Give each heading an anchor id if missing
    headings.forEach((h, i) => {
      if (!h.id) {
        h.id = 'toc-heading-' + i + '-' + Math.random().toString(36).slice(2, 7);
      }
    });

    // Build nested list based on tag level
    const minLevel = Math.min(...headings.map((h) => parseInt(h.tagName[1], 10)));
    const fragment = document.createDocumentFragment();
    const stack    = [{ el: list, level: minLevel - 1 }];

    headings.forEach((h, i) => {
      const level  = parseInt(h.tagName[1], 10);
      const top    = stack[stack.length - 1];

      // Pop stack when going to a shallower level
      while (stack.length > 1 && stack[stack.length - 1].level >= level) {
        stack.pop();
      }

      const parentList = stack[stack.length - 1].el;

      const li = document.createElement('li');
      const a  = document.createElement('a');
      a.href     = '#' + h.id;
      a.textContent = (showNumbers ? (i + 1) + '. ' : '') + h.textContent.trim();

      a.addEventListener('click', (e) => {
        e.preventDefault();
        const target = document.getElementById(h.id);
        if (!target) return;
        const top = target.getBoundingClientRect().top + window.scrollY - scrollOffset;
        window.scrollTo({ top, behavior: 'smooth' });
      });

      li.appendChild(a);

      // Create a sub-list placeholder for children
      const subList = document.createElement('ol');
      li.appendChild(subList);
      parentList.appendChild(li);

      stack.push({ el: subList, level });
    });

    // Remove empty sub-lists
    list.querySelectorAll('ol:empty').forEach((el) => el.remove());

    // Highlight active section on scroll
    if (highlightActive) {
      const allLinks = Array.from(list.querySelectorAll('a'));

      const onScroll = () => {
        let activeId = null;
        headings.forEach((h) => {
          if (h.getBoundingClientRect().top <= scrollOffset + 10) {
            activeId = h.id;
          }
        });
        allLinks.forEach((a) => {
          const li = a.parentElement;
          if (a.getAttribute('href') === '#' + activeId) {
            li.classList.add('is-active');
          } else {
            li.classList.remove('is-active');
          }
        });
      };

      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    }

    // Collapsible toggle
    if (collapsible && toggle && listWrap) {
      toggle.addEventListener('click', () => {
        const expanded = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', String(!expanded));
        if (expanded) {
          listWrap.setAttribute('hidden', '');
          toc.classList.add('toc-collapsed');
        } else {
          listWrap.removeAttribute('hidden');
          toc.classList.remove('toc-collapsed');
        }
      });
    }
  });
}
