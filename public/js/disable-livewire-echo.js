// Disable Livewire Echo Support Plugin
// This script prevents Livewire from loading the Echo support plugin

(function() {
    // Override Livewire's plugin loading mechanism
    const originalDefine = window.define;
    
    window.define = function(name, deps, callback) {
        // Block the supportLaravelEcho plugin
        if (name && name.includes('supportLaravelEcho')) {
            console.log('Blocked Livewire Echo plugin from loading');
            return;
        }
        
        // Allow other modules to load normally
        if (originalDefine) {
            return originalDefine.apply(this, arguments);
        }
    };
    
    // Ensure Echo.socketId is always a function
    if (window.Echo && typeof window.Echo.socketId !== 'function') {
        window.Echo.socketId = function() {
            return null;
        };
    }
})();
