(() => {
  if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js').catch(() => {});
  document.querySelectorAll('[data-lazy-bg]').forEach((el) => {
    const io = new IntersectionObserver(([entry]) => { if (entry.isIntersecting) { el.style.backgroundImage = `url(${el.dataset.lazyBg})`; io.disconnect(); } });
    io.observe(el);
  });
})();
