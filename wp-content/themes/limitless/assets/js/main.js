/* Limitless Interiors — site interactions (vanilla JS, no dependencies) */
(() => {
  'use strict';

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const isDesktopNav = window.matchMedia('(min-width: 1200px)');
  const isMobile = window.matchMedia('(max-width: 767px)');
  const isProjectScroller = window.matchMedia('(max-width: 1199px)');

  /* ---------- Header: compact position after scrolling past the topbar ---------- */
  const header = $('#siteHeader');
  if (header) {
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 40);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ---------- Diensten dropdown (desktop) ---------- */
  const ddToggle = $('[data-dd-toggle]');
  const dd = $('[data-dd]');
  if (ddToggle && dd) {
    let closeTimer;
    let hoverOpened = false;
    const setOpen = (open) => {
      clearTimeout(closeTimer);
      if (!open) hoverOpened = false;
      dd.classList.toggle('is-open', open);
      ddToggle.setAttribute('aria-expanded', String(open));
    };
    const isOpen = () => dd.classList.contains('is-open');

    // A click right after hover-opening keeps it open instead of toggling it shut
    ddToggle.addEventListener('click', () => {
      if (hoverOpened) { hoverOpened = false; setOpen(true); } else setOpen(!isOpen());
    });

    // Hover intent for mouse / pen only (touch uses the click)
    [ddToggle, dd].forEach((el) => {
      el.addEventListener('pointerenter', (e) => {
        if (e.pointerType === 'touch') return;
        if (!isOpen()) hoverOpened = true;
        setOpen(true);
      });
      el.addEventListener('pointerleave', (e) => {
        if (e.pointerType === 'touch') return;
        closeTimer = setTimeout(() => setOpen(false), 220);
      });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && isOpen()) { setOpen(false); ddToggle.focus(); }
    });
    document.addEventListener('click', (e) => {
      if (isOpen() && !dd.contains(e.target) && !ddToggle.contains(e.target)) setOpen(false);
    });
    header.addEventListener('focusout', (e) => {
      if (isOpen() && !header.contains(e.relatedTarget)) setOpen(false);
    });

    // Preview column follows the hovered / focused service
    const items = $$('.dd__item', dd);
    const pTitle = $('[data-dd-title]', dd);
    const pName = $('[data-dd-name]', dd);
    const pText = $('[data-dd-text]', dd);
    const activate = (item) => {
      items.forEach((i) => i.classList.toggle('is-active', i === item));
      pTitle.textContent = item.dataset.title;
      pName.textContent = item.dataset.title;
      pText.textContent = item.dataset.text;
    };
    items.forEach((item) => {
      item.addEventListener('mouseenter', () => activate(item));
      item.addEventListener('focus', () => activate(item));
    });
  }

  /* ---------- Mobile / tablet menu ---------- */
  const menuBtn = $('[data-menu-toggle]');
  const menu = $('[data-menu]');
  if (menuBtn && menu) {
    const setMenu = (open) => {
      menu.classList.toggle('is-open', open);
      header.classList.toggle('is-menu-open', open);
      menuBtn.setAttribute('aria-expanded', String(open));
      menuBtn.setAttribute('aria-label', open ? 'Menu sluiten' : 'Menu openen');
      document.body.classList.toggle('is-locked', open);
      if (open) $('a, button', menu)?.focus({ preventScroll: true });
    };
    menuBtn.addEventListener('click', () => setMenu(!menu.classList.contains('is-open')));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && menu.classList.contains('is-open')) { setMenu(false); menuBtn.focus(); }
    });
    isDesktopNav.addEventListener('change', (e) => { if (e.matches) setMenu(false); });
    // Close when a link inside the menu is followed (same-page anchors)
    $$('a', menu).forEach((a) => a.addEventListener('click', () => setMenu(false)));
    // Callback buttons inside the menu close it first
    $$('[data-callback-open]', menu).forEach((b) => b.addEventListener('click', () => setMenu(false)));

    const subBtn = $('.mmenu__toggle', menu);
    const sub = $('#mmenuSub');
    subBtn?.addEventListener('click', () => {
      const open = subBtn.getAttribute('aria-expanded') !== 'true';
      subBtn.setAttribute('aria-expanded', String(open));
      subBtn.setAttribute('aria-label', open ? 'Diensten inklappen' : 'Diensten uitklappen');
      sub.hidden = !open;
    });
  }

  /* ---------- Marquee bands: repeat items so the -50% loop is seamless ---------- */
  $$('[data-marquee]').forEach((track) => {
    const originals = Array.from(track.children);
    const cloneSet = () => originals.forEach((el) => {
      const c = el.cloneNode(true);
      c.setAttribute('aria-hidden', 'true');
      c.dataset.clone = '';
      $$('a', c).forEach((a) => { a.tabIndex = -1; });
      track.appendChild(c);
    });
    const build = () => {
      $$('[data-clone]', track).forEach((c) => c.remove());
      const setWidth = originals.reduce((w, el) => w + el.getBoundingClientRect().width, 0);
      if (!setWidth) return;
      // One half must cover the viewport; the track holds two identical halves,
      // so translateX(-50%) ends on exactly the frame it started from.
      const perHalf = Math.max(1, Math.ceil((window.innerWidth + 200) / setWidth));
      for (let i = 1; i < perHalf * 2; i++) cloneSet();
    };
    build();
    let rw;
    window.addEventListener('resize', () => { clearTimeout(rw); rw = setTimeout(build, 200); });
    document.fonts?.ready.then(build);
  });

  /* ---------- Service card tabs (Schets / Object / In de ruimte) ---------- */
  $$('[data-tabs]').forEach((card) => {
    const tabs = $$('[role="tab"]', card);
    const panels = tabs.map((t) => document.getElementById(t.getAttribute('aria-controls')));
    panels.forEach((p) => { p.hidden = false; p.setAttribute('aria-hidden', String(!p.classList.contains('is-active'))); });
    const select = (idx, focus) => {
      tabs.forEach((t, i) => {
        const on = i === idx;
        t.setAttribute('aria-selected', String(on));
        t.tabIndex = on ? 0 : -1;
        panels[i].classList.toggle('is-active', on);
        panels[i].setAttribute('aria-hidden', String(!on));
      });
      if (focus) tabs[idx].focus();
    };
    tabs.forEach((t, i) => {
      t.addEventListener('click', () => select(i));
      t.addEventListener('keydown', (e) => {
        const last = tabs.length - 1;
        let n = null;
        if (e.key === 'ArrowRight') n = i === last ? 0 : i + 1;
        if (e.key === 'ArrowLeft') n = i === 0 ? last : i - 1;
        if (e.key === 'Home') n = 0;
        if (e.key === 'End') n = last;
        if (n !== null) { e.preventDefault(); select(n, true); }
      });
    });
  });

  /* ---------- Service list + preview pane ---------- */
  $$('[data-svc]').forEach((wrap) => {
    const items = $$('.svc-item', wrap);
    const activate = (item) => items.forEach((i) => i.classList.toggle('is-active', i === item));
    items.forEach((item) => {
      item.addEventListener('mouseenter', () => { if (!isMobile.matches) activate(item); });
      item.addEventListener('focusin', () => { if (!isMobile.matches) activate(item); });
    });
  });

  /* ---------- Open a card of an accordion when the mouse moves over it ----------
     Cards change width when one opens, so the card under a resting cursor changes
     too. Only real mouse movement counts (not mouseenter), and a new card opens
     once the previous one has finished growing, so the row never flips back and forth. */
  const hoverOpen = (items, open, enabled = () => true, settle = 550) => {
    let ready = 0;
    let timer = 0;
    let target = null;
    items.forEach((el) => {
      el.addEventListener('pointermove', (e) => {
        if (e.pointerType !== 'mouse' || !enabled() || el.classList.contains('is-active') || target === el) return;
        target = el;
        clearTimeout(timer);
        timer = setTimeout(() => {
          if (target !== el) return;
          target = null;
          open(el);
          ready = performance.now() + settle;
        }, Math.max(80, ready - performance.now()));
      });
      el.addEventListener('pointerleave', () => {
        if (target !== el) return;
        target = null;
        clearTimeout(timer);
      });
    });
  };

  /* ---------- Hero material accordion ---------- */
  $$('[data-accordion]').forEach((acc) => {
    const mats = $$('.mat', acc);
    const activate = (m) => mats.forEach((x) => {
      x.classList.toggle('is-active', x === m);
      x.setAttribute('aria-pressed', String(x === m));
    });
    mats.forEach((m) => m.addEventListener('click', () => activate(m)));
    hoverOpen(mats, activate);
  });

  /* ---------- Tour: list rows and floor-plan pins highlight each other ---------- */
  $$('[data-tour]').forEach((tour) => {
    const els = $$('[data-spot]', tour);
    const activate = (n) => els.forEach((el) => el.classList.toggle('is-active', el.dataset.spot === n));
    els.forEach((el) => {
      el.addEventListener('mouseenter', () => activate(el.dataset.spot));
      el.addEventListener('focus', () => activate(el.dataset.spot));
    });
  });

  /* ---------- Projects accordion ---------- */
  $$('[data-projects]').forEach((list) => {
    const cards = $$('.project', list);
    const activate = (card) => {
      cards.forEach((c) => {
        const on = c === card;
        c.classList.toggle('is-active', on);
        $('.project__more', c).toggleAttribute('inert', !on && !isProjectScroller.matches);
      });
    };
    cards.forEach((c) => {
      $('.project__open', c).addEventListener('click', () => {
        activate(c);
        $('.project__more a', c)?.focus({ preventScroll: true });
      });
    });
    // Desktop: a card also opens when the mouse moves over it
    hoverOpen(cards, activate, () => !isProjectScroller.matches, 650);
    const sync = () => activate(cards.find((c) => c.classList.contains('is-active')) || cards[0]);
    sync();
    isProjectScroller.addEventListener('change', sync);
  });

  /* ---------- Generic horizontal carousels (mobile) with arrows + progress ---------- */
  const stepOf = (track) => {
    const kids = Array.from(track.children).filter((k) => k.offsetParent !== null);
    if (kids.length < 2) return track.clientWidth;
    return kids[1].getBoundingClientRect().left - kids[0].getBoundingClientRect().left;
  };
  const scrollBehavior = () => (reduceMotion.matches ? 'auto' : 'smooth');

  $$('[data-carousel]').forEach((track) => {
    const ctrl = $(`[data-carousel-ctrl="${track.dataset.carousel}"]`);
    if (!ctrl) return;
    const prev = $('[data-prev]', ctrl);
    const next = $('[data-next]', ctrl);
    const bar = $('.progress span', ctrl);
    const update = () => {
      const max = track.scrollWidth - track.clientWidth;
      const ratio = track.scrollWidth ? track.clientWidth / track.scrollWidth : 1;
      bar.style.width = `${Math.min(100, ratio * 100)}%`;
      bar.style.left = `${max > 0 ? (track.scrollLeft / track.scrollWidth) * 100 : 0}%`;
      prev.disabled = track.scrollLeft <= 2;
      next.disabled = track.scrollLeft >= max - 2;
    };
    prev.addEventListener('click', () => track.scrollBy({ left: -stepOf(track), behavior: scrollBehavior() }));
    next.addEventListener('click', () => track.scrollBy({ left: stepOf(track), behavior: scrollBehavior() }));
    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
  });

  /* ---------- Reviews carousel with segment indicator ---------- */
  $$('[data-reviews]').forEach((wrap) => {
    const track = $('.reviews__track', wrap);
    const segs = $('.segments', wrap);
    const prev = $('[data-prev]', wrap);
    const next = $('[data-next]', wrap);
    let count = 0;
    const positions = () => {
      const step = stepOf(track);
      const max = track.scrollWidth - track.clientWidth;
      return { step, max, n: step > 0 ? Math.max(1, Math.ceil(max / step - 0.05) + 1) : 1 };
    };
    const update = () => {
      const { step, max, n } = positions();
      if (n !== count) {
        count = n;
        segs.innerHTML = '<span></span>'.repeat(n);
      }
      const idx = max <= 0 ? 0 : Math.min(n - 1, Math.round(track.scrollLeft / step));
      Array.from(segs.children).forEach((s, i) => s.classList.toggle('is-active', i === idx));
      prev.disabled = track.scrollLeft <= 2;
      next.disabled = track.scrollLeft >= max - 2;
    };
    prev.addEventListener('click', () => track.scrollBy({ left: -stepOf(track), behavior: scrollBehavior() }));
    next.addEventListener('click', () => track.scrollBy({ left: stepOf(track), behavior: scrollBehavior() }));
    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();

    // Drag with the mouse (touch and trackpads scroll natively); on release the
    // row settles on the nearest card in the direction of the drag.
    let drag = null;
    track.addEventListener('pointerdown', (e) => {
      if (e.pointerType !== 'mouse' || e.button !== 0 || track.scrollWidth <= track.clientWidth) return;
      drag = { x: e.clientX, left: track.scrollLeft, moved: false };
    });
    track.addEventListener('pointermove', (e) => {
      if (!drag) return;
      const dx = e.clientX - drag.x;
      if (!drag.moved) {
        if (Math.abs(dx) < 4) return;
        drag.moved = true;
        track.setPointerCapture(e.pointerId);
        track.classList.add('is-dragging');
      }
      track.scrollLeft = drag.left - dx;
    });
    const endDrag = (e) => {
      if (!drag) return;
      const { moved, x } = drag;
      drag = null;
      if (!moved) return;
      const dx = e.type === 'pointercancel' ? 0 : e.clientX - x;
      const step = stepOf(track);
      const at = track.scrollLeft / step;
      const idx = dx < -24 ? Math.ceil(at) : dx > 24 ? Math.floor(at) : Math.round(at);
      track.classList.remove('is-dragging');
      track.scrollTo({ left: idx * step, behavior: scrollBehavior() });
    };
    track.addEventListener('pointerup', endDrag);
    track.addEventListener('pointercancel', endDrag);
  });

  /* ---------- "Bel me terug" dialog ---------- */
  const dialog = $('#callback');
  if (dialog && typeof dialog.showModal === 'function') {
    let opener = null;
    $$('[data-callback-open]').forEach((btn) => btn.addEventListener('click', () => {
      opener = btn.closest('[data-menu]') ? menuBtn : btn;
      dialog.showModal();
      $('input', dialog)?.focus();
    }));
    $('[data-callback-close]', dialog).addEventListener('click', () => dialog.close());
    // Click on the backdrop (outside the dialog box) closes it
    dialog.addEventListener('click', (e) => {
      if (e.target !== dialog) return;
      const r = dialog.getBoundingClientRect();
      const inside = e.clientX >= r.left && e.clientX <= r.right && e.clientY >= r.top && e.clientY <= r.bottom;
      if (!inside) dialog.close();
    });
    // Defer so this runs after the browser's own focus restoration
    dialog.addEventListener('close', () => requestAnimationFrame(() => opener?.focus()));

  } else if (dialog) {
    // Very old browsers: fall back to the contact page
    $$('[data-callback-open]').forEach((btn) => btn.addEventListener('click', () => { window.location.href = window.limitless.contactUrl; }));
  }

  /* ---------- Photo switcher (project teaser thumbnails) ---------- */
  $$('[data-gallery]').forEach((gal) => {
    const main = $('[data-gallery-main]', gal);
    const thumbs = $$('[data-src]', gal);
    thumbs.forEach((t) => t.addEventListener('click', () => {
      thumbs.forEach((x) => x.setAttribute('aria-pressed', String(x === t)));
      main.src = t.dataset.src;
      if (t.dataset.alt) main.alt = t.dataset.alt;
    }));
  });

  /* ---------- In-page anchor bar: sticky state + scroll-spy ([data-anchors]) ---------- */
  $$('[data-anchors]').forEach((nav) => {
    const list = nav.querySelector('.anchors__list');
    const links = Array.from(nav.querySelectorAll('a[href^="#"]'));
    const targets = links.map((a) => document.getElementById(decodeURIComponent(a.hash.slice(1))));
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let current = null;
    let ticking = false;
    let locked = false; // while a chip click scrolls the page, keep that chip active
    let lockTimer;

    const setActive = (link) => {
      if (link === current) return;
      current = link;
      links.forEach((a) => (a === link ? a.setAttribute('aria-current', 'true') : a.removeAttribute('aria-current')));
      // Keep the active chip in view when the row scrolls sideways (mobile)
      if (link && list.scrollWidth > list.clientWidth) {
        const pad = parseFloat(getComputedStyle(list).paddingLeft) || 0;
        const left = link.parentElement.offsetLeft;
        const right = left + link.offsetWidth;
        if (left - pad < list.scrollLeft || right + pad > list.scrollLeft + list.clientWidth) {
          list.scrollTo({ left: left - pad, behavior: reduceMotion.matches ? 'auto' : 'smooth' });
        }
      }
    };

    const update = () => {
      ticking = false;
      const rect = nav.getBoundingClientRect();
      const stickTop = parseFloat(getComputedStyle(nav).top) || 0;
      const stuck = Math.abs(rect.top - stickTop) < 1 && window.scrollY > 0;
      nav.classList.toggle('is-stuck', stuck);
      if (locked) return;

      // Active section: the last one whose top has passed a line a quarter down the free viewport
      let active = null;
      if (rect.top <= stickTop + 1) {
        const line = rect.bottom + (window.innerHeight - rect.bottom) * 0.25;
        targets.forEach((t, i) => { if (t && t.getBoundingClientRect().top <= line) active = links[i]; });
        const last = targets[targets.length - 1];
        if (last && last.getBoundingClientRect().bottom <= rect.bottom) active = null;
      }
      setActive(active);
    };

    const onScroll = () => {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(update);
    };
    const unlock = () => {
      clearTimeout(lockTimer);
      if (!locked) return;
      locked = false;
      onScroll();
    };

    links.forEach((a) => a.addEventListener('click', () => {
      setActive(a);
      locked = true;
      clearTimeout(lockTimer);
      // Released by 'scrollend' when the smooth scroll lands; the timer is a fallback
      lockTimer = setTimeout(unlock, 'onscrollend' in window ? 4000 : 1200);
    }));
    window.addEventListener('scrollend', unlock);
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    update();
  });

  /* ---------- Back to top ---------- */
  $$('[data-totop]').forEach((a) => a.addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: scrollBehavior() });
    $('.skip-link')?.focus({ preventScroll: true });
  }));

  /* ---------- Reveal on scroll ---------- */
  const reveals = $$('[data-reveal]');
  if ('IntersectionObserver' in window && !reduceMotion.matches) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('is-in'));
  }
})();
