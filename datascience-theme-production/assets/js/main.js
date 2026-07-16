/**
 * DataScience Theme – Premium Client-Side Engine
 * Handles: loader, sticky header, search, mobile nav, scroll reveals,
 *          stat counters, equipment slider, back-to-top, newsletter AJAX,
 *          smooth parallax, multi-form AJAX engine, confetti, and micro-interactions.
 */

// Silence tracking pixel exceptions
window.rdt = window.rdt || function() {};
window.snaptr = window.snaptr || function() {};

document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ── 1. STICKY HEADER ─────────────────────── */
    const header = document.getElementById('site-header');
    if (header) {
        let last = 0;
        const onScroll = () => {
            const y = window.scrollY;
            header.classList.toggle('sticky', y > 60);
            last = y;
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* ── 3. SEARCH OVERLAY ────────────────────── */
    const searchToggle = document.getElementById('searchToggle');
    const searchOverlay = document.getElementById('searchOverlay');
    const searchClose = document.getElementById('searchClose');
    const searchInput = document.getElementById('searchInput');
    const openSearch = () => { searchOverlay?.classList.add('active'); document.body.style.overflow = 'hidden'; setTimeout(() => searchInput?.focus(), 250); };
    const closeSearch = () => { searchOverlay?.classList.remove('active'); document.body.style.overflow = ''; };
    searchToggle?.addEventListener('click', openSearch);
    searchClose?.addEventListener('click', closeSearch);
    window.addEventListener('keydown', e => { if (e.key === 'Escape' && searchOverlay?.classList.contains('active')) closeSearch(); });

    /* ── 4. MOBILE NAVIGATION ─────────────────── */
    const menuToggle = document.getElementById('menuToggle');
    const mobileNav = document.getElementById('mobileNav');
    const mobileNavClose = document.getElementById('mobileNavClose');
    const mobileOverlay = document.getElementById('mobileOverlay');

    let mobileMenuReturnFocus = null;
    const mobileFocusable = () => Array.from(mobileNav?.querySelectorAll(
        'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
    ) || []).filter(el => !el.hasAttribute('hidden'));

    const setMobile = (open, restoreFocus = true) => {
        if (!mobileNav || !mobileOverlay || !menuToggle) return;
        if (open) mobileMenuReturnFocus = document.activeElement;
        mobileNav?.classList.toggle('active', open);
        mobileOverlay?.classList.toggle('active', open);
        menuToggle?.classList.toggle('active', open);
        menuToggle?.setAttribute('aria-expanded', String(open));
        menuToggle?.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
        mobileNav?.setAttribute('aria-hidden', String(!open));
        mobileOverlay?.setAttribute('aria-hidden', String(!open));
        mobileNav.inert = !open;
        document.body.classList.toggle('mobile-menu-open', open);

        if (open) {
            window.requestAnimationFrame(() => (mobileNavClose || mobileFocusable()[0])?.focus());
        } else if (restoreFocus && mobileMenuReturnFocus instanceof HTMLElement) {
            mobileMenuReturnFocus.focus();
        }
    };
    menuToggle?.addEventListener('click', () => setMobile(!mobileNav?.classList.contains('active')));
    mobileNavClose?.addEventListener('click', () => setMobile(false));
    mobileOverlay?.addEventListener('click', () => setMobile(false));
    document.querySelectorAll('.mobile-nav-links a').forEach(a => a.addEventListener('click', () => setMobile(false)));
    mobileNav.inert = true;

    window.addEventListener('keydown', event => {
        if (!mobileNav?.classList.contains('active')) return;
        if (event.key === 'Escape') {
            event.preventDefault();
            setMobile(false);
            return;
        }
        if (event.key !== 'Tab') return;
        const focusable = mobileFocusable();
        if (!focusable.length) return;
        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });

    const desktopNav = window.matchMedia('(min-width: 993px)');
    const closeMobileAtDesktop = event => {
        if (event.matches && mobileNav?.classList.contains('active')) setMobile(false, false);
    };
    desktopNav.addEventListener?.('change', closeMobileAtDesktop);

    /* ── 5. SCROLL REVEAL (IntersectionObserver) ─ */
    const els = document.querySelectorAll('.animate-on-scroll');
    if (!reducedMotion && 'IntersectionObserver' in window && els.length) {
        const io = new IntersectionObserver(entries => {
            entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('active'); io.unobserve(e.target); } });
        }, { threshold: 0.08, rootMargin: '0px 0px -60px 0px' });
        els.forEach(el => io.observe(el));
    } else {
        els.forEach(el => el.classList.add('active'));
    }

    /* ── 6. STAT COUNTER ANIMATION ────────────── */
    const statEls = document.querySelectorAll('.stat-number');
    const runCounters = () => {
        statEls.forEach(el => {
            const raw = el.textContent.trim();
            const target = parseInt(el.getAttribute('data-target'), 10);
            if (isNaN(target) || target <= 0) return;
            const suffix = raw.replace(/[\d,]/g, '');
            if (reducedMotion) {
                el.textContent = target.toLocaleString() + suffix;
                return;
            }
            let start = 0;
            const dur = 2200;
            const step = Math.max(Math.floor(dur / target), 12);
            const inc = Math.ceil(target / (dur / step));
            const t = setInterval(() => {
                start += inc;
                if (start >= target) { clearInterval(t); el.textContent = target.toLocaleString() + suffix; }
                else el.textContent = start.toLocaleString() + suffix;
            }, step);
        });
    };
    const statsBar = document.querySelector('.stats-bar');
    if (statsBar && 'IntersectionObserver' in window) {
        const sio = new IntersectionObserver(e => { if (e[0].isIntersecting) { runCounters(); sio.unobserve(statsBar); } }, { threshold: 0.25 });
        sio.observe(statsBar);
    } else runCounters();

    /* ── 7. EQUIPMENT SLIDER ──────────────────── */
    document.querySelectorAll('[data-product-slider]').forEach(slider => {
        const track = slider.querySelector('[data-slider-track]');
        const prevBtn = slider.querySelector('[data-slider-prev]');
        const nextBtn = slider.querySelector('[data-slider-next]');
        const dotsWrap = slider.querySelector('[data-slider-dots]');
        if (!track) return;
        const cards = Array.from(track.children);
        let idx = 0;
        const gap = 20;
        const visible = () => {
            if (window.innerWidth > 992) return 4;
            if (window.innerWidth > 600) return 2;
            return 1;
        };
        const maxIdx = () => Math.max(0, cards.length - visible());

        const slide = () => {
            const w = cards[0]?.getBoundingClientRect().width || 280;
            let offset = idx * (w + gap);
            if (idx >= maxIdx() && cards.length > 0) {
                const containerWidth = track.parentElement.getBoundingClientRect().width;
                const trackWidth = cards.length * w + (cards.length - 1) * gap;
                offset = Math.max(0, trackWidth - containerWidth);
            }
            track.style.transform = `translateX(-${offset}px)`;
            if (prevBtn) prevBtn.disabled = idx === 0;
            if (nextBtn) nextBtn.disabled = idx >= maxIdx();
            dotsWrap?.querySelectorAll('.slider-dot').forEach((d, i) => {
                const active = i === idx;
                d.classList.toggle('active', active);
                d.setAttribute('aria-current', active ? 'true' : 'false');
            });
        };

        const mkDots = () => {
            if (!dotsWrap) return;
            dotsWrap.innerHTML = '';
            const n = maxIdx() + 1;
            if (n <= 1) return;
            for (let i = 0; i < n; i++) {
                const b = document.createElement('button');
                b.className = 'slider-dot' + (i === 0 ? ' active' : '');
                b.setAttribute('aria-label', `Slide ${i + 1}`);
                b.addEventListener('click', () => { idx = i; slide(); });
                dotsWrap.appendChild(b);
            }
        };

        prevBtn?.addEventListener('click', () => { if (idx > 0) { idx--; slide(); } });
        nextBtn?.addEventListener('click', () => { if (idx < maxIdx()) { idx++; slide(); } });

        let sx = 0;
        track.addEventListener('touchstart', e => { sx = e.touches[0].clientX; }, { passive: true });
        track.addEventListener('touchend', e => {
            const dx = sx - e.changedTouches[0].clientX;
            if (Math.abs(dx) > 50) { dx > 0 && idx < maxIdx() ? idx++ : dx < 0 && idx > 0 ? idx-- : null; slide(); }
        }, { passive: true });

        const syncSlider = () => { mkDots(); idx = Math.min(idx, maxIdx()); slide(); };
        if ('ResizeObserver' in window) new ResizeObserver(syncSlider).observe(track.parentElement);
        else window.addEventListener('resize', syncSlider, { passive: true });
        mkDots(); slide();
    });
    
    /* ── 7.5 PRODUCTS/APPS SLIDER ─────────────── */
    const appsTrack = document.getElementById('appsTrack');
    const appsPrevBtn = document.getElementById('appsPrev');
    const appsNextBtn = document.getElementById('appsNext');
    const appsDotsWrap = document.getElementById('appsDots');

    if (appsTrack) {
        const cards = Array.from(appsTrack.children);
        let idx = 0;
        const gap = 20;
        const visible = () => {
            if (window.innerWidth > 992) return 4;
            if (window.innerWidth > 600) return 2;
            return 1;
        };
        const maxIdx = () => Math.max(0, cards.length - visible());

        const slide = () => {
            const w = cards[0]?.getBoundingClientRect().width || 280;
            let offset = idx * (w + gap);
            if (idx >= maxIdx() && cards.length > 0) {
                const containerWidth = appsTrack.parentElement.getBoundingClientRect().width;
                const trackWidth = cards.length * w + (cards.length - 1) * gap;
                offset = Math.max(0, trackWidth - containerWidth);
            }
            appsTrack.style.transform = `translateX(-${offset}px)`;
            if (appsPrevBtn) appsPrevBtn.disabled = idx === 0;
            if (appsNextBtn) appsNextBtn.disabled = idx >= maxIdx();
            appsDotsWrap?.querySelectorAll('.slider-dot').forEach((d, i) => {
                const active = i === idx;
                d.classList.toggle('active', active);
                d.setAttribute('aria-current', active ? 'true' : 'false');
            });
        };

        const mkDots = () => {
            if (!appsDotsWrap) return;
            appsDotsWrap.innerHTML = '';
            const n = maxIdx() + 1;
            if (n <= 1) return;
            for (let i = 0; i < n; i++) {
                const b = document.createElement('button');
                b.className = 'slider-dot' + (i === 0 ? ' active' : '');
                b.setAttribute('aria-label', `Slide ${i + 1}`);
                b.addEventListener('click', () => { idx = i; slide(); });
                appsDotsWrap.appendChild(b);
            }
        };

        appsPrevBtn?.addEventListener('click', () => { if (idx > 0) { idx--; slide(); } });
        appsNextBtn?.addEventListener('click', () => { if (idx < maxIdx()) { idx++; slide(); } });

        let sx = 0;
        appsTrack.addEventListener('touchstart', e => { sx = e.touches[0].clientX; }, { passive: true });
        appsTrack.addEventListener('touchend', e => {
            const dx = sx - e.changedTouches[0].clientX;
            if (Math.abs(dx) > 50) { dx > 0 && idx < maxIdx() ? idx++ : dx < 0 && idx > 0 ? idx-- : null; slide(); }
        }, { passive: true });

        const syncAppsSlider = () => { mkDots(); idx = Math.min(idx, maxIdx()); slide(); };
        if ('ResizeObserver' in window) new ResizeObserver(syncAppsSlider).observe(appsTrack.parentElement);
        else window.addEventListener('resize', syncAppsSlider, { passive: true });
        mkDots(); slide();
    }

    /* ── 8. BACK TO TOP ───────────────────────── */
    const btt = document.getElementById('backToTop');
    if (btt) {
        window.addEventListener('scroll', () => btt.classList.toggle('active', window.scrollY > 500), { passive: true });
        btt.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    /* ── 9. NEWSLETTER AJAX ───────────────────── */
    const nlForm = document.getElementById('newsletterForm');
    const nlMsg = document.getElementById('newsletterMessage');
    const nlBtn = document.getElementById('newsletterSubmit');
    if (nlForm && nlMsg) {
        nlForm.addEventListener('submit', e => {
            e.preventDefault();
            const email = document.getElementById('newsletterEmail')?.value || '';
            if (nlBtn) { nlBtn.disabled = true; const s = nlBtn.querySelector('span'); if (s) s.textContent = 'Subscribing...'; }
            const fd = new FormData();
            fd.append('action', 'datascience_subscribe');
            fd.append('email', email);
            fd.append('nonce', typeof dsTheme !== 'undefined' ? dsTheme.nonce : '');
            fetch(typeof dsTheme !== 'undefined' ? dsTheme.ajaxUrl : '/wp-admin/admin-ajax.php', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(d => {
                    nlMsg.style.display = 'block';
                    nlMsg.textContent = d.data?.message || (d.success ? 'Thank you!' : 'Please try again.');
                    nlMsg.style.color = d.success ? '#10b981' : '#f43f5e';
                    if (d.success) nlForm.reset();
                })
                .catch(() => { nlMsg.style.display = 'block'; nlMsg.textContent = 'Network error.'; nlMsg.style.color = '#f43f5e'; })
                .finally(() => { if (nlBtn) { nlBtn.disabled = false; const s = nlBtn.querySelector('span'); if (s) s.textContent = 'Subscribe'; } });
        });
    }

    /* ── 10. PREMIUM MICRO-INTERACTIONS ────────── */
    document.querySelectorAll('.btn--primary, .btn--lg').forEach(btn => {
        btn.addEventListener('mousemove', e => {
            const r = btn.getBoundingClientRect();
            const x = (e.clientX - r.left - r.width / 2) * 0.15;
            const y = (e.clientY - r.top - r.height / 2) * 0.15;
            btn.style.transform = `translateY(-3px) translate(${x}px, ${y}px)`;
        });
        btn.addEventListener('mouseleave', () => { btn.style.transform = ''; });
    });

    document.querySelectorAll('.feature-item, .why-card, .app-card, .equipment-card').forEach(card => {
        card.addEventListener('mousemove', e => {
            const r = card.getBoundingClientRect();
            const cx = (e.clientX - r.left) / r.width - 0.5;
            const cy = (e.clientY - r.top) / r.height - 0.5;
            card.style.transform = `translateY(-8px) perspective(600px) rotateX(${-cy * 4}deg) rotateY(${cx * 4}deg)`;
        });
        card.addEventListener('mouseleave', () => { card.style.transform = ''; });
    });

    /* ── 11. SMOOTH ANCHOR SCROLL ─────────────── */
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const id = a.getAttribute('href');
            if (id === '#') return;
            const target = document.querySelector(id);
            if (target) {
                e.preventDefault();
                const y = target.getBoundingClientRect().top + window.scrollY - 80;
                window.scrollTo({ top: y, behavior: 'smooth' });
            }
        });
    });

    /* ── 13. FULLSCREEN SUCCESS MODAL & AJAX FORM ENGINE ── */
    const showSuccessModal = (title, desc, summaryData) => {
        // Build modal container dynamically so it doesn't exist statically in DOM
        const overlay = document.createElement('div');
        overlay.className = 'ds-success-overlay';
        overlay.id = 'successOverlay';
        overlay.setAttribute('role', 'dialog');
        overlay.setAttribute('aria-modal', 'true');
        overlay.setAttribute('aria-labelledby', 'successTitle');

        let summaryHtml = '';
        if (summaryData) {
            summaryHtml = `<div class="ds-success-summary" id="successSummaryBox" style="display: block;">`;
            for (const [key, value] of Object.entries(summaryData)) {
                if (value) {
                    summaryHtml += `
                        <div class="ds-success-summary-row">
                            <span class="ds-success-summary-label">${key}:</span>
                            <span class="ds-success-summary-value">${value}</span>
                        </div>`;
                }
            }
            summaryHtml += `</div>`;
        }

        overlay.innerHTML = `
            <div class="ds-success-modal" id="successModal">
                <div class="ds-success-glow"></div>
                <div class="ds-success-icon-wrapper">
                    <svg class="ds-success-svg" viewBox="0 0 100 100">
                        <circle class="ds-success-circle" cx="50" cy="50" r="43" />
                        <path class="ds-success-check" d="M30 52 L44 66 L70 38" />
                    </svg>
                </div>
                <h3 class="ds-success-title" id="successTitle">${title}</h3>
                <p class="ds-success-desc" id="successDesc">${desc}</p>
                ${summaryHtml}
                <button type="button" class="ds-success-btn" id="successDismissBtn">
                    <span>Continue</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
            </div>
        `;

        document.body.appendChild(overlay);
        document.body.style.overflow = 'hidden';

        // Trigger particles
        const triggerConfetti = () => {
            const colors = ['#06b6d4', '#2563eb', '#10b981', '#fbbf24', '#ff007f', '#00f2fe'];
            for (let i = 0; i < 60; i++) {
                const particle = document.createElement('div');
                particle.className = 'ds-confetti-particle';
                particle.style.background = colors[Math.floor(Math.random() * colors.length)];
                particle.style.left = Math.random() * 100 + '%';
                particle.style.width = Math.random() * 10 + 6 + 'px';
                particle.style.height = particle.style.width;
                particle.style.top = '-10px';
                particle.style.transform = `rotate(${Math.random() * 360}deg)`;
                particle.style.animationDelay = Math.random() * 0.4 + 's';
                particle.style.animationDuration = Math.random() * 2 + 1.5 + 's';
                overlay.appendChild(particle);
                setTimeout(() => particle.remove(), 4000);
            }
        };

        // Smoothly animate in
        requestAnimationFrame(() => {
            overlay.classList.add('active');
            const modal = overlay.querySelector('.ds-success-modal');
            setTimeout(() => {
                modal?.classList.add('active');
                triggerConfetti();
            }, 100);
        });

        // Dismount/Close logic
        let keyHandler;
        const closeSuccessModal = () => {
            const modal = overlay.querySelector('.ds-success-modal');
            modal?.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
            
            if (keyHandler) {
                window.removeEventListener('keydown', keyHandler);
            }
            
            // Unmount overlay completely from body after transitions finish
            setTimeout(() => {
                overlay.remove();
            }, 600);
        };

        // Event delegation for clicks on dismiss button or background overlay
        overlay.addEventListener('click', (e) => {
            const dismissBtn = e.target.closest('#successDismissBtn') || e.target.closest('.ds-success-btn');
            if (e.target === overlay || dismissBtn) {
                closeSuccessModal();
            }
        });

        // Event listener for Escape key dismiss
        keyHandler = (e) => {
            if (e.key === 'Escape') {
                closeSuccessModal();
            }
        };
        window.addEventListener('keydown', keyHandler);
    };

    // Integrated Multi-Form Submitter
    const handleAJAXSubmit = (formId, submitBtnId, customMsgId, options = {}) => {
        const form = document.getElementById(formId);
        const submitBtn = document.getElementById(submitBtnId);
        const msgContainer = document.getElementById(customMsgId);
        if (!form) return;

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            
            // Block parallel submission
            if (submitBtn?.disabled) return;

            // Setup loading state
            if (submitBtn) {
                submitBtn.disabled = true;
                const textSpan = submitBtn.querySelector('span');
                if (textSpan) {
                    submitBtn.dataset.origText = textSpan.textContent;
                    textSpan.innerHTML = '<span class="ds-loading-indicator"></span> Processing...';
                }
            }

            const formData = new FormData(form);
            
            // Extract summary details for lead generation review
            const summary = {};
            if (formId === 'appOrderForm') {
                summary['App Reference'] = formData.get('app_model');
                summary['Client Name'] = formData.get('name');
                summary['Timeline'] = formData.get('timeline') === '1_month' ? 'Within 1 Month' : formData.get('timeline') === '3_months' ? '1-3 Months' : 'Flexible';
            } else if (formId === 'productQuoteForm') {
                summary['Equipment Reference'] = formData.get('product_model');
                summary['Client Name'] = formData.get('name');
                summary['Quantity'] = formData.get('quantity') || '1';
            } else if (formId === 'contactForm') {
                summary['Client Name'] = formData.get('name');
                summary['Work Email'] = formData.get('email');
                summary['Subject'] = formData.get('subject') || 'General Business Inquiry';
            }

            fetch(typeof dsTheme !== 'undefined' ? dsTheme.ajaxUrl : '/wp-admin/admin-ajax.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(resData => {
                if (resData.success) {
                    form.reset();
                    // Clear messages
                    if (msgContainer) msgContainer.style.display = 'none';
                    
                    // Show gorgeous fullscreen modal popup
                    showSuccessModal(
                        options.successTitle || 'Order Submitted!',
                        options.successDesc || 'Thank you! Your request was securely transmitted to our agency developers.',
                        summary
                    );
                } else {
                    // Fallback to inline message on server error
                    if (msgContainer) {
                        msgContainer.style.display = 'block';
                        msgContainer.textContent = resData.data?.message || 'Error occurred. Please verify your fields.';
                        msgContainer.style.background = 'rgba(244,63,94,0.08)';
                        msgContainer.style.color = '#f43f5e';
                    }
                }
            })
            .catch(() => {
                if (msgContainer) {
                    msgContainer.style.display = 'block';
                    msgContainer.textContent = 'Connection timeout. Please check your network and retry.';
                    msgContainer.style.background = 'rgba(244,63,94,0.08)';
                    msgContainer.style.color = '#f43f5e';
                }
            })
            .finally(() => {
                // Restore button states
                if (submitBtn) {
                    submitBtn.disabled = false;
                    const textSpan = submitBtn.querySelector('span');
                    if (textSpan && submitBtn.dataset.origText) {
                        textSpan.textContent = submitBtn.dataset.origText;
                    }
                }
            });
        });
    };

    // Initialize all beautiful Ajax Lead Forms
    handleAJAXSubmit('appOrderForm', 'appOrderSubmitBtn', 'appOrderFormMsg', {
        successTitle: 'App Order Received!',
        successDesc: 'Awesome choice! We have captured your specifications. A software architect will email you a complete blueprint and quote within 24 hours.'
    });

    handleAJAXSubmit('productQuoteForm', 'quoteSubmitBtn', 'quoteFormMsg', {
        successTitle: 'Quote Request Sent!',
        successDesc: 'Your request for IT hardware pricing has been registered. An operations manager will email you an official pro-forma invoice shortly.'
    });

    handleAJAXSubmit('contactForm', 'contactSubmit', 'contactMessage', {
        successTitle: 'Message Received!',
        successDesc: 'Thank you for reaching out to Data S Trading PLC. We have received your inquiry and will respond within 12 business hours.'
    });
});
