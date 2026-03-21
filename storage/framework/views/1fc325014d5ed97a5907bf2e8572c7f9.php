<?php $__env->startSection('title', $page['title']); ?>

<?php $__env->startSection('content'); ?>
<?php
    $locale = app()->getLocale();
    $backLabel = $dashboardHomeUrl
        ? ($locale === 'ar' ? 'العودة إلى لوحة التحكم' : 'Back to dashboard')
        : ($locale === 'ar' ? 'العودة للرئيسية' : 'Back to home');
    $backHref = $dashboardHomeUrl ?: route('home');
?>

<section class="relative overflow-hidden bg-[linear-gradient(180deg,#f5fbfb_0%,#ffffff_52%,#f8fbff_100%)] pt-10 pb-16">
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-0 <?php echo e($locale === 'ar' ? 'right-0' : 'left-0'); ?> h-80 w-80 rounded-full bg-[#b9ece8] blur-3xl opacity-50"></div>
        <div class="absolute bottom-0 <?php echo e($locale === 'ar' ? 'left-0' : 'right-0'); ?> h-96 w-96 rounded-full bg-[#d8e5ff] blur-3xl opacity-60"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-center justify-between gap-4">
            <a href="<?php echo e($backHref); ?>" class="inline-flex items-center gap-2 rounded-full border border-[#cfe6e4] bg-white px-4 py-2 text-sm font-bold text-[#0b7d88] shadow-sm transition hover:border-[#0b7d88] hover:bg-[#f0fbfa]">
                <i class="fa-solid fa-arrow-<?php echo e($locale === 'ar' ? 'right' : 'left'); ?> text-xs"></i>
                <span><?php echo e($backLabel); ?></span>
            </a>

            <a href="mailto:<?php echo e($supportEmail); ?>" class="hidden sm:inline-flex items-center gap-2 rounded-full bg-white/80 px-4 py-2 text-sm font-semibold text-slate-600 shadow-sm ring-1 ring-slate-200">
                <i class="fa-solid fa-envelope text-[#0b7d88]"></i>
                <span><?php echo e($supportEmail); ?></span>
            </a>
        </div>

        <div class="grid items-start gap-8 lg:grid-cols-[1.15fr_0.85fr] lg:gap-10">
            <div class="rounded-[2rem] border border-white/60 bg-white/80 p-6 shadow-[0_20px_80px_rgba(15,105,109,0.08)] backdrop-blur sm:p-8 lg:p-10">
                <span class="inline-flex items-center rounded-full bg-[#e6f7f5] px-4 py-1.5 text-sm font-bold text-[#0b7d88]">
                    <?php echo e($page['eyebrow']); ?>

                </span>

                <h1 class="mt-5 text-4xl font-black leading-tight text-slate-900 sm:text-5xl">
                    <?php echo e($page['title']); ?>

                </h1>

                <p class="mt-5 max-w-3xl text-lg leading-8 text-slate-600">
                    <?php echo e($page['subtitle']); ?>

                </p>

                <div class="mt-8 grid gap-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $page['bullets']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bullet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="flex items-start gap-3 rounded-2xl bg-[#f7fbfb] px-4 py-3 ring-1 ring-[#e3f0ef]">
                            <span class="mt-0.5 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#0b7d88] text-white">
                                <i class="fa-solid fa-check text-xs"></i>
                            </span>
                            <p class="text-sm font-medium leading-7 text-slate-700"><?php echo e($bullet); ?></p>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['primary']['href'] ?? null)): ?>
                        <a href="<?php echo e($page['primary']['href']); ?>" class="inline-flex items-center gap-2 rounded-full bg-[#0b7d88] px-6 py-3 text-sm font-bold text-white shadow-lg shadow-[#0b7d88]/20 transition hover:bg-[#096973]">
                            <span><?php echo e($page['primary']['label']); ?></span>
                            <i class="fa-solid fa-arrow-<?php echo e($locale === 'ar' ? 'left' : 'right'); ?> text-xs"></i>
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['secondary']['href'] ?? null)): ?>
                        <a href="<?php echo e($page['secondary']['href']); ?>" class="inline-flex items-center gap-2 rounded-full border border-[#cde5e3] bg-white px-6 py-3 text-sm font-bold text-slate-700 transition hover:border-[#0b7d88] hover:text-[#0b7d88]">
                            <span><?php echo e($page['secondary']['label']); ?></span>
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="space-y-5">
                <div class="rounded-[2rem] bg-[#0f696d] p-6 text-white shadow-[0_20px_60px_rgba(15,105,109,0.25)] sm:p-8">
                    <p class="text-sm font-bold text-white/70">
                        <?php echo e($locale === 'ar' ? 'ملخص سريع' : 'Quick summary'); ?>

                    </p>
                    <div class="mt-5 grid gap-4 sm:grid-cols-3 lg:grid-cols-1">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $page['stats']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                                <div class="text-2xl font-black"><?php echo e($stat['value']); ?></div>
                                <div class="mt-2 text-sm text-white/75"><?php echo e($stat['label']); ?></div>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>

                <div class="rounded-[2rem] border border-[#e3eff2] bg-white p-6 shadow-sm sm:p-8">
                    <p class="text-sm font-bold text-[#0b7d88]">
                        <?php echo e($locale === 'ar' ? 'لماذا هذه الصفحة مهمة' : 'Why this page matters'); ?>

                    </p>
                    <div class="mt-5 space-y-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $page['cards']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <div class="rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-100">
                                <h2 class="text-base font-black text-slate-900"><?php echo e($card['title']); ?></h2>
                                <p class="mt-2 text-sm leading-7 text-slate-600"><?php echo e($card['text']); ?></p>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pb-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-2">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $page['sections']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <article class="rounded-[2rem] border border-[#e4edf4] bg-white p-6 shadow-sm sm:p-8">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#e8f5ff] text-[#0b7d88]">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <h2 class="mt-5 text-2xl font-black text-slate-900"><?php echo e($section['title']); ?></h2>
                    <p class="mt-4 text-base leading-8 text-slate-600"><?php echo e($section['body']); ?></p>
                </article>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

        <div class="mt-8 rounded-[2rem] bg-[linear-gradient(135deg,#0f696d_0%,#0b7d88_52%,#4b7bec_100%)] p-8 text-white shadow-[0_30px_80px_rgba(11,125,136,0.18)] sm:p-10">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <p class="text-sm font-bold text-white/70"><?php echo e($locale === 'ar' ? 'تواصل مباشر' : 'Direct access'); ?></p>
                    <h2 class="mt-3 text-3xl font-black"><?php echo e($locale === 'ar' ? 'هذه الصفحة أصبحت مستقلة وجاهزة للمشاركة' : 'This page is now standalone and shareable'); ?></h2>
                    <p class="mt-4 text-base leading-8 text-white/80">
                        <?php echo e($locale === 'ar'
                            ? 'يمكنك استخدامها الآن كرابط مباشر في العروض، الفوتر، أو أي تعريف بالشركة بدون الرجوع إلى صفحة المساعدة العامة.'
                            : 'You can now use it as a direct URL in pitches, footers, or company introductions without falling back to the generic help page.'); ?>

                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['primary']['href'] ?? null)): ?>
                        <a href="<?php echo e($page['primary']['href']); ?>" class="inline-flex items-center justify-center rounded-full bg-white px-6 py-3 text-sm font-bold text-[#0b7d88] transition hover:bg-[#ecfffd]">
                            <?php echo e($page['primary']['label']); ?>

                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <a href="mailto:<?php echo e($supportEmail); ?>" class="inline-flex items-center justify-center rounded-full border border-white/30 px-6 py-3 text-sm font-bold text-white transition hover:bg-white/10">
                        <?php echo e($locale === 'ar' ? 'راسلنا عبر البريد' : 'Email our team'); ?>

                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/pages/marketing.blade.php ENDPATH**/ ?>