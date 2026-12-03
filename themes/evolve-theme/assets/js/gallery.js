/* Evolve Theme - gallery.js
   Starts the GLightbox lightbox on the product gallery page. */
(function () {
  function init() {
    if (typeof GLightbox === 'undefined') { return; }

    GLightbox({
      selector: '.glightbox',
      touchNavigation: true,   // swipe on phones
      keyboardNavigation: true, // arrow keys and Esc
      loop: true,
      zoomable: true,
      draggable: true
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();