/**
 * S.R TECH WINDOW – Core UI interactions
 */
(function () {
  'use strict';

  document.documentElement.classList.add('js-ready');

  // Hero background video — muted/inline for mobile + desktop autoplay
  (function initHeroVideo() {
    const media = document.querySelector('[data-hero-media]') || document.querySelector('.hero__media');
    const video = media && media.querySelector('.hero__video');
    if (!media || !video) return;

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduceMotion) {
      video.removeAttribute('autoplay');
      try { video.pause(); } catch (err) {}
      media.classList.remove('is-video-ready');
      return;
    }

    let ready = false;

    function markReady() {
      if (ready) return;
      ready = true;
      media.classList.add('is-video-ready');
    }

    function prepare() {
      video.muted = true;
      video.defaultMuted = true;
      video.volume = 0;
      video.setAttribute('muted', '');
      video.playsInline = true;
      video.setAttribute('playsinline', '');
      video.setAttribute('webkit-playsinline', '');
      video.setAttribute('autoplay', '');
      video.loop = true;
    }

    function tryPlay() {
      prepare();
      const playPromise = video.play();
      if (playPromise && typeof playPromise.then === 'function') {
        playPromise.then(markReady).catch(function () {
          window.setTimeout(function () {
            prepare();
            video.play().then(markReady).catch(function () {
              media.classList.remove('is-video-ready');
              ready = false;
            });
          }, 280);
        });
      } else {
        markReady();
      }
    }

    video.addEventListener('playing', markReady);
    video.addEventListener('loadeddata', function () {
      if (!video.paused) markReady();
    });
    video.addEventListener('canplay', function () {
      if (!video.paused) markReady();
    });

    // First user gesture unlock (iOS Safari / low-power mobile)
    function unlockOnce() {
      tryPlay();
      document.removeEventListener('touchstart', unlockOnce);
      document.removeEventListener('click', unlockOnce);
    }
    document.addEventListener('touchstart', unlockOnce, { once: true, passive: true });
    document.addEventListener('click', unlockOnce, { once: true });

    if (video.readyState >= 2) {
      tryPlay();
    } else {
      video.addEventListener('loadeddata', tryPlay, { once: true });
      try {
        video.load();
      } catch (err) {}
      tryPlay();
    }

    document.addEventListener('visibilitychange', function () {
      if (document.hidden) return;
      if (video.paused) tryPlay();
    });

    // Resume when returning to viewport on mobile scroll
    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            if (video.paused) tryPlay();
          } else {
            try { video.pause(); } catch (err) {}
          }
        });
      }, { threshold: 0.2 });
      io.observe(media);
    }
  })();

  const header = document.getElementById('site-header');
  const navToggle = document.getElementById('nav-toggle');
  const navMenu = document.getElementById('nav-menu');
  const navOverlay = document.getElementById('nav-overlay');
  const backToTop = document.getElementById('back-to-top');

  function closeNav() {
    if (!navMenu || !navToggle) return;
    navMenu.classList.remove('is-open');
    navToggle.setAttribute('aria-expanded', 'false');
    navToggle.setAttribute('aria-label', 'Open menu');
    if (navOverlay) {
      navOverlay.hidden = true;
    }
    document.body.style.overflow = '';
  }

  function openNav() {
    if (!navMenu || !navToggle) return;
    navMenu.classList.add('is-open');
    navToggle.setAttribute('aria-expanded', 'true');
    navToggle.setAttribute('aria-label', 'Close menu');
    if (navOverlay) {
      navOverlay.hidden = false;
    }
    document.body.style.overflow = 'hidden';
  }

  if (navToggle && navMenu) {
    navToggle.addEventListener('click', function () {
      if (navMenu.classList.contains('is-open')) {
        closeNav();
      } else {
        openNav();
      }
    });
  }

  const navClose = document.getElementById('nav-close');
  if (navClose) {
    navClose.addEventListener('click', closeNav);
  }

  if (navOverlay) {
    navOverlay.addEventListener('click', closeNav);
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeNav();
  });

  document.querySelectorAll('#nav-menu a').forEach(function (link) {
    link.addEventListener('click', closeNav);
  });

  // Fixed header offset + scrolled state
  function syncHeaderOffset() {
    if (!header) return;
    const height = Math.ceil(header.getBoundingClientRect().height);
    if (height > 0) {
      document.documentElement.style.setProperty('--header-offset', height + 'px');
    }
  }

  function onScroll() {
    if (header) {
      header.classList.toggle('is-scrolled', window.scrollY > 12);
      syncHeaderOffset();
    }
    if (backToTop) {
      backToTop.classList.toggle('is-visible', window.scrollY > 500);
    }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', syncHeaderOffset);
  window.addEventListener('load', syncHeaderOffset);
  syncHeaderOffset();
  onScroll();
  window.setTimeout(syncHeaderOffset, 120);
  window.setTimeout(syncHeaderOffset, 400);

  if (backToTop) {
    backToTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // FAQ accordion
  document.querySelectorAll('.faq-item__btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const item = btn.closest('.faq-item');
      const open = item.classList.contains('is-open');
      document.querySelectorAll('.faq-item.is-open').forEach(function (el) {
        el.classList.remove('is-open');
        const b = el.querySelector('.faq-item__btn');
        if (b) b.setAttribute('aria-expanded', 'false');
      });
      if (!open) {
        item.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });

  // Gallery filter + lightbox (with left/right when image opens)
  const filterBtns = document.querySelectorAll('.filter-btn');
  const galleryItems = document.querySelectorAll('.gallery-item');

  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filterBtns.forEach(function (b) { b.classList.remove('is-active'); });
      btn.classList.add('is-active');
      const filter = btn.getAttribute('data-filter') || 'all';
      galleryItems.forEach(function (item) {
        const cat = item.getAttribute('data-category') || '';
        const show = filter === 'all' || cat === filter;
        item.classList.toggle('is-hidden', !show);
      });
    });
  });

  let lightbox = document.getElementById('lightbox');
  if (!lightbox && galleryItems.length) {
    lightbox = document.createElement('div');
    lightbox.id = 'lightbox';
    lightbox.className = 'lightbox';
    lightbox.setAttribute('role', 'dialog');
    lightbox.setAttribute('aria-modal', 'true');
    lightbox.setAttribute('aria-label', 'Gallery image viewer');
    lightbox.innerHTML =
      '<button type="button" class="lightbox__close" aria-label="Close">&times;</button>' +
      '<button type="button" class="lightbox__nav lightbox__nav--prev" aria-label="Previous image">' +
        '<i class="fa-solid fa-chevron-left" aria-hidden="true"></i>' +
      '</button>' +
      '<button type="button" class="lightbox__nav lightbox__nav--next" aria-label="Next image">' +
        '<i class="fa-solid fa-chevron-right" aria-hidden="true"></i>' +
      '</button>' +
      '<figure class="lightbox__figure">' +
        '<img src="" alt="">' +
        '<figcaption class="lightbox__caption"></figcaption>' +
        '<div class="lightbox__counter" aria-live="polite"></div>' +
      '</figure>';
    document.body.appendChild(lightbox);
  }

  if (lightbox && galleryItems.length) {
    const lbImg = lightbox.querySelector('img');
    const lbClose = lightbox.querySelector('.lightbox__close');
    const lbPrev = lightbox.querySelector('.lightbox__nav--prev');
    const lbNext = lightbox.querySelector('.lightbox__nav--next');
    const lbCaption = lightbox.querySelector('.lightbox__caption');
    const lbCounter = lightbox.querySelector('.lightbox__counter');

    // Unique slides only (marquee duplicates ignored)
    const slides = [];
    const seen = {};
    galleryItems.forEach(function (item) {
      if (item.closest('[aria-hidden="true"]')) return;
      const img = item.querySelector('img');
      if (!img) return;
      const src = img.getAttribute('data-full') || img.src;
      if (!src || seen[src]) return;
      seen[src] = true;
      const overlay = item.querySelector('.gallery-item__overlay');
      slides.push({
        src: src,
        alt: img.alt || '',
        caption: overlay ? overlay.textContent.trim() : ''
      });
    });

    let currentIndex = 0;

    function showSlide(index) {
      if (!slides.length || !lbImg) return;
      currentIndex = (index + slides.length) % slides.length;
      const slide = slides[currentIndex];
      lbImg.src = slide.src;
      lbImg.alt = slide.alt;
      if (lbCaption) lbCaption.textContent = slide.caption || slide.alt;
      if (lbCounter) lbCounter.textContent = (currentIndex + 1) + ' / ' + slides.length;
    }

    function openLightbox(index) {
      showSlide(index);
      lightbox.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
      lightbox.classList.remove('is-open');
      document.body.style.overflow = '';
    }

    galleryItems.forEach(function (item) {
      item.addEventListener('click', function () {
        const img = item.querySelector('img');
        if (!img) return;
        const src = img.getAttribute('data-full') || img.src;
        let index = slides.findIndex(function (s) { return s.src === src; });
        if (index < 0) index = 0;
        openLightbox(index);
      });
    });

    if (lbPrev) {
      lbPrev.addEventListener('click', function (e) {
        e.stopPropagation();
        showSlide(currentIndex - 1);
      });
    }
    if (lbNext) {
      lbNext.addEventListener('click', function (e) {
        e.stopPropagation();
        showSlide(currentIndex + 1);
      });
    }
    if (lbClose) lbClose.addEventListener('click', closeLightbox);

    lightbox.addEventListener('click', function (e) {
      if (e.target === lightbox) closeLightbox();
    });

    document.addEventListener('keydown', function (e) {
      if (!lightbox.classList.contains('is-open')) return;
      if (e.key === 'Escape') closeLightbox();
      if (e.key === 'ArrowLeft') showSlide(currentIndex - 1);
      if (e.key === 'ArrowRight') showSlide(currentIndex + 1);
    });
  }

  // Testimonials premium swiper
  if (typeof Swiper !== 'undefined' && document.querySelector('.testimonials-swiper')) {
    new Swiper('.testimonials-swiper', {
      loop: true,
      speed: 750,
      spaceBetween: 22,
      autoplay: {
        delay: 4200,
        disableOnInteraction: false,
        pauseOnMouseEnter: true
      },
      pagination: {
        el: '.testimonials-premium__pagination',
        clickable: true
      },
      navigation: {
        nextEl: '.testimonials-premium__nav--next',
        prevEl: '.testimonials-premium__nav--prev'
      },
      breakpoints: {
        0: { slidesPerView: 1 },
        768: { slidesPerView: 2 },
        1100: { slidesPerView: 3 }
      }
    });
  }

  // Contact / hero quote form validation
  function bindEnquiryValidation(form) {
    if (!form) return;
    form.addEventListener('submit', function (e) {
      let valid = true;
      const clearErrors = function () {
        form.querySelectorAll('.field-error').forEach(function (el) { el.remove(); });
        form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
      };
      const showError = function (field, message) {
        valid = false;
        field.classList.add('is-invalid');
        const err = document.createElement('div');
        err.className = 'field-error';
        err.textContent = message;
        const premium = field.closest('[data-premium-select]');
        const host = premium || field.closest('.hero-field') || field.parentNode;
        if (premium) {
          const trigger = premium.querySelector('.premium-select__trigger');
          if (trigger) trigger.classList.add('is-invalid');
        }
        host.appendChild(err);
      };

      clearErrors();
      form.querySelectorAll('.premium-select__trigger.is-invalid').forEach(function (el) {
        el.classList.remove('is-invalid');
      });

      const name = form.querySelector('[name="full_name"]');
      const mobile = form.querySelector('[name="mobile"]');
      const email = form.querySelector('[name="email"]');
      const service = form.querySelector('[name="service"]');
      const location = form.querySelector('[name="location"]');
      const message = form.querySelector('[name="message"]');

      if (name && (!name.value.trim() || name.value.trim().length < 2)) {
        showError(name, 'Please enter your full name.');
      }
      if (mobile && !/^[6-9]\d{9}$/.test(mobile.value.replace(/\s+/g, ''))) {
        showError(mobile, 'Enter a valid 10-digit Indian mobile number.');
      }
      if (email && email.value.trim() && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
        showError(email, 'Enter a valid email address.');
      }
      if (service && !service.value) {
        showError(service, 'Please select a service.');
      }
      if (location && !location.value.trim()) {
        showError(location, 'Please enter your location.');
      }
      if (message && message.type !== 'hidden' && (!message.value.trim() || message.value.trim().length < 10)) {
        showError(message, 'Please share a short message (at least 10 characters).');
      }

      if (!valid) e.preventDefault();
    });
  }

  bindEnquiryValidation(document.getElementById('enquiry-form'));
  bindEnquiryValidation(document.getElementById('hero-quote-form'));

  // Premium custom select — fixed portal + flip so it never sits under hero features
  function initPremiumSelects() {
    function resetMenuStyles(menu) {
      menu.classList.remove('is-fixed', 'is-open-up');
      menu.style.top = '';
      menu.style.left = '';
      menu.style.width = '';
      menu.style.maxHeight = '';
      menu.style.bottom = '';
    }

    function positionMenu(trigger, menu) {
      const rect = trigger.getBoundingClientRect();
      const gap = 8;
      const pad = 12;
      const vw = window.innerWidth;
      const vh = window.innerHeight;
      const preferred = Math.min(280, vh * 0.45);
      const spaceBelow = vh - rect.bottom - gap - pad;
      const spaceAbove = rect.top - gap - pad;
      const openUp = spaceBelow < 180 && spaceAbove > spaceBelow;
      const maxH = Math.max(140, Math.min(preferred, openUp ? spaceAbove : spaceBelow));
      const width = rect.width;
      let left = rect.left;
      if (left + width > vw - pad) left = Math.max(pad, vw - pad - width);
      if (left < pad) left = pad;

      menu.classList.add('is-fixed');
      menu.classList.toggle('is-open-up', openUp);
      menu.style.width = width + 'px';
      menu.style.left = left + 'px';
      menu.style.maxHeight = maxH + 'px';

      if (openUp) {
        menu.style.top = Math.max(pad, rect.top - gap - maxH) + 'px';
      } else {
        menu.style.top = (rect.bottom + gap) + 'px';
      }
    }

    function closeWrap(wrap) {
      const trigger = wrap.querySelector('.premium-select__trigger');
      const menu = wrap.querySelector('.premium-select__menu');
      wrap.classList.remove('is-open');
      if (trigger) trigger.setAttribute('aria-expanded', 'false');
      if (menu) {
        menu.hidden = true;
        resetMenuStyles(menu);
      }
    }

    function closeAll(except) {
      document.querySelectorAll('[data-premium-select].is-open').forEach(function (wrap) {
        if (wrap !== except) closeWrap(wrap);
      });
    }

    document.querySelectorAll('[data-premium-select]').forEach(function (wrap) {
      const trigger = wrap.querySelector('.premium-select__trigger');
      const menu = wrap.querySelector('.premium-select__menu');
      const label = wrap.querySelector('.premium-select__label');
      const hidden = wrap.querySelector('input[type="hidden"]');
      const options = wrap.querySelectorAll('.premium-select__option');
      if (!trigger || !menu || !hidden) return;

      function openSelect() {
        closeAll(wrap);
        wrap.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');
        menu.hidden = false;
        positionMenu(trigger, menu);
      }

      function closeSelect() {
        closeWrap(wrap);
      }

      trigger.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        if (wrap.classList.contains('is-open')) {
          closeSelect();
        } else {
          openSelect();
        }
      });

      options.forEach(function (opt) {
        opt.addEventListener('click', function () {
          const value = opt.getAttribute('data-value') || '';
          hidden.value = value;
          if (label) label.textContent = value;
          wrap.classList.add('has-value');
          options.forEach(function (o) { o.classList.remove('is-selected'); });
          opt.classList.add('is-selected');
          trigger.classList.remove('is-invalid');
          const err = wrap.querySelector('.field-error');
          if (err) err.remove();
          closeSelect();
        });
      });
    });

    document.addEventListener('click', function (e) {
      if (!e.target.closest('[data-premium-select]')) closeAll();
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeAll();
    });

    window.addEventListener('resize', function () {
      document.querySelectorAll('[data-premium-select].is-open').forEach(function (wrap) {
        const trigger = wrap.querySelector('.premium-select__trigger');
        const menu = wrap.querySelector('.premium-select__menu');
        if (trigger && menu) positionMenu(trigger, menu);
      });
    }, { passive: true });

    window.addEventListener('scroll', function () {
      closeAll();
    }, { passive: true, capture: true });
  }

  initPremiumSelects();

  // Desktop custom cursor
  const preferFine = window.matchMedia('(pointer: fine)').matches;
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const cursor = document.getElementById('custom-cursor');
  const cursorDot = document.getElementById('custom-cursor-dot');

  if (preferFine && !reduceMotion && cursor && cursorDot && window.innerWidth >= 1024) {
    document.body.classList.add('has-custom-cursor');
    let mx = 0, my = 0, cx = 0, cy = 0;
    window.addEventListener('mousemove', function (e) {
      mx = e.clientX;
      my = e.clientY;
      cursorDot.style.transform = 'translate(' + (mx - 3) + 'px,' + (my - 3) + 'px)';
    }, { passive: true });

    function animateCursor() {
      cx += (mx - cx) * 0.18;
      cy += (my - cy) * 0.18;
      cursor.style.transform = 'translate(' + (cx - 18) + 'px,' + (cy - 18) + 'px)';
      requestAnimationFrame(animateCursor);
    }
    animateCursor();
  }

  // Fallback reveal if GSAP missing
  if (typeof gsap === 'undefined') {
    const io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-inview');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    document.querySelectorAll('[data-animate]').forEach(function (el) {
      io.observe(el);
    });
  }
})();
