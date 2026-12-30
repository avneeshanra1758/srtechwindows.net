/**
 * S.R TECH WINDOW – GSAP / ScrollTrigger animations
 * Content stays visible by default; animations only enhance.
 */
(function () {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function forceVisible() {
    document.querySelectorAll(
      '[data-animate], .feature-card, .service-card, .process-step, .area-card, .gallery-item, .section__head, .cta-band, .sidebar-cta, .intro-grid__media, .intro-grid__content, .navbar, .hero__eyebrow, .hero h1, .hero__sub, .hero__actions, .hero__actions .btn, .hero__trust-item, .hero__media img, .testimonial-card, .faq-item, .contact-info, .contact-form'
    ).forEach(function (el) {
      el.classList.add('is-inview');
      el.style.setProperty('opacity', '1', 'important');
      el.style.setProperty('visibility', 'visible', 'important');
      el.style.setProperty('transform', 'none', 'important');
    });
  }

  function init() {
    // Always keep content readable first
    forceVisible();

    if (typeof gsap === 'undefined' || reduceMotion) {
      return;
    }

    if (typeof ScrollTrigger !== 'undefined') {
      gsap.registerPlugin(ScrollTrigger);
    }

    // Hero entrance (elements already visible — animate from slightly below)
    const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });

    const heroMediaEl = document.querySelector('.hero__video') || document.querySelector('.hero__fallback') || document.querySelector('.hero__media img');
    if (heroMediaEl) {
      heroTl.fromTo(
        heroMediaEl,
        { scale: 1.06 },
        { scale: 1, duration: 1.35, ease: 'power2.out', clearProps: 'transform' },
        0
      );
    }

    heroTl
      .from('.hero__badge, .hero__eyebrow', { y: 18, duration: 0.5, clearProps: 'transform' }, 0.15)
      .from('.hero h1', { y: 26, duration: 0.65, clearProps: 'transform' }, 0.22)
      .from('.hero__sub', { y: 18, duration: 0.55, clearProps: 'transform' }, 0.34)
      .from('.hero__actions .btn', { y: 14, duration: 0.45, stagger: 0.08, clearProps: 'transform' }, 0.42)
      .from('.hero-quote-card', { y: 28, duration: 0.7, clearProps: 'transform' }, 0.35)
      .from('.hero-feature', { y: 16, duration: 0.45, stagger: 0.08, clearProps: 'transform' }, 0.55);

    // Soft scroll reveals — never start from opacity 0
    gsap.utils.toArray('[data-animate]').forEach(function (el) {
      gsap.from(el, {
        y: 22,
        duration: 0.65,
        ease: 'power2.out',
        clearProps: 'transform',
        scrollTrigger: {
          trigger: el,
          start: 'top 92%',
          toggleActions: 'play none none none',
          once: true
        }
      });
    });

    document.querySelectorAll('.services-grid, .cards-grid, .why-premium__grid, .process-grid, .process-premium__track, .areas-grid, .gallery-grid').forEach(function (grid) {
      const cards = grid.children;
      if (!cards.length) return;
      gsap.from(cards, {
        y: 26,
        duration: 0.55,
        stagger: 0.06,
        ease: 'power2.out',
        clearProps: 'transform',
        scrollTrigger: {
          trigger: grid,
          start: 'top 90%',
          toggleActions: 'play none none none',
          once: true
        }
      });
    });

    gsap.utils.toArray('.intro-grid__media img, .about-premium__frame img, .service-detail__media img').forEach(function (img) {
      gsap.from(img, {
        scale: 1.06,
        duration: 0.9,
        ease: 'power2.out',
        clearProps: 'transform',
        scrollTrigger: {
          trigger: img,
          start: 'top 90%',
          once: true
        }
      });
    });

    // Safety net: if anything still got stuck, restore after refresh
    window.setTimeout(forceVisible, 1200);
    window.addEventListener('load', function () {
      if (typeof ScrollTrigger !== 'undefined') {
        ScrollTrigger.refresh();
      }
      forceVisible();
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      setTimeout(init, 30);
    });
  } else {
    setTimeout(init, 30);
  }
})();
