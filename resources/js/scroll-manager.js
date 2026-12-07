// Save sidebar scroll position right before DOM is replaced
document.addEventListener('turbo:before-render', () => {
    // Only persist scroll position on desktop screen sizes (>= 1024px)
    if (window.innerWidth >= 1024) {
        const sidebar = document.querySelector('.sticky-sidebar');
        if (sidebar) {
            window.sidebarScrollTop = sidebar.scrollTop;
        }
    } else {
        window.sidebarScrollTop = 0; // Reset scroll on mobile drawer
    }
});

// Restore sidebar scroll position right after DOM swap
document.addEventListener('turbo:render', () => {
    const sidebar = document.querySelector('.sticky-sidebar');
    if (sidebar) {
        if (window.innerWidth >= 1024 && window.sidebarScrollTop !== undefined) {
            sidebar.scrollTop = window.sidebarScrollTop;
        } else {
            sidebar.scrollTop = 0; // Always reset to top on mobile layouts
        }
    }
});

// Scroll management for page-content changes
document.addEventListener('turbo:load', () => {
    // If we have an anchor hash in the URL, scroll to it smoothly
    if (window.location.hash) {
        const target = document.querySelector(window.location.hash);
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
            return;
        }
    }

    // Otherwise, scroll window to the top
    if ('scrollRestoration' in history) {
        history.scrollRestoration = 'manual';
    }
    window.scrollTo(0, 0);
});
