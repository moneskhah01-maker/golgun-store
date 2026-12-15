/* Product page: the chosen shade fills in its variation and name (and its price, when shades cost differently).
   Without this script the form still works: WooCommerce finds the variation from the chosen shade. */
(function () {
  'use strict';
  document.querySelectorAll('[data-opts]').forEach(function (form) {
    var vid = form.querySelector('[data-vid]');
    var label = form.querySelector('[data-opt-name]');
    var price = document.querySelector('.pdp-top .price');
    var first = price ? price.innerHTML : '';
    function pick(r) {
      vid.value = r ? r.dataset.vid : '';
      if (label) {
        label.textContent = r ? r.dataset.title : 'یک رنگ را انتخاب کنید';
        label.classList.toggle('on', !!r);
      }
      if (price && form.hasAttribute('data-opts-price')) price.innerHTML = r ? r.dataset.price : first;
    }
    ['change', 'click'].forEach(function (type) {
      form.addEventListener(type, function (e) {
        if (e.target.matches('input[type=radio]') && e.target.checked) pick(e.target);
      });
    });
    form.addEventListener('submit', function (e) {
      var r = form.querySelector('input[type=radio]:checked');
      if (r) vid.value = r.dataset.vid;
      if (!r) {
        e.preventDefault();
        var open = form.querySelector('input[type=radio]:not(:disabled)');
        if (label) { label.textContent = 'لطفاً اول رنگ را انتخاب کنید'; label.classList.remove('on'); }
        if (open) open.focus();
      }
    });
    pick(form.querySelector('input[type=radio]:checked'));
  });
})();
