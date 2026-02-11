// Laravel Echo Setup without Vite
// This file initializes Laravel Echo with Pusher for real-time broadcasting

(function() {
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

    console.log('Echo Config:', config);

    // Set Pusher globally
    window.Pusher = Pusher;

    // Initialize Echo
    window.Echo = new Echo({
        broadcaster: 'reverb',
        key: config.key,
        wsHost: config.host,
        wsPort: config.port || 8080,
        wssPort: config.port || 8080,
        forceTLS: config.scheme === 'https',
        encrypted: false,
        disableStats: true,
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

    console.log('Laravel Echo initialized successfully');
    console.log('Echo instance:', window.Echo);
})();
