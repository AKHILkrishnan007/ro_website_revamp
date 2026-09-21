/* Hotel Rohini International — main.js */

// Scroll-in reveal animations (subtle, tasteful)
document.addEventListener('DOMContentLoaded', () => {
  const revealEls = document.querySelectorAll('.reveal');

  if (!('IntersectionObserver' in window)) {
    revealEls.forEach(el => el.classList.add('revealed'));
    return;
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('revealed');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  revealEls.forEach(el => observer.observe(el));
});

// Carousel prev/next buttons — scroll the track by one card width
document.addEventListener('DOMContentLoaded', () => {
  const carousels = [
    { track: '#rooms-track', prev: '.room-prev', next: '.room-next' },
    { track: '#reviews-track', prev: '.review-prev', next: '.review-next' },
    { track: '#attr-track', prev: '.attr-prev', next: '.attr-next' }
  ];

  carousels.forEach(({ track, prev, next }) => {
    const trackEl = document.querySelector(track);
    if (!trackEl) return;

    const step = () => {
      const card = trackEl.querySelector(':scope > article, :scope > div');
      return card ? card.getBoundingClientRect().width + 28 : 400; // 28px = gap-7
    };

    document.querySelector(prev)?.addEventListener('click', () => {
      trackEl.scrollBy({ left: -step(), behavior: 'smooth' });
    });

    document.querySelector(next)?.addEventListener('click', () => {
      trackEl.scrollBy({ left: step(), behavior: 'smooth' });
    });
  });
});
