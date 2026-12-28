document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.auto-hide').forEach((alert) => {
        window.setTimeout(() => alert.remove(), 3000);
    });
});