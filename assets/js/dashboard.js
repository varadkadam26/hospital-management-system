/* Global Hospitals — Dashboard Shell Interactions (dashboard.js) */
document.addEventListener('DOMContentLoaded', function () {
  var sidebar = document.getElementById('hmsSidebar');
  var backdrop = document.getElementById('hmsBackdrop');
  var openBtn = document.getElementById('hmsSidebarOpen');
  var closeBtn = document.getElementById('hmsSidebarClose');

  var setSidebar = function (open) {
    if (!sidebar) return;
    sidebar.classList.toggle('open', open);
    if (backdrop) backdrop.classList.toggle('open', open);
    // Lock background scrolling when mobile drawer is open
    document.body.style.overflow = (open && window.innerWidth <= 960) ? 'hidden' : '';
  };

  if (openBtn) openBtn.addEventListener('click', function () { setSidebar(true); });
  if (closeBtn) closeBtn.addEventListener('click', function () { setSidebar(false); });
  if (backdrop) backdrop.addEventListener('click', function () { setSidebar(false); });

  // Close drawer with Escape key
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && sidebar && sidebar.classList.contains('open')) {
      setSidebar(false);
    }
  });

  // Reset body overflow when resizing up to desktop
  window.addEventListener('resize', function () {
    if (window.innerWidth > 960) {
      document.body.style.overflow = '';
    }
  }, { passive: true });

  // Dashboard tab navigation with URL hash persistence
  var navButtons = document.querySelectorAll('[data-hms-tab]');
  var panels = document.querySelectorAll('[data-hms-panel]');
  var pageTitle = document.getElementById('hmsTopbarTitle');

  var activateTab = function (tabId) {
    if (!tabId) return;
    var found = false;
    panels.forEach(function (panel) {
      var match = panel.getAttribute('data-hms-panel') === tabId;
      panel.classList.toggle('active', match);
      if (match) found = true;
    });
    if (!found) return;

    navButtons.forEach(function (btn) {
      var match = btn.getAttribute('data-hms-tab') === tabId;
      btn.classList.toggle('active', match);
      if (match && pageTitle && btn.dataset.title) {
        pageTitle.textContent = btn.dataset.title;
      }
    });

    if (history.replaceState) {
      history.replaceState(null, '', '#' + tabId);
    }
    setSidebar(false);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  navButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      activateTab(btn.getAttribute('data-hms-tab'));
    });
  });

  document.querySelectorAll('[data-hms-goto]').forEach(function (el) {
    el.addEventListener('click', function () {
      activateTab(el.getAttribute('data-hms-goto'));
    });
  });

  var initialHash = window.location.hash.replace('#', '');
  if (initialHash) {
    activateTab(initialHash);
  }
});
