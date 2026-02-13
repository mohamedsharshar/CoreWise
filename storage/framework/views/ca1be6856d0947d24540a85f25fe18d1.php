<!-- Toast Notification Component -->
<div id="toast-container" class="fixed bottom-4 left-4 z-[9999] space-y-3" style="direction: ltr;">
    <!-- Toasts will be dynamically added here -->
</div>

<style>
    .toast {
        min-width: 300px;
        max-width: 500px;
        padding: 1rem 1.5rem;
        border-radius: 0.75rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        gap: 1rem;
        animation: slideIn 0.3s ease-out;
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
    }

    .toast::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
    }

    .toast-success {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.95), rgba(5, 150, 105, 0.95));
        color: #1f2937;
    }

    .toast-success::before {
        background: #10b981;
    }

    .toast-error {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.95), rgba(220, 38, 38, 0.95));
        color: #1f2937;
    }

    .toast-error::before {
        background: #ef4444;
    }

    .toast-warning {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.95), rgba(217, 119, 6, 0.95));
        color: #1f2937;
    }

    .toast-warning::before {
        background: #f59e0b;
    }

    .toast-info {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.95), rgba(37, 99, 235, 0.95));
        color: #1f2937;
    }

    .toast-info::before {
        background: #3b82f6;
    }

    .toast-icon {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(0, 0, 0, 0.1);
        flex-shrink: 0;
        color: #1f2937;
    }

    .toast-content {
        flex: 1;
    }

    .toast-title {
        font-weight: 700;
        font-size: 0.95rem;
        margin-bottom: 0.25rem;
    }

    .toast-message {
        font-size: 0.875rem;
        opacity: 0.95;
    }

    .toast-close {
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(0, 0, 0, 0.1);
        cursor: pointer;
        transition: all 0.2s;
        flex-shrink: 0;
        color: #1f2937;
    }

    .toast-close:hover {
        background: rgba(0, 0, 0, 0.2);
        transform: scale(1.1);
    }

    @keyframes slideIn {
        from {
            transform: translateX(-400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(-400px);
            opacity: 0;
        }
    }

    .toast-exit {
        animation: slideOut 0.3s ease-in forwards;
    }

    .toast-progress {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 3px;
        background: rgba(255, 255, 255, 0.5);
        animation: progress linear;
    }

    @keyframes progress {
        from {
            width: 100%;
        }
        to {
            width: 0%;
        }
    }
</style>

<script>
    // Toast Notification System
    window.showToast = function(message, type = 'success', duration = 4000) {
        const container = document.getElementById('toast-container');
        
        const icons = {
            success: '<i class="fa-solid fa-check"></i>',
            error: '<i class="fa-solid fa-xmark"></i>',
            warning: '<i class="fa-solid fa-exclamation"></i>',
            info: '<i class="fa-solid fa-info"></i>'
        };

        const titles = {
            success: '<?php echo e(__("messages.success")); ?>',
            error: '<?php echo e(__("messages.error")); ?>',
            warning: '<?php echo e(__("messages.warning")); ?>',
            info: '<?php echo e(__("messages.info")); ?>'
        };

        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <div class="toast-icon">
                ${icons[type]}
            </div>
            <div class="toast-content">
                <div class="toast-title">${titles[type]}</div>
                <div class="toast-message">${message}</div>
            </div>
            <button class="toast-close" onclick="this.parentElement.remove()">
                <i class="fa-solid fa-times"></i>
            </button>
            <div class="toast-progress" style="animation-duration: ${duration}ms;"></div>
        `;

        container.appendChild(toast);

        // Auto remove after duration
        setTimeout(() => {
            toast.classList.add('toast-exit');
            setTimeout(() => toast.remove(), 300);
        }, duration);
    };

    // Confirmation Dialog
    window.showConfirm = function(message, onConfirm, options = {}) {
        const {
            title = '<?php echo e(__("messages.confirm")); ?>',
            confirmText = '<?php echo e(__("messages.yes")); ?>',
            cancelText = '<?php echo e(__("messages.no")); ?>',
            type = 'warning'
        } = options;

        const overlay = document.createElement('div');
        overlay.className = 'fixed inset-0 bg-black bg-opacity-50 z-[9999] flex items-center justify-center';
        overlay.style.animation = 'fadeIn 0.2s ease-out';
        
        const colors = {
            warning: 'orange',
            danger: 'red',
            info: 'blue',
            success: 'green'
        };
        
        const color = colors[type] || 'orange';
        
        overlay.innerHTML = `
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden" style="animation: scaleIn 0.3s ease-out;">
                <div class="bg-gradient-to-r from-${color}-500 to-${color}-600 px-6 py-4">
                    <h3 class="text-xl font-bold text-white">${title}</h3>
                </div>
                <div class="p-6">
                    <p class="text-gray-700 text-lg mb-6">${message}</p>
                    <div class="flex gap-3">
                        <button class="confirm-btn flex-1 bg-${color}-500 hover:bg-${color}-600 text-white px-6 py-3 rounded-lg font-bold transition">
                            ${confirmText}
                        </button>
                        <button class="cancel-btn px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-bold transition">
                            ${cancelText}
                        </button>
                    </div>
                </div>
            </div>
        `;

        document.body.appendChild(overlay);

        overlay.querySelector('.confirm-btn').onclick = () => {
            overlay.remove();
            if (onConfirm) onConfirm();
        };

        overlay.querySelector('.cancel-btn').onclick = () => {
            overlay.remove();
        };

        overlay.onclick = (e) => {
            if (e.target === overlay) overlay.remove();
        };
    };

    // Add animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes scaleIn {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
    `;
    document.head.appendChild(style);
</script>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/components/toast.blade.php ENDPATH**/ ?>