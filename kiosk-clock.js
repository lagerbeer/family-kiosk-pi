// Populates the shared header clock (#kioskTime / #kioskDate) used across kiosk pages.
(function () {
    function tick() {
        const now = new Date();
        const timeEl = document.getElementById('kioskTime');
        const dateEl = document.getElementById('kioskDate');
        if (timeEl) {
            timeEl.textContent = now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
        }
        if (dateEl) {
            dateEl.textContent = now.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric' });
        }
    }
    tick();
    setInterval(tick, 1000);
})();
