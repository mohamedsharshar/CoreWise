<div class="flex items-center gap-3 sm:gap-4 w-full xl:w-auto flex-wrap">
    <!-- Search -->
    <div class="relative order-3 w-full xl:order-1 xl:w-80 xl:flex-none">
        <input type="text" placeholder="<?php echo e(__('dashboard.search')); ?>..." class="w-full bg-white border-none rounded-full py-3 px-5 <?php echo e(app()->getLocale() == 'ar' ? 'pr-10' : 'pl-10'); ?> shadow-sm text-sm focus:ring-2 focus:ring-teal-100 outline-none placeholder-gray-400">
        <i class="fa-solid fa-magnifying-glass absolute top-3.5 <?php echo e(app()->getLocale() == 'ar' ? 'right-4' : 'left-4'); ?> text-gray-400"></i>
    </div>

    <!-- Notification -->
    <div class="order-1 xl:order-2">
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('notification-dropdown');

$key = 'notification-dropdown-' . Auth::id();
$__componentSlots = [];

$key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3728103957-0', $key);

$__html = app('livewire')->mount($__name, $__params, $key, $__componentSlots);

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
    </div>

    <!-- Language Switcher -->
    <div class="relative order-2 xl:order-3">
        <button wire:click="toggleLangMenu" class="circle-btn" data-header-dropdown-trigger>
            <i class="fa-solid fa-globe"></i>
        </button>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($langMenuOpen): ?>
            <div data-header-dropdown-panel class="absolute top-full right-0 mt-2 w-32 bg-white rounded-xl shadow-lg border z-50 <?php echo e(app()->getLocale() == 'ar' ? 'sm:left-0 sm:right-auto' : 'sm:right-0 sm:left-auto'); ?>">
                <a href="<?php echo e(route('locale.switch', 'ar')); ?>" class="block px-4 py-2 text-sm hover:bg-gray-100 rounded-t-xl <?php echo e(app()->getLocale() == 'ar' ? 'text-teal-600 font-bold' : ''); ?>">العربية</a>
                <a href="<?php echo e(route('locale.switch', 'en')); ?>" class="block px-4 py-2 text-sm hover:bg-gray-100 <?php echo e(app()->getLocale() == 'en' ? 'text-teal-600 font-bold' : ''); ?>">English</a>
                <a href="<?php echo e(route('locale.switch', 'fr')); ?>" class="block px-4 py-2 text-sm hover:bg-gray-100 rounded-b-xl <?php echo e(app()->getLocale() == 'fr' ? 'text-teal-600 font-bold' : ''); ?>">Français</a>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <!-- Profile -->
    <div class="relative order-2 xl:order-4">
        <img src="<?php echo e(Auth::user()->avatar_url); ?>" 
             id="dashboard-avatar-main"
             alt="<?php echo e(Auth::user()->name); ?>" 
             wire:click="toggleProfileMenu"
             data-header-dropdown-trigger
             loading="lazy"
             class="w-10 h-10 rounded-full border-2 border-white shadow-md cursor-pointer object-cover">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profileMenuOpen): ?>
            <div data-header-dropdown-panel class="absolute top-full right-0 mt-2 w-[min(92vw,16rem)] sm:w-48 max-w-[calc(100vw-2rem)] bg-white rounded-xl shadow-lg border z-[9999] <?php echo e(app()->getLocale() == 'ar' ? 'sm:left-0 sm:right-auto' : 'sm:right-0 sm:left-auto'); ?>">
                <div class="p-3 border-b flex items-center gap-3">
                    <img src="<?php echo e(Auth::user()->avatar_url); ?>" 
                         id="dashboard-avatar-menu"
                         alt="<?php echo e(Auth::user()->name); ?>"
                         loading="lazy"
                         class="w-8 h-8 rounded-full object-cover shrink-0">
                    <div class="min-w-0 flex-1">
                        <p class="font-bold text-gray-800 text-sm truncate"><?php echo e(Auth::user()->name); ?></p>
                        <p class="text-xs text-gray-400 truncate" title="<?php echo e(Auth::user()->email); ?>"><?php echo e(Auth::user()->email); ?></p>
                    </div>
                </div>
                <a href="<?php echo e(route('profile.index')); ?>" class="block px-4 py-2 text-sm hover:bg-gray-100">
                    <i class="fa-regular fa-user <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                    <?php echo e(__('dashboard.nav.profile')); ?>

                </a>
                <a href="<?php echo e(route('dashboard.settings')); ?>" class="block px-4 py-2 text-sm hover:bg-gray-100">
                    <i class="fa-solid fa-gear <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                    <?php echo e(__('dashboard.nav.settings')); ?>

                </a>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> px-4 py-2 text-sm text-red-500 hover:bg-red-50 rounded-b-xl">
                        <i class="fa-solid fa-right-from-bracket <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('dashboard.nav.logout')); ?>

                    </button>
                </form>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <?php if (! $__env->hasRenderedOnce('4afa6470-91cf-4fc5-9c00-3d10313d8683')): $__env->markAsRenderedOnce('4afa6470-91cf-4fc5-9c00-3d10313d8683'); ?>
    <script>
        window.addEventListener('avatar-updated', (event) => {
            if (event.detail && event.detail.avatarUrl) {
                const avatarMain = document.getElementById('dashboard-avatar-main');
                const avatarMenu = document.getElementById('dashboard-avatar-menu');

                [avatarMain, avatarMenu].forEach((img) => {
                    if (img) {
                        img.src = event.detail.avatarUrl + '?t=' + new Date().getTime();
                    }
                });
            }
        });

        if (!window.__headerDropdownPositionerInitialized) {
            window.__headerDropdownPositionerInitialized = true;

            const HEADER_DROPDOWN_BREAKPOINT = 640;
            const HEADER_DROPDOWN_PADDING = 12;
            const HEADER_DROPDOWN_GAP = 8;

            const resetHeaderDropdownPanel = (panel) => {
                panel.style.position = '';
                panel.style.top = '';
                panel.style.left = '';
                panel.style.right = '';
                panel.style.bottom = '';
                panel.style.marginTop = '';
                panel.style.transform = '';
            };

            const positionHeaderDropdownPanels = () => {
                const panels = document.querySelectorAll('[data-header-dropdown-panel]');

                panels.forEach((panel) => {
                    if (window.innerWidth < HEADER_DROPDOWN_BREAKPOINT) {
                        resetHeaderDropdownPanel(panel);
                        return;
                    }

                    const container = panel.parentElement;
                    const trigger = container ? container.querySelector('[data-header-dropdown-trigger]') : null;

                    if (!trigger) {
                        resetHeaderDropdownPanel(panel);
                        return;
                    }

                    panel.style.position = 'fixed';
                    panel.style.left = '0px';
                    panel.style.right = 'auto';
                    panel.style.top = '0px';
                    panel.style.bottom = 'auto';
                    panel.style.marginTop = '0';
                    panel.style.transform = 'none';

                    const triggerRect = trigger.getBoundingClientRect();
                    const panelRect = panel.getBoundingClientRect();
                    const panelWidth = panelRect.width;
                    const panelHeight = panelRect.height;

                    const alignRight = triggerRect.left > (window.innerWidth - triggerRect.right);
                    let left = alignRight ? (triggerRect.right - panelWidth) : triggerRect.left;

                    left = Math.max(
                        HEADER_DROPDOWN_PADDING,
                        Math.min(left, window.innerWidth - panelWidth - HEADER_DROPDOWN_PADDING)
                    );

                    let top = triggerRect.bottom + HEADER_DROPDOWN_GAP;
                    const maxTop = window.innerHeight - panelHeight - HEADER_DROPDOWN_PADDING;

                    if (maxTop < HEADER_DROPDOWN_PADDING) {
                        top = HEADER_DROPDOWN_PADDING;
                    } else {
                        top = Math.min(top, maxTop);
                    }

                    panel.style.left = `${Math.round(left)}px`;
                    panel.style.top = `${Math.round(top)}px`;
                });
            };

            const scheduleHeaderDropdownPosition = () => {
                window.requestAnimationFrame(() => {
                    window.requestAnimationFrame(positionHeaderDropdownPanels);
                });
            };

            const observer = new MutationObserver(() => {
                scheduleHeaderDropdownPosition();
            });

            observer.observe(document.body, {
                childList: true,
                subtree: true,
            });

            document.addEventListener('click', () => {
                window.setTimeout(scheduleHeaderDropdownPosition, 0);
            }, true);

            document.addEventListener('scroll', scheduleHeaderDropdownPosition, true);
            window.addEventListener('resize', scheduleHeaderDropdownPosition);
            document.addEventListener('DOMContentLoaded', scheduleHeaderDropdownPosition);
            scheduleHeaderDropdownPosition();
        }
    </script>
    <?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/livewire/header-dropdowns.blade.php ENDPATH**/ ?>