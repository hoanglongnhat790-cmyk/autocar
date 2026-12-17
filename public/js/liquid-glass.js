(() => {
  document.addEventListener('DOMContentLoaded', () => {
    const reducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
    const targets = document.querySelectorAll(
      '.car-card, .home-benefit, .admin-panel, #booking-form, section.bg-white.rounded-2xl, aside.bg-white.rounded-2xl'
    );

    targets.forEach((el) => {
      el.classList.add('lg-glass-sheen');
      if (reducedMotion) return;

      el.addEventListener('pointermove', (e) => {
        const rect = el.getBoundingClientRect();
        if (!rect.width || !rect.height) return;
        const x = ((e.clientX - rect.left) / rect.width) * 100;
        const y = ((e.clientY - rect.top) / rect.height) * 100;
        el.style.setProperty('--lg-x', `${x.toFixed(1)}%`);
        el.style.setProperty('--lg-y', `${y.toFixed(1)}%`);
      });
    });
  });
})();
