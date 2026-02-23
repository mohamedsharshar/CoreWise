

<?php $__env->startSection('title', __('ats.title_ats')); ?>
<?php $__env->startSection('page_title', __('ats.page_title_ats')); ?>

<?php $__env->startSection('content'); ?>
<div class="ats-page-wrapper">

    
    <div class="ats-stats-grid">
        <div class="ats-stat-card ats-stat-total">
            <div class="ats-stat-icon-wrap ats-stat-icon-total">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="ats-stat-info">
                <p class="ats-stat-label"><?php echo e(__("ats.total_applicants")); ?></p>
                <h3 class="ats-stat-value num-font"><?php echo e($stats['total']); ?></h3>
            </div>
        </div>

        <div class="ats-stat-card ats-stat-new">
            <div class="ats-stat-icon-wrap ats-stat-icon-new">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <div class="ats-stat-info">
                <p class="ats-stat-label"><?php echo e(__("ats.statuses.new")); ?></p>
                <h3 class="ats-stat-value num-font"><?php echo e($stats['new']); ?></h3>
            </div>
        </div>

        <div class="ats-stat-card ats-stat-review">
            <div class="ats-stat-icon-wrap ats-stat-icon-review">
                <i class="fa-solid fa-eye"></i>
            </div>
            <div class="ats-stat-info">
                <p class="ats-stat-label"><?php echo e(__("ats.statuses.reviewing")); ?></p>
                <h3 class="ats-stat-value num-font"><?php echo e($stats['reviewing']); ?></h3>
            </div>
        </div>

        <div class="ats-stat-card ats-stat-short">
            <div class="ats-stat-icon-wrap ats-stat-icon-short">
                <i class="fa-solid fa-star"></i>
            </div>
            <div class="ats-stat-info">
                <p class="ats-stat-label"><?php echo e(__("ats.statuses.shortlisted")); ?></p>
                <h3 class="ats-stat-value num-font"><?php echo e($stats['shortlisted']); ?></h3>
            </div>
        </div>

        <div class="ats-stat-card ats-stat-reject">
            <div class="ats-stat-icon-wrap ats-stat-icon-reject">
                <i class="fa-solid fa-times-circle"></i>
            </div>
            <div class="ats-stat-info">
                <p class="ats-stat-label"><?php echo e(__("ats.statuses.rejected")); ?></p>
                <h3 class="ats-stat-value num-font"><?php echo e($stats['rejected']); ?></h3>
            </div>
        </div>

        <div class="ats-stat-card ats-stat-ai">
            <div class="ats-stat-icon-wrap ats-stat-icon-ai">
                <i class="fa-solid fa-robot"></i>
            </div>
            <div class="ats-stat-info">
                <p class="ats-stat-label"><?php echo e(__("ats.avg_ai_score")); ?></p>
                <h3 class="ats-stat-value num-font"><?php echo e(number_format($stats['avg_score'], 1)); ?></h3>
            </div>
        </div>


    </div>

    
    <div class="ats-content-card">
        <div class="ats-page-header">
            <div class="ats-page-title-area">
                <h3 class="ats-page-title"><?php echo e(__("ats.available_jobs")); ?></h3>
                <p class="ats-page-breadcrumb"><?php echo e(__("ats.manage_jobs")); ?></p>
            </div>
            <button onclick="openAddJobModal()" class="add-job-btn" style="margin: 0;">
                <i class="fa-solid fa-plus"></i>
                <?php echo e(__("ats.add_job")); ?>

            </button>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jobs->count() > 0): ?>
        <div class="jobs-grid">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <div class="job-card" data-job-id="<?php echo e($job->id); ?>">
                <div class="job-header">
                    <h4 class="job-title"><?php echo e($job->title); ?></h4>
                    <div class="job-actions">
                        <button onclick="editJob(<?php echo e($job->id); ?>, '<?php echo e(addslashes($job->title)); ?>', '<?php echo e(addslashes($job->description)); ?>', '<?php echo e(addslashes($job->requirements ?? '')); ?>')" class="job-action-btn job-action-edit" title="<?php echo e(__('ats.edit')); ?>">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button onclick="deleteJob(<?php echo e($job->id); ?>, '<?php echo e(addslashes($job->title)); ?>')" class="job-action-btn job-action-delete" title="<?php echo e(__('ats.delete')); ?>">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </div>
                <p class="job-description"><?php echo e(Str::limit($job->description, 100)); ?></p>
                <div class="job-footer">
                    <div class="job-stats">
                        <span class="job-stat">
                            <i class="fa-solid fa-users"></i>
                            <?php echo e(\App\Models\Applicant::where('position', $job->title)->count()); ?> <?php echo e(__("ats.applicant_count")); ?>

                        </span>
                        <span class="job-stat">
                            <i class="fa-solid fa-calendar"></i>
                            <?php echo e($job->created_at ? $job->created_at->diffForHumans() : 'منذ يوم'); ?>

                        </span>
                    </div>
                    <button onclick="showJobDetailsModal(0, '<?php echo e(addslashes($job->title)); ?>', '<?php echo e(addslashes($job->description)); ?>', '<?php echo e(addslashes($job->requirements ?? '')); ?>', '', '', '', 0, 0, '')" class="job-view-btn">
                        <i class="fa-solid fa-eye"></i>
                        <?php echo e(__("ats.view")); ?>

                    </button>
                </div>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
        <?php else: ?>
        <div class="ats-empty-state" style="padding: 3rem 2rem;">
            <div class="ats-empty-content">
                <div class="ats-empty-icon">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <p class="ats-empty-title"><?php echo e(__("ats.no_jobs_available")); ?></p>
                <p class="ats-empty-subtitle"><?php echo e(__("ats.start_by_adding_job")); ?></p>
                <button onclick="openAddJobModal()" class="add-job-btn" style="margin-top: 1rem;">
                    <i class="fa-solid fa-plus"></i>
                    <?php echo e(__("ats.add_job")); ?>

                </button>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="ats-content-card">
        <div class="ats-page-header">
            <div class="ats-page-title-area">
                <h3 class="ats-page-title"><?php echo e(__("ats.applicants_list")); ?></h3>
                <p class="ats-page-breadcrumb"><?php echo e(__("ats.manage_applicants")); ?></p>
            </div>
        </div>

        
        <div class="ats-filter-section">
            <div class="ats-filter-grid">
                <div class="ats-filter-item ats-filter-search">
                    <label class="ats-filter-label ats-filter-label-primary"><?php echo e(__("ats.search")); ?></label>
                    <div class="ats-filter-input-wrapper">
                        <input type="text" id="searchInput" placeholder="<?php echo e(__('ats.search_placeholder')); ?>" class="ats-filter-input">
                        <i class="fa-solid fa-magnifying-glass ats-filter-icon"></i>
                    </div>
                </div>

                <div class="ats-filter-item">
                    <label class="ats-filter-label"><?php echo e(__("ats.status")); ?></label>
                    <div class="ats-filter-select-wrapper">
                        <select id="statusFilter" class="ats-filter-select">
                            <option value=""><?php echo e(__("ats.all_statuses")); ?></option>
                            <option value="new"><?php echo e(__("ats.statuses.new")); ?></option>
                            <option value="reviewing"><?php echo e(__("ats.statuses.reviewing")); ?></option>
                            <option value="shortlisted"><?php echo e(__("ats.statuses.shortlisted")); ?></option>
                            <option value="interview"><?php echo e(__("ats.statuses.interview")); ?></option>
                            <option value="rejected"><?php echo e(__("ats.statuses.rejected")); ?></option>
                            <option value="hired"><?php echo e(__("ats.statuses.hired")); ?></option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="ats-table-card">
        <div class="ats-table-wrapper">
            <table class="ats-table">
                <thead>
                    <tr>
                        <th><?php echo e(__("ats.actions")); ?></th>
                        <th><?php echo e(__("ats.status")); ?></th>
                        <th><?php echo e(__("ats.ai_score")); ?></th>
                        <th><?php echo e(__("ats.match_percentage")); ?></th>
                        <th><?php echo e(__("ats.applied_date")); ?></th>
                        <th><?php echo e(__("ats.position")); ?></th>
                        <th><?php echo e(__("ats.applicant_email")); ?></th>
                        <th><?php echo e(__("ats.applicant_phone")); ?></th>
                        <th class="text-right"><?php echo e(__("ats.applicant_name")); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $applicants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $applicant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tr>
                        <td class="text-center">
                            <div class="ats-table-actions">
                                <button onclick="showJobDetailsModal(<?php echo e($applicant->id); ?>, '<?php echo e(addslashes($applicant->position)); ?>', '<?php echo e(addslashes($applicant->name)); ?>', '<?php echo e($applicant->email); ?>', '<?php echo e($applicant->phone ?? ''); ?>', '<?php echo e($applicant->status); ?>', <?php echo e($applicant->ai_score ?? 0); ?>, <?php echo e($applicant->match_percentage ?? 0); ?>, '<?php echo e($applicant->applied_at ? $applicant->applied_at->format('d/m/Y') : ''); ?>', '')" class="ats-action-btn ats-action-view" title="<?php echo e(__('ats.view_details')); ?>">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicant->resume_path): ?>
                                <a href="<?php echo e(route('hr.ats.resume', $applicant->id)); ?>" class="ats-action-btn ats-action-download" title="<?php echo e(__('ats.download_resume')); ?>">
                                    <i class="fa-solid fa-download"></i>
                                </a>
                                <?php else: ?>
                                <button onclick="uploadResume(<?php echo e($applicant->id); ?>)" class="ats-action-btn ats-action-upload" title="<?php echo e(__('ats.upload_resume')); ?>">
                                    <i class="fa-solid fa-upload"></i>
                                </button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <button onclick="analyzeApplicant(<?php echo e($applicant->id); ?>)"
                                    class="ats-action-btn ats-action-analyze"
                                    title="<?php echo e(__('ats.analyze_by_ai')); ?>"
                                    <?php echo e(!$applicant->resume_path ? 'disabled' : ''); ?>>
                                    <i class="fa-solid fa-robot"></i>
                                </button>
                                <button onclick="updateStatus(<?php echo e($applicant->id); ?>)" class="ats-action-btn ats-action-edit" title="<?php echo e(__('ats.update_status')); ?>">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>
                                <button onclick="deleteApplicant(<?php echo e($applicant->id); ?>)" class="ats-action-btn ats-action-delete" title="<?php echo e(__('ats.delete')); ?>">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="ats-status-badge ats-status-<?php echo e($applicant->status); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch($applicant->status):
                                case ('new'): ?>
                                <i class="fa-solid fa-circle-dot"></i> <?php echo e(__("ats.statuses.new")); ?>

                                <?php break; ?>
                                <?php case ('reviewing'): ?>
                                <i class="fa-solid fa-eye"></i> <?php echo e(__("ats.statuses.reviewing")); ?>

                                <?php break; ?>
                                <?php case ('shortlisted'): ?>
                                <i class="fa-solid fa-star"></i> <?php echo e(__("ats.statuses.shortlisted")); ?>

                                <?php break; ?>
                                <?php case ('interview'): ?>
                                <i class="fa-solid fa-calendar"></i> <?php echo e(__("ats.statuses.interview")); ?>

                                <?php break; ?>
                                <?php case ('rejected'): ?>
                                <i class="fa-solid fa-times"></i> <?php echo e(__("ats.statuses.rejected")); ?>

                                <?php break; ?>
                                <?php case ('hired'): ?>
                                <i class="fa-solid fa-check-circle"></i> <?php echo e(__("ats.statuses.hired")); ?>

                                <?php break; ?>
                                <?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="ats-ai-score-cell">
                                <div class="ats-ai-score <?php echo e($applicant->ai_score >= 80 ? 'ats-score-high' : ($applicant->ai_score >= 60 ? 'ats-score-mid' : 'ats-score-low')); ?>">
                                    <?php echo e($applicant->ai_score); ?>

                                </div>
                                <i class="fa-solid fa-robot ats-ai-icon" title="<?php echo e(__('ats.ai_score')); ?>"></i>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="ats-match-cell">
                                <div class="ats-match-bar">
                                    <div class="ats-match-fill <?php echo e($applicant->match_percentage >= 70 ? 'ats-match-high' : ($applicant->match_percentage >= 50 ? 'ats-match-mid' : 'ats-match-low')); ?>"
                                        style="width: <?php echo e($applicant->match_percentage); ?>%"></div>
                                </div>
                                <span class="ats-match-text num-font"><?php echo e($applicant->match_percentage); ?>%</span>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="ats-date num-font">
                                <?php echo e($applicant->applied_at ? $applicant->applied_at->format('d/m/Y') : '-'); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <span class="ats-position"><?php echo e($applicant->position); ?></span>
                        </td>
                        <td class="text-center">
                            <span class="ats-email"><?php echo e($applicant->email); ?></span>
                        </td>
                        <td class="text-center">
                            <span class="ats-phone num-font"><?php echo e($applicant->phone ?? '-'); ?></span>
                        </td>
                        <td class="text-right">
                            <div class="ats-applicant-cell">
                                <div>
                                    <p class="ats-applicant-name"><?php echo e($applicant->name); ?></p>
                                </div>
                                <div class="ats-applicant-avatar">
                                    <?php echo e(strtoupper(mb_substr($applicant->name, 0, 2))); ?>

                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="9" class="ats-empty-state">
                            <div class="ats-empty-content">
                                <div class="ats-empty-icon">
                                    <i class="fa-solid fa-users-slash"></i>
                                </div>
                                <p class="ats-empty-title"><?php echo e(__("ats.no_applicants")); ?></p>
                                <p class="ats-empty-subtitle"><?php echo e(__("ats.no_applicants_recorded")); ?></p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicants->hasPages()): ?>
        <div class="ats-pagination">
            <span class="ats-pagination-info">
                <?php echo e(__("ats.showing")); ?> <?php echo e($applicants->firstItem()); ?> <?php echo e(__("ats.to")); ?> <?php echo e($applicants->lastItem()); ?> <?php echo e(__("ats.of")); ?> <?php echo e($applicants->total()); ?> <?php echo e(__("ats.applicant_count")); ?>

            </span>
            <div class="ats-pagination-buttons">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicants->onFirstPage()): ?>
                <button disabled class="ats-page-btn disabled">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>
                <?php else: ?>
                <a href="<?php echo e($applicants->previousPageUrl()); ?>" class="ats-page-btn">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= $applicants->lastPage(); $i++): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i == $applicants->currentPage()): ?>
                    <button class="ats-page-btn active"><?php echo e($i); ?></button>
                    <?php else: ?>
                    <a href="<?php echo e($applicants->url($i)); ?>" class="ats-page-btn"><?php echo e($i); ?></a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicants->hasMorePages()): ?>
                    <a href="<?php echo e($applicants->nextPageUrl()); ?>" class="ats-page-btn">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </a>
                    <?php else: ?>
                    <button disabled class="ats-page-btn disabled">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

</div>


<div id="jobDetailsModal" class="ats-modal hidden">
    <div class="ats-modal-backdrop" onclick="closeJobDetailsModal()"></div>
    <div class="ats-modal-content" style="max-width: 600px;">
        <div class="ats-modal-header">
            <h3 id="jobModalTitle"><?php echo e(__("ats.details")); ?></h3>
            <button onclick="closeJobDetailsModal()" class="ats-modal-close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="ats-modal-body">
            <div class="job-details-grid"></div>
            <div class="ats-modal-footer" style="margin-top: 1.5rem;">
                <button type="button" onclick="closeJobDetailsModal()" class="ats-cancel-btn" style="flex: 1;">
                    <?php echo e(__("ats.close")); ?>

                </button>
            </div>
        </div>
    </div>
</div>


<div id="jobFormModal" class="ats-modal hidden">
    <div class="ats-modal-backdrop" onclick="closeJobFormModal()"></div>
    <div class="ats-modal-content" style="max-width: 700px;">
        <div class="ats-modal-header">
            <h3 id="jobFormTitle"><?php echo e(__("ats.add_job")); ?></h3>
            <button onclick="closeJobFormModal()" class="ats-modal-close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="jobForm" class="ats-modal-body">
            <input type="hidden" id="jobId">
            <div class="ats-form-group">
                <label class="ats-form-label"><?php echo e(__("ats.job_title_label")); ?> *</label>
                <input type="text" id="jobTitle" class="ats-form-input" required placeholder="<?php echo e(__('ats.job_title_placeholder')); ?>">
            </div>
            <div class="ats-form-group">
                <label class="ats-form-label"><?php echo e(__("ats.job_description_label")); ?> *</label>
                <textarea id="jobDescription" rows="4" class="ats-form-input ats-form-textarea" required placeholder="<?php echo e(__('ats.job_description_placeholder')); ?>"></textarea>
            </div>
            <div class="ats-form-group">
                <label class="ats-form-label"><?php echo e(__("ats.job_requirements_label")); ?></label>
                <textarea id="jobRequirements" rows="3" class="ats-form-input ats-form-textarea" placeholder="<?php echo e(__('ats.job_requirements_placeholder')); ?>"></textarea>
            </div>
            <div class="ats-modal-footer">
                <button type="submit" class="ats-submit-btn">
                    <i class="fa-solid fa-save"></i>
                    <?php echo e(__("ats.save")); ?>

                </button>
                <button type="button" onclick="closeJobFormModal()" class="ats-cancel-btn">
                    <?php echo e(__("ats.cancel")); ?>

                </button>
            </div>
        </form>
    </div>
</div>


<div id="statusModal" class="ats-modal hidden">
    <div class="ats-modal-backdrop" onclick="closeModal()"></div>
    <div class="ats-modal-content">
        <div class="ats-modal-header">
            <h3><?php echo e(__("ats.update_applicant_status")); ?></h3>
            <button onclick="closeModal()" class="ats-modal-close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="statusForm" class="ats-modal-body">
            <input type="hidden" id="applicantId">
            <div class="ats-form-group">
                <label class="ats-form-label"><?php echo e(__("ats.status")); ?></label>
                <select id="newStatus" class="ats-form-input">
                    <option value="new"><?php echo e(__("ats.statuses.new")); ?></option>
                    <option value="reviewing"><?php echo e(__("ats.statuses.reviewing")); ?></option>
                    <option value="shortlisted"><?php echo e(__("ats.statuses.shortlisted")); ?></option>
                    <option value="interview"><?php echo e(__("ats.statuses.interview")); ?></option>
                    <option value="rejected"><?php echo e(__("ats.statuses.rejected")); ?></option>
                    <option value="hired"><?php echo e(__("ats.statuses.hired")); ?></option>
                </select>
            </div>
            <div class="ats-form-group">
                <label class="ats-form-label"><?php echo e(__("ats.notes")); ?></label>
                <textarea id="notes" rows="3" class="ats-form-input ats-form-textarea"></textarea>
            </div>
            <div class="ats-modal-footer">
                <button type="submit" class="ats-submit-btn">
                    <i class="fa-solid fa-save"></i>
                    <?php echo e(__("ats.save")); ?>

                </button>
                <button type="button" onclick="closeModal()" class="ats-cancel-btn">
                    <?php echo e(__("ats.cancel")); ?>

                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* ===== ATS Page Layout ===== */
    .ats-page-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    /* ===== Stats Grid ===== */
    .ats-stats-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 1rem;
    }

    .ats-stat-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 1.25rem;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        border: 1px solid #e8ecef;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .ats-stat-card::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 4px;
        height: 100%;
        border-radius: 0 16px 16px 0;
        transition: all 0.3s ease;
    }

    .ats-stat-total::after {
        background: linear-gradient(180deg, #00838f, #00695c);
    }

    .ats-stat-new::after {
        background: linear-gradient(180deg, #3b82f6, #2563eb);
    }

    .ats-stat-review::after {
        background: linear-gradient(180deg, #f59e0b, #d97706);
    }

    .ats-stat-short::after {
        background: linear-gradient(180deg, #10b981, #059669);
    }

    .ats-stat-reject::after {
        background: linear-gradient(180deg, #ef4444, #dc2626);
    }

    .ats-stat-ai::after {
        background: linear-gradient(180deg, #8b5cf6, #7c3aed);
    }

    .ats-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    }

    .ats-stat-icon-wrap {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    .ats-stat-icon-total {
        background: linear-gradient(135deg, #e0f7fa, #b2ebf2);
        color: #00838f;
    }

    .ats-stat-icon-new {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #2563eb;
    }

    .ats-stat-icon-review {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #d97706;
    }

    .ats-stat-icon-short {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #059669;
    }

    .ats-stat-icon-reject {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #dc2626;
    }

    .ats-stat-icon-ai {
        background: linear-gradient(135deg, #ede9fe, #ddd6fe);
        color: #7c3aed;
    }

    .ats-stat-info {
        flex: 1;
        min-width: 0;
    }

    .ats-stat-label {
        font-size: 0.72rem;
        color: #6b7280;
        font-weight: 600;
        margin: 0 0 4px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .ats-stat-value {
        font-size: 1.65rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0;
        line-height: 1;
    }

    /* ===== Content Card ===== */
    .ats-content-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ecef;
        padding: 1.75rem;
    }

    /* ===== Page Header ===== */
    .ats-page-header {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .ats-page-title-area {
        text-align: right;
    }

    .ats-page-title {
        font-size: 1.45rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0;
        line-height: 1.3;
    }

    .ats-page-breadcrumb {
        font-size: 0.82rem;
        color: #00838f;
        margin-top: 4px;
        font-weight: 500;
    }

    .ats-page-actions {
        display: flex;
        gap: 0.75rem;
    }

    .ats-analyze-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 24px;
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 16px rgba(139, 92, 246, 0.3);
        position: relative;
        overflow: hidden;
    }

    .ats-analyze-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 200%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% {
            transform: translateX(-50%);
        }

        100% {
            transform: translateX(50%);
        }
    }

    .ats-analyze-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(139, 92, 246, 0.4);
    }

    .ats-analyze-btn:active {
        transform: translateY(0);
    }

    .ats-analyze-btn i {
        font-size: 1rem;
    }

    /* ===== Filter Section ===== */
    .ats-filter-section {
        background: linear-gradient(135deg, #f8fafb, #f0f5f4);
        border-radius: 14px;
        padding: 1.25rem;
        border: 1px solid #e0e7e6;
    }

    .ats-filter-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 0.875rem;
        align-items: end;
    }

    .ats-filter-item {
        display: flex;
        flex-direction: column;
    }

    .ats-filter-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        color: #6b7280;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .ats-filter-label-primary {
        color: #00838f;
    }

    .ats-filter-input-wrapper {
        position: relative;
    }

    .ats-filter-input {
        width: 100%;
        background: #ffffff;
        border: 1.5px solid #d1d5db;
        color: #374151;
        font-size: 0.82rem;
        border-radius: 10px;
        padding: 10px 14px 10px 38px;
        transition: all 0.25s ease;
        font-weight: 500;
    }

    .ats-filter-input:focus {
        border-color: #00838f;
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.1);
        outline: none;
    }

    .ats-filter-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 0.85rem;
        pointer-events: none;
    }

    [dir="rtl"] .ats-filter-input {
        padding: 10px 14px 10px 14px;
        padding-right: 38px;
    }

    [dir="rtl"] .ats-filter-icon {
        left: auto;
        right: 12px;
    }

    .ats-filter-select-wrapper {
        position: relative;
    }

    .ats-filter-select {
        width: 100%;
        background: #1b4332;
        border: none;
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 600;
        border-radius: 10px;
        padding: 10px 14px;
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
        text-align: center;
        text-align-last: center;
        transition: all 0.25s ease;
    }

    .ats-filter-select:focus {
        box-shadow: 0 0 0 3px rgba(27, 67, 50, 0.2);
        outline: none;
    }

    .ats-filter-select:hover {
        background: #143d2b;
    }

    .ats-filter-select option {
        background: #1b4332;
        color: #ffffff;
        padding: 8px;
    }

    /* ===== Table Card ===== */
    .ats-table-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ecef;
        overflow: hidden;
    }

    .ats-table-wrapper {
        overflow-x: auto;
    }

    .ats-table {
        width: 100%;
        text-align: right;
        border-collapse: collapse;
    }

    .ats-table thead {
        background: linear-gradient(135deg, #f8fafb, #f1f5f4);
        border-bottom: 2px solid #e8ecef;
    }

    .ats-table thead th {
        padding: 14px 20px;
        font-size: 0.72rem;
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        text-align: center;
        white-space: nowrap;
    }

    .ats-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.2s ease;
    }

    .ats-table tbody tr:hover {
        background: linear-gradient(135deg, #f0fdfa, #ecfdf5);
    }

    .ats-table tbody td {
        padding: 14px 20px;
        vertical-align: middle;
    }

    /* ===== Table Cell Styles ===== */
    .ats-table-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        opacity: 0.5;
        transition: opacity 0.25s ease;
    }

    .ats-table tbody tr:hover .ats-table-actions {
        opacity: 1;
    }

    .ats-action-btn {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.85rem;
        background: transparent;
        text-decoration: none;
    }

    .ats-action-view {
        color: #0d9488;
    }

    .ats-action-view:hover {
        background: #ccfbf1;
        color: #0d9488;
    }

    .ats-action-download {
        color: #3b82f6;
    }

    .ats-action-download:hover {
        background: #dbeafe;
        color: #3b82f6;
    }

    .ats-action-upload {
        color: #10b981;
    }

    .ats-action-upload:hover {
        background: #d1fae5;
        color: #10b981;
    }

    .ats-action-analyze {
        color: #8b5cf6;
    }

    .ats-action-analyze:hover {
        background: #ede9fe;
        color: #8b5cf6;
    }

    .ats-action-analyze:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    .ats-action-edit {
        color: #f59e0b;
    }

    .ats-action-edit:hover {
        background: #fef3c7;
    }

    .ats-action-delete {
        color: #ef4444;
    }

    .ats-action-delete:hover {
        background: #fef2f2;
    }

    /* ===== Status Badges ===== */
    .ats-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.3px;
        white-space: nowrap;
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

    /* ===== AI Score ===== */
    .ats-ai-score-cell {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .ats-ai-score {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.82rem;
        font-family: 'Inter', sans-serif;
    }

    .ats-score-high {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
        border: 2px solid #6ee7b7;
    }

    .ats-score-mid {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
        border: 2px solid #fcd34d;
    }

    .ats-score-low {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #991b1b;
        border: 2px solid #fca5a5;
    }

    .ats-ai-icon {
        color: #8b5cf6;
        font-size: 0.82rem;
    }

    /* ===== Match Percentage ===== */
    .ats-match-cell {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .ats-match-bar {
        width: 60px;
        height: 6px;
        background: #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
    }

    .ats-match-fill {
        height: 100%;
        border-radius: 10px;
        transition: width 0.6s ease;
    }

    .ats-match-high {
        background: linear-gradient(90deg, #10b981, #059669);
    }

    .ats-match-mid {
        background: linear-gradient(90deg, #f59e0b, #d97706);
    }

    .ats-match-low {
        background: linear-gradient(90deg, #ef4444, #dc2626);
    }

    .ats-match-text {
        font-size: 0.8rem;
        font-weight: 700;
        color: #374151;
    }

    /* ===== Cell Styles ===== */
    .ats-date {
        font-size: 0.82rem;
        color: #6b7280;
    }

    .ats-position {
        font-size: 0.85rem;
        font-weight: 700;
        color: #1a202c;
    }

    .ats-email {
        font-size: 0.8rem;
        color: #6b7280;
    }

    .ats-phone {
        font-size: 0.82rem;
        color: #6b7280;
    }

    .ats-applicant-cell {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
    }

    .ats-applicant-name {
        font-size: 0.88rem;
        font-weight: 700;
        color: #1a202c;
        margin: 0;
    }

    .ats-applicant-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #99f6e4, #5eead4);
        color: #0d9488;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.75rem;
        flex-shrink: 0;
        border: 2px solid #ccfbf1;
    }

    /* ===== Empty State ===== */
    .ats-empty-state {
        padding: 4rem 2rem !important;
        text-align: center;
    }

    .ats-empty-content {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .ats-empty-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f0fdfa, #ccfbf1);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }

    .ats-empty-icon i {
        font-size: 2rem;
        color: #99f6e4;
    }

    .ats-empty-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #6b7280;
        margin: 0 0 6px;
    }

    .ats-empty-subtitle {
        font-size: 0.82rem;
        color: #9ca3af;
        margin: 0;
    }

    /* ===== Pagination ===== */
    .ats-pagination {
        padding: 14px 20px;
        border-top: 1px solid #e8ecef;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f8fafb;
    }

    .ats-pagination-info {
        font-size: 0.75rem;
        color: #6b7280;
        font-weight: 600;
    }

    .ats-pagination-buttons {
        display: flex;
        gap: 4px;
        align-items: center;
    }

    .ats-page-btn {
        min-width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        color: #374151;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        font-family: 'Inter', sans-serif;
    }

    .ats-page-btn:hover:not(.active):not(.disabled) {
        background: #f0fdfa;
        border-color: #00838f;
        color: #00838f;
    }

    .ats-page-btn.active {
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
        border-color: #00838f;
        box-shadow: 0 2px 8px rgba(0, 131, 143, 0.3);
    }

    .ats-page-btn.disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    /* ===== Modal ===== */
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

    /* ===== Job Details Modal Styles ===== */
    .job-details-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.25rem;
    }

    .job-detail-item {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .job-detail-label {
        font-size: 0.72rem;
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .job-detail-value {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1a202c;
        margin: 0;
        padding: 10px 14px;
        background: #f8fafb;
        border-radius: 8px;
        border: 1px solid #e8ecef;
    }

    /* ===== Jobs Grid ===== */
    .jobs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.25rem;
        margin-top: 1.5rem;
    }

    .job-card {
        background: #ffffff;
        border: 1.5px solid #e8ecef;
        border-radius: 16px;
        padding: 1.5rem;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .job-card:hover {
        border-color: #00838f;
        box-shadow: 0 8px 24px rgba(0, 131, 143, 0.1);
        transform: translateY(-3px);
    }

    .job-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
    }

    .job-title {
        font-size: 1.1rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0;
        flex: 1;
    }

    .job-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 700;
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
        border: 1px solid #93c5fd;
        white-space: nowrap;
    }

    .job-description {
        font-size: 0.85rem;
        color: #6b7280;
        line-height: 1.6;
        margin: 0;
    }

    .job-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #f3f4f6;
    }

    .job-stats {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .job-stat {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        color: #6b7280;
    }

    .job-stat i {
        color: #00838f;
        font-size: 0.7rem;
    }

    .job-view-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 131, 143, 0.2);
    }

    .job-view-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 131, 143, 0.3);
    }

    .job-actions {
        display: flex;
        gap: 6px;
    }

    .job-action-btn {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.85rem;
        background: transparent;
    }

    .job-action-edit {
        color: #f59e0b;
    }

    .job-action-edit:hover {
        background: #fef3c7;
    }

    .job-action-delete {
        color: #ef4444;
    }

    .job-action-delete:hover {
        background: #fee2e2;
    }

    .add-job-btn-container {
        margin-top: 1.5rem;
        text-align: center;
    }

    .add-job-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 28px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 16px rgba(16, 185, 129, 0.3);
    }

    .add-job-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
    }

    /* ===== Responsive ===== */
    @media (max-width: 1200px) {
        .ats-stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 768px) {
        .ats-stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .ats-filter-grid {
            grid-template-columns: 1fr;
        }

        .ats-page-header {
            flex-direction: column;
        }

        .ats-pagination {
            flex-direction: column;
            gap: 12px;
            text-align: center;
        }
    }

    @media (max-width: 480px) {
        .ats-stats-grid {
            grid-template-columns: 1fr;
        }
    }

    /* ===== Custom Professional Popups ===== */
    .custom-popup-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
        animation: fadeIn 0.2s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    .custom-popup {
        background: #ffffff;
        border-radius: 20px;
        padding: 2rem;
        max-width: 450px;
        width: 90%;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
        animation: slideUp 0.3s ease;
        text-align: center;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px) scale(0.95);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .popup-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
    }

    .warning-icon {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #d97706;
    }

    .success-icon {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #059669;
    }

    .error-icon {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #dc2626;
    }

    .loading-icon {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #2563eb;
    }

    .popup-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0 0 0.75rem;
    }

    .popup-message {
        font-size: 0.95rem;
        color: #6b7280;
        margin: 0 0 1.5rem;
        line-height: 1.6;
    }

    .popup-buttons {
        display: flex;
        gap: 0.75rem;
        justify-content: center;
    }

    .popup-btn {
        padding: 12px 28px;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.2s ease;
        font-family: 'Almarai', sans-serif;
    }

    .popup-btn-confirm {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);
    }

    .popup-btn-confirm:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
    }

    .popup-btn-cancel {
        background: #f3f4f6;
        color: #6b7280;
    }

    .popup-btn-cancel:hover {
        background: #e5e7eb;
    }

    .popup-btn-primary {
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(0, 131, 143, 0.3);
    }

    .popup-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 131, 143, 0.4);
    }

    .popup-btn-danger {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
    }

    .popup-btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
    }

    .loading-popup-overlay {
        pointer-events: none;
    }

    .loading-popup {
        pointer-events: auto;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Analyze Resumes with AI
    async function analyzeResumes() {
        const webhookUrl = 'https://1b78-156-198-100-143.ngrok-free.app/webhook/ats/apply';

        if (!confirm('<?php echo e(__("ats.confirm_analyze_all")); ?>')) {
            return;
        }

        const btn = event.target.closest('.ats-analyze-btn');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span><?php echo e(__("ats.analyzing")); ?></span>';

        try {
            // هنا يمكنك إرسال طلب لتحليل السير الذاتية
            const response = await fetch(webhookUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    action: 'analyze_all',
                    company_id: '<?php echo e(auth()->user()->company_id); ?>'
                })
            });

            if (response.ok) {
                alert('<?php echo e(__("ats.analysis_started")); ?>');
                location.reload();
            } else {
                throw new Error('<?php echo e(__("ats.analysis_service_error")); ?>');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('<?php echo e(__("ats.analysis_error")); ?>');
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    }

    function showJobDetailsModal(id, position, name, email, phone, status, aiScore, matchPercentage, appliedDate, requirements) {
        // إذا كان id = 0 فهذا يعني أننا نعرض تفاصيل وظيفة وليس متقدم
        if (id === 0) {
            document.getElementById('jobModalTitle').textContent = '<?php echo e(__("ats.job_details")); ?>: ' + position;
            document.querySelector('.job-details-grid').innerHTML = `
            <div class="job-detail-item" style="grid-column: 1 / -1;">
                <label class="job-detail-label"><?php echo e(__("ats.job_title_label")); ?></label>
                <p class="job-detail-value">${position}</p>
            </div>
            <div class="job-detail-item" style="grid-column: 1 / -1;">
                <label class="job-detail-label"><?php echo e(__("ats.job_description_label")); ?></label>
                <p class="job-detail-value">${name}</p>
            </div>
            ${email ? `<div class="job-detail-item" style="grid-column: 1 / -1;">
                <label class="job-detail-label"><?php echo e(__("ats.job_requirements_label")); ?></label>
                <p class="job-detail-value">${email}</p>
            </div>` : ''}
        `;
        } else {
            // عرض تفاصيل المتقدم
            document.getElementById('jobModalTitle').textContent = '<?php echo e(__("ats.applicant_details")); ?>: ' + name;
            const statusMap = {
                'new': '<?php echo e(__("ats.statuses.new")); ?>',
                'reviewing': '<?php echo e(__("ats.statuses.reviewing")); ?>',
                'shortlisted': '<?php echo e(__("ats.statuses.shortlisted")); ?>',
                'interview': '<?php echo e(__("ats.statuses.interview")); ?>',
                'rejected': '<?php echo e(__("ats.statuses.rejected")); ?>',
                'hired': '<?php echo e(__("ats.statuses.hired")); ?>'
            };

            document.querySelector('.job-details-grid').innerHTML = `
            <div class="job-detail-item">
                <label class="job-detail-label"><?php echo e(__("ats.applicant_name")); ?></label>
                <p class="job-detail-value">${name}</p>
            </div>
            <div class="job-detail-item">
                <label class="job-detail-label"><?php echo e(__("ats.applicant_email")); ?></label>
                <p class="job-detail-value">${email}</p>
            </div>
            <div class="job-detail-item">
                <label class="job-detail-label"><?php echo e(__("ats.applicant_phone")); ?></label>
                <p class="job-detail-value">${phone || '-'}</p>
            </div>
            <div class="job-detail-item">
                <label class="job-detail-label"><?php echo e(__("ats.position")); ?></label>
                <p class="job-detail-value">${position}</p>
            </div>
            <div class="job-detail-item">
                <label class="job-detail-label"><?php echo e(__("ats.status")); ?></label>
                <p class="job-detail-value">${statusMap[status] || status}</p>
            </div>
            <div class="job-detail-item">
                <label class="job-detail-label"><?php echo e(__("ats.applied_date")); ?></label>
                <p class="job-detail-value">${appliedDate || '-'}</p>
            </div>
            <div class="job-detail-item">
                <label class="job-detail-label"><?php echo e(__("ats.ai_score")); ?></label>
                <p class="job-detail-value">${aiScore || '0'}</p>
            </div>
            <div class="job-detail-item">
                <label class="job-detail-label"><?php echo e(__("ats.match_percentage")); ?></label>
                <p class="job-detail-value">${matchPercentage}%</p>
            </div>
        `;
        }

        document.getElementById('jobDetailsModal').classList.remove('hidden');
    }

    function closeJobDetailsModal() {
        document.getElementById('jobDetailsModal').classList.add('hidden');
    }

    function updateStatus(applicantId) {
        document.getElementById('applicantId').value = applicantId;
        document.getElementById('statusModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('statusModal').classList.add('hidden');
    }

    document.getElementById('statusForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const applicantId = document.getElementById('applicantId').value;
        const status = document.getElementById('newStatus').value;
        const notes = document.getElementById('notes').value;

        try {
            const response = await fetch(`/dashboard/hr/ats/${applicantId}/status`, {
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
                location.reload();
            } else {
                alert('<?php echo e(__("ats.status_update_error")); ?>');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('<?php echo e(__("ats.status_update_error")); ?>');
        }
    });

    // إرسال للتحليل
    async function analyzeApplicant(applicantId) {
        showConfirmPopup(
            '<?php echo e(__("ats.analyze_resume")); ?>',
            '<?php echo e(__("ats.confirm_analyze_resume")); ?>',
            '<?php echo e(__("ats.analyze")); ?>',
            async () => {
                showLoadingPopup('<?php echo e(__("ats.analyzing_loading")); ?>', '<?php echo e(__("ats.analyzing_loading_desc")); ?>');

                try {
                    const response = await fetch(`/dashboard/hr/ats/${applicantId}/analyze`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });

                    const data = await response.json();

                    if (data.success) {
                        // Show success message and start polling for results
                        showLoadingPopup('<?php echo e(__("ats.sent_success")); ?>', '<?php echo e(__("ats.processing_resume")); ?>');

                        // Poll for updates every 5 seconds for up to 2 minutes
                        let attempts = 0;
                        const maxAttempts = 24; // 24 * 5 seconds = 120 seconds (2 minutes)

                        const pollInterval = setInterval(async () => {
                            attempts++;

                            try {
                                // Check if applicant has been updated
                                const checkResponse = await fetch(`/dashboard/hr/ats/${applicantId}`, {
                                    headers: {
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                    }
                                });

                                if (checkResponse.ok) {
                                    const applicantData = await checkResponse.json();

                                    // Check if AI score has been updated
                                    if (applicantData.ai_score && applicantData.ai_score > 0) {
                                        clearInterval(pollInterval);
                                        closeLoadingPopup();
                                        showSuccessPopup('<?php echo e(__("ats.analysis_complete")); ?>', `<?php echo e(__("ats.analysis_result")); ?> ${applicantData.ai_score}%`);
                                        setTimeout(() => location.reload(), 2000);
                                        return;
                                    }
                                }

                                // If max attempts reached, show message and reload
                                if (attempts >= maxAttempts) {
                                    clearInterval(pollInterval);
                                    closeLoadingPopup();
                                    showSuccessPopup('<?php echo e(__("ats.processing")); ?>', '<?php echo e(__("ats.processing_longer")); ?>');
                                    setTimeout(() => location.reload(), 2000);
                                }
                            } catch (pollError) {
                                console.error('Polling error:', pollError);
                            }
                        }, 5000); // Check every 5 seconds

                    } else {
                        closeLoadingPopup();
                        showErrorPopup('<?php echo e(__("ats.error")); ?>', data.message);
                    }
                } catch (error) {
                    closeLoadingPopup();
                    console.error('Error:', error);
                    showErrorPopup('<?php echo e(__("ats.connection_error")); ?>', '<?php echo e(__("ats.analysis_connection_service_error")); ?>');
                }
            }
        );
    }


    // رفع السيرة الذاتية
    function uploadResume(applicantId) {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = '.pdf,.doc,.docx';

        input.onchange = async (e) => {
            const file = e.target.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('resume', file);

            try {
                const response = await fetch(`/dashboard/hr/ats/${applicantId}/upload-resume`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showToast('<?php echo e(__("ats.resume_uploaded")); ?>', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.message || '<?php echo e(__("ats.resume_upload_error")); ?>', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('<?php echo e(__("ats.resume_upload_error")); ?>', 'error');
            }
        };

        input.click();
    }

    async function deleteApplicant(applicantId) {
        showConfirmPopup(
            '<?php echo e(__("ats.delete_applicant")); ?>',
            '<?php echo e(__("ats.confirm_delete_applicant")); ?>',
            '<?php echo e(__("ats.delete")); ?>',
            async () => {
                try {
                    const response = await fetch(`/dashboard/hr/ats/${applicantId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });

                    const data = await response.json();

                    if (data.success) {
                        showSuccessPopup('<?php echo e(__("ats.deleted_success")); ?>', data.message);
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showErrorPopup('<?php echo e(__("ats.error")); ?>', '<?php echo e(__("ats.delete_applicant_error")); ?>');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showErrorPopup('<?php echo e(__("ats.error")); ?>', '<?php echo e(__("ats.delete_applicant_error")); ?>');
                }
            }
        );
    }

    // إرسال للتحليل بالـ n8n
    async function sendToN8n(applicantId, name, email, phone, position, companyId) {
        // This function is deprecated, use analyzeApplicant instead
        analyzeApplicant(applicantId);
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


    // Search and filter
    document.getElementById('searchInput').addEventListener('input', filterTable);
    document.getElementById('statusFilter').addEventListener('change', filterTable);

    function filterTable() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const statusFilter = document.getElementById('statusFilter').value;
        const rows = document.querySelectorAll('.ats-table tbody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const statusBadge = row.querySelector('.ats-status-badge');
            const status = statusBadge ? Array.from(statusBadge.classList).find(c => c.startsWith('ats-status-'))?.replace('ats-status-', '') : '';

            const matchesSearch = text.includes(searchTerm);
            const matchesStatus = !statusFilter || status === statusFilter;

            row.style.display = matchesSearch && matchesStatus ? '' : 'none';
        });
    }

    // ===== Professional Popup System =====
    function showConfirmPopup(title, message, confirmText, onConfirm) {
        const popup = document.createElement('div');
        popup.className = 'custom-popup-overlay';
        popup.innerHTML = `
        <div class="custom-popup confirm-popup">
            <div class="popup-icon warning-icon">
                <i class="fa-solid fa-exclamation-triangle"></i>
            </div>
            <h3 class="popup-title">${title}</h3>
            <p class="popup-message">${message}</p>
            <div class="popup-buttons">
                <button class="popup-btn popup-btn-confirm" onclick="this.closest('.custom-popup-overlay').confirmAction()">${confirmText}</button>
                <button class="popup-btn popup-btn-cancel" onclick="this.closest('.custom-popup-overlay').remove()"><?php echo e(__("ats.cancel")); ?></button>
            </div>
        </div>
    `;
        popup.confirmAction = () => {
            popup.remove();
            onConfirm();
        };
        document.body.appendChild(popup);
    }

    function showSuccessPopup(title, message) {
        const popup = document.createElement('div');
        popup.className = 'custom-popup-overlay';
        popup.innerHTML = `
        <div class="custom-popup success-popup">
            <div class="popup-icon success-icon">
                <i class="fa-solid fa-check-circle"></i>
            </div>
            <h3 class="popup-title">${title}</h3>
            <p class="popup-message">${message}</p>
            <div class="popup-buttons">
                <button class="popup-btn popup-btn-primary" onclick="this.closest('.custom-popup-overlay').remove()"><?php echo e(__("ats.ok")); ?></button>
            </div>
        </div>
    `;
        document.body.appendChild(popup);
    }

    function showErrorPopup(title, message) {
        const popup = document.createElement('div');
        popup.className = 'custom-popup-overlay';
        popup.innerHTML = `
        <div class="custom-popup error-popup">
            <div class="popup-icon error-icon">
                <i class="fa-solid fa-times-circle"></i>
            </div>
            <h3 class="popup-title">${title}</h3>
            <p class="popup-message">${message}</p>
            <div class="popup-buttons">
                <button class="popup-btn popup-btn-danger" onclick="this.closest('.custom-popup-overlay').remove()"><?php echo e(__("ats.ok")); ?></button>
            </div>
        </div>
    `;
        document.body.appendChild(popup);
    }

    function showLoadingPopup(title, message) {
        const popup = document.createElement('div');
        popup.className = 'custom-popup-overlay loading-popup-overlay';
        popup.id = 'loadingPopup';
        popup.innerHTML = `
        <div class="custom-popup loading-popup">
            <div class="popup-icon loading-icon">
                <i class="fa-solid fa-spinner fa-spin"></i>
            </div>
            <h3 class="popup-title">${title}</h3>
            <p class="popup-message">${message}</p>
        </div>
    `;
        document.body.appendChild(popup);
    }

    function closeLoadingPopup() {
        const popup = document.getElementById('loadingPopup');
        if (popup) popup.remove();
    }

    // ===== Job CRUD Functions =====
    function openAddJobModal() {
        document.getElementById('jobFormTitle').textContent = '<?php echo e(__("ats.add_job")); ?>';
        document.getElementById('jobId').value = '';
        document.getElementById('jobTitle').value = '';
        document.getElementById('jobDescription').value = '';
        document.getElementById('jobRequirements').value = '';
        document.getElementById('jobFormModal').classList.remove('hidden');
    }

    function editJob(jobId, title, description, requirements) {
        document.getElementById('jobFormTitle').textContent = '<?php echo e(__("ats.edit_job")); ?>';
        document.getElementById('jobId').value = jobId;
        document.getElementById('jobTitle').value = title;
        document.getElementById('jobDescription').value = description;
        document.getElementById('jobRequirements').value = requirements || '';
        document.getElementById('jobFormModal').classList.remove('hidden');
    }

    function closeJobFormModal() {
        document.getElementById('jobFormModal').classList.add('hidden');
    }

    document.getElementById('jobForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const jobId = document.getElementById('jobId').value;
        const title = document.getElementById('jobTitle').value;
        const description = document.getElementById('jobDescription').value;
        const requirements = document.getElementById('jobRequirements').value;

        const url = jobId ? `/dashboard/hr/ats/jobs/${jobId}` : '/dashboard/hr/ats/jobs/create';
        const method = jobId ? 'PUT' : 'POST';

        showLoadingPopup('<?php echo e(__("ats.saving_job")); ?>', '<?php echo e(__("ats.saving_job_desc")); ?>');

        try {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    title,
                    description,
                    requirements
                })
            });

            const data = await response.json();
            closeLoadingPopup();
            closeJobFormModal();

            if (data.success) {
                showSuccessPopup('<?php echo e(__("ats.job_saved")); ?>', data.message);
                setTimeout(() => location.reload(), 1500);
            } else {
                showErrorPopup('<?php echo e(__("ats.error")); ?>', data.message);
            }
        } catch (error) {
            closeLoadingPopup();
            console.error('Error:', error);
            showErrorPopup('<?php echo e(__("ats.error")); ?>', '<?php echo e(__("ats.job_save_error")); ?>');
        }
    });

    function deleteJob(jobId, jobTitle) {
        showConfirmPopup(
            '<?php echo e(__("ats.delete_job")); ?>',
            `<?php echo e(__("ats.confirm_delete_job")); ?> "${jobTitle}"؟`,
            '<?php echo e(__("ats.delete")); ?>',
            async () => {
                try {
                    const response = await fetch(`/dashboard/hr/ats/jobs/${jobId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });

                    const data = await response.json();

                    if (data.success) {
                        showSuccessPopup('<?php echo e(__("ats.job_deleted")); ?>', data.message);
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showErrorPopup('<?php echo e(__("ats.error")); ?>', '<?php echo e(__("ats.job_delete_error")); ?>');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showErrorPopup('<?php echo e(__("ats.error")); ?>', '<?php echo e(__("ats.job_delete_error")); ?>');
                }
            }
        );
    }
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/hr/ats/index.blade.php ENDPATH**/ ?>