(() => {
  const menu = document.querySelector('.newspaper-menu-toggle');
  const drawer = document.querySelector('#newspaper-drawer');
  const mode = document.querySelector('.newspaper-mode-toggle');
  const setMenu = (open) => {
    menu?.setAttribute('aria-expanded', String(open));
    if (open) drawer?.showModal();
    else drawer?.close();
  };
  menu?.addEventListener('click', () => setMenu(menu.getAttribute('aria-expanded') !== 'true'));
  drawer?.querySelector('.newspaper-drawer-close')?.addEventListener('click', () => setMenu(false));
  drawer?.addEventListener('close', () => menu?.setAttribute('aria-expanded', 'false'));
  drawer?.addEventListener('click', (event) => {
    if (event.target !== drawer) return;
    const bounds = drawer.getBoundingClientRect();
    if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) setMenu(false);
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      if (menu?.getAttribute('aria-expanded') === 'true') {
        setMenu(false);
        menu.focus();
      }
      document.querySelectorAll('.newspaper-search[open]').forEach((search) => {
        search.open = false;
        search.querySelector('summary')?.focus();
      });
    }
  });
  mode?.addEventListener('click', () => {
    const dark = document.body.classList.toggle('newspaper-dark');
    mode.setAttribute('aria-pressed', String(dark));
    try { localStorage.setItem('gawoori-color-mode', dark ? 'dark' : 'light'); } catch (_) {}
  });
  try {
    const dark = localStorage.getItem('gawoori-color-mode') === 'dark';
    document.body.classList.toggle('newspaper-dark', dark);
    mode?.setAttribute('aria-pressed', String(dark));
  } catch (_) {}
  document.querySelectorAll('.newspaper-carousel').forEach((carousel) => {
    const track = carousel.querySelector('.newspaper-carousel-track');
    const cards = [...track.children];
    let index = 0;
    const update = (next) => {
      index = Math.max(0, Math.min(cards.length - 1, next));
      cards.forEach((card, position) => {
        const active = position === index;
        card.inert = !active;
        card.setAttribute('aria-hidden', String(!active));
      });
      carousel.querySelector('.newspaper-carousel-prev')?.toggleAttribute('disabled', index === 0);
      carousel.querySelector('.newspaper-carousel-next')?.toggleAttribute('disabled', index === cards.length - 1);
    };
    const move = (direction) => {
      const next = Math.max(0, Math.min(cards.length - 1, index + direction));
      track.scrollTo({ left: next * track.clientWidth, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
      update(next);
    };
    carousel.querySelector('.newspaper-carousel-prev')?.addEventListener('click', () => move(-1));
    carousel.querySelector('.newspaper-carousel-next')?.addEventListener('click', () => move(1));
    track.addEventListener('scrollend', () => update(Math.round(track.scrollLeft / track.clientWidth)), { passive: true });
    update(0);
  });
})();
