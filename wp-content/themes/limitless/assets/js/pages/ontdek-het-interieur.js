/* Ontdek het interieur — hotspots in the room, version switch, deep links from Home */
(() => {
  'use strict';

  const stage = document.querySelector('[data-od]');
  if (!stage) return;

  const isMobile = window.matchMedia('(max-width: 767px)');
  const spots = Array.from(stage.querySelectorAll('.od-spot'));
  const pins = spots.map((s) => s.querySelector('.od-pin'));
  const cards = Array.from(document.querySelectorAll('.od-card[data-spot]'));
  const DEFAULT_SPOT = '2'; // the design opens "02 Kastenwand"
  const EDGE = 16; // keep popovers this far inside the photo
  let openSpot = null;

  const popOf = (pin) => document.getElementById(pin.getAttribute('aria-controls'));

  // Keep the open popover inside the photo: flip to the left of the pin and nudge it up or down.
  const place = (spot) => {
    const pop = spot.querySelector('.od-pop');
    pop.classList.remove('is-left');
    pop.style.removeProperty('--dy');
    if (isMobile.matches) return; // bottom sheet, placed by CSS
    const s = stage.getBoundingClientRect();
    let r = pop.getBoundingClientRect();
    if (r.right > s.right - EDGE) {
      pop.classList.add('is-left');
      r = pop.getBoundingClientRect();
    }
    const pinY = spot.getBoundingClientRect().top - s.top;
    let dy = 0;
    if (r.bottom > s.bottom - EDGE) dy = (s.bottom - EDGE) - r.bottom;
    if (pinY + dy < EDGE) dy = EDGE - pinY;
    pop.style.setProperty('--dy', `${Math.round(dy)}px`);
  };

  const sync = (n) => {
    cards.forEach((c) => c.classList.toggle('is-on', c.dataset.spot === n));
  };

  const close = (focusPin) => {
    if (!openSpot) return;
    const spot = spots.find((s) => s.querySelector('.od-pin').dataset.spot === openSpot);
    const pin = spot.querySelector('.od-pin');
    pin.setAttribute('aria-expanded', 'false');
    popOf(pin).hidden = true;
    spot.classList.remove('is-open');
    openSpot = null;
    sync(null);
    if (focusPin) pin.focus();
  };

  const open = (n) => {
    if (openSpot === n) return;
    close(false);
    const i = pins.findIndex((p) => p.dataset.spot === n);
    if (i < 0) return;
    const pin = pins[i];
    pin.setAttribute('aria-expanded', 'true');
    popOf(pin).hidden = false;
    spots[i].classList.add('is-open');
    openSpot = n;
    place(spots[i]);
    sync(n);
  };

  pins.forEach((pin) => pin.addEventListener('click', () => {
    if (pin.getAttribute('aria-expanded') === 'true') close(false);
    else open(pin.dataset.spot);
  }));
  stage.querySelectorAll('[data-od-close]').forEach((b) => b.addEventListener('click', () => close(true)));

  // Escape closes the popover and returns focus to its pin
  stage.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && openSpot) { e.preventDefault(); close(true); }
  });
  // A click on the photo itself (not a pin or popover) closes it
  stage.addEventListener('click', (e) => {
    if (openSpot && !e.target.closest('.od-spot')) close(false);
  });

  // Hovering or focusing a card points out its spot in the room
  cards.forEach((card) => {
    const spot = spots.find((s) => s.querySelector('.od-pin').dataset.spot === card.dataset.spot);
    if (!spot) return;
    const on = () => spot.classList.add('is-hint');
    const off = () => spot.classList.remove('is-hint');
    card.addEventListener('mouseenter', on);
    card.addEventListener('mouseleave', off);
    card.addEventListener('focusin', on);
    card.addEventListener('focusout', off);
  });

  // Re-place on resize / breakpoint change
  let rt;
  const replace = () => {
    const spot = spots.find((s) => s.classList.contains('is-open'));
    if (spot) place(spot);
  };
  window.addEventListener('resize', () => { clearTimeout(rt); rt = setTimeout(replace, 120); });
  isMobile.addEventListener('change', replace);

  /* ---------- Deep links from Home: #zithoek, #eettafel, #keuken ---------- */
  const spotForHash = () => {
    const id = decodeURIComponent(location.hash.slice(1));
    if (!id) return null;
    const anchor = document.getElementById(id);
    return anchor && anchor.classList.contains('od-anchor') ? anchor.dataset.spot : null;
  };
  window.addEventListener('hashchange', () => {
    const n = spotForHash();
    if (n) open(n);
  });
  const initial = spotForHash();
  open(initial || DEFAULT_SPOT);
  // Make sure a deep link lands on the room, even if the browser skipped its own jump to the fragment
  if (initial) {
    window.addEventListener('load', () => {
      const anchor = document.getElementById(decodeURIComponent(location.hash.slice(1)));
      if (!anchor || window.scrollY > 0) return;
      anchor.scrollIntoView({ block: 'start', behavior: 'instant' });
    }, { once: true });
  }

  /* ---------- Uitvoering 1 / 2 ---------- */
  const sw = document.querySelector('[data-od-switch]');
  const img = stage.querySelector('[data-od-img]');
  const status = stage.querySelector('[data-od-status]');
  if (sw && img) {
    const btns = Array.from(sw.querySelectorAll('[data-version]'));
    btns.forEach((b) => b.addEventListener('click', () => {
      if (b.getAttribute('aria-pressed') === 'true') return;
      btns.forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
      const v = b.dataset.version;
      // TODO: each version gets its own render (and possibly its own prices per spot).
      const src = img.getAttribute(`data-src-${v}`);
      if (src && img.getAttribute('src') !== src) {
        img.classList.add('is-swapping');
        img.addEventListener('load', () => img.classList.remove('is-swapping'), { once: true });
        img.src = src;
      } else {
        img.classList.add('is-swapping');
        setTimeout(() => img.classList.remove('is-swapping'), 250);
      }
      if (status) status.textContent = `Uitvoering ${v} getoond`;
    }));
  }
})();
