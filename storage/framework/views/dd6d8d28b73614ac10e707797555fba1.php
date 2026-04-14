<?php $__env->startSection('title', $page['title']); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isArabic = app()->getLocale() === 'ar';
    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backLabel = $isArabic ? 'الرئيسية' : 'Home';
?>

<style>
    .sp-page,
    .sp-nav,
    .sp-cta-main,
    .sp-step,
    .sp-icon,
    .sp-points {
        --brand-900: #0E3237;
        --brand-800: #183B3F;
        --brand-700: #24464A;
        --brand-600: #2F636A;
        --brand-100: #eaf4f5;
        --brand-050: #f6fbfb;
        --text-main: #102a30;
        --text-muted: #60757c;
    }

    .sp-page {
        font-family: 'Cairo', sans-serif;
        background:
            radial-gradient(circle at top, rgba(47, 99, 106, 0.16) 0%, transparent 48%),
            linear-gradient(180deg, var(--brand-100) 0%, #ffffff 56%, var(--brand-050) 100%);
        min-height: 100vh;
        color: var(--text-main);
        position: relative;
        overflow-x: hidden;
    }

    .sp-nav {
        position: absolute;
        top: 2rem;
        z-index: 50;
        background: rgba(255, 255, 255, 0.92);
        color: var(--brand-900);
        border: 1px solid rgba(47, 99, 106, 0.14);
        padding: 0.8rem 1.5rem;
        border-radius: 99px;
        text-decoration: none;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: 0.3s;
        backdrop-filter: blur(10px);
    }
    
    .sp-nav:hover {
        background: var(--brand-800);
        color: white;
    }

    .sp-glow {
        position: absolute;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(47, 99, 106, 0.16) 0%, transparent 60%);
        top: -200px;
        left: 50%;
        transform: translateX(-50%);
        pointer-events: none;
        animation: pulse 4s infinite alternate;
    }

    .sp-hero {
        padding: 12rem 2rem 6rem;
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
        position: relative;
        z-index: 10;
        animation: fadeUp 1s ease-out;
    }

    .sp-hero h1 {
        font-size: clamp(3rem, 6vw, 5rem);
        font-weight: 900;
        line-height: 1.1;
        margin-bottom: 1.5rem;
        background: linear-gradient(135deg, var(--brand-900), var(--brand-600));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .sp-hero p {
        font-size: 1.3rem;
        color: var(--text-muted);
        line-height: 1.7;
        margin-bottom: 3rem;
    }

    .sp-cta-main {
        background: linear-gradient(135deg, var(--brand-800), var(--brand-600));
        color: white;
        font-size: 1.2rem;
        font-weight: 900;
        padding: 1.2rem 3.5rem;
        border-radius: 99px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 18px 36px rgba(24, 59, 63, 0.22);
        transition: 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .sp-cta-main:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 22px 42px rgba(14, 50, 55, 0.26);
    }

    .sp-steps-grid {
        max-width: 1000px;
        margin: 4rem auto;
        padding: 0 2rem;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        position: relative;
        z-index: 10;
    }

    .sp-step {
        background: rgba(255, 255, 255, 0.86);
        border: 1px solid rgba(47, 99, 106, 0.12);
        padding: 2.5rem;
        border-radius: 24px;
        box-shadow: 0 18px 34px rgba(14, 50, 55, 0.06);
        text-align: center;
        transition: 0.4s;
    }

    .sp-step:hover {
        background: white;
        border-color: rgba(47, 99, 106, 0.22);
        transform: translateY(-10px);
    }

    .sp-icon {
        width: 60px;
        height: 60px;
        background: rgba(47, 99, 106, 0.12);
        color: var(--brand-700);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin: 0 auto 1.5rem;
    }

    .sp-step h3 {
        font-size: 1.2rem;
        font-weight: 800;
        margin-bottom: 0.8rem;
        color: var(--brand-900);
    }

    .sp-step p {
        color: var(--text-muted);
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .sp-points {
        background: rgba(255, 255, 255, 0.82);
        border-top: 1px solid rgba(47, 99, 106, 0.08);
        padding: 6rem 2rem;
        margin-top: 4rem;
        text-align: center;
    }

    .sp-points ul {
        list-style: none;
        padding: 0;
        max-width: 600px;
        margin: 0 auto;
        text-align: <?php echo e($isArabic ? 'right' : 'left'); ?>;
    }

    .sp-points li {
        margin-bottom: 1.5rem;
        font-size: 1.1rem;
        color: var(--text-main);
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        line-height: 1.6;
    }

    .sp-points i {
        color: var(--brand-600);
        margin-top: 5px;
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes pulse {
        0% { opacity: 0.5; transform: translateX(-50%) scale(1); }
        100% { opacity: 0.8; transform: translateX(-50%) scale(1.1); }
    }

    @media (max-width: 900px) {
        .sp-steps-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="sp-page" dir="<?php echo e($isArabic ? 'rtl' : 'ltr'); ?>">
    <a href="<?php echo e(route('home')); ?>" class="sp-nav" style="<?php echo e($isArabic ? 'right: 2rem; left: auto;' : 'left: 2rem; right: auto;'); ?>">
        <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'right' : 'left'); ?>"></i> <?php echo e($backLabel); ?>

    </a>

    <div class="sp-glow"></div>

    <header class="sp-hero">
        <span style="display: block; color: #2F636A; font-weight: 900; letter-spacing: 0.1em; margin-bottom: 1rem;">
            <?php echo e($page['eyebrow']); ?>

        </span>
        <h1><?php echo e($page['title']); ?></h1>
        <p><?php echo e($page['subtitle']); ?></p>
        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['primary']['href'] ?? null)): ?>
            <a href="<?php echo e($page['primary']['href']); ?>" class="sp-cta-main">
                <?php echo e($page['primary']['label']); ?> <i class="fa-solid fa-calendar-check"></i>
            </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        
        <div style="margin-top: 4rem; position: relative; z-index: 10;">
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80" alt="Demo" style="width: 100%; border-radius: 20px; box-shadow: 0 20px 50px rgba(14,50,55,0.18); object-fit: cover; aspect-ratio: 16/9;">
        </div>
    </header>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cards->count() > 0): ?>
    <section class="sp-steps-grid">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
        <?php $icons = ['fa-laptop', 'fa-comments', 'fa-rocket', 'fa-check']; ?>
        <div class="sp-step" style="animation: fadeUp 0.6s ease-out <?php echo e($index * 0.2); ?>s both;">
            <div class="sp-icon"><i class="fa-solid <?php echo e($icons[$index % count($icons)]); ?>"></i></div>
            <h3><?php echo e($card['title']); ?></h3>
            <p><?php echo e($card['text']); ?></p>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bullets->count() > 0): ?>
    <section class="sp-points">
        <h2 style="font-size: 2.5rem; font-weight: 900; margin-bottom: 3rem;">
            <?php echo e($isArabic ? 'ماذا تتوقع؟' : 'What to expect?'); ?>

        </h2>
        <ul>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $bullets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bullet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <li>
                <i class="fa-solid fa-asterisk"></i>
                <?php echo e($bullet); ?>

            </li>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </ul>
    </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\pages\marketing_special.blade.php ENDPATH**/ ?>