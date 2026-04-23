import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Prefer server-side injected config (from Blade) over Vite build-time env vars.
// This ensures production deployments use correct values even when JS was built locally.
const serverConfig = typeof window !== 'undefined' ? window.__reverbConfig : null;

const key = serverConfig?.key || import.meta.env.VITE_REVERB_APP_KEY;
const host = serverConfig?.host || import.meta.env.VITE_REVERB_HOST || '127.0.0.1';
const port = Number(serverConfig?.port || import.meta.env.VITE_REVERB_PORT || 8080);
const scheme = serverConfig?.scheme || import.meta.env.VITE_REVERB_SCHEME || 'http';
const csrfToken = document.head.querySelector('meta[name="csrf-token"]')?.content;

if (key) {
    window.Pusher = Pusher;

    window.Echo = new Echo({
        broadcaster: 'reverb',
        key: key,
        wsHost: host,
        wsPort: scheme === 'https' ? 443 : port,
        wssPort: scheme === 'https' ? 443 : port,
        forceTLS: scheme === 'https',
        enabledTransports: scheme === 'https' ? ['wss'] : ['ws', 'wss'],
        authEndpoint: '/broadcasting/auth',
        auth: {
            headers: {
                'X-CSRF-TOKEN': csrfToken ?? '',
                'Accept': 'application/json',
            },
        },
    });
}
