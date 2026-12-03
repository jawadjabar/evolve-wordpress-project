/* Evolve Theme - shop.js: filters, search, sorting, Load More (AJAX) */
(function () {
  var grid = document.getElementById('productGrid');
  if (!grid || typeof evolveShop === 'undefined') { return; }

  var form    = document.getElementById('shopFilters');
  var search  = document.getElementById('shopSearch');
  var sort    = document.getElementById('shopSort');
  var clear   = document.getElementById('clearFilters');
  var more    = document.getElementById('loadMore');
  var moreBox = document.getElementById('loadMoreWrap');
  var count   = document.getElementById('shopCount');

  var page  = 1;
  var reqId = 0;     // ignores old responses if the user changes filters quickly
  var timer = null;

  function request(nextPage, append) {
    var id = ++reqId;

    var fd = new FormData(form);              // cat[] and price[]
    fd.append('action', 'evolve_load_products');
    fd.append('nonce', evolveShop.nonce);
    fd.append('paged', nextPage);
    fd.append('s', search.value.trim());
    fd.append('orderby', sort.value);

    grid.classList.add('is-loading');
    more.disabled = true;

    fetch(evolveShop.ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (id !== reqId) { return; }
        if (!res.success) { throw new Error('Request failed'); }

        if (append) {
          grid.insertAdjacentHTML('beforeend', res.data.html);
        } else {
          grid.innerHTML = res.data.html;
        }

        page = nextPage;
        count.textContent = res.data.count_text;
        moreBox.style.display = res.data.has_more ? '' : 'none';
      })
      .catch(function () {
        if (id === reqId) { count.textContent = 'Something went wrong. Please try again.'; }
      })
      .then(function () {
        if (id === reqId) {
          grid.classList.remove('is-loading');
          more.disabled = false;
        }
      });
  }

  // Any checkbox change
  form.addEventListener('change', function () { request(1, false); });
  form.addEventListener('submit', function (e) { e.preventDefault(); });

  // Sorting
  sort.addEventListener('change', function () { request(1, false); });

  // Search (waits 400ms after typing stops)
  search.addEventListener('input', function () {
    clearTimeout(timer);
    timer = setTimeout(function () { request(1, false); }, 400);
  });

  // Load more
  more.addEventListener('click', function () { request(page + 1, true); });

  // Clear everything
  clear.addEventListener('click', function () {
    form.reset();
    search.value = '';
    sort.value = 'date';
    request(1, false);
  });
})();