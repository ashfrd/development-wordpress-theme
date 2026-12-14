/* global gsap, ScrollTrigger */
(function () {
  'use strict';

  // GSAP is only enqueued on the Code Experiment GSAP template.
  if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
    return;
  }

  gsap.registerPlugin(ScrollTrigger);

  document.addEventListener('DOMContentLoaded', function () {
    // Your GSAP code here
  });
})();
