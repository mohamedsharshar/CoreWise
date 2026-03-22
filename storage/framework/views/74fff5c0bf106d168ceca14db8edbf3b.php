<?php $__env->startSection('title', $page['title']); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isArabic = app()->getLocale() === 'ar';
    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backLabel = $isArabic ? 'العودة والتخطيط' : 'Back to Solutions';
?>

<style>
    .att-wrap,
    .att-nav,
    .att-hero,
    .att-btn,
    .att-f-card,
    .att-point i {
        --brand-900: #0E3237;
        --brand-800: #183B3F;
        --brand-700: #24464A;
        --brand-600: #2F636A;
        --brand-100: #eaf4f5;
        --brand-050: #f6fbfb;
        --text-main: #102a30;
        --text-muted: #61757c;
    }

    .att-wrap {
        font-family: 'Cairo', sans-serif;
        background: linear-gradient(180deg, var(--brand-100) 0%, #ffffff 62%, var(--brand-050) 100%);
        min-height: 100vh;
        overflow-x: hidden;
    }

    .att-nav {
        position: fixed;
        top: 2rem;
        z-index: 100;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(10px);
        color: var(--brand-900);
        padding: 0.8rem 1.5rem;
        border-radius: 12px;
        text-decoration: none;
        font-weight: bold;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 14px 30px rgba(14, 50, 55, 0.1);
        transition: 0.3s;
        border: 1px solid rgba(47, 99, 106, 0.16);
    }

    .att-nav:hover {
        background: var(--brand-800);
        color: white;
    }

    .att-hero {
        background:
            radial-gradient(circle at 50% 0%, rgba(47, 99, 106, 0.18) 0%, transparent 55%),
            linear-gradient(180deg, rgba(255,255,255,0.98) 0%, rgba(234,244,245,0.95) 100%);
        color: var(--brand-900);
        text-align: center;
        padding: 12rem 2rem 6rem;
        clip-path: ellipse(150% 100% at 50% 0%);
        position: relative;
        box-shadow: inset 0 -30px 50px rgba(47, 99, 106, 0.05);
    }

    .att-glow {
        position: absolute;
        top: 0; left: 50%;
        transform: translateX(-50%);
        width: 100%; max-width: 800px;
        height: 600px;
        background: radial-gradient(circle, rgba(47, 99, 106, 0.16) 0%, transparent 60%);
        pointer-events: none;
    }

    .att-hero-content {
        max-width: 800px;
        margin: 0 auto;
        position: relative;
        z-index: 10;
        animation: scaleIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .att-eb {
        text-transform: uppercase;
        letter-spacing: 0.15em;
        color: var(--brand-600);
        font-weight: 900;
        margin-bottom: 1.5rem;
        display: block;
    }

    .att-hero h1 {
        font-size: clamp(3rem, 6vw, 5rem);
        font-weight: 900;
        line-height: 1.1;
        margin-bottom: 2rem;
    }

    .att-hero p {
        font-size: 1.25rem;
        color: var(--text-muted);
        line-height: 1.8;
        margin-bottom: 3rem;
    }

    .att-btn {
        background: linear-gradient(135deg, var(--brand-800), var(--brand-600));
        color: white;
        padding: 1.2rem 3rem;
        border-radius: 12px;
        font-weight: 900;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.8rem;
        box-shadow: 0 18px 36px rgba(24, 59, 63, 0.2);
        transition: 0.3s;
    }

    .att-btn:hover {
        transform: translateY(-5px);
        background: linear-gradient(135deg, var(--brand-900), var(--brand-700));
    }

    .att-features {
        max-width: 1400px;
        margin: -4rem auto 4rem;
        padding: 0 2rem;
        display: flex;
        gap: 2rem;
        position: relative;
        z-index: 20;
    }

    .att-f-card {
        flex: 1;
        background: white;
        padding: 3rem 2rem;
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(14, 50, 55, 0.08);
        text-align: center;
        border-bottom: 4px solid transparent;
        transition: 0.4s;
        animation: fadeUp 1s both;
    }

    .att-f-card:hover {
        border-bottom-color: var(--brand-600);
        transform: translateY(-10px);
    }

    .att-f-icon {
        background: rgba(47, 99, 106, 0.12);
        color: var(--brand-700);
        width: 80px; height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center; justify-content: center;
        font-size: 2rem;
        margin: 0 auto 1.5rem;
    }

    .att-f-card h3 {
        font-size: 1.3rem; font-weight: 900; color: var(--brand-900); margin-bottom: 1rem;
    }
    .att-f-card p {
        color: var(--text-muted); font-size: 0.95rem; line-height: 1.7;
    }

    .att-split {
        max-width: 1200px; margin: 8rem auto; padding: 0 2rem;
        display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;
    }

    .att-split img {
        width: 100%; border-radius: 24px; box-shadow: 0 30px 60px rgba(14, 50, 55, 0.12);
    }

    .att-split-text h2 {
        font-size: 2.8rem; font-weight: 900; color: var(--brand-900); margin-bottom: 2rem; line-height: 1.2;
    }

    .att-point {
        display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1.5rem;
    }
    .att-point i {
        background: var(--brand-700); color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; margin-top: 5px; flex-shrink: 0;
    }
    .att-point p {
        color: var(--text-main); font-size: 1.1rem; line-height: 1.6; font-weight: bold;
    }

    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 900px) {
        .att-features { flex-direction: column; margin-top: 2rem; }
        .att-split { grid-template-columns: 1fr; text-align: center; }
        .att-point { text-align: start; }
        .att-hero { clip-path: none; padding-bottom: 4rem; }
    }
</style>

<div class="att-wrap" dir="<?php echo e($isArabic ? 'rtl' : 'ltr'); ?>">
    <a href="<?php echo e(route('home')); ?>" class="att-nav" style="<?php echo e($isArabic ? 'right: 2rem; left: auto;' : 'left: 2rem; right: auto;'); ?>">
        <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'right' : 'left'); ?>"></i> <?php echo e($backLabel); ?>

    </a>

    <header class="att-hero">
        <div class="att-glow"></div>
        <div class="att-hero-content">
            <span class="att-eb"><?php echo e($page['eyebrow']); ?></span>
            <h1><?php echo e($page['title']); ?></h1>
            <p><?php echo e($page['subtitle']); ?></p>
            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['primary']['href'] ?? null)): ?>
                <a href="<?php echo e($page['primary']['href']); ?>" class="att-btn">
                    <?php echo e($page['primary']['label']); ?> <i class="fa-solid fa-clock"></i>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </header>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cards->count() > 0): ?>
    <div class="att-features">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cards->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
        <?php $icons = ['fa-stopwatch-20', 'fa-calendar-days', 'fa-location-dot']; ?>
        <div class="att-f-card" style="animation-delay: <?php echo e($index * 0.15); ?>s;">
            <div class="att-f-icon"><i class="fa-solid <?php echo e($icons[$index % count($icons)]); ?>"></i></div>
            <h3><?php echo e($card['title']); ?></h3>
            <p><?php echo e($card['text']); ?></p>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="att-split">
        <div>
            <img src="https://images.unsplash.com/photo-1506784983877-45594efa4cbe?auto=format&fit=crop&w=1200&q=80" alt="Attendance System">
        </div>
        <div class="att-split-text">
            <h2><?php echo e($isArabic ? 'إدارة الوقت كالمحترفين' : 'Manage Time Like a Pro'); ?></h2>
            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $bullets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bullet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <div class="att-point">
                <i class="fa-solid fa-check"></i>
                <p><?php echo e($bullet); ?></p>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\pages\marketing_solutions_attendance.blade.php ENDPATH**/ ?>