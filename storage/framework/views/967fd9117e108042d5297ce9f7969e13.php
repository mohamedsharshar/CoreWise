<?php $__env->startSection('title', $page['title']); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isArabic = app()->getLocale() === 'ar';
    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backLabel = $isArabic ? 'العودة' : 'Back';
?>

<style>
    .solutions-layout,
    .sol-tag,
    .sol-btn-primary,
    .sol-card,
    .sol-icon,
    .sol-steps,
    .back-nav {
        --brand-900: #0E3237;
        --brand-800: #183B3F;
        --brand-700: #24464A;
        --brand-600: #2F636A;
        --brand-100: #eaf4f5;
        --brand-050: #f6fbfb;
        --text-main: #102a30;
        --text-muted: #60757c;
    }

    .solutions-layout {
        font-family: 'Cairo', sans-serif;
        background: radial-gradient(circle at top right, rgba(47, 99, 106, 0.14) 0%, #ffffff 40%),
                    radial-gradient(circle at bottom left, rgba(24, 59, 63, 0.12) 0%, #ffffff 40%);
        min-height: 100vh;
        overflow: hidden;
    }

    .sol-hero {
        position: relative;
        padding: 6rem 2rem 4rem;
        text-align: center;
        max-width: 1200px;
        margin: 0 auto;
        animation: fadeDown 1s ease-out;
    }

    .sol-tag {
        display: inline-block;
        background: linear-gradient(90deg, var(--brand-600), var(--brand-800));
        color: white;
        padding: 0.5rem 1.5rem;
        border-radius: 99px;
        font-size: 0.9rem;
        font-weight: bold;
        margin-bottom: 2rem;
        box-shadow: 0 10px 22px rgba(24, 59, 63, 0.16);
    }

    .sol-title {
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        font-weight: 900;
        color: var(--brand-900);
        line-height: 1.1;
        margin-bottom: 1.5rem;
        background: linear-gradient(135deg, var(--brand-900), var(--brand-600));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .sol-subtitle {
        font-size: 1.2rem;
        color: var(--text-muted);
        max-width: 600px;
        margin: 0 auto 3rem;
        line-height: 1.8;
    }

    .sol-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-bottom: 5rem;
    }

    .sol-btn {
        padding: 1rem 2rem;
        border-radius: 99px;
        font-weight: bold;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .sol-btn-primary {
        background: linear-gradient(135deg, var(--brand-800), var(--brand-600));
        color: white;
        box-shadow: 0 16px 30px rgba(24, 59, 63, 0.18);
    }

    .sol-btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 34px rgba(14, 50, 55, 0.24);
    }

    .sol-btn-secondary {
        background: white;
        color: var(--brand-900);
        box-shadow: 0 4px 15px rgba(14, 50, 55, 0.05);
        border: 1px solid rgba(47, 99, 106, 0.12);
    }

    .sol-btn-secondary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .sol-dashboard-mockup {
        max-width: 1040px;
        margin: 0 auto 4rem;
        background: rgba(255, 255, 255, 0.86);
        backdrop-filter: blur(14px);
        border-radius: 28px;
        padding: 1rem;
        box-shadow: 0 30px 60px rgba(14, 50, 55, 0.12);
        transform: perspective(1000px) rotateX(10deg);
        transition: transform 0.5s ease;
        border: 1px solid rgba(47, 99, 106, 0.1);
    }

    .sol-dashboard-mockup:hover {
        transform: perspective(1000px) rotateX(0deg) scale(1.02);
    }

    .sol-dashboard-frame {
        position: relative;
        min-height: 440px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-radius: 20px;
        padding: clamp(2rem, 4vw, 3.5rem);
        background:
            radial-gradient(circle at top, rgba(110, 241, 222, 0.18), transparent 30%),
            radial-gradient(circle at bottom left, rgba(47, 99, 106, 0.24), transparent 38%),
            linear-gradient(135deg, #102a30 0%, #183b3f 45%, #0e3237 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .sol-dashboard-frame::before {
        content: '';
        position: absolute;
        inset: 1.2rem;
        border-radius: 16px;
        border: 1px solid rgba(220, 235, 237, 0.1);
        pointer-events: none;
    }

    .sol-dashboard-frame::after {
        content: '';
        position: absolute;
        inset: auto 10% 8% 10%;
        height: 28%;
        background: radial-gradient(circle, rgba(110, 241, 222, 0.16), transparent 70%);
        filter: blur(40px);
        pointer-events: none;
    }

    .sol-dashboard-mockup img {
        position: relative;
        z-index: 1;
        width: min(100%, 860px);
        max-height: 360px;
        object-fit: contain;
        display: block;
        filter: drop-shadow(0 18px 42px rgba(0, 0, 0, 0.28));
    }

    .sol-features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem 5rem;
    }

    .sol-card {
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(47, 99, 106, 0.12);
        border-radius: 20px;
        padding: 2.5rem;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .sol-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--brand-600), var(--brand-800));
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s ease;
    }

    .sol-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
    }

    .sol-card:hover::before {
        transform: scaleX(1);
    }

    .sol-icon {
        width: 60px;
        height: 60px;
        background: rgba(47, 99, 106, 0.12);
        color: var(--brand-700);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .sol-card:hover .sol-icon {
        background: var(--brand-700);
        color: white;
        transform: scale(1.1) rotate(5deg);
    }

    .sol-card h3 {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--brand-900);
        margin-bottom: 1rem;
    }

    .sol-card p {
        color: var(--text-muted);
        line-height: 1.7;
    }

    .sol-steps {
        background: linear-gradient(135deg, var(--brand-800), var(--brand-900));
        color: white;
        padding: 6rem 2rem;
        border-radius: 40px;
        margin: 0 1rem 5rem;
    }

    .steps-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .step-item {
        display: flex;
        align-items: flex-start;
        gap: 2rem;
        margin-bottom: 3rem;
        opacity: 0;
        animation: slideInRight 0.8s forwards;
    }

    .step-number {
        font-size: 3rem;
        font-weight: 900;
        color: transparent;
        -webkit-text-stroke: 2px rgba(255, 255, 255, 0.2);
        line-height: 1;
    }

    .step-content h4 {
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        color: #dcebed;
    }

    .step-content p {
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.8;
    }

    @keyframes fadeDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideInRight {
        to { opacity: 1; transform: translateX(0); }
    }

    .back-nav {
        position: absolute;
        top: 2rem;
        left: 2rem;
        z-index: 10;
        color: var(--brand-900);
        font-weight: bold;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: white;
        padding: 0.5rem 1rem;
        border-radius: 99px;
        box-shadow: 0 4px 10px rgba(14, 50, 55, 0.06);
        transition: 0.3s;
    }

    .back-nav:hover {
        background: var(--brand-800);
        color: white;
    }

    @media (max-width: 900px) {
        .sol-dashboard-mockup {
            transform: none;
        }

        .sol-dashboard-frame {
            min-height: 320px;
            padding: 1.75rem;
        }

        .sol-dashboard-mockup img {
            max-height: 250px;
        }
    }
</style>

<div class="solutions-layout" dir="<?php echo e($isArabic ? 'rtl' : 'ltr'); ?>">
    <a href="<?php echo e(route('home')); ?>" class="back-nav" style="<?php echo e($isArabic ? 'right: 2rem; left: auto;' : ''); ?>">
        <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'right' : 'left'); ?>"></i> <?php echo e($backLabel); ?>

    </a>

    <header class="sol-hero">
        <div class="sol-tag"><?php echo e($page['eyebrow'] ?? 'Solution'); ?></div>
        <h1 class="sol-title"><?php echo e($page['title']); ?></h1>
        <p class="sol-subtitle"><?php echo e($page['subtitle']); ?></p>

        <div class="sol-actions">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['primary']['href'] ?? null)): ?>
                <a href="<?php echo e($page['primary']['href']); ?>" class="sol-btn sol-btn-primary">
                    <?php echo e($page['primary']['label']); ?> <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'left' : 'right'); ?>"></i>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['secondary']['href'] ?? null)): ?>
                <a href="<?php echo e($page['secondary']['href']); ?>" class="sol-btn sol-btn-secondary">
                    <?php echo e($page['secondary']['label']); ?>

                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="sol-dashboard-mockup">
            <?php
                $imgSrc = asset('images/hr_img.png');
            ?>
            <div class="sol-dashboard-frame">
                <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($page['title']); ?>">
            </div>
        </div>
    </header>

    <div class="sol-features">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <?php
                $icons = ['fa-bolt', 'fa-shield-halved', 'fa-chart-pie', 'fa-layer-group', 'fa-leaf'];
            ?>
            <div class="sol-card" style="animation: fadeDown 0.8s ease-out <?php echo e($index * 0.2); ?>s both;">
                <div class="sol-icon">
                    <i class="fa-solid <?php echo e($icons[$index % count($icons)]); ?>"></i>
                </div>
                <h3><?php echo e($card['title']); ?></h3>
                <p><?php echo e($card['text']); ?></p>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sections->count() > 0): ?>
    <div class="sol-steps">
        <div class="steps-container">
            <div style="text-align: center; margin-bottom: 4rem;">
                <h2 style="font-size: 2.5rem; font-weight: 900;"><?php echo e($isArabic ? 'كيف تعمل الآلية؟' : 'How it works'); ?></h2>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <div class="step-item" style="animation-delay: <?php echo e($index * 0.3); ?>s; transform: translateX(<?php echo e($isArabic ? '50px' : '-50px'); ?>);">
                    <div class="step-number"><?php echo e(str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)); ?></div>
                    <div class="step-content">
                        <h4><?php echo e($section['title']); ?></h4>
                        <p><?php echo e($section['body']); ?></p>
                    </div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/pages/marketing_solutions.blade.php ENDPATH**/ ?>