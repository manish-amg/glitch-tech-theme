/**
 * Glitch Tech — Main JS
 * Handles: mobile menu, testimonial slider, contact/onboarding forms, portfolio filter
 */

document.addEventListener('DOMContentLoaded', function() {
  'use strict';

  // =========================================================
  // MOBILE MENU
  // =========================================================
  const hamburger  = document.querySelector('.gt-hamburger');
  const mobileMenu = document.querySelector('.gt-mobile-menu');
  const closeBtn   = document.querySelector('.gt-mobile-close');

  function openMenu() {
    mobileMenu.classList.add('open');
    document.body.style.overflow = 'hidden';
    const spans = hamburger.querySelectorAll('span');
    spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
    spans[1].style.opacity   = '0';
    spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
  }

  function closeMenu() {
    mobileMenu.classList.remove('open');
    document.body.style.overflow = '';
    const spans = hamburger ? hamburger.querySelectorAll('span') : [];
    spans.forEach(s => (s.style.transform = s.style.opacity = ''));
  }

  if (hamburger && mobileMenu) {
    hamburger.addEventListener('click', () => {
      if (mobileMenu.classList.contains('open')) closeMenu();
      else openMenu();
    });
  }

  if (closeBtn) closeBtn.addEventListener('click', closeMenu);

  // Close menu on link click
  mobileMenu && mobileMenu.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', closeMenu);
  });

  // Close on Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && mobileMenu && mobileMenu.classList.contains('open')) closeMenu();
  });

  // =========================================================
  // TESTIMONIAL SLIDER
  // =========================================================
  const track = document.querySelector('.gt-testimonial-track');
  const dots  = document.querySelectorAll('.gt-testimonial-dot');
  let current = 0;
  let autoplayTimer;

  function goToSlide(index) {
    current = (index + dots.length) % dots.length;
    if (track) track.style.transform = `translateX(-${current * 100}%)`;
    dots.forEach((d, i) => d.classList.toggle('active', i === current));
  }

  function startAutoplay() {
    autoplayTimer = setInterval(() => goToSlide(current + 1), 5000);
  }

  function stopAutoplay() {
    clearInterval(autoplayTimer);
  }

  if (track && dots.length > 0) {
    goToSlide(0);
    startAutoplay();

    dots.forEach((dot, i) => {
      dot.addEventListener('click', () => {
        stopAutoplay();
        goToSlide(i);
        startAutoplay();
      });
    });

    // Swipe support
    let touchStartX = 0;
    track.addEventListener('touchstart', (e) => {
      touchStartX = e.touches[0].clientX;
    }, { passive: true });

    track.addEventListener('touchend', (e) => {
      const diff = touchStartX - e.changedTouches[0].clientX;
      if (Math.abs(diff) > 50) {
        stopAutoplay();
        goToSlide(diff > 0 ? current + 1 : current - 1);
        startAutoplay();
      }
    }, { passive: true });
  }

  // =========================================================
  // CONTACT FORM — AJAX SUBMISSION
  // =========================================================
  const contactForm = document.getElementById('gt-contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
      e.preventDefault();

      const btn         = contactForm.querySelector('[type="submit"]');
      const originalText = btn.textContent;
      btn.textContent   = 'Sending...';
      btn.disabled      = true;

      const data = new FormData(contactForm);
      data.append('action', 'gt_submit_contact');
      data.append('nonce',  typeof gtAjax !== 'undefined' ? gtAjax.nonce : '');

      fetch(typeof gtAjax !== 'undefined' ? gtAjax.url : '/wp-admin/admin-ajax.php', {
        method: 'POST',
        body:   data,
      })
        .then(r => r.json())
        .then(res => {
          if (res.success) {
            contactForm.innerHTML = '<div class="gt-form-success" style="display:block;padding:24px">✓ Message received. We\'ll get back to you within 24 hours.</div>';
          } else {
            btn.textContent = originalText;
            btn.disabled    = false;
            showFormError(contactForm, res.data?.message || 'Something went wrong. Please try again.');
          }
        })
        .catch(() => {
          btn.textContent = originalText;
          btn.disabled    = false;
          showFormError(contactForm, 'Network error. Please try again.');
        });
    });
  }

  function showFormError(form, message) {
    let errorEl = form.querySelector('.gt-global-error');
    if (!errorEl) {
      errorEl = document.createElement('div');
      errorEl.className = 'gt-form-error';
      errorEl.style.display = 'block';
      errorEl.style.marginBottom = '16px';
      form.prepend(errorEl);
    }
    errorEl.textContent = message;
    errorEl.style.display = 'block';
  }

  // =========================================================
  // MULTI-STEP ONBOARDING FORM
  // =========================================================
  const onboardingWrap  = document.querySelector('.gt-onboarding-wrap');
  const stepContents    = document.querySelectorAll('.gt-step-content');
  const stepIndicators  = document.querySelectorAll('.gt-step');
  let activeStep        = 0;

  function showStep(index) {
    stepContents.forEach((s, i) => {
      s.style.display = i === index ? 'block' : 'none';
    });
    stepIndicators.forEach((s, i) => {
      s.classList.remove('active', 'done');
      if (i === index) s.classList.add('active');
      if (i < index)   s.classList.add('done');
    });
    activeStep = index;
  }

  document.querySelectorAll('[data-next-step]').forEach(btn => {
    btn.addEventListener('click', () => {
      if (activeStep < stepContents.length - 1) showStep(activeStep + 1);
    });
  });

  document.querySelectorAll('[data-prev-step]').forEach(btn => {
    btn.addEventListener('click', () => {
      if (activeStep > 0) showStep(activeStep - 1);
    });
  });

  if (stepContents.length > 0) showStep(0);

  // Onboarding final submit
  const onboardingForm = document.getElementById('gt-onboarding-form');
  if (onboardingForm) {
    onboardingForm.addEventListener('submit', function(e) {
      e.preventDefault();

      const btn          = onboardingForm.querySelector('[type="submit"]');
      const originalText = btn.textContent;
      btn.textContent    = 'Submitting...';
      btn.disabled       = true;

      const data = new FormData(onboardingForm);
      data.append('action', 'gt_submit_onboarding');
      data.append('nonce',  typeof gtAjax !== 'undefined' ? gtAjax.nonce : '');

      // Gather service checkboxes as array
      const services = Array.from(onboardingForm.querySelectorAll('[name="service_required[]"]:checked'))
        .map(cb => cb.value);
      if (services.length) data.set('service_required', services.join(', '));

      fetch(typeof gtAjax !== 'undefined' ? gtAjax.url : '/wp-admin/admin-ajax.php', {
        method: 'POST',
        body:   data,
      })
        .then(r => r.json())
        .then(res => {
          if (res.success) {
            const wrap = onboardingForm.closest('.gt-onboarding-wrap');
            if (wrap) {
              wrap.innerHTML = `<div style="padding:80px;text-align:center">
                <div style="width:64px;height:64px;border:2px solid var(--gt-cyan);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;font-size:24px;color:var(--gt-cyan)">✓</div>
                <h3 style="font-family:'Syne',sans-serif;font-size:clamp(22px,4vw,32px);margin-bottom:12px">Welcome to Glitch Tech!</h3>
                <p style="color:var(--gt-gray-400);font-size:16px;max-width:480px;margin:0 auto">We've received your brief. Our team will reach out within 48 hours with a customised proposal.</p>
              </div>`;
            }
          } else {
            btn.textContent = originalText;
            btn.disabled    = false;
          }
        })
        .catch(() => {
          btn.textContent = originalText;
          btn.disabled    = false;
        });
    });
  }

  // =========================================================
  // PORTFOLIO FILTER
  // =========================================================
  const filterBtns     = document.querySelectorAll('[data-filter]');
  const portfolioItems = document.querySelectorAll('[data-category]');

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const filter = btn.getAttribute('data-filter');

      portfolioItems.forEach(item => {
        const show = filter === 'all' || item.getAttribute('data-category') === filter;
        item.style.opacity   = show ? '1' : '0.2';
        item.style.transform = show ? '' : 'scale(0.95)';
        item.style.transition= 'opacity 0.3s, transform 0.3s';
      });
    });
  });

  // =========================================================
  // SHARE BUTTONS (no external scripts)
  // =========================================================
  const shareButtons = document.querySelectorAll('[data-share]');
  shareButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      const type    = btn.getAttribute('data-share');
      const url     = encodeURIComponent(window.location.href);
      const title   = encodeURIComponent(document.title);

      if (type === 'facebook') {
        window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
      } else if (type === 'linkedin') {
        window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`, '_blank', 'width=600,height=400');
      } else if (type === 'copy') {
        navigator.clipboard.writeText(window.location.href).then(() => {
          const original = btn.textContent;
          btn.textContent = '✓ Copied!';
          setTimeout(() => (btn.textContent = original), 2000);
        });
      }
    });
  });

  // =========================================================
  // LAZY LOAD IMAGES (native fallback)
  // =========================================================
  if ('loading' in HTMLImageElement.prototype) {
    // Native support — no extra code needed
  } else {
    // Polyfill for older browsers using IntersectionObserver
    const lazyImages = document.querySelectorAll('img[loading="lazy"]');
    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const img = entry.target;
            if (img.dataset.src) img.src = img.dataset.src;
            io.unobserve(img);
          }
        });
      });
      lazyImages.forEach(img => io.observe(img));
    }
  }

  // =========================================================
  // FORM — live validation feedback
  // =========================================================
  document.querySelectorAll('.gt-form-input[required]').forEach(input => {
    input.addEventListener('blur', () => {
      if (!input.value.trim()) {
        input.style.borderColor = 'var(--gt-red)';
      } else {
        input.style.borderColor = 'var(--gt-cyan)';
      }
    });

    input.addEventListener('input', () => {
      if (input.value.trim()) {
        input.style.borderColor = '';
      }
    });
  });

  // =========================================================
  // SEARCH TABS
  // =========================================================
  const searchTabs = document.querySelectorAll('.gt-search-tab');
  const tabPanels  = document.querySelectorAll('.gt-search-tab-panel');

  searchTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const target = tab.getAttribute('data-tab');

      searchTabs.forEach(t => {
        t.classList.remove('active');
        t.setAttribute('aria-selected', 'false');
      });
      tab.classList.add('active');
      tab.setAttribute('aria-selected', 'true');

      tabPanels.forEach(panel => {
        const isMatch = panel.id === 'gt-tab-' + target;
        panel.classList.toggle('active', isMatch);
        if (isMatch) {
          panel.removeAttribute('hidden');
        } else {
          panel.setAttribute('hidden', '');
        }
      });
    });

    // Keyboard: arrow keys between tabs
    tab.addEventListener('keydown', (e) => {
      const tabs = Array.from(searchTabs);
      const idx  = tabs.indexOf(tab);
      if (e.key === 'ArrowRight' && idx < tabs.length - 1) {
        tabs[idx + 1].focus();
        tabs[idx + 1].click();
      } else if (e.key === 'ArrowLeft' && idx > 0) {
        tabs[idx - 1].focus();
        tabs[idx - 1].click();
      }
    });
  });

  // =========================================================
  // PORTFOLIO LIGHTBOX
  // =========================================================
  (function() {
    // Create lightbox DOM
    const lb = document.createElement('div');
    lb.id        = 'gt-lightbox';
    lb.className = 'gt-lightbox';
    lb.setAttribute('role', 'dialog');
    lb.setAttribute('aria-modal', 'true');
    lb.setAttribute('aria-label', 'Image viewer');
    lb.innerHTML = `
      <div class="gt-lightbox__inner">
        <button class="gt-lightbox__close" aria-label="Close lightbox">&times;</button>
        <button class="gt-lightbox__nav gt-lightbox__prev" aria-label="Previous image">&#8592;</button>
        <img class="gt-lightbox__img" src="" alt="">
        <button class="gt-lightbox__nav gt-lightbox__next" aria-label="Next image">&#8594;</button>
        <p class="gt-lightbox__caption"></p>
      </div>`;
    document.body.appendChild(lb);

    const lbImg     = lb.querySelector('.gt-lightbox__img');
    const lbCaption = lb.querySelector('.gt-lightbox__caption');
    const lbClose   = lb.querySelector('.gt-lightbox__close');
    const lbPrev    = lb.querySelector('.gt-lightbox__prev');
    const lbNext    = lb.querySelector('.gt-lightbox__next');

    let triggers = [];
    let lbCurrent = 0;
    let lastFocus = null;

    function collectTriggers() {
      triggers = Array.from(document.querySelectorAll('[data-lightbox-src]'));
    }

    function openLightbox(index) {
      collectTriggers();
      if (!triggers.length) return;
      lbCurrent = (index + triggers.length) % triggers.length;
      const t = triggers[lbCurrent];
      lbImg.src        = t.getAttribute('data-lightbox-src') || t.getAttribute('href') || '';
      lbImg.alt        = t.getAttribute('data-lightbox-alt') || '';
      lbCaption.textContent = t.getAttribute('data-lightbox-caption') || '';
      lbPrev.style.display = triggers.length > 1 ? '' : 'none';
      lbNext.style.display = triggers.length > 1 ? '' : 'none';
      lb.classList.add('is-open');
      document.body.style.overflow = 'hidden';
      lbClose.focus();
    }

    function closeLightbox() {
      lb.classList.remove('is-open');
      document.body.style.overflow = '';
      if (lastFocus) lastFocus.focus();
    }

    document.addEventListener('click', (e) => {
      const trigger = e.target.closest('[data-lightbox-src]');
      if (trigger) {
        e.preventDefault();
        lastFocus = trigger;
        collectTriggers();
        openLightbox(triggers.indexOf(trigger));
      }
    });

    lbClose.addEventListener('click', closeLightbox);
    lbPrev.addEventListener('click', () => openLightbox(lbCurrent - 1));
    lbNext.addEventListener('click', () => openLightbox(lbCurrent + 1));

    lb.addEventListener('click', (e) => {
      if (e.target === lb) closeLightbox();
    });

    document.addEventListener('keydown', (e) => {
      if (!lb.classList.contains('is-open')) return;
      if (e.key === 'Escape')      closeLightbox();
      if (e.key === 'ArrowRight')  openLightbox(lbCurrent + 1);
      if (e.key === 'ArrowLeft')   openLightbox(lbCurrent - 1);
    });
  })();

  // =========================================================
  // VIDEO TESTIMONIAL MODAL
  // =========================================================
  (function() {
    const modal = document.createElement('div');
    modal.id        = 'gt-video-modal';
    modal.className = 'gt-video-modal';
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'true');
    modal.setAttribute('aria-label', 'Video testimonial');
    modal.innerHTML = `
      <div class="gt-video-modal__inner">
        <button class="gt-video-modal__close" aria-label="Close video">&times;</button>
        <div class="gt-video-modal__embed">
          <iframe src="" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen title="Testimonial video"></iframe>
        </div>
      </div>`;
    document.body.appendChild(modal);

    const modalIframe = modal.querySelector('iframe');
    const modalClose  = modal.querySelector('.gt-video-modal__close');
    let lastVideoFocus = null;

    function openVideo(src) {
      modalIframe.src = src;
      modal.classList.add('is-open');
      document.body.style.overflow = 'hidden';
      modalClose.focus();
    }

    function closeVideo() {
      modalIframe.src = '';
      modal.classList.remove('is-open');
      document.body.style.overflow = '';
      if (lastVideoFocus) lastVideoFocus.focus();
    }

    document.addEventListener('click', (e) => {
      const trigger = e.target.closest('[data-video-src]');
      if (trigger) {
        e.preventDefault();
        lastVideoFocus = trigger;
        openVideo(trigger.getAttribute('data-video-src'));
      }
    });

    modalClose.addEventListener('click', closeVideo);
    modal.addEventListener('click', (e) => { if (e.target === modal) closeVideo(); });
    document.addEventListener('keydown', (e) => {
      if (modal.classList.contains('is-open') && e.key === 'Escape') closeVideo();
    });
  })();

  // =========================================================
  // BACK TO TOP — smooth scroll + show/hide
  // =========================================================
  const backTop = document.querySelector('.gt-back-to-top');
  if (backTop) {
    window.addEventListener('scroll', () => {
      backTop.classList.toggle('visible', window.scrollY > 400);
    }, { passive: true });

    backTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // =========================================================
  // DARK / LIGHT MODE TOGGLE
  // =========================================================
  (function() {
    const STORAGE_KEY = 'gt_theme';
    const toggle      = document.getElementById('gt-theme-toggle');
    const html        = document.documentElement;

    // Apply saved preference immediately (also called inline in <head> to avoid FOUC)
    function applyTheme(theme) {
      if (theme === 'light') {
        html.setAttribute('data-theme', 'light');
      } else {
        html.removeAttribute('data-theme');
      }
    }

    // Respect saved preference or OS preference
    const saved = localStorage.getItem(STORAGE_KEY);
    if (saved) {
      applyTheme(saved);
    } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
      applyTheme('light');
    }

    // Toggle on button click
    if (toggle) {
      toggle.addEventListener('click', () => {
        const isLight = html.getAttribute('data-theme') === 'light';
        const next    = isLight ? 'dark' : 'light';
        applyTheme(next);
        localStorage.setItem(STORAGE_KEY, next);

        // Announce to screen readers
        toggle.setAttribute('aria-label',
          next === 'light' ? 'Switch to dark mode' : 'Switch to light mode'
        );
      });

      // Sync toggle label with initial state
      const initial = html.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
      toggle.setAttribute('aria-label',
        initial === 'light' ? 'Switch to dark mode' : 'Switch to light mode'
      );
    }

    // Listen for OS-level preference changes (if no manual override)
    if (window.matchMedia) {
      window.matchMedia('(prefers-color-scheme: light)').addEventListener('change', (e) => {
        if (!localStorage.getItem(STORAGE_KEY)) {
          applyTheme(e.matches ? 'light' : 'dark');
        }
      });
    }
  })();

});

