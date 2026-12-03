/* Evolve Theme - notices.js
   - AJAX add to cart for the shop and slider cards (.evolve-ajax-add)
   - Pop-up messages that close by themselves */
(function () {
  var box = document.getElementById('evolveToasts');
  if (!box || typeof evolveNotices === 'undefined') { return; }

  function dismiss(toast) {
    if (!toast || !toast.parentNode) { return; }
    toast.classList.add('is-leaving');
    setTimeout(function () {
      if (toast.parentNode) { toast.parentNode.removeChild(toast); }
    }, 300);
  }

  function schedule(toast, isError) {
    setTimeout(function () { dismiss(toast); }, isError ? 9000 : 6000);
  }

  function show(html, isError) {
    var toast = document.createElement('div');
    toast.className = 'evolve-toast';
    toast.innerHTML = html +
      '<button type="button" class="evolve-toast__close" aria-label="Close message">&times;</button>';
    box.appendChild(toast);
    schedule(toast, isError);
  }

  // Messages that were already on the page when it loaded
  box.querySelectorAll('.evolve-toast').forEach(function (toast) {
    schedule(toast, !!toast.querySelector('.woocommerce-error'));
  });

  // Close button
  box.addEventListener('click', function (e) {
    var close = e.target.closest('.evolve-toast__close');
    if (close) { dismiss(close.closest('.evolve-toast')); }
  });

  // Add to cart (works for cards added later by "Load More" too)
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.evolve-ajax-add');
    if (!btn) { return; }

    e.preventDefault();
    if (btn.classList.contains('is-loading')) { return; }

    var label = btn.textContent;
    btn.classList.add('is-loading');
    btn.textContent = evolveNotices.adding;

    var fd = new FormData();
    fd.append('action', 'evolve_add_to_cart');
    fd.append('nonce', evolveNotices.nonce);
    fd.append('product_id', btn.getAttribute('data-product_id'));

    fetch(evolveNotices.ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        var html = res && res.data && res.data.html;

        if (html) {
          show(html, !res.success);
        } else if (!res.success) {
          show('<div class="woocommerce-error" role="alert">' + evolveNotices.error + '</div>', true);
        }

                btn.textContent = res.success ? evolveNotices.added : label;

        // Update the cart number in the header menu
        if (res.success && res.data && typeof res.data.cart_count !== 'undefined') {
          document.querySelectorAll('.js-cart-count').forEach(function (el) {
            el.textContent = res.data.cart_count;
            el.setAttribute('data-count', res.data.cart_count);
          });
        }
      })
      .catch(function () {
        show('<div class="woocommerce-error" role="alert">' + evolveNotices.error + '</div>', true);
        btn.textContent = label;
      })
      .then(function () {
        btn.classList.remove('is-loading');
        setTimeout(function () { btn.textContent = label; }, 1800);
      });
  });
})();