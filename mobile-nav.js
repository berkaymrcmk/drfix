/* Dr.Fix — Mobile navigation toggle.
   Injects a hamburger button into .header .wrap and turns .nav into a slide-in panel.
   Activates only at viewport widths handled by CSS (≤ 900px). */
(function () {
  function init() {
    var header = document.querySelector('.header .wrap');
    var nav = document.querySelector('.header .nav');
    if (!header || !nav) return;
    if (header.querySelector('.menu-toggle')) return;

    // Hamburger button
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'menu-toggle';
    btn.setAttribute('aria-label', 'Menüyü aç/kapat');
    btn.setAttribute('aria-expanded', 'false');
    btn.innerHTML = '<span></span><span></span><span></span>';
    header.appendChild(btn);

    // Backdrop
    var backdrop = document.createElement('div');
    backdrop.className = 'nav-backdrop';
    document.body.appendChild(backdrop);

    function close() {
      document.body.classList.remove('nav-open');
      btn.setAttribute('aria-expanded', 'false');
    }
    function open() {
      document.body.classList.add('nav-open');
      btn.setAttribute('aria-expanded', 'true');
    }
    function toggle(e) {
      e.preventDefault();
      e.stopPropagation();
      if (document.body.classList.contains('nav-open')) close();
      else open();
    }

    btn.addEventListener('click', toggle);
    backdrop.addEventListener('click', close);
    nav.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () {
        // Allow link navigation; just close the menu.
        close();
      });
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') close();
    });
    window.addEventListener('resize', function () {
      if (window.innerWidth > 900) close();
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
