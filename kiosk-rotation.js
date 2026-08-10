// Kiosk rotation controller
(function() {
    console.log('Kiosk rotation started for:', window.location.pathname);
    
    // Don't run in iframes
    if (window.self !== window.top) return;
    
    const currentPath = window.location.pathname;
    
    fetch('/pages.json?_=' + Date.now())
        .then(r => r.json())
        .then(pages => {
            const currentPage = pages.find(p => p.url === currentPath && p.enabled);
            if (!currentPage) return;
            
            const enabledPages = pages.filter(p => p.enabled).sort((a,b) => a.display_order - b.display_order);
            const currentIndex = enabledPages.findIndex(p => p.url === currentPath);
            
            if (currentIndex === -1 || enabledPages.length <= 1) return;
            
            const nextIndex = (currentIndex + 1) % enabledPages.length;
            const nextPage = enabledPages[nextIndex];
            const duration = (currentPage.duration || 30) * 1000;
            
            console.log(`Will rotate to ${nextPage.url} in ${duration/1000}s`);
            
            setTimeout(() => {
                window.location.href = nextPage.url;
            }, duration);
        })
        .catch(err => {
            console.error('Rotation error:', err);
        });
})();
