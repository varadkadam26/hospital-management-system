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
  };

  if (openBtn) openBtn.addEventListener('click', function () { setSidebar(true); });
  if (closeBtn) closeBtn.addEventListener('click', function () { setSidebar(false); });
  if (backdrop) backdrop.addEventListener('click', function () { setSidebar(false); });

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

  // Quick-action jump buttons
  document.querySelectorAll('[data-hms-goto]').forEach(function (el) {
    el.addEventListener('click', function () {
      activateTab(el.getAttribute('data-hms-goto'));
    });
  });

  // Restore tab from hash on page load
  var initialHash = window.location.hash.replace('#', '');
  if (initialHash) {
    activateTab(initialHash);
  }
});

