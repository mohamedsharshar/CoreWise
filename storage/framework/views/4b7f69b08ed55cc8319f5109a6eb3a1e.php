

<?php $__env->startSection('title', __('home.careers.applying_for') . ' ' . $job->title); ?>

<?php $__env->startSection('content'); ?>

<!-- Header -->
<div class="custom-gradient-bg text-white py-8">
    <div class="max-w-4xl mx-auto px-4">
        <div class="mb-4">
            <a href="<?php echo e(route('careers.job', $job->id)); ?>" class="text-white hover:underline inline-flex items-center">
                <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                <?php echo e(__('home.careers.back_to_job_details')); ?>

            </a>
        </div>
        <div class="text-center">
            <h1 class="text-4xl font-bold mb-2">
                <i class="fa-solid fa-briefcase <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                <?php echo e(__('home.careers.applying_for')); ?> <?php echo e($job->title); ?>

            </h1>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($company): ?>
            <p class="text-xl opacity-90"><?php echo e($company->name); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <p class="mt-4 text-sm opacity-80">
                <i class="fa-solid fa-robot <?php echo e(app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1'); ?>"></i>
                <?php echo e(__('home.careers.ai_analysis_note')); ?>

            </p>
        </div>
    </div>
</div>

<!-- Progress Steps -->
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <div class="flex-1 flex items-center">
            <div class="step-circle active" id="step-circle-1">
                <i class="fa-solid fa-user"></i>
            </div>
            <div class="step-line" id="step-line-1"></div>
        </div>
        <div class="flex-1 flex items-center">
            <div class="step-circle" id="step-circle-2">
                <i class="fa-solid fa-file-pdf"></i>
            </div>
            <div class="step-line" id="step-line-2"></div>
        </div>
        <div class="flex-1 flex items-center">
            <div class="step-circle" id="step-circle-3">
                <i class="fa-solid fa-check"></i>
            </div>
        </div>
    </div>

    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-gray-800" id="step-title"><?php echo e(__('home.careers.step1_title')); ?></h2>
        <p class="text-gray-600 mt-2" id="step-description"><?php echo e(__('home.careers.step1_desc')); ?></p>
    </div>
</div>

<!-- Form -->
<div class="max-w-4xl mx-auto px-4 pb-12">
    <div class="bg-white rounded-2xl shadow-lg p-8">

        <form id="applicationForm" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <input type="hidden" name="company_id" value="<?php echo e($company->id ?? 1); ?>">
            <input type="hidden" name="position" value="<?php echo e($job->title); ?>">
            <input type="hidden" name="job_id" value="<?php echo e($job->id); ?>">

            <!-- Step 1: Personal Information -->
            <div class="form-step active" id="step-1">
                <!-- Name -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fa-solid fa-user text-teal-600 <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('home.careers.full_name')); ?>

                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" required
                        class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                        placeholder="<?php echo e(__('home.careers.name_placeholder')); ?>">
                </div>

                <!-- Email -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fa-solid fa-envelope text-teal-600 <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('home.careers.email')); ?>

                        <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" id="email" required
                        class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                        placeholder="example@email.com">
                    <div id="existingApplicationAlert" class="hidden mt-3 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-info-circle text-blue-600 mt-1"></i>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-blue-800 mb-1"><?php echo e(__('home.careers.already_applied_alert')); ?></p>
                                <p class="text-xs text-blue-700" id="existingApplicationMessage"></p>
                                <button type="button" onclick="loadExistingData()" class="mt-2 text-xs font-bold text-blue-600 hover:text-blue-800 underline">
                                    <?php echo e(__('home.careers.load_previous_data')); ?>

                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Phone -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fa-solid fa-phone text-teal-600 <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('home.careers.phone_number')); ?>

                        <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" name="phone" id="phone" required
                        class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                        placeholder="01234567890">
                </div>

                <div class="flex <?php echo e(app()->getLocale() == 'ar' ? 'justify-end' : 'justify-end'); ?>">
                    <button type="button" onclick="nextStep(2)" class="custom-gradient-bg text-white px-8 py-3 rounded-lg font-bold hover:opacity-90 transition">
                        <?php echo e(__('home.careers.next')); ?>

                        <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'left' : 'right'); ?> <?php echo e(app()->getLocale() == 'ar' ? 'mr-2' : 'ml-2'); ?>"></i>
                    </button>
                </div>
            </div>

            <!-- Step 2: Resume & Cover Letter -->
            <div class="form-step" id="step-2">
                <!-- Resume -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fa-solid fa-file-pdf text-teal-600 <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('home.careers.resume_cv')); ?>

                        <span class="text-red-500">*</span>
                    </label>
                    <div class="upload-area rounded-lg p-8 text-center cursor-pointer" id="uploadArea">
                        <input type="file" name="resume" id="resumeInput" accept=".pdf,.doc,.docx" required class="hidden">
                        <div id="uploadPlaceholder">
                            <i class="fa-solid fa-cloud-arrow-up text-5xl text-gray-300 mb-4"></i>
                            <p class="text-gray-600 font-bold mb-2"><?php echo e(__('home.careers.upload_resume')); ?></p>
                            <p class="text-sm text-gray-400"><?php echo e(__('home.careers.drag_drop')); ?></p>
                            <p class="text-xs text-gray-400 mt-2"><?php echo e(__('home.careers.file_types')); ?></p>
                        </div>
                        <div id="fileInfo" class="hidden">
                            <i class="fa-solid fa-file-pdf text-5xl text-teal-600 mb-4"></i>
                            <p class="text-gray-700 font-bold" id="fileName"></p>
                            <p class="text-sm text-gray-500" id="fileSize"></p>
                            <button type="button" onclick="removeFile()" class="mt-3 text-red-500 hover:text-red-700">
                                <i class="fa-solid fa-trash <?php echo e(app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1'); ?>"></i>
                                <?php echo e(__('home.careers.delete_file')); ?>

                            </button>
                        </div>
                    </div>
                </div>

                <!-- Cover Letter -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fa-solid fa-message text-teal-600 <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('home.careers.cover_letter')); ?>

                    </label>
                    <textarea name="cover_letter" id="cover_letter" rows="5"
                        class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                        placeholder="<?php echo e(__('home.careers.cover_letter_placeholder')); ?>"></textarea>
                </div>

                <div class="flex justify-between">
                    <button type="button" onclick="prevStep(1)" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-bold hover:bg-gray-300 transition">
                        <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> <?php echo e(app()->getLocale() == 'ar' ? 'mr-2' : 'ml-2'); ?>"></i>
                        <?php echo e(__('home.careers.previous')); ?>

                    </button>
                    <button type="button" onclick="nextStep(3)" class="custom-gradient-bg text-white px-8 py-3 rounded-lg font-bold hover:opacity-90 transition">
                        <?php echo e(__('home.careers.next')); ?>

                        <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'left' : 'right'); ?> <?php echo e(app()->getLocale() == 'ar' ? 'mr-2' : 'ml-2'); ?>"></i>
                    </button>
                </div>
            </div>

            <!-- Step 3: Review & Submit -->
            <div class="form-step" id="step-3">
                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4"><?php echo e(__('home.careers.review_data')); ?></h3>

                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-briefcase text-teal-600 mt-1"></i>
                            <div>
                                <p class="text-sm text-gray-500"><?php echo e(__('home.careers.position_label')); ?></p>
                                <p class="font-bold text-gray-800"><?php echo e($job->title); ?></p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-user text-teal-600 mt-1"></i>
                            <div>
                                <p class="text-sm text-gray-500"><?php echo e(__('home.careers.name_label')); ?></p>
                                <p class="font-bold text-gray-800" id="review-name">-</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-envelope text-teal-600 mt-1"></i>
                            <div>
                                <p class="text-sm text-gray-500"><?php echo e(__('home.careers.email_label')); ?></p>
                                <p class="font-bold text-gray-800" id="review-email">-</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-phone text-teal-600 mt-1"></i>
                            <div>
                                <p class="text-sm text-gray-500"><?php echo e(__('home.careers.phone_label')); ?></p>
                                <p class="font-bold text-gray-800" id="review-phone">-</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-file-pdf text-teal-600 mt-1"></i>
                            <div>
                                <p class="text-sm text-gray-500"><?php echo e(__('home.careers.resume_label')); ?></p>
                                <p class="font-bold text-gray-800" id="review-resume">-</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <p class="text-sm text-blue-800">
                        <i class="fa-solid fa-info-circle <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('home.careers.submit_note')); ?>

                    </p>
                    <p class="text-xs text-blue-700 mt-2">
                        <i class="fa-solid fa-edit <?php echo e(app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1'); ?>"></i>
                        <?php echo e(__('home.careers.edit_note')); ?>

                    </p>
                </div>

                <div class="flex justify-between gap-4">
                    <button type="button" onclick="prevStep(2)" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-bold hover:bg-gray-300 transition">
                        <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> <?php echo e(app()->getLocale() == 'ar' ? 'mr-2' : 'ml-2'); ?>"></i>
                        <?php echo e(__('home.careers.previous')); ?>

                    </button>

                    <div class="flex gap-3 flex-1">
                        <button type="submit" id="submitBtn"
                            class="flex-1 custom-gradient-bg text-white px-6 py-3 rounded-lg font-bold hover:opacity-90 transition">
                            <i class="fa-solid fa-paper-plane <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                            <?php echo e(__('home.careers.submit_application')); ?>

                        </button>

                        <button type="button" onclick="uploadToN8n()" id="uploadN8nBtn"
                            class="flex-1 bg-purple-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-purple-700 transition">
                            <i class="fa-solid fa-robot <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                            <?php echo e(__('home.careers.upload_for_analysis')); ?>

                        </button>
                    </div>
                </div>
            </div>

    </div>

    <!-- Loading -->
    <div class="loading fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50" id="loadingOverlay">
        <div class="bg-white rounded-2xl p-8 text-center max-w-md mx-4">
            <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-teal-600 mx-auto mb-4"></div>
            <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo e(__('home.careers.analyzing_resume')); ?></h3>
            <p class="text-gray-600"><?php echo e(__('home.careers.analyzing_desc')); ?></p>
        </div>
    </div>

    </form>

</div>
</div>

<script>
    const translations = {
        step1_title: <?php echo json_encode(__('home.careers.step1_title'), 15, 512) ?>,
        step1_desc: <?php echo json_encode(__('home.careers.step1_desc'), 15, 512) ?>,
        step2_title: <?php echo json_encode(__('home.careers.step2_title'), 15, 512) ?>,
        step2_desc: <?php echo json_encode(__('home.careers.step2_desc'), 15, 512) ?>,
        step3_title: <?php echo json_encode(__('home.careers.step3_title'), 15, 512) ?>,
        step3_desc: <?php echo json_encode(__('home.careers.step3_desc'), 15, 512) ?>,
        fill_required: <?php echo json_encode(__('home.careers.fill_required'), 15, 512) ?>,
        upload_resume_required: <?php echo json_encode(__('home.careers.upload_resume_required'), 15, 512) ?>,
        warning: <?php echo json_encode(__('home.careers.warning'), 15, 512) ?>,
        error: <?php echo json_encode(__('home.careers.error'), 15, 512) ?>,
        data_loaded: <?php echo json_encode(__('home.careers.data_loaded'), 15, 512) ?>,
        data_loaded_desc: <?php echo json_encode(__('home.careers.data_loaded_desc'), 15, 512) ?>,
        can_edit_msg: <?php echo json_encode(__('home.careers.can_edit_msg'), 15, 512) ?>,
        stage_prefix: <?php echo json_encode(__('home.careers.stage_prefix'), 15, 512) ?>,
        cannot_edit_stage: <?php echo json_encode(__('home.careers.cannot_edit_stage'), 15, 512) ?>,
        uploading: <?php echo json_encode(__('home.careers.uploading'), 15, 512) ?>,
        upload_success: <?php echo json_encode(__('home.careers.upload_success'), 15, 512) ?>,
        upload_success_desc: <?php echo json_encode(__('home.careers.upload_success_desc'), 15, 512) ?>,
        upload_error: <?php echo json_encode(__('home.careers.upload_error'), 15, 512) ?>,
        upload_for_analysis: <?php echo json_encode(__('home.careers.upload_for_analysis'), 15, 512) ?>,
        updated_title: <?php echo json_encode(__('home.careers.updated_title'), 15, 512) ?>,
        updated_desc: <?php echo json_encode(__('home.careers.updated_desc'), 15, 512) ?>,
        submitted_title: <?php echo json_encode(__('home.careers.submitted_title'), 15, 512) ?>,
        view_other_jobs: <?php echo json_encode(__('home.careers.view_other_jobs'), 15, 512) ?>,
        ok: <?php echo json_encode(__('home.careers.ok'), 15, 512) ?>,
        cannot_edit_title: <?php echo json_encode(__('home.careers.cannot_edit_title'), 15, 512) ?>,
        browse_other_jobs: <?php echo json_encode(__('home.careers.browse_other_jobs'), 15, 512) ?>,
        already_applied_title: <?php echo json_encode(__('home.careers.already_applied_title'), 15, 512) ?>,
        submit_error: <?php echo json_encode(__('home.careers.submit_error'), 15, 512) ?>,
        status_new: <?php echo json_encode(__('home.careers.status_new'), 15, 512) ?>,
        status_reviewing: <?php echo json_encode(__('home.careers.status_reviewing'), 15, 512) ?>,
        status_shortlisted: <?php echo json_encode(__('home.careers.status_shortlisted'), 15, 512) ?>,
        status_interview: <?php echo json_encode(__('home.careers.status_interview'), 15, 512) ?>,
        status_rejected: <?php echo json_encode(__('home.careers.status_rejected'), 15, 512) ?>,
        status_hired: <?php echo json_encode(__('home.careers.status_hired'), 15, 512) ?>,
    };

    let currentStep = 1;
    let existingApplicationData = null;

    // Check for existing application on email blur
    document.getElementById('email').addEventListener('blur', async function() {
        const email = this.value;
        const position = document.querySelector('input[name="position"]').value;

        if (!email || !position) return;

        try {
            const response = await fetch('<?php echo e(route("public.apply.check")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    email,
                    position
                })
            });

            const data = await response.json();

            if (data.exists) {
                existingApplicationData = data.application;
                const alert = document.getElementById('existingApplicationAlert');
                const message = document.getElementById('existingApplicationMessage');

                if (data.can_edit) {
                    message.textContent = translations.can_edit_msg;
                    alert.classList.remove('hidden');
                } else {
                    message.textContent = `${translations.stage_prefix}: ${getStatusText(data.status)}. ${translations.cannot_edit_stage}`;
                    alert.classList.remove('hidden');
                    alert.classList.remove('bg-blue-50', 'border-blue-200');
                    alert.classList.add('bg-yellow-50', 'border-yellow-200');
                    alert.querySelector('i').classList.remove('text-blue-600');
                    alert.querySelector('i').classList.add('text-yellow-600');
                    alert.querySelector('p').classList.remove('text-blue-800');
                    alert.querySelector('p').classList.add('text-yellow-800');
                    alert.querySelector('button').classList.add('hidden');
                }
            } else {
                document.getElementById('existingApplicationAlert').classList.add('hidden');
            }
        } catch (error) {
            console.error('Error checking application:', error);
        }
    });

    // Load existing data
    function loadExistingData() {
        if (!existingApplicationData) return;

        document.getElementById('name').value = existingApplicationData.name;
        document.getElementById('email').value = existingApplicationData.email;
        document.getElementById('phone').value = existingApplicationData.phone;
        document.getElementById('cover_letter').value = existingApplicationData.cover_letter || '';

        showToast('success', translations.data_loaded, translations.data_loaded_desc);

        document.getElementById('existingApplicationAlert').classList.add('hidden');
    }

    // Get status text
    function getStatusText(status) {
        const statuses = {
            'new': translations.status_new,
            'reviewing': translations.status_reviewing,
            'shortlisted': translations.status_shortlisted,
            'interview': translations.status_interview,
            'rejected': translations.status_rejected,
            'hired': translations.status_hired
        };
        return statuses[status] || status;
    }

    // Step Navigation
    function nextStep(step) {
        if (currentStep === 1) {
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;

            if (!name || !email || !phone) {
                showToast('warning', translations.warning, translations.fill_required);
                return;
            }
        }

        if (currentStep === 2) {
            const resume = document.getElementById('resumeInput').files[0];
            if (!resume) {
                showToast('warning', translations.warning, translations.upload_resume_required);
                return;
            }
        }

        if (step === 3) {
            document.getElementById('review-name').textContent = document.getElementById('name').value;
            document.getElementById('review-email').textContent = document.getElementById('email').value;
            document.getElementById('review-phone').textContent = document.getElementById('phone').value;
            const resumeFile = document.getElementById('resumeInput').files[0];
            document.getElementById('review-resume').textContent = resumeFile ? resumeFile.name : '-';
        }

        document.getElementById('step-' + currentStep).classList.remove('active');
        document.getElementById('step-circle-' + currentStep).classList.remove('active');
        document.getElementById('step-circle-' + currentStep).classList.add('completed');

        currentStep = step;
        document.getElementById('step-' + currentStep).classList.add('active');
        document.getElementById('step-circle-' + currentStep).classList.add('active');

        if (currentStep > 1) {
            document.getElementById('step-line-' + (currentStep - 1)).classList.add('active');
        }

        const titles = {
            1: {
                title: translations.step1_title,
                desc: translations.step1_desc
            },
            2: {
                title: translations.step2_title,
                desc: translations.step2_desc
            },
            3: {
                title: translations.step3_title,
                desc: translations.step3_desc
            }
        };

        document.getElementById('step-title').textContent = titles[currentStep].title;
        document.getElementById('step-description').textContent = titles[currentStep].desc;

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    function prevStep(step) {
        document.getElementById('step-circle-' + currentStep).classList.remove('active');
        document.getElementById('step-' + currentStep).classList.remove('active');

        currentStep = step;
        document.getElementById('step-' + currentStep).classList.add('active');
        document.getElementById('step-circle-' + currentStep).classList.add('active');
        document.getElementById('step-circle-' + currentStep).classList.remove('completed');

        if (currentStep < 3) {
            document.getElementById('step-line-' + currentStep).classList.remove('active');
        }

        const titles = {
            1: {
                title: translations.step1_title,
                desc: translations.step1_desc
            },
            2: {
                title: translations.step2_title,
                desc: translations.step2_desc
            },
            3: {
                title: translations.step3_title,
                desc: translations.step3_desc
            }
        };

        document.getElementById('step-title').textContent = titles[currentStep].title;
        document.getElementById('step-description').textContent = titles[currentStep].desc;

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    // Upload Area
    const uploadArea = document.getElementById('uploadArea');
    const resumeInput = document.getElementById('resumeInput');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const fileInfo = document.getElementById('fileInfo');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');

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
        fileName.textContent = file.name;
        fileSize.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
    }

    function removeFile() {
        resumeInput.value = '';
        uploadPlaceholder.classList.remove('hidden');
        fileInfo.classList.add('hidden');
    }

    // Upload to n8n
    async function uploadToN8n() {
        const form = document.getElementById('applicationForm');
        const formData = new FormData(form);

        if (!form.checkValidity()) {
            showToast('warning', translations.warning, translations.fill_required);
            return;
        }

        const uploadN8nBtn = document.getElementById('uploadN8nBtn');
        const loadingOverlay = document.getElementById('loadingOverlay');

        uploadN8nBtn.disabled = true;
        uploadN8nBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin <?php echo e(app()->getLocale() == "ar" ? "ml-2" : "mr-2"); ?>"></i>' + translations.uploading;
        loadingOverlay.classList.add('active');

        try {
            const response = await fetch('<?php echo e(route("ats.webhook.apply")); ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            const data = await response.json();

            if (data.success) {
                loadingOverlay.classList.remove('active');
                showToast('success', translations.upload_success, translations.upload_success_desc);
                setTimeout(() => {
                    window.location.href = "<?php echo e(route('public.apply.thanks')); ?>";
                }, 2000);
            } else {
                showToast('error', translations.error, data.message || translations.upload_error);
                uploadN8nBtn.disabled = false;
                uploadN8nBtn.innerHTML = '<i class="fa-solid fa-robot <?php echo e(app()->getLocale() == "ar" ? "ml-2" : "mr-2"); ?>"></i>' + translations.upload_for_analysis;
                loadingOverlay.classList.remove('active');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('error', translations.error, translations.upload_error);
            uploadN8nBtn.disabled = false;
            uploadN8nBtn.innerHTML = '<i class="fa-solid fa-robot <?php echo e(app()->getLocale() == "ar" ? "ml-2" : "mr-2"); ?>"></i>' + translations.upload_for_analysis;
            loadingOverlay.classList.remove('active');
        }
    }

    // Form Submission
    document.getElementById('applicationForm').addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(e.target);
        const submitBtn = document.getElementById('submitBtn');
        const loadingOverlay = document.getElementById('loadingOverlay');

        submitBtn.disabled = true;
        loadingOverlay.classList.add('active');

        try {
            const response = await fetch('<?php echo e(route("public.apply.submit")); ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            const data = await response.json();

            if (data.success) {
                if (data.updated) {
                    showModal('success', translations.updated_title, translations.updated_desc, [{
                            text: translations.view_other_jobs,
                            class: 'flex-1 bg-gray-200 text-gray-700',
                            action: 'window.location.href = "<?php echo e(route("careers.index")); ?>"'
                        },
                        {
                            text: translations.ok,
                            class: 'flex-1 bg-gradient-to-r from-teal-600 to-teal-700 text-white',
                            action: 'closeModal()'
                        }
                    ]);
                    submitBtn.disabled = false;
                    loadingOverlay.classList.remove('active');
                } else {
                    showModal('success', translations.submitted_title, data.message, [{
                            text: translations.view_other_jobs,
                            class: 'flex-1 bg-gray-200 text-gray-700',
                            action: 'window.location.href = "<?php echo e(route("careers.index")); ?>"'
                        },
                        {
                            text: translations.ok,
                            class: 'flex-1 bg-gradient-to-r from-teal-600 to-teal-700 text-white',
                            action: 'window.location.href = "<?php echo e(route("public.apply.thanks")); ?>"'
                        }
                    ]);
                }
            } else {
                if (data.already_applied) {
                    if (data.cannot_edit) {
                        showModal('info', translations.cannot_edit_title, data.message, [{
                            text: translations.browse_other_jobs,
                            class: 'w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white',
                            action: 'window.location.href = "<?php echo e(route("careers.index")); ?>"'
                        }]);
                    } else {
                        showModal('warning', translations.already_applied_title, data.message, [{
                            text: translations.browse_other_jobs,
                            class: 'w-full bg-gradient-to-r from-yellow-600 to-yellow-700 text-white',
                            action: 'window.location.href = "<?php echo e(route("careers.index")); ?>"'
                        }]);
                    }
                } else {
                    showToast('error', translations.error, data.message || translations.submit_error);
                }
                submitBtn.disabled = false;
                loadingOverlay.classList.remove('active');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('error', translations.error, translations.submit_error);
            submitBtn.disabled = false;
            loadingOverlay.classList.remove('active');
        }
    });
</script>

<style>
    .custom-gradient-bg {
        background: #0a6270;
    }

    .gradient-bg {
        background: #0a6270;
    }

    .form-step {
        display: none;
    }

    .form-step.active {
        display: block;
    }

    .step-circle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #9ca3af;
        transition: all 0.3s;
    }

    .step-circle.active {
        background: #0a6270;
        color: white;
        transform: scale(1.1);
    }

    .step-circle.completed {
        background: #10b981;
        color: white;
    }

    .step-line {
        height: 4px;
        background: #e5e7eb;
        flex: 1;
        transition: all 0.3s;
    }

    .step-line.active {
        background: #0a6270;
    }

    .upload-area {
        border: 2px dashed #d1d5db;
        background: #f9fafb;
        transition: all 0.3s;
    }

    .upload-area:hover {
        border-color: #00838f;
        background: #f0fdfa;
    }

    .upload-area.dragover {
        border-color: #00838f;
        background: #ccfbf1;
    }

    .loading {
        display: none;
    }

    .loading.active {
        display: flex;
    }
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/public/apply.blade.php ENDPATH**/ ?>