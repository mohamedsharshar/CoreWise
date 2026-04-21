<?php $__env->startSection('title', $page['title']); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isArabic = app()->getLocale() === 'ar';
    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backLabel = $isArabic ? 'رجوع' : 'Back';
?>

<style>
    .cont-wrap,
    .cont-nav,
    .cont-card,
    .cont-overlay,
    .cont-btn {
        --brand-900: #0E3237;
        --brand-800: #183B3F;
        --brand-700: #24464A;
        --brand-600: #2F636A;
        --brand-100: #eaf4f5;
        --brand-050: #f6fbfb;
        --text-main: #102a30;
        --text-muted: #60757c;
    }

    .cont-wrap {
        font-family: 'Cairo', sans-serif;
        background: linear-gradient(180deg, var(--brand-100) 0%, #ffffff 58%, var(--brand-050) 100%);
        min-height: 100vh;
        color: var(--text-main);
        overflow-x: hidden;
    }

    .cont-nav {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.92);
        padding: 0.8rem 1.5rem;
        border-radius: 99px;
        color: var(--brand-900);
        font-weight: bold;
        text-decoration: none;
        margin: 2rem;
        transition: 0.3s;
        border: 1px solid rgba(47, 99, 106, 0.16);
        box-shadow: 0 12px 28px rgba(14, 50, 55, 0.08);
    }
    
    .cont-nav:hover {
        background: var(--brand-800);
        color: white;
    }

    .cont-layout {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        min-height: calc(100vh - 100px);
        align-items: center;
    }

    .cont-info {
        padding: 4rem;
        animation: fadeInLeft 1s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .cont-tag {
        color: var(--brand-600);
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.15em;
        margin-bottom: 1rem;
        display: block;
    }

    .cont-info h1 {
        font-size: clamp(3.5rem, 5vw, 5rem);
        font-weight: 900;
        line-height: 1.1;
        margin-bottom: 2rem;
    }

    .cont-info p {
        font-size: 1.2rem;
        color: var(--text-muted);
        line-height: 1.8;
        margin-bottom: 3rem;
    }

    .cont-cards {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }

    .cont-card {
        background: white;
        border: 1px solid rgba(47, 99, 106, 0.12);
        padding: 2rem;
        border-radius: 20px;
        transition: 0.4s;
        box-shadow: 0 16px 30px rgba(14, 50, 55, 0.06);
    }

    .cont-card:hover {
        background: var(--brand-050);
        transform: translateY(-5px);
        border-color: rgba(47, 99, 106, 0.22);
    }

    .cont-card i {
        color: var(--brand-600);
        font-size: 1.8rem;
        margin-bottom: 1.5rem;
        display: block;
    }

    .cont-card h3 {
        font-size: 1.2rem;
        font-weight: 900;
        margin-bottom: 0.5rem;
    }
    
    .cont-card p {
        color: var(--text-muted);
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .cont-visual {
        height: 100%;
        position: relative;
        border-top-left-radius: 60px;
        border-bottom-left-radius: 60px;
        overflow: hidden;
        animation: fadeInRight 1s cubic-bezier(0.16, 1, 0.3, 1) 0.2s both;
    }

    .cont-visual img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        top: 0; left: 0;
    }

    .cont-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to right, rgba(14, 50, 55, 0.92) 0%, rgba(14, 50, 55, 0.18) 100%);
        padding: 4rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .cont-btn {
        background: linear-gradient(135deg, var(--brand-600), var(--brand-700));
        color: white;
        padding: 1.2rem 3rem;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 900;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 1rem;
        align-self: flex-start;
        transition: 0.3s;
        box-shadow: 0 15px 30px rgba(24, 59, 63, 0.24);
    }

    .cont-btn:hover {
        transform: translateY(-3px) scale(1.05);
        background: linear-gradient(135deg, var(--brand-900), var(--brand-700));
    }

    @keyframes fadeInLeft {
        from { opacity: 0; transform: translateX(-40px); }
        to { opacity: 1; transform: translateX(0); }
    }
    @keyframes fadeInRight {
        from { opacity: 0; transform: translateX(40px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @media (max-width: 1024px) {
        .cont-layout { grid-template-columns: 1fr; }
        .cont-visual { min-height: 500px; border-radius: 60px 60px 0 0; }
        .cont-overlay { background: linear-gradient(to top, rgba(14, 50, 55, 0.92) 0%, rgba(14, 50, 55, 0.18) 100%); }
        .cont-cards { grid-template-columns: 1fr; }
    }
</style>

<div class="cont-wrap" dir="<?php echo e($isArabic ? 'rtl' : 'ltr'); ?>">
    <a href="<?php echo e(route('home')); ?>" class="cont-nav">
        <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'right' : 'left'); ?>"></i> <?php echo e($backLabel); ?>

    </a>

    <div class="cont-layout">
        <div class="cont-info">
            <span class="cont-tag"><?php echo e($page['eyebrow']); ?></span>
            <h1><?php echo e($page['title']); ?></h1>
            <p><?php echo e($page['subtitle']); ?></p>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cards->count() > 0): ?>
            <div class="cont-cards">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <?php $icons = ['fa-envelope-open-text', 'fa-map-location-dot', 'fa-phone-volume', 'fa-headset']; ?>
                <div class="cont-card">
                    <i class="fa-solid <?php echo e($icons[$index % count($icons)]); ?>"></i>
                    <h3><?php echo e($card['title']); ?></h3>
                    <p><?php echo e($card['text']); ?></p>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="cont-visual" style="<?php echo e($isArabic ? 'border-top-right-radius: 60px; border-bottom-right-radius: 60px; border-top-left-radius: 0; border-bottom-left-radius: 0;' : ''); ?>">
            <img src="https://images.unsplash.com/photo-1516387938699-a93567ec168e?auto=format&fit=crop&w=1200&q=80" alt="Contact Support">
            <div class="cont-overlay" style="<?php echo e($isArabic ? 'background: linear-gradient(to left, rgba(14, 50, 55, 0.92) 0%, rgba(14, 50, 55, 0.18) 100%);' : ''); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['primary']['href'] ?? null)): ?>
                    <a href="<?php echo e($page['primary']['href']); ?>" class="cont-btn">
                        <?php echo e($page['primary']['label']); ?> <i class="fa-solid fa-seedling"></i>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\pages\marketing_company_contact.blade.php ENDPATH**/ ?>