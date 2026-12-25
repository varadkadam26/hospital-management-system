/* Global Hospitals — Core UI Interactions (main.js) */
document.addEventListener('DOMContentLoaded', function () {
  // Initialize Lucide icons if loaded
  if (window.lucide && typeof window.lucide.createIcons === 'function') {
    window.lucide.createIcons();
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

    // Support direct hash links (#doctor-portal, #admin-portal, #patient-portal)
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
      var targetId = btn.getAttribute('data-pw-toggle');
      var input = document.getElementById(targetId);
      if (!input) return;
      var showing = input.type === 'text';
      input.type = showing ? 'password' : 'text';
      btn.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
      btn.innerHTML = showing
        ? '<i data-lucide="eye"></i>'
        : '<i data-lucide="eye-off"></i>';
      if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
      }
    });
  });

  // Form submit loading state (preserves submit button name/value!)
  document.querySelectorAll('form[data-hms-form]').forEach(function (form) {
    form.addEventListener('submit', function () {
      var btn = form.querySelector('button[type="submit"], input[type="submit"]');
      if (btn) {
        setTimeout(function () {
          btn.disabled = true;
          btn.dataset.originalText = btn.innerHTML || btn.value;
        }, 0);
      }
    });
  });

  // Toast helper
  window.hmsToast = function (message, type) {
    var wrap = document.querySelector('.hms-toast-wrap');
    if (!wrap) {
      wrap = document.createElement('div');
      wrap.className = 'hms-toast-wrap';
      document.body.appendChild(wrap);
    }
    var toast = document.createElement('div');
    toast.className = 'hms-toast ' + (type || 'success');
    toast.textContent = message;
    wrap.appendChild(toast);
    setTimeout(function () {
      toast.remove();
    }, 3500);
  };
});

