import './bootstrap';

// Service Worker for offline support (optional)
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        // You can register a service worker here if needed
        console.log('App loaded successfully');
    });
}
