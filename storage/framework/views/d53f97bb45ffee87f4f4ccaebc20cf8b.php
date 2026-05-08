

<?php $__env->startSection('title', __('dashboard.my_documents')); ?>
<?php $__env->startSection('page_title', __('dashboard.my_documents')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .documents-shell {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .documents-hero {
        position: relative;
        overflow: hidden;
        border-radius: 1.75rem;
        padding: 1.5rem;
        background:
            radial-gradient(circle at top left, rgba(20, 184, 166, 0.22), transparent 34%),
            radial-gradient(circle at top right, rgba(59, 130, 246, 0.14), transparent 28%),
            linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(250, 252, 255, 0.96));
        border: 1px solid rgba(148, 163, 184, 0.18);
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
    }

    .documents-hero::after {
        content: "";
        position: absolute;
        inset: auto -3rem -3rem auto;
        width: 11rem;
        height: 11rem;
        border-radius: 999px;
        background: rgba(13, 148, 136, 0.08);
        filter: blur(6px);
        pointer-events: none;
    }

    .documents-hero-grid {
        position: relative;
        display: grid;
        gap: 1.25rem;
        z-index: 1;
    }

    .documents-hero-copy {
        min-width: 0;
    }

    .documents-hero-title {
        margin: 0 0 0.5rem;
        color: #0f172a;
        font-size: 2rem;
        font-weight: 900;
        line-height: 1.05;
    }

    .documents-hero-subtitle {
        margin: 0;
        max-width: 40rem;
        color: #5b6472;
        font-size: 0.98rem;
        line-height: 1.8;
    }

    .documents-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.85rem;
    }

    .documents-stat {
        padding: 1rem;
        border-radius: 1.25rem;
        background: rgba(255, 255, 255, 0.75);
        border: 1px solid rgba(203, 213, 225, 0.75);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.65);
    }

    .documents-stat-label {
        display: block;
        margin-bottom: 0.4rem;
        color: #64748b;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .documents-stat-value {
        display: block;
        color: #0f172a;
        font-size: 1.45rem;
        font-weight: 900;
        line-height: 1;
    }

    .documents-stat-note {
        display: block;
        margin-top: 0.45rem;
        color: #64748b;
        font-size: 0.78rem;
    }

    .documents-actions {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        align-items: stretch;
    }

    .documents-upload-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.7rem;
        padding: 0.95rem 1.25rem;
        border-radius: 1rem;
        border: none;
        background: linear-gradient(135deg, #0f8c97, #0a6b78);
        color: white;
        font-weight: 800;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        box-shadow: 0 18px 30px rgba(8, 90, 103, 0.18);
    }

    .documents-upload-btn:hover {
        transform: translateY(-1px);
        background: linear-gradient(135deg, #0d7f8a, #085a67);
        box-shadow: 0 22px 34px rgba(8, 90, 103, 0.22);
    }

    .documents-upload-btn.secondary {
        background: white;
        color: #0f172a;
        border: 1px solid rgba(203, 213, 225, 0.9);
        box-shadow: none;
    }

    .documents-upload-btn.secondary:hover {
        background: #f8fafc;
    }

    .documents-upload-btn.compact {
        padding: 0.8rem 1rem;
        font-size: 0.92rem;
    }

    .documents-quick-links {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .documents-quick-link {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.7rem 1rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.72);
        border: 1px solid rgba(203, 213, 225, 0.8);
        color: #334155;
        font-size: 0.86rem;
        font-weight: 800;
        transition: all 0.2s ease;
    }

    .documents-quick-link:hover {
        color: #0f766e;
        border-color: rgba(20, 184, 166, 0.45);
        transform: translateY(-1px);
    }

    .documents-section {
        padding: 1.2rem;
        border-radius: 1.5rem;
        background: rgba(255, 255, 255, 0.82);
        border: 1px solid rgba(226, 232, 240, 0.95);
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
    }

    .documents-section-header {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
        margin-bottom: 1rem;
    }

    .documents-section-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .documents-section-heading {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        min-width: 0;
    }

    .documents-category-icon {
        width: 3rem;
        height: 3rem;
        border-radius: 1rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        color: white;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.08);
        flex-shrink: 0;
    }

    .documents-section-heading h2 {
        margin: 0;
        color: #0f172a;
        font-size: 1.12rem;
        font-weight: 900;
    }

    .documents-section-heading p {
        margin: 0.2rem 0 0;
        color: #64748b;
        font-size: 0.84rem;
    }

    .documents-category-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.45rem 0.8rem;
        border-radius: 999px;
        background: #f1f5f9;
        color: #0f172a;
        font-size: 0.82rem;
        font-weight: 900;
        white-space: nowrap;
    }

    .documents-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1rem;
    }

    .document-card {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        min-height: 100%;
        padding: 1.25rem;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.98), rgba(248, 250, 252, 0.92));
        border-radius: 1.35rem;
        border: 1px solid rgba(226, 232, 240, 0.95);
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        overflow: hidden;
    }

    .document-card::before {
        content: "";
        position: absolute;
        inset: 0 auto 0 0;
        width: 4px;
        background: linear-gradient(180deg, #0f8c97, #7c3aed);
        opacity: 0.85;
    }

    .document-card:hover {
        transform: translateY(-3px);
        border-color: rgba(15, 140, 151, 0.3);
        box-shadow: 0 18px 38px rgba(15, 23, 42, 0.1);
    }

    .document-card-header {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }

    .document-icon-wrap {
        width: 3.5rem;
        height: 3.5rem;
        border-radius: 1.15rem;
        background: linear-gradient(135deg, #f8fafc, #eef2ff);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .document-icon-wrap i {
        font-size: 1.4rem;
    }

    .document-content {
        min-width: 0;
        flex: 1;
    }

    .document-title {
        margin: 0 0 0.4rem;
        color: #0f172a;
        font-size: 1rem;
        font-weight: 900;
        line-height: 1.45;
        word-break: break-word;
    }

    .document-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem 1rem;
        color: #64748b;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .document-type-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        margin-top: 0.75rem;
        padding: 0.4rem 0.75rem;
        border-radius: 999px;
        background: rgba(15, 140, 151, 0.08);
        color: #0f766e;
        font-size: 0.75rem;
        font-weight: 900;
        width: fit-content;
    }

    .document-description {
        margin: 0;
        color: #475569;
        font-size: 0.92rem;
        line-height: 1.75;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 3.25rem;
    }

    .document-actions {
        margin-top: auto;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, auto)) minmax(0, 1fr);
        gap: 0.55rem;
        align-items: center;
    }

    .document-action {
        width: 2.55rem;
        height: 2.55rem;
        border-radius: 0.9rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        font-size: 0.92rem;
        transition: all 0.2s ease;
    }

    .document-action:hover {
        transform: translateY(-1px);
    }

    .document-action.download {
        width: auto;
        padding: 0.8rem 1rem;
        justify-content: center;
        background: linear-gradient(135deg, #0f8c97, #0a6b78);
        color: white;
        font-size: 0.88rem;
        font-weight: 900;
        box-shadow: 0 14px 24px rgba(8, 90, 103, 0.18);
    }

    .document-action.download:hover {
        color: white;
        box-shadow: 0 18px 28px rgba(8, 90, 103, 0.24);
    }

    .document-action.info {
        background: #e0f2fe;
        color: #0369a1;
    }

    .document-action.replace {
        background: #f3e8ff;
        color: #7c3aed;
    }

    .document-action.delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .documents-empty {
        position: relative;
        overflow: hidden;
        padding: 2.2rem 1.4rem;
        border-radius: 1.75rem;
        background:
            radial-gradient(circle at top left, rgba(15, 140, 151, 0.14), transparent 35%),
            linear-gradient(180deg, rgba(255, 255, 255, 0.98), rgba(248, 250, 252, 0.98));
        border: 1px solid rgba(226, 232, 240, 0.95);
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
        text-align: center;
    }

    .documents-empty-icon {
        width: 5.5rem;
        height: 5.5rem;
        margin: 0 auto 1.25rem;
        border-radius: 1.75rem;
        background: linear-gradient(135deg, rgba(15, 140, 151, 0.14), rgba(124, 58, 237, 0.12));
        color: #0f8c97;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
    }

    .documents-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 50;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        background: rgba(15, 23, 42, 0.58);
        backdrop-filter: blur(6px);
    }

    .documents-modal-card {
        width: min(100%, 36rem);
        max-height: min(90vh, 52rem);
        overflow-y: auto;
        border-radius: 1.4rem;
        background: white;
        box-shadow: 0 30px 60px rgba(15, 23, 42, 0.2);
    }

    .documents-modal-header {
        padding: 1.2rem 1.35rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        border-bottom: 1px solid rgba(226, 232, 240, 0.85);
    }

    .documents-modal-header.gradient-teal {
        background: linear-gradient(135deg, #0f8c97, #0a6b78);
        color: white;
        border-bottom: none;
    }

    .documents-modal-header.gradient-blue {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        border-bottom: none;
    }

    .documents-modal-header.gradient-purple {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        color: white;
        border-bottom: none;
    }

    .documents-modal-body {
        padding: 1.35rem;
    }

    .documents-field label {
        display: block;
        margin-bottom: 0.45rem;
        color: #334155;
        font-size: 0.85rem;
        font-weight: 800;
    }

    .documents-field input,
    .documents-field select,
    .documents-field textarea {
        width: 100%;
        border-radius: 0.95rem;
        border: 1px solid #cbd5e1;
        background: #fff;
        padding: 0.85rem 1rem;
        color: #0f172a;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .documents-field input:focus,
    .documents-field select:focus,
    .documents-field textarea:focus {
        outline: none;
        border-color: #0f8c97;
        box-shadow: 0 0 0 4px rgba(15, 140, 151, 0.12);
    }

    .documents-form-actions {
        display: flex;
        flex-direction: column-reverse;
        gap: 0.75rem;
        padding-top: 0.4rem;
    }

    @media (min-width: 768px) {
        .documents-hero {
            padding: 1.9rem;
        }

        .documents-hero-grid {
            grid-template-columns: minmax(0, 1.4fr) minmax(18rem, 0.95fr);
            align-items: start;
        }

        .documents-actions {
            align-items: flex-end;
        }

        .documents-form-actions {
            flex-direction: row;
            justify-content: flex-end;
        }
    }

    @media (max-width: 767px) {
        .document-actions {
            grid-template-columns: repeat(3, minmax(0, auto));
        }

        .document-action.download {
            grid-column: 1 / -1;
            order: -1;
        }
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
    $largestDocument = $allDocuments->sortByDesc('file_size')->first();
    $categoryStyles = [
        'cv' => ['icon' => 'fa-user-tie', 'background' => 'linear-gradient(135deg, #0f8c97, #0a6b78)', 'description' => 'السير الذاتية والملفات المهنية الجاهزة للمراجعة.'],
        'certificate' => ['icon' => 'fa-award', 'background' => 'linear-gradient(135deg, #8b5cf6, #6d28d9)', 'description' => 'الشهادات الأكاديمية والمهنية المعتمدة.'],
        'contract' => ['icon' => 'fa-file-signature', 'background' => 'linear-gradient(135deg, #f59e0b, #d97706)', 'description' => 'العقود والمستندات المرتبطة باتفاقات العمل.'],
        'id' => ['icon' => 'fa-id-card', 'background' => 'linear-gradient(135deg, #0ea5e9, #2563eb)', 'description' => 'بطاقات الهوية وإثباتات الشخصية الرسمية.'],
        'passport' => ['icon' => 'fa-passport', 'background' => 'linear-gradient(135deg, #ef4444, #dc2626)', 'description' => 'جوازات السفر ووثائق السفر المهمة.'],
        'training' => ['icon' => 'fa-graduation-cap', 'background' => 'linear-gradient(135deg, #14b8a6, #0f766e)', 'description' => 'الدورات التدريبية وسجلات التطوير المهني.'],
        'other' => ['icon' => 'fa-folder-open', 'background' => 'linear-gradient(135deg, #64748b, #475569)', 'description' => 'مستندات إضافية محفوظة للرجوع إليها وقت الحاجة.'],
    ];
?>

<div class="documents-shell">
    <div class="documents-hero">
        <div class="documents-hero-grid">
            <div class="documents-hero-copy">
                <h1 class="documents-hero-title"><?php echo e(__('dashboard.my_documents')); ?></h1>
                <p class="documents-hero-subtitle"><?php echo e(__('profile.documents_description')); ?></p>

                <div class="documents-stats mt-5">
                    <div class="documents-stat">
                        <span class="documents-stat-label">إجمالي المستندات</span>
                        <span class="documents-stat-value"><?php echo e($totalDocuments); ?></span>
                        <span class="documents-stat-note">ملف محفوظ في خزنتك الشخصية</span>
                    </div>
                    <div class="documents-stat">
                        <span class="documents-stat-label">عدد الفئات</span>
                        <span class="documents-stat-value"><?php echo e($categoryCount); ?></span>
                        <span class="documents-stat-note">تنظيم أوضح للوصول للمستندات</span>
                    </div>
                    <div class="documents-stat">
                        <span class="documents-stat-label">أحدث تحديث</span>
                        <span class="documents-stat-value"><?php echo e($latestDocument?->created_at?->format('d/m') ?? '--'); ?></span>
                        <span class="documents-stat-note"><?php echo e($latestDocument?->name ?? 'لا يوجد تحديثات بعد'); ?></span>
                    </div>
                    <div class="documents-stat">
                        <span class="documents-stat-label">أكبر ملف</span>
                        <span class="documents-stat-value"><?php echo e($largestDocument?->file_size_formatted ?? '--'); ?></span>
                        <span class="documents-stat-note"><?php echo e($largestDocument?->name ?? 'أضف مستندك الأول'); ?></span>
                    </div>
                </div>
            </div>

            <div class="documents-actions">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isAdminUser): ?>
                    <button onclick="openUploadModal()" class="documents-upload-btn">
                        <i class="fa-solid fa-upload"></i>
                        <?php echo e(__('profile.upload_document')); ?>

                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($documents->count() > 0): ?>
                <div class="documents-quick-links">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $categoryDocuments): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <?php
                        $style = $categoryStyles[$category] ?? $categoryStyles['other'];
                    ?>
                    <a href="#category-<?php echo e($category); ?>" class="documents-quick-link">
                        <i class="fa-solid <?php echo e($style['icon']); ?>"></i>
                        <?php echo e(__('profile.category_' . $category)); ?>

                    </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <?php else: ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isAdminUser): ?>
                        <button onclick="openUploadModal()" class="documents-upload-btn secondary compact">
                            <i class="fa-solid fa-circle-plus"></i>
                            <?php echo e(__('profile.upload_first_document')); ?>

                        </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($documents->count() > 0): ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $categoryDocuments): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
        <?php
            $style = $categoryStyles[$category] ?? $categoryStyles['other'];
        ?>
        <section id="category-<?php echo e($category); ?>" class="documents-section">
            <div class="documents-section-header">
                <div class="documents-section-title">
                    <div class="documents-section-heading">
                        <span class="documents-category-icon" style="background: <?php echo e($style['background']); ?>;">
                            <i class="fa-solid <?php echo e($style['icon']); ?>"></i>
                        </span>
                        <div>
                            <h2><?php echo e(__('profile.category_' . $category)); ?></h2>
                            <p><?php echo e($style['description']); ?></p>
                        </div>
                    </div>
                    <span class="documents-category-count"><?php echo e($categoryDocuments->count()); ?> ملف</span>
                </div>
            </div>

            <div class="documents-grid">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categoryDocuments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <article class="document-card">
                    <div class="document-card-header">
                        <span class="document-icon-wrap">
                            <i class="fa-solid <?php echo e($document->file_icon); ?> <?php echo e($document->file_icon_color); ?>"></i>
                        </span>

                        <div class="document-content">
                            <h3 class="document-title"><?php echo e($document->name); ?></h3>
                            <div class="document-meta">
                                <span><?php echo e($document->file_size_formatted); ?></span>
                                <span><?php echo e($document->created_at->format('Y/m/d')); ?></span>
                                <span><?php echo e(strtoupper($document->file_type)); ?></span>
                            </div>
                            <span class="document-type-badge">
                                <i class="fa-solid fa-folder-tree"></i>
                                <?php echo e(__('profile.category_' . $category)); ?>

                            </span>
                        </div>
                    </div>

                    <p class="document-description"><?php echo e($document->description ?: 'تم حفظ هذا المستند داخل ملفك الشخصي ويمكنك تحديث بياناته أو استبدال الملف في أي وقت.'); ?></p>

                    <div class="document-actions">
                        <button onclick="editDocument(<?php echo e($document->id); ?>)" class="document-action info" title="<?php echo e(__('profile.edit_info')); ?>">
                            <i class="fa-solid fa-edit"></i>
                        </button>
                        <button onclick="replaceDocument(<?php echo e($document->id); ?>)" class="document-action replace" title="<?php echo e(__('profile.replace_file')); ?>">
                            <i class="fa-solid fa-file-arrow-up"></i>
                        </button>
                        <button onclick="deleteDocument(<?php echo e($document->id); ?>)" class="document-action delete" title="<?php echo e(__('profile.delete')); ?>">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                        <a href="<?php echo e(route('documents.download', $document)); ?>" class="document-action download">
                            <i class="fa-solid fa-download"></i>
                            <?php echo e(__('profile.download')); ?>

                        </a>
                    </div>
                </article>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </section>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    <?php else: ?>
    <div class="documents-empty">
        <div class="documents-empty-icon">
            <i class="fa-solid fa-folder-open"></i>
        </div>
        <h3 class="text-2xl font-black text-slate-900 mb-2"><?php echo e(__('profile.no_documents')); ?></h3>
        <p class="text-slate-600 mb-6 max-w-xl mx-auto leading-8"><?php echo e(__('profile.no_documents_description')); ?></p>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isAdminUser): ?>
            <button onclick="openUploadModal()" class="documents-upload-btn mx-auto">
                <i class="fa-solid fa-upload"></i>
                <?php echo e(__('profile.upload_first_document')); ?>

            </button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>

<!-- Upload Modal -->
<div id="uploadModal" class="documents-modal hidden" style="display: none;">
    <div class="documents-modal-card">
        <div class="documents-modal-header gradient-teal">
            <h3 class="text-xl font-bold text-white"><?php echo e(__('profile.upload_document')); ?></h3>
            <button onclick="closeUploadModal()" class="text-white hover:text-gray-200 transition">
                <i class="fa-solid fa-times text-xl"></i>
            </button>
        </div>

        <form id="uploadForm" class="documents-modal-body space-y-4">
            <?php echo csrf_field(); ?>
            <div class="documents-field">
                <label><?php echo e(__('profile.document_title')); ?> *</label>
                <input type="text" name="title" required>
            </div>

            <div class="documents-field">
                <label><?php echo e(__('profile.category')); ?> *</label>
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

            <div class="documents-field">
                <label><?php echo e(__('profile.description')); ?></label>
                <textarea name="description" rows="3"></textarea>
            </div>

            <div class="documents-field">
                <label><?php echo e(__('profile.file')); ?> * (<?php echo e(__('profile.max_10mb')); ?>)</label>
                <input type="file" name="file" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar">
            </div>

            <div class="documents-form-actions">
                <button type="submit" class="documents-upload-btn">
                    <i class="fa-solid fa-upload mr-2"></i>
                    <?php echo e(__('profile.upload')); ?>

                </button>
                <button type="button" onclick="closeUploadModal()" class="documents-upload-btn secondary">
                    <?php echo e(__('profile.cancel')); ?>

                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="documents-modal hidden" style="display: none;">
    <div class="documents-modal-card">
        <div class="documents-modal-header gradient-blue">
            <h3 class="text-xl font-bold text-white"><?php echo e(__('profile.edit_document')); ?></h3>
            <button onclick="closeEditModal()" class="text-white hover:text-gray-200 transition">
                <i class="fa-solid fa-times text-xl"></i>
            </button>
        </div>

        <form id="editForm" class="documents-modal-body space-y-4">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>
            <input type="hidden" name="document_id" id="editDocumentId">

            <div class="documents-field">
                <label><?php echo e(__('profile.document_title')); ?> *</label>
                <input type="text" name="title" id="editTitle" required>
            </div>

            <div class="documents-field">
                <label><?php echo e(__('profile.category')); ?> *</label>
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

            <div class="documents-field">
                <label><?php echo e(__('profile.description')); ?></label>
                <textarea name="description" id="editDescription" rows="3"></textarea>
            </div>

            <div class="documents-form-actions">
                <button type="submit" class="documents-upload-btn" style="background: linear-gradient(135deg, #2563eb, #1d4ed8); box-shadow: 0 18px 30px rgba(37, 99, 235, 0.16);">
                    <i class="fa-solid fa-save mr-2"></i>
                    <?php echo e(__('profile.save')); ?>

                </button>
                <button type="button" onclick="closeEditModal()" class="documents-upload-btn secondary">
                    <?php echo e(__('profile.cancel')); ?>

                </button>
            </div>
        </form>
    </div>
</div>

<!-- Replace File Modal -->
<div id="replaceModal" class="documents-modal hidden" style="display: none;">
    <div class="documents-modal-card">
        <div class="documents-modal-header gradient-purple">
            <h3 class="text-xl font-bold text-white"><?php echo e(__('profile.replace_file')); ?></h3>
            <button onclick="closeReplaceModal()" class="text-white hover:text-gray-200 transition">
                <i class="fa-solid fa-times text-xl"></i>
            </button>
        </div>

        <form id="replaceForm" class="documents-modal-body space-y-4">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="document_id" id="replaceDocumentId">

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-info-circle text-yellow-600 text-xl mt-1"></i>
                    <div>
                        <h4 class="font-bold text-yellow-800 mb-1"><?php echo e(__('profile.replace_file_warning')); ?></h4>
                        <p class="text-sm text-yellow-700"><?php echo e(__('profile.replace_file_description')); ?></p>
                    </div>
                </div>
            </div>

            <div class="documents-field">
                <label><?php echo e(__('profile.current_file')); ?></label>
                <div class="bg-gray-50 rounded-lg p-3 flex items-center gap-3">
                    <i id="replaceCurrentIcon" class="fa-solid fa-file text-2xl text-gray-400"></i>
                    <div>
                        <p id="replaceCurrentName" class="font-bold text-gray-800"></p>
                        <p id="replaceCurrentSize" class="text-xs text-gray-500"></p>
                    </div>
                </div>
            </div>

            <div class="documents-field">
                <label><?php echo e(__('profile.new_file')); ?> * (<?php echo e(__('profile.max_10mb')); ?>)</label>
                <input type="file" name="file" id="replaceFileInput" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar">
                <p class="text-xs text-gray-500 mt-1"><?php echo e(__('profile.replace_file_note')); ?></p>
            </div>

            <div class="documents-field">
                <label><?php echo e(__('profile.change_notes')); ?></label>
                <textarea name="change_notes" rows="3" placeholder="<?php echo e(__('profile.change_notes_placeholder')); ?>"></textarea>
            </div>

            <div class="documents-form-actions">
                <button type="submit" class="documents-upload-btn" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); box-shadow: 0 18px 30px rgba(124, 58, 237, 0.18);">
                    <i class="fa-solid fa-file-arrow-up mr-2"></i>
                    <?php echo e(__('profile.replace')); ?>

                </button>
                <button type="button" onclick="closeReplaceModal()" class="documents-upload-btn secondary">
                    <?php echo e(__('profile.cancel')); ?>

                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Upload Modal
    function openUploadModal() {
        document.getElementById('uploadModal').style.display = 'flex';
    }

    function closeUploadModal() {
        document.getElementById('uploadModal').style.display = 'none';
        document.getElementById('uploadForm').reset();
    }

    // Upload Form Submit
    document.getElementById('uploadForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i><?php echo e(__("profile.uploading")); ?>';

        try {
            const response = await fetch('<?php echo e(route("documents.store")); ?>', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                showToast(data.message, 'success');
                closeUploadModal();
                setTimeout(() => location.reload(), 1000);
            } else if (data.errors) {
                const errorMessages = Object.values(data.errors).flat().join('\n');
                showToast(errorMessages || '<?php echo e(__("profile.upload_error")); ?>', 'error');
            } else {
                showToast(data.message || '<?php echo e(__("profile.upload_error")); ?>', 'error');
            }
        } catch (error) {
            console.error('Upload error:', error);
            showToast('<?php echo e(__("profile.upload_error")); ?>', 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa-solid fa-upload mr-2"></i><?php echo e(__("profile.upload")); ?>';
        }
    });

    // Edit Document
    async function editDocument(documentId) {
        try {
            // Fetch document details
            const response = await fetch(`/documents/${documentId}`);
            const data = await response.json();

            if (data.success) {
                const doc = data.document;

                // Fill edit form
                document.getElementById('editDocumentId').value = doc.id;
                document.getElementById('editTitle').value = doc.name;
                document.getElementById('editCategory').value = doc.category;
                document.getElementById('editDescription').value = doc.description || '';

                // Open edit modal
                document.getElementById('editModal').style.display = 'flex';
            } else {
                showToast('<?php echo e(__("profile.load_document_error")); ?>', 'error');
            }
        } catch (error) {
            console.error('Edit error:', error);
            showToast('<?php echo e(__("profile.load_document_error")); ?>', 'error');
        }
    }

    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
        document.getElementById('editForm').reset();
    }

    // Edit Form Submit
    document.getElementById('editForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const documentId = document.getElementById('editDocumentId').value;
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i><?php echo e(__("profile.saving")); ?>';

        try {
            const response = await fetch(`/documents/${documentId}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    title: formData.get('title'),
                    category: formData.get('category'),
                    description: formData.get('description')
                })
            });

            const data = await response.json();

            if (data.success) {
                showToast(data.message, 'success');
                closeEditModal();
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast(data.message || '<?php echo e(__("profile.update_error")); ?>', 'error');
            }
        } catch (error) {
            console.error('Update error:', error);
            showToast('<?php echo e(__("profile.update_error")); ?>', 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa-solid fa-save mr-2"></i><?php echo e(__("profile.save")); ?>';
        }
    });

    // Delete Document
    async function deleteDocument(documentId) {
        showConfirm(
            '<?php echo e(__("profile.confirm_delete")); ?>',
            async () => {
                try {
                    const response = await fetch(`/documents/${documentId}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });

                    const data = await response.json();

                    if (data.success) {
                        showToast(data.message, 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showToast(data.message || '<?php echo e(__("profile.delete_error")); ?>', 'error');
                    }
                } catch (error) {
                    showToast('<?php echo e(__("profile.delete_error")); ?>', 'error');
                }
            }, {
                type: 'danger',
                title: '<?php echo e(__("profile.delete")); ?>'
            }
        );
    }

    // Replace Document
    async function replaceDocument(documentId) {
        try {
            // Fetch document details
            const response = await fetch(`/documents/${documentId}`);
            const data = await response.json();

            if (data.success) {
                const doc = data.document;

                // Fill replace form
                document.getElementById('replaceDocumentId').value = doc.id;
                document.getElementById('replaceCurrentName').textContent = doc.file_name;
                document.getElementById('replaceCurrentSize').textContent = doc.file_size;

                // Update icon
                const iconEl = document.getElementById('replaceCurrentIcon');
                iconEl.className = `fa-solid ${getFileIcon(doc.file_type)} text-2xl ${getFileIconColor(doc.file_type)}`;

                // Open replace modal
                document.getElementById('replaceModal').style.display = 'flex';
            } else {
                showToast('<?php echo e(__("profile.load_document_error")); ?>', 'error');
            }
        } catch (error) {
            console.error('Replace error:', error);
            showToast('<?php echo e(__("profile.load_document_error")); ?>', 'error');
        }
    }

    function closeReplaceModal() {
        document.getElementById('replaceModal').style.display = 'none';
        document.getElementById('replaceForm').reset();
    }

    // Replace Form Submit
    document.getElementById('replaceForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const documentId = document.getElementById('replaceDocumentId').value;
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i><?php echo e(__("profile.replacing")); ?>';

        try {
            const response = await fetch(`/documents/${documentId}/replace`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                showToast(data.message, 'success');
                closeReplaceModal();
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast(data.message || '<?php echo e(__("profile.replace_error")); ?>', 'error');
            }
        } catch (error) {
            console.error('Replace error:', error);
            showToast('<?php echo e(__("profile.replace_error")); ?>', 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa-solid fa-file-arrow-up mr-2"></i><?php echo e(__("profile.replace")); ?>';
        }
    });

    // Helper functions for file icons
    function getFileIcon(type) {
        const icons = {
            'pdf': 'fa-file-pdf',
            'doc': 'fa-file-word',
            'docx': 'fa-file-word',
            'xls': 'fa-file-excel',
            'xlsx': 'fa-file-excel',
            'ppt': 'fa-file-powerpoint',
            'pptx': 'fa-file-powerpoint',
            'jpg': 'fa-file-image',
            'jpeg': 'fa-file-image',
            'png': 'fa-file-image',
            'gif': 'fa-file-image',
            'zip': 'fa-file-zipper',
            'rar': 'fa-file-zipper',
            'txt': 'fa-file-lines',
        };
        return icons[type] || 'fa-file';
    }

    function getFileIconColor(type) {
        const colors = {
            'pdf': 'text-red-500',
            'doc': 'text-blue-500',
            'docx': 'text-blue-500',
            'xls': 'text-green-500',
            'xlsx': 'text-green-500',
            'ppt': 'text-orange-500',
            'pptx': 'text-orange-500',
            'jpg': 'text-purple-500',
            'jpeg': 'text-purple-500',
            'png': 'text-purple-500',
            'gif': 'text-purple-500',
            'zip': 'text-yellow-600',
            'rar': 'text-yellow-600',
            'txt': 'text-gray-500',
        };
        return colors[type] || 'text-gray-400';
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/documents/my-documents.blade.php ENDPATH**/ ?>