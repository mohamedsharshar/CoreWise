@extends('layouts.dashboard')

@section('title', __('ats.title_ats'))
@section('page_title', __('ats.page_title_ats'))

@push('styles')
<style>
    /* =========================================
       Corewise Modern ATS Design System (Redesigned)
       ========================================= */
    :root {
        --primary: #085a66; /* from screenshot */
        --primary-hover: #064048;
        --primary-light: #eaf4f5;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --text-light: #94a3b8;
        --bg-main: #f8fafc;
        --card-bg: #ffffff;
        --border-color: #e2e8f0;
        
        /* Status Colors */
        --success: #10b981; --success-bg: #d1fae5;
        --danger: #ef4444;  --danger-bg: #fee2e2;
        --warning: #f59e0b; --warning-bg: #fef3c7;
        --info: #3b82f6;    --info-bg: #dbeafe;
        --purple: #8b5cf6;  --purple-bg: #f3e8ff;
    }

    .ats-page-wrap {
        font-family: 'Cairo', sans-serif;
        display: flex;
        flex-direction: column;
        gap: 2rem;
        padding-bottom: 3rem;
    }

    /* --- Stats Cards --- */
    .ats-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
    }

    .ats-stat-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        position: relative;
    }

    .ats-stat-card--purple {
        border-color: #d8b4fe;
        background: linear-gradient(135deg, #ffffff 0%, #faf5ff 100%);
    }

    .ats-stat-card__head {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .ats-stat-card__title {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-muted);
        margin: 0;
    }

    .ats-stat-card__icon {
        color: var(--text-dark);
        font-size: 1.1rem;
    }
    
    .ats-stat-card--purple .ats-stat-card__icon {
        color: var(--purple);
    }

    .ats-stat-card__value {
        font-size: 2.2rem;
        font-weight: 900;
        color: var(--text-dark);
        margin: 0;
        display: flex;
        align-items: baseline;
        gap: 0.5rem;
    }

    .ats-stat-card__trend {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--success);
    }

    /* --- Sections & Cards --- */
    .ats-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .ats-section-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
    }
    
    .ats-section-link {
        color: var(--primary);
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
    }

    /* --- Buttons --- */
    .ats-btn {
        display: inline-flex; align-items: center; justify-content: center;
        gap: 0.5rem; padding: 0.6rem 1.25rem; border-radius: 8px; font-weight: 600;
        font-size: 0.9rem; cursor: pointer; transition: 0.2s; border: 1px solid transparent; white-space: nowrap;
    }
    .ats-btn--primary { background: var(--primary); color: white; }
    .ats-btn--primary:hover { background: var(--primary-hover); }
    .ats-btn--outline { background: transparent; color: var(--text-dark); border-color: var(--border-color); }
    .ats-btn--outline:hover { background: var(--bg-main); }
    .ats-btn--danger-outline { background: transparent; color: var(--danger); border-color: var(--danger); }
    .ats-btn--danger-outline:hover { background: var(--danger-bg); }
    
    .ats-icon-btn {
        width: 32px; height: 32px; border-radius: 6px;
        display: inline-flex; align-items: center; justify-content: center;
        border: none; cursor: pointer; transition: 0.2s; background: transparent;
    }
    .ats-icon-btn:hover { background: var(--bg-main); }
    .ats-icon-btn--danger { color: var(--danger); }
    .ats-icon-btn--primary { color: var(--primary); }
    .ats-icon-btn--purple { color: var(--purple); }
    .ats-icon-btn--warn { color: var(--warning); }
    .ats-icon-btn--success { color: var(--success); }

    /* --- Jobs Grid --- */
    .ats-jobs {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.5rem;
    }

    .ats-job {
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 1.5rem;
        background: white;
        display: flex;
        flex-direction: column;
    }

    .ats-job__head {
        display: flex; justify-content: space-between; align-items: flex-start;
    }

    .ats-job__title {
        font-size: 1.1rem; font-weight: 700; color: var(--text-dark); margin: 0 0 0.25rem 0;
    }

    .ats-job__dept-badge {
        background: var(--bg-main); color: var(--text-muted); font-size: 0.75rem; font-weight: 600;
        padding: 0.25rem 0.5rem; border-radius: 4px;
    }
    .ats-job__dept-badge--engineering { background: #d1fae5; color: #047857; }
    .ats-job__dept-badge--design { background: #dbeafe; color: #1d4ed8; }

    .ats-job__subtitle {
        font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.25rem;
    }

    .ats-job__pills {
        display: flex; gap: 0.75rem; margin-bottom: 1.5rem;
    }

    .ats-job__pill {
        display: inline-flex; align-items: center; gap: 0.4rem;
        background: var(--bg-main); padding: 0.35rem 0.75rem;
        border-radius: 99px; font-size: 0.8rem; color: var(--text-muted); font-weight: 600;
    }

    .ats-job__actions {
        display: flex; gap: 0.5rem; margin-top: auto;
    }

    .ats-job__manage { flex: 1; }

    .ats-job-add {
        border: 2px dashed var(--border-color);
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: transparent;
        cursor: pointer;
        transition: 0.2s;
        min-height: 200px;
        gap: 1rem;
        color: var(--text-muted);
    }
    .ats-job-add:hover { background: white; border-color: var(--primary); color: var(--primary); }
    .ats-job-add i { background: var(--primary-light); color: var(--primary); width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
    .ats-job-add span { font-weight: 600; font-size: 0.95rem; }

    /* --- Filters Bar --- */
    .ats-filters {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .ats-filter-btn {
        background: white; border: 1px solid var(--border-color); border-radius: 8px;
        padding: 0.6rem 1rem; display: flex; align-items: center; gap: 0.5rem;
        font-size: 0.9rem; font-weight: 600; color: var(--text-dark); cursor: pointer;
    }

    .ats-search {
        flex: 1; position: relative;
    }
    .ats-search input {
        width: 100%; border: 1px solid var(--border-color); border-radius: 8px;
        padding: 0.6rem 1rem; padding-right: 2.5rem; font-size: 0.9rem;
    }
    [dir="ltr"] .ats-search input { padding-right: 1rem; padding-left: 2.5rem; }
    .ats-search i {
        position: absolute; top: 50%; transform: translateY(-50%); color: var(--text-light);
    }
    [dir="rtl"] .ats-search i { right: 1rem; }
    [dir="ltr"] .ats-search i { left: 1rem; }

    /* --- Data Tables (Used for CV Section) --- */
    .ats-table-wrap {
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
        background: white;
    }
    .ats-table-scroll { overflow-x: auto; }
    .ats-table { width: 100%; border-collapse: collapse; text-align: right; }
    [dir="ltr"] .ats-table { text-align: left; }
    .ats-table thead { background: var(--bg-main); }
    .ats-table th {
        padding: 1rem; font-size: 0.8rem; font-weight: 700; color: var(--text-muted);
        border-bottom: 1px solid var(--border-color); white-space: nowrap;
    }
    .ats-table td {
        padding: 1rem; vertical-align: middle; border-bottom: 1px solid var(--border-color);
        font-size: 0.9rem; color: var(--text-dark);
    }
    .ats-table tbody tr:last-child td { border-bottom: none; }
    .ats-table tbody tr:hover { background: #f8fbfa; }

    /* --- Applicant List (Cards) --- */
    .ats-applicant-list {
        display: flex; flex-direction: column; gap: 1rem;
    }

    .ats-applicant-row {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        transition: 0.2s;
    }
    .ats-applicant-row:hover { border-color: var(--primary); box-shadow: 0 4px 12px rgba(0,0,0,0.03); }

    .ats-app-left { display: flex; align-items: center; gap: 1rem; min-width: 200px; }
    .ats-app-avatar {
        width: 44px; height: 44px; background: var(--primary-light); color: var(--primary);
        border-radius: 10px; display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 1rem; flex-shrink: 0;
    }
    .ats-app-info h4 { margin: 0; font-size: 0.95rem; font-weight: 700; color: var(--text-dark); }
    .ats-app-info p { margin: 0; font-size: 0.8rem; color: var(--text-muted); }

    .ats-app-middle { display: flex; align-items: center; gap: 1.5rem; flex: 1; justify-content: flex-start; flex-wrap: wrap; }
    .ats-app-badge {
        background: var(--card-bg); border: 1px solid var(--border-color);
        padding: 0.35rem 0.75rem; border-radius: 6px; font-size: 0.8rem; font-weight: 600; color: var(--text-dark);
    }
    .ats-app-date { font-size: 0.85rem; color: var(--text-muted); font-weight: 500; }
    
    .ats-match-progress { display: flex; align-items: center; gap: 0.5rem; width: 120px; }
    .ats-match-bar { flex: 1; height: 6px; background: var(--border-color); border-radius: 99px; overflow: hidden; }
    .ats-match-fill { height: 100%; border-radius: 99px; background: var(--success); }
    .ats-match-fill--mid { background: var(--warning); }
    .ats-match-fill--low { background: var(--danger); }
    .ats-match-text { font-size: 0.8rem; font-weight: 700; color: var(--text-dark); }

    .ats-ai-score-pill {
        display: inline-flex; align-items: center; gap: 0.4rem;
        background: var(--purple-bg); border: 1px solid #d8b4fe;
        padding: 0.35rem 0.6rem; border-radius: 6px; color: var(--primary); font-weight: 700; font-size: 0.85rem;
    }
    .ats-ai-score-pill i { color: var(--purple); }

    .ats-status-pill {
        padding: 0.35rem 0.75rem; border-radius: 99px; font-size: 0.8rem; font-weight: 600;
    }
    .ats-status-pill--new { background: var(--info-bg); color: #1d4ed8; }
    .ats-status-pill--reviewing { background: var(--warning-bg); color: #b45309; }
    .ats-status-pill--shortlisted { background: var(--success-bg); color: #047857; }
    .ats-status-pill--interview { background: var(--purple-bg); color: #4338ca; }
    .ats-status-pill--rejected { background: var(--danger-bg); color: #b91c1c; }
    .ats-status-pill--hired { background: var(--primary-light); color: var(--primary); }

    .ats-app-right { display: flex; align-items: center; gap: 1.5rem; justify-content: flex-end; }
    .ats-app-phone { font-size: 0.85rem; color: var(--text-muted); font-family: monospace; }
    .ats-app-actions { display: flex; gap: 0.25rem; }

    /* --- Run AI Batch Button --- */
    .ats-batch-btn-container { text-align: center; margin-top: 2rem; }
    .ats-batch-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
        background: white; border: 1px solid #d8b4fe; border-radius: 20px;
        padding: 0.6rem 1.5rem; font-size: 0.9rem; font-weight: 600; color: var(--purple);
        cursor: pointer; transition: 0.2s;
    }
    .ats-batch-btn:hover { background: var(--purple-bg); }

    /* Modals & Utilities */
    .hidden { display: none !important; }

    .ats-modal { position: fixed; inset: 0; z-index: 1000; display: flex; align-items: center; justify-content: center; padding: 1rem; }
    .ats-modal__backdrop { position: absolute; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); }
    
    .ats-modal__panel {
        position: relative; background: white; border-radius: 24px;
        width: 100%; max-width: 500px; box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        animation: modalSlideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        overflow: hidden;
    }
    @keyframes modalSlideUp {
        from { opacity: 0; transform: translateY(20px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .ats-modal__head {
        padding: 1.5rem 2rem; border-bottom: 1px solid var(--border-color);
        display: flex; justify-content: space-between; align-items: center;
    }
    .ats-modal__head h3 { font-size: 1.25rem; font-weight: 900; color: var(--text-dark); margin: 0; }
    .ats-modal__close {
        width: 36px; height: 36px; border-radius: 10px; border: none;
        background: var(--bg-main); color: var(--text-muted); cursor: pointer; transition: 0.2s;
    }
    .ats-modal__close:hover { background: var(--danger-bg); color: var(--danger); }

    .ats-modal__body { padding: 2rem; max-height: 70vh; overflow-y: auto; }
    .ats-modal__foot { padding: 1.5rem 2rem; background: var(--bg-main); border-top: 1px solid var(--border-color); display: flex; gap: 1rem; }
    .ats-modal__foot .ats-btn { flex: 1; }

    /* Forms in Modals */
    .ats-field { margin-bottom: 1.25rem; }
    .ats-field__label { display: block; font-size: 0.85rem; font-weight: 800; color: var(--text-dark); margin-bottom: 0.5rem; }
    .ats-field__input, .ats-field__select {
        width: 100%; padding: 0.85rem 1rem; border: 1px solid var(--border-color);
        border-radius: 12px; font-size: 0.95rem; background: var(--bg-main);
        transition: 0.3s; font-family: inherit; outline: none; color: var(--text-dark);
    }
    .ats-field__input:focus, .ats-field__select:focus { border-color: var(--primary); background: white; box-shadow: 0 0 0 3px var(--primary-light); }
    .ats-field__textarea { resize: vertical; min-height: 100px; }

    /* Job Details Modal Grid */
    .job-details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
    .job-detail-item { display: flex; flex-direction: column; gap: 0.5rem; }
    .job-detail-item.full-width { grid-column: 1 / -1; }
    .job-detail-label { font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; }
    .job-detail-value {
        font-size: 0.95rem; font-weight: 700; color: var(--text-dark); margin: 0;
        padding: 0.75rem 1rem; background: var(--bg-main); border-radius: 10px; border: 1px solid var(--border-color);
    }

    /* Popups (Alerts/Confirmations) */
    .custom-popup-overlay { position: fixed; inset: 0; z-index: 10000; display: flex; align-items: center; justify-content: center; background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(4px); animation: fadeIn 0.2s ease; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    .custom-popup { background: white; border-radius: 24px; padding: 2.5rem 2rem; width: 90%; max-width: 400px; text-align: center; box-shadow: 0 25px 50px rgba(0,0,0,0.15); animation: modalSlideUp 0.3s ease; }
    .popup-icon { width: 70px; height: 70px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 2rem; }
    .warning-icon { background: var(--warning-bg); color: var(--warning); }
    .success-icon { background: var(--success-bg); color: var(--success); }
    .error-icon { background: var(--danger-bg); color: var(--danger); }
    .loading-icon { background: var(--primary-light); color: var(--primary); }
    .popup-title { font-size: 1.4rem; font-weight: 900; color: var(--text-dark); margin-bottom: 0.5rem; }
    .popup-message { font-size: 0.95rem; color: var(--text-muted); margin-bottom: 2rem; line-height: 1.6; }
    .popup-buttons { display: flex; gap: 0.75rem; justify-content: center; }
    .popup-btn { padding: 0.75rem 1.5rem; border-radius: 12px; font-weight: 800; cursor: pointer; border: none; transition: 0.2s; font-size: 0.95rem; flex: 1; }
    .popup-btn-confirm { background: var(--warning); color: white; }
    .popup-btn-cancel { background: var(--bg-main); color: var(--text-muted); border: 1px solid var(--border-color); }

    /* Responsive */
    @media (max-width: 768px) {
        .job-details-grid { grid-template-columns: 1fr; }
        .ats-applicant-row { flex-direction: column; align-items: flex-start; }
        .ats-app-right, .ats-app-middle { width: 100%; justify-content: space-between; }
    }
</style>
@endpush

@section('content')
@php
    $atsRoutePrefix = auth()->user()?->hasRole(['admin', 'super-admin']) ? 'admin.ats' : 'hr.ats';
@endphp

<div class="ats-page-wrap" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    

    {{-- ───── Jobs Section ───── --}}
    <section>
        <div class="ats-section-header">
            <h2 class="ats-section-title">{{ __('ats.available_jobs') }}</h2>
            <a href="#" class="ats-section-link">{{ __('ats.view_all') }}</a>
        </div>

        <div class="ats-jobs">
            @foreach($jobs as $job)
            <article class="ats-job" data-job-id="{{ $job->id }}">
                <div class="ats-job__head">
                    <div>
                        <h3 class="ats-job__title">{{ $job->title }}</h3>
                        <p class="ats-job__subtitle">{{ __('ats.recruitment_dept_full_time') }}</p>
                    </div>
                    <span class="ats-job__dept-badge">{{ __('ats.general_dept') }}</span>
                </div>
                
                <div class="ats-job__pills">
                    <span class="ats-job__pill">
                        <i class="fa-solid fa-users text-primary"></i> 
                        {{ \App\Models\Applicant::where('position', $job->title)->count() }} {{ __('ats.applicants_word') }}
                    </span>
                    <span class="ats-job__pill">
                        <i class="fa-regular fa-clock text-primary"></i> 
                        {{ $job->created_at ? $job->created_at->diffForHumans() : __('ats.one_day_ago') }}
                    </span>
                </div>

                <div class="ats-job__actions">
                    <button onclick="showJobDetailsModal({{ $job->id }}, '{{ addslashes($job->title) }}', '{{ addslashes($job->description) }}', '{{ addslashes($job->requirements ?? '') }}', '', '', '', 0, 0, '')"
                        class="ats-btn ats-btn--primary ats-job__manage">
                        {{ __('ats.manage') }}
                    </button>
                    
                    <button onclick="editJob({{ $job->id }}, JSON.parse('{{ addslashes(json_encode($job->getTranslations('title') ?? ['ar'=>'','en'=>''])) }}'), JSON.parse('{{ addslashes(json_encode($job->getTranslations('description') ?? ['ar'=>'','en'=>''])) }}'), '{{ addslashes($job->requirements ?? '') }}')"
                        class="ats-btn ats-btn--outline" style="width: 45px; padding: 0;">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    
                    <button onclick="deleteJob({{ $job->id }}, '{{ addslashes($job->title) }}')"
                        class="ats-btn ats-btn--danger-outline" style="width: 45px; padding: 0;">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>
                </div>
            </article>
            @endforeach

            {{-- Add New Job Card --}}
            <button onclick="openAddJobModal()" class="ats-job-add">
                <i class="fa-solid fa-plus"></i>
                <span>{{ __('ats.add_job') }}</span>
            </button>
        </div>
    </section>

    {{-- ───── Applicants Section ───── --}}
    <section>
        <div class="ats-section-header">
            <h2 class="ats-section-title">{{ __('ats.new_applicants_title') }}</h2>
        </div>

        {{-- Filter Bar --}}
        <div class="ats-filters">
            <button class="ats-filter-btn">
                <i class="fa-solid fa-sliders"></i>
                {{ __('ats.filter') }}
            </button>
            <div class="ats-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="searchInput" placeholder="{{ __('ats.search_candidates') }}">
            </div>
            <select id="statusFilter" class="ats-filter-btn" style="width: auto; appearance: none;">
                <option value="">{{ __('ats.all_statuses') }}</option>
                <option value="new">{{ __('ats.statuses.new') }}</option>
                <option value="reviewing">{{ __('ats.statuses.reviewing') }}</option>
                <option value="shortlisted">{{ __('ats.statuses.shortlisted') }}</option>
                <option value="interview">{{ __('ats.statuses.interview') }}</option>
                <option value="rejected">{{ __('ats.statuses.rejected') }}</option>
                <option value="hired">{{ __('ats.statuses.hired') }}</option>
            </select>
        </div>

        {{-- Applicants List --}}
        <div class="ats-applicant-list">
            @forelse($applicants as $applicant)
            <div class="ats-applicant-row">
                <!-- Left (Avatar, Name, Email) -->
                <div class="ats-app-left">
                    <div class="ats-app-avatar">{{ strtoupper(mb_substr($applicant->name, 0, 2)) }}</div>
                    <div class="ats-app-info">
                        <h4>{{ $applicant->name }}</h4>
                        <p>{{ $applicant->email }}</p>
                    </div>
                </div>

                <!-- Middle (Badge, Score, Progress, Date, Job) -->
                <div class="ats-app-middle">
                    <span class="ats-status-pill ats-status-pill--{{ $applicant->status }}">
                        @switch($applicant->status)
                            @case('new') {{ __('ats.statuses.new') }} @break
                            @case('reviewing') {{ __('ats.statuses.reviewing') }} @break
                            @case('shortlisted') {{ __('ats.statuses.shortlisted') }} @break
                            @case('interview') {{ __('ats.statuses.interview') }} @break
                            @case('rejected') {{ __('ats.statuses.rejected') }} @break
                            @case('hired') {{ __('ats.statuses.hired') }} @break
                            @default {{ $applicant->status }}
                        @endswitch
                    </span>

                    <span class="ats-ai-score-pill">
                        <i class="fa-solid fa-robot"></i> {{ $applicant->ai_score ?? 0 }}
                    </span>

                    <div class="ats-match-progress">
                        <div class="ats-match-bar">
                            @php
                                $fillClass = 'ats-match-fill--low';
                                if($applicant->match_percentage >= 70) $fillClass = ''; // default green
                                elseif($applicant->match_percentage >= 50) $fillClass = 'ats-match-fill--mid';
                            @endphp
                            <div class="ats-match-fill {{ $fillClass }}" style="width: {{ $applicant->match_percentage ?? 0 }}%"></div>
                        </div>
                        <span class="ats-match-text">{{ $applicant->match_percentage ?? 0 }}%</span>
                    </div>

                    <span class="ats-app-date">{{ $applicant->applied_at ? $applicant->applied_at->format('d/m/Y') : '-' }}</span>
                    
                    <span class="ats-app-badge">{{ $applicant->position }}</span>
                </div>

                <!-- Right (Phone, Actions) -->
                <div class="ats-app-right">
                    <span class="ats-app-phone">{{ $applicant->phone ?? '-' }}</span>
                    <div class="ats-app-actions">
                        <button onclick="deleteApplicant({{ $applicant->id }})" class="ats-icon-btn ats-icon-btn--danger" title="{{ __('ats.delete') }}">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                        <button onclick="updateStatus({{ $applicant->id }})" class="ats-icon-btn ats-icon-btn--warn" title="{{ __('ats.update_status') }}">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </button>
                        <button data-applicant-id="{{ $applicant->id }}" onclick="analyzeApplicant({{ $applicant->id }})" class="ats-icon-btn ats-icon-btn--purple" title="{{ __('ats.analyze_by_ai') }}" {{ !$applicant->resume_path ? 'disabled' : '' }}>
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                        </button>
                        @if($applicant->resume_path)
                        <a href="{{ route($atsRoutePrefix . '.resume', $applicant->id) }}" class="ats-icon-btn ats-icon-btn--primary" title="{{ __('ats.download_resume') }}">
                            <i class="fa-solid fa-download"></i>
                        </a>
                        @else
                        <button onclick="uploadResume({{ $applicant->id }})" class="ats-icon-btn ats-icon-btn--success" title="{{ __('ats.upload_resume') }}">
                            <i class="fa-solid fa-upload"></i>
                        </button>
                        @endif
                        <button onclick="showJobDetailsModal({{ $applicant->id }}, '{{ addslashes($applicant->position) }}', '{{ addslashes($applicant->name) }}', '{{ $applicant->email }}', '{{ $applicant->phone ?? '' }}', '{{ $applicant->status }}', {{ $applicant->ai_score ?? 0 }}, {{ $applicant->match_percentage ?? 0 }}, '{{ $applicant->applied_at ? $applicant->applied_at->format('d/m/Y') : '' }}', '')" class="ats-icon-btn ats-icon-btn--primary" title="{{ __('ats.view_details') }}">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="ats-empty">
                <div class="ats-empty__icon"><i class="fa-solid fa-users-slash"></i></div>
                <h3 class="ats-empty__title">{{ __("ats.no_applicants") }}</h3>
                <p class="ats-empty__text">{{ __("ats.no_applicants_recorded") }}</p>
            </div>
            @endforelse
        </div>
            {{-- Run AI Batch Button --}}
            @if($applicants->count() > 0)
            <div class="ats-batch-btn-container">
                <button onclick="analyzeResumes()" class="ats-batch-btn">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    {{ __('تحليل الكل بالذكاء الاصطناعي') }}
                </button>
            </div>
            @endif
            
            {{-- Pagination --}}
            @if($applicants->hasPages())
            <div class="ats-pagination mt-4">
                <span class="ats-pagination__info">
                    {{ __("ats.showing") }} {{ $applicants->firstItem() }} {{ __("ats.to") }} {{ $applicants->lastItem() }} {{ __("ats.of") }} {{ $applicants->total() }} {{ __("ats.applicant_count") }}
                </span>
                <div class="ats-pagination__btns">
                    @if ($applicants->onFirstPage())
                    <button disabled class="ats-pg disabled"><i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}"></i></button>
                    @else
                    <a href="{{ $applicants->previousPageUrl() }}" class="ats-pg"><i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}"></i></a>
                    @endif
                    
                    @for ($i = 1; $i <= $applicants->lastPage(); $i++)
                        @if ($i == $applicants->currentPage())
                        <button class="ats-pg active">{{ $i }}</button>
                        @else
                        <a href="{{ $applicants->url($i) }}" class="ats-pg">{{ $i }}</a>
                        @endif
                    @endfor
                    
                    @if ($applicants->hasMorePages())
                    <a href="{{ $applicants->nextPageUrl() }}" class="ats-pg"><i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}"></i></a>
                    @else
                    <button disabled class="ats-pg disabled"><i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}"></i></button>
                    @endif
                </div>
            </div>
            @endif
    </section>

    {{-- ───── CV Documents from Users Section ───── --}}
    <section class="ats-section">
        <div class="ats-section__head">
            <div>
                <h2 class="ats-section__title">{{ __("ats.cv_documents") }}</h2>
                <p class="ats-section__sub">{{ __("ats.cv_documents_sub") }}</p>
            </div>
            <span class="ats-badge ats-badge--new text-[0.85rem] px-4 py-2">
                <i class="fa-solid fa-file-pdf"></i> {{ $cvDocuments->total() }} {{ __("ats.file_count") }}
            </span>
        </div>
        
        @if($cvDocuments->count() > 0)
        <div class="ats-table-wrap">
            <div class="ats-table-scroll">
                <table class="ats-table">
                    <thead>
                        <tr>
                            <th class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">{{ __("ats.file_name") }}</th>
                            <th>{{ __("ats.uploader") }}</th>
                            <th style="text-align: center;">{{ __("ats.upload_date") }}</th>
                            <th style="text-align: center;">{{ __("ats.file_size") }}</th>
                            <th style="text-align: center;">{{ __("ats.actions") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cvDocuments as $doc)
                        <tr>
                            <td class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-rose-500">
                                        <i class="fa-regular {{ $doc->file_icon }} text-lg"></i>
                                    </div>
                                    <span class="font-bold text-slate-800">{{ $doc->name }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center gap-2 justify-center">
                                    <div class="w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center text-[10px] font-bold text-slate-600">
                                        {{ strtoupper(mb_substr($doc->user?->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <span class="text-sm font-semibold text-slate-700">{{ $doc->user?->name ?? __('ats.unknown') }}</span>
                                </div>
                            </td>
                            <td style="text-align: center;"><span class="font-mono text-sm text-slate-600">{{ $doc->created_at ? $doc->created_at->format('d/m/Y') : '-' }}</span></td>
                            <td style="text-align: center;"><span class="font-mono text-sm font-semibold text-slate-600">{{ $doc->file_size_formatted }}</span></td>
                            <td style="text-align: center;">
                                <div class="ats-row-actions" style="opacity:1;">
                                    <a href="{{ $doc->file_url }}" target="_blank"
                                        class="ats-icon-btn ats-icon-btn--view" title="{{ __('ats.view_file') }}">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                    <a href="{{ $doc->file_url }}" download
                                        class="ats-icon-btn ats-icon-btn--info" title="{{ __('ats.download') }}">
                                        <i class="fa-solid fa-download"></i>
                                    </a>
                                    <button onclick="analyzeCvDocument({{ $doc->id }})"
                                        class="ats-icon-btn ats-icon-btn--purple" title="{{ __('ats.analyze_by_ai') }}">
                                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($cvDocuments->hasPages())
            <div class="ats-pagination">
                <span class="ats-pagination__info">
                    {{ __("ats.showing") }} {{ $cvDocuments->firstItem() }} {{ __("ats.to") }} {{ $cvDocuments->lastItem() }} {{ __("ats.of") }} {{ $cvDocuments->total() }} {{ __("ats.file_count") }}
                </span>
                <div class="ats-pagination__btns">
                    @if ($cvDocuments->onFirstPage())
                    <button disabled class="ats-pg disabled"><i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}"></i></button>
                    @else
                    <a href="{{ $cvDocuments->previousPageUrl() }}" class="ats-pg"><i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}"></i></a>
                    @endif
                    
                    @for ($i = 1; $i <= $cvDocuments->lastPage(); $i++)
                        @if ($i == $cvDocuments->currentPage())
                        <button class="ats-pg active">{{ $i }}</button>
                        @else
                        <a href="{{ $cvDocuments->url($i) }}" class="ats-pg">{{ $i }}</a>
                        @endif
                    @endfor
                    
                    @if ($cvDocuments->hasMorePages())
                    <a href="{{ $cvDocuments->nextPageUrl() }}" class="ats-pg"><i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}"></i></a>
                    @else
                    <button disabled class="ats-pg disabled"><i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}"></i></button>
                    @endif
                </div>
            </div>
            @endif
        </div>
        @else
        <div class="ats-empty">
            <div class="ats-empty__icon"><i class="fa-solid fa-file-circle-plus"></i></div>
            <h3 class="ats-empty__title">{{ __("ats.no_cv_documents") }}</h3>
            <p class="ats-empty__text">{{ __("ats.no_cv_documents_desc") }}</p>
        </div>
        @endif
    </section>

</div>

{{-- ───── Job Details Modal ───── --}}
<div id="jobDetailsModal" class="ats-modal hidden">
    <div class="ats-modal__backdrop" onclick="closeJobDetailsModal()"></div>
    <div class="ats-modal__panel" style="max-width: 600px;">
        <div class="ats-modal__head">
            <h3 id="jobModalTitle">{{ __("ats.details") }}</h3>
            <button onclick="closeJobDetailsModal()" class="ats-modal__close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="ats-modal__body">
            <div class="job-details-grid"></div>
        </div>
        <div class="ats-modal__foot">
            <button type="button" onclick="closeJobDetailsModal()" class="ats-btn ats-btn--ghost" style="width: 100%;">
                {{ __("ats.close") }}
            </button>
        </div>
    </div>
</div>

{{-- ───── Add/Edit Job Modal ───── --}}
<div id="jobFormModal" class="ats-modal hidden">
    <div class="ats-modal__backdrop" onclick="closeJobFormModal()"></div>
    <div class="ats-modal__panel" style="max-width: 600px;">
        <div class="ats-modal__head">
            <h3 id="jobFormTitle">{{ __("ats.add_job") }}</h3>
            <button onclick="closeJobFormModal()" class="ats-modal__close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="jobForm" class="ats-modal__body" style="padding-bottom: 0;">
            <input type="hidden" id="jobId">
            <div class="ats-field">
                <label class="ats-field__label">{{ __("ats.job_title_label") }} (العربية) <span class="text-red-500">*</span></label>
                <input type="text" id="jobTitleAr" class="ats-field__input" required placeholder="المسمى الوظيفي">
            </div>
            <div class="ats-field">
                <label class="ats-field__label">{{ __("ats.job_title_label") }} (English) <span class="text-red-500">*</span></label>
                <input type="text" id="jobTitleEn" class="ats-field__input" required placeholder="Job Title">
            </div>
            <div class="ats-field">
                <label class="ats-field__label">{{ __("ats.job_description_label") }} (العربية) <span class="text-red-500">*</span></label>
                <textarea id="jobDescriptionAr" rows="4" class="ats-field__input ats-field__textarea" required placeholder="الوصف الوظيفي"></textarea>
            </div>
            <div class="ats-field">
                <label class="ats-field__label">{{ __("ats.job_description_label") }} (English) <span class="text-red-500">*</span></label>
                <textarea id="jobDescriptionEn" rows="4" class="ats-field__input ats-field__textarea" required placeholder="Job Description"></textarea>
            </div>
            <div class="ats-field mb-0">
                <label class="ats-field__label">{{ __("ats.job_requirements_label") }}</label>
                <textarea id="jobRequirements" rows="3" class="ats-field__input ats-field__textarea" placeholder="{{ __('ats.job_requirements_placeholder') }}"></textarea>
            </div>
        </form>
        <div class="ats-modal__foot">
            <button type="button" onclick="closeJobFormModal()" class="ats-btn ats-btn--ghost">
                {{ __("ats.cancel") }}
            </button>
            <button type="submit" form="jobForm" class="ats-btn ats-btn--primary">
                <i class="fa-solid fa-save"></i> {{ __("ats.save") }}
            </button>
        </div>
    </div>
</div>

{{-- ───── Status Update Modal ───── --}}
<div id="statusModal" class="ats-modal hidden">
    <div class="ats-modal__backdrop" onclick="closeModal()"></div>
    <div class="ats-modal__panel" style="max-width: 400px;">
        <div class="ats-modal__head">
            <h3>{{ __("ats.update_applicant_status") }}</h3>
            <button onclick="closeModal()" class="ats-modal__close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="statusForm" class="ats-modal__body" style="padding-bottom: 0;">
            <input type="hidden" id="applicantId">
            <div class="ats-field">
                <label class="ats-field__label">{{ __("ats.status") }}</label>
                <select id="newStatus" class="ats-field__input">
                    <option value="new">{{ __("ats.statuses.new") }}</option>
                    <option value="reviewing">{{ __("ats.statuses.reviewing") }}</option>
                    <option value="shortlisted">{{ __("ats.statuses.shortlisted") }}</option>
                    <option value="interview">{{ __("ats.statuses.interview") }}</option>
                    <option value="rejected">{{ __("ats.statuses.rejected") }}</option>
                    <option value="hired">{{ __("ats.statuses.hired") }}</option>
                </select>
            </div>
            <div class="ats-field mb-0">
                <label class="ats-field__label">{{ __("ats.notes") }}</label>
                <textarea id="notes" rows="3" class="ats-field__input ats-field__textarea" placeholder="{{ __('ats.optional') }}"></textarea>
            </div>
        </form>
        <div class="ats-modal__foot">
            <button type="button" onclick="closeModal()" class="ats-btn ats-btn--ghost">
                {{ __("ats.cancel") }}
            </button>
            <button type="submit" form="statusForm" class="ats-btn ats-btn--primary">
                <i class="fa-solid fa-save"></i> {{ __("ats.save") }}
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const atsBaseUrl = @json(auth()->user()?->hasRole(['admin', 'super-admin']) ? '/dashboard/admin/ats' : '/dashboard/hr/ats');
    
    // Analyze Resumes with AI
    async function analyzeResumes() {
        const webhookUrl = '{{ config("n8n.webhook_url") }}';
        showConfirmPopup('{{ __("ats.analyze_all") }}', '{{ __("ats.confirm_analyze_all") }}', '{{ __("ats.analyze") }}', async () => {
            const btn = document.querySelector('.ats-analyze-btn');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> {{ __("ats.analyzing") }}';
            try {
                const response = await fetch(webhookUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        action: 'analyze_all',
                        company_id: '{{ auth()->user()->company_id }}'
                    })
                });
                if (response.ok) {
                    showSuccessPopup('{{ __("ats.success") }}', '{{ __("ats.analysis_started") }}');
                    setTimeout(() => location.reload(), 2000);
                } else {
                    throw new Error('{{ __("ats.analysis_service_error") }}');
                }
            } catch (error) {
                console.error('Error:', error);
                showErrorPopup('{{ __("ats.error") }}', '{{ __("ats.analysis_error") }}');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        });
    }

    function showJobDetailsModal(id, position, name, email, phone, status, aiScore, matchPercentage, appliedDate, requirements) {
        if (id === 0) {
            document.getElementById('jobModalTitle').textContent = '{{ __("ats.job_details") }}: ' + position;
            document.querySelector('.job-details-grid').innerHTML = `
            <div class="job-detail-item full-width">
                <label class="job-detail-label">{{ __("ats.job_title_label") }}</label>
                <div class="job-detail-value">${position}</div>
            </div>
            <div class="job-detail-item full-width">
                <label class="job-detail-label">{{ __("ats.job_description_label") }}</label>
                <div class="job-detail-value whitespace-pre-wrap">${name}</div>
            </div>
            ${requirements ? `<div class="job-detail-item full-width">
                <label class="job-detail-label">{{ __("ats.job_requirements_label") }}</label>
                <div class="job-detail-value whitespace-pre-wrap">${requirements}</div>
            </div>` : ''}
        `;
        } else {
            document.getElementById('jobModalTitle').textContent = '{{ __("ats.applicant_details") }}';
            const statusMap = {
                'new': '{{ __("ats.statuses.new") }}',
                'reviewing': '{{ __("ats.statuses.reviewing") }}',
                'shortlisted': '{{ __("ats.statuses.shortlisted") }}',
                'interview': '{{ __("ats.statuses.interview") }}',
                'rejected': '{{ __("ats.statuses.rejected") }}',
                'hired': '{{ __("ats.statuses.hired") }}'
            };
            document.querySelector('.job-details-grid').innerHTML = `
            <div class="job-detail-item full-width">
                <label class="job-detail-label">{{ __("ats.applicant_name") }}</label>
                <div class="job-detail-value">${name}</div>
            </div>
            <div class="job-detail-item">
                <label class="job-detail-label">{{ __("ats.applicant_email") }}</label>
                <div class="job-detail-value font-mono text-sm">${email}</div>
            </div>
            <div class="job-detail-item">
                <label class="job-detail-label">{{ __("ats.applicant_phone") }}</label>
                <div class="job-detail-value font-mono text-sm">${phone || '-'}</div>
            </div>
            <div class="job-detail-item full-width">
                <label class="job-detail-label">{{ __("ats.position") }}</label>
                <div class="job-detail-value">${position}</div>
            </div>
            <div class="job-detail-item">
                <label class="job-detail-label">{{ __("ats.status") }}</label>
                <div class="job-detail-value">${statusMap[status] || status}</div>
            </div>
            <div class="job-detail-item">
                <label class="job-detail-label">{{ __("ats.applied_date") }}</label>
                <div class="job-detail-value font-mono text-sm">${appliedDate || '-'}</div>
            </div>
            <div class="job-detail-item">
                <label class="job-detail-label">{{ __("ats.ai_score") }}</label>
                <div class="job-detail-value font-mono text-sm">${aiScore || '0'}</div>
            </div>
            <div class="job-detail-item">
                <label class="job-detail-label">{{ __("ats.match_percentage") }}</label>
                <div class="job-detail-value font-mono text-sm">${matchPercentage}%</div>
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
                body: JSON.stringify({ status, notes })
            });
            const data = await response.json();
            if (data.success) {
                location.reload();
            } else {
                showErrorPopup('{{ __("ats.error") }}', '{{ __("ats.status_update_error") }}');
            }
        } catch (error) {
            console.error('Error:', error);
            showErrorPopup('{{ __("ats.error") }}', '{{ __("ats.status_update_error") }}');
        }
    });

    // AI Analysis single
    async function analyzeApplicant(applicantId) {
        showConfirmPopup(
            '{{ __("ats.analyze_resume") }}',
            '{{ __("ats.confirm_analyze_resume") }}',
            '{{ __("ats.analyze") }}',
            async () => {
                showLoadingPopup('{{ __("ats.analyzing_loading") }}', '{{ __("ats.analyzing_loading_desc") }}');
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
                        showLoadingPopup('{{ __("ats.sent_success") }}', '{{ __("ats.processing_resume") }}');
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
                                        showSuccessPopup('{{ __("ats.analysis_complete") }}', `{{ __("ats.analysis_result") }} ${applicantData.ai_score}%`);
                                        setTimeout(() => location.reload(), 2000);
                                        return;
                                    }
                                }
                                if (attempts >= maxAttempts) {
                                    clearInterval(pollInterval);
                                    closeLoadingPopup();
                                    showSuccessPopup('{{ __("ats.processing") }}', '{{ __("ats.processing_longer") }}');
                                    setTimeout(() => location.reload(), 2000);
                                }
                            } catch (pollError) {
                                console.error('Polling error:', pollError);
                            }
                        }, 5000);
                    } else {
                        closeLoadingPopup();
                        showErrorPopup('{{ __("ats.error") }}', data.message);
                    }
                } catch (error) {
                    closeLoadingPopup();
                    console.error('Error:', error);
                    showErrorPopup('{{ __("ats.connection_error") }}', '{{ __("ats.analysis_connection_service_error") }}');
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
            showLoadingPopup('{{ __("ats.uploading") }}', '{{ __("ats.please_wait") }}');
            try {
                const response = await fetch(`${atsBaseUrl}/${applicantId}/upload-resume`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                });
                const data = await response.json();
                closeLoadingPopup();
                if (data.success) {
                    showSuccessPopup('{{ __("ats.success") }}', '{{ __("ats.resume_uploaded") }}');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showErrorPopup('{{ __("ats.error") }}', data.message || '{{ __("ats.resume_upload_error") }}');
                }
            } catch (error) {
                closeLoadingPopup();
                console.error('Error:', error);
                showErrorPopup('{{ __("ats.error") }}', '{{ __("ats.resume_upload_error") }}');
            }
        };
        input.click();
    }

    async function deleteApplicant(applicantId) {
        showConfirmPopup(
            '{{ __("ats.delete_applicant") }}',
            '{{ __("ats.confirm_delete_applicant") }}',
            '{{ __("ats.delete") }}',
            async () => {
                showLoadingPopup('{{ __("ats.deleting") }}', '{{ __("ats.please_wait") }}');
                try {
                    const response = await fetch(`${atsBaseUrl}/${applicantId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                    const data = await response.json();
                    closeLoadingPopup();
                    if (data.success) {
                        showSuccessPopup('{{ __("ats.deleted_success") }}', data.message);
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showErrorPopup('{{ __("ats.error") }}', '{{ __("ats.delete_applicant_error") }}');
                    }
                } catch (error) {
                    closeLoadingPopup();
                    console.error('Error:', error);
                    showErrorPopup('{{ __("ats.error") }}', '{{ __("ats.delete_applicant_error") }}');
                }
            }
        );
    }

    // Search & filter
    document.getElementById('searchInput')?.addEventListener('input', filterTable);
    document.getElementById('statusFilter')?.addEventListener('change', filterTable);
    function filterTable() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const statusFilter = document.getElementById('statusFilter').value;
        const rows = document.querySelectorAll('.ats-table tbody tr');
        rows.forEach(row => {
            if(row.querySelector('.ats-empty')) return; // skip empty state row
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
            <div class="popup-icon warning-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
            <h3 class="popup-title">${title}</h3>
            <p class="popup-message">${message}</p>
            <div class="popup-buttons">
                <button class="popup-btn popup-btn-cancel" onclick="this.closest('.custom-popup-overlay').remove()">{{ __("ats.cancel") }}</button>
                <button class="popup-btn popup-btn-confirm" onclick="this.closest('.custom-popup-overlay').confirmAction()">${confirmText}</button>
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
            <div class="popup-icon success-icon"><i class="fa-solid fa-check"></i></div>
            <h3 class="popup-title">${title}</h3>
            <p class="popup-message">${message}</p>
            <div class="popup-buttons">
                <button class="popup-btn popup-btn-primary" onclick="this.closest('.custom-popup-overlay').remove()">{{ __("ats.ok") }}</button>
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
            <div class="popup-icon error-icon"><i class="fa-solid fa-xmark"></i></div>
            <h3 class="popup-title">${title}</h3>
            <p class="popup-message">${message}</p>
            <div class="popup-buttons">
                <button class="popup-btn popup-btn-danger" onclick="this.closest('.custom-popup-overlay').remove()">{{ __("ats.ok") }}</button>
            </div>
        </div>
    `;
        document.body.appendChild(popup);
    }

    function showLoadingPopup(title, message) {
        closeLoadingPopup();
        const popup = document.createElement('div');
        popup.className = 'custom-popup-overlay loading-popup-overlay';
        popup.id = 'loadingPopup';
        popup.innerHTML = `
        <div class="custom-popup loading-popup">
            <div class="popup-icon loading-icon"><i class="fa-solid fa-circle-notch fa-spin"></i></div>
            <h3 class="popup-title">${title}</h3>
            <p class="popup-message">${message}</p>
        </div>
    `;
        document.body.appendChild(popup);
    }

    function closeLoadingPopup() {
        const popups = document.querySelectorAll('#loadingPopup');
        popups.forEach(p => p.remove());
    }

    // Job CRUD
    function openAddJobModal() {
        document.getElementById('jobFormTitle').textContent = '{{ __("ats.add_job") }}';
        document.getElementById('jobId').value = '';
        document.getElementById('jobTitleAr').value = '';
        document.getElementById('jobTitleEn').value = '';
        document.getElementById('jobDescriptionAr').value = '';
        document.getElementById('jobDescriptionEn').value = '';
        document.getElementById('jobRequirements').value = '';
        document.getElementById('jobFormModal').classList.remove('hidden');
    }

    function editJob(jobId, title, description, requirements) {
        document.getElementById('jobFormTitle').textContent = '{{ __("ats.edit_job") }}';
        document.getElementById('jobId').value = jobId;
        document.getElementById('jobTitleAr').value = title?.ar || title || '';
        document.getElementById('jobTitleEn').value = title?.en || '';
        document.getElementById('jobDescriptionAr').value = description?.ar || description || '';
        document.getElementById('jobDescriptionEn').value = description?.en || '';
        document.getElementById('jobRequirements').value = requirements || '';
        document.getElementById('jobFormModal').classList.remove('hidden');
    }

    function closeJobFormModal() {
        document.getElementById('jobFormModal').classList.add('hidden');
    }

    document.getElementById('jobForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const jobId = document.getElementById('jobId').value;
        const title = {
            ar: document.getElementById('jobTitleAr').value,
            en: document.getElementById('jobTitleEn').value
        };
        const description = {
            ar: document.getElementById('jobDescriptionAr').value,
            en: document.getElementById('jobDescriptionEn').value
        };
        const requirements = document.getElementById('jobRequirements').value;
        const url = jobId ? `${atsBaseUrl}/jobs/${jobId}` : `${atsBaseUrl}/jobs/create`;
        const method = jobId ? 'PUT' : 'POST';
        
        showLoadingPopup('{{ __("ats.saving_job") }}', '{{ __("ats.saving_job_desc") }}');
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
                showSuccessPopup('{{ __("ats.job_saved") }}', data.message);
                setTimeout(() => location.reload(), 1500);
            } else {
                showErrorPopup('{{ __("ats.error") }}', data.message);
            }
        } catch (error) {
            closeLoadingPopup();
            console.error('Error:', error);
            showErrorPopup('{{ __("ats.error") }}', '{{ __("ats.job_save_error") }}');
        }
    });

    function deleteJob(jobId, jobTitle) {
        showConfirmPopup(
            '{{ __("ats.delete_job") }}',
            `{{ __("ats.confirm_delete_job") }} "${jobTitle}"؟`,
            '{{ __("ats.delete") }}',
            async () => {
                showLoadingPopup('{{ __("ats.deleting") }}', '{{ __("ats.please_wait") }}');
                try {
                    const response = await fetch(`${atsBaseUrl}/jobs/${jobId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                    const data = await response.json();
                    closeLoadingPopup();
                    if (data.success) {
                        showSuccessPopup('{{ __("ats.job_deleted") }}', data.message);
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showErrorPopup('{{ __("ats.error") }}', '{{ __("ats.job_delete_error") }}');
                    }
                } catch (error) {
                    closeLoadingPopup();
                    console.error('Error:', error);
                    showErrorPopup('{{ __("ats.error") }}', '{{ __("ats.job_delete_error") }}');
                }
            }
        );
    }

    // Analyze CV Document from My Documents
    async function analyzeCvDocument(documentId) {
        showConfirmPopup(
            '{{ __("ats.analyze_resume") }}',
            '{{ __("ats.confirm_analyze_resume") }}',
            '{{ __("ats.analyze") }}',
            async () => {
                showLoadingPopup('{{ __("ats.analyzing_loading") }}', '{{ __("ats.analyzing_loading_desc") }}');
                try {
                    const response = await fetch(`${atsBaseUrl}/cv-document/${documentId}/analyze`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                    const data = await response.json();
                    if (data.success) {
                        closeLoadingPopup();
                        showSuccessPopup('{{ __("ats.sent_success") }}', '{{ __("ats.analysis_started") }}');
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        closeLoadingPopup();
                        showErrorPopup('{{ __("ats.error") }}', data.message);
                    }
                } catch (error) {
                    closeLoadingPopup();
                    console.error('Error:', error);
                    showErrorPopup('{{ __("ats.error") }}', '{{ __("ats.analysis_connection_service_error") }}');
                }
            }
        );
    }
</script>
@endpush