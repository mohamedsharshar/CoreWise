import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Fix for double-click issue on links and buttons
document.addEventListener('DOMContentLoaded', function() {
    // Prevent double submissions on forms
    document.querySelectorAll('form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
            if (submitBtn && submitBtn.dataset.submitting === 'true') {
                e.preventDefault();
                return false;
            }
            if (submitBtn) {
                submitBtn.dataset.submitting = 'true';
                setTimeout(function() {
                    submitBtn.dataset.submitting = 'false';
                }, 3000);
            }
        });
    });

    // Fix for links that require double click
    document.querySelectorAll('a[href]').forEach(function(link) {
        // Skip links with special behaviors
        if (link.getAttribute('href').startsWith('#') ||
            link.getAttribute('href').startsWith('javascript:') ||
            link.hasAttribute('x-on:click') ||
            link.hasAttribute('@click')) {
            return;
        }

        let isNavigating = false;
        link.addEventListener('click', function(e) {
            if (isNavigating) {
                e.preventDefault();
                return;
            }
            isNavigating = true;
            setTimeout(function() {
                isNavigating = false;
            }, 1000);
        });
    });
});
