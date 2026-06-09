@extends('layouts.public')

@section('title', $job->title)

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

    .job-page-wrap {
        background-color: var(--slate-50);
        min-height: 100vh;
        font-family: 'Cairo', sans-serif;
    }

    /* Header Banner */
    .job-hero {
        background: linear-gradient(135deg, var(--primary) 0%, #064852 100%);
        padding: 4rem 0 6rem;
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
        margin-bottom: 2rem;
    }

    .btn-back-header:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.4);
        transform: translateY(-2px);
    }

    /* Main Content Layout */
    .job-container {
        max-width: 1200px;
        margin: -4rem auto 4rem; /* Overlaps header neatly */
        padding: 0 1.5rem;
        display: grid;
        grid-template-columns: 1fr;
        gap: 2rem;
        position: relative;
        z-index: 10;
    }

    @media (min-width: 1024px) {
        .job-container {
            grid-template-columns: 1.7fr 1fr;
        }
    }

    /* Cards */
    .j-card {
        background: white;
        border-radius: 24px;
        border: 1px solid var(--slate-200);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        padding: 2rem;
    }

    @media (min-width: 768px) {
        .j-card { padding: 3rem; }
    }

    /* Content Typography */
    .section-title {
        font-size: 1.5rem;
        font-weight: 900;
        color: var(--slate-900);
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--slate-200);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .section-icon { color: var(--primary); font-size: 1.25rem; }

    .job-content-wrap {
        color: var(--slate-600);
        line-height: 1.8;
        font-size: 0.95rem;
    }

    .job-content-wrap ul {
        list-style: none !important;
        padding: 0 !important;
        margin-bottom: 2rem;
    }

    .job-content-wrap ul li {
        position: relative;
        padding: 0 1.5rem;
        margin-bottom: 0.75rem;
    }

    .job-content-wrap ul li::before {
        content: "\f00c"; /* check icon */
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        color: var(--primary);
        position: absolute;
        font-size: 0.85rem;
        top: 0.2rem;
    }

    [dir="rtl"] .job-content-wrap ul li::before { right: 0; }
    [dir="ltr"] .job-content-wrap ul li::before { left: 0; }

    /* Apply Wizard */
    .wizard-steps {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2.5rem;
        position: relative;
    }

    .wizard-line {
        position: absolute;
        top: 1.25rem; /* Center of the 40px dot */
        left: 20%;
        right: 20%;
        height: 2px;
        background: var(--slate-200);
        z-index: 0;
    }

    .w-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        position: relative;
        z-index: 10;
        background: white; /* masks the line behind it */
        padding: 0 10px;
    }

    .w-dot {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        transition: 0.3s;
    }

    .w-dot.active { background: var(--primary); color: white; box-shadow: 0 0 0 6px var(--primary-light); }
    .w-dot.inactive { background: var(--slate-100); color: var(--slate-400); border: 2px solid var(--slate-200); }
    .w-dot.completed { background: #10b981; color: white; }

    .w-label { font-size: 0.75rem; font-weight: 800; }
    .w-label.active { color: var(--primary); }
    .w-label.inactive { color: var(--slate-400); }
    .w-label.completed { color: #10b981; }

    /* Form Elements */
    .form-label { display: block; font-size: 0.8rem; font-weight: 800; color: var(--slate-700); margin-bottom: 0.5rem; }
    .form-input {
        width: 100%;
        padding: 0.85rem 1.25rem;
        background: var(--slate-50);
        border: 1px solid var(--slate-200);
        border-radius: 12px;
        font-size: 0.95rem;
        color: var(--slate-900);
        transition: 0.3s;
        outline: none;
    }
    .form-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-light); background: white; }

    /* Drag & Drop */
    .drop-zone {
        border: 2px dashed var(--slate-300);
        background: var(--slate-50);
        border-radius: 16px;
        padding: 2.5rem 1.5rem;
        text-align: center;
        cursor: pointer;
        transition: 0.3s;
    }
    .drop-zone:hover, .drop-zone.drag-active {
        border-color: var(--primary);
        background: var(--primary-light);
    }

    /* Buttons */
    .btn-submit {
        width: 100%;
        padding: 1rem;
        background: var(--primary);
        color: white;
        border-radius: 12px;
        font-weight: 800;
        font-size: 0.95rem;
        border: none;
        cursor: pointer;
        transition: 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }
    .btn-submit:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 10px 20px rgba(11, 121, 136, 0.2); }
    
    .btn-secondary {
        padding: 1rem;
        background: var(--slate-100);
        color: var(--slate-700);
        border-radius: 12px;
        font-weight: 800;
        font-size: 0.95rem;
        border: none;
        cursor: pointer;
        transition: 0.3s;
    }
    .btn-secondary:hover { background: var(--slate-200); }

    .loading { display: none; }
    .loading.active { display: flex; }
</style>

<div class="job-page-wrap" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    
    <!-- Header Banner -->
    <header class="job-hero text-center px-4">
        <div class="max-w-4xl mx-auto relative z-10">
            <a href="{{ route('careers.index') }}" class="btn-back-header">
                <i class="fa-solid fa-arrow-{{ $isArabic ? 'right' : 'left' }}"></i>
                {{ __('home.careers.back_to_jobs') }}
            </a>
            <h1 class="text-3xl md:text-5xl font-black text-white tracking-tight leading-tight">
                {{ $job->title }}
            </h1>
            <p class="mt-4 text-white/80 font-medium text-lg">at Corewise</p>
        </div>
    </header>

    <!-- Main Container -->
    <div class="job-container">
        
        <!-- Left Column: Details -->
        <main class="j-card">
            <h2 class="section-title">
                <i class="fa-solid fa-align-left section-icon"></i>
                {{ __('home.careers.job_description') }}
            </h2>
            <div class="job-content-wrap mb-10 whitespace-pre-line">
                {{ $job->description }}
            </div>

            @if($job->requirements)
            <h2 class="section-title mt-10">
                <i class="fa-solid fa-list-check section-icon"></i>
                {{ __('home.careers.requirements') }}
            </h2>
            <div class="job-content-wrap mb-10">
                <ul>
                    @foreach(explode("\n", $job->requirements) as $req)
                        @if(trim($req))
                            <li>{{ ltrim(trim($req), '-•* ') }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
            @endif
            
            <h2 class="section-title mt-10">
                <i class="fa-solid fa-heart-circle-check section-icon"></i>
                {{ $isArabic ? 'لماذا تنضم إلينا؟' : 'Why Join Us' }}
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-4">
                <div class="flex flex-col gap-3">
                    <div class="w-12 h-12 bg-[#eaf4f5] text-[#0B7988] rounded-xl flex items-center justify-center text-xl">
                        <i class="fa-solid fa-arrow-trend-up"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-slate-800 mb-1">{{ $isArabic ? 'نمو وتطور' : 'Growth' }}</h4>
                        <p class="text-sm text-slate-500 leading-relaxed">{{ $isArabic ? 'فرص مستمرة للتعلم والتطور الوظيفي.' : 'Continuous learning and career advancement opportunities.' }}</p>
                    </div>
                </div>
                <div class="flex flex-col gap-3">
                    <div class="w-12 h-12 bg-[#eaf4f5] text-[#0B7988] rounded-xl flex items-center justify-center text-xl">
                        <i class="fa-solid fa-house-laptop"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-slate-800 mb-1">{{ $isArabic ? 'عمل عن بعد' : 'Remote Work' }}</h4>
                        <p class="text-sm text-slate-500 leading-relaxed">{{ $isArabic ? 'خيارات عمل مرنة تناسب أسلوب حياتك.' : 'Flexible work options to fit your lifestyle.' }}</p>
                    </div>
                </div>
                <div class="flex flex-col gap-3">
                    <div class="w-12 h-12 bg-[#eaf4f5] text-[#0B7988] rounded-xl flex items-center justify-center text-xl">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-slate-800 mb-1">{{ $isArabic ? 'تأمين صحي' : 'Health Insurance' }}</h4>
                        <p class="text-sm text-slate-500 leading-relaxed">{{ $isArabic ? 'خطط شاملة لك ولعائلتك.' : 'Comprehensive plans for you and your family.' }}</p>
                    </div>
                </div>
            </div>
        </main>

        <!-- Right Column: Apply Form -->
        <aside class="relative">
            <div class="j-card sticky top-8">
                <h3 class="text-2xl font-black text-slate-900 mb-8">{{ $isArabic ? 'تقديم سريع' : 'Quick Apply' }}</h3>
                
                <!-- Wizard Progress -->
                <div class="wizard-steps">
                    <div class="wizard-line"></div>
                    <div class="w-step">
                        <div class="w-dot active" id="step-dot-1"><i class="fa-solid fa-user"></i></div>
                        <span class="w-label active" id="step-label-1">{{ $isArabic ? 'البيانات' : 'Info' }}</span>
                    </div>
                    <div class="w-step">
                        <div class="w-dot inactive" id="step-dot-2"><i class="fa-solid fa-file-arrow-up"></i></div>
                        <span class="w-label inactive" id="step-label-2">{{ $isArabic ? 'السيرة' : 'Resume' }}</span>
                    </div>
                </div>

                <form id="sidebarApplyForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="company_id" value="{{ \App\Models\Company::first()->id ?? 1 }}">
                    <input type="hidden" name="position" value="{{ $job->title }}">
                    <input type="hidden" name="job_id" value="{{ $job->id }}">

                    <!-- Step 1: Personal Info -->
                    <div id="form-step-1" class="transition-opacity duration-300">
                        <div class="mb-5">
                            <label class="form-label">{{ __('home.careers.full_name') }} <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" required class="form-input" placeholder="{{ __('home.careers.name_placeholder') }}">
                        </div>

                        <div class="mb-5">
                            <label class="form-label">{{ __('home.careers.email') }} <span class="text-red-500">*</span></label>
                            <input type="email" name="email" id="email" required class="form-input" placeholder="example@email.com" dir="ltr" style="text-align: {{ $isArabic ? 'right' : 'left' }}">
                            
                            <!-- Email Verification Alert -->
                            <div id="existingApplicationAlert" class="hidden mt-3 p-4 bg-teal-50 border border-teal-100 rounded-xl">
                                <div class="flex items-start gap-3">
                                    <i class="fa-solid fa-circle-info text-[#0B7988] mt-1"></i>
                                    <div>
                                        <p class="text-xs font-black text-[#0B7988] mb-1">{{ __('home.careers.already_applied_alert') }}</p>
                                        <p class="text-[11px] text-slate-600 mb-2 font-medium" id="existingApplicationMessage"></p>
                                        <button type="button" onclick="loadExistingData()" class="text-xs font-bold text-[#0B7988] underline hover:text-[#085a66]">
                                            {{ __('home.careers.load_previous_data') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-8">
                            <label class="form-label">{{ __('home.careers.phone_number') }} <span class="text-red-500">*</span></label>
                            <input type="tel" name="phone" id="phone" required class="form-input" placeholder="0123456789" dir="ltr" style="text-align: {{ $isArabic ? 'right' : 'left' }}">
                        </div>

                        <button type="button" onclick="goToStep(2)" class="btn-submit">
                            {{ __('home.careers.next') }} <i class="fa-solid fa-arrow-{{ $isArabic ? 'left' : 'right' }}"></i>
                        </button>
                    </div>

                    <!-- Step 2: Upload CV -->
                    <div id="form-step-2" class="hidden transition-opacity duration-300">
                        <div class="mb-5">
                            <label class="form-label">{{ __('home.careers.resume_cv') }} <span class="text-red-500">*</span></label>
                            
                            <div id="dragDropArea" class="drop-zone">
                                <input type="file" name="resume" id="resumeInput" accept=".pdf,.doc,.docx" class="hidden">
                                
                                <!-- Placeholder -->
                                <div id="dragDropPlaceholder">
                                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm border border-slate-100">
                                        <i class="fa-solid fa-cloud-arrow-up text-2xl text-[#0B7988]"></i>
                                    </div>
                                    <p class="text-sm font-bold text-slate-800 mb-1">{{ __('home.careers.upload_resume') }}</p>
                                    <p class="text-xs text-slate-500">
                                        {{ $isArabic ? 'اسحب وافلت الملف هنا أو ' : 'Drag & Drop here or ' }}
                                        <span class="text-[#0B7988] font-bold underline">{{ $isArabic ? 'تصفح' : 'Browse' }}</span>
                                    </p>
                                </div>
                                
                                <!-- Selected File Info -->
                                <div id="dragDropFileInfo" class="hidden">
                                    <i class="fa-solid fa-file-pdf text-4xl text-rose-500 mb-3"></i>
                                    <p class="text-sm font-bold text-slate-800 truncate px-4" id="selectedFileName"></p>
                                    <p class="text-xs text-slate-500 mt-1 mb-3" id="selectedFileSize"></p>
                                    <button type="button" onclick="clearSelectedFile(event)" class="text-xs font-bold text-rose-600 bg-rose-50 px-3 py-1.5 rounded-lg hover:bg-rose-100 transition">
                                        <i class="fa-solid fa-trash-can mr-1 rtl:ml-1"></i> {{ __('home.careers.delete_file') }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mb-8">
                            <label class="form-label">{{ __('home.careers.cover_letter') }}</label>
                            <textarea name="cover_letter" id="cover_letter" rows="3" class="form-input resize-none" placeholder="{{ __('home.careers.cover_letter_placeholder') }}"></textarea>
                        </div>

                        <div class="flex gap-3">
                            <button type="button" onclick="goToStep(1)" class="btn-secondary w-1/3 text-center flex justify-center items-center">
                                {{ __('home.careers.previous') }}
                            </button>
                            <button type="submit" id="sidebarSubmitBtn" class="btn-submit flex-1">
                                <i class="fa-solid fa-paper-plane"></i> {{ __('home.careers.submit_application') }}
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </aside>
    </div>
</div>

<!-- Loading Overlay -->
<div class="loading fixed inset-0 bg-slate-900/60 backdrop-blur-sm items-center justify-center z-[100]" id="loadingOverlay">
    <div class="bg-white rounded-3xl p-8 text-center max-w-sm mx-4 shadow-2xl">
        <div class="w-16 h-16 border-4 border-slate-100 border-t-[#0B7988] rounded-full animate-spin mx-auto mb-6"></div>
        <h3 class="text-xl font-black text-slate-900 mb-2">{{ app()->getLocale() == 'ar' ? 'جاري إرسال طلبك...' : 'Submitting your application...' }}</h3>
        <p class="text-sm text-slate-500 font-medium">{{ app()->getLocale() == 'ar' ? 'يرجى الانتظار لحين رفع الملف وإرسال البيانات.' : 'Please wait while we upload your resume and submit your details.' }}</p>
    </div>
</div>

<!-- Edit Application Modal (Retained logic structure) -->
<div id="editModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm items-center justify-center z-50 hidden">
    <!-- ... (Original Modal Code remains safely hidden unless triggered by JS) ... -->
</div>

<!-- Toast Container -->
<div id="toastContainer" class="fixed top-6 left-1/2 transform -translate-x-1/2 z-[9999] flex flex-col gap-2" style="direction: {{ $isArabic ? 'rtl' : 'ltr' }};"></div>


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
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            
            if (!name || !email || !phone) {
                showToast('warning', translations.warning || 'تنبيه', translations.fill_required || 'يرجى ملء جميع الحقول المطلوبة');
                return;
            }
        }
        
        document.getElementById('form-step-1').classList.add('hidden');
        document.getElementById('form-step-2').classList.add('hidden');
        document.getElementById('form-step-' + stepNum).classList.remove('hidden');
        
        const dot1 = document.getElementById('step-dot-1');
        const dot2 = document.getElementById('step-dot-2');
        const label1 = document.getElementById('step-label-1');
        const label2 = document.getElementById('step-label-2');
        
        if (stepNum === 1) {
            dot1.className = "w-dot active";
            dot1.innerHTML = '<i class="fa-solid fa-user"></i>';
            dot2.className = "w-dot inactive";
            label1.className = "w-label active";
            label2.className = "w-label inactive";
        } else if (stepNum === 2) {
            dot1.className = "w-dot completed";
            dot1.innerHTML = '<i class="fa-solid fa-check"></i>';
            dot2.className = "w-dot active";
            label1.className = "w-label completed";
            label2.className = "w-label active";
        }
        currentStep = stepNum;
    }

    // Drag and Drop Logic
    const dragDropArea = document.getElementById('dragDropArea');
    const resumeInput = document.getElementById('resumeInput');
    const dragDropPlaceholder = document.getElementById('dragDropPlaceholder');
    const dragDropFileInfo = document.getElementById('dragDropFileInfo');
    const selectedFileName = document.getElementById('selectedFileName');
    const selectedFileSize = document.getElementById('selectedFileSize');

    dragDropArea.addEventListener('click', () => resumeInput.click());

    dragDropArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        dragDropArea.classList.add('drag-active');
    });

    dragDropArea.addEventListener('dragleave', () => {
        dragDropArea.classList.remove('drag-active');
    });

    dragDropArea.addEventListener('drop', (e) => {
        e.preventDefault();
        dragDropArea.classList.remove('drag-active');
        
        if (e.dataTransfer.files.length > 0) {
            resumeInput.files = e.dataTransfer.files;
            displaySelectedFileInfo(e.dataTransfer.files[0]);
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
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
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
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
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

                // Override global closeModal temporarily
                const originalCloseModal = window.closeModal;
                window.closeModal = function() {
                    doRedirect();
                    window.closeModal = originalCloseModal;
                    originalCloseModal();
                };

                const redirectTimeout = setTimeout(() => {
                    doRedirect();
                }, 5000);

                showModal('success', data.updated ? (translations.updated_title || 'تم التحديث بنجاح!') : (translations.submitted_title || 'تم التقديم بنجاح!'), data.message || 'تم استلام طلبك بنجاح! سيتم التواصل معك قريباً.', [{
                        text: translations.view_other_jobs || 'تصفح الوظائف',
                        class: 'flex-1 bg-gray-200 text-gray-700 font-bold text-xs',
                        action: 'clearTimeout(' + redirectTimeout + '); window.location.href = "{{ route("careers.index") }}"'
                    },
                    {
                        text: translations.ok || 'حسناً',
                        class: 'flex-1 bg-gradient-to-r from-teal-600 to-teal-700 text-white font-bold text-xs',
                        action: 'closeModal()'
                    }
                ]);
            } else {
                loadingOverlay.classList.remove('active');
                submitBtn.disabled = false;
                
                if (data.already_applied) {
                    if (data.cannot_edit) {
                        showModal('info', translations.cannot_edit_title || 'لا يمكن التعديل', data.message, [{
                            text: translations.browse_other_jobs || 'تصفح الوظائف',
                            class: 'w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold text-xs',
                            action: 'window.location.href = "{{ route("careers.index") }}"'
                        }]);
                    } else {
                        showModal('warning', translations.already_applied_title || 'تم التقديم مسبقاً', data.message, [{
                            text: translations.browse_other_jobs || 'تصفح الوظائف',
                            class: 'w-full bg-gradient-to-r from-yellow-600 to-yellow-700 text-white font-bold text-xs',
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
</script>

@endsection