/* Golgun — avoid list (per visitor, cookie), shop filters, add-to-bag via WooCommerce AJAX. */
(function () {
  'use strict';
  var KEY = 'golgun_avoid';
  var DEFAULTS = (window.GG && GG.defaults) || [];
  var encoder = new TextEncoder();
  function cleanTerms(list) {
    var terms = [];
    if (!Array.isArray(list)) return terms;
    list.slice(0, 12).forEach(function (value) {
      if (typeof value !== 'string') return;
      var term = value.trim().toLowerCase();
      if (term && encoder.encode(term).length <= 64 && terms.indexOf(term) === -1) terms.push(term);
    });
    return terms;
  }
  function cookieValue() {
    var match = document.cookie.match(/(?:^|;\s*)golgun_avoid=([^;]*)/);
    return match ? match[1] : null;
  }
  function read() {
    var raw = cookieValue();
    if (raw === null) return cleanTerms(DEFAULTS);
    if (raw.length > 3072) return [];
    try { return cleanTerms(JSON.parse(decodeURIComponent(raw))); }
    catch (e) { return []; }
  }
  function write(list) {
    var clean = cleanTerms(list);
    var secure = location.protocol === 'https:' ? '; Secure' : '';
    var value = clean.length ? encodeURIComponent(JSON.stringify(clean)) : '';
    document.cookie = KEY + '=' + value + '; Path=/; Max-Age=' + (clean.length ? 2592000 : 0) + '; SameSite=Lax' + secure;
  }
  // Reissue old cookies with the shorter lifetime and HTTPS restriction on the first HTTPS visit.
  if (cookieValue() !== null) write(read());

  function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); }
  var FA = '۰۱۲۳۴۵۶۷۸۹';
  function fa(n) { return String(n).replace(/\d/g, function (d) { return FA[+d]; }); }

  function paintAvoid() {
    var list = read();
    document.querySelectorAll('[data-avoid-count]').forEach(function (el) { el.textContent = fa(list.length); });
    document.querySelectorAll('[data-avoid-chips]').forEach(function (box) {
      box.innerHTML = list.map(function (a) {
        return '<button type="button" class="chip on" data-a="' + esc(a) + '">' + esc(a) + ' <span class="x">✕</span></button>';
      }).join('') + (box.closest('form') ? '' : '<form class="add-avoid" data-add-avoid><input placeholder="نام ترکیب، مثلاً الکل" aria-label="نام ترکیبی که به آن حساسیت دارید"><button type="submit" class="chip">افزودن</button></form>');
    });
    filterShop();
  }

  window.ggAvoidAdd = function (v) { write(read().concat([v])); paintAvoid(); };

  document.addEventListener('click', function (e) {
    var chip = e.target.closest('[data-a]');
    if (chip && chip.closest('[data-avoid-chips]')) {
      write(read().filter(function (x) { return x !== chip.dataset.a; })); paintAvoid(); return;
    }
    var add = e.target.closest('.card .add[data-add]');
    if (add) {
      e.preventDefault();
      var fd = new FormData(); fd.append('product_id', add.dataset.add); fd.append('quantity', 1);
      fetch((window.wc_add_to_cart_params ? wc_add_to_cart_params.wc_ajax_url.replace('%%endpoint%%', 'add_to_cart') : '/?wc-ajax=add_to_cart'), { method: 'POST', body: fd, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (j) {
          var f = j.fragments || {}, html = f['[data-bag-count]'];
          if (html) document.querySelectorAll('[data-bag-count]').forEach(function (el) { el.outerHTML = html; });
          toast(j.error ? 'این محصول به سبد خرید اضافه نشد.' : 'به سبد خرید اضافه شد.');
        })
        .catch(function () { toast('اتصال برقرار نشد، دوباره امتحان کنید.'); });
    }
  });
  document.addEventListener('submit', function (e) {
    if (e.target.matches('[data-add-avoid]')) {
      e.preventDefault();
      var v = e.target.querySelector('input').value.trim();
      if (v) write(read().concat([v])); paintAvoid(); e.target.reset();
    }
    if (e.target.matches('[data-sub]')) {
      e.preventDefault(); var form = e.target;
      var body = new FormData(form); body.set('gg_ajax', '1');
      fetch(form.getAttribute('action'), { method: 'POST', body: body, credentials: 'same-origin' })
        .then(function (r) { if (!r.ok) throw new Error('Subscription failed'); return r.json(); })
        .then(function (result) { if (!result.success) throw new Error('Subscription failed'); toast('ممنون؛ ایمیل شما ثبت شد.'); form.reset(); })
        .catch(function () { toast('ثبت نشد، دوباره امتحان کنید.'); });
    }
  });

  var toastEl, toastT;
  function toast(msg) {
    if (!toastEl) { toastEl = document.createElement('div'); toastEl.className = 'toast'; toastEl.setAttribute('role', 'status'); document.body.appendChild(toastEl); }
    toastEl.textContent = msg; void toastEl.offsetWidth; toastEl.classList.add('show');
    clearTimeout(toastT); toastT = setTimeout(function () { toastEl.classList.remove('show'); }, 2400);
  }

  // shop filters: concern, category (already server-side), hide, sort
  var state = { concern: '', hide: false, sort: 'fit' };
  function filterShop() {
    var grid = document.getElementById('grid'); if (!grid) return;
    var avoid = read();
    var cards = Array.prototype.slice.call(grid.querySelectorAll('.card'));
    cards.forEach(function (c) {
      var fits = c.dataset.fits === '1';
      var hidden = state.hide && !fits;
      c.hidden = hidden;
    });
    var visible = cards.filter(function (c) { return !c.hidden; });
    var keyFn = {
      fit: function (c) { return c.dataset.fits === '1' ? 0 : 1; },
      low: function (c) { return +c.dataset.price || 0; },
      high: function (c) { return -(+c.dataset.price || 0); },
      short: function (c) { return +c.dataset.inci || 0; }
    }[state.sort];
    if (grid.dataset.sort !== 'server') visible.sort(function (a, b) { return keyFn(a) - keyFn(b); }).forEach(function (c) { grid.appendChild(c); });
    var count = document.getElementById('count');
    if (count) count.textContent = fa(state.hide ? visible.length : (+count.dataset.total || visible.length)) + ' محصول';
  }
  document.addEventListener('change', function (e) {
    if (e.target.id === 'sale') location.href = e.target.checked ? e.target.dataset.on : e.target.dataset.off;
    if (e.target.id === 'sort') {
      var v = e.target.value, base = e.target.dataset.base, grid = document.getElementById('grid');
      if (v === 'price' || v === 'price-desc' || v === 'date') location.href = base + (base.indexOf('?') < 0 ? '?' : '&') + 'orderby=' + v;
      else if (grid && grid.dataset.sort === 'server') location.href = base; // back to the default order
      else { state.sort = v; filterShop(); }
    }
  });

  // product page quantity stepper
  document.addEventListener('click', function (e) {
    var b = e.target.closest('.qty [data-d]'); if (!b) return;
    var inp = b.parentNode.querySelector('input');
    inp.value = Math.max(1, (+inp.value || 1) + (b.dataset.d === '+' ? 1 : -1));
    inp.dispatchEvent(new Event('change', { bubbles: true }));
  });

  // bag: a new quantity is saved by itself, shortly after the last tap
  var bag = document.querySelector('.woocommerce-cart-form');
  if (bag) {
    var upd = bag.querySelector('[data-update]'), timer;
    upd.hidden = true; upd.style.display = 'none';
    bag.addEventListener('change', function (e) {
      if (!e.target.closest('.qty')) return;
      clearTimeout(timer); timer = setTimeout(function () { var h = document.createElement('input'); h.type = 'hidden'; h.name = 'update_cart'; h.value = '1'; bag.appendChild(h);
        bag.classList.add('busy'); HTMLFormElement.prototype.submit.call(bag); // past WooCommerce's own script, which only knows its own markup
      }, 700);
    });
  }


  // home filter counter
  var fitCount = document.querySelector('[data-fit-count]');
  if (fitCount) {
    var total = document.querySelectorAll('#filter .card').length;
    var fit = document.querySelectorAll('#filter .card[data-fits="1"]').length;
    fitCount.textContent = fa(fit) + '/' + fa(total);
  }
  paintAvoid();

  /* Home: formula tabs, hide toggle, discovery builder list, Enter-to-add in the finder; reload cards after avoid-list edits. */
  document.addEventListener('click', function (e) {
    var t = e.target.closest('[data-formula]'); if (!t) return;
    document.querySelectorAll('[data-formula]').forEach(function (b) { b.setAttribute('aria-selected', b === t ? 'true' : 'false'); });
    document.querySelectorAll('[data-formula-panel]').forEach(function (p) { p.hidden = p.dataset.formulaPanel !== t.dataset.formula; });
  });
  document.addEventListener('change', function (e) {
    if (!e.target.matches('[data-home-hide]')) return;
    var on = e.target.checked;
    e.target.closest('.toggle').classList.toggle('on', on);
    document.querySelectorAll('#filter .card').forEach(function (c) { c.hidden = on && c.dataset.fits !== '1'; });
  });
  var inp = document.querySelector('[data-avoid-input]');
  if (inp) inp.addEventListener('keydown', function (e) {
    if (e.key !== 'Enter') return; e.preventDefault();
    var v = inp.value.trim(); if (!v) return;
    window.ggAvoidAdd(v); schedule(); inp.value = '';
  });
  var b = document.querySelector('[data-builder-avoid]');
  function paintBuilder() {
    if (!b) return;
    var chips = read().map(function (term) {
      var chip = document.createElement('span');
      chip.className = 'chip on';
      chip.style.height = '26px';
      chip.style.fontSize = '12px';
      chip.textContent = term;
      return chip;
    });
    b.replaceChildren(...chips);
  }
  paintBuilder();
  // cards are rendered on the server from the avoid cookie: refresh them after a change
  var t;
  document.addEventListener('click', function (e) { if (e.target.closest('[data-avoid-chips] [data-a]')) schedule(); });
  document.addEventListener('submit', function (e) { if (e.target.matches('[data-add-avoid]')) schedule(); });
  function schedule() { if (!document.querySelector('.card')) { paintBuilder(); return; } clearTimeout(t); t = setTimeout(function () { location.reload(); }, 350); }
})();

/* Account: sign-in / create-account tabs */
document.addEventListener('click', function (e) {
  var b = e.target.closest('.auth-tabs [data-tab]'); if (!b) return;
  document.querySelectorAll('.auth-tabs [data-tab]').forEach(function (x) { x.setAttribute('aria-selected', x === b ? 'true' : 'false'); });
  document.querySelectorAll('[data-auth]').forEach(function (f) { f.hidden = f.dataset.auth !== b.dataset.tab; });
});

/* FAQ: boxes open and close softly; the search box filters them. */
(function () {
  'use strict';
  var calm = window.matchMedia('(prefers-reduced-motion:reduce)');
  function set(d, open) {
    var sum = d.querySelector('summary'), run = d._run, from = d.offsetHeight;
    if (run) run.cancel();
    d.classList.toggle('is-open', open);
    if (open) d.open = true;
    d.style.height = '';
    var to = open ? d.offsetHeight : sum.offsetHeight;
    if (calm.matches || !d.animate) { d.open = open; return; }
    d.style.overflow = 'hidden';
    var a = d._run = d.animate([{ height: from + 'px' }, { height: to + 'px' }], { duration: Math.min(620, 320 + Math.abs(to - from) * 1.1), easing: 'cubic-bezier(.25,.8,.25,1)' });
    a.onfinish = function () { d.open = open; d.style.overflow = ''; d._run = null; };
  }
  document.querySelectorAll('details.qa').forEach(function (d) {
    d.classList.toggle('is-open', d.open);
    d.addEventListener('toggle', function () { if (!d._run) d.classList.toggle('is-open', d.open); }); // opened by the browser (find in page, text link)
  });
  document.addEventListener('click', function (e) {
    var sum = e.target.closest('details.qa>summary'); if (!sum) return;
    e.preventDefault(); var d = sum.parentNode; set(d, !d.classList.contains('is-open'));
  });
  var box = document.getElementById('faq-search'), root = document.querySelector('[data-faq]');
  if (!box || !root) return;
  function norm(s) { return s.replace(/\u200c/g, ' ').replace(/[\u064b-\u065f\u0670]/g, '').replace(/[ؤ]/g, 'و').replace(/[ئ]/g, 'ی').replace(/[۰-۹]/g, function (d) { return d.charCodeAt(0) - 1776; }).replace(/[؟?،,.:؛«»()\-]/g, ' ').replace(/ي/g, 'ی').replace(/ك/g, 'ک').replace(/[أإآ]/g, 'ا').replace(/\s+/g, ' ').trim().toLowerCase(); }
  box.addEventListener('input', function () {
    var q = norm(box.value), words = q ? q.split(' ') : [], any = false;
    root.querySelectorAll('.faq-group').forEach(function (g) {
      var hit = false, head = norm(g.querySelector('.faq-h').textContent) + ' ';
      g.querySelectorAll('.qa').forEach(function (d) { var t = head + norm(d.textContent), joined = t.replace(/ /g, ''), ok = words.every(function (x) { return t.indexOf(x) > -1; }) || joined.indexOf(q.replace(/ /g, '')) > -1; d.hidden = !ok; hit = hit || ok; });
      g.hidden = !hit; any = any || hit;
    });
    root.querySelector('.faq-none').hidden = any;
  });
})();
