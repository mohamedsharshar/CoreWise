<?php $__env->startSection('title', 'Candidates'); ?>
<?php $__env->startSection('page_title', __('dashboard.nav.candidates')); ?>

<?php $__env->startSection('content'); ?>
<div class="dash-card">
    <div class="text-center py-16">
        <div class="w-24 h-24 mx-auto mb-4 rounded-full bg-[#00838f]/10 flex items-center justify-center">
            <i class="fa-solid fa-users text-4xl text-[#00838f]"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Candidates</h3>
        <p class="text-gray-500">Candidates page UI coming soon</p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/candidates/index.blade.php ENDPATH**/ ?>