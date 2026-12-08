(function () {
  'use strict';

  const particles = document.getElementById('particles-js');

  if (particles && typeof particlesJS !== 'undefined' && particles.dataset.config) {
    particlesJS.load('particles-js', particles.dataset.config);
  }
})();
