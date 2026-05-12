<?php $__env->startSection('title', __('dashboard.my_documents')); ?>
<?php $__env->startSection('page_title', __('dashboard.my_documents')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    :root {
        --doc-primary: #0f8c97;
        --doc-primary-dark: #0a6b78;
        --doc-primary-light: rgba(15, 140, 151, 0.08);
        --doc-primary-ring: rgba(15, 140, 151, 0.18);
        --doc-surface: #ffffff;
        --doc-surface-hover: #f8fafb;
        --doc-surface-muted: #f1f5f9;
        --doc-text: #0f172a;
        --doc-text-secondary: #475569;
        --doc-text-muted: #94a3b8;
        --doc-border: #e2e8f0;
        --doc-border-light: #f1f5f9;
        --doc-radius-sm: 0.5rem;
        --doc-radius-md: 0.75rem;
        --doc-radius-lg: 1rem;
        --doc-radius-xl: 1.25rem;
        --doc-shadow-sm: 0 1px 3px rgba(15,23,42,0.04);
        --doc-shadow-md: 0 4px 12px rgba(15,23,42,0.06);
        --doc-shadow-focus: 0 0 0 3px var(--doc-primary-ring);
        --doc-transition: 0.2s cubic-bezier(0.4,0,0.2,1);
    }

    .doc-page { display:flex; flex-direction:column; gap:1.25rem; }

    /* HEADER */
    .doc-header {
        display:flex; flex-direction:column; gap:1rem;
        padding:1.5rem; background:var(--doc-surface);
        border:1px solid var(--doc-border); border-radius:var(--doc-radius-xl);
        box-shadow:var(--doc-shadow-sm);
    }
    .doc-header-top { display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
    .doc-header-info { flex:1; min-width:0; }
    .doc-header-title { margin:0 0 0.25rem; font-size:1.5rem; font-weight:800; color:var(--doc-text); }
    .doc-header-subtitle { margin:0; color:var(--doc-text-secondary); font-size:0.875rem; line-height:1.6; }
    .doc-header-actions { display:flex; align-items:center; gap:0.5rem; flex-shrink:0; }

    .doc-stats { display:flex; flex-wrap:wrap; gap:0.5rem; }
    .doc-stat-chip {
        display:inline-flex; align-items:center; gap:0.4rem;
        padding:0.4rem 0.75rem; background:var(--doc-surface-muted);
        border-radius:999px; font-size:0.8rem; font-weight:600; color:var(--doc-text-secondary);
    }
    .doc-stat-chip i { font-size:0.7rem; color:var(--doc-primary); }
    .doc-stat-chip strong { color:var(--doc-text); font-weight:800; }

    /* BUTTONS */
    .doc-btn {
        display:inline-flex; align-items:center; justify-content:center; gap:0.5rem;
        padding:0.6rem 1.1rem; border-radius:var(--doc-radius-md); border:none;
        font-size:0.875rem; font-weight:700; cursor:pointer; transition:all var(--doc-transition);
        text-decoration:none; white-space:nowrap;
    }
    .doc-btn-primary { background:var(--doc-primary); color:#fff; box-shadow:0 2px 8px rgba(15,140,151,0.25); }
    .doc-btn-primary:hover { background:var(--doc-primary-dark); box-shadow:0 4px 14px rgba(15,140,151,0.3); transform:translateY(-1px); color:#fff; }
    .doc-btn-secondary { background:var(--doc-surface); color:var(--doc-text); border:1px solid var(--doc-border); }
    .doc-btn-secondary:hover { background:var(--doc-surface-muted); }

    /* TABS */
    .doc-tabs {
        display:flex; gap:0.35rem; overflow-x:auto; padding:0.25rem;
        background:var(--doc-surface); border:1px solid var(--doc-border);
        border-radius:var(--doc-radius-lg); box-shadow:var(--doc-shadow-sm);
        scrollbar-width:none;
    }
    .doc-tabs::-webkit-scrollbar { display:none; }
    .doc-tab {
        display:inline-flex; align-items:center; gap:0.45rem;
        padding:0.55rem 0.9rem; border-radius:var(--doc-radius-md);
        background:transparent; border:none; color:var(--doc-text-secondary);
        font-size:0.82rem; font-weight:600; cursor:pointer;
        transition:all var(--doc-transition); white-space:nowrap; text-decoration:none;
    }
    .doc-tab:hover { background:var(--doc-surface-muted); color:var(--doc-text); }
    .doc-tab.active { background:var(--doc-primary); color:#fff; box-shadow:0 2px 6px rgba(15,140,151,0.2); }
    .doc-tab-count {
        min-width:1.3rem; height:1.3rem; padding:0 0.35rem; border-radius:999px;
        background:rgba(255,255,255,0.2); font-size:0.7rem; font-weight:800;
        display:inline-flex; align-items:center; justify-content:center;
    }
    .doc-tab:not(.active) .doc-tab-count { background:var(--doc-surface-muted); color:var(--doc-text-muted); }

    /* SECTIONS */
    .doc-section { border-radius:var(--doc-radius-xl); background:var(--doc-surface); border:1px solid var(--doc-border); box-shadow:var(--doc-shadow-sm); overflow:hidden; }
    .doc-section-header { display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:1rem 1.25rem; border-bottom:1px solid var(--doc-border-light); }
    .doc-section-heading { display:flex; align-items:center; gap:0.75rem; min-width:0; }
    .doc-section-icon { width:2.5rem; height:2.5rem; border-radius:var(--doc-radius-md); display:inline-flex; align-items:center; justify-content:center; font-size:1rem; color:#fff; flex-shrink:0; }
    .doc-section-heading h2 { margin:0; font-size:1rem; font-weight:800; color:var(--doc-text); }
    .doc-section-heading p { margin:0.1rem 0 0; font-size:0.78rem; color:var(--doc-text-muted); }
    .doc-section-count { padding:0.3rem 0.65rem; border-radius:999px; background:var(--doc-surface-muted); color:var(--doc-text-secondary); font-size:0.75rem; font-weight:700; }
    .doc-section-body { padding:1rem; }

    /* CARDS */
    .doc-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(300px,1fr)); gap:0.75rem; }
    .doc-card {
        position:relative; display:flex; flex-direction:column; padding:1rem;
        background:var(--doc-surface); border:1px solid var(--doc-border);
        border-radius:var(--doc-radius-lg); transition:all var(--doc-transition); overflow:hidden;
    }
    .doc-card::before {
        content:""; position:absolute; top:0; bottom:0; inset-inline-start:0;
        width:3px; background:var(--card-accent,var(--doc-primary)); opacity:0.6;
        transition:opacity var(--doc-transition);
    }
    .doc-card:hover { border-color:var(--doc-primary-ring); box-shadow:var(--doc-shadow-md); transform:translateY(-2px); }
    .doc-card:hover::before { opacity:1; }
    .doc-card-top { display:flex; align-items:flex-start; gap:0.75rem; margin-bottom:0.75rem; }
    .doc-card-icon {
        width:2.75rem; height:2.75rem; border-radius:var(--doc-radius-md);
        background:var(--doc-surface-muted); display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;
    }
    .doc-card-icon i { font-size:1.15rem; }
    .doc-card-info { flex:1; min-width:0; }
    .doc-card-title { margin:0 0 0.3rem; font-size:0.9rem; font-weight:700; color:var(--doc-text); line-height:1.4; word-break:break-word; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
    .doc-card-meta { display:flex; flex-wrap:wrap; gap:0.35rem; align-items:center; }
    .doc-card-meta-item { display:inline-flex; align-items:center; gap:0.25rem; font-size:0.72rem; color:var(--doc-text-muted); font-weight:500; }
    .doc-card-meta-item i { font-size:0.65rem; }
    .doc-card-meta-dot { width:2px; height:2px; border-radius:50%; background:var(--doc-text-muted); }
    .doc-card-desc { margin:0 0 0.75rem; color:var(--doc-text-secondary); font-size:0.8rem; line-height:1.6; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
    .doc-card-actions { margin-top:auto; display:flex; align-items:center; gap:0.35rem; padding-top:0.75rem; border-top:1px solid var(--doc-border-light); }
    .doc-card-actions .spacer { flex:1; }
    .doc-action-btn {
        width:2.15rem; height:2.15rem; border-radius:var(--doc-radius-sm);
        display:inline-flex; align-items:center; justify-content:center; border:none;
        font-size:0.8rem; cursor:pointer; transition:all var(--doc-transition);
        background:transparent; color:var(--doc-text-muted);
    }
    .doc-action-btn:hover { transform:translateY(-1px); }
    .doc-action-btn.edit:hover { background:#dbeafe; color:#2563eb; }
    .doc-action-btn.replace:hover { background:#ede9fe; color:#7c3aed; }
    .doc-action-btn.delete:hover { background:#fee2e2; color:#dc2626; }
    .doc-download-btn {
        display:inline-flex; align-items:center; gap:0.4rem; padding:0.45rem 0.85rem;
        border-radius:var(--doc-radius-sm); background:var(--doc-primary-light);
        color:var(--doc-primary); font-size:0.78rem; font-weight:700;
        text-decoration:none; transition:all var(--doc-transition); border:none; cursor:pointer;
    }
    .doc-download-btn:hover { background:var(--doc-primary); color:#fff; transform:translateY(-1px); }

    /* EMPTY */
    .doc-empty {
        display:flex; flex-direction:column; align-items:center; justify-content:center;
        padding:3rem 1.5rem; background:var(--doc-surface); border:1px dashed var(--doc-border);
        border-radius:var(--doc-radius-xl); text-align:center;
    }
    .doc-empty-icon { width:4rem; height:4rem; margin-bottom:1rem; border-radius:var(--doc-radius-lg); background:var(--doc-primary-light); display:inline-flex; align-items:center; justify-content:center; font-size:1.5rem; color:var(--doc-primary); }
    .doc-empty h3 { margin:0 0 0.5rem; font-size:1.1rem; font-weight:800; color:var(--doc-text); }
    .doc-empty p { margin:0 0 1.25rem; color:var(--doc-text-secondary); font-size:0.875rem; max-width:28rem; line-height:1.7; }

    /* MODALS */
    .doc-modal-overlay { display:none; position:fixed; inset:0; z-index:50; align-items:center; justify-content:center; padding:1rem; background:rgba(15,23,42,0.5); backdrop-filter:blur(4px); }
    @keyframes doc-slide-up { from{opacity:0;transform:translateY(12px) scale(0.98)} to{opacity:1;transform:translateY(0) scale(1)} }
    .doc-modal { width:min(100%,32rem); max-height:min(90vh,48rem); overflow-y:auto; border-radius:var(--doc-radius-xl); background:var(--doc-surface); box-shadow:0 20px 50px rgba(15,23,42,0.2); animation:doc-slide-up 0.2s ease; }
    .doc-modal-head { display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:1rem 1.25rem; border-bottom:1px solid var(--doc-border); }
    .doc-modal-head.teal { background:linear-gradient(135deg,var(--doc-primary),var(--doc-primary-dark)); color:#fff; border-bottom:none; }
    .doc-modal-head.blue { background:linear-gradient(135deg,#3b82f6,#2563eb); color:#fff; border-bottom:none; }
    .doc-modal-head.purple { background:linear-gradient(135deg,#8b5cf6,#7c3aed); color:#fff; border-bottom:none; }
    .doc-modal-head h3 { margin:0; font-size:1rem; font-weight:800; }
    .doc-modal-close { display:inline-flex; align-items:center; justify-content:center; width:2rem; height:2rem; border-radius:var(--doc-radius-sm); background:rgba(255,255,255,0.15); border:none; color:inherit; font-size:0.9rem; cursor:pointer; transition:background var(--doc-transition); }
    .doc-modal-close:hover { background:rgba(255,255,255,0.25); }
    .doc-modal-body { padding:1.25rem; display:flex; flex-direction:column; gap:1rem; }
    .doc-field { display:flex; flex-direction:column; gap:0.35rem; }
    .doc-field label { font-size:0.8rem; font-weight:700; color:var(--doc-text); }
    .doc-field label .required { color:#ef4444; }
    .doc-field input, .doc-field select, .doc-field textarea {
        width:100%; padding:0.65rem 0.85rem; border:1px solid var(--doc-border);
        border-radius:var(--doc-radius-md); background:var(--doc-surface); color:var(--doc-text);
        font-size:0.875rem; transition:all var(--doc-transition);
    }
    .doc-field input:focus, .doc-field select:focus, .doc-field textarea:focus { outline:none; border-color:var(--doc-primary); box-shadow:var(--doc-shadow-focus); }
    .doc-field textarea { resize:vertical; min-height:4rem; }

    .doc-upload-zone {
        display:flex; flex-direction:column; align-items:center; gap:0.5rem;
        padding:1.5rem 1rem; border:2px dashed var(--doc-border); border-radius:var(--doc-radius-md);
        background:var(--doc-surface-muted); cursor:pointer; transition:all var(--doc-transition);
        text-align:center; position:relative;
    }
    .doc-upload-zone:hover, .doc-upload-zone.dragover { border-color:var(--doc-primary); background:var(--doc-primary-light); }
    .doc-upload-zone > i { font-size:1.5rem; color:var(--doc-primary); }
    .doc-upload-zone .upload-text { font-size:0.82rem; font-weight:600; color:var(--doc-text-secondary); }
    .doc-upload-zone .upload-hint { font-size:0.72rem; color:var(--doc-text-muted); }
    .doc-upload-zone input[type="file"] { position:absolute; inset:0; opacity:0; cursor:pointer; }
    .doc-upload-zone .file-selected { display:none; align-items:center; gap:0.5rem; padding:0.5rem 0.75rem; background:var(--doc-surface); border-radius:var(--doc-radius-sm); border:1px solid var(--doc-border); font-size:0.8rem; color:var(--doc-text); font-weight:600; }
    .doc-upload-zone .file-selected.show { display:flex; }

    .doc-warning-box { display:flex; align-items:flex-start; gap:0.75rem; padding:0.85rem 1rem; background:#fffbeb; border:1px solid #fde68a; border-radius:var(--doc-radius-md); }
    .doc-warning-box i { color:#d97706; font-size:1rem; margin-top:0.1rem; flex-shrink:0; }
    .doc-warning-box h4 { margin:0 0 0.15rem; font-size:0.82rem; font-weight:700; color:#92400e; }
    .doc-warning-box p { margin:0; font-size:0.78rem; color:#a16207; line-height:1.5; }

    .doc-current-file { display:flex; align-items:center; gap:0.75rem; padding:0.75rem; background:var(--doc-surface-muted); border-radius:var(--doc-radius-md); border:1px solid var(--doc-border-light); }
    .doc-current-file i { font-size:1.5rem; color:var(--doc-text-muted); }
    .doc-current-file .file-name { font-size:0.85rem; font-weight:700; color:var(--doc-text); }
    .doc-current-file .file-size { font-size:0.72rem; color:var(--doc-text-muted); }

    .doc-modal-actions { display:flex; justify-content:flex-end; gap:0.5rem; padding-top:0.5rem; border-top:1px solid var(--doc-border-light); }

    /* PAGINATION */
    .doc-pagination {
        display:flex; align-items:center; justify-content:center; gap:0.35rem;
        padding-top:1rem; border-top:1px solid var(--doc-border-light); margin-top:0.5rem;
    }
    .doc-pagination-btn {
        min-width:2.15rem; height:2.15rem; padding:0 0.5rem;
        border-radius:var(--doc-radius-sm); border:1px solid var(--doc-border);
        background:var(--doc-surface); color:var(--doc-text-secondary);
        font-size:0.8rem; font-weight:600; cursor:pointer;
        display:inline-flex; align-items:center; justify-content:center;
        transition:all var(--doc-transition);
    }
    .doc-pagination-btn:hover:not(:disabled):not(.active) {
        background:var(--doc-surface-muted); border-color:#cbd5e1; color:var(--doc-text);
    }
    .doc-pagination-btn.active {
        background:var(--doc-primary); color:#fff; border-color:var(--doc-primary);
        box-shadow:0 2px 6px rgba(15,140,151,0.2);
    }
    .doc-pagination-btn:disabled { opacity:0.4; cursor:not-allowed; }
    .doc-pagination-info {
        font-size:0.75rem; color:var(--doc-text-muted); font-weight:600;
        padding:0 0.5rem;
    }

    @media (max-width:640px) {
        .doc-header-top { flex-direction:column; }
        .doc-header-actions { width:100%; }
        .doc-header-actions .doc-btn { flex:1; }
        .doc-grid { grid-template-columns:1fr; }
        .doc-modal-actions { flex-direction:column-reverse; }
        .doc-modal-actions .doc-btn { width:100%; }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isAdminUser = Auth::user()?->hasRole(['admin', 'super-admin']) ?? false;
    $allDocuments = $documents->flatten();
    $totalDocuments = $allDocuments->count();
    $categoryCount = $documents->filter(fn ($group) => $group->count() > 0)->count();
    $latestDocument = $allDocuments->sortByDesc('created_at')->first();
    $categoryStyles = [
        'cv' => ['icon' => 'fa-user-tie', 'bg' => 'linear-gradient(135deg,#0f8c97,#0a6b78)', 'accent' => '#0f8c97'],
        'certificate' => ['icon' => 'fa-award', 'bg' => 'linear-gradient(135deg,#8b5cf6,#6d28d9)', 'accent' => '#8b5cf6'],
        'contract' => ['icon' => 'fa-file-signature', 'bg' => 'linear-gradient(135deg,#f59e0b,#d97706)', 'accent' => '#f59e0b'],
        'id' => ['icon' => 'fa-id-card', 'bg' => 'linear-gradient(135deg,#0ea5e9,#2563eb)', 'accent' => '#0ea5e9'],
        'passport' => ['icon' => 'fa-passport', 'bg' => 'linear-gradient(135deg,#ef4444,#dc2626)', 'accent' => '#ef4444'],
        'training' => ['icon' => 'fa-graduation-cap', 'bg' => 'linear-gradient(135deg,#14b8a6,#0f766e)', 'accent' => '#14b8a6'],
        'other' => ['icon' => 'fa-folder-open', 'bg' => 'linear-gradient(135deg,#64748b,#475569)', 'accent' => '#64748b'],
    ];
?>

<div class="doc-page">
    
    <div class="doc-header">
        <div class="doc-header-top">
            <div class="doc-header-info">
                <h1 class="doc-header-title"><?php echo e(__('dashboard.my_documents')); ?></h1>
                <p class="doc-header-subtitle"><?php echo e(__('profile.documents_description')); ?></p>
            </div>
            <div class="doc-header-actions">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isAdminUser): ?>
                <button onclick="openUploadModal()" class="doc-btn doc-btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    <?php echo e(__('profile.upload_document')); ?>

                </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <div class="doc-stats">
            <span class="doc-stat-chip"><i class="fa-solid fa-file-lines"></i> <strong><?php echo e($totalDocuments); ?></strong> <?php echo e(__('documents.files')); ?></span>
            <span class="doc-stat-chip"><i class="fa-solid fa-layer-group"></i> <strong><?php echo e($categoryCount); ?></strong> <?php echo e(__('documents.folders')); ?></span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($latestDocument): ?>
            <span class="doc-stat-chip"><i class="fa-solid fa-clock"></i> <?php echo e($latestDocument->created_at->format('d/m/Y')); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($documents->count() > 0): ?>
    <nav class="doc-tabs">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $categoryDocuments): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categoryDocuments->count() > 0): ?>
            <?php $style = $categoryStyles[$category] ?? $categoryStyles['other']; ?>
            <a href="#category-<?php echo e($category); ?>" class="doc-tab" data-category="<?php echo e($category); ?>">
                <i class="fa-solid <?php echo e($style['icon']); ?>"></i>
                <?php echo e(__('profile.category_' . $category)); ?>

                <span class="doc-tab-count"><?php echo e($categoryDocuments->count()); ?></span>
            </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </nav>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($documents->count() > 0): ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $categoryDocuments): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categoryDocuments->count() > 0): ?>
            <?php $style = $categoryStyles[$category] ?? $categoryStyles['other']; ?>
            <section id="category-<?php echo e($category); ?>" class="doc-section">
                <div class="doc-section-header">
                    <div class="doc-section-heading">
                        <span class="doc-section-icon" style="background:<?php echo e($style['bg']); ?>;">
                            <i class="fa-solid <?php echo e($style['icon']); ?>"></i>
                        </span>
                        <div>
                            <h2><?php echo e(__('profile.category_' . $category)); ?></h2>
                            <p><?php echo e($categoryDocuments->count()); ?> <?php echo e(__('documents.files')); ?></p>
                        </div>
                    </div>
                    <span class="doc-section-count"><?php echo e($categoryDocuments->count()); ?> <?php echo e(__('documents.file')); ?></span>
                </div>
                <div class="doc-section-body">
                    <div class="doc-grid" data-paginated-grid data-category="<?php echo e($category); ?>" data-per-page="5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categoryDocuments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <article class="doc-card" data-page-item style="--card-accent:<?php echo e($style['accent']); ?>;">
                            <div class="doc-card-top">
                                <span class="doc-card-icon">
                                    <i class="fa-solid <?php echo e($document->file_icon); ?> <?php echo e($document->file_icon_color); ?>"></i>
                                </span>
                                <div class="doc-card-info">
                                    <h3 class="doc-card-title"><?php echo e($document->name); ?></h3>
                                    <div class="doc-card-meta">
                                        <span class="doc-card-meta-item"><i class="fa-solid fa-hard-drive"></i> <?php echo e($document->file_size_formatted); ?></span>
                                        <span class="doc-card-meta-dot"></span>
                                        <span class="doc-card-meta-item"><i class="fa-regular fa-calendar"></i> <?php echo e($document->created_at->format('Y/m/d')); ?></span>
                                        <span class="doc-card-meta-dot"></span>
                                        <span class="doc-card-meta-item"><?php echo e(strtoupper($document->file_type)); ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document->description): ?>
                            <p class="doc-card-desc"><?php echo e($document->description); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <div class="doc-card-actions">
                                <button onclick="editDocument(<?php echo e($document->id); ?>)" class="doc-action-btn edit" title="<?php echo e(__('profile.edit_info')); ?>"><i class="fa-solid fa-pen"></i></button>
                                <button onclick="replaceDocument(<?php echo e($document->id); ?>)" class="doc-action-btn replace" title="<?php echo e(__('profile.replace_file')); ?>"><i class="fa-solid fa-arrow-up-from-bracket"></i></button>
                                <button onclick="deleteDocument(<?php echo e($document->id); ?>)" class="doc-action-btn delete" title="<?php echo e(__('profile.delete')); ?>"><i class="fa-solid fa-trash-can"></i></button>
                                <span class="spacer"></span>
                                <a href="<?php echo e(route('documents.download', $document)); ?>" class="doc-download-btn"><i class="fa-solid fa-download"></i> <?php echo e(__('profile.download')); ?></a>
                            </div>
                        </article>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                    
                    <div class="doc-pagination" data-pagination-controls="<?php echo e($category); ?>" style="display:none;"></div>
                </div>
            </section>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    <?php else: ?>
    <div class="doc-empty">
        <div class="doc-empty-icon"><i class="fa-solid fa-folder-open"></i></div>
        <h3><?php echo e(__('profile.no_documents')); ?></h3>
        <p><?php echo e(__('profile.no_documents_description')); ?></p>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isAdminUser): ?>
        <button onclick="openUploadModal()" class="doc-btn doc-btn-primary"><i class="fa-solid fa-plus"></i> <?php echo e(__('profile.upload_first_document')); ?></button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>


<div id="uploadModal" class="doc-modal-overlay" style="display:none;">
    <div class="doc-modal">
        <div class="doc-modal-head teal">
            <h3><i class="fa-solid fa-cloud-arrow-up" style="margin-inline-end:0.5rem"></i><?php echo e(__('profile.upload_document')); ?></h3>
            <button onclick="closeUploadModal()" class="doc-modal-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="uploadForm" class="doc-modal-body">
            <?php echo csrf_field(); ?>
            <div class="doc-field">
                <label><?php echo e(__('profile.document_title')); ?> <span class="required">*</span></label>
                <input type="text" name="title" required placeholder="<?php echo e(__('documents.file_title_placeholder')); ?>">
            </div>
            <div class="doc-field">
                <label><?php echo e(__('profile.category')); ?> <span class="required">*</span></label>
                <select name="category" required>
                    <option value=""><?php echo e(__('profile.select_category')); ?></option>
                    <option value="cv"><?php echo e(__('profile.category_cv')); ?></option>
                    <option value="certificate"><?php echo e(__('profile.category_certificate')); ?></option>
                    <option value="contract"><?php echo e(__('profile.category_contract')); ?></option>
                    <option value="id"><?php echo e(__('profile.category_id')); ?></option>
                    <option value="passport"><?php echo e(__('profile.category_passport')); ?></option>
                    <option value="training"><?php echo e(__('profile.category_training')); ?></option>
                    <option value="other"><?php echo e(__('profile.category_other')); ?></option>
                </select>
            </div>
            <div class="doc-field">
                <label><?php echo e(__('profile.description')); ?></label>
                <textarea name="description" rows="2" placeholder="<?php echo e(__('documents.file_description_placeholder')); ?>"></textarea>
            </div>
            <div class="doc-field">
                <label><?php echo e(__('profile.file')); ?> <span class="required">*</span></label>
                <div class="doc-upload-zone" id="uploadDropZone">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <span class="upload-text"><?php echo e(__('documents.drag_drop')); ?></span>
                    <span class="upload-hint">PDF, DOC, JPG, PNG, XLS &bull; <?php echo e(__('profile.max_10mb')); ?></span>
                    <input type="file" name="file" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar">
                    <span class="file-selected" id="uploadFileName"><i class="fa-solid fa-file"></i> <span class="name"></span></span>
                </div>
            </div>
            <div class="doc-modal-actions">
                <button type="button" onclick="closeUploadModal()" class="doc-btn doc-btn-secondary"><?php echo e(__('profile.cancel')); ?></button>
                <button type="submit" class="doc-btn doc-btn-primary"><i class="fa-solid fa-upload"></i> <?php echo e(__('profile.upload')); ?></button>
            </div>
        </form>
    </div>
</div>


<div id="editModal" class="doc-modal-overlay" style="display:none;">
    <div class="doc-modal">
        <div class="doc-modal-head blue">
            <h3><i class="fa-solid fa-pen-to-square" style="margin-inline-end:0.5rem"></i><?php echo e(__('profile.edit_document')); ?></h3>
            <button onclick="closeEditModal()" class="doc-modal-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="editForm" class="doc-modal-body">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>
            <input type="hidden" name="document_id" id="editDocumentId">
            <div class="doc-field">
                <label><?php echo e(__('profile.document_title')); ?> <span class="required">*</span></label>
                <input type="text" name="title" id="editTitle" required>
            </div>
            <div class="doc-field">
                <label><?php echo e(__('profile.category')); ?> <span class="required">*</span></label>
                <select name="category" id="editCategory" required>
                    <option value="cv"><?php echo e(__('profile.category_cv')); ?></option>
                    <option value="certificate"><?php echo e(__('profile.category_certificate')); ?></option>
                    <option value="contract"><?php echo e(__('profile.category_contract')); ?></option>
                    <option value="id"><?php echo e(__('profile.category_id')); ?></option>
                    <option value="passport"><?php echo e(__('profile.category_passport')); ?></option>
                    <option value="training"><?php echo e(__('profile.category_training')); ?></option>
                    <option value="other"><?php echo e(__('profile.category_other')); ?></option>
                </select>
            </div>
            <div class="doc-field">
                <label><?php echo e(__('profile.description')); ?></label>
                <textarea name="description" id="editDescription" rows="2"></textarea>
            </div>
            <div class="doc-modal-actions">
                <button type="button" onclick="closeEditModal()" class="doc-btn doc-btn-secondary"><?php echo e(__('profile.cancel')); ?></button>
                <button type="submit" class="doc-btn doc-btn-primary" style="background:#3b82f6;box-shadow:0 2px 8px rgba(59,130,246,0.25)"><i class="fa-solid fa-check"></i> <?php echo e(__('profile.save')); ?></button>
            </div>
        </form>
    </div>
</div>


<div id="replaceModal" class="doc-modal-overlay" style="display:none;">
    <div class="doc-modal">
        <div class="doc-modal-head purple">
            <h3><i class="fa-solid fa-file-arrow-up" style="margin-inline-end:0.5rem"></i><?php echo e(__('profile.replace_file')); ?></h3>
            <button onclick="closeReplaceModal()" class="doc-modal-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="replaceForm" class="doc-modal-body">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="document_id" id="replaceDocumentId">
            <div class="doc-warning-box">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <div>
                    <h4><?php echo e(__('profile.replace_file_warning')); ?></h4>
                    <p><?php echo e(__('profile.replace_file_description')); ?></p>
                </div>
            </div>
            <div class="doc-field">
                <label><?php echo e(__('profile.current_file')); ?></label>
                <div class="doc-current-file">
                    <i id="replaceCurrentIcon" class="fa-solid fa-file"></i>
                    <div>
                        <div id="replaceCurrentName" class="file-name"></div>
                        <div id="replaceCurrentSize" class="file-size"></div>
                    </div>
                </div>
            </div>
            <div class="doc-field">
                <label><?php echo e(__('profile.new_file')); ?> <span class="required">*</span></label>
                <div class="doc-upload-zone" id="replaceDropZone">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <span class="upload-text"><?php echo e(__('documents.drag_drop')); ?></span>
                    <span class="upload-hint"><?php echo e(__('profile.max_10mb')); ?></span>
                    <input type="file" name="file" id="replaceFileInput" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar">
                    <span class="file-selected" id="replaceFileName"><i class="fa-solid fa-file"></i> <span class="name"></span></span>
                </div>
            </div>
            <div class="doc-field">
                <label><?php echo e(__('profile.change_notes')); ?></label>
                <textarea name="change_notes" rows="2" placeholder="<?php echo e(__('profile.change_notes_placeholder')); ?>"></textarea>
            </div>
            <div class="doc-modal-actions">
                <button type="button" onclick="closeReplaceModal()" class="doc-btn doc-btn-secondary"><?php echo e(__('profile.cancel')); ?></button>
                <button type="submit" class="doc-btn doc-btn-primary" style="background:#8b5cf6;box-shadow:0 2px 8px rgba(139,92,246,0.25)"><i class="fa-solid fa-arrow-up-from-bracket"></i> <?php echo e(__('profile.replace')); ?></button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Active Tab on Scroll
    (function(){
        const tabs=document.querySelectorAll('.doc-tab'), sections=document.querySelectorAll('.doc-section');
        tabs.forEach(tab=>{
            tab.addEventListener('click',function(e){
                e.preventDefault();
                const target=document.querySelector(this.getAttribute('href'));
                if(target){tabs.forEach(t=>t.classList.remove('active'));this.classList.add('active');target.scrollIntoView({behavior:'smooth',block:'start'});}
            });
        });
        if(tabs.length>0)tabs[0].classList.add('active');
        if('IntersectionObserver' in window && sections.length){
            const obs=new IntersectionObserver(entries=>{entries.forEach(entry=>{if(entry.isIntersecting){const id=entry.target.id;tabs.forEach(t=>{t.classList.toggle('active',t.getAttribute('href')==='#'+id);});}});},{rootMargin:'-20% 0px -60% 0px'});
            sections.forEach(s=>obs.observe(s));
        }
    })();

    // Upload Zone Enhancement
    function setupUploadZone(zoneId,displayId){
        const zone=document.getElementById(zoneId);if(!zone)return;
        const input=zone.querySelector('input[type="file"]'),display=document.getElementById(displayId);
        ['dragenter','dragover'].forEach(e=>{zone.addEventListener(e,ev=>{ev.preventDefault();zone.classList.add('dragover');});});
        ['dragleave','drop'].forEach(e=>{zone.addEventListener(e,ev=>{ev.preventDefault();zone.classList.remove('dragover');});});
        zone.addEventListener('drop',ev=>{if(ev.dataTransfer.files.length){input.files=ev.dataTransfer.files;input.dispatchEvent(new Event('change'));}});
        if(input&&display){input.addEventListener('change',function(){if(this.files.length>0){display.querySelector('.name').textContent=this.files[0].name;display.classList.add('show');}else{display.classList.remove('show');}});}
    }
    setupUploadZone('uploadDropZone','uploadFileName');
    setupUploadZone('replaceDropZone','replaceFileName');

    // Modal Helpers
    function openModal(id){document.getElementById(id).style.display='flex';document.body.style.overflow='hidden';}
    function closeModal(id){document.getElementById(id).style.display='none';document.body.style.overflow='';}
    function openUploadModal(){openModal('uploadModal');}
    function closeUploadModal(){closeModal('uploadModal');document.getElementById('uploadForm').reset();document.getElementById('uploadFileName').classList.remove('show');}
    function closeEditModal(){closeModal('editModal');document.getElementById('editForm').reset();}
    function closeReplaceModal(){closeModal('replaceModal');document.getElementById('replaceForm').reset();document.getElementById('replaceFileName').classList.remove('show');}

    document.querySelectorAll('.doc-modal-overlay').forEach(o=>{o.addEventListener('click',function(e){if(e.target===this){this.style.display='none';document.body.style.overflow='';}});});

    // Upload Form
    document.getElementById('uploadForm').addEventListener('submit',async function(e){
        e.preventDefault();
        const fd=new FormData(this),btn=this.querySelector('button[type="submit"]'),orig=btn.innerHTML;
        btn.disabled=true;btn.innerHTML='<i class="fa-solid fa-spinner fa-spin"></i> <?php echo e(__("profile.uploading")); ?>';
        try{
            const r=await fetch('<?php echo e(route("documents.store")); ?>',{method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},body:fd});
            const d=await r.json();
            if(d.success){showToast(d.message,'success');closeUploadModal();setTimeout(()=>location.reload(),800);}
            else if(d.errors){showToast(Object.values(d.errors).flat().join('\n')||'<?php echo e(__("profile.upload_error")); ?>','error');}
            else{showToast(d.message||'<?php echo e(__("profile.upload_error")); ?>','error');}
        }catch(err){console.error(err);showToast('<?php echo e(__("profile.upload_error")); ?>','error');}
        finally{btn.disabled=false;btn.innerHTML=orig;}
    });

    // Edit
    async function editDocument(id){
        try{
            const r=await fetch(`/documents/${id}`),d=await r.json();
            if(d.success){const doc=d.document;document.getElementById('editDocumentId').value=doc.id;document.getElementById('editTitle').value=doc.name;document.getElementById('editCategory').value=doc.category;document.getElementById('editDescription').value=doc.description||'';openModal('editModal');}
            else{showToast('<?php echo e(__("profile.load_document_error")); ?>','error');}
        }catch(err){console.error(err);showToast('<?php echo e(__("profile.load_document_error")); ?>','error');}
    }
    document.getElementById('editForm').addEventListener('submit',async function(e){
        e.preventDefault();
        const id=document.getElementById('editDocumentId').value,fd=new FormData(this),btn=this.querySelector('button[type="submit"]'),orig=btn.innerHTML;
        btn.disabled=true;btn.innerHTML='<i class="fa-solid fa-spinner fa-spin"></i> <?php echo e(__("profile.saving")); ?>';
        try{
            const r=await fetch(`/documents/${id}`,{method:'PATCH',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},body:JSON.stringify({title:fd.get('title'),category:fd.get('category'),description:fd.get('description')})});
            const d=await r.json();
            if(d.success){showToast(d.message,'success');closeEditModal();setTimeout(()=>location.reload(),800);}
            else{showToast(d.message||'<?php echo e(__("profile.update_error")); ?>','error');}
        }catch(err){console.error(err);showToast('<?php echo e(__("profile.update_error")); ?>','error');}
        finally{btn.disabled=false;btn.innerHTML=orig;}
    });

    // Delete
    async function deleteDocument(id){
        showConfirm('<?php echo e(__("profile.confirm_delete")); ?>',async()=>{
            try{
                const r=await fetch(`/documents/${id}`,{method:'DELETE',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}});
                const d=await r.json();
                if(d.success){showToast(d.message,'success');setTimeout(()=>location.reload(),800);}
                else{showToast(d.message||'<?php echo e(__("profile.delete_error")); ?>','error');}
            }catch(err){showToast('<?php echo e(__("profile.delete_error")); ?>','error');}
        },{type:'danger',title:'<?php echo e(__("profile.delete")); ?>'});
    }

    // Replace
    async function replaceDocument(id){
        try{
            const r=await fetch(`/documents/${id}`),d=await r.json();
            if(d.success){const doc=d.document;document.getElementById('replaceDocumentId').value=doc.id;document.getElementById('replaceCurrentName').textContent=doc.file_name;document.getElementById('replaceCurrentSize').textContent=doc.file_size;const ic=document.getElementById('replaceCurrentIcon');ic.className=`fa-solid ${getFileIcon(doc.file_type)} ${getFileIconColor(doc.file_type)}`;ic.style.fontSize='1.5rem';openModal('replaceModal');}
            else{showToast('<?php echo e(__("profile.load_document_error")); ?>','error');}
        }catch(err){console.error(err);showToast('<?php echo e(__("profile.load_document_error")); ?>','error');}
    }
    document.getElementById('replaceForm').addEventListener('submit',async function(e){
        e.preventDefault();
        const id=document.getElementById('replaceDocumentId').value,fd=new FormData(this),btn=this.querySelector('button[type="submit"]'),orig=btn.innerHTML;
        btn.disabled=true;btn.innerHTML='<i class="fa-solid fa-spinner fa-spin"></i> <?php echo e(__("profile.replacing")); ?>';
        try{
            const r=await fetch(`/documents/${id}/replace`,{method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},body:fd});
            const d=await r.json();
            if(d.success){showToast(d.message,'success');closeReplaceModal();setTimeout(()=>location.reload(),800);}
            else{showToast(d.message||'<?php echo e(__("profile.replace_error")); ?>','error');}
        }catch(err){console.error(err);showToast('<?php echo e(__("profile.replace_error")); ?>','error');}
        finally{btn.disabled=false;btn.innerHTML=orig;}
    });

    // Pagination per category
    (function(){
        document.querySelectorAll('[data-paginated-grid]').forEach(function(grid){
            var cat=grid.dataset.category;
            var perPage=parseInt(grid.dataset.perPage)||6;
            var items=Array.from(grid.querySelectorAll('[data-page-item]'));
            var total=items.length;
            var totalPages=Math.ceil(total/perPage);
            var controls=document.querySelector('[data-pagination-controls="'+cat+'"]');
            if(totalPages<=1){if(controls)controls.style.display='none';return;}
            controls.style.display='flex';
            var currentPage=1;

            function renderPage(page){
                currentPage=page;
                items.forEach(function(item,i){
                    item.style.display=(Math.floor(i/perPage)+1===page)?'':'none';
                });
                buildPaginationUI();
            }

            function buildPaginationUI(){
                var h='';
                h+='<button class="doc-pagination-btn" data-pg="prev"'+(currentPage===1?' disabled':'')+'><i class="fa-solid fa-chevron-left"></i></button>';
                for(var p=1;p<=totalPages;p++){
                    if(totalPages>7&&p>2&&p<totalPages-1&&Math.abs(p-currentPage)>1){
                        if(p===3||p===totalPages-2)h+='<span class="doc-pagination-info">…</span>';
                        continue;
                    }
                    h+='<button class="doc-pagination-btn'+(p===currentPage?' active':'')+'" data-pg="'+p+'">'+p+'</button>';
                }
                h+='<button class="doc-pagination-btn" data-pg="next"'+(currentPage===totalPages?' disabled':'')+'><i class="fa-solid fa-chevron-right"></i></button>';
                controls.innerHTML=h;
                controls.querySelectorAll('[data-pg]').forEach(function(btn){
                    btn.addEventListener('click',function(){
                        var v=this.dataset.pg;
                        if(v==='prev'&&currentPage>1)renderPage(currentPage-1);
                        else if(v==='next'&&currentPage<totalPages)renderPage(currentPage+1);
                        else if(v!=='prev'&&v!=='next')renderPage(parseInt(v));
                    });
                });
            }

            renderPage(1);
        });
    })();

    // Helpers
    function getFileIcon(t){const m={'pdf':'fa-file-pdf','doc':'fa-file-word','docx':'fa-file-word','xls':'fa-file-excel','xlsx':'fa-file-excel','ppt':'fa-file-powerpoint','pptx':'fa-file-powerpoint','jpg':'fa-file-image','jpeg':'fa-file-image','png':'fa-file-image','gif':'fa-file-image','zip':'fa-file-zipper','rar':'fa-file-zipper','txt':'fa-file-lines'};return m[t]||'fa-file';}
    function getFileIconColor(t){const m={'pdf':'text-red-500','doc':'text-blue-500','docx':'text-blue-500','xls':'text-green-500','xlsx':'text-green-500','ppt':'text-orange-500','pptx':'text-orange-500','jpg':'text-purple-500','jpeg':'text-purple-500','png':'text-purple-500','gif':'text-purple-500','zip':'text-yellow-600','rar':'text-yellow-600','txt':'text-gray-500'};return m[t]||'text-gray-400';}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/documents/my-documents.blade.php ENDPATH**/ ?>