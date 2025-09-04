document.addEventListener("DOMContentLoaded", () => {
  // debug optional
  // console.log('sidebar.js loaded');

  document.querySelectorAll(".has-submenu > a").forEach(link => {
    // make link keyboard-focusable if it's '#'
    link.setAttribute('role', 'button');
    link.setAttribute('tabindex', '0');

    const toggle = (e) => {
      if (e) e.preventDefault();

      const parent = link.parentElement;
      const isOpen = parent.classList.toggle('open');

      // update aria-expanded for accessibility
      link.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

      // Optional: close other menus (accordion behavior) — comment out if not wanted
      // document.querySelectorAll('.has-submenu').forEach(item => {
      //   if (item !== parent) {
      //     item.classList.remove('open');
      //     const a = item.querySelector('> a');
      //     if (a) a.setAttribute('aria-expanded', 'false');
      //   }
      // });
    };

    link.addEventListener('click', toggle);

    // keyboard support: Enter or Space opens it
    link.addEventListener('keydown', (ev) => {
      if (ev.key === 'Enter' || ev.key === ' ') {
        ev.preventDefault();
        toggle();
      }
    });
  });
});
