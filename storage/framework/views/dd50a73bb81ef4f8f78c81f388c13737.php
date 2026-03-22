<?php $__env->startSection('title', $page['title']); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isArabic = app()->getLocale() === 'ar';
    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backLabel = $isArabic ? 'العودة' : 'Back';
    
    // Country colors/themes based on brand palette
    $themePrimary = '#0E3237';
    $themeAccent = '#2F636A';
    $themeSurface = '#eaf4f5';
    $themeSurfaceAlt = '#f6fbfb';
    
    if ($pageSlug === 'egypt') { $themePrimary = '#183B3F'; $themeAccent = '#2F636A'; $bgImg = 'https://images.unsplash.com/photo-1553913861-c0fddf2619ee?auto=format&fit=crop&w=1600&q=80'; }
    elseif ($pageSlug === 'saudi') { $themePrimary = '#0E3237'; $themeAccent = '#24464A'; $bgImg = 'https://images.unsplash.com/photo-1588614959060-4d144f28b207?auto=format&fit=crop&w=1600&q=80'; }
    elseif ($pageSlug === 'uae') { $themePrimary = '#183B3F'; $themeAccent = '#24464A'; $bgImg = 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=1600&q=80'; }
    else { $bgImg = 'https://images.unsplash.com/photo-1524661135-423995f22d0b?auto=format&fit=crop&w=1600&q=80'; }
?>

<style>
    .mkt-page {
        font-family: 'Cairo', sans-serif;
        background: linear-gradient(180deg, <?php echo e($themeSurface); ?> 0%, #ffffff 60%, <?php echo e($themeSurfaceAlt); ?> 100%);
        color: #102a30;
        min-height: 100vh;
        overflow-x: hidden;
    }

    .mkt-nav {
        position: absolute;
        top: 2rem;
        z-index: 50;
        color: <?php echo e($themePrimary); ?>;
        border: 1px solid rgba(47, 99, 106, 0.16);
        background: rgba(255, 255, 255, 0.92);
        padding: 0.6rem 1.2rem;
        border-radius: 99px;
        text-decoration: none;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: 0.3s;
    }
    
    .mkt-nav:hover {
        background: <?php echo e($themePrimary); ?>;
        color: white;
    }

    .mkt-map-bg {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: url('<?php echo e($bgImg); ?>');
        background-size: cover;
        background-position: center;
        opacity: 0.09;
        z-index: 0;
        pointer-events: none;
    }

    .mkt-hero {
        position: relative;
        padding: 12rem 2rem 8rem;
        text-align: center;
        background: linear-gradient(180deg, rgba(255,255,255,0.95) 0%, rgba(234,244,245,0.9) 100%);
        box-shadow: inset 0 -40px 60px rgba(47, 99, 106, 0.05);
        overflow: hidden;
    }

    .mkt-hero-content {
        position: relative;
        z-index: 10;
        max-width: 900px;
        margin: 0 auto;
        animation: dropIn 0.8s ease-out forwards;
    }

    .mkt-eyebrow {
        text-transform: uppercase;
        letter-spacing: 0.15em;
        color: <?php echo e($themeAccent); ?>;
        font-weight: 900;
        font-size: 1.1rem;
        margin-bottom: 1rem;
        display: block;
    }

    .mkt-title {
        font-size: clamp(3rem, 7vw, 5.5rem);
        font-weight: 900;
        line-height: 1.1;
        margin-bottom: 2rem;
        color: <?php echo e($themePrimary); ?>;
    }

    .mkt-subtitle {
        font-size: 1.4rem;
        color: #60757c;
        max-width: 700px;
        margin: 0 auto 3rem;
        line-height: 1.6;
    }

    .mkt-btn {
        background: linear-gradient(135deg, <?php echo e($themePrimary); ?>, <?php echo e($themeAccent); ?>);
        color: white;
        padding: 1.2rem 3rem;
        border-radius: 99px;
        font-weight: bold;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.8rem;
        transition: 0.3s;
        box-shadow: 0 16px 32px rgba(24, 59, 63, 0.18);
    }

    .mkt-btn:hover {
        transform: translateY(-5px) scale(1.05);
        filter: brightness(1.05);
    }

    .mkt-feature-grid {
        max-width: 1200px;
        margin: 0 auto;
        padding: 4rem 2rem 8rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        position: relative;
        z-index: 10;
    }

    .mkt-card {
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(47, 99, 106, 0.12);
        padding: 3rem;
        border-radius: 20px;
        transition: 0.4s;
        border-top: 4px solid transparent;
        box-shadow: 0 18px 34px rgba(14, 50, 55, 0.06);
    }

    .mkt-card:hover {
        background: white;
        border-top-color: <?php echo e($themeAccent); ?>;
        transform: translateY(-10px);
    }

    .mkt-c-num {
        font-size: 3rem;
        font-weight: 900;
        color: rgba(47, 99, 106, 0.25);
        margin-bottom: 1rem;
        line-height: 1;
    }

    .mkt-card h3 {
        font-size: 1.4rem;
        font-weight: 800;
        margin-bottom: 1rem;
        color: <?php echo e($themePrimary); ?>;
    }

    .mkt-card p {
        color: #60757c;
        line-height: 1.8;
    }

    .mkt-insight {
        background: rgba(255, 255, 255, 0.82);
        padding: 6rem 2rem;
        margin-top: 4rem;
        text-align: center;
    }
    
    .mkt-insight-content {
        max-width: 800px;
        margin: 0 auto;
    }

    @keyframes dropIn {
        from { opacity: 0; transform: scale(0.9) translateY(-30px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
</style>

<div class="mkt-page" dir="<?php echo e($isArabic ? 'rtl' : 'ltr'); ?>">
    <a href="<?php echo e(route('home')); ?>" class="mkt-nav" style="<?php echo e($isArabic ? 'right: 2rem; left: auto;' : 'left: 2rem; right: auto;'); ?>">
        <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'right' : 'left'); ?>"></i> <?php echo e($backLabel); ?>

    </a>

    <header class="mkt-hero">
        <div class="mkt-map-bg"></div>
        <div class="mkt-hero-content">
            <span class="mkt-eyebrow"><?php echo e($page['eyebrow']); ?></span>
            <h1 class="mkt-title"><?php echo e($page['title']); ?></h1>
            <p class="mkt-subtitle"><?php echo e($page['subtitle']); ?></p>
            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['primary']['href'] ?? null)): ?>
                <a href="<?php echo e($page['primary']['href']); ?>" class="mkt-btn">
                    <?php echo e($page['primary']['label']); ?> <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'left' : 'right'); ?>"></i>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </header>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cards->count() > 0): ?>
    <section class="mkt-feature-grid">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
        <div class="mkt-card" style="animation: dropIn 0.8s ease-out <?php echo e($index * 0.2); ?>s both;">
            <div class="mkt-c-num">0<?php echo e($loop->iteration); ?></div>
            <h3><?php echo e($card['title']); ?></h3>
            <p><?php echo e($card['text']); ?></p>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sections->count() > 0): ?>
    <section class="mkt-insight">
        <div class="mkt-insight-content">
            <h2 style="font-size: 2.5rem; font-weight: 900; margin-bottom: 3rem;"><?php echo e($isArabic ? 'لماذا هذا السوق؟' : 'Market Insights'); ?></h2>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <div style="margin-bottom: 2rem; text-align: <?php echo e($isArabic ? 'right' : 'left'); ?>; background: white; padding: 2rem; border-radius: 16px; border: 1px solid rgba(47,99,106,0.12); box-shadow: 0 14px 28px rgba(14,50,55,0.05);">
                    <h3 style="font-size: 1.5rem; color: <?php echo e($themeAccent); ?>; font-weight: bold; margin-bottom: 1rem;"><?php echo e($section['title']); ?></h3>
                    <p style="color: #60757c; line-height: 1.8;"><?php echo e($section['body']); ?></p>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\pages\marketing_markets.blade.php ENDPATH**/ ?>