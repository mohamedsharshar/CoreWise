

<?php $__env->startSection('title', __('home.careers.title')); ?>

<?php $__env->startSection('content'); ?>

<!-- Header -->
<div class="gradient-bg text-white py-16">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center">
            <h1 class="text-5xl font-bold mb-4">
                <i class="fa-solid fa-briefcase <?php echo e(app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3'); ?>"></i>
                <?php echo e(__('home.careers.title')); ?>

            </h1>
            <p class="text-xl opacity-90"><?php echo e(__('home.careers.subtitle')); ?></p>
        </div>
    </div>
</div>

<!-- Jobs List -->
<div class="max-w-6xl mx-auto px-4 py-12">

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jobs->isEmpty()): ?>
    <!-- No Jobs Available -->
    <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
        <i class="fa-solid fa-briefcase text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-2xl font-bold text-gray-800 mb-2"><?php echo e(__('home.careers.no_jobs_title')); ?></h3>
        <p class="text-gray-600"><?php echo e(__('home.careers.no_jobs_desc')); ?></p>
    </div>
    <?php else: ?>

    <!-- Jobs Grid -->
    <div class="grid md:grid-cols-2 gap-6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow overflow-hidden">
            <div class="p-6">
                <!-- Job Title -->
                <h3 class="text-2xl font-bold text-gray-800 mb-3">
                    <?php echo e($job->title); ?>

                </h3>

                <!-- Job Description -->
                <p class="text-gray-600 mb-4 line-clamp-3">
                    <?php echo e(Str::limit($job->description, 150)); ?>

                </p>

                <!-- Job Meta -->
                <div class="flex items-center gap-4 text-sm text-gray-500 mb-4">
                    <span>
                        <i class="fa-solid fa-calendar <?php echo e(app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1'); ?>"></i>
                        <?php echo e($job->created_at ? $job->created_at->diffForHumans() : __('home.careers.time_ago_fallback')); ?>

                    </span>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3">
                    <a href="<?php echo e(route('careers.job', $job->id)); ?>"
                        class="flex-1 bg-white border-2 border-[#0a6270] text-[#0a6270] px-6 py-3 rounded-lg font-bold text-center hover:bg-[#0a6270] hover:text-white transition">
                        <i class="fa-solid fa-eye <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('home.careers.view_details')); ?>

                    </a>
                    <a href="<?php echo e(route('public.apply', $job->id)); ?>"
                        class="flex-1 gradient-bg text-white px-6 py-3 rounded-lg font-bold text-center hover:opacity-90 transition">
                        <i class="fa-solid fa-paper-plane <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('home.careers.apply_now')); ?>

                    </a>
                </div>
            </div>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>

    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

</div>

<style>
    .gradient-bg {
        background: #0a6270;
    }

    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/public/careers/index.blade.php ENDPATH**/ ?>