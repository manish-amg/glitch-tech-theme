/**
 * Glitch Tech — GSAP Animations
 * Requires: GSAP, ScrollTrigger, Lenis
 * Handles: smooth scroll, scroll reveals, counters, parallax, hero sequence
 */

document.addEventListener('DOMContentLoaded', function() {
  'use strict';

  // Guard: only run if GSAP and Lenis are loaded
  if (typeof gsap === 'undefined') return;

  // =========================================================
  // LENIS SMOOTH SCROLL
  // =========================================================
  let lenis;
  if (typeof Lenis !== 'undefined') {
    lenis = new Lenis({
      duration:        1.2,
      easing:          (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
      smoothWheel:     true,
      touchMultiplier: 2,
    });

    if (typeof ScrollTrigger !== 'undefined') {
      // Let GSAP ticker drive Lenis — prevents double-RAF jitter
      lenis.on('scroll', ScrollTrigger.update);
      gsap.ticker.add((time) => lenis.raf(time * 1000));
      gsap.ticker.lagSmoothing(0);
    } else {
      // Fallback RAF loop only when GSAP is absent
      (function raf(time) { lenis.raf(time); requestAnimationFrame(raf); })(0);
    }
  }

  // =========================================================
  // GSAP SCROLLTRIGGER SETUP
  // =========================================================
  if (typeof ScrollTrigger === 'undefined') return;
  gsap.registerPlugin(ScrollTrigger);

  // ─── Reveal on scroll: translateY ────────────────────────
  gsap.utils.toArray('.gt-reveal').forEach(el => {
    gsap.to(el, {
      opacity:  1,
      y:        0,
      duration: 0.8,
      ease:     'power3.out',
      scrollTrigger: {
        trigger: el,
        start:   'top 85%',
        once:    true,
      }
    });
  });

  // ─── Reveal from left ────────────────────────────────────
  gsap.utils.toArray('.gt-reveal-left').forEach(el => {
    gsap.to(el, {
      opacity:  1,
      x:        0,
      duration: 0.8,
      ease:     'power3.out',
      scrollTrigger: { trigger: el, start: 'top 85%', once: true }
    });
  });

  // ─── Reveal from right ───────────────────────────────────
  gsap.utils.toArray('.gt-reveal-right').forEach(el => {
    gsap.to(el, {
      opacity:  1,
      x:        0,
      duration: 0.8,
      ease:     'power3.out',
      scrollTrigger: { trigger: el, start: 'top 85%', once: true }
    });
  });

  // ─── Staggered reveal for grid children ──────────────────
  document.querySelectorAll('[data-stagger]').forEach(container => {
    const children = container.children;
    gsap.set(children, { opacity: 0, y: 30 });
    gsap.to(children, {
      opacity:  1,
      y:        0,
      duration: 0.6,
      ease:     'power3.out',
      stagger:  0.1,
      scrollTrigger: { trigger: container, start: 'top 80%', once: true }
    });
  });

  // ─── Stagger delay via data-stagger-delay attribute ───────
  document.querySelectorAll('[data-stagger-delay]').forEach((el, i) => {
    const delay = parseFloat(el.getAttribute('data-stagger-delay') || '0');
    gsap.from(el, {
      opacity:  0,
      y:        30,
      duration: 0.6,
      delay:    delay + (i * 0.08),
      ease:     'power3.out',
    });
  });

  // =========================================================
  // COUNTER ANIMATION
  // =========================================================
  document.querySelectorAll('[data-counter]').forEach(el => {
    const target = parseInt(el.getAttribute('data-counter'), 10);
    const suffix = el.getAttribute('data-suffix') || '';
    const prefix = el.getAttribute('data-prefix') || '';

    ScrollTrigger.create({
      trigger: el,
      start:   'top 80%',
      once:    true,
      onEnter: () => {
        const count = { val: 0 };
        gsap.to(count, {
          val:      target,
          duration: 2,
          ease:     'power2.out',
          onUpdate: () => {
            el.textContent = prefix + Math.floor(count.val) + suffix;
          }
        });
      }
    });
  });

  // =========================================================
  // PARALLAX LAYERS
  // =========================================================
  gsap.utils.toArray('.gt-parallax').forEach(el => {
    const speed = parseFloat(el.getAttribute('data-speed') || '0.5');
    gsap.to(el, {
      y:    `${speed * 100}px`,
      ease: 'none',
      scrollTrigger: {
        trigger: el.parentElement,
        start:   'top bottom',
        end:     'bottom top',
        scrub:   true,
      }
    });
  });

  // =========================================================
  // NAV SCROLL TRANSFORMATION
  // =========================================================
  const nav = document.querySelector('.gt-nav');
  if (nav) {
    ScrollTrigger.create({
      start:    'top -80',
      onUpdate: (self) => {
        nav.classList.toggle('scrolled', self.progress > 0);
      }
    });
  }

  // =========================================================
  // HERO PAGE LOAD SEQUENCE
  // =========================================================
  const heroTag       = document.querySelector('.gt-hero-tag');
  const heroHeadline  = document.querySelector('.gt-hero-headline');
  const heroSub       = document.querySelector('.gt-hero-sub');
  const heroCtas      = document.querySelector('.gt-hero-ctas');
  const scrollIndicator = document.querySelector('.gt-scroll-indicator');

  if (heroHeadline) {
    const heroTimeline = gsap.timeline({ delay: 0.3 });

    heroTimeline
      .from(heroTag, {
        opacity:  0,
        x:        -20,
        duration: 0.6,
        ease:     'power3.out',
      })
      .from(heroHeadline, {
        opacity:  0,
        y:        40,
        skewX:    -5,
        duration: 0.9,
        ease:     'power4.out',
      }, '-=0.3')
      .from(heroSub, {
        opacity:  0,
        y:        20,
        duration: 0.6,
        ease:     'power3.out',
      }, '-=0.5')
      .from(heroCtas ? Array.from(heroCtas.children) : [], {
        opacity:  0,
        y:        20,
        stagger:  0.1,
        duration: 0.5,
        ease:     'power3.out',
      }, '-=0.3')
      .from(scrollIndicator, {
        opacity:  0,
        duration: 0.5,
      }, '-=0.2');
  }

  // =========================================================
  // SERVICES SECTION — stagger items
  // =========================================================
  const serviceItems = document.querySelectorAll('.gt-service-item');
  if (serviceItems.length) {
    gsap.from(serviceItems, {
      opacity:  0,
      y:        30,
      duration: 0.5,
      stagger:  0.08,
      ease:     'power3.out',
      scrollTrigger: {
        trigger: '.gt-services-grid',
        start:   'top 80%',
        once:    true,
      }
    });
  }

  // =========================================================
  // PROCESS STEPS — animate in sequence
  // =========================================================
  const processSteps = document.querySelectorAll('.gt-process-step');
  if (processSteps.length) {
    gsap.from(processSteps, {
      opacity:  0,
      y:        40,
      duration: 0.5,
      stagger:  0.12,
      ease:     'power3.out',
      scrollTrigger: {
        trigger: '.gt-process',
        start:   'top 80%',
        once:    true,
      }
    });
  }

  // =========================================================
  // STATS — scale in on scroll
  // =========================================================
  const statItems = document.querySelectorAll('.gt-stats-grid > div');
  if (statItems.length) {
    gsap.from(statItems, {
      opacity:  0,
      scale:    0.8,
      duration: 0.5,
      stagger:  0.1,
      ease:     'back.out(1.7)',
      scrollTrigger: {
        trigger: '.gt-stats-grid',
        start:   'top 85%',
        once:    true,
      }
    });
  }

  // =========================================================
  // HORIZONTAL SCROLL — Portfolio track (optional)
  // =========================================================
  const hScroll = document.querySelector('.gt-h-scroll-track');
  if (hScroll && window.innerWidth > 768) {
    const totalWidth = hScroll.scrollWidth;
    gsap.to(hScroll, {
      x:    -(totalWidth - window.innerWidth),
      ease: 'none',
      scrollTrigger: {
        trigger: hScroll.parentElement,
        pin:     true,
        scrub:   1,
        end:     `+=${totalWidth}`,
      }
    });
  }

  // =========================================================
  // SECTION HEADINGS — split line reveal
  // =========================================================
  gsap.utils.toArray('.gt-section-heading').forEach(el => {
    gsap.from(el, {
      opacity:    0,
      y:          30,
      skewY:      2,
      duration:   0.8,
      ease:       'power4.out',
      scrollTrigger: {
        trigger: el,
        start:   'top 88%',
        once:    true,
      }
    });
  });

  // =========================================================
  // FOOTER REVEAL
  // =========================================================
  const footer = document.querySelector('.gt-footer');
  if (footer) {
    gsap.from(footer, {
      opacity:  0,
      duration: 0.6,
      ease:     'power2.out',
      scrollTrigger: {
        trigger: footer,
        start:   'top 95%',
        once:    true,
      }
    });
  }

});
