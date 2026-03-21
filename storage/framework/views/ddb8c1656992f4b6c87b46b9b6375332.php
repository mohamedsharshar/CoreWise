<?php $__env->startSection('title', $page['title']); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isArabic = app()->getLocale() === 'ar';
    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backLabel = $isArabic ? 'الرجوع' : 'Back';
?>

<style>
    .pay-sys-wrap,
    .pay-nav,
    .pay-tag,
    .pay-btn-main,
    .pay-stats-box,
    .pay-feature-card,
    .pay-c-icon,
    .pay-banner {
        --brand-900: #0E3237;
        --brand-800: #183B3F;
        --brand-700: #24464A;
        --brand-600: #2F636A;
        --brand-100: #eaf4f5;
        --brand-050: #f6fbfb;
        --text-main: #102a30;
        --text-muted: #5f747b;
    }

    .pay-sys-wrap {
        font-family: 'Cairo', sans-serif;
        background: linear-gradient(180deg, var(--brand-100) 0%, #ffffff 52%, var(--brand-050) 100%);
        min-height: 100vh;
        overflow-x: hidden;
        color: var(--text-main);
    }

    .pay-nav {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: white;
        padding: 0.8rem 1.5rem;
        border-radius: 99px;
        box-shadow: 0 12px 30px rgba(14, 50, 55, 0.08);
        color: var(--brand-900);
        font-weight: bold;
        text-decoration: none;
        margin: 2rem;
        transition: 0.3s;
        border: 1px solid rgba(47, 99, 106, 0.18);
    }
    .pay-nav:hover {
        background: var(--brand-800);
        color: white;
    }

    .pay-hero {
        display: grid;
        grid-template-columns: 1fr 1fr;
        min-height: 80vh;
        align-items: center;
        gap: 4rem;
        padding: 2rem 4rem 6rem;
        max-width: 1400px;
        margin: 0 auto;
    }

    .pay-text-col {
        animation: fadeInLeft 1s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .pay-tag {
        display: inline-block;
        background: rgba(47, 99, 106, 0.12);
        color: var(--brand-700);
        padding: 0.5rem 1.2rem;
        border-radius: 12px;
        font-weight: 900;
        font-size: 0.9rem;
        margin-bottom: 2rem;
        border: 1px solid rgba(47, 99, 106, 0.2);
    }

    .pay-text-col h1 {
        font-size: clamp(3rem, 5vw, 4.5rem);
        font-weight: 900;
        color: var(--brand-900);
        line-height: 1.1;
        margin-bottom: 1.5rem;
    }

    .pay-text-col h1 span {
        color: var(--brand-600);
        display: block;
    }

    .pay-text-col p {
        font-size: 1.25rem;
        color: var(--text-muted);
        line-height: 1.8;
        margin-bottom: 3rem;
    }
    
    .pay-cta-group {
        display: flex;
        gap: 1.5rem;
    }

    .pay-btn-main {
        background: linear-gradient(135deg, var(--brand-800), var(--brand-600));
        color: white;
        padding: 1.2rem 2.5rem;
        border-radius: 16px;
        font-weight: bold;
        text-decoration: none;
        box-shadow: 0 18px 35px rgba(24, 59, 63, 0.22);
        transition: 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 0.8rem;
    }

    .pay-btn-main:hover {
        transform: translateY(-3px);
        background: linear-gradient(135deg, var(--brand-900), var(--brand-700));
        box-shadow: 0 22px 40px rgba(14, 50, 55, 0.28);
    }

    .pay-visual-col {
        position: relative;
        animation: fadeInRight 1s cubic-bezier(0.16, 1, 0.3, 1) 0.2s both;
    }

    .pay-img-wrapper {
        border-radius: 40px;
        overflow: hidden;
        border: 8px solid white;
        box-shadow: 0 30px 60px rgba(0,0,0,0.1);
        transform: rotate(2deg);
        transition: 0.5s;
    }

    .pay-img-wrapper:hover {
        transform: rotate(0deg);
    }

    .pay-img-wrapper img {
        width: 100%;
        height: auto;
        display: block;
        aspect-ratio: 4/3;
        object-fit: cover;
    }

    .pay-stats-box {
        position: absolute;
        bottom: -2rem;
        left: -3rem; /* Adjusted for LTR, will be handled via LTR/RTL below */
        background: white;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 24px 40px rgba(14, 50, 55, 0.14);
        display: flex;
        align-items: center;
        gap: 1.5rem;
        border: 1px solid rgba(47, 99, 106, 0.14);
        animation: floatY 6s ease-in-out infinite;
    }

    .pay-stats-box i {
        background: rgba(47, 99, 106, 0.12);
        color: var(--brand-700);
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        font-size: 1.8rem;
    }

    .pay-stats-box div {
        color: var(--brand-900);
    }

    .pay-stats-box strong {
        display: block;
        font-size: 1.5rem;
        font-weight: 900;
        line-height: 1.2;
    }
    
    .pay-stats-box span {
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    .pay-cards-section {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.86), #ffffff);
        padding: 8rem 2rem;
        border-top-left-radius: 60px;
        border-top-right-radius: 60px;
        box-shadow: 0 -20px 50px rgba(14, 50, 55, 0.04);
    }

    .pay-cards-grid {
        max-width: 1300px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 3rem;
    }

    .pay-feature-card {
        padding: 3rem;
        border-radius: 30px;
        background: linear-gradient(180deg, #ffffff, var(--brand-050));
        border: 1px solid rgba(47, 99, 106, 0.12);
        box-shadow: 0 14px 30px rgba(14, 50, 55, 0.05);
        transition: 0.4s;
    }

    .pay-feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 24px 46px rgba(24, 59, 63, 0.12);
        border-color: rgba(47, 99, 106, 0.22);
    }

    .pay-c-icon {
        width: 70px;
        height: 70px;
        background: rgba(47, 99, 106, 0.12);
        color: var(--brand-700);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 2rem;
    }

    .pay-feature-card h3 {
        font-size: 1.4rem;
        font-weight: 900;
        margin-bottom: 1rem;
        color: var(--brand-900);
    }

    .pay-feature-card p {
        color: var(--text-muted);
        line-height: 1.7;
    }

    .pay-banner {
        background: linear-gradient(135deg, var(--brand-800), var(--brand-900));
        color: white;
        text-align: center;
        padding: 6rem 2rem;
    }

    .pay-banner h2 {
        font-size: 3rem;
        font-weight: 900;
        margin-bottom: 2rem;
    }

    @keyframes fadeInLeft {
        from { opacity: 0; transform: translateX(-40px); }
        to { opacity: 1; transform: translateX(0); }
    }
    @keyframes fadeInRight {
        from { opacity: 0; transform: translateX(40px); }
        to { opacity: 1; transform: translateX(0); }
    }
    @keyframes floatY {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-15px); }
    }

    @media (max-width: 1024px) {
        .pay-hero { grid-template-columns: 1fr; padding-top: 2rem; text-align: center; }
        .pay-cta-group { justify-content: center; }
        .pay-stats-box { left: 50%; transform: translateX(-50%); bottom: -3rem; animation: none; width: 90%; }
        .pay-img-wrapper { transform: rotate(0); }
    }
</style>

<div class="pay-sys-wrap" dir="<?php echo e($isArabic ? 'rtl' : 'ltr'); ?>">
    <a href="<?php echo e(route('home')); ?>" class="pay-nav">
        <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'right' : 'left'); ?>"></i> <?php echo e($backLabel); ?>

    </a>

    <header class="pay-hero">
        <div class="pay-text-col">
            <span class="pay-tag"><?php echo e($page['eyebrow']); ?></span>
            <h1><?php echo e($page['title']); ?> <span><?php echo e($page['subtitle']); ?></span></h1>
            <p><?php echo e($isArabic ? 'وفر الوقت والمجهود في الحسابات المعقدة. نظام الرواتب لدينا يضمن دقة وسرعة واعتمادية.' : 'Save time and effort on complex calculations. Our payroll system ensures accuracy, speed, and reliability.'); ?></p>
            
            <div class="pay-cta-group">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['primary']['href'] ?? null)): ?>
                    <a href="<?php echo e($page['primary']['href']); ?>" class="pay-btn-main">
                        <?php echo e($page['primary']['label']); ?> <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'left' : 'right'); ?>"></i>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <div class="pay-visual-col">
            <div class="pay-img-wrapper">
                <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=1200&q=80" alt="Payroll">
            </div>
            
            <div class="pay-stats-box" style="<?php echo e($isArabic ? 'right: -3rem; left: auto;' : 'left: -3rem; right: auto;'); ?>">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                <div>
                    <strong>100%</strong>
                    <span><?php echo e($isArabic ? 'دقة في الرواتب' : 'Payroll Accuracy'); ?></span>
                </div>
            </div>
        </div>
    </header>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cards->count() > 0): ?>
    <section class="pay-cards-section">
        <div style="text-align: center; margin-bottom: 5rem;">
            <h2 style="font-size: 2.8rem; font-weight: 900; color: #0f172a;"><?php echo e($isArabic ? 'مميزات النظام المالي' : 'Financial System Features'); ?></h2>
        </div>
        <div class="pay-cards-grid">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <?php $icons = ['fa-wallet', 'fa-chart-pie', 'fa-money-bill-trend-up', 'fa-building-columns']; ?>
            <div class="pay-feature-card">
                <div class="pay-c-icon">
                    <i class="fa-solid <?php echo e($icons[$index % count($icons)]); ?>"></i>
                </div>
                <h3><?php echo e($card['title']); ?></h3>
                <p><?php echo e($card['text']); ?></p>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bullets->count() > 0): ?>
    <section class="pay-banner">
        <h2><?php echo e($isArabic ? 'خطوة بخطوة نحو كفاءة أعلى' : 'Step by Step to Higher Efficiency'); ?></h2>
        <div style="max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; gap: 1.5rem; text-align: <?php echo e($isArabic ? 'right' : 'left'); ?>;">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $bullets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bullet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <div style="background: rgba(255,255,255,0.05); padding: 1.5rem 2rem; border-radius: 16px; border: 1px solid rgba(255,255,255,0.1); font-size: 1.1rem; display: flex; align-items: center; gap: 1rem;">
                    <i class="fa-solid fa-check-circle" style="color: #cde4e7; font-size: 1.5rem;"></i>
                    <?php echo e($bullet); ?>

                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/pages/marketing_solutions_payroll.blade.php ENDPATH**/ ?>