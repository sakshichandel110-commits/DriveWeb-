/* UEY — site behaviour */
document.addEventListener('DOMContentLoaded', () => {

  // Mega menus
  document.querySelectorAll('.nav-item.has-mega').forEach(item => {
    item.addEventListener('mouseenter', () => {
      document.querySelectorAll('.nav-item.open').forEach(i => i.classList.remove('open'));
      item.classList.add('open');
    });
    item.addEventListener('mouseleave', () => item.classList.remove('open'));
  });

  // Mobile menu — hamburger + slide-in panel
  const toggle = document.querySelector('.mobile-toggle');
  const mNav = document.querySelector('.mobile-nav');
  if (toggle && mNav) {
    toggle.addEventListener('click', () => {
      const isOpen = mNav.classList.toggle('open');
      toggle.classList.toggle('open', isOpen);
      toggle.setAttribute('aria-expanded', isOpen);
      mNav.setAttribute('aria-hidden', !isOpen);
      document.body.style.overflow = isOpen ? 'hidden' : '';
    });
  }

  // Accordion sub-menus inside mobile nav
  document.querySelectorAll('.mobile-nav-toggle').forEach(btn => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.mobile-nav-item');
      const isOpen = item.classList.toggle('open');
      btn.setAttribute('aria-expanded', isOpen);
    });
  });

  // Reveal on scroll
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));

  // Search modal (basic)
  const searchBtn = document.querySelector('.icon-search');
  if (searchBtn) {
    searchBtn.addEventListener('click', () => {
      const q = prompt('Search UEY:');
      if (q) alert('Search not wired in demo. You searched: ' + q);
    });
  }
});
