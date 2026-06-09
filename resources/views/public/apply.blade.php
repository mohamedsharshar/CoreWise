@extends('layouts.public')

@section('title', __('home.careers.applying_for') . ' ' . $job->title)

@section('content')

@php
    $isArabic = app()->getLocale() === 'ar';
@endphp

<style>
    /* Design System Variables */
    :root {
        --primary: #0B7988;
        --primary-hover: #085a66;
        --primary-light: #eaf4f5;
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-600: #475569;
        --slate-500: #64748b;
        --slate-400: #94a3b8;
        --slate-200: #e2e8f0;
        --slate-50: #f8fafc;
    }

    .apply-page-wrap {
        background-color: var(--slate-50);
        min-height: 100vh;
        font-family: 'Cairo', sans-serif;
    }

    /* Extended Dark Header */
    .job-hero {
        background: linear-gradient(135deg, var(--primary) 0%, #064852 100%);
        padding: 4rem 0 10rem; /* Deep padding to allow card overlap */
        position: relative;
        overflow: hidden;
    }

    .job-hero::before {
        content: '';
        position: absolute;
        top: 0; right: 0; bottom: 0; left: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.1) 2px, transparent 2px);
        background-size: 30px 30px;
        opacity: 0.5;
    }

    .btn-back-header {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: rgba(255, 255, 255, 0.9);
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(8px);
        padding: 0.5rem 1.25rem;
        border-radius: 99px;
        font-weight: 700;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-back-header:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.4);
        transform: translateY(-2px);
    }

    /* Progress Wizard in Header */
    .wizard-container {
        max-width: 600px;
        margin: 3rem auto 0;
        position: relative;
        z-index: 10;
        padding: 0 1rem;
    }

    .wizard-flex {
        display: flex;
        justify-content: space-between;
        position: relative;
    }

    /* Background connecting lines */
    .wizard-line-bg {
        position: absolute;
        top: 28px; /* half of circle height */
        left: 10%;
        right: 10%;
        height: 3px;
        background: rgba(255, 255, 255, 0.15);
        z-index: 0;
    }

    .wizard-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 1;
        width: 33.33%;
    }

    .step-circle {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: rgba(255, 255, 255, 0.6);
        transition: all 0.4s ease;
        border: 2px solid rgba(255, 255, 255, 0.2);
        position: relative;
        z-index: 2;
    }

    .step-circle.active {
        background: white;
        color: var(--primary);
        border-color: white;
        transform: scale(1.1);
        box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
    }

    .step-circle.completed {
        background: var(--primary);
        color: white;
        border-color: white;
    }

    .step-label {
        margin-top: 1rem;
        font-size: 0.85rem;
        font-weight: 800;
        color: rgba(255, 255, 255, 0.6);
        text-align: center;
        transition: 0.3s;
    }

    .step-circle.active ~ .step-label,
    .step-circle.completed ~ .step-label {
        color: white;
    }

    /* Active connecting lines */
    .step-line-active {
        position: absolute;
        top: 28px;
        height: 3px;
        background: white;
        z-index: 1;
        transition: all 0.4s ease;
        width: 100%;
        opacity: 0;
    }

    [dir="rtl"] .step-line-active { right: 50%; left: auto; transform-origin: right; }
    [dir="ltr"] .step-line-active { left: 50%; right: auto; transform-origin: left; }

    .step-line-active.active { opacity: 1; }


    /* Form Card */
    .apply-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--slate-100);
        padding: 3rem 2rem;
        position: relative;
        z-index: 20;
        margin-top: -6rem; /* Overlap effect */
    }

    @media (min-width: 768px) {
        .apply-card { padding: 4rem; }
    }

    .form-step { display: none; animation: fadeIn 0.4s ease; }
    .form-step.active { display: block; }

    /* Form Inputs */
    .form-label {
        display: block;
        font-size: 0.95rem;
        font-weight: 800;
        color: var(--slate-800);
        margin-bottom: 0.75rem;
    }

    .form-input {
        width: 100%;
        padding: 1rem 1.25rem;
        background: var(--slate-50);
        border: 1px solid var(--slate-200);
        border-radius: 14px;
        font-size: 1rem;
        color: var(--slate-900);
        transition: all 0.3s ease;
        outline: none;
    }

    .form-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px var(--primary-light);
        background: white;
    }

    .input-group { margin-bottom: 2rem; }

    /* Upload Area - Improved */
    .upload-area {
        border: 2px dashed var(--slate-300);
        background: var(--slate-50);
        border-radius: 20px;
        padding: 3rem 2rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .upload-area:hover, .upload-area.dragover {
        border-color: var(--primary);
        background: rgba(11, 121, 136, 0.04);
    }

    .upload-icon-wrap {
        width: 80px;
        height: 80px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border: 1px solid var(--slate-100);
        transition: 0.3s;
    }

    .upload-area:hover .upload-icon-wrap {
        transform: scale(1.05);
        box-shadow: 0 10px 25px rgba(11, 121, 136, 0.15);
    }

    /* Buttons */
    .btn-main {
        background: var(--primary);
        color: white;
        padding: 1rem 2.5rem;
        border-radius: 14px;
        font-weight: 800;
        font-size: 1rem;
        border: none;
        cursor: pointer;
        transition: 0.3s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        box-shadow: 0 10px 20px -5px rgba(11, 121, 136, 0.4);
    }
    .btn-main:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 15px 25px -5px rgba(11, 121, 136, 0.5); }
    
    .btn-outline {
        background: white;
        color: var(--slate-700);
        padding: 1rem 2.5rem;
        border-radius: 14px;
        font-weight: 800;
        font-size: 1rem;
        border: 1px solid var(--slate-200);
        cursor: pointer;
        transition: 0.3s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }
    .btn-outline:hover { background: var(--slate-50); border-color: var(--slate-300); }

    /* Review Info Box */
    .review-box {
        background: var(--slate-50);
        border: 1px solid var(--slate-200);
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .review-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px dashed var(--slate-200);
    }
    .review-item:last-child { border-bottom: none; padding-bottom: 0; }
    .review-label { color: var(--slate-500); font-weight: 700; display: flex; align-items: center; gap: 0.75rem; }
    .review-value { color: var(--slate-900); font-weight: 800; display: flex; align-items: center; gap: 0.5rem; min-width: 0; }
    .review-value span {
        max-width: 150px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        display: inline-block;
        vertical-align: middle;
    }
    @media (min-width: 640px) {
        .review-value span {
            max-width: 320px;
        }
    }
    .edit-icon { color: var(--primary); cursor: pointer; opacity: 0.6; transition: 0.3s; font-size: 0.85rem; flex-shrink: 0; }
    .edit-icon:hover { opacity: 1; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .loading { display: none; }
    .loading.active { display: flex; }
</style>

<div class="apply-page-wrap" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">

    <!-- Extended Dark Header -->
    <div class="job-hero">
        <div class="max-w-4xl mx-auto px-4 relative z-10">
            <!-- Back Button -->
            <div class="mb-8">
                <a href="{{ route('careers.job', $job->id) }}" class="btn-back-header">
                    <i class="fa-solid fa-arrow-{{ $isArabic ? 'right' : 'left' }}"></i>
                    {{ __('home.careers.back_to_job_details') }}
                </a>
            </div>
            
            <!-- Title -->
            <div class="text-center">
                <h1 class="text-3xl md:text-5xl font-black text-white mb-3 tracking-tight">
                    {{ __('home.careers.applying_for') }} <span class="text-[#eaf4f5]">{{ $job->title }}</span>
                </h1>
                <p class="text-lg text-white/80 font-medium">Corewise</p>
            </div>

            <!-- Progress Steps -->
            <div class="wizard-container">
                <div class="wizard-line-bg"></div>
                <div class="wizard-flex">
                    <div class="wizard-step">
                        <div class="step-circle active" id="step-circle-1">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <span class="step-label" id="step-label-1">{{ __('home.careers.step1_title') }}</span>
                        <div class="step-line-active" id="step-line-1"></div>
                    </div>
                    
                    <div class="wizard-step">
                        <div class="step-circle" id="step-circle-2">
                            <i class="fa-solid fa-file-arrow-up"></i>
                        </div>
                        <span class="step-label" id="step-label-2">{{ __('home.careers.step2_title') }}</span>
                        <div class="step-line-active" id="step-line-2"></div>
                    </div>

                    <div class="wizard-step">
                        <div class="step-circle" id="step-circle-3">
                            <i class="fa-solid fa-list-check"></i>
                        </div>
                        <span class="step-label" id="step-label-3">{{ __('home.careers.step3_title') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Form Card -->
    <div class="max-w-3xl mx-auto px-4 pb-16 relative z-20">
        <div class="apply-card">
            
            <div class="text-center mb-10">
                <h2 class="text-2xl font-black text-slate-800" id="step-title">{{ __('home.careers.step1_title') }}</h2>
                <p class="text-slate-500 mt-2 text-sm font-medium" id="step-description">{{ __('home.careers.step1_desc') }}</p>
            </div>

            <form id="applicationForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="company_id" value="{{ $company->id ?? 1 }}">
                <input type="hidden" name="position" value="{{ $job->title }}">
                <input type="hidden" name="job_id" value="{{ $job->id }}">

                <!-- ================= STEP 1 ================= -->
                <div class="form-step active" id="step-1">
                    
                    <!-- Name -->
                    <div class="input-group">
                        <label class="form-label">
                            {{ __('home.careers.full_name') }} <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" class="form-input" placeholder="{{ __('home.careers.name_placeholder') }}">
                    </div>

                    <!-- Email -->
                    <div class="input-group">
                        <label class="form-label">
                            {{ __('home.careers.email') }} <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" name="email" id="email" class="form-input" placeholder="example@email.com" dir="ltr" style="text-align: {{ $isArabic ? 'right' : 'left' }}">
                        
                        <!-- Alert -->
                        <div id="existingApplicationAlert" class="hidden mt-4 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-circle-info text-amber-600 mt-1"></i>
                                <div>
                                    <p class="text-sm font-bold text-amber-800 mb-1">{{ __('home.careers.already_applied_alert') }}</p>
                                    <p class="text-xs text-amber-700 font-medium mb-2" id="existingApplicationMessage"></p>
                                    <button type="button" onclick="loadExistingData()" class="text-xs font-bold text-[#0B7988] hover:text-[#085a66] underline transition">
                                        {{ __('home.careers.load_previous_data') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="input-group">
                        <label class="form-label">
                            {{ __('home.careers.phone_number') }} <span class="text-rose-500">*</span>
                        </label>
                        <input type="tel" name="phone" id="phone" class="form-input" placeholder="01234567890" dir="ltr" style="text-align: {{ $isArabic ? 'right' : 'left' }}">
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end mt-8">
                        <button type="button" onclick="nextStep(2)" class="btn-main w-full sm:w-auto">
                            {{ __('home.careers.next') }}
                            <i class="fa-solid fa-arrow-{{ $isArabic ? 'left' : 'right' }}"></i>
                        </button>
                    </div>
                </div>

                <!-- ================= STEP 2 ================= -->
                <div class="form-step" id="step-2">
                    
                    <!-- Resume Upload -->
                    <div class="input-group">
                        <label class="form-label">
                            {{ __('home.careers.resume_cv') }} <span class="text-rose-500">*</span>
                        </label>
                        
                        <div class="upload-area" id="uploadArea">
                            <input type="file" name="resume" id="resumeInput" accept=".pdf,.doc,.docx" class="hidden">
                            
                            <!-- Placeholder View -->
                            <div id="uploadPlaceholder">
                                <div class="upload-icon-wrap">
                                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-[#0B7988]"></i>
                                </div>
                                <p class="text-lg font-black text-slate-800 mb-2">{{ __('home.careers.upload_resume') }}</p>
                                <p class="text-sm text-slate-500 mb-2">
                                    {{ $isArabic ? 'اسحب وافلت سيرتك الذاتية هنا أو' : 'Drag and drop your resume here, or' }}
                                    <span class="text-[#0B7988] font-bold underline">{{ $isArabic ? 'تصفح الملفات' : 'browse files' }}</span>
                                </p>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Supports PDF, DOC, DOCX (Max 5MB)</p>
                            </div>

                            <!-- Selected File View -->
                            <div id="fileInfo" class="hidden">
                                <i class="fa-solid fa-file-pdf text-5xl text-rose-500 mb-4"></i>
                                <p class="text-base font-bold text-slate-800" id="fileName"></p>
                                <p class="text-sm font-semibold text-slate-500 mt-1 mb-4" id="fileSize"></p>
                                <button type="button" onclick="removeFile(event)" class="text-sm font-bold text-rose-600 bg-rose-50 px-4 py-2 rounded-lg hover:bg-rose-100 transition">
                                    <i class="fa-solid fa-trash-can {{ $isArabic ? 'ml-2' : 'mr-2' }}"></i>
                                    {{ __('home.careers.delete_file') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Cover Letter -->
                    <div class="input-group">
                        <label class="form-label">
                            {{ __('home.careers.cover_letter') }}
                        </label>
                        <textarea name="cover_letter" id="cover_letter" rows="4" class="form-input resize-none" placeholder="{{ __('home.careers.cover_letter_placeholder') }}"></textarea>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col sm:flex-row justify-between gap-4 mt-8">
                        <button type="button" onclick="prevStep(1)" class="btn-outline w-full sm:w-auto">
                            <i class="fa-solid fa-arrow-{{ $isArabic ? 'right' : 'left' }}"></i>
                            {{ __('home.careers.previous') }}
                        </button>
                        <button type="button" onclick="nextStep(3)" class="btn-main w-full sm:w-auto">
                            {{ __('home.careers.next') }}
                            <i class="fa-solid fa-arrow-{{ $isArabic ? 'left' : 'right' }}"></i>
                        </button>
                    </div>
                </div>

                <!-- ================= STEP 3 ================= -->
                <div class="form-step" id="step-3">
                    
                    <div class="review-box">
                        <!-- Job Title -->
                        <div class="review-item">
                            <div class="review-label"><i class="fa-solid fa-briefcase w-5 text-center"></i> Job</div>
                            <div class="review-value">
                                <span>{{ $job->title }}</span>
                            </div>
                        </div>
                        
                        <!-- Name -->
                        <div class="review-item">
                            <div class="review-label"><i class="fa-solid fa-user w-5 text-center"></i> Name</div>
                            <div class="review-value">
                                <span id="review-name">-</span>
                                <i class="fa-solid fa-pen edit-icon" onclick="prevStep(1)"></i>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="review-item">
                            <div class="review-label"><i class="fa-solid fa-envelope w-5 text-center"></i> Email</div>
                            <div class="review-value">
                                <span id="review-email">-</span>
                                <i class="fa-solid fa-pen edit-icon" onclick="prevStep(1)"></i>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="review-item">
                            <div class="review-label"><i class="fa-solid fa-phone w-5 text-center"></i> Phone</div>
                            <div class="review-value">
                                <span id="review-phone" dir="ltr">-</span>
                                <i class="fa-solid fa-pen edit-icon" onclick="prevStep(1)"></i>
                            </div>
                        </div>

                        <!-- Resume -->
                        <div class="review-item">
                            <div class="review-label"><i class="fa-solid fa-file-pdf w-5 text-center"></i> CV</div>
                            <div class="review-value">
                                <span id="review-resume" class="truncate max-w-[150px] sm:max-w-[250px]">-</span>
                                <i class="fa-solid fa-pen edit-icon" onclick="prevStep(2)"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#0B7988]/5 border border-[#0B7988]/20 rounded-xl p-4 mb-8">
                        <p class="text-sm font-bold text-[#0B7988] flex items-center gap-2 mb-1">
                            <i class="fa-solid fa-circle-info"></i> {{ __('home.careers.submit_note') }}
                        </p>
                        <p class="text-xs text-slate-500 font-medium px-6">
                            {{ __('home.careers.edit_note') }}
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col sm:flex-row justify-between gap-4">
                        <button type="button" onclick="prevStep(2)" class="btn-outline w-full sm:w-auto">
                            <i class="fa-solid fa-arrow-{{ $isArabic ? 'right' : 'left' }}"></i>
                            {{ __('home.careers.previous') }}
                        </button>
                        <button type="submit" id="submitBtn" class="btn-main w-full sm:w-auto flex-1">
                            <i class="fa-solid fa-paper-plane"></i> {{ __('home.careers.submit_application') }}
                        </button>
                    </div>

                </div>

            </form>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div class="loading fixed inset-0 bg-slate-900/60 backdrop-blur-sm items-center justify-center z-[100]" id="loadingOverlay">
    <div class="bg-white rounded-3xl p-8 text-center max-w-sm mx-4 shadow-2xl">
        <div class="w-16 h-16 border-4 border-slate-100 border-t-[#0B7988] rounded-full animate-spin mx-auto mb-6"></div>
        <h3 class="text-xl font-black text-slate-900 mb-2">{{ app()->getLocale() == 'ar' ? 'جاري إرسال طلبك...' : 'Submitting Application...' }}</h3>
        <p class="text-sm text-slate-500 font-medium">{{ app()->getLocale() == 'ar' ? 'يرجى الانتظار لحين رفع الملف وإرسال البيانات.' : 'Please wait while we process your resume.' }}</p>
    </div>
</div>

<!-- Toast Container -->
<div id="toastContainer" class="fixed top-6 left-1/2 transform -translate-x-1/2 z-[9999] flex flex-col gap-2" style="direction: {{ $isArabic ? 'rtl' : 'ltr' }};"></div>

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
        updated_title: @json(__('home.careers.updated_title')),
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

    // Check existing application logic remains the same...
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
                body: JSON.stringify({ email, position })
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
                    alert.classList.replace('bg-amber-50', 'bg-slate-100');
                    alert.classList.replace('border-amber-200', 'border-slate-300');
                    alert.querySelector('button').classList.add('hidden');
                }
            } else {
                document.getElementById('existingApplicationAlert').classList.add('hidden');
            }
        } catch (error) { console.error('Error:', error); }
    });

    function loadExistingData() {
        if (!existingApplicationData) return;
        document.getElementById('name').value = existingApplicationData.name;
        document.getElementById('email').value = existingApplicationData.email;
        document.getElementById('phone').value = existingApplicationData.phone;
        document.getElementById('cover_letter').value = existingApplicationData.cover_letter || '';
        showToast('success', translations.data_loaded, translations.data_loaded_desc);
        document.getElementById('existingApplicationAlert').classList.add('hidden');
    }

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

    // Step Navigation Logic 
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
            if (!resume && !existingApplicationData) {
                showToast('warning', translations.warning, translations.upload_resume_required);
                return;
            }
        }

        if (step === 3) {
            document.getElementById('review-name').textContent = document.getElementById('name').value;
            document.getElementById('review-email').textContent = document.getElementById('email').value;
            document.getElementById('review-phone').textContent = document.getElementById('phone').value;
            const resumeFile = document.getElementById('resumeInput').files[0];
            document.getElementById('review-resume').textContent = resumeFile ? resumeFile.name : (existingApplicationData ? 'Existing Resume' : '-');
        }

        // Hide current step
        document.getElementById('step-' + currentStep).classList.remove('active');
        document.getElementById('step-circle-' + currentStep).classList.replace('active', 'completed');
        document.getElementById('step-circle-' + currentStep).innerHTML = '<i class="fa-solid fa-check"></i>';
        
        // Setup line connection
        if (document.getElementById('step-line-' + currentStep)) {
            document.getElementById('step-line-' + currentStep).classList.add('active');
        }

        // Show new step
        currentStep = step;
        document.getElementById('step-' + currentStep).classList.add('active');
        document.getElementById('step-circle-' + currentStep).classList.remove('completed');
        document.getElementById('step-circle-' + currentStep).classList.add('active');
        
        // Restore icons if going back/forward logic needs it (handled in prevStep)

        updateStepTitles();
        window.scrollTo({ top: document.querySelector('.apply-card').offsetTop - 100, behavior: 'smooth' });
    }

    function prevStep(step) {
        document.getElementById('step-' + currentStep).classList.remove('active');
        document.getElementById('step-circle-' + currentStep).classList.remove('active');
        
        // Reset lines
        if (document.getElementById('step-line-' + (currentStep - 1))) {
            document.getElementById('step-line-' + (currentStep - 1)).classList.remove('active');
        }

        currentStep = step;
        
        // Reset current circle icon based on step
        const icons = { 1: 'fa-user', 2: 'fa-file-arrow-up', 3: 'fa-list-check' };
        document.getElementById('step-circle-' + currentStep).classList.remove('completed');
        document.getElementById('step-circle-' + currentStep).classList.add('active');
        document.getElementById('step-circle-' + currentStep).innerHTML = `<i class="fa-solid ${icons[currentStep]}"></i>`;
        
        document.getElementById('step-' + currentStep).classList.add('active');
        updateStepTitles();
        window.scrollTo({ top: document.querySelector('.apply-card').offsetTop - 100, behavior: 'smooth' });
    }

    function updateStepTitles() {
        const titles = {
            1: { title: translations.step1_title, desc: translations.step1_desc },
            2: { title: translations.step2_title, desc: translations.step2_desc },
            3: { title: translations.step3_title, desc: translations.step3_desc }
        };
        document.getElementById('step-title').textContent = titles[currentStep].title;
        document.getElementById('step-description').textContent = titles[currentStep].desc;
    }

    // Drag and Drop Logic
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
        if (e.dataTransfer.files.length > 0) {
            resumeInput.files = e.dataTransfer.files;
            displayFileInfo(e.dataTransfer.files[0]);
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

    function removeFile(event) {
        event.stopPropagation();
        resumeInput.value = '';
        uploadPlaceholder.classList.remove('hidden');
        fileInfo.classList.add('hidden');
    }

    // Form Submission
    document.getElementById('applicationForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const submitBtn = document.getElementById('submitBtn');
        const loadingOverlay = document.getElementById('loadingOverlay');

        submitBtn.disabled = true;
        loadingOverlay.classList.add('active');

        try {
            const formData = new FormData(e.target);
            const response = await fetch('{{ route("public.apply.submit") }}', {
                method: 'POST',
                body: formData,
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            });

            const data = await response.json();

            if (data.success) {
                loadingOverlay.classList.remove('active');
                submitBtn.disabled = false;

                const redirectUrl = data.updated 
                    ? "{{ route('careers.index') }}" 
                    : "{{ route('public.apply.thanks') }}";
                
                let hasRedirected = false;
                const doRedirect = () => {
                    if (!hasRedirected) {
                        hasRedirected = true;
                        window.location.href = redirectUrl;
                    }
                };

                const originalCloseModal = window.closeModal;
                window.closeModal = function() {
                    doRedirect();
                    window.closeModal = originalCloseModal;
                    originalCloseModal();
                };

                const redirectTimeout = setTimeout(doRedirect, 5000);

                showModal('success', data.updated ? translations.updated_title : translations.submitted_title, data.message, [
                    {
                        text: translations.view_other_jobs,
                        class: 'flex-1 bg-gray-200 text-gray-700',
                        action: 'clearTimeout(' + redirectTimeout + '); window.location.href = "{{ route("careers.index") }}"'
                    },
                    {
                        text: translations.ok,
                        class: 'flex-1 bg-gradient-to-r from-teal-600 to-teal-700 text-white',
                        action: 'closeModal()'
                    }
                ]);
            } else {
                throw new Error(data.message);
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('error', translations.error, error.message || translations.submit_error);
            submitBtn.disabled = false;
            loadingOverlay.classList.remove('active');
        }
    });
</script>

@endsection