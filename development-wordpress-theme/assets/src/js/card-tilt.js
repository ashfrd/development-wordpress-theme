document.querySelectorAll('.card--tilt').forEach(card => {
  const maxTilt = 4;
  const ease = 0.12;
  const hoverScale = 1.02;

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  if (reducedMotion.matches) return;

  const current = { x: 0, y: 0, scale: 1, lift: 0 };
  const target = { x: 0, y: 0, scale: 1, lift: 0 };

  let frame = null;
  let cardRect = null;

  const animate = () => {
    Object.keys(current).forEach(key => {
      current[key] += (target[key] - current[key]) * ease;
    });

    card.style.setProperty('--tilt-x', `${current.x}deg`);
    card.style.setProperty('--tilt-y', `${current.y}deg`);
    card.style.setProperty('--card-scale', current.scale);
    card.style.setProperty('--card-lift', `${current.lift}px`);

    const moving = Object.keys(current).some(key => {
      return Math.abs(target[key] - current[key]) > 0.001;
    });

    frame = moving ? requestAnimationFrame(animate) : null;
  };

  const startAnimation = () => {
    if (frame === null) {
      frame = requestAnimationFrame(animate);
    }
  };

  card.addEventListener('pointerenter', e => {
    if (e.pointerType !== 'mouse') return;

    // Capture the original bounds before tilting.
    cardRect = card.getBoundingClientRect();

    const hoverLift = parseFloat(getComputedStyle(card).getPropertyValue('--hover-lift'));

    target.scale = hoverScale;
    target.lift = Number.isFinite(hoverLift) ? hoverLift : -2;

    card.style.setProperty('--shine-opacity', '1');

    startAnimation();
  });

  card.addEventListener('pointermove', e => {
    if (e.pointerType !== 'mouse' || !cardRect) return;

    const x = Math.max(0, Math.min(1, (e.clientX - cardRect.left) / cardRect.width));

    const y = Math.max(0, Math.min(1, (e.clientY - cardRect.top) / cardRect.height));

    target.x = (0.5 - y) * 2 * maxTilt;
    target.y = (x - 0.5) * 2 * maxTilt;

    card.style.setProperty('--mouse-x', `${x * 100}%`);
    card.style.setProperty('--mouse-y', `${y * 100}%`);

    startAnimation();
  });

  card.addEventListener('pointerleave', () => {
    cardRect = null;

    target.x = 0;
    target.y = 0;
    target.scale = 1;
    target.lift = 0;

    card.style.setProperty('--shine-opacity', '0');

    startAnimation();
  });
});
