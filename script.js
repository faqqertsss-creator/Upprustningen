document.addEventListener('DOMContentLoaded', () => {
  const els = document.querySelectorAll('.reveal');

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    els.forEach((el) => el.classList.add('active'));
    return;
  }

  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const el = entry.target;
            const delay = Number(el.dataset.delay || 0);
            setTimeout(() => el.classList.add('active'), delay);
            io.unobserve(el);
          }
        });
      },
      { threshold: 0.15 }
    );

    els.forEach((el) => io.observe(el));
  } else {
    const onScroll = () => {
      const wh = window.innerHeight;
      els.forEach((el) => {
        const top = el.getBoundingClientRect().top;
        if (top < wh - 100) el.classList.add('active');
      });
    };
    window.addEventListener('scroll', onScroll);
    onScroll();
  }
});
