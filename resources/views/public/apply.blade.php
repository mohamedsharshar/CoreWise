@extends('layouts.public')

@section('title', __('home.careers.applying_for') . ' ' . $job->title)

@section('content')

<!-- Extended Dark Header -->
<div class="custom-gradient-bg text-white pt-16 pb-40 relative">
    <!-- Pattern Overlay for aesthetics -->
    <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(rgba(255, 255, 255, 0.4) 2px, transparent 2px); background-size: 30px 30px;"></div>
    
    <div class="max-w-4xl mx-auto px-4 relative z-10">
        <div class="mb-6 flex justify-between items-center">
            <a href="{{ route('careers.job', $job->id) }}" class="text-white/80 hover:text-white transition inline-flex items-center text-sm font-bold">
                <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                {{ __('home.careers.back_to_job_details') }}
            </a>
        </div>
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-3 tracking-wide">
                {{ __('home.careers.applying_for') }} {{ $job->title }}
            </h1>
            <p class="text-xl text-white/90">
                Corewise
            </p>
        </div>

        <!-- Progress Steps (Moved inside the dark header) -->
        <div class="max-w-3xl mx-auto mt-12 px-4 relative z-20">
            <div class="flex items-center justify-between">
                <div class="flex-1 flex flex-col items-center relative">
                    <div class="step-circle active z-10" id="step-circle-1">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <span class="mt-2 text-sm font-bold text-white">{{ __('home.careers.step1_title') }}</span>
                    <div class="absolute top-6 left-1/2 w-full h-[3px] bg-white/20 -z-0" id="step-line-1" style="{{ app()->getLocale() == 'ar' ? 'right: 50%; left: auto;' : '' }}"></div>
                </div>
                <div class="flex-1 flex flex-col items-center relative">
                    <div class="step-circle z-10" id="step-circle-2">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                    <span class="mt-2 text-sm font-bold text-white">{{ __('home.careers.step2_title') }}</span>
                    <div class="absolute top-6 left-1/2 w-full h-[3px] bg-white/20 -z-0" id="step-line-2" style="{{ app()->getLocale() == 'ar' ? 'right: 50%; left: auto;' : '' }}"></div>
                </div>
                <div class="flex-1 flex flex-col items-center relative">
                    <div class="step-circle z-10" id="step-circle-3">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <span class="mt-2 text-sm font-bold text-white">{{ __('home.careers.step3_title') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Form Card -->
<div class="max-w-3xl mx-auto px-4 pb-12 -mt-16 relative z-30">
    <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-12 border border-gray-100">
        
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800" id="step-title">{{ __('home.careers.step1_title') }}</h2>
            <p class="text-gray-500 mt-2 text-sm" id="step-description">{{ __('home.careers.step1_desc') }}</p>
        </div>

        <form id="applicationForm" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="company_id" value="{{ $company->id ?? 1 }}">
            <input type="hidden" name="position" value="{{ $job->title }}">
            <input type="hidden" name="job_id" value="{{ $job->id }}">

            <!-- Step 1: Personal Information -->
            <div class="form-step active" id="step-1">
                <!-- Name -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fa-solid fa-user text-teal-600 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('home.careers.full_name') }}
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" id="name"
                        class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                        placeholder="{{ __('home.careers.name_placeholder') }}">
                </div>

                <!-- Email -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fa-solid fa-envelope text-teal-600 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('home.careers.email') }}
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" id="email"
                        class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                        placeholder="example@email.com">
                    <div id="existingApplicationAlert" class="hidden mt-3 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-info-circle text-blue-600 mt-1"></i>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-blue-800 mb-1">{{ __('home.careers.already_applied_alert') }}</p>
                                <p class="text-xs text-blue-700" id="existingApplicationMessage"></p>
                                <button type="button" onclick="loadExistingData()" class="mt-2 text-xs font-bold text-blue-600 hover:text-blue-800 underline">
                                    {{ __('home.careers.load_previous_data') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Phone -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fa-solid fa-phone text-teal-600 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('home.careers.phone_number') }}
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" name="phone" id="phone"
                        class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                        placeholder="01234567890">
                </div>

                <div class="flex {{ app()->getLocale() == 'ar' ? 'justify-end' : 'justify-end' }}">
                    <button type="button" onclick="nextStep(2)" class="custom-gradient-bg text-white px-8 py-3 rounded-lg font-bold hover:opacity-90 transition">
                        {{ __('home.careers.next') }}
                        <i class="fa-solid fa-arrow-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} {{ app()->getLocale() == 'ar' ? 'mr-2' : 'ml-2' }}"></i>
                    </button>
                </div>
            </div>

            <!-- Step 2: Resume & Cover Letter -->
            <div class="form-step" id="step-2">
                <!-- Resume -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fa-solid fa-file-pdf text-teal-600 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('home.careers.resume_cv') }}
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="upload-area rounded-xl p-10 text-center cursor-pointer border-2 border-dashed border-teal-600/30 bg-[#f8fbfa] hover:bg-teal-50 transition" id="uploadArea">
                        <input type="file" name="resume" id="resumeInput" accept=".pdf,.doc,.docx" class="hidden">
                        <div id="uploadPlaceholder">
                            <div class="w-16 h-16 bg-[#0a6270] text-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg shadow-[#0a6270]/30">
                                <i class="fa-solid fa-cloud-arrow-up text-2xl"></i>
                            </div>
                            <p class="text-gray-800 font-bold mb-1">{{ __('home.careers.upload_resume') }}</p>
                            <p class="text-sm text-gray-500 mb-2">Drag and drop your resume here, or browse files.</p>
                            <p class="text-xs text-gray-400">Supports PDF, DOC, DOCX (Max 5MB)</p>
                        </div>
                        <div id="fileInfo" class="hidden">
                            <i class="fa-solid fa-file-pdf text-5xl text-teal-600 mb-4"></i>
                            <p class="text-gray-700 font-bold" id="fileName"></p>
                            <p class="text-sm text-gray-500" id="fileSize"></p>
                            <button type="button" onclick="removeFile()" class="mt-3 text-red-500 hover:text-red-700">
                                <i class="fa-solid fa-trash {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                                {{ __('home.careers.delete_file') }}
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Cover Letter -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fa-solid fa-message text-teal-600 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('home.careers.cover_letter') }}
                    </label>
                    <textarea name="cover_letter" id="cover_letter" rows="5"
                        class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                        placeholder="{{ __('home.careers.cover_letter_placeholder') }}"></textarea>
                </div>

                <div class="flex justify-between">
                    <button type="button" onclick="prevStep(1)" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-bold hover:bg-gray-300 transition">
                        <i class="fa-solid fa-arrow-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} {{ app()->getLocale() == 'ar' ? 'mr-2' : 'ml-2' }}"></i>
                        {{ __('home.careers.previous') }}
                    </button>
                    <button type="button" onclick="nextStep(3)" class="custom-gradient-bg text-white px-8 py-3 rounded-lg font-bold hover:opacity-90 transition">
                        {{ __('home.careers.next') }}
                        <i class="fa-solid fa-arrow-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} {{ app()->getLocale() == 'ar' ? 'mr-2' : 'ml-2' }}"></i>
                    </button>
                </div>
            </div>

            <!-- Step 3: Review & Submit -->
            <div class="form-step" id="step-3">
                <div class="bg-white rounded-xl mb-8">
                    <div class="space-y-0">
                        <div class="flex items-center justify-between py-4 border-b border-gray-100">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-briefcase text-[#0a6270] w-5"></i>
                                <span class="text-gray-600 font-bold">Job</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-gray-800">{{ $job->title }}</span>
                                <i class="fa-solid fa-pen text-[#0a6270] text-sm cursor-pointer opacity-70 hover:opacity-100 transition" onclick="prevStep(1)"></i>
                            </div>
                        </div>

                        <div class="flex items-center justify-between py-4 border-b border-gray-100">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-user text-[#0a6270] w-5"></i>
                                <span class="text-gray-600 font-bold">Name</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-gray-800" id="review-name">-</span>
                                <i class="fa-solid fa-pen text-[#0a6270] text-sm cursor-pointer opacity-70 hover:opacity-100 transition" onclick="prevStep(1)"></i>
                            </div>
                        </div>

                        <div class="flex items-center justify-between py-4 border-b border-gray-100">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-envelope text-[#0a6270] w-5"></i>
                                <span class="text-gray-600 font-bold">Email</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-gray-800" id="review-email">-</span>
                                <i class="fa-solid fa-pen text-[#0a6270] text-sm cursor-pointer opacity-70 hover:opacity-100 transition" onclick="prevStep(1)"></i>
                            </div>
                        </div>

                        <div class="flex items-center justify-between py-4 border-b border-gray-100">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-phone text-[#0a6270] w-5"></i>
                                <span class="text-gray-600 font-bold">Phone</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-gray-800" id="review-phone">-</span>
                                <i class="fa-solid fa-pen text-[#0a6270] text-sm cursor-pointer opacity-70 hover:opacity-100 transition" onclick="prevStep(1)"></i>
                            </div>
                        </div>

                        <div class="flex items-center justify-between py-4">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-file-pdf text-[#0a6270] w-5"></i>
                                <span class="text-gray-600 font-bold">CV</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-gray-800 max-w-[200px] truncate" id="review-resume">-</span>
                                <i class="fa-solid fa-pen text-[#0a6270] text-sm cursor-pointer opacity-70 hover:opacity-100 transition" onclick="prevStep(2)"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <p class="text-sm text-blue-800">
                        <i class="fa-solid fa-info-circle {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('home.careers.submit_note') }}
                    </p>
                    <p class="text-xs text-blue-700 mt-2">
                        <i class="fa-solid fa-edit {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                        {{ __('home.careers.edit_note') }}
                    </p>
                </div>

                <div class="flex justify-between gap-4">
                    <button type="button" onclick="prevStep(2)" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-bold hover:bg-gray-300 transition">
                        <i class="fa-solid fa-arrow-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} {{ app()->getLocale() == 'ar' ? 'mr-2' : 'ml-2' }}"></i>
                        {{ __('home.careers.previous') }}
                    </button>

                    <div class="flex gap-3 flex-1">
                        <button type="submit" id="submitBtn"
                            class="flex-1 custom-gradient-bg text-white px-6 py-3 rounded-lg font-bold hover:opacity-90 transition">
                            <i class="fa-solid fa-paper-plane {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                            {{ __('home.careers.submit_application') }}
                        </button>
                    </div>
                </div>
            </div>

    </div>

    <!-- Loading -->
    <div class="loading fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50" id="loadingOverlay">
        <div class="bg-white rounded-2xl p-8 text-center max-w-md mx-4">
            <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-teal-600 mx-auto mb-4"></div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('home.careers.analyzing_resume') }}</h3>
            <p class="text-gray-600">{{ __('home.careers.analyzing_desc') }}</p>
        </div>
    </div>

    </form>

</div>
</div>

<script>
    const translations = {
        step1_title: @json(__('home.careers.step1_title')),
        step1_desc: @json(__('home.careers.step1_desc')),
        step2_title: @json(__('home.careers.step2_title')),
        step2_desc: @json(__('home.careers.step2_desc')),
        step3_title: @json(__('home.careers.step3_title')),
        step3_desc: @json(__('home.careers.step3_desc')),
        fill_required: @json(__('home.careers.fill_required')),
        upload_resume_required: @json(__('home.careers.upload_resume_required')),
        warning: @json(__('home.careers.warning')),
        error: @json(__('home.careers.error')),
        data_loaded: @json(__('home.careers.data_loaded')),
        data_loaded_desc: @json(__('home.careers.data_loaded_desc')),
        can_edit_msg: @json(__('home.careers.can_edit_msg')),
        stage_prefix: @json(__('home.careers.stage_prefix')),
        cannot_edit_stage: @json(__('home.careers.cannot_edit_stage')),
        uploading: @json(__('home.careers.uploading')),
        upload_success: @json(__('home.careers.upload_success')),
        upload_success_desc: @json(__('home.careers.upload_success_desc')),
        upload_error: @json(__('home.careers.upload_error')),
        upload_for_analysis: @json(__('home.careers.upload_for_analysis')),
        updated_title: @json(__('home.careers.updated_title')),
        updated_desc: @json(__('home.careers.updated_desc')),
        submitted_title: @json(__('home.careers.submitted_title')),
        view_other_jobs: @json(__('home.careers.view_other_jobs')),
        ok: @json(__('home.careers.ok')),
        cannot_edit_title: @json(__('home.careers.cannot_edit_title')),
        browse_other_jobs: @json(__('home.careers.browse_other_jobs')),
        already_applied_title: @json(__('home.careers.already_applied_title')),
        submit_error: @json(__('home.careers.submit_error')),
        status_new: @json(__('home.careers.status_new')),
        status_reviewing: @json(__('home.careers.status_reviewing')),
        status_shortlisted: @json(__('home.careers.status_shortlisted')),
        status_interview: @json(__('home.careers.status_interview')),
        status_rejected: @json(__('home.careers.status_rejected')),
        status_hired: @json(__('home.careers.status_hired')),
    };

    let currentStep = 1;
    let existingApplicationData = null;

    // Check for existing application on email blur
    document.getElementById('email').addEventListener('blur', async function() {
        const email = this.value;
        const position = document.querySelector('input[name="position"]').value;

        if (!email || !position) return;

        try {
            const response = await fetch('{{ route("public.apply.check") }}', {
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

    // Removed uploadToN8n function

    // Form Submission
    document.getElementById('applicationForm').addEventListener('submit', async (e) => {
        e.preventDefault();

        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const resume = document.getElementById('resumeInput').files[0];
        
        if (!name || !email || !phone) {
            showToast('warning', translations.warning, translations.fill_required);
            return;
        }

        // If it's a new application, resume is required. 
        // We know it's existing if existingApplicationData is set and resumeInput is empty.
        if (!resume && !existingApplicationData) {
            showToast('warning', translations.warning, translations.upload_resume_required);
            return;
        }

        const formData = new FormData(e.target);
        const submitBtn = document.getElementById('submitBtn');
        const loadingOverlay = document.getElementById('loadingOverlay');

        submitBtn.disabled = true;
        loadingOverlay.classList.add('active');

        try {
            const response = await fetch('{{ route("public.apply.submit") }}', {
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
                            action: 'window.location.href = "{{ route("careers.index") }}"'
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
                            action: 'window.location.href = "{{ route("careers.index") }}"'
                        },
                        {
                            text: translations.ok,
                            class: 'flex-1 bg-gradient-to-r from-teal-600 to-teal-700 text-white',
                            action: 'window.location.href = "{{ route("public.apply.thanks") }}"'
                        }
                    ]);
                }
            } else {
                if (data.already_applied) {
                    if (data.cannot_edit) {
                        showModal('info', translations.cannot_edit_title, data.message, [{
                            text: translations.browse_other_jobs,
                            class: 'w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white',
                            action: 'window.location.href = "{{ route("careers.index") }}"'
                        }]);
                    } else {
                        showModal('warning', translations.already_applied_title, data.message, [{
                            text: translations.browse_other_jobs,
                            class: 'w-full bg-gradient-to-r from-yellow-600 to-yellow-700 text-white',
                            action: 'window.location.href = "{{ route("careers.index") }}"'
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
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: white;
        transition: all 0.3s;
        border: 2px solid transparent;
    }

    .step-circle.active {
        background: white;
        color: #0a6270;
        transform: scale(1.1);
        border-color: white;
        box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
    }

    .step-circle.completed {
        background: #0B7988;
        color: white;
        border-color: #0B7988;
    }

    /* Note: Lines are absolute positioned in HTML directly with bg-white/20, we can color it when active */
    #step-line-1.active, #step-line-2.active {
        background: #0B7988 !important;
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

@endsection