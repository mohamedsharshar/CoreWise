// Laravel Echo Setup for Reverb (Optimized)
(function() {
    // Check if Pusher is loaded
    if (typeof Pusher === 'undefined') {
        console.error('❌ Pusher library not loaded');
        return;
    }

    // Check if Echo is loaded
    if (typeof Echo === 'undefined') {
        console.error('❌ Laravel Echo library not loaded');
        return;
    }

    // Get configuration
    const config = window.echoConfig || {};
    
    console.log('🔧 Echo Config:', config);

    // Set Pusher globally
    window.Pusher = Pusher;

    // Enable Pusher logging for debugging
    Pusher.logToConsole = true;

    try {
        // Initialize Echo with Reverb
        window.Echo = new Echo({
            broadcaster: 'reverb',
            key: config.key,
            wsHost: config.host || '127.0.0.1',
            wsPort: config.port || 8080,
            wssPort: config.port || 8080,
            forceTLS: false,
            encrypted: false,
            disableStats: true,
            enabledTransports: ['ws', 'wss'],
            authEndpoint: '/broadcasting/auth',
            auth: {
                headers: {
                    'X-CSRF-TOKEN': config.csrfToken,
                    'Accept': 'application/json',
                }
            }
        });

        console.log('✅ Laravel Echo initialized successfully');
        console.log('📡 Echo instance:', window.Echo);

        // Listen for connection events
        if (window.Echo.connector && window.Echo.connector.pusher) {
            const pusher = window.Echo.connector.pusher;
            
            pusher.connection.bind('connecting', () => {
                console.log('🔄 Connecting to Reverb...');
            });

            pusher.connection.bind('connected', () => {
                console.log('✅ Connected to Reverb!');
                console.log('📡 Socket ID:', pusher.connection.socket_id);
            });

            pusher.connection.bind('unavailable', () => {
                console.error('❌ Reverb unavailable');
            });

            pusher.connection.bind('failed', () => {
                console.error('❌ Connection failed');
            });

            pusher.connection.bind('disconnected', () => {
                console.warn('⚠️ Disconnected from Reverb');
            });

            pusher.connection.bind('error', (error) => {
                console.error('❌ Connection error:', error);
            });

            pusher.connection.bind('state_change', (states) => {
                console.log('🔄 Connection state changed:', states.previous, '→', states.current);
            });
        }

    } catch (error) {
        console.error('❌ Failed to initialize Echo:', error);
    }
})();
