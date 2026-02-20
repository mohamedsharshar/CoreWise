

<?php $__env->startSection('title', 'التقديم على وظيفة'); ?>
<?php $__env->startSection('page_title', 'التقديم على وظيفة'); ?>

<?php $__env->startSection('content'); ?>
<div class="ats-apply-wrapper">

    
    <div class="ats-ai-banner">
        <div class="ats-ai-banner-glow"></div>
        <div class="ats-ai-banner-content">
            <div class="ats-ai-banner-icon">
                <i class="fa-solid fa-robot"></i>
                <div class="ats-ai-pulse"></div>
            </div>
            <div class="ats-ai-banner-text">
                <h3>تحليل تلقائي بالذكاء الاصطناعي</h3>
                <p>سيتم تحليل سيرتك الذاتية تلقائياً باستخدام الذكاء الاصطناعي المتقدم وتقييمها بناءً على متطلبات الوظيفة. ستحصل على نتيجة فورية مع توصيات مفصلة.</p>
            </div>
        </div>
    </div>

    
    <div class="ats-form-card">
        <div class="ats-form-card-header">
            <div class="ats-form-header-icon">
                <i class="fa-solid fa-file-signature"></i>
            </div>
            <div>
                <h3 class="ats-form-card-title">نموذج التقديم</h3>
                <p class="ats-form-card-subtitle">أكمل البيانات المطلوبة وارفق سيرتك الذاتية</p>
            </div>
        </div>

        <form id="applicationForm" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            
            <div class="ats-form-section">
                <label class="ats-section-label">
                    <i class="fa-solid fa-briefcase"></i>
                    اختر الوظيفة
                    <span class="ats-required">*</span>
                </label>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jobs->count() > 0): ?>
                <div class="ats-jobs-grid">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="ats-job-card" onclick="selectJob(<?php echo e($job->id); ?>, this)">
                        <input type="radio" name="job_id" value="<?php echo e($job->id); ?>" class="hidden" required>
                        <div class="ats-job-card-inner">
                            <div class="ats-job-icon">
                                <i class="fa-solid fa-briefcase"></i>
                            </div>
                            <div class="ats-job-info">
                                <h4 class="ats-job-title"><?php echo e($job->title); ?></h4>
                                <p class="ats-job-desc"><?php echo e($job->description); ?></p>
                            </div>
                            <div class="ats-job-actions">
                                <button type="button" class="ats-job-view-btn" onclick="event.stopPropagation(); showJobDetails(<?php echo e($job->id); ?>, '<?php echo e(addslashes($job->title)); ?>', '<?php echo e(addslashes($job->description)); ?>', '<?php echo e(addslashes($job->requirements ?? '')); ?>')" title="عرض التفاصيل">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                                <div class="ats-job-check">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <?php else: ?>
                <div class="ats-no-jobs">
                    <div class="ats-no-jobs-icon">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <p class="ats-no-jobs-title">لا توجد وظائف متاحة حالياً</p>
                    <p class="ats-no-jobs-sub">يرجى المحاولة لاحقاً</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div class="ats-form-grid">
                <div class="ats-form-section">
                    <label class="ats-section-label">
                        <i class="fa-solid fa-user"></i>
                        الاسم الكامل
                        <span class="ats-required">*</span>
                    </label>
                    <div class="ats-input-wrapper">
                        <input type="text" name="full_name" required value="<?php echo e(auth()->user()->name); ?>"
                            class="ats-form-field" placeholder="أدخل اسمك الكامل">
                        <div class="ats-input-icon"><i class="fa-solid fa-user"></i></div>
                    </div>
                </div>

                <div class="ats-form-section">
                    <label class="ats-section-label">
                        <i class="fa-solid fa-phone"></i>
                        رقم الهاتف
                        <span class="ats-required">*</span>
                    </label>
                    <div class="ats-input-wrapper">
                        <input type="tel" name="phone" required value="<?php echo e(auth()->user()->phone); ?>"
                            class="ats-form-field" placeholder="أدخل رقم الهاتف">
                        <div class="ats-input-icon"><i class="fa-solid fa-phone"></i></div>
                    </div>
                </div>
            </div>

            
            <div class="ats-form-section">
                <label class="ats-section-label">
                    <i class="fa-solid fa-file-pdf"></i>
                    السيرة الذاتية (CV)
                    <span class="ats-required">*</span>
                </label>
                <div class="ats-upload-area" id="uploadArea">
                    <input type="file" name="resume" id="resumeInput" accept=".pdf,.doc,.docx" required class="hidden">
                    <div id="uploadPlaceholder" class="ats-upload-placeholder">
                        <div class="ats-upload-icon-wrap">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                        </div>
                        <p class="ats-upload-title">اضغط لرفع السيرة الذاتية</p>
                        <p class="ats-upload-subtitle">أو اسحب الملف وأفلته هنا</p>
                        <div class="ats-upload-formats">
                            <span class="ats-format-tag">PDF</span>
                            <span class="ats-format-tag">DOC</span>
                            <span class="ats-format-tag">DOCX</span>
                            <span class="ats-upload-size">حد أقصى 5MB</span>
                        </div>
                    </div>
                    <div id="fileInfo" class="hidden ats-file-info">
                        <div class="ats-file-icon-wrap">
                            <i class="fa-solid fa-file-pdf"></i>
                        </div>
                        <div class="ats-file-details">
                            <p class="ats-file-name" id="fileName"></p>
                            <p class="ats-file-size" id="fileSize"></p>
                        </div>
                        <button type="button" onclick="removeFile()" class="ats-file-remove">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            </div>

            
            <button type="submit" id="submitBtn" class="ats-submit-main-btn">
                <span class="ats-submit-text">
                    <i class="fa-solid fa-paper-plane"></i>
                    إرسال الطلب
                </span>
                <span class="ats-submit-glow"></span>
            </button>

        </form>
    </div>

    
    <div class="ats-my-apps-link">
        <a href="<?php echo e(route('employee.ats.my-applications')); ?>" class="ats-view-apps-btn">
            <i class="fa-solid fa-list-check"></i>
            عرض طلباتي السابقة
            <i class="fa-solid fa-arrow-left"></i>
        </a>
    </div>

</div>


<div id="loadingModal" class="ats-loading-modal hidden">
    <div class="ats-loading-backdrop"></div>
    <div class="ats-loading-content">
        <div class="ats-loading-animation">
            <div class="ats-loading-ring"></div>
            <div class="ats-loading-icon">
                <i class="fa-solid fa-robot"></i>
            </div>
        </div>
        <h3 class="ats-loading-title">جاري تحليل سيرتك الذاتية...</h3>
        <p class="ats-loading-text">يرجى الانتظار بينما يقوم الذكاء الاصطناعي بتقييم طلبك</p>
        <div class="ats-loading-dots">
            <span></span><span></span><span></span>
        </div>
    </div>
</div>


<div id="jobDetailsModal" class="ats-job-modal hidden">
    <div class="ats-job-modal-backdrop" onclick="closeJobDetails()"></div>
    <div class="ats-job-modal-content">
        <div class="ats-job-modal-header">
            <div class="ats-job-modal-icon">
                <i class="fa-solid fa-briefcase"></i>
            </div>
            <div class="ats-job-modal-title-area">
                <h3 class="ats-job-modal-title" id="modalJobTitle"></h3>
                <p class="ats-job-modal-subtitle">تفاصيل الوظيفة</p>
            </div>
            <button type="button" class="ats-job-modal-close" onclick="closeJobDetails()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="ats-job-modal-body">
            <div class="ats-job-modal-section">
                <h4 class="ats-job-modal-section-title">
                    <i class="fa-solid fa-align-right"></i>
                    الوصف
                </h4>
                <p class="ats-job-modal-text" id="modalJobDescription"></p>
            </div>
            <div class="ats-job-modal-section">
                <h4 class="ats-job-modal-section-title">
                    <i class="fa-solid fa-list-check"></i>
                    المتطلبات
                </h4>
                <p class="ats-job-modal-text" id="modalJobRequirements"></p>
            </div>
        </div>
        <div class="ats-job-modal-footer">
            <button type="button" class="ats-job-modal-btn ats-job-modal-btn-secondary" onclick="closeJobDetails()">
                <i class="fa-solid fa-xmark"></i>
                إغلاق
            </button>
            <button type="button" class="ats-job-modal-btn ats-job-modal-btn-primary" onclick="selectJobFromModal()">
                <i class="fa-solid fa-check"></i>
                اختيار هذه الوظيفة
            </button>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* ===== Apply Page Layout ===== */
    .ats-apply-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
        max-width: 800px;
        margin: 0 auto;
    }

    /* ===== AI Banner ===== */
    .ats-ai-banner {
        background: linear-gradient(135deg, #00838f, #00695c, #004d40);
        border-radius: 20px;
        padding: 1.75rem 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(0, 131, 143, 0.25);
    }

    .ats-ai-banner-glow {
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .ats-ai-banner-content {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        position: relative;
        z-index: 1;
    }

    .ats-ai-banner-icon {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        color: #ffffff;
        flex-shrink: 0;
        position: relative;
    }

    .ats-ai-pulse {
        position: absolute;
        inset: -3px;
        border-radius: 18px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        animation: atsPulse 2s ease-in-out infinite;
    }

    @keyframes atsPulse {

        0%,
        100% {
            opacity: 0;
            transform: scale(1);
        }

        50% {
            opacity: 1;
            transform: scale(1.08);
        }
    }

    .ats-ai-banner-text h3 {
        font-size: 1.15rem;
        font-weight: 800;
        color: #ffffff;
        margin: 0 0 6px;
    }

    .ats-ai-banner-text p {
        font-size: 0.82rem;
        color: rgba(255, 255, 255, 0.8);
        margin: 0;
        line-height: 1.6;
    }

    /* ===== Form Card ===== */
    .ats-form-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ecef;
        overflow: hidden;
    }

    .ats-form-card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 1.5rem 2rem;
        border-bottom: 1px solid #f1f5f9;
        background: linear-gradient(135deg, #f8fafb, #ffffff);
    }

    .ats-form-header-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: linear-gradient(135deg, #e0f7fa, #b2ebf2);
        color: #00838f;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .ats-form-card-title {
        font-size: 1.15rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0 0 3px;
    }

    .ats-form-card-subtitle {
        font-size: 0.78rem;
        color: #6b7280;
        margin: 0;
    }

    .ats-form-card form {
        padding: 2rem;
    }

    /* ===== Form Sections ===== */
    .ats-form-section {
        margin-bottom: 1.5rem;
    }

    .ats-section-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.88rem;
        font-weight: 700;
        color: #374151;
        margin-bottom: 10px;
    }

    .ats-section-label i {
        color: #00838f;
        font-size: 0.85rem;
    }

    .ats-required {
        color: #ef4444;
        font-weight: 800;
    }

    .ats-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
    }

    .ats-input-wrapper {
        position: relative;
    }

    .ats-form-field {
        width: 100%;
        background: #ffffff;
        border: 1.5px solid #d1d5db;
        color: #374151;
        font-size: 0.88rem;
        border-radius: 12px;
        padding: 12px 16px;
        padding-right: 44px;
        transition: all 0.25s ease;
        font-weight: 500;
        font-family: 'Almarai', sans-serif;
    }

    .ats-form-field:focus {
        border-color: #00838f;
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.1);
        outline: none;
    }

    .ats-input-icon {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 0.85rem;
        pointer-events: none;
    }

    [dir="ltr"] .ats-form-field {
        padding-right: 16px;
        padding-left: 44px;
    }

    [dir="ltr"] .ats-input-icon {
        right: auto;
        left: 14px;
    }

    /* ===== Job Cards ===== */
    .ats-jobs-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .ats-job-card {
        border: 2px solid #e8ecef;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .ats-job-card:hover {
        border-color: #00838f;
        box-shadow: 0 4px 16px rgba(0, 131, 143, 0.12);
        transform: translateY(-2px);
    }

    .ats-job-card.selected {
        border-color: #00838f;
        background: linear-gradient(135deg, #f0fdfa, #e0f7fa);
        box-shadow: 0 4px 16px rgba(0, 131, 143, 0.15);
    }

    .ats-job-card-inner {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
    }

    .ats-job-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: linear-gradient(135deg, #f0fdfa, #ccfbf1);
        color: #0d9488;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        flex-shrink: 0;
    }

    .ats-job-card.selected .ats-job-icon {
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
    }

    .ats-job-info {
        flex: 1;
        min-width: 0;
    }

    .ats-job-title {
        font-size: 0.88rem;
        font-weight: 700;
        color: #1a202c;
        margin: 0 0 4px;
    }

    .ats-job-desc {
        font-size: 0.75rem;
        color: #6b7280;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.5;
    }

    .ats-job-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .ats-job-view-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: none;
        background: #f3f4f6;
        color: #6b7280;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.85rem;
    }

    .ats-job-view-btn:hover {
        background: #00838f;
        color: #ffffff;
        transform: scale(1.05);
    }

    .ats-job-check {
        color: #d1d5db;
        font-size: 1.1rem;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }

    .ats-job-card.selected .ats-job-check {
        color: #00838f;
        transform: scale(1.1);
    }

    /* ===== No Jobs ===== */
    .ats-no-jobs {
        text-align: center;
        padding: 3rem 2rem;
        background: linear-gradient(135deg, #f8fafb, #f0f5f4);
        border-radius: 14px;
        border: 1px solid #e0e7e6;
    }

    .ats-no-jobs-icon {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f0fdfa, #ccfbf1);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
    }

    .ats-no-jobs-icon i {
        font-size: 1.5rem;
        color: #99f6e4;
    }

    .ats-no-jobs-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #6b7280;
        margin: 0 0 4px;
    }

    .ats-no-jobs-sub {
        font-size: 0.78rem;
        color: #9ca3af;
        margin: 0;
    }

    /* ===== Upload Area ===== */
    .ats-upload-area {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        transition: all 0.3s ease;
        cursor: pointer;
        overflow: hidden;
    }

    .ats-upload-area:hover {
        border-color: #00838f;
        background: linear-gradient(135deg, #f0fdfa, #e0f7fa);
    }

    .ats-upload-area.dragover {
        border-color: #00838f;
        background: linear-gradient(135deg, #f0fdfa, #e0f7fa);
        border-style: solid;
    }

    .ats-upload-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 2.5rem 2rem;
        text-align: center;
    }

    .ats-upload-icon-wrap {
        width: 72px;
        height: 72px;
        border-radius: 20px;
        background: linear-gradient(135deg, #e0f7fa, #b2ebf2);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
    }

    .ats-upload-icon-wrap i {
        font-size: 2rem;
        color: #00838f;
    }

    .ats-upload-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #374151;
        margin: 0 0 4px;
    }

    .ats-upload-subtitle {
        font-size: 0.8rem;
        color: #9ca3af;
        margin: 0 0 12px;
    }

    .ats-upload-formats {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .ats-format-tag {
        padding: 3px 10px;
        background: #ffffff;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 0.68rem;
        font-weight: 700;
        color: #6b7280;
    }

    .ats-upload-size {
        font-size: 0.68rem;
        color: #9ca3af;
        font-weight: 500;
        margin-right: 4px;
    }

    /* ===== File Info ===== */
    .ats-file-info {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 1.25rem 1.5rem;
        background: linear-gradient(135deg, #f0fdfa, #e0f7fa);
    }

    .ats-file-icon-wrap {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #00838f, #00695c);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ats-file-icon-wrap i {
        font-size: 1.3rem;
        color: #ffffff;
    }

    .ats-file-details {
        flex: 1;
    }

    .ats-file-name {
        font-size: 0.88rem;
        font-weight: 700;
        color: #1a202c;
        margin: 0 0 2px;
    }

    .ats-file-size {
        font-size: 0.75rem;
        color: #6b7280;
        margin: 0;
        font-family: 'Inter', sans-serif;
    }

    .ats-file-remove {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        border: none;
        background: #fee2e2;
        color: #ef4444;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .ats-file-remove:hover {
        background: #fecaca;
        transform: scale(1.05);
    }

    /* ===== Submit Button ===== */
    .ats-submit-main-btn {
        width: 100%;
        padding: 16px 24px;
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
        border: none;
        border-radius: 14px;
        font-weight: 800;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 16px rgba(0, 131, 143, 0.3);
        position: relative;
        overflow: hidden;
        margin-top: 0.5rem;
    }

    .ats-submit-main-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(0, 131, 143, 0.4);
    }

    .ats-submit-main-btn:active {
        transform: translateY(0);
    }

    .ats-submit-text {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .ats-submit-glow {
        position: absolute;
        top: 0;
        left: -100%;
        width: 200%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        animation: atsGlow 3s infinite;
    }

    @keyframes atsGlow {
        0% {
            transform: translateX(-50%);
        }

        100% {
            transform: translateX(50%);
        }
    }

    /* ===== My Applications Link ===== */
    .ats-my-apps-link {
        text-align: center;
    }

    .ats-view-apps-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: #00838f;
        text-decoration: none;
        font-size: 0.88rem;
        font-weight: 700;
        padding: 12px 24px;
        border-radius: 12px;
        transition: all 0.25s ease;
        border: 1.5px solid transparent;
    }

    .ats-view-apps-btn:hover {
        background: #f0fdfa;
        border-color: #b2ebf2;
        color: #00695c;
    }

    /* ===== Loading Modal ===== */
    .ats-loading-modal {
        position: fixed;
        inset: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .ats-loading-modal.hidden {
        display: none;
    }

    .ats-loading-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(8px);
    }

    .ats-loading-content {
        position: relative;
        background: #ffffff;
        border-radius: 24px;
        padding: 3rem 2.5rem;
        text-align: center;
        max-width: 420px;
        width: 100%;
        margin: 1rem;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.2);
        animation: atsModalSlideIn 0.3s ease-out;
    }

    @keyframes atsModalSlideIn {
        from {
            opacity: 0;
            transform: translateY(20px) scale(0.97);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .ats-loading-animation {
        position: relative;
        width: 80px;
        height: 80px;
        margin: 0 auto 1.5rem;
    }

    .ats-loading-ring {
        position: absolute;
        inset: 0;
        border: 3px solid #e0f7fa;
        border-top-color: #00838f;
        border-radius: 50%;
        animation: atsSpin 1s linear infinite;
    }

    @keyframes atsSpin {
        to {
            transform: rotate(360deg);
        }
    }

    .ats-loading-icon {
        position: absolute;
        inset: 12px;
        background: linear-gradient(135deg, #f0fdfa, #e0f7fa);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: #00838f;
    }

    .ats-loading-title {
        font-size: 1.15rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0 0 8px;
    }

    .ats-loading-text {
        font-size: 0.82rem;
        color: #6b7280;
        margin: 0 0 16px;
    }

    .ats-loading-dots {
        display: flex;
        justify-content: center;
        gap: 6px;
    }

    .ats-loading-dots span {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #00838f;
        animation: atsDots 1.4s infinite ease-in-out both;
    }

    .ats-loading-dots span:nth-child(1) {
        animation-delay: -0.32s;
    }

    .ats-loading-dots span:nth-child(2) {
        animation-delay: -0.16s;
    }

    @keyframes atsDots {

        0%,
        80%,
        100% {
            transform: scale(0.4);
            opacity: 0.4;
        }

        40% {
            transform: scale(1);
            opacity: 1;
        }
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
        .ats-form-grid {
            grid-template-columns: 1fr;
        }

        .ats-jobs-grid {
            grid-template-columns: 1fr;
        }

        .ats-ai-banner-content {
            flex-direction: column;
            text-align: center;
            align-items: center;
        }
    }

    /* ===== Job Details Modal ===== */
    .ats-job-modal {
        position: fixed;
        inset: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .ats-job-modal.hidden {
        display: none;
    }

    .ats-job-modal-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(8px);
    }

    .ats-job-modal-content {
        position: relative;
        background: #ffffff;
        border-radius: 24px;
        max-width: 600px;
        width: 100%;
        max-height: 90vh;
        overflow: hidden;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.2);
        animation: atsModalSlideIn 0.3s ease-out;
        display: flex;
        flex-direction: column;
    }

    .ats-job-modal-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 1.75rem 2rem;
        border-bottom: 1px solid #f1f5f9;
        background: linear-gradient(135deg, #f8fafb, #ffffff);
        flex-shrink: 0;
    }

    .ats-job-modal-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: linear-gradient(135deg, #e0f7fa, #b2ebf2);
        color: #00838f;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .ats-job-modal-title-area {
        flex: 1;
        min-width: 0;
    }

    .ats-job-modal-title {
        font-size: 1.15rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0 0 3px;
    }

    .ats-job-modal-subtitle {
        font-size: 0.78rem;
        color: #6b7280;
        margin: 0;
    }

    .ats-job-modal-close {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        border: none;
        background: #f3f4f6;
        color: #6b7280;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .ats-job-modal-close:hover {
        background: #fee2e2;
        color: #ef4444;
        transform: scale(1.05);
    }

    .ats-job-modal-body {
        padding: 2rem;
        overflow-y: auto;
        flex: 1;
    }

    .ats-job-modal-section {
        margin-bottom: 1.5rem;
    }

    .ats-job-modal-section:last-child {
        margin-bottom: 0;
    }

    .ats-job-modal-section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.95rem;
        font-weight: 700;
        color: #374151;
        margin: 0 0 10px;
    }

    .ats-job-modal-section-title i {
        color: #00838f;
        font-size: 0.9rem;
    }

    .ats-job-modal-text {
        font-size: 0.88rem;
        color: #6b7280;
        line-height: 1.7;
        margin: 0;
        white-space: pre-wrap;
    }

    .ats-job-modal-footer {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 1.5rem 2rem;
        border-top: 1px solid #f1f5f9;
        background: #f8fafb;
        flex-shrink: 0;
    }

    .ats-job-modal-btn {
        flex: 1;
        padding: 12px 20px;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .ats-job-modal-btn-secondary {
        background: #ffffff;
        color: #6b7280;
        border: 1.5px solid #d1d5db;
    }

    .ats-job-modal-btn-secondary:hover {
        background: #f9fafb;
        border-color: #9ca3af;
        color: #374151;
    }

    .ats-job-modal-btn-primary {
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(0, 131, 143, 0.25);
    }

    .ats-job-modal-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 131, 143, 0.35);
    }

    @media (max-width: 640px) {
        .ats-job-modal-footer {
            flex-direction: column;
        }

        .ats-job-modal-btn {
            width: 100%;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    let currentJobId = null;

    // Job Selection
    function selectJob(jobId, element) {
        currentJobId = jobId;
        document.querySelectorAll('.ats-job-card').forEach(card => card.classList.remove('selected'));
        element.classList.add('selected');
        element.querySelector('input[type="radio"]').checked = true;
    }

    // Show Job Details Modal
    function showJobDetails(jobId, title, description, requirements) {
        currentJobId = jobId;
        document.getElementById('modalJobTitle').textContent = title;
        document.getElementById('modalJobDescription').textContent = description || 'لا يوجد وصف متاح';
        document.getElementById('modalJobRequirements').textContent = requirements || 'لا توجد متطلبات محددة';
        document.getElementById('jobDetailsModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    // Close Job Details Modal
    function closeJobDetails() {
        document.getElementById('jobDetailsModal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    // Select Job from Modal
    function selectJobFromModal() {
        if (currentJobId) {
            const jobCard = document.querySelector(`.ats-job-card input[value="${currentJobId}"]`).closest('.ats-job-card');
            selectJob(currentJobId, jobCard);
            closeJobDetails();
        }
    }

    // Upload Area
    const uploadArea = document.getElementById('uploadArea');
    const resumeInput = document.getElementById('resumeInput');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const fileInfo = document.getElementById('fileInfo');

    uploadArea.addEventListener('click', () => resumeInput.click());

    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');

        const files = e.dataTransfer.files;
        if (files.length > 0) {
            resumeInput.files = files;
            displayFileInfo(files[0]);
        }
    });

    resumeInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            displayFileInfo(e.target.files[0]);
        }
    });

    function displayFileInfo(file) {
        uploadPlaceholder.classList.add('hidden');
        fileInfo.classList.remove('hidden');
        document.getElementById('fileName').textContent = file.name;
        document.getElementById('fileSize').textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
    }

    function removeFile() {
        resumeInput.value = '';
        uploadPlaceholder.classList.remove('hidden');
        fileInfo.classList.add('hidden');
    }

    // Form Submission
    document.getElementById('applicationForm').addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(e.target);
        const submitBtn = document.getElementById('submitBtn');
        const loadingModal = document.getElementById('loadingModal');

        submitBtn.disabled = true;
        loadingModal.classList.remove('hidden');

        try {
            const response = await fetch('<?php echo e(route("employee.ats.submit")); ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            const data = await response.json();

            if (data.success) {
                loadingModal.classList.add('hidden');
                // Show success message and redirect
                alert('تم إرسال طلبك بنجاح! سيتم تحليله تلقائياً.');
                window.location.href = '<?php echo e(route("employee.ats.my-applications")); ?>';
            } else {
                loadingModal.classList.add('hidden');
                alert(data.message || 'حدث خطأ في إرسال الطلب');
                submitBtn.disabled = false;
            }
        } catch (error) {
            console.error('Error:', error);
            loadingModal.classList.add('hidden');
            alert('حدث خطأ في إرسال الطلب');
            submitBtn.disabled = false;
        }
    });

    // Close modal on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeJobDetails();
        }
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/employee/ats/apply.blade.php ENDPATH**/ ?>