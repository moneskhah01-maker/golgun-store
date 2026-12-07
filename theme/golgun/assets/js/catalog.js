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
