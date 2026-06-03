'use strict';

/* ==========================================
   모바일 드로어 메뉴
   ========================================== */
(function () {
  var btn     = document.querySelector('.mobile-menu-btn');
  var drawer  = document.getElementById('mobile-drawer');
  var overlay = document.getElementById('mobileOverlay');
  var closeBtn = drawer && drawer.querySelector('.mobile-drawer-close');

  if (!btn || !drawer) return;

  function openMenu() {
    btn.classList.add('is-open');
    btn.setAttribute('aria-expanded', 'true');
    drawer.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
    overlay && overlay.classList.add('is-active');
    document.body.style.overflow = 'hidden';
  }

  function closeMenu() {
    btn.classList.remove('is-open');
    btn.setAttribute('aria-expanded', 'false');
    drawer.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    overlay && overlay.classList.remove('is-active');
    document.body.style.overflow = '';
  }

  btn.addEventListener('click', function () {
    drawer.classList.contains('is-open') ? closeMenu() : openMenu();
  });

  closeBtn && closeBtn.addEventListener('click', closeMenu);
  overlay  && overlay.addEventListener('click', closeMenu);

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && drawer.classList.contains('is-open')) closeMenu();
  });

  /* 모바일 아코디언 */
  drawer.querySelectorAll('.mobile-nav-title').forEach(function (title) {
    title.addEventListener('click', function () {
      var group  = title.parentElement;
      var isOpen = group.classList.contains('is-open');

      drawer.querySelectorAll('.mobile-nav-group').forEach(function (g) {
        g.classList.remove('is-open');
        g.querySelector('.mobile-nav-title').setAttribute('aria-expanded', 'false');
      });

      if (!isOpen) {
        group.classList.add('is-open');
        title.setAttribute('aria-expanded', 'true');
      }
    });
  });
})();

(function () {
  var header = document.getElementById('site-header');
  if (!header) return;
  function onScroll() {
    header.classList.toggle('scrolled', window.scrollY > 60);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}());
