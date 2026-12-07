/* Golgun — mega menu (hover, click, keyboard) and mobile drawer. */
(function () {
  'use strict';
  var hdr = document.getElementById('site-header'); if (!hdr) return;
  var trig = hdr.querySelector('[data-mega-trigger]'), mega = document.getElementById('mega');
  var scrim = document.querySelector('[data-mega-scrim]');
  var mouse = window.matchMedia('(hover:hover) and (pointer:fine)');

  // ---------- mega menu
  if (trig && mega) {
    var btn = trig.querySelector('.nav-x'), timer;
    var isOpen = function () { return hdr.classList.contains('mega-open'); };
    var set = function (on) {
      clearTimeout(timer);
      hdr.classList.toggle('mega-open', on); trig.classList.toggle('open', on);
      btn.setAttribute('aria-expanded', on); if (scrim) scrim.classList.toggle('on', on);
    };
    var later = function (on, ms) { clearTimeout(timer); timer = setTimeout(function () { set(on); }, ms); };
    var pick = function (id) {
      mega.querySelectorAll('[data-mega-tab]').forEach(function (t) { t.classList.toggle('on', t.dataset.megaTab === id); });
      mega.querySelectorAll('[data-mega-pane]').forEach(function (p) { p.classList.toggle('on', p.dataset.megaPane === id); });
    };
    [trig, mega].forEach(function (el) {
      el.addEventListener('mouseenter', function () { if (mouse.matches) isOpen() ? clearTimeout(timer) : el === trig && later(true, 110); });
      el.addEventListener('mouseleave', function () { if (mouse.matches) later(false, 240); });
    });
    btn.addEventListener('click', function () { set(!isOpen()); });
    if (scrim) scrim.addEventListener('click', function () { set(false); });
    // rail: a short hover delay, so crossing a tab on the way to the links doesn't switch the pane
    var tabT;
    mega.querySelectorAll('[data-mega-tab]').forEach(function (t) {
      t.addEventListener('mouseenter', function () { clearTimeout(tabT); tabT = setTimeout(function () { pick(t.dataset.megaTab); }, 90); });
      t.addEventListener('mouseleave', function () { clearTimeout(tabT); });
      t.addEventListener('focus', function () { if (t.matches(':focus-visible')) pick(t.dataset.megaTab); });
      // on touch the first tap shows the pane, the second one follows the link
      t.addEventListener('click', function (e) { if (!mouse.matches && !t.classList.contains('on')) { e.preventDefault(); pick(t.dataset.megaTab); } });
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && isOpen()) { set(false); btn.focus(); } });
    document.addEventListener('focusin', function (e) { if (isOpen() && !mega.contains(e.target) && !trig.contains(e.target)) set(false); });
  }

  // ---------- mobile drawer
  var mb = hdr.querySelector('.menu-btn'), dr = document.getElementById('drawer');
  if (mb && dr) {
    var ICON = mb.innerHTML, X = '<svg class="a" viewBox="0 0 16 16" aria-hidden="true"><path d="m4 4 8 8M12 4l-8 8"/></svg>', hideT;
    var drawer = function (on) {
      clearTimeout(hideT);
      mb.setAttribute('aria-expanded', on); mb.setAttribute('aria-label', on ? 'بستن منو' : 'منو'); mb.innerHTML = on ? X : ICON;
      hdr.classList.toggle('open', on); document.documentElement.classList.toggle('drawer-open', on);
      if (on) {
        dr.style.setProperty('--hdr-b', Math.round(hdr.getBoundingClientRect().bottom) + 'px');
        dr.hidden = false; void dr.offsetWidth; dr.classList.add('in');
      } else { dr.classList.remove('in'); hideT = setTimeout(function () { dr.hidden = true; }, 260); }
    };
    mb.addEventListener('click', function () { drawer(dr.hidden || !dr.classList.contains('in')); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && dr.classList.contains('in')) { drawer(false); mb.focus(); } });
    window.matchMedia('(min-width:861px)').addEventListener('change', function (m) { if (m.matches) drawer(false); });
    dr.addEventListener('click', function (e) { if (e.target.closest('a')) drawer(false); });
  }
})();

/* Product slideshow: one card at a time, endless, drag/swipe, arrows; rests while pointed at, focused, off-screen or when motion is reduced. */
(function () {
  'use strict';
  document.querySelectorAll('[data-slider]').forEach(function (root) {
    var view = root.querySelector('.sl-view'), track = root.querySelector('.sl-track'), bar = root.querySelector('.sl-bar');
    var own = Array.prototype.slice.call(track.children), n = 0, per = 4, step = 0, i = 0, timer, on = false;
    var calm = window.matchMedia('(prefers-reduced-motion:reduce)');

    function offset() { var m = new DOMMatrixReadOnly(getComputedStyle(track).transform); return m.m41; }
    function put(x, smooth) { track.classList.toggle('move', !!smooth && !calm.matches); if (!smooth) void track.offsetWidth; track.style.transform = 'translate3d(' + x + 'px,0,0)'; if (!smooth) void track.offsetWidth; }
    function paintBar(smooth) { if (!n) return; bar.classList.toggle('move', !!smooth); bar.firstChild.style.width = 100 / n + '%'; bar.firstChild.style.transform = 'translateX(' + -100 * (i % n) + '%)'; }
    function build() {
      track.querySelectorAll('[data-clone]').forEach(function (c) { c.remove(); });
      var list = own.filter(function (c) { return !c.hidden; });
      n = list.length;
      var gap = parseFloat(getComputedStyle(track).columnGap) || 0;
      step = n ? list[0].getBoundingClientRect().width + gap : 0;
      per = step ? Math.round((view.clientWidth + gap) / step) : 1;
      root.classList.toggle('still', n <= per);
      if (n > per) list.slice(0, Math.min(n, per + 1)).forEach(function (c) {
        var k = c.cloneNode(true); k.dataset.clone = ''; k.setAttribute('aria-hidden', 'true');
        k.querySelectorAll('a,button').forEach(function (x) { x.tabIndex = -1; });
        k.querySelectorAll('img').forEach(function (x) { x.loading = 'eager'; });
        track.appendChild(k);
      });
      i = n > per ? i % n : 0; put(i * step, false); paintBar(false);
    }
    // the cards run right to left, so "next" moves the track to the right
    function go(d) {
      if (n <= per) return;
      var x = offset();
      if (d > 0 && i >= n) { i -= n; put(x - n * step, false); }
      if (d < 0 && i <= 0) { i += n; put(x + n * step, false); }
      i += d; put(i * step, true); paintBar(true);
    }
    track.addEventListener('transitionend', function (e) { if (e.target === track && i >= n && n) { i -= n; put(i * step, false); } });

    var hover = false, focus = false, seen = false, quiet = 0;
    function tick() { if (!hover && !focus && seen && !document.hidden && !calm.matches && !drag && Date.now() > quiet) go(1); }
    root.querySelector('.next').addEventListener('click', function () { quiet = Date.now() + 8000; go(1); });
    root.querySelector('.prev').addEventListener('click', function () { quiet = Date.now() + 8000; go(-1); });
    root.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') hover = true; });
    root.addEventListener('pointerleave', function () { hover = false; });
    root.addEventListener('focusin', function (e) { focus = e.target.matches(':focus-visible'); });
    root.addEventListener('focusout', function () { focus = false; });
    // tabbing onto a card that is out of view would scroll the window: bring it in with the track instead
    view.addEventListener('scroll', function () { view.scrollLeft = 0; });
    view.addEventListener('focusin', function (e) {
      var c = e.target.closest('.card'); if (!c || !e.target.matches(':focus-visible')) return;
      var k = own.filter(function (x) { return !x.hidden; }).indexOf(c); view.scrollLeft = 0;
      if (k > -1 && n > per && (k < i || k >= i + per)) { i = k; put(i * step, true); paintBar(true); }
    });

    // drag / swipe
    var drag = null;
    view.addEventListener('dragstart', function (e) { e.preventDefault(); });
    view.addEventListener('pointerdown', function (e) { if (n > per && (e.pointerType !== 'mouse' || e.button === 0)) drag = { id: e.pointerId, x: e.clientX, y: e.clientY, from: offset(), moved: false, t: Date.now() }; });
    window.addEventListener('pointermove', function (e) {
      if (!drag || e.pointerId !== drag.id) return;
      var dx = e.clientX - drag.x;
      if (!drag.moved) {
        if (Math.abs(dx) < 7) return;
        if (Math.abs(e.clientY - drag.y) > Math.abs(dx)) { drag = null; return; }
        drag.moved = true; drag.from = offset(); drag.x = e.clientX; dx = 0; view.classList.add('drag');
      }
      var x = drag.from + dx, all = n * step;
      while (x < 0) { x += all; drag.from += all; }
      while (x > all) { x -= all; drag.from -= all; }
      put(x, false);
    });
    function drop(e) {
      if (!drag || e.pointerId !== drag.id) return;
      var d = drag; drag = null;
      if (!d.moved) return;
      var dx = e.clientX - d.x, flick = Date.now() - d.t < 400 && Math.abs(dx) > 30 ? (dx > 0 ? .4 : -.4) : 0;
      i = Math.max(0, Math.min(n, Math.round(offset() / step + flick)));
      put(i * step, true); paintBar(true); quiet = Date.now() + 6000;
      setTimeout(function () { view.classList.remove('drag'); }, 60);
      var stop = function (ev) { ev.preventDefault(); ev.stopPropagation(); };
      view.addEventListener('click', stop, { capture: true, once: true }); setTimeout(function () { view.removeEventListener('click', stop, true); }, 80);
    }
    window.addEventListener('pointerup', drop); window.addEventListener('pointercancel', drop);

    document.addEventListener('change', function (e) { if (e.target.matches('[data-home-hide]')) { i = 0; build(); } });
    if (window.ResizeObserver) { var w = 0; new ResizeObserver(function () { if (view.clientWidth !== w) { w = view.clientWidth; build(); } }).observe(view); }
    if (window.IntersectionObserver) new IntersectionObserver(function (x) { seen = x[0].isIntersecting; }, { threshold: .35 }).observe(root); else seen = true;
    build(); timer = setInterval(tick, 3400);
  });
})();
