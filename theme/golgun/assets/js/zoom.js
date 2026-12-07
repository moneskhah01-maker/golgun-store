/* Product pictures. Pointer over a picture: it grows and follows the pointer softly. Click/tap: full-screen viewer (wheel, pinch, double-tap, drag, swipe, arrows). */
(function () {
  'use strict';
  var pics = Array.prototype.slice.call(document.querySelectorAll('.gallery .g-thumbs [data-zoom]')), mainBtn = document.querySelector('.gallery [data-main]');
  if (!mainBtn) return;
  var curI = 0;
  if (!pics.length) pics = [mainBtn];
  var calm = window.matchMedia('(prefers-reduced-motion:reduce)'), mouse = window.matchMedia('(hover:hover) and (pointer:fine)');
  function clamp(v, a, b) { return Math.max(a, Math.min(b, v)); }

  // ---------- zoom under the pointer
  [mainBtn].forEach(function (b) {
    var img = b.querySelector('img'), S = 2, cur = { s: 1, x: .5, y: .5 }, to = { s: 1, x: .5, y: .5 }, raf = 0;
    function frame() {
      var k = calm.matches ? 1 : .11;
      ['s', 'x', 'y'].forEach(function (p) { cur[p] += (to[p] - cur[p]) * k; });
      var w = b.clientWidth, h = b.clientHeight, rest = Math.abs(to.s - cur.s) < .002 && Math.abs(to.x - cur.x) < .001 && Math.abs(to.y - cur.y) < .001;
      img.style.transform = cur.s < 1.002 && to.s === 1 ? '' : 'translate3d(' + -(cur.s - 1) * w * cur.x + 'px,' + -(cur.s - 1) * h * cur.y + 'px,0) scale(' + cur.s + ')';
      raf = rest ? 0 : requestAnimationFrame(frame);
    }
    function go() { if (!raf) raf = requestAnimationFrame(frame); }
    function at(e) { var r = b.getBoundingClientRect(); to.x = clamp((e.clientX - r.left) / r.width, 0, 1); to.y = clamp((e.clientY - r.top) / r.height, 0, 1); }
    b.addEventListener('pointerenter', function (e) { if (e.pointerType !== 'mouse' || !mouse.matches) return; at(e); if (cur.s < 1.01) { cur.x = to.x; cur.y = to.y; } to.s = S; if (img.dataset.full && img.src !== img.dataset.full && !img.dataset.done) { img.dataset.done = 1; var f = new Image(); f.onload = function () { img.src = img.dataset.full; }; f.src = img.dataset.full; } go(); });
    b.addEventListener('pointermove', function (e) { if (to.s > 1) { at(e); go(); } });
    b.addEventListener('pointerleave', function () { to.s = 1; go(); });
    b.addEventListener('click', function () { to.s = 1; cur.s = 1; img.style.transform = ''; open(curI); });
  });

  // ---------- thumbnails, buttons beside the picture
  function pick(k) {
    curI = k; var t = pics[k].querySelector('img'), m = mainBtn.querySelector('img');
    pics.forEach(function (b, n) { if (n === k) b.setAttribute('aria-current', 'true'); else b.removeAttribute('aria-current'); });
    if (m.getAttribute('src') !== (t.currentSrc || t.src)) { m.style.opacity = 0; setTimeout(function () { m.src = t.currentSrc || t.src; m.dataset.full = t.dataset.full || ''; delete m.dataset.done; m.style.opacity = ''; }, 160); }
  }
  pics.forEach(function (b, k) { b.addEventListener('click', function () { if (k === curI) open(k); else pick(k); }); });
  document.querySelectorAll('.gallery [data-open]').forEach(function (b) { b.addEventListener('click', function () { open(curI); }); });
  var fav = document.querySelector('[data-fav]');
  if (fav) {
    var KEY = 'golgun_fav', read = function () { try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; } };
    var paint = function () { var on = read().indexOf(fav.dataset.fav) > -1; fav.setAttribute('aria-pressed', on); fav.setAttribute('aria-label', on ? 'حذف از علاقه‌مندی‌ها' : 'افزودن به علاقه‌مندی‌ها'); };
    fav.addEventListener('click', function () { var l = read(), x = l.indexOf(fav.dataset.fav); if (x > -1) l.splice(x, 1); else l.push(fav.dataset.fav); try { localStorage.setItem(KEY, JSON.stringify(l)); } catch (e) { /* private mode */ } paint(); });
    paint();
  }
  var sh = document.querySelector('[data-share]');
  if (sh) sh.addEventListener('click', function () {
    if (navigator.share) { navigator.share({ title: sh.dataset.title, url: sh.dataset.share }).catch(function () {}); return; }
    var done = function () { sh.classList.add('ok'); setTimeout(function () { sh.classList.remove('ok'); }, 1800); };
    if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(sh.dataset.share).then(done); else { var t = document.createElement('textarea'); t.value = sh.dataset.share; document.body.appendChild(t); t.select(); try { document.execCommand('copy'); done(); } catch (e) { /* no */ } t.remove(); }
  });

  // ---------- full-screen viewer
  var dlg, stage, pic, count, i = 0, fit = { w: 0, h: 0 }, cur = { s: 1, x: 0, y: 0 }, to = { s: 1, x: 0, y: 0 }, raf = 0, MAX = 4;
  var FA = '۰۱۲۳۴۵۶۷۸۹', fa = function (n) { return String(n).replace(/\d/g, function (d) { return FA[d]; }); };
  var CH = '<svg class="a" viewBox="0 0 16 16" aria-hidden="true"><path d="M10 3.5 5.5 8l4.5 4.5"/></svg>';
  function build() {
    dlg = document.createElement('dialog'); dlg.className = 'zv'; dlg.setAttribute('aria-label', 'تصاویر محصول');
    dlg.innerHTML = '<div class="zv-bg"></div><div class="zv-stage"><img alt=""></div><div class="zv-ui"><button type="button" class="zv-x" aria-label="بستن"><svg class="a" viewBox="0 0 16 16" aria-hidden="true"><path d="m4 4 8 8M12 4l-8 8"/></svg></button>' +
      (pics.length > 1 ? '<button type="button" class="zv-a zv-prev" aria-label="تصویر قبلی">' + CH + '</button><button type="button" class="zv-a zv-next" aria-label="تصویر بعدی">' + CH + '</button><span class="zv-n" aria-live="polite"></span>' : '') + '</div>';
    document.body.appendChild(dlg);
    stage = dlg.querySelector('.zv-stage'); pic = stage.querySelector('img'); count = dlg.querySelector('.zv-n');
    dlg.querySelector('.zv-x').addEventListener('click', close);
    dlg.addEventListener('cancel', function (e) { e.preventDefault(); close(); });
    if (pics.length > 1) { dlg.querySelector('.zv-prev').addEventListener('click', function () { step(-1); }); dlg.querySelector('.zv-next').addEventListener('click', function () { step(1); }); }
    dlg.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') step(1); else if (e.key === 'ArrowRight') step(-1);
      else if (e.key === '+' || e.key === '=') zoom(to.s * 1.5, innerWidth / 2, innerHeight / 2); else if (e.key === '-') zoom(to.s / 1.5, innerWidth / 2, innerHeight / 2);
    });
    stage.addEventListener('wheel', function (e) { e.preventDefault(); zoom(to.s * Math.exp(-e.deltaY * .0022), e.clientX, e.clientY); }, { passive: false });
    window.addEventListener('resize', function () { if (dlg.open) { measure(); to.s = 1; bound(); run(); } });
    gestures();
  }
  function measure() {
    var iw = pic.naturalWidth || 4, ih = pic.naturalHeight || 5, pad = innerWidth < 861 ? 140 : 150, k = Math.min((innerWidth - (innerWidth < 861 ? 24 : 190)) / iw, (innerHeight - pad) / ih);
    fit = { w: iw * k, h: ih * k }; pic.style.width = fit.w + 'px'; pic.style.height = fit.h + 'px';
  }
  function bound() {
    to.s = clamp(to.s, 1, MAX);
    var w = fit.w * to.s, h = fit.h * to.s;
    to.x = w <= innerWidth ? (innerWidth - w) / 2 : clamp(to.x, innerWidth - w, 0);
    to.y = h <= innerHeight ? (innerHeight - h) / 2 : clamp(to.y, innerHeight - h, 0);
    stage.classList.toggle('in', to.s > 1.02);
  }
  function zoom(s, px, py) { s = clamp(s, 1, MAX); to.x = px - (px - to.x) * s / to.s; to.y = py - (py - to.y) * s / to.s; to.s = s; bound(); run(); }
  function paint() { pic.style.transform = 'translate3d(' + cur.x + 'px,' + cur.y + 'px,0) scale(' + cur.s + ')'; }
  var done = null, ease = .17;
  function run(cb) { if (cb) done = cb; if (!raf) raf = requestAnimationFrame(tick); }
  function tick() {
    var k = calm.matches ? 1 : ease;
    cur.s += (to.s - cur.s) * k; cur.x += (to.x - cur.x) * k; cur.y += (to.y - cur.y) * k; paint();
    if (Math.abs(to.s - cur.s) < .001 && Math.abs(to.x - cur.x) < .3 && Math.abs(to.y - cur.y) < .3) { cur = { s: to.s, x: to.x, y: to.y }; paint(); raf = 0; var f = done; done = null; if (f) f(); } else raf = requestAnimationFrame(tick);
  }
  function show(n) {
    i = (n + pics.length) % pics.length; var src = pics[i].querySelector('img'); pick(i);
    pic.onload = function () { if (dlg.classList.contains('on')) { measure(); bound(); run(); } };
    pic.src = src.currentSrc || src.src; pic.alt = src.alt; measure();
    var full = src.dataset.full; if (full && full !== pic.src) { var f = new Image(), at = i; f.onload = function () { if (at === i && dlg.open) pic.src = full; }; f.src = full; }
    if (count) count.textContent = fa(i + 1) + ' از ' + fa(pics.length);
  }
  function fromThumb() { var r = mainBtn.getBoundingClientRect(), s = Math.max(r.width / fit.w, r.height / fit.h); return { s: s, x: r.left + (r.width - fit.w * s) / 2, y: r.top + (r.height - fit.h * s) / 2 }; }
  function open(n) {
    if (!dlg) build();
    show(n); dlg.showModal(); document.documentElement.style.overflow = 'hidden';
    measure(); cur = fromThumb(); to = { s: 1, x: 0, y: 0 }; bound(); paint(); void dlg.offsetWidth; dlg.classList.add('on'); run();
  }
  function close() {
    if (!dlg.classList.contains('on')) return;
    dlg.classList.remove('on'); to = fromThumb(); stage.classList.remove('in');
    var end = function () { done = null; dlg.close(); document.documentElement.style.overflow = ''; mainBtn.focus({ preventScroll: true }); };
    run(end); setTimeout(function () { if (dlg.open && !dlg.classList.contains('on')) end(); }, 650);
  }
  function step(d) {
    if (pics.length < 2) return;
    var side = d > 0 ? 1 : -1; show(i + d); to = { s: 1, x: 0, y: 0 }; bound(); cur = { s: 1, x: to.x - side * 120, y: to.y }; pic.style.opacity = 0; paint(); void pic.offsetWidth;
    pic.style.transition = 'opacity .35s'; pic.style.opacity = 1; run();
  }
  function gestures() {
    var P = new Map(), start = null, moved = false, last = 0, pinch = null;
    stage.addEventListener('pointerdown', function (e) {
      stage.setPointerCapture(e.pointerId); P.set(e.pointerId, { x: e.clientX, y: e.clientY }); moved = P.size > 1 ? true : false;
      start = { x: e.clientX, y: e.clientY, tx: to.x, ty: to.y, t: Date.now() };
      if (P.size === 2) { var a = Array.from(P.values()); pinch = { d: Math.hypot(a[0].x - a[1].x, a[0].y - a[1].y), s: to.s }; }
    });
    stage.addEventListener('pointermove', function (e) {
      if (!P.has(e.pointerId)) return; P.set(e.pointerId, { x: e.clientX, y: e.clientY });
      if (P.size === 2 && pinch) { var a = Array.from(P.values()); ease = .4; zoom(pinch.s * Math.hypot(a[0].x - a[1].x, a[0].y - a[1].y) / pinch.d, (a[0].x + a[1].x) / 2, (a[0].y + a[1].y) / 2); return; }
      if (!start) return; var dx = e.clientX - start.x, dy = e.clientY - start.y; if (Math.abs(dx) + Math.abs(dy) > 8) moved = true;
      if (!moved) return; ease = .4; to.x = start.tx + dx; to.y = start.ty + dy;
      if (to.s > 1.02) bound(); else if (Math.abs(dx) > Math.abs(dy)) to.y = start.ty;
      run();
    });
    function up(e) {
      if (!P.has(e.pointerId)) return; P.delete(e.pointerId); ease = .17;
      if (P.size) { var r = Array.from(P.values())[0]; pinch = null; start = { x: r.x, y: r.y, tx: to.x, ty: to.y, t: Date.now() }; moved = true; return; }
      pinch = null; var dx = e.clientX - start.x, dy = e.clientY - start.y;
      if (to.s <= 1.02) {
        if (moved && Math.abs(dx) > 70 && Math.abs(dx) > Math.abs(dy) && pics.length > 1) { step(dx > 0 ? 1 : -1); start = null; return; }
        if (moved && dy > 110 && Math.abs(dy) > Math.abs(dx)) { start = null; close(); return; }
        bound(); run();
      }
      if (!moved && e.type === 'pointerup') {
        var r2 = pic.getBoundingClientRect(), inside = e.clientX > r2.left && e.clientX < r2.right && e.clientY > r2.top && e.clientY < r2.bottom;
        if (!inside) close(); else if (e.pointerType === 'mouse') zoom(to.s > 1.02 ? 1 : 2.4, e.clientX, e.clientY);
        else { var now = Date.now(); if (now - last < 320) { zoom(to.s > 1.02 ? 1 : 2.4, e.clientX, e.clientY); last = 0; } else last = now; }
      }
      start = null;
    }
    stage.addEventListener('pointerup', up); stage.addEventListener('pointercancel', up);
  }
})();
