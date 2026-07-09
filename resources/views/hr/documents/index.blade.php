@extends('layouts.dashboard')

@section('title', __('hr_documents.page_title'))
@section('page_title', __('hr_documents.page_title'))

@push('styles')
<!-- استيراد خط Tajawal الاحترافي -->
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">

<style>
    /* =========================================
       Modern Documents Design System (SaaS Minimalist)
       ========================================= */
    :root {
        --c-bg: #f8fafc;
        --c-surface: #ffffff;
        --c-border: #e5e7eb;
        --c-border-hover: #d1d5db;
        
        --c-text-main: #111827;
        --c-text-muted: #6b7280;
        --c-text-light: #9ca3af;
        
        --c-primary: #064852; 
        --c-primary-hover: #04353c;
        --c-primary-light: #e0f2fe;
        
        --c-success: #10b981;
        --c-success-bg: #d1fae5;
        
        --c-warning: #f59e0b;
        --c-warning-bg: #fef3c7;
        
        --c-danger: #ef4444;
        --c-danger-bg: #fee2e2;

        --font-main: 'Tajawal', sans-serif;
    }

    .doc-page-wrap {
        font-family: var(--font-main);
        background-color: var(--c-bg);
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        padding-bottom: 3rem;
        color: var(--c-text-main);
    }

    /* ─── Header & Actions ─── */
    .doc-header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 0.5rem;
    }

    .doc-page-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--c-text-main);
        margin: 0 0 0.25rem 0;
    }

    .doc-page-sub {
        font-size: 0.9rem;
        color: var(--c-text-muted);
        margin: 0;
    }

    .doc-actions-group {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .view-toggle {
        display: flex;
        background: #f1f5f9;
        padding: 0.25rem;
        border-radius: 10px;
        border: 1px solid var(--c-border);
    }

    .view-toggle a {
        padding: 0.5rem 1rem;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--c-text-muted);
        text-decoration: none;
        border-radius: 8px;
        transition: 0.2s;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .view-toggle a.active {
        background: white;
        color: var(--c-primary);
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .btn-upload {
        background: var(--c-primary);
        color: white;
        border: none;
        padding: 0.6rem 1.25rem;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: 0.2s;
        box-shadow: 0 4px 10px rgba(6, 72, 82, 0.15);
    }

    .btn-upload:hover {
        background: var(--c-primary-hover);
        transform: translateY(-2px);
    }

    /* ─── Stats Grid ─── */
    .doc-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 1rem;
    }

    .doc-stat-card {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: 16px;
        padding: 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: 0.3s;
    }

    .doc-stat-card:hover {
        border-color: var(--c-border-hover);
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        transform: translateY(-2px);
    }

    .stat-icon {
        width: 44px; height: 44px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.25rem; flex-shrink: 0;
    }
    
    .stat-info { display: flex; flex-direction: column; }
    .stat-val { font-size: 1.5rem; font-weight: 900; color: var(--c-text-main); line-height: 1; margin-bottom: 0.2rem;}
    .stat-label { font-size: 0.75rem; font-weight: 700; color: var(--c-text-muted); text-transform: uppercase; }

    /* Custom Icon Colors */
    .icon-blue { background: #eff6ff; color: #3b82f6; }
    .icon-orange { background: #fff7ed; color: #ea580c; }
    .icon-green { background: #ecfdf5; color: #10b981; }
    .icon-red { background: #fef2f2; color: #ef4444; }
    .icon-yellow { background: #fefce8; color: #eab308; }

    /* ─── Filter Bar ─── */
    .doc-filter-bar {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: 16px;
        padding: 1.25rem;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
        align-items: flex-end;
    }
    @media (min-width: 640px) { .filter-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1024px) { .filter-grid { grid-template-columns: 2fr 1.5fr 1.5fr 1.5fr auto; } }

    .filter-group label {
        display: block; font-size: 0.75rem; font-weight: 800; color: var(--c-text-muted); margin-bottom: 0.4rem;
    }

    .filter-input-wrap { position: relative; }
    .filter-input-wrap i { position: absolute; top: 50%; transform: translateY(-50%); color: var(--c-text-light); }
    [dir="rtl"] .filter-input-wrap i { right: 1rem; }
    [dir="ltr"] .filter-input-wrap i { left: 1rem; }

    .filter-input {
        width: 100%; border: 1px solid var(--c-border); border-radius: 10px;
        padding: 0.6rem 1rem; font-size: 0.85rem; color: var(--c-text-main);
        font-family: inherit; font-weight: 500; outline: none; transition: 0.2s;
    }
    [dir="rtl"] .filter-input.has-icon { padding-right: 2.5rem; }
    [dir="ltr"] .filter-input.has-icon { padding-left: 2.5rem; }
    
    .filter-input:focus { border-color: var(--c-primary); box-shadow: 0 0 0 3px rgba(6, 72, 82, 0.1); }

    .filter-actions { display: flex; gap: 0.5rem; }
    .btn-search { flex: 1; background: var(--c-primary); color: white; border: none; border-radius: 10px; padding: 0.6rem; font-weight: 700; cursor: pointer; transition: 0.2s;}
    .btn-search:hover { background: var(--c-primary-hover); }
    .btn-reset { background: var(--c-bg); color: var(--c-text-muted); border: 1px solid var(--c-border); border-radius: 10px; padding: 0.6rem; cursor: pointer; transition: 0.2s; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;}
    .btn-reset:hover { background: var(--c-border); color: var(--c-text-main); }

    /* ─── Modern Table ─── */
    .modern-table-wrap {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.01);
    }

    .modern-table { width: 100%; border-collapse: collapse; text-align: start; }
    .modern-table thead { background: #f9fafb; border-bottom: 1px solid var(--c-border); }
    .modern-table th {
        padding: 1rem 1.25rem; font-size: 0.75rem; font-weight: 800; color: var(--c-text-muted);
        text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap;
    }
    .modern-table td {
        padding: 1rem 1.25rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle;
    }
    .modern-table tbody tr { transition: 0.2s; }
    .modern-table tbody tr:hover { background: #fdfdfd; box-shadow: inset 2px 0 0 var(--c-primary); }
    .modern-table tbody tr:last-child td { border-bottom: none; }

    /* Table Elements */
    .doc-info { display: flex; align-items: center; gap: 0.75rem; }
    .doc-icon {
        width: 38px; height: 38px; background: var(--c-primary-light); color: var(--c-primary);
        border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
    }
    .doc-title { font-size: 0.9rem; font-weight: 800; color: var(--c-text-main); margin-bottom: 0.15rem; max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .doc-filename { font-size: 0.7rem; font-weight: 600; color: var(--c-text-light); }

    .emp-name { font-size: 0.85rem; font-weight: 700; color: var(--c-text-main); }
    .doc-type { font-size: 0.8rem; font-weight: 600; color: var(--c-text-muted); }
    .date-text { font-size: 0.8rem; font-weight: 600; color: var(--c-text-muted); font-family: 'Inter', sans-serif; }

    /* Badges */
    .badge {
        display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.35rem 0.75rem;
        border-radius: 6px; font-size: 0.75rem; font-weight: 800; white-space: nowrap;
    }
    .badge-pending { background: var(--c-warning-bg); color: #b45309; }
    .badge-approved { background: var(--c-success-bg); color: #047857; }
    .badge-rejected { background: var(--c-danger-bg); color: #b91c1c; }
    .badge-expired { background: var(--c-danger-bg); color: #b91c1c; border: 1px solid #fca5a5; }
    .badge-expiring { background: var(--c-warning-bg); color: #b45309; border: 1px solid #fcd34d; }

    /* Action Buttons */
    .row-actions { display: flex; align-items: center; justify-content: center; gap: 0.35rem; }
    .action-btn {
        width: 32px; height: 32px; border: none; background: transparent; border-radius: 8px;
        color: var(--c-text-muted); font-size: 0.9rem; cursor: pointer; transition: 0.2s;
        display: inline-flex; align-items: center; justify-content: center; text-decoration: none;
    }
    .action-btn:hover { background: #f1f5f9; color: var(--c-text-main); }
    .action-btn.ai:hover { background: var(--c-ai-purple-light); color: var(--c-ai-purple); }
    .action-btn.download:hover { background: #e0f2fe; color: #0284c7; }
    .action-btn.approve:hover { background: var(--c-success-bg); color: var(--c-success); }
    .action-btn.reject:hover { background: var(--c-danger-bg); color: var(--c-danger); }
    .action-btn.edit:hover { background: #eff6ff; color: #3b82f6; }
    .action-btn.delete:hover { background: var(--c-danger-bg); color: var(--c-danger); }
    .action-btn.logs:hover { background: #f3f4f6; color: #4b5563; }

    /* Empty State */
    .empty-state { text-align: center; padding: 4rem 2rem; }
    .empty-icon {
        width: 70px; height: 70px; background: var(--c-bg); color: var(--c-text-light);
        border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1rem;
    }
    .empty-title { font-size: 1.1rem; font-weight: 800; color: var(--c-text-main); margin-bottom: 0.5rem; }
    .empty-desc { font-size: 0.9rem; color: var(--c-text-muted); margin-bottom: 1.5rem; }

    /* Pagination */
    .pagination-bar {
        display: flex; justify-content: space-between; align-items: center; padding: 1rem 1.25rem;
        background: white; border-top: 1px solid var(--c-border); flex-wrap: wrap; gap: 1rem;
    }
    .page-info { font-size: 0.8rem; font-weight: 600; color: var(--c-text-muted); }
    .page-info b { color: var(--c-text-main); }
    
    .page-controls { display: flex; align-items: center; gap: 0.25rem; }
    .page-btn {
        width: 32px; height: 32px; border: 1px solid var(--c-border); background: white; border-radius: 8px;
        display: inline-flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 700;
        color: var(--c-text-muted); text-decoration: none; transition: 0.2s; cursor: pointer; font-family: 'Inter', sans-serif;
    }
    .page-btn:hover:not(:disabled):not(.active) { background: var(--c-bg); border-color: var(--c-border-hover); color: var(--c-text-main); }
    .page-btn.active { background: var(--c-primary); color: white; border-color: var(--c-primary); }
    .page-btn:disabled { opacity: 0.4; cursor: not-allowed; }

    /* ─── Modals (Modernized) ─── */
    .modal-overlay { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(3px); display: none; align-items: center; justify-content: center; z-index: 1000; opacity: 0; transition: opacity 0.2s; }
    .modal-overlay.active { display: flex; opacity: 1; }
    .modal-card { background: white; border-radius: 20px; width: 100%; max-width: 500px; margin: 1rem; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); transform: translateY(20px); transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); max-height: 90vh; overflow-y: auto;}
    .modal-overlay.active .modal-card { transform: translateY(0); }
    
    .modal-head { padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--c-border); display: flex; justify-content: space-between; align-items: center; }
    .modal-head h3 { margin: 0; font-size: 1.1rem; font-weight: 800; color: var(--c-text-main); display: flex; align-items: center; gap: 0.5rem; }
    .modal-head h3 i { color: var(--c-primary); }
    .btn-close { background: transparent; border: none; color: var(--c-text-muted); font-size: 1.2rem; cursor: pointer; padding: 4px; border-radius: 6px; transition: 0.2s; }
    .btn-close:hover { background: var(--c-danger-bg); color: var(--c-danger); }
    
    .modal-body { padding: 1.5rem; }
    .form-group { margin-bottom: 1.25rem; }
    .form-label { display: block; font-size: 0.8rem; font-weight: 700; color: var(--c-text-main); margin-bottom: 0.4rem; }
    .form-input { width: 100%; padding: 0.7rem 1rem; border: 1px solid var(--c-border); border-radius: 10px; font-size: 0.9rem; font-family: inherit; font-weight: 500; outline: none; transition: 0.2s; color: var(--c-text-main); }
    .form-input:focus { border-color: var(--c-primary); box-shadow: 0 0 0 3px rgba(6, 72, 82, 0.1); }
    
    .modal-foot { padding: 1rem 1.5rem; border-top: 1px solid var(--c-border); background: #f9fafb; display: flex; gap: 0.75rem; }
    .btn-submit { flex: 1; background: var(--c-primary); color: white; border: none; padding: 0.75rem; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.2s; font-family: inherit; }
    .btn-submit:hover { background: var(--c-primary-hover); }
    .btn-cancel { flex: 1; background: white; color: var(--c-text-main); border: 1px solid var(--c-border); padding: 0.75rem; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.2s; font-family: inherit; }
    .btn-cancel:hover { background: var(--c-bg); border-color: var(--c-border-hover); }

    /* Responsive */
    @media (max-width: 1024px) {
        .modern-table thead { display: none; }
        .modern-table tbody tr { display: flex; flex-direction: column; padding: 1rem; position: relative; border-bottom: 1px solid var(--c-border); }
        .modern-table td { padding: 0.5rem 0; border: none; display: flex; justify-content: space-between; align-items: center; }
        .modern-table td::before { content: attr(data-label); font-size: 0.75rem; font-weight: 700; color: var(--c-text-muted); }
        .modern-table td:first-child { flex-direction: row; justify-content: flex-start; padding-bottom: 1rem; border-bottom: 1px dashed var(--c-border); margin-bottom: 0.5rem; }
        .modern-table td:first-child::before { display: none; }
        .row-actions { justify-content: flex-end; width: 100%; margin-top: 0.5rem; }
    }
</style>
@endpush

@section('content')
<div class="doc-page-wrap" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    
    <!-- Page Header -->
    <div class="doc-header-row">
        <div>
            <h1 class="doc-page-title">{{ __('hr_documents.page_title') }}</h1>
            <p class="doc-page-sub">{{ __('hr_documents.page_description') }}</p>
        </div>
        <div class="doc-actions-group">
            <div class="view-toggle">
                <a href="{{ route('hr.documents.index', ['view' => 'grouped']) }}" class="{{ request('view') === 'grouped' ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i> <span class="hidden sm:inline">{{ __('hr_documents.view_by_employee') }}</span>
                </a>
                <a href="{{ route('hr.documents.index', ['view' => 'list']) }}" class="{{ request('view', 'list') === 'list' ? 'active' : '' }}">
                    <i class="fa-solid fa-list"></i> <span class="hidden sm:inline">{{ __('hr_documents.view_list') }}</span>
                </a>
            </div>
            <button onclick="openUploadModal()" class="btn-upload">
                <i class="fa-solid fa-plus"></i>
                {{ __('hr_documents.upload_document') }}
            </button>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="doc-stats-grid">
        <div class="doc-stat-card">
            <div class="stat-icon icon-blue"><i class="fa-solid fa-file-lines"></i></div>
            <div class="stat-info">
                <span class="stat-val font-mono">{{ $stats['total'] }}</span>
                <span class="stat-label">{{ __('hr_documents.total_documents') }}</span>
            </div>
        </div>
        <div class="doc-stat-card">
            <div class="stat-icon icon-orange"><i class="fa-solid fa-hourglass-half"></i></div>
            <div class="stat-info">
                <span class="stat-val font-mono">{{ $stats['pending'] }}</span>
                <span class="stat-label">{{ __('hr_documents.pending_review') }}</span>
            </div>
        </div>
        <div class="doc-stat-card">
            <div class="stat-icon icon-green"><i class="fa-solid fa-circle-check"></i></div>
            <div class="stat-info">
                <span class="stat-val font-mono">{{ $stats['approved'] }}</span>
                <span class="stat-label">{{ __('hr_documents.approved') }}</span>
            </div>
        </div>
        <div class="doc-stat-card">
            <div class="stat-icon icon-red"><i class="fa-solid fa-circle-xmark"></i></div>
            <div class="stat-info">
                <span class="stat-val font-mono">{{ $stats['rejected'] }}</span>
                <span class="stat-label">{{ __('hr_documents.rejected') }}</span>
            </div>
        </div>
        <div class="doc-stat-card">
            <div class="stat-icon icon-red"><i class="fa-solid fa-calendar-xmark"></i></div>
            <div class="stat-info">
                <span class="stat-val font-mono">{{ $stats['expired'] }}</span>
                <span class="stat-label">{{ __('hr_documents.expired') }}</span>
            </div>
        </div>
        <div class="doc-stat-card">
            <div class="stat-icon icon-yellow"><i class="fa-solid fa-bell"></i></div>
            <div class="stat-info">
                <span class="stat-val font-mono">{{ $stats['expiring_soon'] }}</span>
                <span class="stat-label">{{ __('hr_documents.expiring_soon') }}</span>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="doc-filter-bar">
        <form method="GET" action="{{ route('hr.documents.index') }}" class="filter-grid">
            <input type="hidden" name="view" value="list">

            <div class="filter-group">
                <label>{{ __('hr_documents.search') }}</label>
                <div class="filter-input-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('hr_documents.search_document') }}" class="filter-input has-icon">
                </div>
            </div>

            <div class="filter-group">
                <label>{{ __('hr_documents.employee') }}</label>
                <select name="employee_id" class="filter-input">
                    <option value="">{{ __('hr_documents.all_employees') }}</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>{{ $employee->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label>{{ __('hr_documents.document_type') }}</label>
                <select name="document_type" class="filter-input">
                    <option value="">{{ __('hr_documents.all_types') }}</option>
                    @foreach($documentTypes as $key => $label)
                        <option value="{{ $key }}" {{ request('document_type') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label>{{ __('hr_documents.status') }}</label>
                <select name="status" class="filter-input">
                    <option value="">{{ __('hr_documents.all_statuses') }}</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('hr_documents.pending') }}</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ __('hr_documents.approved') }}</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('hr_documents.rejected') }}</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-search">{{ __('hr_documents.search') }}</button>
                <a href="{{ route('hr.documents.index', ['view' => 'list']) }}" class="btn-reset" title="{{ __('hr_documents.reset_filters') }}">
                    <i class="fa-solid fa-rotate-right"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Documents Table -->
    @if($documents->count() > 0)
        <div class="modern-table-wrap">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>{{ __('hr_documents.document_title') }}</th>
                        <th>{{ __('hr_documents.employee') }}</th>
                        <th>{{ __('hr_documents.document_type') }}</th>
                        <th>{{ __('hr_documents.status') }}</th>
                        <th>{{ __('hr_documents.issue_date') }}</th>
                        <th>{{ __('hr_documents.expiry_date') }}</th>
                        <th style="text-align: center;">{{ __('hr_documents.actions') ?? 'إجراءات' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($documents as $document)
                        @php
                            $isArray = is_array($document);
                            $title = $isArray ? $document['title'] : $document->title;
                            $employeeName = $isArray ? $document['employee']->name : $document->employee->name;
                            $docType = $isArray ? $document['document_type'] : $document->document_type;
                            $status = $isArray ? $document['status'] : $document->status;
                            $createdAt = $isArray ? $document['created_at'] : $document->created_at;
                            $expiryDate = $isArray ? ($document['expiry_date'] ?? null) : $document->expiry_date;
                            $isExpired = $isArray ? ($document['is_expired'] ?? false) : (method_exists($document, 'isExpired') ? $document->isExpired() : false);
                            $isExpiringSoon = $isArray ? ($document['is_expiring_soon'] ?? false) : (method_exists($document, 'isExpiringSoon') ? $document->isExpiringSoon() : false);
                            $docId = $isArray ? $document['id'] : $document->id;
                            $docSourceType = $isArray ? ($document['type'] ?? 'employee_document') : 'employee_document';
                            $fileName = $isArray ? ($document['file_name'] ?? '') : ($document->file_name ?? '');
                        @endphp
                        <tr>
                            <td data-label="المستند">
                                <div class="doc-info">
                                    <div class="doc-icon"><i class="fa-regular fa-file-pdf"></i></div>
                                    <div>
                                        <div class="doc-title" title="{{ $title }}">{{ $title }}</div>
                                        @if($fileName)
                                            <div class="doc-filename">{{ $fileName }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td data-label="{{ __('hr_documents.employee') }}">
                                <span class="emp-name">{{ $employeeName }}</span>
                            </td>
                            <td data-label="{{ __('hr_documents.document_type') }}">
                                <span class="doc-type">{{ $documentTypes[$docType] ?? $docType }}</span>
                            </td>
                            <td data-label="{{ __('hr_documents.status') }}">
                                @if($isExpired)
                                    <span class="badge badge-expired"><i class="fa-solid fa-triangle-exclamation"></i> {{ __('hr_documents.expired') }}</span>
                                @elseif($isExpiringSoon)
                                    <span class="badge badge-expiring"><i class="fa-solid fa-bell"></i> {{ __('hr_documents.expiring_soon') }}</span>
                                @elseif($status === 'pending')
                                    <span class="badge badge-pending"><i class="fa-solid fa-clock"></i> {{ __('hr_documents.pending') }}</span>
                                @elseif($status === 'approved')
                                    <span class="badge badge-approved"><i class="fa-solid fa-check"></i> {{ __('hr_documents.approved') }}</span>
                                @elseif($status === 'rejected')
                                    <span class="badge badge-rejected"><i class="fa-solid fa-xmark"></i> {{ __('hr_documents.rejected') }}</span>
                                @endif
                            </td>
                            <td data-label="{{ __('hr_documents.issue_date') }}">
                                <span class="date-text">{{ $createdAt->format('Y/m/d') }}</span>
                            </td>
                            <td data-label="{{ __('hr_documents.expiry_date') }}">
                                @if($expiryDate)
                                    <span class="date-text {{ $isExpired ? 'text-red-600' : ($isExpiringSoon ? 'text-amber-600' : '') }}">
                                        {{ $expiryDate->format('Y/m/d') }}
                                    </span>
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </td>
                            <td data-label="{{ __('hr_documents.actions') }}">
                                <div class="row-actions">
                                    <div class="actions-group">
                                        <!-- Delete Button -->
                                        <button onclick="deleteDocument({{ $docId }}, '{{ $docSourceType }}')" class="action-btn delete" title="{{ __('hr_documents.delete') ?? 'حذف' }}">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                        <!-- Edit Button -->
                                        <button onclick="openEditModal({{ $docId }}, '{{ $docSourceType }}')" class="action-btn edit" title="{{ __('hr_documents.edit') ?? 'تعديل' }}">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                        <!-- Logs Button -->
                                        <button onclick="openLogsModal({{ $docId }}, '{{ $docSourceType }}')" class="action-btn logs" title="{{ __('hr_documents.logs') ?? 'سجل الحركات' }}">
                                            <i class="fa-solid fa-history"></i>
                                        </button>

                                        <!-- AI Analysis (Only CVs/Others) -->
                                        @if(in_array($docType, ['cv', 'other']) || in_array($docSourceType, ['employee_document']))
                                        <button onclick="analyzeEmployeeDocument({{ $docId }}, '{{ addslashes($employeeName) }}', '{{ $docSourceType }}')" class="action-btn ai" title="تحليل AI">
                                            <i class="fa-solid fa-robot"></i>
                                        </button>
                                        @endif

                                        @if($status === 'pending')
                                            <!-- Approve/Reject for pending documents -->
                                            <button onclick="approveDocument({{ $docId }}, '{{ $docSourceType }}')" class="action-btn approve" title="{{ __('hr_documents.approve') }}">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                            <button onclick="rejectDocument({{ $docId }}, '{{ $docSourceType }}')" class="action-btn reject" title="{{ __('hr_documents.reject') }}">
                                                <i class="fa-solid fa-times"></i>
                                            </button>
                                        @endif

                                        <a href="{{ $docSourceType === 'employee_document' ? route('hr.documents.download', $docId) : route('documents.download', $docId) }}" class="action-btn download" title="{{ __('hr_documents.download') }}">
                                            <i class="fa-solid fa-download"></i>
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination Bar -->
            <div class="pagination-bar">
                <div class="page-info">
                    {{ __('hr_documents.showing') }} <b>{{ $documents->firstItem() ?? 0 }}</b> {{ __('hr_documents.to') }} <b>{{ $documents->lastItem() ?? 0 }}</b> {{ __('hr_documents.of') }} <b>{{ $documents->total() }}</b>
                </div>

                <div class="page-controls">
                    @if($documents->onFirstPage())
                        <button class="page-btn" disabled><i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}"></i></button>
                    @else
                        <a href="{{ $documents->previousPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}"></i></a>
                    @endif

                    @php
                        $currentPage = $documents->currentPage();
                        $lastPage = $documents->lastPage();
                        $pages = [];
                        if ($lastPage <= 5) {
                            $pages = range(1, $lastPage);
                        } else {
                            $pages = [1];
                            if ($currentPage > 3) $pages[] = '...';
                            for ($i = max(2, $currentPage - 1); $i <= min($lastPage - 1, $currentPage + 1); $i++) {
                                $pages[] = $i;
                            }
                            if ($currentPage < $lastPage - 2) $pages[] = '...';
                            if ($lastPage > 1) $pages[] = $lastPage;
                        }
                    @endphp

                    @foreach($pages as $page)
                        @if($page === '...')
                            <span style="padding: 0 4px; color: var(--c-text-light);">...</span>
                        @elseif($page == $currentPage)
                            <span class="page-btn active">{{ $page }}</span>
                        @else
                            <a href="{{ $documents->url($page) }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if($documents->hasMorePages())
                        <a href="{{ $documents->nextPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}"></i></a>
                    @else
                        <button class="page-btn" disabled><i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}"></i></button>
                    @endif
                </div>

                <div style="display:flex; align-items:center; gap:0.5rem;">
                    <span style="font-size:0.8rem; font-weight:600; color:var(--c-text-muted);">عرض:</span>
                    <select onchange="changePerPage(this.value)" style="padding: 0.3rem; border-radius:6px; border:1px solid var(--c-border); outline:none; font-family:inherit; font-size:0.8rem;">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="20" {{ request('per_page', 20) == 20 ? 'selected' : '' }}>20</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    </select>
                </div>
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div class="modern-table-wrap empty-state">
            <div class="empty-icon"><i class="fa-solid fa-folder-open"></i></div>
            <h3 class="empty-title">{{ __('hr_documents.no_documents') }}</h3>
            <p class="empty-desc">
                @if(request('search') || request('employee_id') || request('document_type') || request('status'))
                    {{ __('hr_documents.no_documents_match') }}
                @else
                    {{ __('hr_documents.no_documents_yet') }}
                @endif
            </p>
            <div>
                @if(request('search') || request('employee_id') || request('document_type') || request('status'))
                    <a href="{{ route('hr.documents.index', ['view' => 'list']) }}" class="btn-reset" style="margin-inline-end: 0.5rem;">
                        <i class="fa-solid fa-rotate-right me-1"></i>{{ __('hr_documents.reset_filters') }}
                    </a>
                @endif
                <button onclick="openUploadModal()" class="btn-upload">
                    <i class="fa-solid fa-plus"></i> {{ __('hr_documents.upload_now') }}
                </button>
            </div>
        </div>
    @endif

    <!-- Upload Modal -->
    <div id="uploadModal" class="modal-overlay">
        <div class="modal-card">
            <div class="modal-head">
                <h3><i class="fa-solid fa-cloud-arrow-up"></i> {{ __('hr_documents.upload_new_document') }}</h3>
                <button type="button" class="btn-close" onclick="closeUploadModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form id="uploadForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">{{ __('hr_documents.employee') }} <span style="color:red">*</span></label>
                        <select name="employee_id" required class="form-input">
                            <option value="">{{ __('hr_documents.select_employee') }}</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ __('hr_documents.document_title') }} ({{ __('profile.english') }}) <span style="color:red">*</span></label>
                        <input type="text" name="title[en]" required class="form-input" placeholder="{{ __('hr_documents.document_title_placeholder') }} (EN)">
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ __('hr_documents.document_title') }} ({{ __('profile.arabic') }}) <span style="color:red">*</span></label>
                        <input type="text" name="title[ar]" required class="form-input" placeholder="{{ __('hr_documents.document_title_placeholder') }} (AR)">
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ __('hr_documents.document_type') }} <span style="color:red">*</span></label>
                        <select name="document_type" required class="form-input">
                            <option value="">{{ __('hr_documents.select_type') }}</option>
                            @foreach($documentTypes as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ __('hr_documents.description') }} ({{ __('profile.english') }})</label>
                        <textarea name="description[en]" class="form-input" rows="2" placeholder="{{ __('hr_documents.description_placeholder') }} (EN)"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ __('hr_documents.description') }} ({{ __('profile.arabic') }})</label>
                        <textarea name="description[ar]" class="form-input" rows="2" placeholder="{{ __('hr_documents.description_placeholder') }} (AR)"></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">{{ __('hr_documents.issue_date') }}</label>
                            <input type="date" name="issue_date" class="form-input">
                        </div>
                        <div class="form-group">
                            <label class="form-label">{{ __('hr_documents.expiry_date') }}</label>
                            <input type="date" name="expiry_date" class="form-input">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">{{ __('hr_documents.file') }} <span style="color:red">*</span> <small style="color:var(--c-text-light);font-weight:normal;">({{ __('hr_documents.max_file_size') }})</small></label>
                        <input type="file" name="file" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="form-input" style="padding: 0.5rem;">
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn-cancel" onclick="closeUploadModal()">{{ __('hr_documents.cancel') }}</button>
                    <button type="submit" class="btn-submit"><i class="fa-solid fa-upload"></i> {{ __('hr_documents.upload_document') }}</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal-overlay">
        <div class="modal-card">
            <div class="modal-head">
                <h3><i class="fa-solid fa-pen"></i> تعديل المستند</h3>
                <button type="button" class="btn-close" onclick="closeEditModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form id="editForm">
                @csrf
                <input type="hidden" name="_method" value="PATCH">
                <input type="hidden" id="editDocumentId" value="">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">{{ __('hr_documents.document_title') }} ({{ __('profile.english') }}) <span style="color:red">*</span></label>
                        <input type="text" name="title[en]" id="editTitleEn" required class="form-input">
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ __('hr_documents.document_title') }} ({{ __('profile.arabic') }}) <span style="color:red">*</span></label>
                        <input type="text" name="title[ar]" id="editTitleAr" required class="form-input">
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ __('hr_documents.document_type') }} <span style="color:red">*</span></label>
                        <select name="document_type" id="editDocumentType" required class="form-input">
                            <option value="">{{ __('hr_documents.select_type') }}</option>
                            @foreach($documentTypes as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ __('hr_documents.description') }} ({{ __('profile.english') }})</label>
                        <textarea name="description[en]" id="editDescriptionEn" class="form-input" rows="2"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ __('hr_documents.description') }} ({{ __('profile.arabic') }})</label>
                        <textarea name="description[ar]" id="editDescriptionAr" class="form-input" rows="2"></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">{{ __('hr_documents.issue_date') }}</label>
                            <input type="date" name="issue_date" id="editIssueDate" class="form-input">
                        </div>
                        <div class="form-group">
                            <label class="form-label">{{ __('hr_documents.expiry_date') }}</label>
                            <input type="date" name="expiry_date" id="editExpiryDate" class="form-input">
                        </div>
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">{{ __('hr_documents.cancel') }}</button>
                    <button type="submit" class="btn-submit" style="background:#3b82f6;"><i class="fa-solid fa-save"></i> حفظ التعديلات</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Logs Modal -->
    <div id="logsModal" class="modal-overlay">
        <div class="modal-card">
            <div class="modal-head">
                <h3><i class="fa-solid fa-list-ul"></i> سجل حركات المستند</h3>
                <button type="button" class="btn-close" onclick="closeLogsModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="modal-body" style="background: var(--c-bg);">
                <div id="logsContainer" style="display: flex; flex-direction: column; gap: 1rem;">
                    <!-- Logs will be loaded here -->
                    <div style="text-align: center; padding: 2rem; color: var(--c-text-muted);">
                        <i class="fa-solid fa-spinner fa-spin text-2xl mb-2"></i>
                        <p>جاري تحميل السجل...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const translations = {
        uploading: '{{ __("hr_documents.uploading") }}',
        upload_error: '{{ __("hr_documents.upload_error") }}',
        approve_error: '{{ __("hr_documents.approve_error") }}',
        reject_error: '{{ __("hr_documents.reject_error") }}',
        error_occurred: '{{ __("hr_documents.error_occurred") }}',
        confirm_approve_title: '{{ __("hr_documents.confirm_approve_title") }}',
        confirm_approve_message: '{{ __("hr_documents.confirm_approve_message") }}',
        approve_document: '{{ __("hr_documents.approve_document") }}',
        cancel: '{{ __("hr_documents.cancel") }}',
        reject_document_title: '{{ __("hr_documents.reject_document_title") }}',
        reject_reason_prompt: '{{ __("hr_documents.reject_reason_prompt") }}',
        reject_reason_placeholder: '{{ __("hr_documents.reject_reason_placeholder") }}',
        reject_document: '{{ __("hr_documents.reject_document") }}',
        reject_reason_required: '{{ __("hr_documents.reject_reason_required") }}',
        analyze_prompt: 'اكتب اسم الوظيفة المستهدفة للتحليل (اختياري). لو سيبتها فاضية هيستخدم وظيفة الموظف الحالية أو أول وظيفة متاحة.',
        analyze_sending: 'جاري إرسال السيرة للتحليل...',
        analyze_failed: 'فشل إرسال السيرة للتحليل'
    };

    function changePerPage(perPage) {
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', perPage);
        url.searchParams.set('page', 1);
        window.location.href = url.toString();
    }

    // Custom UI Toast
    function showToast(message, type = 'success') {
        const existing = document.querySelector('.custom-toast');
        if(existing) existing.remove();

        const toast = document.createElement('div');
        toast.className = 'custom-toast';
        const bg = type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6';
        const icon = type === 'success' ? 'fa-check' : type === 'error' ? 'fa-xmark' : 'fa-info';
        
        toast.style.cssText = `
            position: fixed; top: 20px; left: 50%; transform: translateX(-50%);
            background: ${bg}; color: white; padding: 12px 24px; border-radius: 12px;
            font-family: 'Tajawal', sans-serif; font-weight: 700; font-size: 0.95rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15); z-index: 10000;
            display: flex; align-items: center; gap: 10px; direction: rtl;
            animation: toastFadeIn 0.3s ease-out;
        `;
        toast.innerHTML = `<i class="fa-solid ${icon}"></i> <span>${message}</span>`;
        
        document.body.appendChild(toast);
        
        if(!document.getElementById('toast-style')){
            const style = document.createElement('style');
            style.id = 'toast-style';
            style.textContent = `@keyframes toastFadeIn { from { opacity: 0; transform: translate(-50%, -20px); } to { opacity: 1; transform: translate(-50%, 0); } }`;
            document.head.appendChild(style);
        }

        setTimeout(() => { 
            toast.style.opacity = '0'; 
            toast.style.transform = 'translate(-50%, -20px)';
            toast.style.transition = 'all 0.3s';
            setTimeout(() => toast.remove(), 300); 
        }, 3000);
    }

    // Modal Logic
    const uploadModal = document.getElementById('uploadModal');
    function openUploadModal() { 
        uploadModal.classList.add('active'); 
    }
    function closeUploadModal() { 
        uploadModal.classList.remove('active'); 
        document.getElementById('uploadForm').reset(); 
    }
    uploadModal.addEventListener('click', function(e) { 
        if (e.target === this) closeUploadModal(); 
    });

    document.getElementById('uploadForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> ' + translations.uploading;
        
        try {
            const response = await fetch('{{ route("hr.documents.store") }}', { 
                method: 'POST', body: formData, headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } 
            });
            const data = await response.json();
            if (data.success) { 
                showToast(data.message, 'success'); 
                setTimeout(() => { closeUploadModal(); location.reload(); }, 1500); 
            } else { 
                showToast(data.message || translations.upload_error, 'error'); 
                submitBtn.disabled = false; submitBtn.innerHTML = originalText; 
            }
        } catch (error) { 
            console.error('Upload error:', error); 
            showToast(translations.upload_error, 'error'); 
            submitBtn.disabled = false; submitBtn.innerHTML = originalText; 
        }
    });

    // Action Popups
    function showConfirmPopup(title, message, confirmText, cancelText, onConfirm) {
        const overlay = document.createElement('div');
        overlay.style.cssText = 'position:fixed; inset:0; background:rgba(15,23,42,0.4); backdrop-filter:blur(3px); z-index:10001; display:flex; align-items:center; justify-content:center; opacity:0; transition:0.2s; font-family:"Tajawal",sans-serif;';
        
        const card = document.createElement('div');
        card.style.cssText = 'background:white; border-radius:20px; width:100%; max-width:400px; padding:2rem; text-align:center; transform:scale(0.9); transition:0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);';
        
        card.innerHTML = `
            <div style="width:60px; height:60px; border-radius:50%; background:var(--c-warning-bg); color:var(--c-warning); display:flex; align-items:center; justify-content:center; font-size:1.8rem; margin:0 auto 1rem;">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 style="font-size:1.2rem; font-weight:800; color:var(--c-text-main); margin:0 0 0.5rem;">${title}</h3>
            <p style="color:var(--c-text-muted); font-size:0.9rem; margin:0 0 1.5rem; line-height:1.6;">${message}</p>
            <div style="display:flex; gap:0.5rem;">
                <button class="btn-cancel" style="flex:1; background:var(--c-bg); border:1px solid var(--c-border); padding:0.75rem; border-radius:12px; font-weight:700; color:var(--c-text-main); cursor:pointer;">${cancelText}</button>
                <button class="btn-confirm" style="flex:1; background:var(--c-primary); border:none; padding:0.75rem; border-radius:12px; font-weight:700; color:white; cursor:pointer;">${confirmText}</button>
            </div>
        `;
        
        overlay.appendChild(card);
        document.body.appendChild(overlay);
        
        setTimeout(() => { overlay.style.opacity = '1'; card.style.transform = 'scale(1)'; }, 10);
        
        overlay.querySelector('.btn-cancel').addEventListener('click', () => { overlay.style.opacity = '0'; setTimeout(()=>overlay.remove(), 200); });
        overlay.querySelector('.btn-confirm').addEventListener('click', () => { overlay.style.opacity = '0'; setTimeout(()=>overlay.remove(), 200); onConfirm(); });
    }

    async function approveDocument(id, type = 'employee_document') {
        showConfirmPopup(translations.confirm_approve_title, translations.confirm_approve_message, translations.approve_document, translations.cancel, async () => {
            try {
                const url = type === 'employee_document' ? `/dashboard/hr/documents/${id}/approve` : `/dashboard/hr/regular-documents/${id}/approve`;
                const response = await fetch(url, {
                    method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
                });
                const data = await response.json();
                if (data.success) { showToast(data.message, 'success'); setTimeout(() => location.reload(), 1500); }
                else showToast(data.message || translations.error_occurred, 'error');
            } catch (error) { showToast(translations.error_occurred, 'error'); }
        });
    }

    function rejectDocument(id, type = 'employee_document') {
        const overlay = document.createElement('div');
        overlay.style.cssText = 'position:fixed; inset:0; background:rgba(15,23,42,0.4); backdrop-filter:blur(3px); z-index:10001; display:flex; align-items:center; justify-content:center; opacity:0; transition:0.2s; font-family:"Tajawal",sans-serif;';
        
        const card = document.createElement('div');
        card.style.cssText = 'background:white; border-radius:20px; width:100%; max-width:400px; text-align:start; transform:scale(0.9); transition:0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow:0 20px 25px -5px rgba(0,0,0,0.1); overflow:hidden;';
        
        card.innerHTML = `
            <div style="background:var(--c-danger); padding:1rem 1.5rem; display:flex; align-items:center; gap:0.5rem; color:white;">
                <i class="fa-solid fa-circle-xmark text-lg"></i> <h3 style="margin:0; font-size:1.1rem; font-weight:800;">${translations.reject_document_title}</h3>
            </div>
            <div style="padding:1.5rem;">
                <label style="display:block; font-size:0.85rem; font-weight:700; color:var(--c-text-main); margin-bottom:0.5rem;">${translations.reject_reason_prompt}</label>
                <textarea id="rejectReason" rows="3" style="width:100%; padding:0.75rem; border:1px solid var(--c-border); border-radius:10px; font-family:inherit; font-size:0.9rem; outline:none;" placeholder="${translations.reject_reason_placeholder}"></textarea>
                <div style="display:flex; gap:0.5rem; margin-top:1.5rem;">
                    <button class="btn-cancel" style="flex:1; background:var(--c-bg); border:1px solid var(--c-border); padding:0.75rem; border-radius:10px; font-weight:700; color:var(--c-text-main); cursor:pointer;">${translations.cancel}</button>
                    <button class="btn-confirm" style="flex:1; background:var(--c-danger); border:none; padding:0.75rem; border-radius:10px; font-weight:700; color:white; cursor:pointer;">${translations.reject_document}</button>
                </div>
            </div>
        `;
        
        overlay.appendChild(card);
        document.body.appendChild(overlay);
        
        setTimeout(() => { overlay.style.opacity = '1'; card.style.transform = 'scale(1)'; }, 10);
        
        overlay.querySelector('.btn-cancel').addEventListener('click', () => { overlay.style.opacity = '0'; setTimeout(()=>overlay.remove(), 200); });
        overlay.querySelector('.btn-confirm').addEventListener('click', async () => { 
            const reason = overlay.querySelector('#rejectReason').value.trim();
            if(!reason) { showToast(translations.reject_reason_required, 'error'); return; }
            overlay.style.opacity = '0'; setTimeout(()=>overlay.remove(), 200); 
            
            try {
                const url = type === 'employee_document' ? `/dashboard/hr/documents/${id}/reject` : `/dashboard/hr/regular-documents/${id}/reject`;
                const response = await fetch(url, {
                    method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
                    body: JSON.stringify({ reason })
                });
                const data = await response.json();
                if (data.success) { showToast(data.message, 'success'); setTimeout(() => location.reload(), 1500); }
                else showToast(data.message || translations.error_occurred, 'error');
            } catch (error) { showToast(translations.error_occurred, 'error'); }
        });
    }

    async function analyzeEmployeeDocument(documentId, employeeName = '', type = 'employee_document') {
        const atsJobs = @json($atsJobs ?? []);
        let optionsHtml = '<option value="">-- تحليل عام (بدون وظيفة محددة) --</option>';
        atsJobs.forEach(job => {
            optionsHtml += `<option value="${job.id}">${job.title?.ar || job.title}</option>`;
        });

        const overlay = document.createElement('div');
        overlay.style.cssText = 'position:fixed; inset:0; background:rgba(15,23,42,0.4); backdrop-filter:blur(3px); z-index:10001; display:flex; align-items:center; justify-content:center; opacity:0; transition:0.2s; font-family:"Tajawal",sans-serif;';
        
        const card = document.createElement('div');
        card.style.cssText = 'background:white; border-radius:20px; width:100%; max-width:400px; text-align:start; transform:scale(0.9); transition:0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow:0 20px 25px -5px rgba(0,0,0,0.1); overflow:hidden;';
        
        card.innerHTML = `
            <div style="background:var(--c-primary); padding:1rem 1.5rem; display:flex; align-items:center; gap:0.5rem; color:white;">
                <i class="fa-solid fa-microchip text-lg"></i> <h3 style="margin:0; font-size:1.1rem; font-weight:800;">${translations.analyze_document || 'تحليل المستند'}</h3>
            </div>
            <div style="padding:1.5rem;">
                <label style="display:block; font-size:0.85rem; font-weight:700; color:var(--c-text-main); margin-bottom:0.5rem;">
                    ${employeeName ? `الموظف: ${employeeName}<br><br>` : ''}اختر الوظيفة المناسبة للتحليل (اختياري):
                </label>
                <select id="targetPositionSelect" style="width:100%; padding:0.75rem; border:1px solid var(--c-border); border-radius:10px; font-family:inherit; font-size:0.9rem; outline:none; background:white;">
                    ${optionsHtml}
                </select>
                <div style="display:flex; gap:0.5rem; margin-top:1.5rem;">
                    <button class="btn-cancel" style="flex:1; background:var(--c-bg); border:1px solid var(--c-border); padding:0.75rem; border-radius:10px; font-weight:700; color:var(--c-text-main); cursor:pointer;">${translations.cancel}</button>
                    <button class="btn-confirm" style="flex:1; background:var(--c-primary); border:none; padding:0.75rem; border-radius:10px; font-weight:700; color:white; cursor:pointer;">تحليل</button>
                </div>
            </div>
        `;
        
        overlay.appendChild(card);
        document.body.appendChild(overlay);
        
        requestAnimationFrame(() => {
            overlay.style.opacity = '1';
            card.style.transform = 'scale(1)';
        });
        
        const close = () => {
            overlay.style.opacity = '0';
            card.style.transform = 'scale(0.9)';
            setTimeout(() => overlay.remove(), 200);
        };
        
        overlay.querySelector('.btn-cancel').onclick = close;
        
        overlay.querySelector('.btn-confirm').onclick = async () => {
            const select = document.getElementById('targetPositionSelect');
            const val = select.value;
            
            const endpoint = type === 'employee_document' ? `/dashboard/hr/employee-documents/${documentId}/analyze-resume` : `/dashboard/hr/regular-documents/${documentId}/analyze-resume`;
            
            const btnConfirm = overlay.querySelector('.btn-confirm');
            btnConfirm.disabled = true;
            btnConfirm.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
            showToast(translations.analyze_sending, 'info');
            
            try {
                const response = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ job_id: val || null, target_position: val ? null : "" })
                });
                const data = await response.json();
                close();
                if (data.success) { showToast(data.message, 'success'); return; }
                showToast(data.message || translations.analyze_failed, 'error');
            } catch (error) { console.error('Analyze error:', error); showToast(translations.analyze_failed, 'error'); close(); }
        };
    }

    // Edit Logic
    const editModal = document.getElementById('editModal');
    function openEditModal(docId, type = 'employee_document') {
        // Fetch document details
        const url = type === 'employee_document' ? `/dashboard/hr/documents/${docId}` : `/dashboard/hr/regular-documents/${docId}`;
        fetch(url)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const doc = data.document;
                    document.getElementById('editDocumentId').value = doc.id;
                    const form = document.getElementById('editForm');
                    form.dataset.updateUrl = type === 'employee_document' ? `/dashboard/hr/documents/${docId}` : `/dashboard/hr/regular-documents/${docId}`;
                    
                    document.getElementById('editTitleEn').value = doc.title?.en || doc.title || doc.name?.en || doc.name || '';
                    document.getElementById('editTitleAr').value = doc.title?.ar || doc.title || doc.name?.ar || doc.name || '';
                    document.getElementById('editDocumentType').value = doc.document_type || doc.category || '';
                    document.getElementById('editDescriptionEn').value = doc.description?.en || doc.description || '';
                    document.getElementById('editDescriptionAr').value = doc.description?.ar || doc.description || '';
                    document.getElementById('editIssueDate').value = doc.issue_date ? doc.issue_date.substring(0, 10) : '';
                    document.getElementById('editExpiryDate').value = doc.expiry_date ? doc.expiry_date.substring(0, 10) : '';
                    editModal.classList.add('active');
                } else {
                    showToast(data.message || translations.error_occurred, 'error');
                }
            })
            .catch(err => { console.error(err); showToast(translations.error_occurred, 'error'); });
    }
    function closeEditModal() { editModal.classList.remove('active'); }
    editModal.addEventListener('click', function(e) { if (e.target === this) closeEditModal(); });

    document.getElementById('editForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const updateUrl = this.dataset.updateUrl;
        const formData = new FormData(this);
        formData.append('_method', 'PATCH');
        const submitBtn = this.querySelector('button[type="submit"]');
        const origText = submitBtn.innerHTML;
        submitBtn.disabled = true; submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> حفظ...';
        
        try {
            const response = await fetch(updateUrl, {
                method: 'POST', body: formData, headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (data.success) {
                showToast(data.message || 'تم تعديل المستند بنجاح', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast(data.message || 'حدث خطأ أثناء التعديل', 'error');
                submitBtn.disabled = false; submitBtn.innerHTML = origText;
            }
        } catch (error) { showToast('حدث خطأ أثناء التعديل', 'error'); submitBtn.disabled = false; submitBtn.innerHTML = origText; }
    });

    // Delete Logic
    function deleteDocument(docId, type = 'employee_document') {
        showConfirmPopup('حذف مستند', 'هل أنت متأكد أنك تريد حذف هذا المستند نهائياً؟ لا يمكن التراجع عن هذا الإجراء.', 'حذف', 'إلغاء', async () => {
            try {
                const url = type === 'employee_document' ? `/dashboard/hr/documents/${docId}` : `/dashboard/hr/regular-documents/${docId}`;
                const response = await fetch(url, {
                    method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }, body: JSON.stringify({ _method: 'DELETE' })
                });
                const data = await response.json();
                if (data.success) { showToast(data.message || 'تم حذف المستند', 'success'); setTimeout(() => location.reload(), 1000); }
                else showToast(data.message || translations.error_occurred, 'error');
            } catch (err) { showToast(translations.error_occurred, 'error'); }
        });
    }

    // Logs Logic
    const logsModal = document.getElementById('logsModal');
    const logsContainer = document.getElementById('logsContainer');
    function openLogsModal(docId, type = 'employee_document') {
        logsModal.classList.add('active');
        logsContainer.innerHTML = `<div style="text-align:center;padding:2rem;color:var(--c-text-muted);"><i class="fa-solid fa-spinner fa-spin text-2xl mb-2"></i><p>جاري تحميل السجل...</p></div>`;
        
        const url = type === 'employee_document' ? `/dashboard/hr/documents/${docId}/logs` : `/dashboard/hr/regular-documents/${docId}/logs`;
        fetch(url)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (!data.logs || data.logs.length === 0) {
                        logsContainer.innerHTML = `<div style="text-align:center;padding:2rem;color:var(--c-text-muted);">لا يوجد سجل حركات متاح</div>`;
                        return;
                    }
                    
                    let html = '';
                    data.logs.forEach(log => {
                        let icon = 'fa-clock-rotate-left';
                        let color = '#6b7280';
                        let bg = '#f3f4f6';
                        
                        if(log.action === 'uploaded') { icon='fa-cloud-arrow-up'; color='#0ea5e9'; bg='#e0f2fe'; }
                        else if(log.action === 'approved') { icon='fa-check'; color='#10b981'; bg='#d1fae5'; }
                        else if(log.action === 'rejected') { icon='fa-xmark'; color='#ef4444'; bg='#fee2e2'; }
                        else if(log.action === 'downloaded') { icon='fa-download'; color='#8b5cf6'; bg='#ede9fe'; }
                        else if(log.action === 'updated') { icon='fa-pen'; color='#f59e0b'; bg='#fef3c7'; }
                        else if(log.action === 'ats_analyzed') { icon='fa-robot'; color='#d946ef'; bg='#fae8ff'; }

                        const date = new Date(log.created_at);
                        const formattedDate = date.toLocaleDateString('ar-EG', { year:'numeric', month:'short', day:'numeric', hour:'2-digit', minute:'2-digit' });
                        
                        html += `
                        <div style="background:white; border:1px solid var(--c-border); border-radius:12px; padding:1rem; display:flex; gap:1rem; align-items:start;">
                            <div style="width:36px; height:36px; border-radius:10px; background:${bg}; color:${color}; display:flex; align-items:center; justify-content:center; font-size:1.1rem; flex-shrink:0;">
                                <i class="fa-solid ${icon}"></i>
                            </div>
                            <div style="flex:1;">
                                <div style="display:flex; justify-content:space-between; margin-bottom:0.25rem;">
                                    <h4 style="margin:0; font-size:0.9rem; font-weight:800; color:var(--c-text-main);">${log.action_description || log.action}</h4>
                                    <span style="font-size:0.75rem; color:var(--c-text-light); font-weight:600; font-family:'Inter', sans-serif;">${formattedDate}</span>
                                </div>
                                <div style="font-size:0.8rem; color:var(--c-text-muted); font-weight:600;">بواسطة: ${log.user ? log.user.name : 'النظام'}</div>
                            </div>
                        </div>`;
                    });
                    logsContainer.innerHTML = html;
                } else {
                    logsContainer.innerHTML = `<div style="text-align:center;padding:2rem;color:var(--c-danger);">${data.message || translations.error_occurred}</div>`;
                }
            })
            .catch(err => {
                logsContainer.innerHTML = `<div style="text-align:center;padding:2rem;color:var(--c-danger);">حدث خطأ أثناء الاتصال بالخادم</div>`;
            });
    }
    function closeLogsModal() { logsModal.classList.remove('active'); }
    logsModal.addEventListener('click', function(e) { if (e.target === this) closeLogsModal(); });

</script>
@endpush
