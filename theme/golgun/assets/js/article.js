/* Article page: reading progress, the current heading in the contents list, copy link. */
(function () {
  'use strict';
  var body = document.querySelector('.a-main .art-body'), bar = document.querySelector('.a-progress i');
  if (!body) return;

  // progress + current heading
  var links = Array.prototype.slice.call(document.querySelectorAll('.a-toc a'));
  function dec(s) { try { return decodeURIComponent(s); } catch (e) { return s; } } // a stray % in a heading id
  var heads = links.map(function (a) { return document.getElementById(dec(a.hash.slice(1))); });
  var busy = false;
  function paint() {
    busy = false;
    var r = body.getBoundingClientRect(), vh = window.innerHeight, done = (vh * .6 - r.top) / Math.max(1, r.height);
    if (bar) bar.style.transform = 'scaleX(' + Math.max(0, Math.min(1, done)) + ')';
    var cur = -1;
    heads.forEach(function (h, i) { if (h && h.getBoundingClientRect().top < 160) cur = i; });
    links.forEach(function (a, i) { if (i === cur) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current'); });
  }
  function ask() { if (!busy) { busy = true; requestAnimationFrame(paint); } }
  window.addEventListener('scroll', ask, { passive: true });
  window.addEventListener('resize', ask);
  paint();

  // the contents list is folded on small screens
  var toc = document.querySelector('.a-toc'), small = window.matchMedia('(max-width:1180px)');
  function fold() { if (toc) toc.open = !small.matches; }
  fold(); small.addEventListener('change', fold);
  if (toc) toc.addEventListener('click', function (e) {
    if (e.target.closest('summary') && !small.matches) e.preventDefault();
    if (e.target.closest('a') && small.matches) toc.open = false;
  });

  // copy link
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-copy]'); if (!b) return;
    var label = b.querySelector('span'), old = label.dataset.old || label.textContent; label.dataset.old = old;
    function say(t) { label.textContent = t; clearTimeout(b._t); b._t = setTimeout(function () { label.textContent = old; }, 2000); }
    function fallback() {
      var t = document.createElement('textarea'); t.value = b.dataset.copy; t.style.cssText = 'position:fixed;opacity:0'; document.body.appendChild(t); t.select();
      var ok = false; try { ok = document.execCommand('copy'); } catch (x) { /* not allowed */ } t.remove(); say(ok ? 'کپی شد' : 'کپی نشد');
    }
    if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(b.dataset.copy).then(function () { say('کپی شد'); }, fallback); else fallback();
  });
})();
