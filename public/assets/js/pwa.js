/**
 * PWA — Service Worker Registration & Install Prompt Handler
 * مؤسسة خبرة التصاميم للمقاولات العامة
 */

// ── 1. Register Service Worker ─────────────────────────────────────────────
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then((reg) => {
                console.log('[PWA] Service Worker registered:', reg.scope);
            })
            .catch((err) => {
                console.warn('[PWA] Service Worker registration failed:', err);
            });
    });
}

// ── 2. Install Prompt (A2HS) ───────────────────────────────────────────────
let deferredPrompt = null;
const popup      = document.getElementById('pwaInstallPopup');
const installBtn = document.getElementById('pwaInstallBtn');
const dismissBtn = document.getElementById('pwaDismissBtn');

// Capture the browser's install event
window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;

    // Show popup after a short delay (better UX than instant)
    setTimeout(() => {
        if (popup) {
            popup.style.display = 'flex';
            popup.setAttribute('aria-hidden', 'false');
            popup.classList.add('pwa-popup-show');
        }
    }, 3000);
});

// User clicks "Install"
if (installBtn) {
    installBtn.addEventListener('click', async () => {
        if (!deferredPrompt) return;

        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;

        console.log('[PWA] Install outcome:', outcome);
        deferredPrompt = null;
        hidePopup();
    });
}

// User clicks "Later"
if (dismissBtn) {
    dismissBtn.addEventListener('click', () => {
        hidePopup();
        // Don't show again for 24 hours
        localStorage.setItem('pwaDismissed', Date.now());
    });
}

// Hide the popup after successful install
window.addEventListener('appinstalled', () => {
    console.log('[PWA] App installed!');
    hidePopup();
});

function hidePopup() {
    if (popup) {
        popup.classList.remove('pwa-popup-show');
        setTimeout(() => {
            popup.style.display = 'none';
            popup.setAttribute('aria-hidden', 'true');
        }, 400);
    }
}

// Respect dismissal cooldown
document.addEventListener('DOMContentLoaded', () => {
    const dismissed = localStorage.getItem('pwaDismissed');
    if (dismissed) {
        const hoursAgo = (Date.now() - parseInt(dismissed)) / 3600000;
        if (hoursAgo < 24) {
            // Prevent showing again within 24h
            window.removeEventListener('beforeinstallprompt', () => {});
        }
    }
});
