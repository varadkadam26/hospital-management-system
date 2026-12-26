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

/* ── Scroll Progress Hairline, Profile Dropdown & Confirmation Modal ───── */
document.addEventListener('DOMContentLoaded', function () {
  var progressBar = document.getElementById('hmsScrollProgress');
  if (progressBar) {
    var pTicking = false;
    window.addEventListener('scroll', function () {
      if (pTicking) return;
      pTicking = true;
      window.requestAnimationFrame(function () {
        var docH = document.documentElement.scrollHeight - window.innerHeight;
        var ratio = docH > 0 ? Math.min(Math.max(window.scrollY / docH, 0), 1) : 0;
        progressBar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
        pTicking = false;
      });
    }, { passive: true });
  }

  // Profile dropdown toggle
  document.querySelectorAll('[data-profile-toggle]').forEach(function (btn) {
    var wrap = btn.closest('.hms-profile-wrap');
    var menu = wrap ? wrap.querySelector('.hms-profile-dropdown') : null;
    if (!menu) return;
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = menu.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('click', function () {
      menu.classList.remove('open');
      btn.setAttribute('aria-expanded', 'false');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        menu.classList.remove('open');
        btn.setAttribute('aria-expanded', 'false');
      }
    });
  });

  // Reusable healthcare confirmation modal
  var ensureModal = function () {
    var backdrop = document.getElementById('hmsConfirmBackdrop');
    if (backdrop) return backdrop;
    backdrop = document.createElement('div');
    backdrop.id = 'hmsConfirmBackdrop';
    backdrop.className = 'hms-modal-backdrop';
    backdrop.setAttribute('role', 'dialog');
    backdrop.setAttribute('aria-modal', 'true');
    backdrop.innerHTML =
      '<div class="hms-modal">' +
        '<h3 id="hmsConfirmTitle">Confirm action</h3>' +
        '<p id="hmsConfirmBody">Are you sure you want to continue?</p>' +
        '<div class="hms-modal-actions">' +
          '<button type="button" class="hms-btn hms-btn-outline hms-btn-sm" id="hmsConfirmCancel">Keep</button>' +
          '<button type="button" class="hms-btn hms-btn-danger hms-btn-sm" id="hmsConfirmOk">Confirm</button>' +
        '</div>' +
      '</div>';
    document.body.appendChild(backdrop);
    return backdrop;
  };

  window.hmsConfirm = function (message, onConfirm, title) {
    var backdrop = ensureModal();
    var titleEl = backdrop.querySelector('#hmsConfirmTitle');
    var bodyEl = backdrop.querySelector('#hmsConfirmBody');
    var cancelBtn = backdrop.querySelector('#hmsConfirmCancel');
    var okBtn = backdrop.querySelector('#hmsConfirmOk');
    titleEl.textContent = title || 'Please confirm';
    bodyEl.textContent = message;
    backdrop.classList.add('open');

    var close = function () {
      backdrop.classList.remove('open');
      cancelBtn.onclick = null;
      okBtn.onclick = null;
    };
    cancelBtn.onclick = close;
    backdrop.onclick = function (e) { if (e.target === backdrop) close(); };
    okBtn.onclick = function () { close(); onConfirm(); };
  };

  // Intercept links marked with data-hms-confirm
  document.querySelectorAll('a[data-hms-confirm]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      var href = link.getAttribute('href');
      window.hmsConfirm(
        link.getAttribute('data-hms-confirm'),
        function () { window.location.href = href; },
        link.getAttribute('data-hms-confirm-title') || 'Confirm action'
      );
    });
  });
});
