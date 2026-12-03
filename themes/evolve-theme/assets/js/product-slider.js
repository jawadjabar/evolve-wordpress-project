/* Evolve Theme - product-slider.js
   Starts a Swiper slider for every [evolve_product_slider] on the page. */
(function () {
  function init() {
    if (typeof Swiper === 'undefined') { return; }

    document.querySelectorAll('[data-evolve-slider]').forEach(function (box) {
      if (box.getAttribute('data-ready')) { return; }
      box.setAttribute('data-ready', '1');

      new Swiper(box.querySelector('.swiper'), {
        slidesPerView: 1,
        spaceBetween: 24,
        rewind: true,
        grabCursor: true,
        autoplay: {
          delay: 4500,
          disableOnInteraction: false,
          pauseOnMouseEnter: true
        },
        pagination: {
          el: box.querySelector('.swiper-pagination'),
          clickable: true
        },
        navigation: {
          nextEl: box.querySelector('.slider-next'),
          prevEl: box.querySelector('.slider-prev')
        },
        breakpoints: {
          700:  { slidesPerView: 2 },
          1024: { slidesPerView: 3 }
        }
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();