(function () {
  function initThumbnailGallery(root) {
    const galleries = root.querySelectorAll('.acf-thumbnail-gallery');

    galleries.forEach((gallery) => {
      const mainImage = gallery.querySelector('.acf-thumbnail-gallery-main-image img');
      const mainLink = gallery.querySelector('.acf-thumbnail-gallery-main-image a');
      const thumbs = gallery.querySelectorAll('.acf-thumbnail-gallery-thumbnails-thumb');

      if (!mainImage || !thumbs.length) return;

      thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
          thumbs.forEach((item) => item.classList.remove('is-active'));
          thumb.classList.add('is-active');

          const main = thumb.dataset.main;
          const full = thumb.dataset.full;
          const alt = thumb.dataset.alt || '';

          if (main) {
            mainImage.src = main;
          }

          mainImage.alt = alt;

          if (mainLink && full) {
            mainLink.href = full;
          }
        });
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initThumbnailGallery(document);
  });

  if (window.elementorFrontend && window.elementorFrontend.hooks) {
    window.elementorFrontend.hooks.addAction(
      'frontend/element_ready/acf_thumbnail_gallery.default',
      function ($scope) {
        const root = $scope && $scope[0] ? $scope[0] : document;
        initThumbnailGallery(root);
      }
    );
  }
})();
