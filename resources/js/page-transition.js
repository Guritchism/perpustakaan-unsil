let requestTimeout = null;

// Before visit: start transition out and auto-close mobile drawer
document.addEventListener('turbo:visit', () => {
    const pageContent = document.getElementById('page-content');
    if (pageContent) {
        pageContent.classList.add('page-leaving');
    }

    // Auto-close mobile drawer on navigation
    const backdrop = document.getElementById('mobile-menu-backdrop');
    const drawer = document.getElementById('mobile-menu-drawer');
    if (drawer && !drawer.classList.contains('-translate-x-full')) {
        backdrop?.classList.add('opacity-0');
        drawer?.classList.add('-translate-x-full');
        document.body.classList.remove('overflow-hidden');
        setTimeout(() => {
            backdrop?.classList.add('hidden');
        }, 300);
    }
});

// Request starts: start skeleton timeout (only if not displaying a cached preview)
document.addEventListener('turbo:request-start', () => {
    if (document.documentElement.hasAttribute('data-turbo-preview')) {
        return; // Skip skeleton on cache hits
    }
    requestTimeout = setTimeout(() => {
        const pageContent = document.getElementById('page-content');
        if (pageContent) {
            pageContent.classList.add('loading-skeleton');
        }
    }, 150);
});

// Request ends: clear skeleton timeout and remove class
document.addEventListener('turbo:request-end', () => {
    if (requestTimeout) {
        clearTimeout(requestTimeout);
    }
    const pageContent = document.getElementById('page-content');
    if (pageContent) {
        pageContent.classList.remove('loading-skeleton');
    }
});

// Wrap Turbo rendering in native View Transition if supported (skip if mobile drawer is open)
document.addEventListener('turbo:before-render', (event) => {
    const drawer = document.getElementById('mobile-menu-drawer');
    const isDrawerOpen = drawer && !drawer.classList.contains('-translate-x-full');

    if (document.startViewTransition && !isDrawerOpen) {
        event.preventDefault();
        const transition = document.startViewTransition(() => {
            event.detail.resume();
        });

        // Suppress uncaught exception console errors if transition is aborted by newer navigations
        transition.finished?.catch(() => {});
        transition.ready?.catch(() => {});
        transition.updateCallbackDone?.catch(() => {});
    }
});

// Turbo renders: remove page-leaving class to transition in and ensure drawer is closed
document.addEventListener('turbo:render', () => {
    const pageContent = document.getElementById('page-content');
    if (pageContent) {
        pageContent.classList.remove('page-leaving');
        
        // Reset animations on hero element if exists
        const hero = pageContent.querySelector('.animate-hero-reveal');
        if (hero) {
            hero.style.animation = 'none';
            hero.offsetHeight; // trigger reflow
            hero.style.animation = '';
        }
    }

    // Safety guard: ensure mobile drawer is closed on render
    const backdrop = document.getElementById('mobile-menu-backdrop');
    const drawer = document.getElementById('mobile-menu-drawer');
    if (drawer && !drawer.classList.contains('-translate-x-full')) {
        backdrop?.classList.add('opacity-0');
        drawer?.classList.add('-translate-x-full');
        document.body.classList.remove('overflow-hidden');
        backdrop?.classList.add('hidden');
    }
});
