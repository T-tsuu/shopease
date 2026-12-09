/* ==========================================================================
   ShopEase — interaction & motion layer
   Vanilla JS + GSAP/ScrollTrigger (progressively enhanced)
   ========================================================================== */
(function () {
    'use strict';

    const qs  = (sel, root = document) => root.querySelector(sel);
    const qsa = (sel, root = document) => Array.from(root.querySelectorAll(sel));
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const csrf = () => qs('meta[name="csrf-token"]')?.content || '';

    async function postJSON(url, data) {
        // Accept either a FormData (forms) or a plain object (small AJAX calls).
        const body = data instanceof FormData ? data : new FormData();
        if (!(data instanceof FormData)) {
            Object.entries(data || {}).forEach(([k, v]) => body.append(k, v));
        }
        const response = await fetch(url, {
            method: 'POST',
            body,
            headers: { 'X-Requested-With': 'fetch', 'X-CSRF-Token': csrf() },
            credentials: 'same-origin'
        });
        if (!response.ok) throw new Error('HTTP ' + response.status);
        return response.json();
    }

    /* ----------------------------- Toasts ------------------------------- */
    function toast(message, type = 'success') {
        const stack = qs('#toastStack');
        if (!stack) return;
        const el = document.createElement('div');
        el.className = 'toast toast--' + (type === 'error' ? 'error' : 'success');
        el.innerHTML = '<span class="icon-wrap">' +
            (type === 'error'
                ? '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5m0 3h.01"/></svg>'
                : '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>') +
            '</span><span></span>';
        el.lastElementChild.textContent = message;
        stack.appendChild(el);
        setTimeout(() => {
            el.classList.add('is-leaving');
            setTimeout(() => el.remove(), 400);
        }, 3600);
    }

    qsa('.js-flash').forEach(node => {
        toast(node.dataset.message, node.dataset.type);
        node.remove();
    });

    /* --------------------------- Navbar --------------------------------- */
    const navbar = qs('#navbar');
    const onScroll = () => navbar?.classList.toggle('is-scrolled', window.scrollY > 24);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    const nav = qs('#mainNav');
    qs('[data-menu-toggle]')?.addEventListener('click', () => {
        nav?.classList.toggle('is-open');
    });

    qsa('.nav__link--drop').forEach(btn => {
        btn.addEventListener('click', e => {
            if (window.innerWidth <= 960) {
                e.preventDefault();
                btn.parentElement.classList.toggle('is-open');
                btn.setAttribute('aria-expanded', String(btn.parentElement.classList.contains('is-open')));
            }
        });
    });

    /* ------------------------ Search overlay ---------------------------- */
    const searchOverlay = qs('#searchOverlay');
    function openSearch() {
        searchOverlay?.classList.add('is-open');
        searchOverlay?.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        setTimeout(() => qs('#searchInput')?.focus(), 250);
    }
    function closeSearch() {
        searchOverlay?.classList.remove('is-open');
        searchOverlay?.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }
    qs('[data-search-open]')?.addEventListener('click', openSearch);
    qs('[data-search-close]')?.addEventListener('click', closeSearch);
    searchOverlay?.addEventListener('click', e => {
        if (e.target === searchOverlay) closeSearch();
    });

    /* -------------------------- Cart drawer ----------------------------- */
    const drawer = qs('#cartDrawer');
    const backdrop = qs('.drawer-backdrop');
    function openCart() {
        drawer?.classList.add('is-open');
        backdrop?.classList.add('is-open');
        drawer?.setAttribute('aria-hidden', 'false');
    }
    function closeCart() {
        drawer?.classList.remove('is-open');
        backdrop?.classList.remove('is-open');
        drawer?.setAttribute('aria-hidden', 'true');
    }
    qsa('[data-cart-open]').forEach(btn => btn.addEventListener('click', openCart));
    qsa('[data-cart-close]').forEach(btn => btn.addEventListener('click', closeCart));

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') { closeCart(); closeSearch(); nav?.classList.remove('is-open'); }
    });

    function updateCartUI(data) {
        if (!data) return;
        qsa('[data-cart-count]').forEach(el => { el.textContent = data.count ?? 0; });

        if (typeof data.items_html === 'string') {
            qsa('[data-cart-items]').forEach(el => { el.innerHTML = data.items_html; });
        }
        if (data.totals) {
            qsa('[data-cart-subtotal]').forEach(el => {
                el.textContent = data.totals.subtotal_formatted;
            });
            const mapping = {
                '[data-summary-subtotal]': 'subtotal_formatted',
                '[data-summary-discount]': 'discount_formatted',
                '[data-summary-shipping]': 'shipping_formatted',
                '[data-summary-total]': 'total_formatted'
            };
            Object.entries(mapping).forEach(([selector, key]) => {
                qsa(selector).forEach(el => {
                    el.textContent = key === 'discount_formatted' ? '- ' + data.totals[key] : data.totals[key];
                });
            });
            qsa('[data-shipping-bar]').forEach(el => {
                el.innerHTML = data.shipping_html || '';
            });
        }
        const empty = (data.count ?? 0) === 0;
        qsa('[data-cart-foot]').forEach(el => { el.hidden = empty; });
        if (empty && location.pathname.indexOf('cart.php') !== -1) {
            // Keep the page visible; the server-rendered empty state appears on reload.
        }
    }

    /* ------------------------ Add to cart (AJAX) ------------------------ */
    document.addEventListener('submit', async e => {
        const form = e.target.closest('form[data-ajax-cart]');
        if (!form) return;
        e.preventDefault();
        const button = qs('button[type="submit"]', form);
        if (button) button.disabled = true;
        try {
            const data = await postJSON(form.action, new FormData(form));
            if (!data.ok) { toast(data.message || 'Une erreur est survenue.', 'error'); return; }
            updateCartUI(data);
            toast(data.message || 'Ajouté au panier.');
            openCart();
        } catch (err) {
            toast('Impossible de contacter le serveur.', 'error');
        } finally {
            if (button) button.disabled = false;
        }
    });

    /* --------------------- Quantity / remove in cart -------------------- */
    document.addEventListener('click', async e => {
        const qtyBtn = e.target.closest('[data-qty-action]');
        const removeBtn = e.target.closest('[data-cart-remove]');
        if (!qtyBtn && !removeBtn) return;

        const wrap = qtyBtn?.closest('[data-cart-qty]');
        const id = wrap ? wrap.dataset.cartQty : removeBtn?.dataset.cartRemove;
        if (!id) return;

        let qty = null;
        if (qtyBtn) {
            const current = Number(qs('span', wrap)?.textContent || 1);
            qty = qtyBtn.dataset.qtyAction === 'inc' ? current + 1 : current - 1;
        }

        try {
            const data = await postJSON('update-cart.php', { id, qty: qty ?? 0, remove: removeBtn ? 1 : 0 });
            if (!data.ok) { toast(data.message || 'Erreur.', 'error'); return; }
            updateCartUI(data);
            if (removeBtn) toast(data.message);
        } catch (err) {
            toast('Impossible de mettre à jour le panier.', 'error');
        }
    });

    /* --------------------------- Wishlist ------------------------------- */
    document.addEventListener('click', async e => {
        const btn = e.target.closest('[data-wish]');
        if (!btn) return;
        try {
            const data = await postJSON('wishlist-toggle.php', { id: btn.dataset.wish });
            if (!data.ok) { toast(data.message || 'Erreur.', 'error'); return; }
            qsa('[data-wishlist-count]').forEach(el => { el.textContent = data.count ?? 0; });
            qsa('[data-wish="' + btn.dataset.wish + '"]').forEach(b => {
                b.classList.toggle('is-active', data.active);
                if (b.classList.contains('wish-toggle')) {
                    b.innerHTML = (data.active
                        ? '<svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.7"><path d="M20.8 5.6a5.3 5.3 0 0 0-7.5 0L12 6.9l-1.3-1.3a5.3 5.3 0 0 0-7.5 7.5L12 21l8.8-7.9a5.3 5.3 0 0 0 0-7.5Z"/></svg> Dans mes favoris'
                        : '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M20.8 5.6a5.3 5.3 0 0 0-7.5 0L12 6.9l-1.3-1.3a5.3 5.3 0 0 0-7.5 7.5L12 21l8.8-7.9a5.3 5.3 0 0 0 0-7.5Z"/></svg> Ajouter aux favoris');
                }
            });
            toast(data.message);
        } catch (err) {
            toast('Impossible de contacter le serveur.', 'error');
        }
    });

    const clearWish = qs('[data-wishlist-clear]');
    clearWish?.addEventListener('click', async () => {
        try {
            const data = await postJSON('wishlist-toggle.php', { clear: 1 });
            if (!data.ok) { toast(data.message || 'Erreur.', 'error'); return; }
            qsa('[data-wishlist-count]').forEach(el => { el.textContent = '0'; });
            qsa('[data-wish]').forEach(b => b.classList.remove('is-active'));
            const grid = qs('#wishlistGrid');
            if (grid && data.empty_html) grid.innerHTML = data.empty_html;
            clearWish.hidden = true;
            toast(data.message);
        } catch (err) {
            toast('Impossible de contacter le serveur.', 'error');
        }
    });

    /* -------------------------- Newsletter ------------------------------ */
    const newsletter = qs('[data-newsletter]');
    newsletter?.addEventListener('submit', async e => {
        e.preventDefault();
        const input = qs('input[name="email"]', newsletter);
        try {
            const data = await postJSON(newsletter.action, new FormData(newsletter));
            toast(data.message, data.ok ? 'success' : 'error');
            if (data.ok && input) input.value = '';
        } catch (err) {
            toast('Impossible de contacter le serveur.', 'error');
        }
    });

    /* --------------------------- Share button --------------------------- */
    qs('#shareProduct')?.addEventListener('click', async () => {
        try {
            if (navigator.share) {
                await navigator.share({ title: document.title, url: location.href });
            } else if (navigator.clipboard) {
                await navigator.clipboard.writeText(location.href);
                toast('Lien copié dans le presse-papiers.');
            }
        } catch (err) { /* partage annulé */ }
    });

    /* ---------------------- Product gallery / tabs ---------------------- */
    document.addEventListener('click', e => {
        const step = e.target.closest('[data-stepper] [data-step]');
        if (!step) return;
        const wrap = step.closest('[data-stepper]');
        const display = qs('[data-stepper-value]', wrap);
        const hidden = qs('input[name="quantity"]', wrap);
        const max = Number(wrap.dataset.max || 10);
        const value = Math.max(1, Math.min(max, Number(display?.textContent || 1) + Number(step.dataset.step)));
        if (display) display.textContent = String(value);
        if (hidden) hidden.value = String(value);
    });

    qsa('.pdp__thumb').forEach(thumb => {
        thumb.addEventListener('click', () => {
            const main = qs('#mainProductImage');
            if (main) {
                main.src = thumb.dataset.src || qs('img', thumb)?.src;
                main.alt = thumb.dataset.alt || main.alt;
            }
            qsa('.pdp__thumb').forEach(t => t.classList.toggle('is-active', t === thumb));
        });
    });

    qsa('.acc__head').forEach(head => {
        head.addEventListener('click', () => {
            const item = head.closest('.acc__item, .faq-item');
            if (!item) return;
            const willOpen = !item.classList.contains('is-open');
            qsa('.acc__item.is-open, .faq-item.is-open').forEach(other => other.classList.remove('is-open'));
            if (willOpen) item.classList.add('is-open');
        });
    });

    /* ---------------------- Filters auto submit ------------------------- */
    qsa('form[data-auto-submit]').forEach(form => {
        qsa('select, input[type="checkbox"], input[type="radio"]', form).forEach(control => {
            control.addEventListener('change', () => form.requestSubmit());
        });
    });

    /* -------------------------- 3D card tilt ---------------------------- */
    if (!reduced && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        qsa('[data-tilt]').forEach(card => {
            card.addEventListener('mousemove', e => {
                const r = card.getBoundingClientRect();
                const x = (e.clientX - r.left) / r.width - .5;
                const y = (e.clientY - r.top) / r.height - .5;
                card.style.setProperty('--rx', (-y * 6).toFixed(2) + 'deg');
                card.style.setProperty('--ry', (x * 6).toFixed(2) + 'deg');
            });
            card.addEventListener('mouseleave', () => {
                card.style.setProperty('--rx', '0deg');
                card.style.setProperty('--ry', '0deg');
            });
        });
    }

    /* ---------------------- GSAP scroll choreography -------------------- */
    if (!reduced && window.gsap && window.ScrollTrigger) {
        gsap.registerPlugin(ScrollTrigger);

        // Hero entrance is CSS-driven (keyframes) so it never depends on JS timing.
        // GSAP handles scroll-linked choreography below.

        // Reveal groups — cards drop in like dominoes.
        qsa('.reveal-group').forEach(group => {
            const items = qsa('.reveal', group);
            if (!items.length) return;
            gsap.from(items, {
                y: 56, opacity: 0, rotateX: 7, stagger: .1, duration: .85, ease: 'power3.out',
                scrollTrigger: { trigger: group, start: 'top 86%', once: true }
            });
        });

        // Standalone reveals.
        qsa('.reveal').forEach(el => {
            if (el.closest('.reveal-group')) return;
            gsap.from(el, {
                y: 42, opacity: 0, duration: .8, ease: 'power3.out',
                scrollTrigger: { trigger: el, start: 'top 90%', once: true }
            });
        });

        // Parallax ambient orbs.
        qsa('[data-parallax]').forEach(orb => {
            const speed = parseFloat(orb.dataset.parallax) || .1;
            gsap.to(orb, {
                y: () => window.innerHeight * speed,
                ease: 'none',
                scrollTrigger: { trigger: document.body, start: 'top top', end: 'bottom bottom', scrub: 1 }
            });
        });
    }
})();
