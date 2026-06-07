(function () {
    'use strict';

    const viewer = document.getElementById('demoViewer');
    if (!viewer) return;

    // Disable right-click on demo viewer
    viewer.addEventListener('contextmenu', function (e) {
        e.preventDefault();
        return false;
    });

    // Disable drag on images/videos
    viewer.querySelectorAll('img, video').forEach(function (el) {
        el.setAttribute('draggable', 'false');
        el.addEventListener('dragstart', function (e) { e.preventDefault(); });
    });

    // Block common keyboard shortcuts
    document.addEventListener('keydown', function (e) {
        // Ctrl+U (view source), Ctrl+S (save), Ctrl+Shift+I/J/C (devtools)
        if (e.ctrlKey || e.metaKey) {
            const key = e.key.toLowerCase();
            if (key === 'u' || key === 's') {
                e.preventDefault();
                return false;
            }
            if (e.shiftKey && (key === 'i' || key === 'j' || key === 'c')) {
                e.preventDefault();
                return false;
            }
        }
        // F12
        if (e.key === 'F12') {
            e.preventDefault();
            return false;
        }
    });

    // Discourage text selection in demo area
    viewer.classList.add('no-select');

    // Prevent video download via controlsList (also set in HTML)
    viewer.querySelectorAll('video').forEach(function (video) {
        video.setAttribute('controlsList', 'nodownload noplaybackrate');
        video.addEventListener('contextmenu', function (e) { e.preventDefault(); });
    });
})();
