/* Showroom en contact: visit form, today in the opening hours, gallery strip, map zoom */
(() => {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  /* ---------- Opening hours: mark today (Dutch time) ---------- */
  const hours = $('[data-hours]');
  if (hours) {
    let day = new Date().getDay();
    try {
      const name = new Intl.DateTimeFormat('en-US', { weekday: 'short', timeZone: 'Europe/Amsterdam' }).format(new Date());
      const i = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].indexOf(name);
      if (i > -1) day = i;
    } catch (err) { /* keep the local day */ }
    const row = $(`[data-day="${day}"]`, hours);
    if (row) {
      const tag = document.createElement('span');
      tag.className = 'hours__today';
      tag.textContent = 'Vandaag';
      row.classList.add('is-today');
      $('dt', row).append(' ', tag);
    }
  }

  /* ---------- Gallery ----------
     From 768px wide (and without reduced motion) the strip is pinned and moves sideways
     while the page scrolls down. Otherwise it is a normal swipeable strip.
     Buttons, arrow keys and mouse drag work in both modes. */
  const gal = $('[data-galw]');
  if (gal) {
    const pin = $('.galw__pin', gal);
    const track = $('[data-galw-track]', gal);
    const items = $$('li', track);
    const prev = $('[data-galw-prev]', gal);
    const next = $('[data-galw-next]', gal);
    const bar = $('.galw__progress span', gal);
    const current = $('[data-galw-current]', gal);
    const pinMq = window.matchMedia('(min-width: 768px) and (prefers-reduced-motion: no-preference)');
    let pinned = false;
    let max = 0;
    let pinTop = 0;

    const pad = (n) => String(n).padStart(2, '0');
    const clamp = (v) => Math.max(0, Math.min(max, v));
    // Scroll position per photo. Photos that can never reach the left edge share the
    // last stretch evenly, so the counter and the buttons still step through every photo.
    const positions = () => {
      const base = items[0].offsetLeft;
      const raw = items.map((li) => li.offsetLeft - base);
      const k = raw.findIndex((p) => p >= max);
      if (k < 0) return raw;
      const last = k > 0 ? raw[k - 1] : 0;
      const n = raw.length - k;
      return raw.map((p, i) => (i < k ? p : last + ((max - last) * (i - k + 1)) / n));
    };

    const update = () => {
      const x = track.scrollLeft;
      let idx = 0;
      positions().forEach((p, i) => { if (p <= x + 4) idx = i; });
      current.textContent = pad(idx + 1);
      const sw = track.scrollWidth || 1;
      bar.style.width = `${Math.min(100, (track.clientWidth / sw) * 100)}%`;
      bar.style.left = `${(x / sw) * 100}%`;
      prev.disabled = x <= 2;
      next.disabled = x >= max - 2;
    };

    // Pinned: the horizontal position follows the vertical scroll position.
    const sync = () => {
      if (!pinned) return;
      track.scrollLeft = clamp(pinTop - gal.getBoundingClientRect().top);
      update();
    };

    const layout = () => {
      // If the reader is below the gallery (e.g. opened #route or #bericht), keep what they
      // see in place while the gallery changes height.
      const before = gal.getBoundingClientRect().bottom;
      pinned = pinMq.matches;
      gal.classList.toggle('is-pinned', pinned);
      gal.style.height = '';
      pin.style.top = '';
      max = Math.max(0, track.scrollWidth - track.clientWidth);
      if (pinned) {
        const h = pin.offsetHeight;
        pinTop = Math.min(0, window.innerHeight - h);
        pin.style.top = `${pinTop}px`;
        gal.style.height = `${h + max}px`;
        sync();
      }
      const after = gal.getBoundingClientRect().bottom;
      if (before <= 0 && Math.abs(after - before) > 1) window.scrollBy({ top: after - before, behavior: 'instant' });
      update();
    };

    const goTo = (target, smooth = true) => {
      const t = clamp(target);
      if (pinned) {
        const top = gal.getBoundingClientRect().top + window.scrollY - pinTop + t;
        window.scrollTo({ top, behavior: smooth && !reduceMotion.matches ? 'smooth' : 'instant' });
      } else {
        track.scrollTo({ left: t, behavior: smooth && !reduceMotion.matches ? 'smooth' : 'auto' });
      }
    };
    const step = (dir) => {
      const x = track.scrollLeft;
      const pos = positions();
      const t = dir > 0 ? pos.find((p) => p > x + 4) : pos.slice().reverse().find((p) => p < x - 4);
      goTo(t === undefined ? (dir > 0 ? max : 0) : t);
    };

    prev.addEventListener('click', () => step(-1));
    next.addEventListener('click', () => step(1));
    track.addEventListener('keydown', (e) => {
      const keys = { ArrowRight: () => step(1), ArrowLeft: () => step(-1), Home: () => goTo(0), End: () => goTo(max) };
      if (!keys[e.key]) return;
      e.preventDefault();
      keys[e.key]();
    });

    // Sideways trackpad gestures move the page while pinned.
    track.addEventListener('wheel', (e) => {
      if (!pinned || Math.abs(e.deltaX) <= Math.abs(e.deltaY)) return;
      e.preventDefault();
      window.scrollBy({ top: e.deltaX, behavior: 'instant' });
    }, { passive: false });

    // Drag with the mouse (touch uses native scrolling).
    let drag = null;
    track.addEventListener('pointerdown', (e) => {
      if (e.pointerType !== 'mouse' || e.button !== 0) return;
      drag = { x: e.clientX, left: track.scrollLeft, y: window.scrollY };
      track.setPointerCapture(e.pointerId);
      track.classList.add('is-dragging');
    });
    track.addEventListener('pointermove', (e) => {
      if (!drag) return;
      const dx = e.clientX - drag.x;
      if (pinned) window.scrollTo({ top: drag.y - dx, behavior: 'instant' });
      else track.scrollLeft = drag.left - dx;
    });
    const endDrag = () => {
      if (!drag) return;
      drag = null;
      track.classList.remove('is-dragging');
    };
    track.addEventListener('pointerup', endDrag);
    track.addEventListener('pointercancel', endDrag);

    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('scroll', sync, { passive: true });
    window.addEventListener('resize', layout);
    window.addEventListener('load', layout);
    if (pinMq.addEventListener) pinMq.addEventListener('change', layout);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(layout);
    layout();
  }

  /* ---------- Map zoom (scales around the showroom pin) ---------- */
  const zoom = $('[data-wg-zoom]');
  if (zoom) {
    const levels = [1, 1.4, 1.8];
    const zin = $('[data-wg-in]');
    const zout = $('[data-wg-out]');
    let z = 0;
    const apply = () => {
      zoom.style.transform = z ? `scale(${levels[z]})` : '';
      zin.disabled = z === levels.length - 1;
      zout.disabled = z === 0;
    };
    zin.addEventListener('click', () => { z = Math.min(levels.length - 1, z + 1); apply(); });
    zout.addEventListener('click', () => { z = Math.max(0, z - 1); apply(); });
  }
})();
