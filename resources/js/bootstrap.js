import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Set CSRF token for all Axios requests
let token = document.head.querySelector('meta[name="csrf-token"]');

if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    // Only log warning if we're on a page that requires authentication
    if (document.body.classList.contains('authenticated') || window.location.pathname.includes('/dashboard') || window.location.pathname.includes('/admin')) {
        console.warn('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
    }
}

// Intercept responses to handle 419 errors
window.axios.interceptors.response.use(
    response => response,
    error => {
        if (error.response && error.response.status === 419) {
            // Show toast notification instead of alert
            const toast = document.createElement('div');
            toast.className = 'fixed top-4 left-1/2 transform -translate-x-1/2 z-[9999] bg-yellow-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3';
            toast.innerHTML = `
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span>Your session has expired. The page will reload.</span>
            `;
            document.body.appendChild(toast);
            setTimeout(() => window.location.reload(), 2000);
        }
        return Promise.reject(error);
    }
);

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import './echo';
