import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

(function () {
  function initSlider(root) {
    const track = root.querySelector('[data-rev-track]');
    const prev  = root.querySelector('[data-rev-prev]');
    const next  = root.querySelector('[data-rev-next]');
    const dotsW = root.querySelector('[data-rev-dots]');
    if (!track || !prev || !next || !dotsW) return;

    const slides = Array.from(track.children);
    const total = slides.length;
    if (total <= 1) return;

    let i = 0;

    // dots
    dotsW.innerHTML = '';
    const dots = slides.map((_, idx) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'rev-dot' + (idx === 0 ? ' is-active' : '');
      b.addEventListener('click', () => { i = idx; render(); });
      dotsW.appendChild(b);
      return b;
    });

    function render() {
      track.style.transform = `translateX(${-i * 100}%)`;
      dots.forEach((d, idx) => d.classList.toggle('is-active', idx === i));
    }

    prev.addEventListener('click', () => { i = (i - 1 + total) % total; render(); });
    next.addEventListener('click', () => { i = (i + 1) % total; render(); });

    // autoplay
    let timer = setInterval(() => {
      i = (i + 1) % total;
      render();
    }, 4500);

    root.addEventListener('mouseenter', () => clearInterval(timer));
    root.addEventListener('mouseleave', () => {
      timer = setInterval(() => {
        i = (i + 1) % total;
        render();
      }, 4500);
    });

    // swipe (mobile)
    let startX = null;
    track.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
    track.addEventListener('touchend', (e) => {
      if (startX === null) return;
      const endX = e.changedTouches[0].clientX;
      const dx = endX - startX;
      startX = null;
      if (Math.abs(dx) > 45) {
        if (dx < 0) next.click();
        else prev.click();
      }
    }, { passive: true });

    render();
  }

  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-rev-slider]').forEach(initSlider);
  });
})();
