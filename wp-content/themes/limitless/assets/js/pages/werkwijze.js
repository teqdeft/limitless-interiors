/* Werkwijze: the sticky step index follows the step card in view */
(() => {
  'use strict';
  const links = Array.from(document.querySelectorAll('[data-ww-link]'));
  if (!links.length || !('IntersectionObserver' in window)) return;

  const setActive = (id) => links.forEach((a) => {
    if (a.getAttribute('href') === `#${id}`) a.setAttribute('aria-current', 'step');
    else a.removeAttribute('aria-current');
  });

  // A thin band just above the middle of the viewport decides which step is current
  const io = new IntersectionObserver((entries) => {
    entries.forEach((en) => { if (en.isIntersecting) setActive(en.target.id); });
  }, { rootMargin: '-40% 0px -55% 0px' });

  links.forEach((a) => {
    const card = document.getElementById(a.getAttribute('href').slice(1));
    if (card) io.observe(card);
  });
})();
