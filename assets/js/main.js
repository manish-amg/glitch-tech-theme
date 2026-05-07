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

});
