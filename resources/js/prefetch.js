function prefetchUrl(url) {
    if (!url) return;
    try {
        const urlObj = new URL(url, window.location.origin);
        // Only prefetch internal links (same hostname)
        if (urlObj.hostname !== window.location.hostname) return;

        const path = urlObj.pathname;
        // Avoid prefetching admin pages, auth, api, or logout endpoints
        if (path.startsWith('/admin') || 
            path.startsWith('/api') || 
            path.startsWith('/livewire') || 
            path.includes('/logout') || 
            path.includes('/login') || 
            path.includes('#')
        ) {
            return;
        }

        const cacheKey = `prefetch:${path}${urlObj.search}`;
        if (window[cacheKey]) return; // Already prefetched

        const link = document.createElement('link');
        link.rel = 'prefetch';
        link.href = url;
        document.head.appendChild(link);

        window[cacheKey] = true;
    } catch (e) {
        // Ignore invalid URLs
    }
}

// Hover prefetch for desktop navigation links
document.addEventListener('mouseover', (e) => {
    const link = e.target.closest('a[data-nav-item]');
    if (link && link.href) {
        prefetchUrl(link.href);
    }
});

// Viewport prefetch for cards - limited to max 4 cards per page view
let prefetchObserver = null;
let prefetchedCount = 0;
const MAX_VIEWPORT_PREFETCH = 4;

function initViewportPrefetch() {
    if (!('IntersectionObserver' in window)) return;

    if (prefetchObserver) {
        prefetchObserver.disconnect();
    }
    
    prefetchedCount = 0;

    prefetchObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && prefetchedCount < MAX_VIEWPORT_PREFETCH) {
                const container = entry.target;
                const link = container.querySelector('a') || (container.tagName === 'A' ? container : null);
                if (link && link.href) {
                    prefetchUrl(link.href);
                    prefetchedCount++;
                }
                prefetchObserver.unobserve(container);

                // Stop observer if max prefetch limit reached
                if (prefetchedCount >= MAX_VIEWPORT_PREFETCH) {
                    prefetchObserver.disconnect();
                }
            }
        });
    }, { rootMargin: '100px' });

    // Observe book cards, event items, news items, and card-hover-lift items
    const elementsToObserve = document.querySelectorAll('.card-hover-lift, .book-slide, a[href*="/books/"], a[href*="/news/"], a[href*="/events/"]');
    elementsToObserve.forEach(el => {
        if (prefetchObserver && prefetchedCount < MAX_VIEWPORT_PREFETCH) {
            prefetchObserver.observe(el);
        }
    });
}

document.addEventListener('turbo:load', initViewportPrefetch);
