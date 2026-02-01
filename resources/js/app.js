import './bootstrap';

// Simple dropdown and modal handling without Alpine.js
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all dropdowns
    initDropdowns();

    // Initialize all modals
    initModals();

    // Prevent double submissions on forms
    initFormProtection();

    // Initialize success messages
    initSuccessMessages();
});

// Dropdown functionality
function initDropdowns() {
    // Handle dropdown toggles
    document.querySelectorAll('[data-dropdown-toggle]').forEach(function(trigger) {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('data-dropdown-toggle');
            const dropdown = document.getElementById(targetId);

            // Close all other dropdowns
            document.querySelectorAll('[data-dropdown]').forEach(function(d) {
                if (d.id !== targetId) {
                    d.classList.add('hidden');
                }
            });

            // Toggle this dropdown
            dropdown?.classList.toggle('hidden');
        });
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        // Don't close if clicking on a toggle button
        if (e.target.closest('[data-dropdown-toggle]')) {
            return;
        }

        // Close all dropdowns when clicking outside
        if (!e.target.closest('[data-dropdown]')) {
            document.querySelectorAll('[data-dropdown]').forEach(function(dropdown) {
                dropdown.classList.add('hidden');
            });
        }
    });
}

// Modal functionality
function initModals() {
    // Open modal
    document.querySelectorAll('[data-modal-open]').forEach(function(trigger) {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            const modalId = this.getAttribute('data-modal-open');
            openModal(modalId);
        });
    });

    // Close modal
    document.querySelectorAll('[data-modal-close]').forEach(function(trigger) {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            const modal = this.closest('[data-modal]');
            if (modal) {
                closeModal(modal.id);
            }
        });
    });

    // Close on backdrop click
    document.querySelectorAll('[data-modal]').forEach(function(modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this || e.target.hasAttribute('data-modal-backdrop')) {
                closeModal(this.id);
            }
        });
    });

    // Close on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('[data-modal]:not(.hidden)').forEach(function(modal) {
                closeModal(modal.id);
            });
        }
    });
}

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        // Focus first input if exists
        setTimeout(() => {
            const firstInput = modal.querySelector('input, textarea, select');
            firstInput?.focus();
        }, 100);
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
}

// Make modal functions globally available
window.openModal = openModal;
window.closeModal = closeModal;

// Form protection
function initFormProtection() {
    document.querySelectorAll('form').forEach(function(form) {
        // Skip forms that are used for file uploads
        if (form.id === 'avatar-form' || form.querySelector('input[type="file"]')) {
            return;
        }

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
}

// Success message auto-hide
function initSuccessMessages() {
    document.querySelectorAll('[data-auto-hide]').forEach(function(element) {
        const delay = parseInt(element.getAttribute('data-auto-hide')) || 2000;
        setTimeout(function() {
            element.style.transition = 'opacity 0.3s ease';
            element.style.opacity = '0';
            setTimeout(() => element.remove(), 300);
        }, delay);
    });
}

// Call on page load
document.addEventListener('DOMContentLoaded', initSuccessMessages);
