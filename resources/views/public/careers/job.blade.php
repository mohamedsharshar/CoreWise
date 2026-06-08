@extends('layouts.public')

@section('title', $job->title)

@section('content')

@php
    $isArabic = app()->getLocale() === 'ar';
@endphp

<style>
    :root {
        --primary: #0B7988;
        --primary-hover: #085a66;
        --primary-light: #eaf4f5;
        --text-dark: #0f172a;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
    }

    .custom-gradient-bg {
        background: linear-gradient(135deg, #0e3135 0%, #061f22 100%);
        position: relative;
    }

    /* Modern Back Button */
    .btn-back-header {
        color: rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(255, 255, 255, 0.2);
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(8px);
        padding: 0.5rem 1.25rem;
        border-radius: 99px;
        font-weight: 700;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
    }

    .btn-back-header:hover {
        background: rgba(255, 255, 255, 0.15);
        border-color: rgba(255, 255, 255, 0.4);
        transform: translateY(-2px);
    }

    /* List item customization inside Job Content */
    .job-content-wrap ul {
        list-style-type: none !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    .job-content-wrap ul li {
        position: relative;
        margin-bottom: 0.75rem;
        color: #334155;
        font-size: 0.95rem;
    }

    /* Align bullets based on direction */
    [dir="ltr"] .job-content-wrap ul li {
        padding-left: 1.5rem;
    }
    [dir="ltr"] .job-content-wrap ul li::before {
        content: "•";
        color: var(--primary);
        font-weight: 900;
        font-size: 1.2rem;
        position: absolute;
        left: 0.3rem;
        top: -0.1rem;
    }

    [dir="rtl"] .job-content-wrap ul li {
        padding-right: 1.5rem;
    }
    [dir="rtl"] .job-content-wrap ul li::before {
        content: "•";
        color: var(--primary);
        font-weight: 900;
        font-size: 1.2rem;
        position: absolute;
        right: 0.3rem;
        top: -0.1rem;
    }

    /* Step Dots Wizard Styling */
    .step-dot-active {
        background-color: var(--primary) !important;
        color: white !important;
        box-shadow: 0 0 0 4px rgba(11, 121, 136, 0.15);
        border: none !important;
    }

    .step-dot-inactive {
        background-color: #f1f5f9 !important;
        color: #94a3b8 !important;
        border: 2px solid #e2e8f0;
    }

    .step-dot-completed {
        background-color: #10b981 !important;
        color: white !important;
        border: none !important;
    }

    /* Loading Spinner Styles */
    .loading {
        display: none;
    }
    .loading.active {
        display: flex;
    }
</style>

<!-- Header Banner -->
<div class="custom-gradient-bg text-white pt-16 pb-36 relative overflow-hidden">
    <!-- Pattern Overlay for aesthetics -->
    <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(rgba(255, 255, 255, 0.4) 2px, transparent 2px); background-size: 30px 30px;"></div>
    
    <div class="max-w-6xl mx-auto px-6 relative z-10">
        <div class="mb-5">
            <a href="{{ route('careers.index') }}" class="btn-back-header">
                <i class="fa-solid fa-chevron-{{ $isArabic ? 'right' : 'left' }}"></i>
                {{ __('home.careers.back_to_jobs') }}
            </a>
        </div>
        <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">{{ $job->title }} at Corewise</h1>
    </div>
</div>

<!-- Main Split Container -->
<div class="max-w-6xl mx-auto px-6 pb-20 -mt-16 relative z-20" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Column: Job Details -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-100 p-8 md:p-10 shadow-sm">
            <div class="job-content-wrap">
                <h2 class="text-2xl font-extrabold text-slate-800 mb-6 pb-3 border-b border-slate-100 flex items-center gap-2">
                    <i class="fa-solid fa-align-left text-[#0B7988] text-xl"></i>
                    {{ __('home.careers.job_description') }}
                </h2>
                <div class="text-slate-600 leading-relaxed whitespace-pre-line text-[15px] mb-10">
                    {{ $job->description }}
                </div>

                @if($job->requirements)
                <h2 class="text-2xl font-extrabold text-slate-800 mb-6 pb-3 border-b border-slate-100 flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-[#0B7988] text-xl"></i>
                    {{ __('home.careers.requirements') }}
                </h2>
                <div class="text-slate-600 leading-relaxed text-[15px] mb-10">
                    <ul class="list-disc space-y-2">
                        @foreach(explode("\n", $job->requirements) as $req)
                            @if(trim($req))
                                <li>{{ ltrim(trim($req), '-•* ') }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                @endif
                
                <h2 class="text-2xl font-extrabold text-slate-800 mb-6 pb-3 border-b border-slate-100 flex items-center gap-2">
                    <i class="fa-solid fa-heart-circle-check text-[#0B7988] text-xl"></i>
                    Why Join Us
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-2">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-teal-50 text-[#0B7988] rounded-full flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-arrow-trend-up text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 mb-1">Growth</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Continuous learning and career advancement opportunities.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-teal-50 text-[#0B7988] rounded-full flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-house-laptop text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 mb-1">Remote Work</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Flexible work options to fit your lifestyle.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-teal-50 text-[#0B7988] rounded-full flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-heart-pulse text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 mb-1">Health Insurance</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Comprehensive plans for you and your family.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Quick Apply Card -->
        <div class="lg:col-span-4 sticky top-8">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 md:p-8 relative">
                
                <h3 class="text-xl font-extrabold text-slate-800 mb-6">Quick Apply</h3>
                
                <!-- Progress Steps Wizard -->
                <div class="flex items-center justify-between mb-8 relative">
                    <!-- Step 1 Info -->
                    <div class="flex-1 flex flex-col items-center relative z-10">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 step-dot-active" id="step-dot-1">
                            <i class="fa-solid fa-user text-xs"></i>
                        </div>
                        <span class="text-[10px] font-bold mt-2 text-slate-700 text-center" id="step-label-1">1. Personal Info</span>
                    </div>
                    <!-- Progress Line -->
                    <div class="absolute left-[15%] right-[15%] top-5 h-[2px] bg-slate-200 -z-0" id="step-progress-line"></div>
                    <!-- Step 2 Info -->
                    <div class="flex-1 flex flex-col items-center relative z-10">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 step-dot-inactive" id="step-dot-2">
                            <i class="fa-solid fa-file-arrow-up text-xs"></i>
                        </div>
                        <span class="text-[10px] font-bold mt-2 text-slate-400 text-center" id="step-label-2">2. Upload CV</span>
                    </div>
                </div>

                <form id="sidebarApplyForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="company_id" value="{{ \App\Models\Company::first()->id ?? 1 }}">
                    <input type="hidden" name="position" value="{{ $job->title }}">
                    <input type="hidden" name="job_id" value="{{ $job->id }}">

                    <!-- Step 1: Personal Info -->
                    <div id="form-step-1" class="transition-all duration-300">
                        <!-- Full Name -->
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                {{ __('home.careers.full_name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" required class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50/30 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0B7988] focus:border-transparent placeholder:text-slate-400" placeholder="{{ __('home.careers.name_placeholder') }}">
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                {{ __('home.careers.email') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="email" name="email" id="email" required class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50/30 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0B7988] focus:border-transparent placeholder:text-slate-400" placeholder="example@email.com">
                            
                            <!-- Email Verification / Pre-applied Alert -->
                            <div id="existingApplicationAlert" class="hidden mt-3 p-3 bg-teal-50/50 border border-teal-100 rounded-lg">
                                <div class="flex items-start gap-2.5">
                                    <i class="fa-solid fa-circle-info text-[#0B7988] mt-0.5"></i>
                                    <div class="flex-1">
                                        <p class="text-[11px] font-bold text-[#0B7988] mb-0.5">{{ __('home.careers.already_applied_alert') }}</p>
                                        <p class="text-[10px] text-slate-600 leading-normal" id="existingApplicationMessage"></p>
                                        <button type="button" onclick="loadExistingData()" class="mt-1.5 text-[10px] font-bold text-[#0B7988] hover:text-[#085a66] underline">
                                            {{ __('home.careers.load_previous_data') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="mb-6">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                {{ __('home.careers.phone_number') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" name="phone" id="phone" required class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50/30 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0B7988] focus:border-transparent placeholder:text-slate-400" placeholder="0123456789">
                        </div>

                        <button type="button" onclick="goToStep(2)" class="w-full py-3 bg-[#0B7988] hover:bg-[#085a66] text-white rounded-lg font-bold text-sm transition-all duration-200 shadow-md flex items-center justify-center gap-1.5">
                            {{ __('home.careers.next') }} 
                            <i class="fa-solid fa-arrow-{{ $isArabic ? 'left' : 'right' }} text-xs"></i>
                        </button>
                    </div>

                    <!-- Step 2: Upload CV -->
                    <div id="form-step-2" class="hidden transition-all duration-300">
                        <!-- Drag and drop zone -->
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                {{ __('home.careers.resume_cv') }} <span class="text-red-500">*</span>
                            </label>
                            
                            <div id="dragDropArea" class="border-2 border-dashed border-slate-200 bg-slate-50/50 hover:bg-teal-50/10 hover:border-[#0B7988] rounded-xl p-5 text-center cursor-pointer transition-all duration-200">
                                <input type="file" name="resume" id="resumeInput" accept=".pdf,.doc,.docx" class="hidden">
                                <div id="dragDropPlaceholder">
                                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-[#0B7988] mb-2"></i>
                                    <p class="text-xs font-bold text-slate-700 mb-0.5">{{ __('home.careers.upload_resume') }}</p>
                                    <p class="text-[10px] text-slate-500">{{ $isArabic ? 'اسحب وافلت السيرة الذاتية هنا أو ' : 'Drag & Drop your CV here or ' }}<span class="text-[#0B7988] underline font-bold">{{ $isArabic ? 'تصفح الملفات' : 'Browse Files' }}</span></p>
                                </div>
                                <div id="dragDropFileInfo" class="hidden">
                                    <i class="fa-solid fa-file-pdf text-3xl text-red-500 mb-2"></i>
                                    <p class="text-xs font-bold text-slate-700 truncate" id="selectedFileName"></p>
                                    <p class="text-[10px] text-slate-400" id="selectedFileSize"></p>
                                    <button type="button" onclick="clearSelectedFile(event)" class="mt-1.5 text-[10px] text-red-500 hover:text-red-700 font-bold">
                                        <i class="fa-solid fa-trash mr-1 ml-1 text-[9px]"></i> {{ __('home.careers.delete_file') }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Cover letter -->
                        <div class="mb-6">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                {{ __('home.careers.cover_letter') }}
                            </label>
                            <textarea name="cover_letter" id="cover_letter" rows="3" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50/30 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#0B7988] focus:border-transparent placeholder:text-slate-400" placeholder="{{ __('home.careers.cover_letter_placeholder') }}"></textarea>
                        </div>

                        <!-- Action buttons -->
                        <div class="flex gap-2">
                            <button type="button" onclick="goToStep(1)" class="w-1/3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-bold text-xs transition-all duration-200">
                                {{ __('home.careers.previous') }}
                            </button>
                            <button type="submit" id="sidebarSubmitBtn" class="flex-1 py-2.5 bg-[#0B7988] hover:bg-[#085a66] text-white rounded-lg font-bold text-xs transition-all duration-200 shadow-md flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-paper-plane text-[10px]"></i> {{ __('home.careers.submit_application') }}
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Footer note -->
                <div class="mt-6 pt-4 border-t border-slate-100 text-center">
                    <p class="text-[10px] text-slate-400">
                        {{ __('home.careers.edit_note') }}
                    </p>
                </div>

            </div>
        </div>

    </div>
</div>

<!-- Toast Notification Container (For localized fallbacks) -->
<div id="toastContainer" class="fixed top-4 left-1/2 transform -translate-x-1/2 z-[9999] flex flex-col gap-2" style="direction: {{ $isArabic ? 'rtl' : 'ltr' }};"></div>

<!-- Edit Application Modal (Retained to prevent broken routes/links in dashboard actions) -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50 hidden" style="display: none;">
    <div class="bg-white rounded-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
        <div class="sticky top-0 bg-white border-b border-slate-100 px-6 py-4 flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-slate-800">{{ __('home.careers.edit_your_application') }}</h3>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 transition">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <form id="editApplicationForm" class="p-6" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="company_id" value="{{ \App\Models\Company::first()->id ?? 1 }}">
            <input type="hidden" name="position" value="{{ $job->title }}">
            <input type="hidden" name="job_id" value="{{ $job->id }}">
            <input type="hidden" id="editEmail" name="email">

            <!-- Name -->
            <div class="mb-4">
                <label class="block text-slate-700 font-bold mb-2">
                    <i class="fa-solid fa-user text-[#0B7988] {{ $isArabic ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('home.careers.full_name') }}
                    <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" id="editName" required
                    class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-[#0B7988] focus:border-transparent text-sm">
            </div>

            <!-- Phone -->
            <div class="mb-4">
                <label class="block text-slate-700 font-bold mb-2">
                    <i class="fa-solid fa-phone text-[#0B7988] {{ $isArabic ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('home.careers.phone_number') }}
                    <span class="text-red-500">*</span>
                </label>
                <input type="tel" name="phone" id="editPhone" required
                    class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-[#0B7988] focus:border-transparent text-sm">
            </div>

            <!-- Resume -->
            <div class="mb-4">
                <label class="block text-slate-700 font-bold mb-2">
                    <i class="fa-solid fa-file-pdf text-[#0B7988] {{ $isArabic ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('home.careers.resume_optional') }}
                </label>
                <input type="file" name="resume" id="editResume" accept=".pdf,.doc,.docx"
                    class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-[#0B7988] focus:border-transparent text-sm">
                <p class="text-xs text-slate-500 mt-1.5" id="currentResume"></p>
            </div>

            <!-- Cover Letter -->
            <div class="mb-6">
                <label class="block text-slate-700 font-bold mb-2">
                    <i class="fa-solid fa-message text-[#0B7988] {{ $isArabic ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('home.careers.cover_letter_optional') }}
                </label>
                <textarea name="cover_letter" id="editCoverLetter" rows="4"
                    class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-[#0B7988] focus:border-transparent text-sm"></textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-[#0B7988] hover:bg-[#085a66] text-white px-6 py-3 rounded-lg font-bold hover:opacity-90 transition text-sm">
                    <i class="fa-solid fa-save {{ $isArabic ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('home.careers.save_changes') }}
                </button>
                <button type="button" onclick="closeEditModal()" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 px-6 py-3 rounded-lg font-bold transition text-sm">
                    {{ __('home.careers.cancel') }}
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Loading Overlay -->
<div class="loading fixed inset-0 bg-black/60 items-center justify-center z-50" id="loadingOverlay">
    <div class="bg-white rounded-2xl p-8 text-center max-w-sm mx-4 shadow-xl">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-[#0B7988] mx-auto mb-4"></div>
        <h3 class="text-lg font-extrabold text-slate-800 mb-1">{{ __('home.careers.analyzing_resume') }}</h3>
        <p class="text-xs text-slate-500">{{ __('home.careers.analyzing_desc') }}</p>
    </div>
</div>

<script>
    const translations = {
        enter_email: @json(__('home.careers.enter_email')),
        not_applied_yet: @json(__('home.careers.not_applied_yet')),
        check_error: @json(__('home.careers.check_error')),
        update_success: @json(__('home.careers.update_success')),
        update_error: @json(__('home.careers.update_error')),
        current_resume: @json(__('home.careers.current_resume')),
        stage_prefix: @json(__('home.careers.stage_prefix')),
        cannot_edit_stage: @json(__('home.careers.cannot_edit_stage')),
        status_new: @json(__('home.careers.status_new')),
        status_reviewing: @json(__('home.careers.status_reviewing')),
        status_shortlisted: @json(__('home.careers.status_shortlisted')),
        status_interview: @json(__('home.careers.status_interview')),
        status_rejected: @json(__('home.careers.status_rejected')),
        status_hired: @json(__('home.careers.status_hired')),
        warning: @json(__('home.careers.warning')),
        fill_required: @json(__('home.careers.fill_required')),
        upload_resume_required: @json(__('home.careers.upload_resume_required')),
        data_loaded: @json(__('home.careers.data_loaded')),
        data_loaded_desc: @json(__('home.careers.data_loaded_desc')),
        can_edit_msg: @json(__('home.careers.can_edit_msg')),
        submit_error: @json(__('home.careers.submit_error')),
        browse_other_jobs: @json(__('home.careers.browse_other_jobs')),
        cannot_edit_title: @json(__('home.careers.cannot_edit_title')),
        already_applied_title: @json(__('home.careers.already_applied_title')),
        updated_title: @json(__('home.careers.updated_title')),
        submitted_title: @json(__('home.careers.submitted_title')),
        view_other_jobs: @json(__('home.careers.view_other_jobs')),
        error: @json(__('home.careers.error')),
    };

    let currentStep = 1;
    let existingApplicationData = null;

    // Wizard Step Navigation
    function goToStep(stepNum) {
        if (stepNum === 2) {
            // Validate Step 1
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            
            if (!name || !email || !phone) {
                showToast('warning', translations.warning || 'تنبيه', translations.fill_required || 'يرجى ملء جميع الحقول المطلوبة');
                return;
            }
        }
        
        // Hide and show step panels
        document.getElementById('form-step-1').classList.add('hidden');
        document.getElementById('form-step-2').classList.add('hidden');
        document.getElementById('form-step-' + stepNum).classList.remove('hidden');
        
        // Update Step indicators
        const dot1 = document.getElementById('step-dot-1');
        const dot2 = document.getElementById('step-dot-2');
        const label1 = document.getElementById('step-label-1');
        const label2 = document.getElementById('step-label-2');
        
        if (stepNum === 1) {
            dot1.className = "w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 step-dot-active";
            dot1.innerHTML = '<i class="fa-solid fa-user text-xs"></i>';
            dot2.className = "w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 step-dot-inactive";
            label1.className = "text-[10px] font-bold mt-2 text-slate-700 text-center";
            label2.className = "text-[10px] font-bold mt-2 text-slate-400 text-center";
        } else if (stepNum === 2) {
            dot1.className = "w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 step-dot-completed";
            dot1.innerHTML = '<i class="fa-solid fa-check text-xs"></i>';
            dot2.className = "w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 step-dot-active";
            label1.className = "text-[10px] font-bold mt-2 text-emerald-600 text-center";
            label2.className = "text-[10px] font-bold mt-2 text-slate-700 text-center";
        }
        
        currentStep = stepNum;
    }

    // Drag and Drop Upload System
    const dragDropArea = document.getElementById('dragDropArea');
    const resumeInput = document.getElementById('resumeInput');
    const dragDropPlaceholder = document.getElementById('dragDropPlaceholder');
    const dragDropFileInfo = document.getElementById('dragDropFileInfo');
    const selectedFileName = document.getElementById('selectedFileName');
    const selectedFileSize = document.getElementById('selectedFileSize');

    dragDropArea.addEventListener('click', () => resumeInput.click());

    dragDropArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        dragDropArea.classList.add('border-[#0B7988]', 'bg-teal-50/10');
    });

    dragDropArea.addEventListener('dragleave', () => {
        dragDropArea.classList.remove('border-[#0B7988]', 'bg-teal-50/10');
    });

    dragDropArea.addEventListener('drop', (e) => {
        e.preventDefault();
        dragDropArea.classList.remove('border-[#0B7988]', 'bg-teal-50/10');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            resumeInput.files = files;
            displaySelectedFileInfo(files[0]);
        }
    });

    resumeInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            displaySelectedFileInfo(e.target.files[0]);
        }
    });

    function displaySelectedFileInfo(file) {
        dragDropPlaceholder.classList.add('hidden');
        dragDropFileInfo.classList.remove('hidden');
        selectedFileName.textContent = file.name;
        selectedFileSize.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
    }

    function clearSelectedFile(event) {
        event.stopPropagation();
        resumeInput.value = '';
        dragDropPlaceholder.classList.remove('hidden');
        dragDropFileInfo.classList.add('hidden');
    }

    // Checking email for duplicate applications
    document.getElementById('email').addEventListener('blur', async function() {
        const email = this.value.trim();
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
                    message.textContent = translations.can_edit_msg || 'يمكنك تعديل طلبك السابق.';
                    alert.classList.remove('hidden');
                } else {
                    message.textContent = `${translations.stage_prefix || 'حالة الطلب'}: ${getStatusText(data.status)}. ${translations.cannot_edit_stage || 'لا يمكن تعديله الآن.'}`;
                    alert.classList.remove('hidden');
                }
            } else {
                document.getElementById('existingApplicationAlert').classList.add('hidden');
            }
        } catch (error) {
            console.error('Error checking application:', error);
        }
    });

    function loadExistingData() {
        if (!existingApplicationData) return;

        document.getElementById('name').value = existingApplicationData.name;
        document.getElementById('email').value = existingApplicationData.email;
        document.getElementById('phone').value = existingApplicationData.phone;
        document.getElementById('cover_letter').value = existingApplicationData.cover_letter || '';

        showToast('success', translations.data_loaded || 'تم تحميل البيانات', translations.data_loaded_desc || 'تم استيراد بياناتك السابقة بنجاح.');
        document.getElementById('existingApplicationAlert').classList.add('hidden');
    }

    function getStatusText(status) {
        const statuses = {
            'new': translations.status_new || 'جديد',
            'reviewing': translations.status_reviewing || 'قيد المراجعة',
            'shortlisted': translations.status_shortlisted || 'مقبول مبدئياً',
            'interview': translations.status_interview || 'مقابلة',
            'rejected': translations.status_rejected || 'مرفوض',
            'hired': translations.status_hired || 'مقبول نهائياً'
        };
        return statuses[status] || status;
    }

    // Submit application handler
    document.getElementById('sidebarApplyForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const resume = resumeInput.files[0];
        
        if (!name || !email || !phone) {
            showToast('warning', translations.warning || 'تنبيه', translations.fill_required || 'يرجى ملء جميع الحقول المطلوبة');
            goToStep(1);
            return;
        }
        
        if (!resume && !existingApplicationData) {
            showToast('warning', translations.warning || 'تنبيه', translations.upload_resume_required || 'يرجى رفع السيرة الذاتية');
            return;
        }
        
        const formData = new FormData(this);
        const submitBtn = document.getElementById('sidebarSubmitBtn');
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
                loadingOverlay.classList.remove('active');
                
                // Show Success Screen inside Sidebar Card
                const cardBody = document.querySelector('.sticky.top-8 > div');
                cardBody.innerHTML = `
                    <div class="text-center py-8 px-4 animate-slide-down">
                        <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
                            <i class="fa-solid fa-circle-check text-2xl"></i>
                        </div>
                        <h3 class="text-base font-extrabold text-slate-800 mb-2">
                            ${data.updated ? (translations.updated_title || 'تم التحديث بنجاح!') : (translations.submitted_title || 'تم التقديم بنجاح!')}
                        </h3>
                        <p class="text-xs text-slate-500 mb-6 leading-relaxed">
                            ${data.message || 'تم استلام طلبك بنجاح! سيتم التواصل معك قريباً.'}
                        </p>
                        <a href="{{ route('careers.index') }}" class="w-full py-2.5 bg-[#0B7988] hover:bg-[#085a66] text-white font-bold text-xs rounded-lg transition shadow-md hover:shadow-lg inline-flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-briefcase text-[10px]"></i> ${translations.view_other_jobs || 'تصفح الوظائف الأخرى'}
                        </a>
                    </div>
                `;
                
                // Global toast matching "Profile Created Successfully"
                showToast('success', translations.updated_title || 'نجاح التقديم', 'Profile Created Successfully');
            } else {
                loadingOverlay.classList.remove('active');
                submitBtn.disabled = false;
                
                if (data.already_applied) {
                    if (data.cannot_edit) {
                        showModal('info', translations.cannot_edit_title || 'لا يمكن التعديل', data.message, [{
                            text: translations.browse_other_jobs || 'تصفح الوظائف',
                            class: 'w-full bg-[#0B7988] text-white py-2 rounded-lg font-bold text-xs',
                            action: 'window.location.href = "{{ route("careers.index") }}"'
                        }]);
                    } else {
                        showModal('warning', translations.already_applied_title || 'تم التقديم مسبقاً', data.message, [{
                            text: translations.browse_other_jobs || 'تصفح الوظائف',
                            class: 'w-full bg-[#0B7988] text-white py-2 rounded-lg font-bold text-xs',
                            action: 'window.location.href = "{{ route("careers.index") }}"'
                        }]);
                    }
                } else {
                    showToast('error', translations.error || 'خطأ', data.message || translations.submit_error);
                }
            }
        } catch (error) {
            console.error('Error submitting application:', error);
            loadingOverlay.classList.remove('active');
            submitBtn.disabled = false;
            showToast('error', translations.error || 'خطأ', translations.submit_error || 'حدث خطأ في الشبكة، يرجى المحاولة لاحقاً');
        }
    });

    // Edit Modal Logic (Fallback legacy support)
    function openEditModal() {
        if (!applicationData) return;
        document.getElementById('editName').value = applicationData.name;
        document.getElementById('editEmail').value = applicationData.email;
        document.getElementById('editPhone').value = applicationData.phone;
        document.getElementById('editCoverLetter').value = applicationData.cover_letter || '';
        if (applicationData.resume_name) {
            document.getElementById('currentResume').textContent = `${translations.current_resume}: ${applicationData.resume_name}`;
        }
        document.getElementById('editModal').style.display = 'flex';
    }

    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }

    document.getElementById('editApplicationForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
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
                showToast('success', translations.update_success || 'نجح التعديل', 'Profile Updated Successfully');
                setTimeout(() => {
                    closeEditModal();
                    location.reload();
                }, 1500);
            } else {
                showToast('error', translations.error, data.message || translations.update_error);
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('error', translations.error, translations.update_error);
        }
    });
</script>

@endsection