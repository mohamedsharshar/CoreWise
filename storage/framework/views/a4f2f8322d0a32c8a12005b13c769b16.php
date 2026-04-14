<?php $__env->startSection('title', $page['title']); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isArabic = app()->getLocale() === 'ar';
    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backLabel = $isArabic ? 'رجوع للشركة' : 'Back to Company';
?>

<style>
    .team-wrap,
    .team-nav,
    .t-val-card,
    .t-btn-cta {
        --brand-900: #0E3237;
        --brand-800: #183B3F;
        --brand-700: #24464A;
        --brand-600: #2F636A;
        --brand-100: #eaf4f5;
        --brand-050: #f6fbfb;
        --text-main: #102a30;
        --text-muted: #60757c;
    }

    .team-wrap {
        font-family: 'Cairo', sans-serif;
        background: linear-gradient(180deg, var(--brand-100) 0%, #ffffff 58%, var(--brand-050) 100%);
        min-height: 100vh;
        overflow-x: hidden;
    }

    .team-nav {
        position: fixed;
        top: 2rem;
        z-index: 100;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        color: var(--brand-900);
        padding: 0.8rem 1.5rem;
        border-radius: 99px;
        text-decoration: none;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 10px 20px rgba(14, 50, 55, 0.1);
        transition: 0.3s;
        border: 1px solid rgba(47, 99, 106, 0.16);
    }
    .team-nav:hover {
        background: var(--brand-800);
        color: white;
    }

    .team-hero {
        text-align: center;
        padding: 10rem 2rem 6rem;
        max-width: 900px;
        margin: 0 auto;
        position: relative;
    }

    .team-circles-bg {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        z-index: 0;
        pointer-events: none;
        overflow: hidden;
    }

    .t-circle {
        position: absolute;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(47, 99, 106, 0.12) 0%, transparent 70%);
        animation: floatImg 8s infinite alternate;
    }

    .team-hero-inner {
        position: relative;
        z-index: 10;
        animation: fadeUp 1s ease-out;
    }

    .team-title {
        font-size: clamp(3rem, 6vw, 5.5rem);
        font-weight: 900;
        color: var(--brand-900);
        line-height: 1;
        margin-bottom: 2rem;
    }

    .team-subtitle {
        font-size: 1.3rem;
        color: var(--brand-600);
        line-height: 1.8;
    }

    .team-gallery {
        max-width: 1200px;
        margin: 0 auto 6rem;
        padding: 0 2rem;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        position: relative;
        z-index: 10;
    }

    .t-img-box {
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(14, 50, 55, 0.14);
        transition: 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        background: white;
    }

    .t-img-box:nth-child(2) {
        transform: translateY(-40px);
    }

    .t-img-box:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 30px 60px rgba(14, 50, 55, 0.2);
    }

    .t-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        aspect-ratio: 4/5;
        display: block;
    }

    .team-values {
        background: white;
        padding: 8rem 2rem;
        border-top-left-radius: 80px;
        border-top-right-radius: 80px;
        box-shadow: 0 -20px 50px rgba(14, 50, 55, 0.05);
    }

    .team-v-grid {
        max-width: 1000px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 3rem;
    }

    .t-val-card {
        padding: 3rem;
        border-radius: 24px;
        background: var(--brand-050);
        border: 1px solid rgba(47, 99, 106, 0.14);
        transition: 0.4s;
    }

    .t-val-card:hover {
        transform: translateY(-10px);
        background: white;
        border-color: rgba(47, 99, 106, 0.22);
        box-shadow: 0 20px 40px rgba(14, 50, 55, 0.1);
    }

    .t-val-card h3 {
        font-size: 1.5rem;
        font-weight: 900;
        color: var(--brand-900);
        margin-bottom: 1rem;
    }
    
    .t-val-card p {
        color: var(--brand-600);
        line-height: 1.7;
    }

    .team-cta {
        max-width: 800px;
        margin: 6rem auto;
        text-align: center;
    }

    .t-btn-cta {
        background: linear-gradient(135deg, var(--brand-800), var(--brand-600));
        color: white;
        padding: 1.5rem 4rem;
        border-radius: 99px;
        font-size: 1.2rem;
        font-weight: 900;
        text-decoration: none;
        box-shadow: 0 20px 40px rgba(24, 59, 63, 0.22);
        transition: 0.3s;
        display: inline-block;
    }

    .t-btn-cta:hover {
        transform: translateY(-5px);
        background: linear-gradient(135deg, var(--brand-900), var(--brand-700));
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes floatImg {
        0% { transform: translate(0, 0); }
        100% { transform: translate(30px, 30px); }
    }

    @media (max-width: 900px) {
        .team-gallery { grid-template-columns: 1fr; }
        .t-img-box:nth-child(2) { transform: none; }
        .team-v-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="team-wrap" dir="<?php echo e($isArabic ? 'rtl' : 'ltr'); ?>">
    <a href="<?php echo e(route('home')); ?>" class="team-nav" style="<?php echo e($isArabic ? 'right: 2rem; left: auto;' : 'left: 2rem; right: auto;'); ?>">
        <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'right' : 'left'); ?>"></i> <?php echo e($backLabel); ?>

    </a>

    <header class="team-hero">
        <div class="team-circles-bg">
            <div class="t-circle" style="width: 400px; height: 400px; top: -100px; left: -100px;"></div>
            <div class="t-circle" style="width: 500px; height: 500px; bottom: -200px; right: -100px; animation-delay: -4s;"></div>
        </div>
        <div class="team-hero-inner">
            <span style="color: #2F636A; font-weight: 900; letter-spacing: 0.2em; text-transform: uppercase;"><?php echo e($page['eyebrow']); ?></span>
            <h1 class="team-title"><?php echo e($page['title']); ?></h1>
            <p class="team-subtitle"><?php echo e($page['subtitle']); ?></p>
        </div>
    </header>

    <section class="team-gallery">
        <div class="t-img-box" style="animation: fadeUp 0.8s ease-out 0.1s both;">
            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=600&q=80" alt="Team 1">
        </div>
        <div class="t-img-box" style="animation: fadeUp 0.8s ease-out 0.3s both;">
            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=600&q=80" alt="Team 2">
        </div>
        <div class="t-img-box" style="animation: fadeUp 0.8s ease-out 0.5s both;">
            <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=600&q=80" alt="Team 3">
        </div>
    </section>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cards->count() > 0): ?>
    <section class="team-values">
        <div style="text-align: center; margin-bottom: 5rem;">
            <h2 style="font-size: 2.5rem; font-weight: 900; color: #0f172a;"><?php echo e($isArabic ? 'قيم فريقنا' : 'Our Team Values'); ?></h2>
        </div>
        <div class="team-v-grid">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <div class="t-val-card">
                <h3><?php echo e($card['title']); ?></h3>
                <p><?php echo e($card['text']); ?></p>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
        
        <div class="team-cta">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['primary']['href'] ?? null)): ?>
                <a href="<?php echo e($page['primary']['href']); ?>" class="t-btn-cta">
                    <?php echo e($page['primary']['label']); ?> <i class="fa-solid fa-heart" style="margin: 0 0.5rem;"></i>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\pages\marketing_company_team.blade.php ENDPATH**/ ?>