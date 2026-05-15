<?php $__env->startSection('title', __('ats.title_ats')); ?>
<?php $__env->startSection('page_title', __('ats.page_title_ats')); ?>

<?php $__env->startSection('content'); ?>
<?php
    $atsRoutePrefix = auth()->user()?->hasRole(['admin', 'super-admin']) ? 'admin.ats' : 'hr.ats';
?>
<div class="ats-page">

    
    <div class="ats-stats">
        <div class="ats-stat" data-accent="teal">
            <div class="ats-stat__icon"><i class="fa-solid fa-users"></i></div>
            <div class="ats-stat__body">
                <span class="ats-stat__label"><?php echo e(__("ats.total_applicants")); ?></span>
                <span class="ats-stat__value num-font"><?php echo e($stats['total']); ?></span>
            </div>
        </div>

        <div class="ats-stat" data-accent="blue">
            <div class="ats-stat__icon"><i class="fa-solid fa-user-plus"></i></div>
            <div class="ats-stat__body">
                <span class="ats-stat__label"><?php echo e(__("ats.statuses.new")); ?></span>
                <span class="ats-stat__value num-font"><?php echo e($stats['new']); ?></span>
            </div>
        </div>

        <div class="ats-stat" data-accent="amber">
            <div class="ats-stat__icon"><i class="fa-solid fa-eye"></i></div>
            <div class="ats-stat__body">
                <span class="ats-stat__label"><?php echo e(__("ats.statuses.reviewing")); ?></span>
                <span class="ats-stat__value num-font"><?php echo e($stats['reviewing']); ?></span>
            </div>
        </div>

        <div class="ats-stat" data-accent="emerald">
            <div class="ats-stat__icon"><i class="fa-solid fa-star"></i></div>
            <div class="ats-stat__body">
                <span class="ats-stat__label"><?php echo e(__("ats.statuses.shortlisted")); ?></span>
                <span class="ats-stat__value num-font"><?php echo e($stats['shortlisted']); ?></span>
            </div>
        </div>

        <div class="ats-stat" data-accent="red">
            <div class="ats-stat__icon"><i class="fa-solid fa-times-circle"></i></div>
            <div class="ats-stat__body">
                <span class="ats-stat__label"><?php echo e(__("ats.statuses.rejected")); ?></span>
                <span class="ats-stat__value num-font"><?php echo e($stats['rejected']); ?></span>
            </div>
        </div>

        <div class="ats-stat" data-accent="violet">
            <div class="ats-stat__icon"><i class="fa-solid fa-robot"></i></div>
            <div class="ats-stat__body">
                <span class="ats-stat__label"><?php echo e(__("ats.avg_ai_score")); ?></span>
                <span class="ats-stat__value num-font"><?php echo e(number_format($stats['avg_score'], 1)); ?></span>
            </div>
        </div>
    </div>

    
    <section class="ats-section">
        <div class="ats-section__head">
            <div>
                <h2 class="ats-section__title"><?php echo e(__("ats.available_jobs")); ?></h2>
                <p class="ats-section__sub"><?php echo e(__("ats.manage_jobs")); ?></p>
            </div>
            <button onclick="openAddJobModal()" class="ats-btn ats-btn--success">
                <i class="fa-solid fa-plus"></i>
                <?php echo e(__("ats.add_job")); ?>

            </button>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jobs->count() > 0): ?>
        <div class="ats-jobs">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <article class="ats-job" data-job-id="<?php echo e($job->id); ?>">
                <div class="ats-job__top">
                    <h3 class="ats-job__title"><?php echo e($job->title); ?></h3>
                    <div class="ats-job__actions">
                        <button onclick="editJob(<?php echo e($job->id); ?>, '<?php echo e(addslashes($job->title)); ?>', '<?php echo e(addslashes($job->description)); ?>', '<?php echo e(addslashes($job->requirements ?? '')); ?>')"
                            class="ats-icon-btn ats-icon-btn--warn" title="<?php echo e(__('ats.edit')); ?>">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button onclick="deleteJob(<?php echo e($job->id); ?>, '<?php echo e(addslashes($job->title)); ?>')"
                            class="ats-icon-btn ats-icon-btn--danger" title="<?php echo e(__('ats.delete')); ?>">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </div>
                <p class="ats-job__desc"><?php echo e(Str::limit($job->description, 100)); ?></p>
                <div class="ats-job__bottom">
                    <div class="ats-job__meta">
                        <span><i class="fa-solid fa-users"></i> <?php echo e(\App\Models\Applicant::where('position', $job->title)->count()); ?> <?php echo e(__("ats.applicant_count")); ?></span>
                        <span><i class="fa-regular fa-calendar"></i> <?php echo e($job->created_at ? $job->created_at->diffForHumans() : 'منذ يوم'); ?></span>
                    </div>
                    <button onclick="showJobDetailsModal(0, '<?php echo e(addslashes($job->title)); ?>', '<?php echo e(addslashes($job->description)); ?>', '<?php echo e(addslashes($job->requirements ?? '')); ?>', '', '', '', 0, 0, '')"
                        class="ats-btn ats-btn--primary ats-btn--sm">
                        <i class="fa-solid fa-eye"></i>
                        <?php echo e(__("ats.view")); ?>

                    </button>
                </div>
            </article>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
        <?php else: ?>
        <div class="ats-empty">
            <div class="ats-empty__icon"><i class="fa-solid fa-briefcase"></i></div>
            <p class="ats-empty__title"><?php echo e(__("ats.no_jobs_available")); ?></p>
            <p class="ats-empty__text"><?php echo e(__("ats.start_by_adding_job")); ?></p>
            <button onclick="openAddJobModal()" class="ats-btn ats-btn--success" style="margin-top: 1rem;">
                <i class="fa-solid fa-plus"></i>
                <?php echo e(__("ats.add_job")); ?>

            </button>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </section>

    
    <section class="ats-section">
        <div class="ats-section__head">
            <div>
                <h2 class="ats-section__title"><?php echo e(__("ats.applicants_list")); ?></h2>
                <p class="ats-section__sub"><?php echo e(__("ats.manage_applicants")); ?></p>
            </div>
        </div>

        
        <div class="ats-filters">
            <div class="ats-filters__search">
                <i class="fa-solid fa-magnifying-glass ats-filters__search-icon"></i>
                <input type="text" id="searchInput" placeholder="<?php echo e(__('ats.search_placeholder')); ?>" class="ats-filters__input">
            </div>
            <select id="statusFilter" class="ats-filters__select">
                <option value=""><?php echo e(__("ats.all_statuses")); ?></option>
                <option value="new"><?php echo e(__("ats.statuses.new")); ?></option>
                <option value="reviewing"><?php echo e(__("ats.statuses.reviewing")); ?></option>
                <option value="shortlisted"><?php echo e(__("ats.statuses.shortlisted")); ?></option>
                <option value="interview"><?php echo e(__("ats.statuses.interview")); ?></option>
                <option value="rejected"><?php echo e(__("ats.statuses.rejected")); ?></option>
                <option value="hired"><?php echo e(__("ats.statuses.hired")); ?></option>
            </select>
        </div>
    </section>

    
    <div class="ats-table-wrap">
        <div class="ats-table-scroll">
            <table class="ats-table">
                <thead>
                    <tr>
                        <th class="text-right"><?php echo e(__("ats.applicant_name")); ?></th>
                        <th><?php echo e(__("ats.applicant_phone")); ?></th>
                        <th><?php echo e(__("ats.applicant_email")); ?></th>
                        <th><?php echo e(__("ats.position")); ?></th>
                        <th><?php echo e(__("ats.applied_date")); ?></th>
                        <th><?php echo e(__("ats.match_percentage")); ?></th>
                        <th><?php echo e(__("ats.ai_score")); ?></th>
                        <th><?php echo e(__("ats.status")); ?></th>
                        <th><?php echo e(__("ats.actions")); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $applicants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $applicant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tr>
                        <td>
                            <div class="ats-applicant">
                                <div class="ats-applicant__avatar"><?php echo e(strtoupper(mb_substr($applicant->name, 0, 2))); ?></div>
                                <span class="ats-applicant__name"><?php echo e($applicant->name); ?></span>
                            </div>
                        </td>
                        <td><span class="num-font"><?php echo e($applicant->phone ?? '-'); ?></span></td>
                        <td><span class="ats-muted"><?php echo e($applicant->email); ?></span></td>
                        <td><span class="ats-position-tag"><?php echo e($applicant->position); ?></span></td>
                        <td><span class="ats-muted num-font"><?php echo e($applicant->applied_at ? $applicant->applied_at->format('d/m/Y') : '-'); ?></span></td>
                        <td>
                            <div class="ats-match">
                                <div class="ats-match__bar">
                                    <div class="ats-match__fill <?php echo e($applicant->match_percentage >= 70 ? 'ats-match--high' : ($applicant->match_percentage >= 50 ? 'ats-match--mid' : 'ats-match--low')); ?>"
                                        style="width: <?php echo e($applicant->match_percentage); ?>%"></div>
                                </div>
                                <span class="ats-match__text num-font"><?php echo e($applicant->match_percentage); ?>%</span>
                            </div>
                        </td>
                        <td>
                            <div class="ats-ai">
                                <span class="ats-ai__badge <?php echo e($applicant->ai_score >= 80 ? 'ats-ai--high' : ($applicant->ai_score >= 60 ? 'ats-ai--mid' : 'ats-ai--low')); ?> num-font">
                                    <?php echo e($applicant->ai_score); ?>

                                </span>
                                <i class="fa-solid fa-robot ats-ai__icon" title="<?php echo e(__('ats.ai_score')); ?>"></i>
                            </div>
                        </td>
                        <td>
                            <span class="ats-badge ats-badge--<?php echo e($applicant->status); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch($applicant->status):
                                    case ('new'): ?> <i class="fa-solid fa-circle-dot"></i> <?php echo e(__("ats.statuses.new")); ?> <?php break; ?>
                                    <?php case ('reviewing'): ?> <i class="fa-solid fa-eye"></i> <?php echo e(__("ats.statuses.reviewing")); ?> <?php break; ?>
                                    <?php case ('shortlisted'): ?> <i class="fa-solid fa-star"></i> <?php echo e(__("ats.statuses.shortlisted")); ?> <?php break; ?>
                                    <?php case ('interview'): ?> <i class="fa-solid fa-calendar"></i> <?php echo e(__("ats.statuses.interview")); ?> <?php break; ?>
                                    <?php case ('rejected'): ?> <i class="fa-solid fa-times"></i> <?php echo e(__("ats.statuses.rejected")); ?> <?php break; ?>
                                    <?php case ('hired'): ?> <i class="fa-solid fa-check-circle"></i> <?php echo e(__("ats.statuses.hired")); ?> <?php break; ?>
                                <?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                        </td>
                        <td>
                            <div class="ats-row-actions">
                                <button onclick="showJobDetailsModal(<?php echo e($applicant->id); ?>, '<?php echo e(addslashes($applicant->position)); ?>', '<?php echo e(addslashes($applicant->name)); ?>', '<?php echo e($applicant->email); ?>', '<?php echo e($applicant->phone ?? ''); ?>', '<?php echo e($applicant->status); ?>', <?php echo e($applicant->ai_score ?? 0); ?>, <?php echo e($applicant->match_percentage ?? 0); ?>, '<?php echo e($applicant->applied_at ? $applicant->applied_at->format('d/m/Y') : ''); ?>', '')"
                                    class="ats-icon-btn ats-icon-btn--view" title="<?php echo e(__('ats.view_details')); ?>">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicant->resume_path): ?>
                                <a href="<?php echo e(route($atsRoutePrefix . '.resume', $applicant->id)); ?>" class="ats-icon-btn ats-icon-btn--info" title="<?php echo e(__('ats.download_resume')); ?>">
                                    <i class="fa-solid fa-download"></i>
                                </a>
                                <?php else: ?>
                                <button onclick="uploadResume(<?php echo e($applicant->id); ?>)" class="ats-icon-btn ats-icon-btn--success" title="<?php echo e(__('ats.upload_resume')); ?>">
                                    <i class="fa-solid fa-upload"></i>
                                </button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <button onclick="analyzeApplicant(<?php echo e($applicant->id); ?>)"
                                    class="ats-icon-btn ats-icon-btn--purple" title="<?php echo e(__('ats.analyze_by_ai')); ?>"
                                    <?php echo e(!$applicant->resume_path ? 'disabled' : ''); ?>>
                                    <i class="fa-solid fa-robot"></i>
                                </button>
                                <button onclick="updateStatus(<?php echo e($applicant->id); ?>)" class="ats-icon-btn ats-icon-btn--warn" title="<?php echo e(__('ats.update_status')); ?>">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>
                                <button onclick="deleteApplicant(<?php echo e($applicant->id); ?>)" class="ats-icon-btn ats-icon-btn--danger" title="<?php echo e(__('ats.delete')); ?>">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="9">
                            <div class="ats-empty">
                                <div class="ats-empty__icon"><i class="fa-solid fa-users-slash"></i></div>
                                <p class="ats-empty__title"><?php echo e(__("ats.no_applicants")); ?></p>
                                <p class="ats-empty__text"><?php echo e(__("ats.no_applicants_recorded")); ?></p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicants->hasPages()): ?>
        <div class="ats-pagination">
            <span class="ats-pagination__info">
                <?php echo e(__("ats.showing")); ?> <?php echo e($applicants->firstItem()); ?> <?php echo e(__("ats.to")); ?> <?php echo e($applicants->lastItem()); ?> <?php echo e(__("ats.of")); ?> <?php echo e($applicants->total()); ?> <?php echo e(__("ats.applicant_count")); ?>

            </span>
            <div class="ats-pagination__btns">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicants->onFirstPage()): ?>
                <button disabled class="ats-pg disabled"><i class="fa-solid fa-chevron-right text-xs"></i></button>
                <?php else: ?>
                <a href="<?php echo e($applicants->previousPageUrl()); ?>" class="ats-pg"><i class="fa-solid fa-chevron-right text-xs"></i></a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= $applicants->lastPage(); $i++): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i == $applicants->currentPage()): ?>
                    <button class="ats-pg active"><?php echo e($i); ?></button>
                    <?php else: ?>
                    <a href="<?php echo e($applicants->url($i)); ?>" class="ats-pg"><?php echo e($i); ?></a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicants->hasMorePages()): ?>
                <a href="<?php echo e($applicants->nextPageUrl()); ?>" class="ats-pg"><i class="fa-solid fa-chevron-left text-xs"></i></a>
                <?php else: ?>
                <button disabled class="ats-pg disabled"><i class="fa-solid fa-chevron-left text-xs"></i></button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

</div>


<div id="jobDetailsModal" class="ats-modal hidden">
    <div class="ats-modal__backdrop" onclick="closeJobDetailsModal()"></div>
    <div class="ats-modal__panel" style="max-width: 600px;">
        <div class="ats-modal__head">
            <h3 id="jobModalTitle"><?php echo e(__("ats.details")); ?></h3>
            <button onclick="closeJobDetailsModal()" class="ats-modal__close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="ats-modal__body">
            <div class="job-details-grid"></div>
            <div class="ats-modal__foot" style="margin-top: 1.5rem;">
                <button type="button" onclick="closeJobDetailsModal()" class="ats-btn ats-btn--ghost" style="flex: 1;">
                    <?php echo e(__("ats.close")); ?>

                </button>
            </div>
        </div>
    </div>
</div>


<div id="jobFormModal" class="ats-modal hidden">
    <div class="ats-modal__backdrop" onclick="closeJobFormModal()"></div>
    <div class="ats-modal__panel" style="max-width: 640px;">
        <div class="ats-modal__head">
            <h3 id="jobFormTitle"><?php echo e(__("ats.add_job")); ?></h3>
            <button onclick="closeJobFormModal()" class="ats-modal__close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="jobForm" class="ats-modal__body">
            <input type="hidden" id="jobId">
            <div class="ats-field">
                <label class="ats-field__label"><?php echo e(__("ats.job_title_label")); ?> *</label>
                <input type="text" id="jobTitle" class="ats-field__input" required placeholder="<?php echo e(__('ats.job_title_placeholder')); ?>">
            </div>
            <div class="ats-field">
                <label class="ats-field__label"><?php echo e(__("ats.job_description_label")); ?> *</label>
                <textarea id="jobDescription" rows="4" class="ats-field__input ats-field__textarea" required placeholder="<?php echo e(__('ats.job_description_placeholder')); ?>"></textarea>
            </div>
            <div class="ats-field">
                <label class="ats-field__label"><?php echo e(__("ats.job_requirements_label")); ?></label>
                <textarea id="jobRequirements" rows="3" class="ats-field__input ats-field__textarea" placeholder="<?php echo e(__('ats.job_requirements_placeholder')); ?>"></textarea>
            </div>
            <div class="ats-modal__foot">
                <button type="submit" class="ats-btn ats-btn--primary">
                    <i class="fa-solid fa-save"></i> <?php echo e(__("ats.save")); ?>

                </button>
                <button type="button" onclick="closeJobFormModal()" class="ats-btn ats-btn--ghost">
                    <?php echo e(__("ats.cancel")); ?>

                </button>
            </div>
        </form>
    </div>
</div>


<div id="statusModal" class="ats-modal hidden">
    <div class="ats-modal__backdrop" onclick="closeModal()"></div>
    <div class="ats-modal__panel">
        <div class="ats-modal__head">
            <h3><?php echo e(__("ats.update_applicant_status")); ?></h3>
            <button onclick="closeModal()" class="ats-modal__close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="statusForm" class="ats-modal__body">
            <input type="hidden" id="applicantId">
            <div class="ats-field">
                <label class="ats-field__label"><?php echo e(__("ats.status")); ?></label>
                <select id="newStatus" class="ats-field__input">
                    <option value="new"><?php echo e(__("ats.statuses.new")); ?></option>
                    <option value="reviewing"><?php echo e(__("ats.statuses.reviewing")); ?></option>
                    <option value="shortlisted"><?php echo e(__("ats.statuses.shortlisted")); ?></option>
                    <option value="interview"><?php echo e(__("ats.statuses.interview")); ?></option>
                    <option value="rejected"><?php echo e(__("ats.statuses.rejected")); ?></option>
                    <option value="hired"><?php echo e(__("ats.statuses.hired")); ?></option>
                </select>
            </div>
            <div class="ats-field">
                <label class="ats-field__label"><?php echo e(__("ats.notes")); ?></label>
                <textarea id="notes" rows="3" class="ats-field__input ats-field__textarea"></textarea>
            </div>
            <div class="ats-modal__foot">
                <button type="submit" class="ats-btn ats-btn--primary">
                    <i class="fa-solid fa-save"></i> <?php echo e(__("ats.save")); ?>

                </button>
                <button type="button" onclick="closeModal()" class="ats-btn ats-btn--ghost">
                    <?php echo e(__("ats.cancel")); ?>

                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* ╔══════════════════════════════════════════╗
       ║         ATS PAGE — CLEAN REDESIGN       ║
       ╚══════════════════════════════════════════╝ */

    :root {
        --ats-primary: #00838f;
        --ats-primary-dark: #006570;
        --ats-primary-light: #e0f4f5;
        --ats-text: #1e293b;
        --ats-text-secondary: #64748b;
        --ats-text-muted: #94a3b8;
        --ats-bg: #f8fafc;
        --ats-card: #ffffff;
        --ats-border: #e2e8f0;
        --ats-border-light: #f1f5f9;
        --ats-success: #10b981;
        --ats-danger: #ef4444;
        --ats-warning: #f59e0b;
        --ats-info: #3b82f6;
        --ats-purple: #8b5cf6;
        --ats-radius: 14px;
        --ats-radius-sm: 10px;
        --ats-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 1px 2px rgba(0,0,0,0.02);
        --ats-shadow-md: 0 4px 12px rgba(0,0,0,0.06);
    }

    .ats-page {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    /* ═══ STATS ═══ */
    .ats-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 0.875rem;
    }

    .ats-stat {
        background: var(--ats-card);
        border: 1px solid var(--ats-border);
        border-radius: var(--ats-radius);
        padding: 1.125rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.875rem;
        box-shadow: var(--ats-shadow);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .ats-stat:hover {
        transform: translateY(-2px);
        box-shadow: var(--ats-shadow-md);
    }

    .ats-stat__icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .ats-stat[data-accent="teal"]  .ats-stat__icon { background: #e0f4f5; color: #00838f; }
    .ats-stat[data-accent="blue"]  .ats-stat__icon { background: #dbeafe; color: #2563eb; }
    .ats-stat[data-accent="amber"] .ats-stat__icon { background: #fef3c7; color: #d97706; }
    .ats-stat[data-accent="emerald"] .ats-stat__icon { background: #d1fae5; color: #059669; }
    .ats-stat[data-accent="red"]   .ats-stat__icon { background: #fee2e2; color: #dc2626; }
    .ats-stat[data-accent="violet"] .ats-stat__icon { background: #ede9fe; color: #7c3aed; }

    .ats-stat__body { flex: 1; min-width: 0; }

    .ats-stat__label {
        display: block;
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--ats-text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-bottom: 4px;
    }

    .ats-stat__value {
        display: block;
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--ats-text);
        line-height: 1;
    }

    /* ═══ SECTION CARD ═══ */
    .ats-section {
        background: var(--ats-card);
        border: 1px solid var(--ats-border);
        border-radius: var(--ats-radius);
        padding: 1.5rem;
        box-shadow: var(--ats-shadow);
    }

    .ats-section__head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .ats-section__title {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--ats-text);
        margin: 0;
    }

    .ats-section__sub {
        font-size: 0.8rem;
        color: var(--ats-primary);
        font-weight: 500;
        margin: 2px 0 0;
    }

    /* ═══ BUTTONS ═══ */
    .ats-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border: none;
        border-radius: var(--ats-radius-sm);
        font-weight: 700;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.2s ease;
        font-family: inherit;
        white-space: nowrap;
    }

    .ats-btn--primary {
        background: var(--ats-primary);
        color: #fff;
    }
    .ats-btn--primary:hover { background: var(--ats-primary-dark); }

    .ats-btn--success {
        background: var(--ats-success);
        color: #fff;
    }
    .ats-btn--success:hover { background: #059669; }

    .ats-btn--ghost {
        background: var(--ats-border-light);
        color: var(--ats-text-secondary);
    }
    .ats-btn--ghost:hover { background: var(--ats-border); color: var(--ats-text); }

    .ats-btn--sm {
        padding: 7px 14px;
        font-size: 0.8rem;
    }

    .ats-btn--danger {
        background: var(--ats-danger);
        color: #fff;
    }
    .ats-btn--danger:hover { background: #dc2626; }

    /* ═══ ICON BUTTONS ═══ */
    .ats-icon-btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-size: 0.82rem;
        background: transparent;
        text-decoration: none;
        transition: background 0.15s ease, color 0.15s ease;
    }
    .ats-icon-btn:disabled { opacity: 0.35; cursor: not-allowed; }
    .ats-icon-btn--view   { color: var(--ats-primary); }
    .ats-icon-btn--view:hover { background: var(--ats-primary-light); }
    .ats-icon-btn--info   { color: var(--ats-info); }
    .ats-icon-btn--info:hover { background: #dbeafe; }
    .ats-icon-btn--success { color: var(--ats-success); }
    .ats-icon-btn--success:hover { background: #d1fae5; }
    .ats-icon-btn--purple { color: var(--ats-purple); }
    .ats-icon-btn--purple:hover { background: #ede9fe; }
    .ats-icon-btn--warn   { color: var(--ats-warning); }
    .ats-icon-btn--warn:hover { background: #fef3c7; }
    .ats-icon-btn--danger { color: var(--ats-danger); }
    .ats-icon-btn--danger:hover { background: #fee2e2; }

    /* ═══ JOBS GRID ═══ */
    .ats-jobs {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1rem;
    }

    .ats-job {
        border: 1px solid var(--ats-border);
        border-radius: var(--ats-radius);
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .ats-job:hover {
        border-color: var(--ats-primary);
        box-shadow: 0 4px 16px rgba(0, 131, 143, 0.08);
    }

    .ats-job__top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
    }

    .ats-job__title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--ats-text);
        margin: 0;
        flex: 1;
        line-height: 1.4;
    }

    .ats-job__actions { display: flex; gap: 4px; }

    .ats-job__desc {
        font-size: 0.82rem;
        color: var(--ats-text-secondary);
        line-height: 1.65;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .ats-job__bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding-top: 0.75rem;
        border-top: 1px solid var(--ats-border-light);
    }

    .ats-job__meta {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .ats-job__meta span {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.72rem;
        color: var(--ats-text-muted);
    }

    .ats-job__meta i { color: var(--ats-primary); font-size: 0.68rem; }

    /* ═══ FILTERS ═══ */
    .ats-filters {
        display: flex;
        gap: 0.75rem;
        align-items: stretch;
    }

    .ats-filters__search {
        flex: 1;
        position: relative;
    }

    .ats-filters__search-icon {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        color: var(--ats-text-muted);
        font-size: 0.82rem;
        pointer-events: none;
    }

    [dir="rtl"] .ats-filters__search-icon { right: 14px; }
    [dir="ltr"] .ats-filters__search-icon { left: 14px; }

    .ats-filters__input {
        width: 100%;
        border: 1.5px solid var(--ats-border);
        border-radius: var(--ats-radius-sm);
        padding: 10px 14px;
        font-size: 0.85rem;
        color: var(--ats-text);
        background: var(--ats-card);
        font-family: inherit;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    [dir="rtl"] .ats-filters__input { padding-right: 40px; }
    [dir="ltr"] .ats-filters__input { padding-left: 40px; }

    .ats-filters__input:focus {
        border-color: var(--ats-primary);
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.08);
        outline: none;
    }

    .ats-filters__select {
        min-width: 180px;
        border: 1.5px solid var(--ats-border);
        border-radius: var(--ats-radius-sm);
        padding: 10px 14px;
        font-size: 0.85rem;
        color: var(--ats-text);
        background: var(--ats-card);
        font-family: inherit;
        cursor: pointer;
        transition: border-color 0.2s ease;
    }

    .ats-filters__select:focus {
        border-color: var(--ats-primary);
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.08);
        outline: none;
    }

    /* ═══ TABLE ═══ */
    .ats-table-wrap {
        background: var(--ats-card);
        border: 1px solid var(--ats-border);
        border-radius: var(--ats-radius);
        box-shadow: var(--ats-shadow);
        overflow: hidden;
    }

    .ats-table-scroll { overflow-x: auto; }

    .ats-table {
        width: 100%;
        border-collapse: collapse;
        text-align: right;
    }

    .ats-table thead {
        background: var(--ats-bg);
        border-bottom: 1px solid var(--ats-border);
    }

    .ats-table thead th {
        padding: 12px 16px;
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--ats-text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.6px;
        text-align: center;
        white-space: nowrap;
    }

    .ats-table tbody tr {
        border-bottom: 1px solid var(--ats-border-light);
        transition: background 0.15s ease;
    }

    .ats-table tbody tr:last-child { border-bottom: none; }
    .ats-table tbody tr:hover { background: #f0fdf9; }

    .ats-table tbody td {
        padding: 12px 16px;
        vertical-align: middle;
        text-align: center;
    }

    /* ═══ Table Cells ═══ */
    .ats-applicant {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
    }

    .ats-applicant__avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--ats-primary-light);
        color: var(--ats-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.7rem;
        flex-shrink: 0;
    }

    .ats-applicant__name {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--ats-text);
    }

    .ats-muted { font-size: 0.82rem; color: var(--ats-text-secondary); }

    .ats-position-tag {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--ats-text);
    }

    .ats-row-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        opacity: 0.4;
        transition: opacity 0.2s ease;
    }
    .ats-table tbody tr:hover .ats-row-actions { opacity: 1; }

    /* ═══ Status Badges ═══ */
    .ats-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .ats-badge--new        { background: #dbeafe; color: #1e40af; }
    .ats-badge--reviewing  { background: #fef3c7; color: #92400e; }
    .ats-badge--shortlisted { background: #d1fae5; color: #065f46; }
    .ats-badge--interview  { background: #e0e7ff; color: #3730a3; }
    .ats-badge--rejected   { background: #fee2e2; color: #991b1b; }
    .ats-badge--hired      { background: #d1fae5; color: #065f46; }

    /* ═══ AI Score ═══ */
    .ats-ai {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .ats-ai__badge {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.78rem;
    }

    .ats-ai--high { background: #d1fae5; color: #065f46; border: 2px solid #6ee7b7; }
    .ats-ai--mid  { background: #fef3c7; color: #92400e; border: 2px solid #fcd34d; }
    .ats-ai--low  { background: #fee2e2; color: #991b1b; border: 2px solid #fca5a5; }

    .ats-ai__icon { color: var(--ats-purple); font-size: 0.78rem; }

    /* ═══ Match Bar ═══ */
    .ats-match {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .ats-match__bar {
        width: 56px;
        height: 5px;
        background: #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
    }

    .ats-match__fill {
        height: 100%;
        border-radius: 10px;
        transition: width 0.5s ease;
    }

    .ats-match--high { background: var(--ats-success); }
    .ats-match--mid  { background: var(--ats-warning); }
    .ats-match--low  { background: var(--ats-danger); }

    .ats-match__text { font-size: 0.78rem; font-weight: 700; color: var(--ats-text-secondary); }

    /* ═══ PAGINATION ═══ */
    .ats-pagination {
        padding: 12px 16px;
        border-top: 1px solid var(--ats-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--ats-bg);
    }

    .ats-pagination__info { font-size: 0.75rem; color: var(--ats-text-secondary); font-weight: 600; }

    .ats-pagination__btns { display: flex; gap: 4px; }

    .ats-pg {
        min-width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: 1px solid var(--ats-border);
        background: var(--ats-card);
        color: var(--ats-text-secondary);
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none;
        font-family: 'Inter', sans-serif;
    }

    .ats-pg:hover:not(.active):not(.disabled) {
        border-color: var(--ats-primary);
        color: var(--ats-primary);
        background: var(--ats-primary-light);
    }

    .ats-pg.active {
        background: var(--ats-primary);
        color: #fff;
        border-color: var(--ats-primary);
    }

    .ats-pg.disabled { opacity: 0.3; cursor: not-allowed; }

    /* ═══ EMPTY STATE ═══ */
    .ats-empty {
        padding: 3rem 2rem;
        text-align: center;
    }

    .ats-empty__icon {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: var(--ats-primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
    }

    .ats-empty__icon i { font-size: 1.5rem; color: var(--ats-primary); }
    .ats-empty__title { font-size: 1rem; font-weight: 700; color: var(--ats-text-secondary); margin: 0 0 4px; }
    .ats-empty__text { font-size: 0.82rem; color: var(--ats-text-muted); margin: 0; }

    /* ═══ MODAL ═══ */
    .ats-modal {
        position: fixed;
        inset: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .ats-modal.hidden { display: none; }

    .ats-modal__backdrop {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(4px);
    }

    .ats-modal__panel {
        position: relative;
        background: var(--ats-card);
        border-radius: 16px;
        max-width: 480px;
        width: 100%;
        margin: 1rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        animation: atsSlideIn 0.25s ease-out;
    }

    @keyframes atsSlideIn {
        from { opacity: 0; transform: translateY(12px) scale(0.98); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .ats-modal__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--ats-border);
    }

    .ats-modal__head h3 {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--ats-text);
        margin: 0;
    }

    .ats-modal__close {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: none;
        background: var(--ats-border-light);
        color: var(--ats-text-secondary);
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .ats-modal__close:hover { background: #fee2e2; color: var(--ats-danger); }

    .ats-modal__body { padding: 1.5rem; }

    .ats-modal__foot {
        display: flex;
        gap: 10px;
        padding-top: 0.75rem;
    }

    .ats-modal__foot .ats-btn { flex: 1; justify-content: center; }

    /* ═══ FORM FIELDS ═══ */
    .ats-field { margin-bottom: 1.125rem; }

    .ats-field__label {
        display: block;
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--ats-text);
        margin-bottom: 6px;
    }

    .ats-field__input {
        width: 100%;
        border: 1.5px solid var(--ats-border);
        border-radius: var(--ats-radius-sm);
        padding: 10px 14px;
        font-size: 0.85rem;
        color: var(--ats-text);
        background: var(--ats-card);
        font-family: inherit;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .ats-field__input:focus {
        border-color: var(--ats-primary);
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.08);
        outline: none;
    }

    .ats-field__textarea {
        resize: vertical;
        min-height: 72px;
    }

    /* ═══ Job Details Modal Grid ═══ */
    .job-details-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .job-detail-item { display: flex; flex-direction: column; gap: 4px; }

    .job-detail-label {
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--ats-text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .job-detail-value {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--ats-text);
        margin: 0;
        padding: 8px 12px;
        background: var(--ats-bg);
        border-radius: 8px;
        border: 1px solid var(--ats-border);
    }

    /* ═══ POPUP SYSTEM (kept for JS compat) ═══ */
    .custom-popup-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.5);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
        animation: atsFadeIn 0.2s ease;
    }

    @keyframes atsFadeIn {
        from { opacity: 0; }
        to   { opacity: 1; }
    }

    .custom-popup {
        background: var(--ats-card);
        border-radius: 16px;
        padding: 2rem;
        max-width: 420px;
        width: 90%;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        animation: atsSlideIn 0.25s ease-out;
        text-align: center;
    }

    .popup-icon {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.25rem;
        font-size: 1.75rem;
    }

    .warning-icon { background: #fef3c7; color: #d97706; }
    .success-icon { background: #d1fae5; color: #059669; }
    .error-icon   { background: #fee2e2; color: #dc2626; }
    .loading-icon { background: #dbeafe; color: #2563eb; }

    .popup-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--ats-text);
        margin: 0 0 0.5rem;
    }

    .popup-message {
        font-size: 0.88rem;
        color: var(--ats-text-secondary);
        margin: 0 0 1.25rem;
        line-height: 1.6;
    }

    .popup-buttons { display: flex; gap: 0.5rem; justify-content: center; }

    .popup-btn {
        padding: 10px 24px;
        border: none;
        border-radius: var(--ats-radius-sm);
        font-weight: 700;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.15s ease;
        font-family: inherit;
    }

    .popup-btn-confirm { background: var(--ats-warning); color: #fff; }
    .popup-btn-confirm:hover { background: #d97706; }
    .popup-btn-cancel { background: var(--ats-border-light); color: var(--ats-text-secondary); }
    .popup-btn-cancel:hover { background: var(--ats-border); }
    .popup-btn-primary { background: var(--ats-primary); color: #fff; }
    .popup-btn-primary:hover { background: var(--ats-primary-dark); }
    .popup-btn-danger { background: var(--ats-danger); color: #fff; }
    .popup-btn-danger:hover { background: #dc2626; }

    .loading-popup-overlay { pointer-events: none; }
    .loading-popup { pointer-events: auto; }

    /* ═══ RESPONSIVE ═══ */
    @media (max-width: 768px) {
        .ats-section__head { flex-direction: column; align-items: stretch; }
        .ats-filters { flex-direction: column; }
        .ats-filters__select { min-width: auto; }
        .ats-pagination { flex-direction: column; gap: 10px; text-align: center; }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const atsBaseUrl = <?php echo json_encode(auth()->user()?->hasRole(['admin', 'super-admin']) ? '/dashboard/admin/ats' : '/dashboard/hr/ats', 512) ?>;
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
            const response = await fetch(`${atsBaseUrl}/${applicantId}/status`, {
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

    // AI Analysis
    async function analyzeApplicant(applicantId) {
        showConfirmPopup(
            '<?php echo e(__("ats.analyze_resume")); ?>',
            '<?php echo e(__("ats.confirm_analyze_resume")); ?>',
            '<?php echo e(__("ats.analyze")); ?>',
            async () => {
                showLoadingPopup('<?php echo e(__("ats.analyzing_loading")); ?>', '<?php echo e(__("ats.analyzing_loading_desc")); ?>');

                try {
                    const response = await fetch(`${atsBaseUrl}/${applicantId}/analyze`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });

                    const data = await response.json();

                    if (data.success) {
                        showLoadingPopup('<?php echo e(__("ats.sent_success")); ?>', '<?php echo e(__("ats.processing_resume")); ?>');

                        let attempts = 0;
                        const maxAttempts = 24;

                        const pollInterval = setInterval(async () => {
                            attempts++;

                            try {
                                const checkResponse = await fetch(`${atsBaseUrl}/${applicantId}`, {
                                    headers: {
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                    }
                                });

                                if (checkResponse.ok) {
                                    const applicantData = await checkResponse.json();
                                    if (applicantData.ai_score && applicantData.ai_score > 0) {
                                        clearInterval(pollInterval);
                                        closeLoadingPopup();
                                        showSuccessPopup('<?php echo e(__("ats.analysis_complete")); ?>', `<?php echo e(__("ats.analysis_result")); ?> ${applicantData.ai_score}%`);
                                        setTimeout(() => location.reload(), 2000);
                                        return;
                                    }
                                }

                                if (attempts >= maxAttempts) {
                                    clearInterval(pollInterval);
                                    closeLoadingPopup();
                                    showSuccessPopup('<?php echo e(__("ats.processing")); ?>', '<?php echo e(__("ats.processing_longer")); ?>');
                                    setTimeout(() => location.reload(), 2000);
                                }
                            } catch (pollError) {
                                console.error('Polling error:', pollError);
                            }
                        }, 5000);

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

    // Resume upload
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
                const response = await fetch(`${atsBaseUrl}/${applicantId}/upload-resume`, {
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
                    const response = await fetch(`${atsBaseUrl}/${applicantId}`, {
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

    async function sendToN8n(applicantId) {
        analyzeApplicant(applicantId);
    }

    // Toast
    function showToast(message, type = 'info') {
        const colors = {
            success: 'var(--ats-success)',
            error: 'var(--ats-danger)',
            warning: 'var(--ats-warning)',
            info: 'var(--ats-info)'
        };

        const icons = {
            success: 'fa-check-circle',
            error: 'fa-times-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };

        const toast = document.createElement('div');
        toast.style.cssText = `
        position: fixed; top: 20px; left: 50%; transform: translateX(-50%);
        background: ${colors[type]}; color: white; padding: 14px 22px;
        border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        z-index: 10000; display: flex; align-items: center; gap: 10px;
        min-width: 280px; animation: atsToastIn 0.3s ease-out;
        font-family: 'Almarai', sans-serif; direction: rtl;
    `;

        toast.innerHTML = `
        <i class="fa-solid ${icons[type]}"></i>
        <span style="flex: 1;">${message}</span>
        <button onclick="this.parentElement.remove()" style="background: none; border: none; color: white; cursor: pointer; opacity: 0.8;">
            <i class="fa-solid fa-times"></i>
        </button>
    `;

        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    // Toast animation
    if (!document.getElementById('ats-toast-anim')) {
        const style = document.createElement('style');
        style.id = 'ats-toast-anim';
        style.textContent = `
        @keyframes atsToastIn {
            from { opacity: 0; transform: translate(-50%, -12px); }
            to   { opacity: 1; transform: translate(-50%, 0); }
        }
    `;
        document.head.appendChild(style);
    }

    // Search & filter
    document.getElementById('searchInput').addEventListener('input', filterTable);
    document.getElementById('statusFilter').addEventListener('change', filterTable);

    function filterTable() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const statusFilter = document.getElementById('statusFilter').value;
        const rows = document.querySelectorAll('.ats-table tbody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const badge = row.querySelector('.ats-badge');
            const status = badge ? Array.from(badge.classList).find(c => c.startsWith('ats-badge--'))?.replace('ats-badge--', '') : '';

            const matchesSearch = text.includes(searchTerm);
            const matchesStatus = !statusFilter || status === statusFilter;

            row.style.display = matchesSearch && matchesStatus ? '' : 'none';
        });
    }

    // Popup system
    function showConfirmPopup(title, message, confirmText, onConfirm) {
        const popup = document.createElement('div');
        popup.className = 'custom-popup-overlay';
        popup.innerHTML = `
        <div class="custom-popup">
            <div class="popup-icon warning-icon"><i class="fa-solid fa-exclamation-triangle"></i></div>
            <h3 class="popup-title">${title}</h3>
            <p class="popup-message">${message}</p>
            <div class="popup-buttons">
                <button class="popup-btn popup-btn-confirm" onclick="this.closest('.custom-popup-overlay').confirmAction()">${confirmText}</button>
                <button class="popup-btn popup-btn-cancel" onclick="this.closest('.custom-popup-overlay').remove()"><?php echo e(__("ats.cancel")); ?></button>
            </div>
        </div>
    `;
        popup.confirmAction = () => { popup.remove(); onConfirm(); };
        document.body.appendChild(popup);
    }

    function showSuccessPopup(title, message) {
        const popup = document.createElement('div');
        popup.className = 'custom-popup-overlay';
        popup.innerHTML = `
        <div class="custom-popup">
            <div class="popup-icon success-icon"><i class="fa-solid fa-check-circle"></i></div>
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
        <div class="custom-popup">
            <div class="popup-icon error-icon"><i class="fa-solid fa-times-circle"></i></div>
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
            <div class="popup-icon loading-icon"><i class="fa-solid fa-spinner fa-spin"></i></div>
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

    // Job CRUD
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

        const url = jobId ? `${atsBaseUrl}/jobs/${jobId}` : `${atsBaseUrl}/jobs/create`;
        const method = jobId ? 'PUT' : 'POST';

        showLoadingPopup('<?php echo e(__("ats.saving_job")); ?>', '<?php echo e(__("ats.saving_job_desc")); ?>');

        try {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ title, description, requirements })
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
                    const response = await fetch(`${atsBaseUrl}/jobs/${jobId}`, {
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

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/hr/ats/index.blade.php ENDPATH**/ ?>