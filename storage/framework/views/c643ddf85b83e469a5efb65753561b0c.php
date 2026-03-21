

<?php $__env->startSection('title', 'تفاصيل المتقدم'); ?>
<?php $__env->startSection('page_title', 'تفاصيل المتقدم'); ?>

<?php $__env->startSection('content'); ?>
<div class="ats-show-wrapper">

    
    <div class="ats-back-nav">
        <a href="<?php echo e(route('hr.ats.index')); ?>" class="ats-back-link">
            <i class="fa-solid fa-arrow-right"></i>
            <span>العودة لقائمة المتقدمين</span>
        </a>
    </div>

    
    <div class="ats-profile-card">
        <div class="ats-profile-header">
            <div class="ats-profile-info">
                <div class="ats-profile-avatar">
                    <?php echo e(strtoupper(mb_substr($applicant->name, 0, 2))); ?>

                </div>
                <div class="ats-profile-details">
                    <h2 class="ats-profile-name"><?php echo e($applicant->name); ?></h2>
                    <p class="ats-profile-position">
                        <i class="fa-solid fa-briefcase"></i>
                        <?php echo e($applicant->position); ?>

                    </p>
                </div>
            </div>
            <div class="ats-profile-status">
                <span class="ats-status-badge ats-status-<?php echo e($applicant->status); ?>">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch($applicant->status):
                    case ('new'): ?>
                    <i class="fa-solid fa-circle-dot"></i> جديد
                    <?php break; ?>
                    <?php case ('reviewing'): ?>
                    <i class="fa-solid fa-eye"></i> قيد المراجعة
                    <?php break; ?>
                    <?php case ('shortlisted'): ?>
                    <i class="fa-solid fa-star"></i> القائمة المختصرة
                    <?php break; ?>
                    <?php case ('interview'): ?>
                    <i class="fa-solid fa-calendar"></i> مقابلة
                    <?php break; ?>
                    <?php case ('rejected'): ?>
                    <i class="fa-solid fa-times"></i> مرفوض
                    <?php break; ?>
                    <?php case ('hired'): ?>
                    <i class="fa-solid fa-check-circle"></i> تم التوظيف
                    <?php break; ?>
                    <?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </span>
            </div>
        </div>

        <div class="ats-profile-actions">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicant->resume_path): ?>
            <a href="<?php echo e(route('hr.ats.resume', $applicant->id)); ?>" class="ats-btn ats-btn-primary">
                <i class="fa-solid fa-download"></i>
                تحميل السيرة الذاتية
            </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <button onclick="sendToAnalysis()" class="ats-btn ats-btn-purple">
                <i class="fa-solid fa-robot"></i>
                تحليل بالـ ATS
            </button>
            <button onclick="updateStatus()" class="ats-btn ats-btn-accent">
                <i class="fa-solid fa-pen-to-square"></i>
                تحديث الحالة
            </button>
        </div>
    </div>

    
    <div class="ats-show-grid">

        
        <div class="ats-detail-card">
            <div class="ats-detail-header">
                <div class="ats-detail-header-icon ats-header-icon-contact">
                    <i class="fa-solid fa-address-book"></i>
                </div>
                <h3 class="ats-detail-title">معلومات الاتصال</h3>
            </div>
            <div class="ats-detail-body">
                <div class="ats-info-item">
                    <div class="ats-info-icon"><i class="fa-regular fa-envelope"></i></div>
                    <div class="ats-info-content">
                        <span class="ats-info-label">البريد الإلكتروني</span>
                        <a href="mailto:<?php echo e($applicant->email); ?>" class="ats-info-value ats-info-link">
                            <?php echo e($applicant->email); ?>

                        </a>
                    </div>
                </div>
                <div class="ats-info-item">
                    <div class="ats-info-icon"><i class="fa-solid fa-phone"></i></div>
                    <div class="ats-info-content">
                        <span class="ats-info-label">الهاتف</span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicant->phone): ?>
                        <a href="tel:<?php echo e($applicant->phone); ?>" class="ats-info-value ats-info-link num-font">
                            <?php echo e($applicant->phone); ?>

                        </a>
                        <?php else: ?>
                        <span class="ats-info-value ats-info-na">غير متوفر</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="ats-detail-card">
            <div class="ats-detail-header">
                <div class="ats-detail-header-icon ats-header-icon-app">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
                <h3 class="ats-detail-title">معلومات التقديم</h3>
            </div>
            <div class="ats-detail-body">
                <div class="ats-info-item">
                    <div class="ats-info-icon"><i class="fa-solid fa-briefcase"></i></div>
                    <div class="ats-info-content">
                        <span class="ats-info-label">الوظيفة المتقدم لها</span>
                        <span class="ats-info-value ats-info-bold"><?php echo e($applicant->position); ?></span>
                    </div>
                </div>
                <div class="ats-info-item">
                    <div class="ats-info-icon"><i class="fa-regular fa-calendar"></i></div>
                    <div class="ats-info-content">
                        <span class="ats-info-label">تاريخ التقديم</span>
                        <span class="ats-info-value num-font">
                            <?php echo e($applicant->applied_at ? $applicant->applied_at->format('d/m/Y h:i A') : '-'); ?>

                        </span>
                    </div>
                </div>
                <div class="ats-info-item">
                    <div class="ats-info-icon"><i class="fa-solid fa-link"></i></div>
                    <div class="ats-info-content">
                        <span class="ats-info-label">المصدر</span>
                        <span class="ats-source-tag"><?php echo e($applicant->source); ?></span>
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicant->reviewed_at): ?>
                <div class="ats-info-item">
                    <div class="ats-info-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                    <div class="ats-info-content">
                        <span class="ats-info-label">تاريخ المراجعة</span>
                        <span class="ats-info-value num-font">
                            <?php echo e($applicant->reviewed_at->format('d/m/Y h:i A')); ?>

                        </span>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicant->reviewer): ?>
                <div class="ats-info-item">
                    <div class="ats-info-icon"><i class="fa-solid fa-user-check"></i></div>
                    <div class="ats-info-content">
                        <span class="ats-info-label">تمت المراجعة بواسطة</span>
                        <span class="ats-info-value"><?php echo e($applicant->reviewer->name); ?></span>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicant->ai_score > 0): ?>
    <div class="ats-detail-card ats-ai-card">
        <div class="ats-detail-header">
            <div class="ats-detail-header-icon ats-header-icon-ai">
                <i class="fa-solid fa-robot"></i>
            </div>
            <h3 class="ats-detail-title">تحليل الذكاء الاصطناعي</h3>
        </div>
        <div class="ats-detail-body">
            
            <div class="ats-ai-metrics">
                <div class="ats-ai-metric-card ats-metric-score">
                    <div class="ats-metric-ring <?php echo e($applicant->ai_score >= 80 ? 'ats-ring-high' : ($applicant->ai_score >= 60 ? 'ats-ring-mid' : 'ats-ring-low')); ?>">
                        <span class="ats-metric-number num-font"><?php echo e($applicant->ai_score); ?></span>
                    </div>
                    <p class="ats-metric-label">التقييم العام</p>
                    <p class="ats-metric-sub">من 100</p>
                </div>

                <div class="ats-ai-metric-card ats-metric-match">
                    <div class="ats-metric-ring ats-ring-match">
                        <span class="ats-metric-number num-font"><?php echo e($applicant->match_percentage); ?>%</span>
                    </div>
                    <p class="ats-metric-label">نسبة التطابق</p>
                    <div class="ats-match-bar-lg">
                        <div class="ats-match-fill-lg" style="width: <?php echo e($applicant->match_percentage); ?>%"></div>
                    </div>
                </div>

                <div class="ats-ai-metric-card ats-metric-exp">
                    <div class="ats-metric-ring ats-ring-exp">
                        <span class="ats-metric-number num-font"><?php echo e($applicant->experience_years); ?></span>
                    </div>
                    <p class="ats-metric-label">سنوات الخبرة</p>
                    <p class="ats-metric-sub">سنة</p>
                </div>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicant->skills && count($applicant->skills) > 0): ?>
            <div class="ats-skills-section">
                <h4 class="ats-skills-title">
                    <i class="fa-solid fa-tools"></i>
                    المهارات المكتشفة
                </h4>
                <div class="ats-skills-grid">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $applicant->skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <span class="ats-skill-tag"><?php echo e($skill); ?></span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicant->education): ?>
            <div class="ats-education-section">
                <div class="ats-info-item">
                    <div class="ats-info-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                    <div class="ats-info-content">
                        <span class="ats-info-label">المؤهل التعليمي</span>
                        <span class="ats-info-value ats-info-bold"><?php echo e($applicant->education); ?></span>
                    </div>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicant->ai_analysis): ?>
            <div class="ats-analysis-box">
                <div class="ats-analysis-header">
                    <i class="fa-solid fa-chart-bar"></i>
                    <span>تفاصيل التحليل</span>
                </div>
                <pre class="ats-analysis-content"><?php echo e(json_encode($applicant->ai_analysis, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); ?></pre>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicant->cover_letter): ?>
    <div class="ats-detail-card">
        <div class="ats-detail-header">
            <div class="ats-detail-header-icon ats-header-icon-letter">
                <i class="fa-solid fa-envelope-open-text"></i>
            </div>
            <h3 class="ats-detail-title">رسالة التغطية</h3>
        </div>
        <div class="ats-detail-body">
            <div class="ats-text-content">
                <?php echo e($applicant->cover_letter); ?>

            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicant->notes): ?>
    <div class="ats-detail-card">
        <div class="ats-detail-header">
            <div class="ats-detail-header-icon ats-header-icon-notes">
                <i class="fa-solid fa-sticky-note"></i>
            </div>
            <h3 class="ats-detail-title">ملاحظات</h3>
        </div>
        <div class="ats-detail-body">
            <div class="ats-text-content">
                <?php echo e($applicant->notes); ?>

            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

</div>


<div id="statusModal" class="ats-modal hidden">
    <div class="ats-modal-backdrop" onclick="closeModal()"></div>
    <div class="ats-modal-content">
        <div class="ats-modal-header">
            <h3>تحديث حالة المتقدم</h3>
            <button onclick="closeModal()" class="ats-modal-close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="statusForm" class="ats-modal-body">
            <div class="ats-form-group">
                <label class="ats-form-label">الحالة</label>
                <select id="newStatus" class="ats-form-input">
                    <option value="new" <?php echo e($applicant->status == 'new' ? 'selected' : ''); ?>>جديد</option>
                    <option value="reviewing" <?php echo e($applicant->status == 'reviewing' ? 'selected' : ''); ?>>قيد المراجعة</option>
                    <option value="shortlisted" <?php echo e($applicant->status == 'shortlisted' ? 'selected' : ''); ?>>القائمة المختصرة</option>
                    <option value="interview" <?php echo e($applicant->status == 'interview' ? 'selected' : ''); ?>>مقابلة</option>
                    <option value="rejected" <?php echo e($applicant->status == 'rejected' ? 'selected' : ''); ?>>مرفوض</option>
                    <option value="hired" <?php echo e($applicant->status == 'hired' ? 'selected' : ''); ?>>تم التوظيف</option>
                </select>
            </div>
            <div class="ats-form-group">
                <label class="ats-form-label">ملاحظات</label>
                <textarea id="notes" rows="3" class="ats-form-input ats-form-textarea"><?php echo e($applicant->notes); ?></textarea>
            </div>
            <div class="ats-modal-footer">
                <button type="submit" class="ats-submit-btn">
                    <i class="fa-solid fa-save"></i>
                    حفظ
                </button>
                <button type="button" onclick="closeModal()" class="ats-cancel-btn">
                    إلغاء
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* ===== Show Page Layout ===== */
    .ats-show-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
        max-width: 960px;
        margin: 0 auto;
    }

    /* ===== Back Navigation ===== */
    .ats-back-nav {
        margin-bottom: 0.25rem;
    }

    .ats-back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #6b7280;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 10px;
        transition: all 0.25s ease;
    }

    .ats-back-link:hover {
        background: #f0fdfa;
        color: #00838f;
    }

    /* ===== Profile Card ===== */
    .ats-profile-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ecef;
        position: relative;
        overflow: hidden;
    }

    .ats-profile-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        left: 0;
        height: 4px;
        background: linear-gradient(90deg, #00838f, #00695c, #43a393);
    }

    .ats-profile-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .ats-profile-info {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .ats-profile-avatar {
        width: 64px;
        height: 64px;
        border-radius: 18px;
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.4rem;
        flex-shrink: 0;
        box-shadow: 0 4px 14px rgba(0, 131, 143, 0.3);
    }

    .ats-profile-name {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0 0 4px;
    }

    .ats-profile-position {
        font-size: 0.88rem;
        color: #6b7280;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .ats-profile-position i {
        color: #00838f;
        font-size: 0.8rem;
    }

    .ats-profile-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .ats-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 22px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        border: none;
        white-space: nowrap;
    }

    .ats-btn-primary {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(59, 130, 246, 0.3);
    }

    .ats-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
        color: #ffffff;
    }

    .ats-btn-accent {
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(0, 131, 143, 0.3);
    }

    .ats-btn-accent:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 131, 143, 0.4);
        color: #ffffff;
    }

    .ats-btn-purple {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(139, 92, 246, 0.3);
    }

    .ats-btn-purple:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(139, 92, 246, 0.4);
        color: #ffffff;
    }

    /* ===== Status Badges ===== */
    .ats-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .ats-status-new {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
        border: 1px solid #93c5fd;
    }

    .ats-status-reviewing {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
        border: 1px solid #fcd34d;
    }

    .ats-status-shortlisted {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
        border: 1px solid #6ee7b7;
    }

    .ats-status-interview {
        background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
        color: #3730a3;
        border: 1px solid #a5b4fc;
    }

    .ats-status-rejected {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    .ats-status-hired {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
        border: 1px solid #6ee7b7;
    }

    /* ===== Content Grid ===== */
    .ats-show-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
    }

    /* ===== Detail Card ===== */
    .ats-detail-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ecef;
        overflow: hidden;
    }

    .ats-detail-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 1.25rem 1.75rem;
        border-bottom: 1px solid #f1f5f9;
        background: linear-gradient(135deg, #f8fafb, #ffffff);
    }

    .ats-detail-header-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .ats-header-icon-contact {
        background: linear-gradient(135deg, #e0f7fa, #b2ebf2);
        color: #00838f;
    }

    .ats-header-icon-app {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #2563eb;
    }

    .ats-header-icon-ai {
        background: linear-gradient(135deg, #ede9fe, #ddd6fe);
        color: #7c3aed;
    }

    .ats-header-icon-letter {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #059669;
    }

    .ats-header-icon-notes {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #d97706;
    }

    .ats-detail-title {
        font-size: 1rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0;
    }

    .ats-detail-body {
        padding: 1.5rem 1.75rem;
    }

    /* ===== Info Items ===== */
    .ats-info-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .ats-info-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .ats-info-item:first-child {
        padding-top: 0;
    }

    .ats-info-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6b7280;
        font-size: 0.8rem;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .ats-info-content {
        flex: 1;
    }

    .ats-info-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 600;
        color: #9ca3af;
        margin-bottom: 3px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .ats-info-value {
        font-size: 0.88rem;
        font-weight: 600;
        color: #1a202c;
    }

    .ats-info-bold {
        font-weight: 700;
    }

    .ats-info-link {
        color: #00838f;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .ats-info-link:hover {
        color: #00695c;
    }

    .ats-info-na {
        color: #d1d5db;
        font-weight: 500;
    }

    .ats-source-tag {
        display: inline-flex;
        padding: 3px 12px;
        background: linear-gradient(135deg, #ede9fe, #ddd6fe);
        color: #7c3aed;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 700;
        border: 1px solid #c4b5fd;
    }

    /* ===== AI Card ===== */
    .ats-ai-card .ats-detail-header {
        background: linear-gradient(135deg, #faf5ff, #f3e8ff);
    }

    .ats-ai-metrics {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .ats-ai-metric-card {
        text-align: center;
        padding: 1.5rem 1rem;
        border-radius: 16px;
        border: 1px solid #f1f5f9;
    }

    .ats-metric-score {
        background: linear-gradient(135deg, #faf5ff, #f3e8ff);
    }

    .ats-metric-match {
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
    }

    .ats-metric-exp {
        background: linear-gradient(135deg, #ecfdf5, #d1fae5);
    }

    .ats-metric-ring {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        border: 3px solid;
    }

    .ats-ring-high {
        border-color: #10b981;
        background: rgba(16, 185, 129, 0.1);
    }

    .ats-ring-mid {
        border-color: #f59e0b;
        background: rgba(245, 158, 11, 0.1);
    }

    .ats-ring-low {
        border-color: #ef4444;
        background: rgba(239, 68, 68, 0.1);
    }

    .ats-ring-match {
        border-color: #3b82f6;
        background: rgba(59, 130, 246, 0.1);
    }

    .ats-ring-exp {
        border-color: #10b981;
        background: rgba(16, 185, 129, 0.1);
    }

    .ats-metric-number {
        font-size: 1.6rem;
        font-weight: 800;
        color: #1a202c;
    }

    .ats-metric-label {
        font-size: 0.8rem;
        font-weight: 700;
        color: #374151;
        margin: 0 0 4px;
    }

    .ats-metric-sub {
        font-size: 0.7rem;
        color: #9ca3af;
        margin: 0;
    }

    .ats-match-bar-lg {
        width: 100%;
        height: 6px;
        background: #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 8px;
    }

    .ats-match-fill-lg {
        height: 100%;
        border-radius: 10px;
        background: linear-gradient(90deg, #3b82f6, #2563eb);
        transition: width 0.6s ease;
    }

    /* ===== Skills ===== */
    .ats-skills-section {
        margin-bottom: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid #f1f5f9;
    }

    .ats-skills-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #374151;
        margin: 0 0 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ats-skills-title i {
        color: #00838f;
    }

    .ats-skills-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .ats-skill-tag {
        padding: 5px 14px;
        background: linear-gradient(135deg, #f0fdfa, #ccfbf1);
        color: #0d9488;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        border: 1px solid #99f6e4;
        transition: all 0.2s ease;
    }

    .ats-skill-tag:hover {
        background: linear-gradient(135deg, #ccfbf1, #99f6e4);
        transform: translateY(-1px);
    }

    /* ===== Education ===== */
    .ats-education-section {
        padding-top: 1rem;
        border-top: 1px solid #f1f5f9;
    }

    /* ===== Analysis Box ===== */
    .ats-analysis-box {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #f1f5f9;
    }

    .ats-analysis-header {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.8rem;
        font-weight: 700;
        color: #6b7280;
        margin-bottom: 10px;
    }

    .ats-analysis-content {
        background: linear-gradient(135deg, #f8fafb, #f0f5f4);
        border-radius: 12px;
        padding: 16px;
        font-size: 0.75rem;
        color: #374151;
        font-family: 'Inter', monospace;
        white-space: pre-wrap;
        word-break: break-word;
        border: 1px solid #e0e7e6;
        max-height: 300px;
        overflow-y: auto;
        line-height: 1.6;
        margin: 0;
    }

    /* ===== Text Content ===== */
    .ats-text-content {
        font-size: 0.88rem;
        color: #374151;
        line-height: 1.8;
        white-space: pre-wrap;
    }

    /* ===== Modal (shared with index) ===== */
    .ats-modal {
        position: fixed;
        inset: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .ats-modal.hidden {
        display: none;
    }

    .ats-modal-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
    }

    .ats-modal-content {
        position: relative;
        background: #ffffff;
        border-radius: 20px;
        max-width: 480px;
        width: 100%;
        margin: 1rem;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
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

    .ats-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.5rem 1.75rem;
        border-bottom: 1px solid #e8ecef;
    }

    .ats-modal-header h3 {
        font-size: 1.15rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0;
    }

    .ats-modal-close {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        border: none;
        background: #f3f4f6;
        color: #6b7280;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .ats-modal-close:hover {
        background: #fee2e2;
        color: #ef4444;
    }

    .ats-modal-body {
        padding: 1.75rem;
    }

    .ats-form-group {
        margin-bottom: 1.25rem;
    }

    .ats-form-label {
        display: block;
        font-size: 0.82rem;
        font-weight: 700;
        color: #374151;
        margin-bottom: 8px;
    }

    .ats-form-input {
        width: 100%;
        background: #ffffff;
        border: 1.5px solid #d1d5db;
        color: #374151;
        font-size: 0.88rem;
        border-radius: 10px;
        padding: 10px 14px;
        transition: all 0.25s ease;
        font-weight: 500;
        font-family: 'Almarai', sans-serif;
    }

    .ats-form-input:focus {
        border-color: #00838f;
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.1);
        outline: none;
    }

    .ats-form-textarea {
        resize: vertical;
        min-height: 80px;
    }

    .ats-modal-footer {
        display: flex;
        gap: 10px;
        padding-top: 0.5rem;
    }

    .ats-submit-btn {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 24px;
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 14px rgba(0, 131, 143, 0.3);
    }

    .ats-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 131, 143, 0.4);
    }

    .ats-cancel-btn {
        flex: 1;
        padding: 11px 24px;
        background: #f3f4f6;
        color: #6b7280;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .ats-cancel-btn:hover {
        background: #e5e7eb;
        color: #374151;
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
        .ats-show-grid {
            grid-template-columns: 1fr;
        }

        .ats-ai-metrics {
            grid-template-columns: 1fr;
        }

        .ats-profile-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .ats-profile-actions {
            width: 100%;
        }

        .ats-btn {
            flex: 1;
            justify-content: center;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function updateStatus() {
        document.getElementById('statusModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('statusModal').classList.add('hidden');
    }

    document.getElementById('statusForm').addEventListener('submit', async function(e) {
                e.preventDefault();

                const status = document.getElementById('newStatus').value;
                const notes = document.getElementById('notes').value;

                try {
                    const response = await fetch(`/dashboard/hr/ats/<?php echo e($applicant->id); ?>/status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            status,
                            notes
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        showToast('<?php echo e(__("ats.status_updated")); ?>', 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showToast('<?php echo e(__("ats.status_update_error")); ?>', 'error');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showToast('<?php echo e(__("ats.status_update_error")); ?>', 'error');
                }
            }

            // إرسال للتحليل
            async function sendToAnalysis() {
                if (!confirm('<?php echo e(__("ats.confirm_analyze")); ?>')) return;

                const applicantData = {
                    name: '<?php echo e($applicant->name); ?>',
                    email: '<?php echo e($applicant->email); ?>',
                    phone: '<?php echo e($applicant->phone); ?>',
                    position: '<?php echo e($applicant->position); ?>',
                    cover_letter: `<?php echo e($applicant->cover_letter); ?>`,
                    company_id: {
                        {
                            $applicant - > company_id
                        }
                    },
                    applicant_id: {
                        {
                            $applicant - > id
                        }
                    }
                };

                try {
                    const response = await fetch('https://1b78-156-198-100-143.ngrok-free.app/webhook/ats/apply', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(applicantData)
                    });

                    const data = await response.json();

                    if (response.ok) {
                        showToast('<?php echo e(__("ats.analysis_sent_success")); ?>', 'success');
                    } else {
                        showToast('<?php echo e(__("ats.analysis_send_error")); ?>: ' + (data.message || '<?php echo e(__("ats.unknown_error")); ?>'), 'error');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showToast('<?php echo e(__("ats.analysis_connection_error")); ?>', 'error');
                }
            }

            // دالة عرض Toast
            function showToast(message, type = 'info') {
                const colors = {
                    success: 'linear-gradient(135deg, #10b981, #059669)',
                    error: 'linear-gradient(135deg, #ef4444, #dc2626)',
                    warning: 'linear-gradient(135deg, #f59e0b, #d97706)',
                    info: 'linear-gradient(135deg, #3b82f6, #2563eb)'
                };

                const icons = {
                    success: 'fa-check-circle',
                    error: 'fa-times-circle',
                    warning: 'fa-exclamation-triangle',
                    info: 'fa-info-circle'
                };

                const toast = document.createElement('div');
                toast.style.cssText = `
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: ${colors[type]};
            color: white;
            padding: 16px 24px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            z-index: 10000;
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 300px;
            animation: slideDown 0.3s ease-out;
            font-family: 'Almarai', sans-serif;
            direction: rtl;
        `;

                toast.innerHTML = `
            <i class="fa-solid ${icons[type]} text-xl"></i>
            <span style="flex: 1;">${message}</span>
            <button onclick="this.parentElement.remove()" style="background: none; border: none; color: white; cursor: pointer; opacity: 0.8;">
                <i class="fa-solid fa-times"></i>
            </button>
        `;

                document.body.appendChild(toast);

                setTimeout(() => {
                    toast.style.animation = 'slideUp 0.3s ease-out';
                    setTimeout(() => toast.remove(), 300);
                }, 3000);
            }

            // إضافة CSS للـ animations
            if (!document.getElementById('toast-animations')) {
                const style = document.createElement('style');
                style.id = 'toast-animations';
                style.textContent = `
            @keyframes slideDown {
                from { opacity: 0; transform: translate(-50%, -20px); }
                to { opacity: 1; transform: translate(-50%, 0); }
            }
            @keyframes slideUp {
                from { opacity: 1; transform: translate(-50%, 0); }
                to { opacity: 0; transform: translate(-50%, -20px); }
            }
        `;
                document.head.appendChild(style);
            }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\hr\ats\show.blade.php ENDPATH**/ ?>