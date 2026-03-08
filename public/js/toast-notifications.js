// Toast Notification System
class ToastNotification {
    constructor() {
        this.debugEnabled = window.TOAST_DEBUG === true;
        this.container = null;
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.init());
        } else {
            this.init();
        }
    }

    debug(...args) {
        if (this.debugEnabled) {
            console.debug(...args);
        }
    }

    init() {
        // Create container if not exists
        if (!document.getElementById('toast-container')) {
            this.container = document.createElement('div');
            this.container.id = 'toast-container';
            this.container.className = 'fixed bottom-4 left-4 z-[9999] flex flex-col gap-3';
            this.container.style.cssText = 'max-width: 400px;';
            document.body.appendChild(this.container);
        } else {
            this.container = document.getElementById('toast-container');
        }
    }

    show(options) {
        const {
            title = 'Notification',
            message = '',
            type = 'info', // info, success, error, warning, chat
            duration = 5000,
            avatar = null,
            onClick = null,
            playSound = false
        } = options;

        // Ensure container exists
        if (!this.container) {
            this.init();
        }

        // If still no container, create it immediately
        if (!this.container) {
            this.container = document.createElement('div');
            this.container.id = 'toast-container';
            this.container.className = 'fixed bottom-4 left-4 z-[9999] flex flex-col gap-3';
            this.container.style.cssText = 'max-width: 400px;';
            document.body.appendChild(this.container);
        }

        // Play sound if requested
        if (playSound) {
            this.playNotificationSound();
        }

        // Create toast element
        const toast = document.createElement('div');
        toast.className = `toast-notification transform transition-all duration-300 ease-in-out -translate-x-full opacity-0`;
        
        const bgColors = {
            info: 'bg-blue-500',
            success: 'bg-green-500',
            error: 'bg-red-500',
            warning: 'bg-yellow-500',
            chat: 'bg-teal-500'
        };

        const icons = {
            info: 'fa-info-circle',
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            chat: 'fa-comment'
        };

        const bgColor = bgColors[type] || bgColors.info;
        const icon = icons[type] || icons.info;

        toast.innerHTML = `
            <div class="${bgColor} text-gray-900 rounded-xl shadow-2xl overflow-hidden cursor-pointer hover:scale-105 transition-transform">
                <div class="flex items-start gap-3 p-4">
                    ${avatar ? `
                        <img src="${avatar}" alt="Avatar" class="w-10 h-10 rounded-full border-2 border-white">
                    ` : `
                        <div class="w-10 h-10 rounded-full bg-black bg-opacity-10 flex items-center justify-center text-gray-900">
                            <i class="fas ${icon} text-xl"></i>
                        </div>
                    `}
                    <div class="flex-1 min-w-0">
                        <h4 class="font-bold text-sm mb-1 text-gray-900">${this.escapeHtml(title)}</h4>
                        <p class="text-sm opacity-90 line-clamp-2 text-gray-800">${this.escapeHtml(message)}</p>
                    </div>
                    <button onclick="this.closest('.toast-notification').remove()" class="text-gray-900 opacity-70 hover:opacity-100 transition">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="h-1 bg-black bg-opacity-20">
                    <div class="h-full bg-black bg-opacity-40 progress-bar" style="animation: progress ${duration}ms linear;"></div>
                </div>
            </div>
        `;

        // Add click handler
        if (onClick) {
            toast.querySelector('.cursor-pointer').addEventListener('click', (e) => {
                if (!e.target.closest('button')) {
                    onClick();
                    toast.remove();
                }
            });
        }

        // Add to container
        this.container.appendChild(toast);

        // Animate in
        setTimeout(() => {
            toast.classList.remove('-translate-x-full', 'opacity-0');
        }, 10);

        // Auto remove
        setTimeout(() => {
            this.remove(toast);
        }, duration);

        return toast;
    }

    remove(toast) {
        toast.classList.add('-translate-x-full', 'opacity-0');
        setTimeout(() => {
            if (toast.parentNode) {
                toast.remove();
            }
        }, 300);
    }

    playNotificationSound() {
        try {
            const audio = new Audio('/sounds/notification.mp3');
            audio.volume = 0.5;
            audio.play().catch(e => {
                this.debug('Could not play notification sound:', e);
            });
        } catch (e) {
            this.debug('Error playing sound:', e);
        }
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Shorthand methods
    info(title, message, options = {}) {
        return this.show({ ...options, title, message, type: 'info' });
    }

    success(title, message, options = {}) {
        return this.show({ ...options, title, message, type: 'success' });
    }

    error(title, message, options = {}) {
        return this.show({ ...options, title, message, type: 'error' });
    }

    warning(title, message, options = {}) {
        return this.show({ ...options, title, message, type: 'warning' });
    }

    chat(title, message, options = {}) {
        return this.show({ ...options, title, message, type: 'chat', playSound: true });
    }
}

// Add CSS for progress animation
if (!document.getElementById('toast-notification-styles')) {
    const toastStyles = document.createElement('style');
    toastStyles.id = 'toast-notification-styles';
    toastStyles.textContent = `
        @keyframes progress {
            from { width: 100%; }
            to { width: 0%; }
        }
        
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    `;
    document.head.appendChild(toastStyles);
}

// Initialize global toast instance
window.toast = new ToastNotification();
