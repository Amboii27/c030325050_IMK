import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * Helper global ringan untuk toast notification antarmuka frontend.
 * Belum terhubung ke database / backend (tahap frontend review).
 */
window.showPortalToast = function (message, type = 'default') {
  window.dispatchEvent(
    new CustomEvent('portal-toast', { detail: { message, type } })
  );
};

Alpine.start();
