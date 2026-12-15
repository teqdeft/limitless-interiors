/* WordPress only: forms (Contact Form 7) and the cut-out pictures in the Diensten menu. */
(() => {
  /* ---------- After sending: the thank-you page. No personal data goes into the URL. ---------- */
  document.addEventListener('wpcf7mailsent', () => {
    if (window.limitless && window.limitless.thanksUrl) window.location.href = window.limitless.thanksUrl;
  });

  /* ---------- A form with mistakes: go to the first field that needs attention ---------- */
  document.addEventListener('wpcf7invalid', (e) => {
    setTimeout(() => { // Contact Form 7 marks the fields right after this event
      const field = e.target.querySelector('[aria-invalid="true"]');
      if (!field) return;
      field.focus({ preventScroll: true });
      field.scrollIntoView({ block: 'center' });
    }, 50);
  });

  /* ---------- Diensten menu: the picture of the service under the mouse ---------- */
  const image = document.querySelector('[data-dd-image]');
  if (image) {
    const box = image.closest('.dd__cut');
    const show = (item) => {
      const src = item.dataset.image;
      box.classList.toggle('has-image', Boolean(src));
      if (src) image.src = src;
    };
    document.querySelectorAll('.dd__item').forEach((item) => {
      item.addEventListener('mouseenter', () => show(item));
      item.addEventListener('focus', () => show(item));
    });
  }
})();
