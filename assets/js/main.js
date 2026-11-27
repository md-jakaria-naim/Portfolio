
/**
 * Portfolio Main JavaScript
 * Handles mobile navigation, theme switching, subtle scroll reveal,
 * Web3Forms contact form submission, and project image lightbox.
 */

(function () {
    'use strict';

    // 1. Sticky Header Scroll State & Back-to-Top Button
    const header = document.querySelector('.site-header');
    const backToTopBtn = document.getElementById('back-to-top');
    if (header || backToTopBtn) {
        const updateScrollUI = () => {
            const y = window.scrollY;
            if (header) {
                header.classList.toggle('is-scrolled', y > 12);
            }
            if (backToTopBtn) {
                backToTopBtn.classList.toggle('is-visible', y > 500);
            }
        };
        updateScrollUI();
        window.addEventListener('scroll', updateScrollUI, { passive: true });
    }

    if (backToTopBtn) {
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 2. Mobile Navigation Toggle
    const navToggle = document.getElementById('nav-toggle');
    const navMenu = document.getElementById('nav-menu');

    if (navToggle && navMenu) {
        const closeMenu = () => {
            navMenu.classList.remove('is-open');
            navToggle.setAttribute('aria-expanded', 'false');
        };

        navToggle.addEventListener('click', () => {
            const isOpen = navMenu.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
        });

        navMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeMenu);
        });

        document.addEventListener('click', (event) => {
            if (
                navMenu.classList.contains('is-open') &&
                !navMenu.contains(event.target) &&
                !navToggle.contains(event.target)
            ) {
                closeMenu();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && navMenu.classList.contains('is-open')) {
                closeMenu();
                navToggle.focus();
            }
        });
    }

    // 3. Dark / Light Theme Toggle
    const themeToggle = document.getElementById('theme-toggle');

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const root = document.documentElement;
            const current = root.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
            const next = current === 'dark' ? 'light' : 'dark';

            root.setAttribute('data-theme', next);

            try {
                localStorage.setItem('portfolio-theme', next);
            } catch (e) {
                // Ignore storage errors in private browsing
            }
        });
    }

    // 4. Subtle Scroll Reveal
    const revealEls = document.querySelectorAll('.reveal');

    if (revealEls.length > 0) {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (prefersReduced || !('IntersectionObserver' in window)) {
            revealEls.forEach((el) => el.classList.add('is-visible'));
        } else {
            const observer = new IntersectionObserver(
                (entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            obs.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.1, rootMargin: '0px 0px -30px 0px' }
            );

            revealEls.forEach((el) => observer.observe(el));
        }
    }

    // 5. Web3Forms Contact Form Submission
    const contactForm = document.getElementById('contact-form');
    const feedbackEl = document.getElementById('form-feedback');
    const submitBtn = document.getElementById('contact-submit');

    if (contactForm && feedbackEl && submitBtn) {
        contactForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const nameInput = contactForm.querySelector('#contact-name');
            const emailInput = contactForm.querySelector('#contact-email');
            const messageInput = contactForm.querySelector('#contact-message');

            if (!nameInput || !emailInput || !messageInput) {
                showFeedback(false, 'Contact form fields are missing.');
                return;
            }

            const name = nameInput.value.trim();
            const email = emailInput.value.trim();
            const message = messageInput.value.trim();

            if (name.length < 2) {
                showFeedback(false, 'Please enter your name (at least 2 characters).');
                nameInput.focus();
                return;
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showFeedback(false, 'Please enter a valid email address.');
                emailInput.focus();
                return;
            }

            if (message.length < 10) {
                showFeedback(false, 'Please enter a message of at least 10 characters.');
                messageInput.focus();
                return;
            }

            submitBtn.disabled = true;

            const originalLabel = submitBtn.textContent;
            submitBtn.textContent = 'Sending...';

            try {
                const response = await fetch(contactForm.action, {
                    method: 'POST',
                    body: new FormData(contactForm)
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    showFeedback(
                        true,
                        'Thank you, ' + name + '! Your message has been sent successfully.'
                    );

                    contactForm.reset();
                } else {
                    showFeedback(
                        false,
                        data.message || 'Unable to send your message. Please try again.'
                    );
                }

            } catch (error) {
                showFeedback(
                    false,
                    'Network error. Please try again or contact me directly by email.'
                );

            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = originalLabel;
            }
        });
    }

    function showFeedback(isSuccess, text) {
        if (!feedbackEl) return;

        feedbackEl.hidden = false;
        feedbackEl.textContent = text;
        feedbackEl.className = 'form-alert ' +
            (isSuccess ? 'form-alert--success' : 'form-alert--error');
    }

    // 6. Full-Size Project Image Lightbox
    const lightbox = document.getElementById('image-lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const lightboxClose = document.getElementById('lightbox-close');

    let lastTrigger = null;

    if (lightbox && lightboxImg && lightboxClose) {
        const openLightbox = (src, alt, triggerEl) => {
            lastTrigger = triggerEl || null;

            lightboxImg.src = src;
            lightboxImg.alt = alt || '';

            if (lightboxCaption) {
                lightboxCaption.textContent = alt || '';
            }

            lightbox.hidden = false;
            document.body.style.overflow = 'hidden';
            lightboxClose.focus();
        };

        const closeLightbox = () => {
            lightbox.hidden = true;
            lightboxImg.src = '';
            document.body.style.overflow = '';

            if (lastTrigger) {
                lastTrigger.focus();
                lastTrigger = null;
            }
        };

        document.querySelectorAll('[data-lightbox-src]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                openLightbox(
                    trigger.getAttribute('data-lightbox-src'),
                    trigger.getAttribute('data-lightbox-alt'),
                    trigger
                );
            });
        });

        lightboxClose.addEventListener('click', closeLightbox);

        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox) {
                closeLightbox();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !lightbox.hidden) {
                closeLightbox();
            }
        });
    }

})();
