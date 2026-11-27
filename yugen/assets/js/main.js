/* Yugen Shochu — main.js (from the demo, plus accessibility fixes)
   1) Age gate — remembered 30 days (localStorage, cookie fallback).
      An inline <head> script adds html.gate-on before first paint.
      While open, the rest of the page is made `inert` (focus stays in the dialog).
   2) Mobile menu toggle.
*/
(function () {
  var KEY = 'yugen_age_ok';
  var DAYS = 30;
  var root = document.documentElement;

  /* ---------- Age gate ---------- */
  var gate = document.getElementById('age-gate');
  if (gate) {
    var ask = gate.querySelector('.age-gate__ask');
    var denied = gate.querySelector('.age-gate__denied');
    var behind = document.querySelectorAll('body > :not(#age-gate):not(script)');

    function setInert(on) {
      behind.forEach(function (el) {
        if (on) { el.setAttribute('inert', ''); el.setAttribute('aria-hidden', 'true'); }
        else { el.removeAttribute('inert'); el.removeAttribute('aria-hidden'); }
      });
    }

    if (root.classList.contains('gate-on')) {
      gate.hidden = false;
      setInert(true);
      var yes = gate.querySelector('[data-gate="yes"]');
      if (yes) yes.focus();
    }

    gate.addEventListener('click', function (e) {
      var action = e.target.closest('[data-gate]');
      if (!action) return;
      var a = action.getAttribute('data-gate');
      if (a === 'yes') {
        try { localStorage.setItem(KEY, JSON.stringify({ until: Date.now() + DAYS * 864e5 })); } catch (err) {}
        document.cookie = KEY + '=1; max-age=' + (DAYS * 86400) + '; path=/; SameSite=Lax';
        gate.hidden = true;
        root.classList.remove('gate-on');
        setInert(false);
        var main = document.getElementById('content');
        if (main) main.focus({ preventScroll: true });
      } else if (a === 'no') {
        ask.hidden = true; denied.hidden = false;
        var h = denied.querySelector('h2'); if (h) h.focus();
      } else if (a === 'back') {
        denied.hidden = true; ask.hidden = false;
        var y = gate.querySelector('[data-gate="yes"]'); if (y) y.focus();
      }
    });
  }

  /* ---------- Mobile menu ---------- */
  var header = document.querySelector('.site-header');
  var toggle = document.querySelector('.menu-toggle');
  if (header && toggle) {
    var labels = { open: toggle.getAttribute('data-label-open'), close: toggle.getAttribute('data-label-close') };
    function setMenu(open) {
      header.classList.toggle('menu-open', open);
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? labels.close : labels.open);
    }
    toggle.addEventListener('click', function () { setMenu(!header.classList.contains('menu-open')); });
    header.querySelectorAll('.nav a').forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && header.classList.contains('menu-open')) { setMenu(false); toggle.focus(); }
    });
  }
})();
