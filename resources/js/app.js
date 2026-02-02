import './bootstrap';

// Success message auto-hide only
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[data-auto-hide]').forEach(function(element) {
        const delay = parseInt(element.getAttribute('data-auto-hide')) || 2000;
        setTimeout(function() {
            element.style.transition = 'opacity 0.3s ease';
            element.style.opacity = '0';
            setTimeout(() => element.remove(), 300);
        }, delay);
    });
});
