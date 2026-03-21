<?php ($pageLayout = auth()->check() ? 'layouts.dashboard' : 'layouts.public'); ?>


<?php $__env->startSection('title', $policy['title']); ?>
<?php $__env->startSection('page_title', $policy['title']); ?>

<?php $__env->startSection('content'); ?>
<?php ($isDashboard = auth()->check()); ?>
<div class="<?php echo e($isDashboard ? 'space-y-6' : 'mx-auto max-w-6xl px-4 pb-16 pt-28 sm:px-6 lg:px-8'); ?>">
    <section class="overflow-hidden rounded-[2rem] bg-slate-950 px-6 py-8 text-white shadow-[0_28px_80px_rgba(15,23,42,0.24)] sm:px-8">
        <div class="grid gap-6 xl:grid-cols-[1.15fr,0.85fr] xl:items-end">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-slate-200">
                    <i class="fa-solid fa-scale-balanced"></i>
                    <span><?php echo e($policy['title']); ?></span>
                </div>
                <h1 class="mt-5 text-3xl font-black sm:text-4xl"><?php echo e($policy['title']); ?></h1>
                <p class="mt-4 max-w-3xl text-sm leading-7 text-slate-300 sm:text-base"><?php echo e($policy['intro']); ?></p>
                <div class="mt-5 inline-flex items-center gap-2 rounded-full bg-white/5 px-4 py-2 text-sm text-slate-200">
                    <i class="fa-regular fa-calendar"></i>
                    <span><?php echo e(__('pages.common.last_updated')); ?>: <?php echo e($policy['updated']); ?></span>
                </div>
            </div>

            <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-5">
                <h2 class="text-lg font-black"><?php echo e(__('pages.common.key_points')); ?></h2>
                <ul class="mt-4 space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $policy['highlights']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $highlight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <li class="flex gap-3 text-sm text-slate-200">
                            <i class="fa-solid fa-circle-check mt-1 text-xs text-emerald-300"></i>
                            <span><?php echo e($highlight); ?></span>
                        </li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </ul>
            </div>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-[0.9fr,1.1fr]">
        <aside class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_12px_30px_rgba(15,23,42,0.05)]">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-xl font-black text-slate-900"><?php echo e(__('pages.common.open_help')); ?></h2>
                <i class="fa-solid fa-circle-question text-2xl text-[#0b7d88]"></i>
            </div>
            <p class="mt-3 text-sm leading-7 text-slate-600"><?php echo e(__('pages.common.policy_help_text')); ?></p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="<?php echo e(route('help')); ?>" class="inline-flex items-center gap-2 rounded-2xl bg-[#0b7d88] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#096973]">
                    <i class="fa-solid fa-book-open"></i>
                    <span><?php echo e(__('pages.common.open_help')); ?></span>
                </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dashboardHomeUrl): ?>
                    <a href="<?php echo e($dashboardHomeUrl); ?>" class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 px-5 py-3 text-sm font-bold text-slate-700 transition hover:border-[#0b7d88] hover:text-[#0b7d88]">
                        <i class="fa-solid fa-gauge"></i>
                        <span><?php echo e(__('pages.common.back_dashboard')); ?></span>
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 px-5 py-3 text-sm font-bold text-slate-700 transition hover:border-[#0b7d88] hover:text-[#0b7d88]">
                        <i class="fa-solid fa-house"></i>
                        <span><?php echo e(__('pages.common.back_home')); ?></span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </aside>

        <div class="space-y-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $policy['sections']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <article class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_12px_30px_rgba(15,23,42,0.05)]">
                    <h2 class="text-xl font-black text-slate-900"><?php echo e($section['title']); ?></h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600"><?php echo e($section['body']); ?></p>
                </article>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($pageLayout, array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\pages\policy.blade.php ENDPATH**/ ?>