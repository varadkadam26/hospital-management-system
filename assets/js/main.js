/* ============================================================================
   GLOBAL HOSPITALS — Motion & Interaction Engine (main.js)
   Lightweight IntersectionObserver reveals, rAF parallax, counters, UI state
   ============================================================================ */
document.addEventListener('DOMContentLoaded', function () {
  var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Lucide icons
  if (window.lucide && typeof window.lucide.createIcons === 'function') {
    window.lucide.createIcons();
  }

  // Sticky nav scrolled state
  var nav = document.querySelector('.hms-nav');
  if (nav) {
    var onNavScroll = function () {
      nav.classList.toggle('scrolled', window.scrollY > 12);
    };
    window.addEventListener('scroll', onNavScroll, { passive: true });
    onNavScroll();
  }

  // Mobile public navigation toggle
  var menuBtn = document.querySelector('[data-hms-menu-toggle]');
  var mobileMenu = document.querySelector('[data-hms-mobile-menu]');
  if (menuBtn && mobileMenu) {
    menuBtn.addEventListener('click', function () {
      var isOpen = mobileMenu.classList.toggle('open');
      menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
  }

  // Subtle hero parallax via requestAnimationFrame
  var parallaxImg = document.querySelector('[data-parallax]');
  if (parallaxImg && !reducedMotion) {
    var ticking = false;
    window.addEventListener('scroll', function () {
      if (ticking) return;
      ticking = true;
      window.requestAnimationFrame(function () {
        var y = window.scrollY;
        if (y < 900) {
          parallaxImg.style.transform = 'translate3d(0,' + (y * 0.06).toFixed(1) + 'px,0) scale(1.03)';
        }
        ticking = false;
      });
    }, { passive: true });
  }

  // Scroll-triggered reveals via IntersectionObserver (low threshold + safety sweep)
  var revealEls = document.querySelectorAll('[data-reveal], [data-reveal-clip]');
  if (revealEls.length > 0) {
    if (reducedMotion || !('IntersectionObserver' in window)) {
      revealEls.forEach(function (el) { el.classList.add('in-view'); });
    } else {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            var delay = entry.target.getAttribute('data-delay');
            if (delay) entry.target.style.transitionDelay = delay + 'ms';
            entry.target.classList.add('in-view');
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.04, rootMargin: '0px 0px -20px 0px' });
      revealEls.forEach(function (el) { io.observe(el); });

      // Ensure above-the-fold or missed elements never stay hidden
      setTimeout(function () {
        revealEls.forEach(function (el) {
          var rect = el.getBoundingClientRect();
          if (rect.top < window.innerHeight + 60) {
            el.classList.add('in-view');
          }
        });
      }, 650);
    }
  }

  // Animated numeric counters for real DB metrics in dashboards
  document.querySelectorAll('[data-count-to]').forEach(function (el) {
    var target = parseInt(el.getAttribute('data-count-to'), 10);
    if (isNaN(target) || target <= 0 || reducedMotion) return;
    var duration = 680;
    var start = performance.now();
    var step = function (now) {
      var progress = Math.min((now - start) / duration, 1);
      var eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.round(eased * target).toString();
      if (progress < 1) window.requestAnimationFrame(step);
    };
    el.textContent = '0';
    window.requestAnimationFrame(step);
  });

  // Homepage portal tabs (Patient / Doctor / Admin)
  var portalTabs = document.querySelectorAll('[data-portal-tab]');
  if (portalTabs.length > 0) {
    var activatePortal = function (name) {
      portalTabs.forEach(function (t) {
        var match = t.getAttribute('data-portal-tab') === name;
        t.classList.toggle('active', match);
        t.setAttribute('aria-selected', match ? 'true' : 'false');
      });
      document.querySelectorAll('[data-portal-panel]').forEach(function (p) {
        p.classList.toggle('active', p.getAttribute('data-portal-panel') === name);
      });
    };

    portalTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        activatePortal(tab.getAttribute('data-portal-tab'));
      });
    });

    var hash = window.location.hash.replace('#', '');
    if (hash === 'doctor-portal') activatePortal('doctor');
    else if (hash === 'admin-portal') activatePortal('admin');
    else if (hash === 'patient-portal') activatePortal('patient');

    document.querySelectorAll('[data-jump-portal]').forEach(function (link) {
      link.addEventListener('click', function () {
        activatePortal(link.getAttribute('data-jump-portal'));
      });
    });
  }

  // Password visibility toggles
  document.querySelectorAll('[data-pw-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.getAttribute('data-pw-toggle'));
      if (!input) return;
      var showing = input.type === 'text';
      input.type = showing ? 'password' : 'text';
      btn.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
      btn.innerHTML = showing ? '<i data-lucide="eye"></i>' : '<i data-lucide="eye-off"></i>';
      if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
      }
    });
  });

  // Form submit loading guard
  document.querySelectorAll('form[data-hms-form]').forEach(function (form) {
    form.addEventListener('submit', function () {
      var btn = form.querySelector('button[type="submit"], input[type="submit"]');
      if (btn) {
        setTimeout(function () { btn.disabled = true; }, 0);
      }
    });
  });

  // Toast helper
  window.hmsToast = function (message) {
    var wrap = document.querySelector('.hms-toast-wrap');
    if (!wrap) {
      wrap = document.createElement('div');
      wrap.className = 'hms-toast-wrap';
      document.body.appendChild(wrap);
    }
    var toast = document.createElement('div');
    toast.className = 'hms-toast';
    toast.textContent = message;
    wrap.appendChild(toast);
    setTimeout(function () { toast.remove(); }, 3400);
  };
});
