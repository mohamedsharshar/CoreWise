<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <!-- Echo Mock - MUST BE FIRST to prevent Livewire errors -->
    <script>
        // Create Echo mock BEFORE anything else loads
        // This ensures window.Echo.socketId is ALWAYS a function,
        // even after the real Echo replaces the mock.
        (function() {
            function mockSocketId() {
                return null;
            }

            function mockChannel() {
                return {
                    listen: function() {
                        return this;
                    },
                    notification: function() {
                        return this;
                    },
                    listenForWhisper: function() {
                        return this;
                    },
                    whisper: function() {
                        return this;
                    },
                    stopListening: function() {
                        return this;
                    },
                    // Presence channel methods
                    here: function() {
                        return this;
                    },
                    joining: function() {
                        return this;
                    },
                    leaving: function() {
                        return this;
                    },
                    error: function() {
                        return this;
                    }
                };
            }

            // Internal storage for the real Echo object
            var _echoInstance = {
                socketId: mockSocketId,
                channel: mockChannel,
                private: mockChannel,
                join: mockChannel,
                leave: function() {},
                leaveChannel: function() {},
                disconnect: function() {},
                connector: {
                    pusher: null
                }
            };

            // Use defineProperty on window so that ANY assignment to window.Echo
            // is intercepted and we can guarantee socketId remains a function.
            Object.defineProperty(window, 'Echo', {
                get: function() {
                    return _echoInstance;
                },
                set: function(newEcho) {
                    if (newEcho && (typeof newEcho === 'object' || typeof newEcho === 'function')) {
                        // If it's the constructor (function), just set it
                        if (typeof newEcho === 'function') {
                            _echoInstance = newEcho;
                        } else {
                            // If it's the instance (object)
                            // Ensure socketId is always a function on the new Echo
                            if (typeof newEcho.socketId !== 'function') {
                                newEcho.socketId = mockSocketId;
                            }
                            _echoInstance = newEcho;
                        }
                    }
                },
                configurable: true,
                enumerable: true
            });
        })();
    </script>

    <!-- Server-side Reverb config: ensures correct values in production regardless of Vite build environment -->
    <script>
        window.__reverbConfig = {
            key: <?php echo json_encode(config('broadcasting.connections.reverb.key', ''), 512) ?>,
            host: <?php echo json_encode(config('broadcasting.connections.reverb.options.host', '127.0.0.1'), 512) ?>,
            port: <?php echo json_encode((int) config('broadcasting.connections.reverb.options.port', 443), 512) ?>,
            scheme: <?php echo json_encode(config('broadcasting.connections.reverb.options.scheme', 'https'), 512) ?>,
        };
    </script>

    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/logo.svg')); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> - HR Genie</title>

    <!-- DNS Prefetch -->
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Toast Notifications -->
    <script src="<?php echo e(asset('js/toast-notifications.js')); ?>"></script>

    <style>
        :root {
            --color-bg-body: #f3f6fc;
            --color-card-bg: #ffffff;
            --color-text-main: #1e293b;
            --color-text-sub: #64748b;
            --color-active: #1e293b;
            --color-accent: #00cba9;
            --sidebar-width: 16rem;
        }

        body {
            font-family: 'Almarai', sans-serif;
            background-color: var(--color-bg-body);
            color: var(--color-text-main);
        }

        /*
           Ensure full-viewport fixed modals (e.g. Monaco editor) can overlay the sidebar.
           Some global GPU-acceleration transforms can create a containing block/stacking context
           and cause fixed overlays to render under the sidebar.
        */
        body.dashboard-layout {
            -webkit-transform: none !important;
            transform: none !important;
            will-change: auto !important;
        }

        /* Layout Fix - Prevent Sidebar Overlap */
        @media (min-width: 1024px) {
            body {
                display: flex;
                flex-direction: row;
            }

            #dashboard-sidebar {
                flex-shrink: 0;
            }

            main {
                flex: 1;
                min-width: 0;
                overflow-x: hidden;
            }
        }

        /* RTL Support */
        [dir="rtl"] {
            text-align: right;
        }

        [dir="ltr"] {
            text-align: left;
        }

        .num-font {
            font-family: 'Inter', sans-serif;
        }

        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #00838f;
            border-radius: 10px;
            transition: background 0.3s ease;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #006064;
        }

        /* For Firefox */
        * {
            scrollbar-width: thin;
            scrollbar-color: #00838f #f1f1f1;
        }

        /* Sidebar Item with Text */
        .sidebar-item-text {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            color: #64748b;
            transition: all 0.2s ease;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            border: 1px solid transparent;
        }

        .sidebar-item-text i {
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-item-text span {
            flex: 1;
            white-space: nowrap;
        }

        .sidebar-item-text:hover {
            color: var(--color-active);
            background: rgba(255, 255, 255, 0.6);
            border-color: rgba(226, 232, 240, 0.85);
        }

        .sidebar-item-text:active {
            transform: scale(0.98);
        }

        .sidebar-item-text.active {
            background: linear-gradient(135deg, #132338 0%, #0f2f46 100%);
            color: white;
            border-color: rgba(15, 23, 42, 0.08);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.16);
        }

        /* Sidebar Item Icon Only */
        .sidebar-item-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: #64748b;
            transition: all 0.2s ease;
            cursor: pointer;
            text-decoration: none;
            font-size: 1.2rem;
            margin: 0 auto;
            border: 1px solid transparent;
        }

        .sidebar-item-icon:hover {
            color: var(--color-active);
            background: rgba(255, 255, 255, 0.62);
            border-color: rgba(226, 232, 240, 0.85);
        }

        .sidebar-item-icon:active {
            transform: scale(0.95);
        }

        .sidebar-item-icon.active {
            background: linear-gradient(135deg, #132338 0%, #0f2f46 100%);
            color: white;
            border-color: rgba(15, 23, 42, 0.08);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.16);
        }

        /* Dashboard Cards */
        .dash-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.01);
            border: 1px solid #ffffff;
        }

        @media (max-width: 1023px) {
            .dash-card {
                border-radius: 20px;
                padding: 18px;
            }
        }

        /* Circle Button */
        .circle-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            transition: 0.2s;
            position: relative;
            cursor: pointer;
        }

        .circle-btn:hover {
            color: var(--color-active);
            transform: scale(1.05);
        }

        /* Alpine.js x-cloak */
        [x-cloak] {
            display: none !important;
        }

        /* Modal animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.2s ease-out;
        }

        .animate-scaleIn {
            animation: scaleIn 0.2s ease-out;
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body class="flex h-screen overflow-hidden bg-[#f3f6fc] dashboard-layout" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>">

    <!-- SIDEBAR (Livewire Component) -->
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('sidebar');

$key = null;
$__componentSlots = [];

$key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-323015212-0', $key);

$__html = app('livewire')->mount($__name, $__params, $key, $__componentSlots);

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
if (isset($__slots)) unset($__slots);
?>

    <div id="dashboard-sidebar-overlay" class="fixed inset-0 z-30 hidden bg-slate-950/35 backdrop-blur-[2px] lg:hidden"></div>

    <!-- MAIN CONTENT AREA -->
    <main class="flex-1 min-w-0 flex flex-col h-screen overflow-y-auto px-3 py-4 sm:px-4 lg:px-6 lg:py-6 scroll-smooth relative w-full">

        <!-- HEADER -->
        <header class="flex flex-col xl:flex-row justify-between items-start xl:items-center gap-4 lg:gap-6 mb-6 lg:mb-8">

            <!-- Welcome & Page Title -->
            <div class="flex w-full items-start justify-between gap-3 xl:w-auto xl:block">
                <div class="flex items-start gap-3 min-w-0">
                    <button type="button" id="dashboard-sidebar-open" class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:border-teal-200 hover:text-[#0b7d88] lg:hidden" aria-label="Open sidebar">
                        <i class="fa-solid fa-bars text-base"></i>
                    </button>

                    <div class="flex flex-col gap-1 min-w-0">
                        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 leading-tight break-words"><?php echo $__env->yieldContent('page_title', __('dashboard.nav.dashboard')); ?></h1>
                    </div>
                </div>
            </div>

            <!-- Top Bar Actions -->
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('header-dropdowns');

$key = null;
$__componentSlots = [];

$key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-323015212-1', $key);

$__html = app('livewire')->mount($__name, $__params, $key, $__componentSlots);

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
        </header>

        <!-- Page Content -->
        <?php echo $__env->yieldContent('content'); ?>

    </main>

    <!-- Toast Notifications -->
    <?php if (isset($component)) { $__componentOriginal7cfab914afdd05940201ca0b2cbc009b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7cfab914afdd05940201ca0b2cbc009b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.toast','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('toast'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7cfab914afdd05940201ca0b2cbc009b)): ?>
<?php $attributes = $__attributesOriginal7cfab914afdd05940201ca0b2cbc009b; ?>
<?php unset($__attributesOriginal7cfab914afdd05940201ca0b2cbc009b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7cfab914afdd05940201ca0b2cbc009b)): ?>
<?php $component = $__componentOriginal7cfab914afdd05940201ca0b2cbc009b; ?>
<?php unset($__componentOriginal7cfab914afdd05940201ca0b2cbc009b); ?>
<?php endif; ?>

    <script src="<?php echo e(asset('js/disable-livewire-echo.js')); ?>"></script>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>


    
    <script>
        // Refresh CSRF token every 30 minutes to prevent expiration
        function refreshCsrfToken() {
            fetch('/refresh-csrf', {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.token) {
                        // Update all CSRF token meta tags
                        document.querySelector('meta[name="csrf-token"]').setAttribute('content', data.token);

                        // Update all CSRF token inputs
                        document.querySelectorAll('input[name="_token"]').forEach(input => {
                            input.value = data.token;
                        });

                        // Update Livewire CSRF token if available
                        if (window.Livewire) {
                            window.Livewire.hook('request', ({
                                options
                            }) => {
                                options.headers = options.headers || {};
                                options.headers['X-CSRF-TOKEN'] = data.token;
                            });
                        }

                        // Token refreshed silently to avoid noisy console output.
                    }
                })
                .catch(error => {
                    console.error('Failed to refresh CSRF token:', error);
                });
        }

        // Initial refresh after 30 minutes
        setInterval(refreshCsrfToken, 30 * 60 * 1000);

        // Also refresh on user activity (every 15 minutes if active)
        let lastActivity = Date.now();
        let activityCheckInterval = setInterval(function() {
            if (Date.now() - lastActivity > 15 * 60 * 1000) {
                refreshCsrfToken();
                lastActivity = Date.now();
            }
        }, 15 * 60 * 1000);

        // Track user activity
        ['mousedown', 'keydown', 'scroll', 'touchstart'].forEach(event => {
            document.addEventListener(event, () => {
                lastActivity = Date.now();
            }, {
                passive: true
            });
        });

        // Handle 419 errors globally
        window.addEventListener('unhandledrejection', function(event) {
            if (event.reason && event.reason.status === 419) {
                showSessionExpiredToast();
                setTimeout(() => window.location.reload(), 2000);
            }
        });

        // Handle Livewire 419 errors
        document.addEventListener('livewire:error', function(event) {
            if (event.detail && event.detail.status === 419) {
                showSessionExpiredToast();
                setTimeout(() => window.location.reload(), 2000);
            }
        });

        function showSessionExpiredToast() {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-4 left-4 z-[9999] bg-yellow-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3';
            toast.innerHTML = `
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span><?php echo e(__("Your session has expired. The page will reload.")); ?></span>
            `;
            document.body.appendChild(toast);
        }

        // Load chat unread count on page load
        <?php if(auth()->guard()->check()): ?>
        function getDashboardSidebarElements() {
            return {
                sidebar: document.getElementById('dashboard-sidebar'),
                overlay: document.getElementById('dashboard-sidebar-overlay'),
            };
        }

        function openDashboardSidebar() {
            const { sidebar, overlay } = getDashboardSidebarElements();
            if (!sidebar || window.innerWidth >= 1024) {
                return;
            }

            sidebar.classList.add('is-mobile-open');
            overlay?.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeDashboardSidebar() {
            const { sidebar, overlay } = getDashboardSidebarElements();
            if (!sidebar) {
                return;
            }

            sidebar.classList.remove('is-mobile-open');
            overlay?.classList.add('hidden');
            document.body.style.overflow = '';
        }

        document.getElementById('dashboard-sidebar-open')?.addEventListener('click', openDashboardSidebar);
        document.getElementById('dashboard-sidebar-overlay')?.addEventListener('click', closeDashboardSidebar);

        closeDashboardSidebar();

        document.addEventListener('click', function(event) {
            if (event.target.closest('[data-dashboard-sidebar-close]')) {
                closeDashboardSidebar();
                return;
            }

            if (window.innerWidth < 1024 && event.target.closest('#dashboard-sidebar a')) {
                closeDashboardSidebar();
            }
        });

        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                closeDashboardSidebar();
            }
        });

        async function loadChatUnreadCount() {
            try {
                const response = await fetch('<?php echo e(route("dashboard.chat.unread-count")); ?>');
                const data = await response.json();

                if (data.success && data.count > 0) {
                    updateChatBadges(data.count);
                }
            } catch (error) {
                console.error('Error loading chat unread count:', error);
            }
        }

        function updateChatBadges(count) {
            const sidebarBadge = document.getElementById('sidebar-chat-badge');
            const sidebarBadgeIcon = document.getElementById('sidebar-chat-badge-icon');

            if (count > 0) {
                const displayCount = count > 99 ? '99+' : count;

                if (sidebarBadge) {
                    sidebarBadge.textContent = displayCount;
                    sidebarBadge.classList.remove('hidden');
                }

                if (sidebarBadgeIcon) {
                    sidebarBadgeIcon.textContent = count > 9 ? '9+' : count;
                    sidebarBadgeIcon.classList.remove('hidden');
                }
            }
        }

        function hasRealtimeEchoConnection() {
            return !!(
                window.Echo &&
                typeof window.Echo.private === 'function' &&
                window.Echo.connector &&
                window.Echo.connector.pusher
            );
        }

        // Setup global chat notifications (for all pages)
        function setupGlobalChatNotifications() {
            const isChatPage = window.location.pathname.includes('/chat');

            if (hasRealtimeEchoConnection()) {
                if (!isChatPage) {
                    listenForMessages();
                }
                return;
            }

            if (isChatPage) {
                return;
            }

            // Load Echo if not loaded
            if (typeof Pusher === 'undefined') {
                // Load Pusher and Echo
                const pusherScript = document.createElement('script');
                pusherScript.src = 'https://js.pusher.com/8.2.0/pusher.min.js';
                pusherScript.onload = () => {
                    const echoScript = document.createElement('script');
                    echoScript.src = 'https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js';
                    echoScript.onload = () => {
                        initializeEcho();
                    };
                    echoScript.onerror = () => {};
                    document.head.appendChild(echoScript);
                };
                pusherScript.onerror = () => {};
                document.head.appendChild(pusherScript);
            } else if (typeof Echo !== 'undefined' && typeof Echo === 'function') {
                initializeEcho();
            }
        }

        function initializeEcho() {
            if (hasRealtimeEchoConnection()) {
                listenForMessages();
                return;
            }

            // Check if Pusher is actually loaded
            if (typeof Pusher === 'undefined') {
                return;
            }

            // Check if Echo constructor exists
            if (typeof Echo === 'undefined' || typeof Echo !== 'function') {
                return;
            }

            var reverbKey = <?php echo json_encode(config('broadcasting.connections.reverb.key', ''), 512) ?>;
            var reverbHost = <?php echo json_encode(config('broadcasting.connections.reverb.options.host', '127.0.0.1'), 512) ?>;
            var reverbPort = <?php echo json_encode(config('broadcasting.connections.reverb.options.port', 8080), 512) ?>;
            var reverbScheme = <?php echo json_encode(config('broadcasting.connections.reverb.options.scheme', 'http'), 512) ?>;

            if (!reverbKey) {
                return;
            }

            window.Pusher = Pusher;
            window.Pusher.logToConsole = false;

            try {
                var realEcho = new Echo({
                    broadcaster: 'reverb',
                    key: reverbKey,
                    wsHost: reverbHost,
                    wsPort: reverbPort,
                    wssPort: reverbPort,
                    forceTLS: reverbScheme === 'https',
                    encrypted: false,
                    enableStats: false,
                    enabledTransports: reverbScheme === 'https' ? ['wss'] : ['ws', 'wss'],
                    authEndpoint: '/broadcasting/auth',
                    auth: {
                        headers: {
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                            'Accept': 'application/json',
                        }
                    },
                    cluster: '',
                    wsPath: '',
                });

                window.Echo = realEcho;
                listenForMessages();
            } catch (e) {
                // Real-time stays disabled, mock Echo is in place
            }
        }

        function listenForMessages() {
            var userId = <?php echo json_encode(Auth::id(), 15, 512) ?>;
            if (!userId) return;

            if (window.__chatNotificationsBound) {
                return;
            }

            if (!hasRealtimeEchoConnection()) {
                return;
            }

            window.__chatNotificationsBound = true;

            window.Echo.private('chat.' + userId)
                .listen('.message.sent', function(data) {
                    loadChatUnreadCount();

                    if (window.toast) {
                        var basePreview = data.message && data.message.length ?
                            data.message :
                            (data.is_audio ? 'Voice note' : (data.attachment_name ? 'Attachment: ' + data.attachment_name : 'New message'));

                        var messagePreview = basePreview.length > 50 ?
                            basePreview.substring(0, 50) + '...' :
                            basePreview;

                        window.toast.chat(
                            data.user.name,
                            messagePreview, {
                                avatar: data.user.avatar,
                                onClick: function() {
                                    window.location.href = '<?php echo e(route("dashboard.chat")); ?>';
                                }
                            }
                        );
                    }
                });
        }

        // Load on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadChatUnreadCount();
            setupGlobalChatNotifications();
        });

        // Reload every 30 seconds
        setInterval(loadChatUnreadCount, 30000);
        <?php endif; ?>

        // Suppress noisy unhandled promise rejections from Livewire polling
        window.addEventListener('unhandledrejection', function(event) {
            if (event.reason && event.reason.status === null && event.reason.body === null) {
                event.preventDefault();
            }
        });
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>