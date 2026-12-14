(function () {
  'use strict';

  function initTextReveal() {
    const layouts = document.querySelectorAll('.gsap-text-reveal');

    if (!layouts.length) {
      return;
    }

    if (
      typeof gsap === 'undefined' ||
      typeof ScrollTrigger === 'undefined' ||
      typeof SplitText === 'undefined'
    ) {
      return;
    }

    gsap.registerPlugin(ScrollTrigger, SplitText);

    const mm = gsap.matchMedia();

    mm.add('(prefers-reduced-motion: no-preference)', () => {
      const splits = [];

      layouts.forEach(layout => {
        const elements = layout.querySelectorAll(
          '.gsap-text-reveal__text > h1, ' +
            '.gsap-text-reveal__text > h2, ' +
            '.gsap-text-reveal__text > h3, ' +
            '.gsap-text-reveal__text > p'
        );

        elements.forEach(element => {
          const split = SplitText.create(element, {
            type: 'lines',
            linesClass: 'reveal-line',
            mask: 'lines',
            autoSplit: true,

            onSplit(self) {
              return gsap.from(self.lines, {
                yPercent: 40,
                autoAlpha: 0,
                duration: 2.0,
                stagger: 0.3,
                ease: 'power3.out',

                scrollTrigger: {
                  trigger: element,
                  start: 'top 70%',
                  toggleActions: 'play none none reverse',
                  markers: false
                }
              });
            }
          });

          splits.push(split);
        });
      });

      return () => {
        splits.forEach(split => split.revert());
      };
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initTextReveal);
  } else {
    initTextReveal();
  }
})();
