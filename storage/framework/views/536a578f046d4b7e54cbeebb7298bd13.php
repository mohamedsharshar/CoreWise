<?php $__env->startSection('title', $page['title']); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isArabic = app()->getLocale() === 'ar';
    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backLabel = $isArabic ? 'العودة للمكتبة' : 'Back to library';
?>

<style>
    .res-body,
    .res-nav,
    .res-hero,
    .res-card,
    .card-icon-wrapper,
    .cta-button {
        --brand-900: #0E3237;
        --brand-800: #183B3F;
        --brand-700: #24464A;
        --brand-600: #2F636A;
        --brand-100: #eaf4f5;
        --brand-050: #f6fbfb;
        --text-main: #102a30;
        --text-muted: #60757c;
    }

    .res-body {
        background: linear-gradient(180deg, var(--brand-100) 0%, #ffffff 56%, var(--brand-050) 100%);
        min-height: 100vh;
        font-family: 'Cairo', sans-serif;
    }

    .res-nav {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: white;
        padding: 0.8rem 1.5rem;
        border-radius: 99px;
        box-shadow: 0 10px 30px rgba(14, 50, 55, 0.06);
        color: var(--brand-900);
        font-weight: bold;
        text-decoration: none;
        margin: 2rem;
        transition: 0.3s;
        border: 1px solid rgba(47, 99, 106, 0.14);
    }
    .res-nav:hover {
        background: var(--brand-800);
        color: white;
    }

    .res-hero {
        background: linear-gradient(135deg, rgba(255,255,255,0.96), rgba(234,244,245,0.92));
        color: var(--brand-900);
        padding: 8rem 2rem 10rem;
        border-radius: 0 0 40px 40px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .res-hero::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(47, 99, 106, 0.16) 0%, transparent 60%);
        pointer-events: none;
        animation: rotateBg 20s linear infinite;
    }
    
    @keyframes rotateBg {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .header-content {
        position: relative;
        z-index: 10;
        max-width: 800px;
        margin: 0 auto;
        animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .res-tag {
        background: rgba(47, 99, 106, 0.1);
        padding: 0.5rem 1.5rem;
        border-radius: 99px;
        display: inline-block;
        margin-bottom: 2rem;
        border: 1px solid rgba(47, 99, 106, 0.18);
        color: var(--brand-700);
    }

    .res-hero h1 {
        font-size: 4rem;
        font-weight: 900;
        margin-bottom: 1.5rem;
        line-height: 1.2;
    }

    .res-hero p {
        font-size: 1.2rem;
        color: var(--text-muted);
        line-height: 1.8;
    }

    .res-masonry {
        max-width: 1300px;
        margin: -6rem auto 4rem;
        padding: 0 2rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 2rem;
        position: relative;
        z-index: 20;
    }

    .res-card {
        background: white;
        border-radius: 24px;
        padding: 2.5rem;
        box-shadow: 0 20px 40px rgba(14, 50, 55, 0.08);
        transition: 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        border: 1px solid rgba(47, 99, 106, 0.12);
        animation: floatIn 0.8s both;
    }

    .res-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 30px 60px rgba(24, 59, 63, 0.12);
    }

    .card-icon-wrapper {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        background: rgba(47, 99, 106, 0.12);
        color: var(--brand-700);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 2rem;
    }

    .res-card h3 {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--brand-900);
        margin-bottom: 1rem;
    }

    .res-card p {
        color: var(--text-muted);
        line-height: 1.7;
    }

    .res-image-grid {
        max-width: 1300px;
        margin: 0 auto 6rem;
        padding: 0 2rem;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        align-items: center;
    }

    .res-image-wrapper {
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(14, 50, 55, 0.12);
    }

    .res-image-wrapper img {
        width: 100%;
        height: auto;
        display: block;
        transform: scale(1.05);
        transition: 0.5s;
    }

    .res-image-wrapper:hover img {
        transform: scale(1);
    }

    .res-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .res-list li {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        margin-bottom: 1rem;
        box-shadow: 0 10px 20px rgba(14, 50, 55, 0.04);
        border: 1px solid rgba(47, 99, 106, 0.12);
        font-weight: bold;
        color: var(--brand-900);
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .res-list li i {
        color: var(--brand-600);
        font-size: 1.2rem;
    }
    
    .cta-area {
        background: #ffffff;
        padding: 5rem 2rem;
        text-align: center;
        border-top: 1px solid rgba(47, 99, 106, 0.1);
    }

    .cta-button {
        background: linear-gradient(135deg, var(--brand-800), var(--brand-600));
        color: white;
        padding: 1.2rem 3rem;
        border-radius: 99px;
        font-size: 1.1rem;
        font-weight: 900;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 1rem;
        transition: 0.3s;
        box-shadow: 0 15px 30px rgba(24, 59, 63, 0.2);
    }

    .cta-button:hover {
        transform: translateY(-5px);
        background: linear-gradient(135deg, var(--brand-900), var(--brand-700));
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(50px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes floatIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @media (max-width: 900px) {
        .res-image-grid { grid-template-columns: 1fr; }
        .res-hero h1 { font-size: 3rem; }
    }
</style>

<div class="res-body" dir="<?php echo e($isArabic ? 'rtl' : 'ltr'); ?>">
    <a href="<?php echo e(route('home')); ?>" class="res-nav">
        <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'right' : 'left'); ?>"></i> <?php echo e($backLabel); ?>

    </a>

    <header class="res-hero">
        <div class="header-content">
            <div class="res-tag"><?php echo e($page['eyebrow']); ?></div>
            <h1><?php echo e($page['title']); ?></h1>
            <p><?php echo e($page['subtitle']); ?></p>
        </div>
    </header>

    <div class="res-masonry">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
        <?php $icons = ['fa-lightbulb', 'fa-book-open', 'fa-video', 'fa-file-lines']; ?>
        <div class="res-card" style="animation-delay: <?php echo e($index * 0.15); ?>s;">
            <div class="card-icon-wrapper">
                <i class="fa-solid <?php echo e($icons[$index % count($icons)]); ?>"></i>
            </div>
            <h3><?php echo e($card['title']); ?></h3>
            <p><?php echo e($card['text']); ?></p>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sections->count() > 0): ?>
    <div class="res-image-grid">
        <div class="res-image-wrapper">
            <?php
                $imgSrc = 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=1200&q=80'; // blog default
                if ($pageSlug === 'videos') $imgSrc = 'https://images.unsplash.com/photo-1536240478700-b869070f9279?auto=format&fit=crop&w=1200&q=80';
                if ($pageSlug === 'guides') $imgSrc = 'https://images.unsplash.com/photo-1456324504439-367cee3b3c32?auto=format&fit=crop&w=1200&q=80';
            ?>
            <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($page['title']); ?>">
        </div>
        
        <div>
            <h2 style="font-size: 2.5rem; font-weight: 900; color: #0f172a; margin-bottom: 2rem;">
                <?php echo e($isArabic ? 'في هذا القسم:' : 'Inside this section:'); ?>

            </h2>
            <ul class="res-list">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <li>
                    <i class="fa-solid fa-check-circle"></i>
                    <?php echo e($section['title']); ?>: <span style="font-weight: normal; color: #64748b;"><?php echo e($section['body']); ?></span>
                </li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="cta-area">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['primary']['href'] ?? null)): ?>
        <a href="<?php echo e($page['primary']['href']); ?>" class="cta-button">
            <?php echo e($page['primary']['label']); ?>

            <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'left' : 'right'); ?>"></i>
        </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\pages\marketing_resources.blade.php ENDPATH**/ ?>