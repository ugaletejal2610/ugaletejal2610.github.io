(() => {
  if (window.AOS) {
    AOS.init({
      duration: 700,
      easing: 'ease-out-cubic',
      once: true,
      offset: 70,
      mirror: false,
      disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches
    });
  }

  const toggle = document.getElementById('menu-toggle');
  const nav = document.getElementById('nav-links');

  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const isOpen = !nav.classList.contains('hidden');
      nav.classList.toggle('hidden', isOpen);
      toggle.setAttribute('aria-expanded', String(!isOpen));
    });

    nav.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        nav.classList.add('hidden');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });

    document.addEventListener('click', event => {
      if (window.innerWidth < 768 && !nav.contains(event.target) && !toggle.contains(event.target)) {
        nav.classList.add('hidden');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  }
})();

(() => {
  const y = document.getElementById('year');
  if (y) y.textContent = new Date().getFullYear();
})();
