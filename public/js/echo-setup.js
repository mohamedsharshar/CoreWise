// Laravel Echo Setup without Vite
// This file initializes Laravel Echo with Pusher for real-time broadcasting

(function() {
    const ECHO_DEBUG = window.ECHO_DEBUG === true;

    function debug(...args) {
        if (ECHO_DEBUG) {
            console.debug(...args);
        }
    }

    // Check if Pusher is loaded
    if (typeof Pusher === 'undefined') {
        console.error('Pusher library not loaded. Please include Pusher JS before this script.');
        return;
    }

    // Check if Echo is loaded
    if (typeof Echo === 'undefined') {
        console.error('Laravel Echo library not loaded. Please include Laravel Echo before this script.');
        return;
    }

    // Get configuration from window object (set in blade template)
    const config = window.echoConfig || {};

    debug('Echo config:', config);

    // Set Pusher globally
    window.Pusher = Pusher;
    Pusher.logToConsole = ECHO_DEBUG;

    // Initialize Echo
    window.Echo = new Echo({
        broadcaster: 'reverb',
        key: config.key,
        wsHost: config.host,
        wsPort: config.port || 8080,
        wssPort: config.port || 8080,
        forceTLS: config.scheme === 'https',
        encrypted: false,
        enableStats: false,
        enabledTransports: ['ws', 'wss'],
        authEndpoint: '/broadcasting/auth',
        auth: {
            headers: {
                'X-CSRF-TOKEN': config.csrfToken,
                'Accept': 'application/json',
            }
        },
        // Add these for Reverb
        cluster: '',
        wsPath: '',
    });

    debug('Laravel Echo initialized successfully');
    debug('Echo instance:', window.Echo);
})();
