<?php $__env->startSection('content'); ?>
<div class="container py-3">
    <?php
        $statusLabels = [
            'available' => __('hr_assets.status_available'),
            'assigned' => __('hr_assets.status_assigned'),
            'maintenance' => __('hr_assets.status_maintenance'),
            'lost' => __('hr_assets.status_lost'),
            'returned' => __('hr_assets.status_returned'),
        ];
    ?>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="mb-1"><?php echo e(__('hr_assets.list_title')); ?></h1>
            <p class="text-muted mb-0"><?php echo e(__('hr_assets.page_title')); ?></p>
        </div>
        <a href="<?php echo e(route('admin.assets.index')); ?>" class="btn btn-outline-secondary"><?php echo e(__('hr_assets.reset_button')); ?></a>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <li><?php echo e($error); ?></li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong><?php echo e(__('hr_assets.create_title')); ?></strong>
        </div>
        <div class="card-body">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Asset::class)): ?>
            <form method="POST" action="<?php echo e(route('admin.assets.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="asset-name"><?php echo e(__('hr_assets.name')); ?></label>
                        <input id="asset-name" name="name" value="<?php echo e(old('name')); ?>" class="form-control" placeholder="<?php echo e(__('hr_assets.name')); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="asset-serial"><?php echo e(__('hr_assets.serial_number')); ?></label>
                        <input id="asset-serial" name="serial_number" value="<?php echo e(old('serial_number')); ?>" class="form-control" placeholder="<?php echo e(__('hr_assets.serial_number')); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="asset-type"><?php echo e(__('hr_assets.asset_type')); ?></label>
                        <input id="asset-type" name="asset_type" value="<?php echo e(old('asset_type')); ?>" class="form-control" placeholder="<?php echo e(__('hr_assets.asset_type')); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="asset-purchase-date"><?php echo e(__('hr_assets.purchase_date')); ?></label>
                        <input id="asset-purchase-date" type="date" name="purchase_date" value="<?php echo e(old('purchase_date')); ?>" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="asset-warranty-expiry"><?php echo e(__('hr_assets.warranty_expiry')); ?></label>
                        <input id="asset-warranty-expiry" type="date" name="warranty_expiry" value="<?php echo e(old('warranty_expiry')); ?>" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="asset-location"><?php echo e(__('hr_assets.location')); ?></label>
                        <input id="asset-location" name="location" value="<?php echo e(old('location')); ?>" class="form-control" placeholder="<?php echo e(__('hr_assets.location')); ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="asset-notes"><?php echo e(__('hr_assets.notes')); ?></label>
                        <textarea id="asset-notes" name="notes" class="form-control" rows="3" placeholder="<?php echo e(__('hr_assets.notes')); ?>"><?php echo e(old('notes')); ?></textarea>
                    </div>
                    <div class="col-12 d-flex justify-content-end">
                        <button class="btn btn-primary"><?php echo e(__('hr_assets.add_button')); ?></button>
                    </div>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong><?php echo e(__('hr_assets.details_title')); ?></strong>
            <form method="GET" action="<?php echo e(route('admin.assets.index')); ?>" class="d-flex gap-2">
                <input type="search" name="search" value="<?php echo e(request('search')); ?>" class="form-control form-control-sm" placeholder="<?php echo e(__('hr_assets.search_placeholder')); ?>">
                <button class="btn btn-sm btn-outline-primary"><?php echo e(__('hr_assets.search_button')); ?></button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th><?php echo e(__('hr_assets.name')); ?></th>
                        <th><?php echo e(__('hr_assets.serial_number')); ?></th>
                        <th><?php echo e(__('hr_assets.asset_type')); ?></th>
                        <th><?php echo e(__('hr_assets.current_holder')); ?></th>
                        <th><?php echo e(__('hr_assets.status')); ?></th>
                        <th><?php echo e(__('hr_assets.actions') ?? __('dashboard.actions')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $assets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <tr>
                            <td><a href="<?php echo e(route('admin.assets.show', $asset)); ?>"><?php echo e($asset->name); ?></a></td>
                            <td><?php echo e($asset->serial_number ?: '-'); ?></td>
                            <td><?php echo e($asset->asset_type ?: '-'); ?></td>
                            <td><?php echo e(optional($asset->assignee)->name ?? '-'); ?></td>
                            <td><?php echo e($statusLabels[$asset->status] ?? ($asset->status ?: '-')); ?></td>
                            <td class="d-flex flex-wrap gap-2">
                                <a class="btn btn-sm btn-outline-secondary" href="<?php echo e(route('admin.assets.show', $asset)); ?>"><?php echo e(__('hr_assets.details_button')); ?></a>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $asset)): ?>
                                    <a class="btn btn-sm btn-outline-primary" href="<?php echo e(route('admin.assets.edit', $asset)); ?>"><?php echo e(__('hr_assets.edit_button')); ?></a>
                                <?php endif; ?>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $asset)): ?>
                                    <form class="d-inline" method="POST" action="<?php echo e(route('admin.assets.destroy', $asset)); ?>" onsubmit="return confirm('<?php echo e(__('hr_assets.confirm_delete')); ?>');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="btn btn-sm btn-danger"><?php echo e(__('hr_assets.delete_button')); ?></button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4"><?php echo e(__('hr_assets.no_assets')); ?></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            <?php echo e($assets->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/admin/assets/index.blade.php ENDPATH**/ ?>