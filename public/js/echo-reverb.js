// Laravel Echo Setup for Reverb
(function () {
    const ECHO_DEBUG = window.ECHO_DEBUG === true;

    const debug = (...args) => {
        if (ECHO_DEBUG) {
            console.debug(...args);
        }
    };

    if (typeof Pusher === 'undefined') {
        console.error('Pusher library not loaded');
        return;
    }

    if (typeof Echo === 'undefined') {
        console.error('Laravel Echo library not loaded');
        return;
    }

    const config = window.echoConfig || {};
    window.Pusher = Pusher;
    Pusher.logToConsole = ECHO_DEBUG;

    debug('Echo config:', config);

    try {
        window.Echo = new Echo({
            broadcaster: 'reverb',
            key: config.key,
            wsHost: config.host || '127.0.0.1',
            wsPort: config.port || 8080,
            wssPort: config.port || 8080,
            forceTLS: false,
            encrypted: false,
            enableStats: false,
            enabledTransports: ['ws', 'wss'],
            authEndpoint: '/broadcasting/auth',
            auth: {
                headers: {
                    'X-CSRF-TOKEN': config.csrfToken,
                    Accept: 'application/json',
                },
            },
        });

        debug('Laravel Echo initialized');

        if (window.Echo.connector && window.Echo.connector.pusher) {
            const pusher = window.Echo.connector.pusher;

            pusher.connection.bind('connected', () => {
                debug('Connected to Reverb. Socket ID:', pusher.connection.socket_id);
            });

            pusher.connection.bind('unavailable', () => {
                console.error('Reverb unavailable');
            });

            pusher.connection.bind('failed', () => {
                console.error('Reverb connection failed');
            });

            pusher.connection.bind('disconnected', () => {
                debug('Disconnected from Reverb');
            });

            pusher.connection.bind('error', (error) => {
                console.error('Reverb connection error:', error);
            });

            pusher.connection.bind('state_change', (states) => {
                debug('Reverb state:', states.previous, '->', states.current);
            });
        }
    } catch (error) {
        console.error('Failed to initialize Echo:', error);
    }
})();
