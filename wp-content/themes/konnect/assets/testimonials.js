(() => {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  for (const section of document.querySelectorAll('[data-kvm-testimonials]')) {
    const track = section.querySelector('.kvm-testimonials-quotes');
    const actions = section.querySelector('.kvm-testimonials-actions');
    if (!track || !actions || track.children.length < 2) continue;

    const slides = [...track.children];
    const previous = actions.querySelector('[data-testimonial-step="-1"]');
    const next = actions.querySelector('[data-testimonial-step="1"]');
    const status = actions.querySelector('[data-testimonial-status]');
    if (!previous || !next || !status) continue;
    let active = 0;
    let scrollFrame = 0;

    function syncControls(announce = false) {
      previous.setAttribute('aria-disabled', String(active === 0));
      next.setAttribute('aria-disabled', String(active === slides.length - 1));
      if (announce) status.textContent = `Slide ${active + 1} of ${slides.length}`;
    }

    function goTo(index, animate = true) {
      const slide = slides[index];
      if (!slide) return;
      track.scrollTo({ left: slide.offsetLeft, behavior: animate && !reducedMotion.matches ? 'smooth' : 'instant' });
    }

    previous.addEventListener('click', () => goTo(active - 1));
    next.addEventListener('click', () => goTo(active + 1));
    track.addEventListener('keydown', (event) => {
      if (event.target !== track || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
      const destinations = { ArrowLeft: active - 1, ArrowRight: active + 1, Home: 0, End: slides.length - 1 };
      if (!Object.hasOwn(destinations, event.key)) return;
      event.preventDefault();
      goTo(destinations[event.key]);
    });

    track.addEventListener('scroll', () => {
      if (scrollFrame) return;
      scrollFrame = window.requestAnimationFrame(() => {
        scrollFrame = 0;
        let nearest = active;
        let shortest = Infinity;
        slides.forEach((slide, index) => {
          const distance = Math.abs(slide.offsetLeft - track.scrollLeft);
          if (distance >= shortest) return;
          shortest = distance;
          nearest = index;
        });
        if (nearest === active) return;
        active = nearest;
        syncControls(true);
      });
    }, { passive: true });

    section.classList.add('is-carousel-ready');
    track.tabIndex = 0;
    track.setAttribute('aria-labelledby', section.getAttribute('aria-labelledby'));
    syncControls();
    actions.hidden = false;
  }
})();
