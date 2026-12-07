document.addEventListener('turbo:before-render', () => {
    const oldActive = document.querySelector('.desktop-navigation a[data-active="true"]');
    if (oldActive) {
        window.oldActiveRect = oldActive.getBoundingClientRect();
    }
});

document.addEventListener('turbo:load', () => {
    // Add js-active class to html to hide static indicator pills
    document.documentElement.classList.add('js-active');

    const nav = document.querySelector('.desktop-navigation');
    const slidingPill = document.getElementById('nav-active-sliding-pill');
    if (!nav || !slidingPill) return;

    const currentPath = window.location.pathname;
    const items = nav.querySelectorAll('a[data-nav-item]');
    let newActive = null;

    // Remove active styles and attributes from all items
    items.forEach(item => {
        item.classList.remove('text-primary-800', 'font-bold', 'bg-primary-50');
        item.classList.add('text-neutral-600', 'font-medium');
        item.removeAttribute('data-active');
        
        const itemUrl = new URL(item.href);
        if (currentPath === itemUrl.pathname) {
            newActive = item;
        }
    });

    // Fallback prefix matching (e.g. child routes like books/123 -> Layanan)
    if (!newActive) {
        items.forEach(item => {
            const itemUrl = new URL(item.href);
            if (itemUrl.pathname !== '/' && currentPath.startsWith(itemUrl.pathname)) {
                newActive = item;
            }
        });
    }

    // Default to Beranda (first item) if nothing matches
    if (!newActive && items.length > 0) {
        newActive = items[0];
    }

    if (newActive) {
        newActive.classList.add('text-primary-800', 'font-bold', 'bg-primary-50');
        newActive.classList.remove('text-neutral-600', 'font-medium');
        newActive.setAttribute('data-active', 'true');

        const newY = newActive.offsetTop + (newActive.offsetHeight / 2);

        if (window.oldActiveRect) {
            const newRect = newActive.getBoundingClientRect();
            const deltaY = window.oldActiveRect.top - newRect.top;

            // Set to old position instantly (transition: none)
            slidingPill.style.transition = 'none';
            slidingPill.style.transform = `translateY(${newY + deltaY}px) translateY(-50%)`;
            slidingPill.style.opacity = '1';
            
            // Trigger reflow to apply styling before starting transition
            slidingPill.offsetHeight;

            // Slide smoothly to the new position
            slidingPill.style.transition = 'transform 240ms cubic-bezier(0.2, 0.8, 0.2, 1), opacity 240ms ease';
            slidingPill.style.transform = `translateY(${newY}px) translateY(-50%)`;
        } else {
            // Initial load - place instantly without animation
            slidingPill.style.transition = 'none';
            slidingPill.style.transform = `translateY(${newY}px) translateY(-50%)`;
            slidingPill.style.opacity = '1';
        }
    } else {
        slidingPill.style.opacity = '0';
    }

    // Clear old active rect cache
    window.oldActiveRect = null;
});
