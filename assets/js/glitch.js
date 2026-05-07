/**
 * Glitch Tech — Glitch Effects & Cursor JS
 * Handles: custom cursor, text scramble, magnetic buttons, glitch reveals
 */

(function() {
  'use strict';

  // =========================================================
  // CUSTOM CURSOR
  // =========================================================
  const isTouchDevice = window.matchMedia('(hover: none)').matches;

  if (!isTouchDevice) {
    const cursorDot  = document.createElement('div');
    const cursorRing = document.createElement('div');
    cursorDot.className  = 'gt-cursor';
    cursorRing.className = 'gt-cursor-ring';
    document.body.appendChild(cursorDot);
    document.body.appendChild(cursorRing);

    let mouseX = 0, mouseY = 0, ringX = 0, ringY = 0;

    document.addEventListener('mousemove', (e) => {
      mouseX = e.clientX;
      mouseY = e.clientY;
      cursorDot.style.transform = `translate(${mouseX - 4}px, ${mouseY - 4}px)`;
    });

    (function animateCursor() {
      ringX += (mouseX - ringX) * 0.12;
      ringY += (mouseY - ringY) * 0.12;
      cursorRing.style.transform = `translate(${ringX - 18}px, ${ringY - 18}px)`;
      requestAnimationFrame(animateCursor);
    })();

    // Expand ring on interactive elements
    document.querySelectorAll('a, button, .gt-magnetic, input, textarea, select, [role="button"]').forEach(el => {
      el.addEventListener('mouseenter', () => cursorRing.classList.add('hovering'));
      el.addEventListener('mouseleave', () => cursorRing.classList.remove('hovering'));
    });

    // Hide cursor when leaving window
    document.addEventListener('mouseleave', () => {
      cursorDot.style.opacity  = '0';
      cursorRing.style.opacity = '0';
    });

    document.addEventListener('mouseenter', () => {
      cursorDot.style.opacity  = '1';
      cursorRing.style.opacity = '1';
    });
  }

  // =========================================================
  // TEXT SCRAMBLE CLASS
  // =========================================================
  class TextScramble {
    constructor(el) {
      this.el    = el;
      this.chars = '!<>-_\\/[]{}—=+*^?#ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
      this.update = this.update.bind(this);
    }

    setText(newText) {
      const oldText = this.el.innerText;
      const length  = Math.max(oldText.length, newText.length);
      const promise = new Promise(resolve => (this.resolve = resolve));

      this.queue = [];
      for (let i = 0; i < length; i++) {
        const from  = oldText[i] || '';
        const to    = newText[i] || '';
        const start = Math.floor(Math.random() * 20);
        const end   = start + Math.floor(Math.random() * 20);
        this.queue.push({ from, to, start, end });
      }

      cancelAnimationFrame(this.frameRequest);
      this.frame = 0;
      this.update();
      return promise;
    }

    update() {
      let output   = '';
      let complete = 0;

      for (let i = 0, n = this.queue.length; i < n; i++) {
        const { from, to, start, end } = this.queue[i];
        let char = this.queue[i].char;

        if (this.frame >= end) {
          complete++;
          output += to;
        } else if (this.frame >= start) {
          if (!char || Math.random() < 0.28) {
            char = this.chars[Math.floor(Math.random() * this.chars.length)];
            this.queue[i].char = char;
          }
          output += `<span style="color:var(--gt-cyan);opacity:0.7">${char}</span>`;
        } else {
          output += from;
        }
      }

      this.el.innerHTML = output;

      if (complete === this.queue.length) {
        this.resolve();
      } else {
        this.frameRequest = requestAnimationFrame(this.update);
        this.frame++;
      }
    }
  }

  // Apply scramble to elements with data-scramble
  document.querySelectorAll('[data-scramble]').forEach(el => {
    const originalText = el.innerText;
    const fx = new TextScramble(el);
    el.addEventListener('mouseenter', () => fx.setText(originalText));
  });

  // =========================================================
  // MAGNETIC BUTTONS
  // =========================================================
  document.querySelectorAll('.gt-magnetic').forEach(btn => {
    btn.addEventListener('mousemove', (e) => {
      const rect = btn.getBoundingClientRect();
      const x    = e.clientX - rect.left - rect.width  / 2;
      const y    = e.clientY - rect.top  - rect.height / 2;
      btn.style.transform = `translate(${x * 0.3}px, ${y * 0.3}px)`;
    });

    btn.addEventListener('mouseleave', () => {
      btn.style.transform = '';
    });
  });

  // =========================================================
  // GLITCH REVEALS — staggered on load
  // =========================================================
  function glitchReveal(el, delay) {
    setTimeout(() => {
      el.style.animation = 'hero-glitch-in 1.2s forwards';
      el.style.opacity   = '1';
    }, delay);
  }

  document.querySelectorAll('.gt-glitch-reveal').forEach((el, i) => {
    el.style.opacity = '0';
    glitchReveal(el, i * 180);
  });

  // =========================================================
  // BACK TO TOP BUTTON
  // =========================================================
  const backToTop = document.querySelector('.gt-back-to-top');
  if (backToTop) {
    window.addEventListener('scroll', () => {
      backToTop.classList.toggle('visible', window.scrollY > 400);
    });
    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // =========================================================
  // FAQ ACCORDION
  // =========================================================
  document.querySelectorAll('.gt-faq-question').forEach(btn => {
    btn.addEventListener('click', () => {
      const answer  = btn.nextElementSibling;
      const isOpen  = btn.classList.contains('open');

      // Close all
      document.querySelectorAll('.gt-faq-question').forEach(q => {
        q.classList.remove('open');
        if (q.nextElementSibling) q.nextElementSibling.classList.remove('open');
      });

      // Open this one
      if (!isOpen) {
        btn.classList.add('open');
        if (answer) answer.classList.add('open');
      }
    });
  });

  // =========================================================
  // NAV ACTIVE STATE
  // =========================================================
  const currentUrl = window.location.href;
  document.querySelectorAll('.gt-nav-links a').forEach(link => {
    if (link.href === currentUrl || (link.href !== window.location.origin + '/' && currentUrl.startsWith(link.href))) {
      link.style.color = 'var(--gt-white)';
    }
  });

})();
