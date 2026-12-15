/* Project pages (case studies): before/after compare and the gallery room filter. */
(() => {
  /* ---------- Voor en na: an invisible range input drives the split ---------- */
  document.querySelectorAll('[data-compare]').forEach((box) => {
    const range = box.querySelector('input[type="range"]');
    const btns = box.parentElement.querySelectorAll('[data-compare-to]');
    if (!range) return;

    const set = (value) => {
      const v = Math.max(0, Math.min(100, Number(value)));
      box.style.setProperty('--pos', v + '%');
      range.setAttribute('aria-valuetext', `${v}% voor, ${100 - v}% na`);
      btns.forEach((b) => b.setAttribute('aria-pressed', String(Number(b.dataset.compareTo) === v)));
    };

    range.addEventListener('input', () => {
      box.classList.remove('is-anim');
      set(range.value);
    });
    let animTimer;
    btns.forEach((b) => b.addEventListener('click', () => {
      box.classList.add('is-anim');
      range.value = b.dataset.compareTo;
      set(range.value);
      clearTimeout(animTimer);
      animTimer = setTimeout(() => box.classList.remove('is-anim'), 600);
    }));
    set(range.value);
  });

  /* ---------- Gallery: filter photos by room ---------- */
  document.querySelectorAll('[data-filter-gallery]').forEach((root) => {
    const btns = root.querySelectorAll('[data-filter]');
    const grid = root.querySelector('.gal__grid');
    const items = grid ? grid.querySelectorAll('[data-cat]') : [];
    const status = root.querySelector('[data-filter-status]');
    if (!grid) return;

    btns.forEach((btn) => btn.addEventListener('click', () => {
      const f = btn.dataset.filter;
      let shown = 0;
      items.forEach((item) => {
        const match = f === 'all' || item.dataset.cat.split(' ').includes(f);
        item.hidden = !match;
        if (match) shown += 1;
      });
      grid.classList.toggle('is-filtered', f !== 'all');
      btns.forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
      grid.scrollLeft = 0;
      if (status) status.textContent = `${shown} ${shown === 1 ? 'foto' : 'foto’s'}: ${btn.textContent.trim()}`;
      syncFocusable();
    }));

    /* On mobile the grid becomes a horizontal scroller: make it reachable by keyboard only then. */
    const syncFocusable = () => {
      if (grid.scrollWidth > grid.clientWidth + 1) grid.setAttribute('tabindex', '0');
      else grid.removeAttribute('tabindex');
    };
    syncFocusable();
    window.addEventListener('resize', syncFocusable, { passive: true });
  });
})();
