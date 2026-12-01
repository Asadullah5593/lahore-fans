import './bootstrap';

// Font Awesome — matches the icon set used across lahorefan.com (fab / fas / far).
import '@fortawesome/fontawesome-free/css/all.min.css';

import Alpine from 'alpinejs';

// Bootstrap remains available for the page components.
import * as bootstrap from 'bootstrap';

window.Alpine = Alpine;
window.bootstrap = bootstrap;

Alpine.start();

// Mobile navigation overlays the page and preserves its scroll position.
const header = document.querySelector('.site-header');
const menuToggle = header?.querySelector('.lf-mobile-toggle');
const mobileMenu = document.getElementById('mobileNavigation');
if (menuToggle && mobileMenu) {
    const shopToggle = header.querySelector('.lf-mobile-shop-toggle');
    const shopLinks = document.getElementById('mobileShopLinks');
    const actions = header.querySelector('.lf-mobile-actions');
    const desktop = window.matchMedia('(min-width: 992px)');
    let open = false;
    let savedScroll = 0;
    let bodyStyles;
    let backgroundState = [];

    const resizeMenu = () => {
        if (open) {
            const viewport = window.visualViewport;
            const bottom = viewport ? viewport.height + viewport.offsetTop : window.innerHeight;
            mobileMenu.style.setProperty('--lf-menu-height', `${Math.max(0, bottom - mobileMenu.getBoundingClientRect().top)}px`);
        }
    };
    const setOpen = (next, restoreFocus = true) => {
        if (next === open) return;
        open = next;
        menuToggle.setAttribute('aria-expanded', String(open));
        menuToggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        menuToggle.querySelector('i').className = open ? 'bi bi-x-square' : 'lf-hamburger';
        mobileMenu.hidden = !open;
        actions.inert = open;
        if (open) {
            savedScroll = window.scrollY;
            bodyStyles = document.body.getAttribute('style');
            Object.assign(document.body.style, { position: 'fixed', top: `-${savedScroll}px`, width: '100%', overflow: 'hidden' });
            backgroundState = [...document.body.children]
                .filter(element => element !== header && !['SCRIPT', 'STYLE'].includes(element.tagName))
                .map(element => [element, element.inert]);
            backgroundState.forEach(([element]) => { element.inert = true; });
            resizeMenu();
        } else {
            if (bodyStyles === null) document.body.removeAttribute('style');
            else document.body.setAttribute('style', bodyStyles);
            backgroundState.forEach(([element, inert]) => { element.inert = inert; });
            window.scrollTo({ top: savedScroll, behavior: 'instant' });
            if (shopLinks) shopLinks.hidden = true;
            shopToggle?.setAttribute('aria-expanded', 'false');
            shopToggle?.setAttribute('aria-label', 'Expand Shop categories');
            if (restoreFocus) menuToggle.focus({ preventScroll: true });
        }
    };
    menuToggle.addEventListener('click', () => setOpen(!open));
    shopToggle?.addEventListener('click', () => {
        const expanded = shopToggle.getAttribute('aria-expanded') !== 'true';
        shopToggle.setAttribute('aria-expanded', String(expanded));
        shopToggle.setAttribute('aria-label', expanded ? 'Collapse Shop categories' : 'Expand Shop categories');
        shopLinks.hidden = !expanded;
    });
    mobileMenu.querySelectorAll('a').forEach(link => link.addEventListener('click', () => setOpen(false, false)));
    document.addEventListener('click', event => {
        if (open && !header.contains(event.target)) setOpen(false);
    });
    document.addEventListener('keydown', event => {
        if (!open) return;
        if (event.key === 'Escape') { event.preventDefault(); setOpen(false); }
        if (event.key === 'Tab') {
            const focusable = [...header.querySelectorAll('a[href], button')]
                .filter(element => element.getClientRects().length && !element.closest('[inert]'));
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
            else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
        }
    });
    desktop.addEventListener('change', () => { if (desktop.matches) setOpen(false, false); });
    window.addEventListener('resize', resizeMenu);
    window.visualViewport?.addEventListener('resize', resizeMenu);
    window.addEventListener('pagehide', () => setOpen(false, false));
}
