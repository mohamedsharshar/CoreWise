<?php
    $isDashboard = auth()->check();
    $dashboardLayout = $isDashboard ? 'layouts.dashboard' : 'layouts.public';
    $locale = app()->getLocale();
    $supportEmail = config('mail.from.address') ?: 'support@hrgenie.local';
    $wrapperClass = $isDashboard
        ? 'space-y-6'
        : 'mx-auto max-w-6xl space-y-6 px-4 pb-16 pt-28 sm:px-6 lg:px-8';
    $topGuides = collect($guides)->take(4);
    $topFaqs = collect($faqs)->take(4);
    $supportChecklist = collect(trans('pages.help.support_checklist'))->take(3);
?>


<?php $__env->startSection('title', __('pages.help.title')); ?>
<?php $__env->startSection('page_title', __('pages.help.title')); ?>

<?php $__env->startSection('content'); ?>
<div class="<?php echo e($wrapperClass); ?>">
    <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-[#e9f8f7] px-4 py-2 text-xs font-black text-[#0b7d88]">
                    <i class="fa-solid fa-life-ring"></i>
                    <span><?php echo e(__('pages.help.title')); ?></span>
                </span>

                <h1 class="mt-4 text-3xl font-black text-slate-900 sm:text-4xl">
                    <?php echo e(__('pages.help.title')); ?>

                </h1>

                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600 sm:text-base">
                    <?php echo e(__('pages.help.subtitle')); ?>

                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dashboardHomeUrl): ?>
                    <a href="<?php echo e($dashboardHomeUrl); ?>" class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 transition hover:border-[#0b7d88] hover:text-[#0b7d88]">
                        <i class="fa-solid fa-gauge"></i>
                        <span><?php echo e(__('pages.common.back_dashboard')); ?></span>
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 transition hover:border-[#0b7d88] hover:text-[#0b7d88]">
                        <i class="fa-solid fa-house"></i>
                        <span><?php echo e(__('pages.common.back_home')); ?></span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <a href="#contact-support" class="inline-flex items-center gap-2 rounded-2xl bg-[#0b7d88] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#096973]">
                    <i class="fa-solid fa-envelope"></i>
                    <span><?php echo e($locale === 'ar' ? 'التواصل مع الدعم' : 'Contact support'); ?></span>
                </a>
            </div>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $supportChannels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $channel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <a href="<?php echo e($channel['href']); ?>" class="rounded-[1.5rem] border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-[#bfe6e5]">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#eef9fb] text-[#0b7d88]">
                    <i class="fa-solid <?php echo e($channel['icon']); ?> text-lg"></i>
                </div>
                <h2 class="mt-4 text-lg font-black text-slate-900"><?php echo e($channel['title']); ?></h2>
                <p class="mt-2 text-sm leading-6 text-slate-600"><?php echo e($channel['description']); ?></p>
            </a>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </section>

    <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-2xl font-black text-slate-900">
                    <?php echo e($locale === 'ar' ? 'روابط سريعة' : 'Quick links'); ?>

                </h2>
                <p class="mt-2 text-sm text-slate-500">
                    <?php echo e($locale === 'ar'
                        ? 'افتح القسم الذي تحتاجه مباشرة بدل التنقل الطويل داخل النظام.'
                        : 'Open the area you need directly instead of searching across the dashboard.'); ?>

                </p>
            </div>
            <div class="inline-flex items-center rounded-full bg-slate-100 px-4 py-2 text-sm font-bold text-slate-600">
                <?php echo e(count($quickLinks)); ?> <?php echo e($locale === 'ar' ? 'روابط' : 'links'); ?>

            </div>
        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $quickLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <a href="<?php echo e($link['href']); ?>" class="rounded-[1.5rem] border border-slate-200 bg-slate-50 p-5 transition hover:border-[#bfe6e5] hover:bg-white">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-[#0b7d88] shadow-sm">
                            <i class="fa-solid <?php echo e($link['icon']); ?>"></i>
                        </div>
                        <h3 class="text-lg font-black text-slate-900"><?php echo e($link['title']); ?></h3>
                    </div>
                    <p class="mt-3 text-sm leading-6 text-slate-600"><?php echo e($link['description']); ?></p>
                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </section>

    <section id="guides" class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div>
            <h2 class="text-2xl font-black text-slate-900">
                <?php echo e($locale === 'ar' ? 'أشهر الأدلة' : 'Popular guides'); ?>

            </h2>
            <p class="mt-2 text-sm text-slate-500">
                <?php echo e($locale === 'ar'
                    ? 'ملخصات قصيرة تساعدك تبدأ بسرعة بدون قراءة صفحة طويلة.'
                    : 'Short summaries to help you start quickly without reading a long page.'); ?>

            </p>
        </div>

        <div class="mt-6 grid gap-4 lg:grid-cols-2">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $topGuides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <article class="rounded-[1.5rem] border border-slate-200 bg-slate-50 p-5">
                    <h3 class="text-lg font-black text-slate-900"><?php echo e($guide['title']); ?></h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600"><?php echo e($guide['description']); ?></p>
                    <ul class="mt-4 space-y-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = collect($guide['bullets'])->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bullet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <li class="flex gap-3 text-sm text-slate-700">
                                <i class="fa-solid fa-circle-check mt-1 text-xs text-[#0b7d88]"></i>
                                <span><?php echo e($bullet); ?></span>
                            </li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </ul>
                </article>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-[1.1fr,0.9fr]">
        <article class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-2xl font-black text-slate-900"><?php echo e(__('pages.help.faq_title')); ?></h2>

            <div class="mt-5 divide-y divide-slate-200">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $topFaqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <details class="group py-4" <?php if($loop->first): ?> open <?php endif; ?>>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-base font-black text-slate-900">
                            <span><?php echo e($faq['question']); ?></span>
                            <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition group-open:rotate-180"></i>
                        </summary>
                        <p class="mt-3 text-sm leading-7 text-slate-600"><?php echo e($faq['answer']); ?></p>
                    </details>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </article>

        <article id="contact-support" class="rounded-[2rem] border p-6 shadow-sm sm:p-8" style="background: linear-gradient(135deg, #0f696d 0%, #0b7d88 100%); border-color: rgba(15, 105, 109, 0.45); color: #ffffff;">
            <h2 class="text-2xl font-black" style="color: #ffffff;">
                <?php echo e($locale === 'ar' ? 'تحتاج مساعدة مباشرة؟' : 'Need direct help?'); ?>

            </h2>

            <p class="mt-3 text-sm leading-7" style="color: rgba(255, 255, 255, 0.88);">
                <?php echo e(__('pages.help.contact_body')); ?>

            </p>

            <ul class="mt-5 space-y-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $supportChecklist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <li class="flex gap-3 rounded-2xl px-4 py-3 text-sm" style="background: rgba(255, 255, 255, 0.14); color: #ffffff;">
                        <i class="fa-solid fa-check mt-1 text-xs" style="color: #ffffff;"></i>
                        <span><?php echo e($item); ?></span>
                    </li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>

            <a href="mailto:<?php echo e($supportEmail); ?>" class="mt-6 inline-flex items-center gap-2 rounded-2xl px-5 py-3 text-sm font-bold transition" style="background: #ffffff; color: #0f696d;">
                <i class="fa-solid fa-envelope"></i>
                <span><?php echo e($supportEmail); ?></span>
            </a>
        </article>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($dashboardLayout, array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\pages\help.blade.php ENDPATH**/ ?>