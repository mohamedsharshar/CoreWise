@extends('layouts.dashboard')

@section('title', __('hr_documents.page_title'))
@section('page_title', __('hr_documents.page_title'))

@push('styles')
<!-- Tajawal Font -->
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

    /* Header & Actions */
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
        margin: 0;
        margin-bottom: 0.25rem;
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

    /* Filter Bar */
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
    @media (min-width: 1024px) { .filter-grid { grid-template-columns: 2fr 1.5fr auto; } }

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
    .btn-search { flex: 1; background: var(--c-primary); color: white; border: none; border-radius: 10px; padding: 0.6rem 1.25rem; font-weight: 700; cursor: pointer; transition: 0.2s; font-family: inherit; }
    .btn-search:hover { background: var(--c-primary-hover); }
    .btn-reset { background: var(--c-bg); color: var(--c-text-muted); border: 1px solid var(--c-border); border-radius: 10px; padding: 0.6rem; cursor: pointer; transition: 0.2s; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;}
    .btn-reset:hover { background: var(--c-border); color: var(--c-text-main); }

    /* Master Table Styles */
    .master-table-card {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.01);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }

    .master-table-wrap {
        overflow-x: auto;
    }

    .master-table {
        width: 100%;
        border-collapse: collapse;
        text-align: start;
    }

    .master-table th {
        padding: 1rem 1.25rem;
        font-size: 0.75rem;
        font-weight: 800;
        color: var(--c-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        white-space: nowrap;
        background: #fafbfc;
        border-bottom: 1px solid var(--c-border);
    }

    .master-table td {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 0.85rem;
    }

    .master-table tr.employee-row {
        cursor: pointer;
        transition: 0.2s;
    }

    .master-table tr.employee-row:hover {
        background: #f8fafc;
    }

    .master-table tr.employee-row.expanded {
        background: #f1f5f9;
    }

    /* User Profile Info */
    .user-profile-cell {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .user-avatar-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--c-primary-light);
        color: var(--c-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
    }

    .user-name-info {
        display: flex;
        flex-direction: column;
    }

    .user-full-name {
        font-size: 0.85rem;
        font-weight: 800;
        color: var(--c-text-main);
    }

    .user-email-sub {
        font-size: 0.75rem;
        color: var(--c-text-muted);
    }

    /* Badges & Pills */
    .dep-badge {
        background: #f3f4f6;
        color: #4b5563;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
        display: inline-block;
        white-space: nowrap;
    }

    .doc-count-badge {
        background: var(--c-primary-light);
        color: var(--c-primary);
        font-size: 0.75rem;
        font-weight: 800;
        padding: 0.25rem 0.6rem;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        white-space: nowrap;
    }

    /* Status Summary Pills */
    .status-summary-group {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        flex-wrap: wrap;
    }

    .status-summary-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.7rem;
        font-weight: 800;
        padding: 0.15rem 0.45rem;
        border-radius: 9999px;
    }

    .status-summary-pill.approved { background: var(--c-success-bg); color: #047857; }
    .status-summary-pill.pending { background: var(--c-warning-bg); color: #b45309; }
    .status-summary-pill.expired { background: var(--c-danger-bg); color: #b91c1c; }

    /* Expand / Collapse Actions */
    .btn-toggle-expand {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        border: 1px solid var(--c-border);
        background: white;
        color: var(--c-text-muted);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
    }

    .btn-toggle-expand:hover, .btn-toggle-expand.active {
        background: var(--c-primary);
        color: white;
        border-color: var(--c-primary);
    }

    /* Detail Row Container with Smooth Accordion Transitions */
    .detail-row {
        background-color: #f8fafc;
        border-inline-start: 3px solid var(--c-primary);
    }

    .detail-container {
        padding-inline: 2rem;
        padding-block: 0;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s cubic-bezier(0.4, 0, 0.2, 1), padding 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .detail-row.expanded .detail-container {
        padding-block: 1.5rem;
    }

    .detail-box-title {
        font-size: 0.9rem;
        font-weight: 800;
        margin-top: 0;
        margin-bottom: 1rem;
        color: var(--c-primary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        border-bottom: 1px dashed var(--c-border);
        padding-bottom: 0.5rem;
    }

    /* Sub table custom style */
    .sub-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border: 1px solid var(--c-border);
        border-radius: 12px;
        overflow: hidden;
    }

    .sub-table th {
        background: #f1f5f9;
        font-size: 0.75rem;
        padding: 0.75rem 1rem;
        color: var(--c-text-muted);
        font-weight: 800;
        text-transform: none;
        letter-spacing: normal;
        border-bottom: 1px solid var(--c-border);
    }

    .sub-table td {
        padding: 0.75rem 1rem;
        font-size: 0.8rem;
        border-bottom: 1px solid #f1f5f9;
        color: var(--c-text-main);
    }

    .sub-table tr:hover td {
        background: #fcfcfc;
    }

    .sub-table tr:last-child td {
        border-bottom: none;
    }

    .doc-info { display: flex; align-items: center; gap: 0.75rem; }
    .doc-title { font-size: 0.85rem; font-weight: 800; color: var(--c-text-main); margin-bottom: 0.15rem; max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .doc-type { font-size: 0.8rem; font-weight: 600; color: var(--c-text-muted); }
    .date-text { font-size: 0.75rem; font-weight: 600; color: var(--c-text-muted); font-family: 'Inter', sans-serif; }

    /* Badges */
    .badge {
        display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.35rem 0.75rem;
        border-radius: 6px; font-size: 0.7rem; font-weight: 800; white-space: nowrap;
    }
    .badge-pending { background: var(--c-warning-bg); color: #b45309; }
    .badge-approved { background: var(--c-success-bg); color: #047857; }
    .badge-rejected { background: var(--c-danger-bg); color: #b91c1c; }
    .badge-expired { background: var(--c-danger-bg); color: #b91c1c; border: 1px solid #fca5a5; }
    .badge-expiring { background: var(--c-warning-bg); color: #b45309; border: 1px solid #fcd34d; }

    /* Action Buttons */
    .row-actions { display: flex; align-items: center; justify-content: center; gap: 0.25rem; }
    .action-btn {
        width: 28px; height: 28px; border: none; background: transparent; border-radius: 6px;
        color: var(--c-text-muted); font-size: 0.8rem; cursor: pointer; transition: 0.2s;
        display: inline-flex; align-items: center; justify-content: center; text-decoration: none;
    }
    .action-btn:hover { background: #f1f5f9; color: var(--c-text-main); }
    .action-btn.ai:hover { background: #fae8ff; color: #d946ef; }
    .action-btn.download:hover { background: #e0f2fe; color: #0284c7; }
    .action-btn.approve:hover { background: var(--c-success-bg); color: var(--c-success); }
    .action-btn.reject:hover { background: var(--c-danger-bg); color: var(--c-danger); }
    .action-btn.edit:hover { background: #eff6ff; color: #3b82f6; }
    .action-btn.delete:hover { background: var(--c-danger-bg); color: var(--c-danger); }
    .action-btn.logs:hover { background: #f3f4f6; color: #4b5563; }

    .btn-show-more { background: #f8fafc; color: var(--c-text-muted); border: 1px solid var(--c-border); border-radius: 8px; padding: 0.4rem 1rem; font-size: 0.75rem; font-weight: 700; cursor: pointer; transition: 0.2s; display: inline-flex; align-items: center; gap: 0.4rem; font-family: inherit; margin: 0.5rem auto; display: flex; width: fit-content;}
    .btn-show-more:hover { background: var(--c-border); color: var(--c-text-main); }

    /* Empty States */
    .empty-state { text-align: center; padding: 4rem 2rem; background: var(--c-surface); border: 1px dashed var(--c-border); border-radius: 16px;}
    .empty-state .empty-icon { font-size: 3rem; color: var(--c-text-light); margin-bottom: 1rem; }
    .empty-state .empty-title { font-size: 1.25rem; font-weight: 800; color: var(--c-text-main); margin-bottom: 0.5rem; }
    .empty-state .empty-desc { font-size: 0.9rem; color: var(--c-text-muted); margin-bottom: 1.5rem; }

    .empty-mini { text-align: center; padding: 2rem; }
    .empty-mini-icon { font-size: 2rem; color: var(--c-text-light); margin-bottom: 0.5rem; }
    .empty-mini-title { font-size: 0.85rem; font-weight: 700; color: var(--c-text-muted); }

    /* Modals Overlay */
    .modal-overlay {
        position: fixed; inset: 0; background: rgba(15,23,42,0.4); backdrop-filter: blur(4px);
        z-index: 9999; display: flex; align-items: center; justify-content: center;
        opacity: 0; pointer-events: none; transition: opacity 0.3s;
    }
    .modal-overlay.active { opacity: 1; pointer-events: auto; }
    .modal-card {
        background: white; border-radius: 20px; width: 100%; max-width: 500px; margin: 1rem;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); transform: translateY(20px);
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); max-height: 90vh; overflow-y: auto;
    }
    .modal-overlay.active .modal-card { transform: translateY(0); }

    .modal-head { display: flex; justify-content: space-between; align-items: center; padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--c-border); }
    .modal-head h3 { margin: 0; font-size: 1.1rem; font-weight: 800; color: var(--c-primary); display: flex; align-items: center; gap: 0.5rem; }
    .btn-close { border: none; background: transparent; font-size: 1.25rem; color: var(--c-text-light); cursor: pointer; transition: 0.2s; }
    .btn-close:hover { color: var(--c-text-main); }

    .modal-body { padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem; }
    .form-group { display: flex; flex-direction: column; gap: 0.4rem; }
    .form-label { font-size: 0.8rem; font-weight: 800; color: var(--c-text-main); }
    .form-input {
        width: 100%; border: 1px solid var(--c-border); border-radius: 8px; padding: 0.6rem 0.75rem;
        font-size: 0.85rem; font-family: inherit; font-weight: 500; color: var(--c-text-main); outline: none; transition: 0.2s;
    }
    .form-input:focus { border-color: var(--c-primary); box-shadow: 0 0 0 3px rgba(6, 72, 82, 0.1); }
    
    .modal-foot { display: flex; justify-content: flex-end; gap: 0.5rem; padding: 1rem 1.5rem; border-top: 1px solid var(--c-border); background: #f8fafc; border-bottom-left-radius: 20px; border-bottom-right-radius: 20px; }
    .btn-cancel { background: transparent; color: var(--c-text-muted); border: 1px solid var(--c-border); border-radius: 8px; padding: 0.5rem 1.25rem; font-size: 0.85rem; font-weight: 700; cursor: pointer; transition: 0.2s; font-family: inherit;}
    .btn-cancel:hover { background: #f1f5f9; color: var(--c-text-main); }
    .btn-submit { background: var(--c-primary); color: white; border: none; border-radius: 8px; padding: 0.5rem 1.25rem; font-size: 0.85rem; font-weight: 700; cursor: pointer; transition: 0.2s; display: inline-flex; align-items: center; gap: 0.4rem; font-family: inherit;}
    .btn-submit:hover { background: var(--c-primary-hover); }

    /* Pagination Bar Styles */
    .pagination-bar {
        display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;
        padding: 1.25rem 1.5rem; background: var(--c-surface); border: 1px solid var(--c-border); border-radius: 16px; margin-top: 1rem;
    }
    .page-info { font-size: 0.8rem; color: var(--c-text-muted); }
    .page-controls { display: flex; align-items: center; gap: 0.25rem; }
    .page-btn {
        width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;
        border-radius: 8px; border: 1px solid var(--c-border); background: white; color: var(--c-text-main);
        font-size: 0.8rem; font-weight: 700; text-decoration: none; transition: 0.2s; cursor: pointer;
    }
    .page-btn:hover:not([disabled]) { border-color: var(--c-primary); color: var(--c-primary); background: var(--c-bg); }
    .page-btn.active { background: var(--c-primary); color: white; border-color: var(--c-primary); }
    .page-btn[disabled] { color: var(--c-text-light); background: #f9fafb; cursor: not-allowed; }

    @media (max-width: 768px) {
        .master-table thead { display: none; }
        .master-table tbody tr.employee-row { display: flex; flex-direction: column; padding: 0.75rem; border-bottom: 1px solid var(--c-border); }
        .master-table td { padding: 0.4rem 0; border: none; display: flex; justify-content: space-between; align-items: center; }
        .master-table td::before { content: attr(data-label); font-size: 0.7rem; font-weight: 700; color: var(--c-text-muted); }
        .master-table td:first-child { flex-direction: row; justify-content: flex-start; }
        .master-table td:first-child::before { display: none; }
        .detail-container { padding-inline: 1rem; }
    }
</style>
@endpush

@section('content')
<div class="doc-page-wrap">
    <!-- Header -->
    <div class="doc-header-row">
        <div>
            <h1 class="doc-page-title">{{ __('hr_documents.page_title') }}</h1>
            <p class="doc-page-sub">{{ __('hr_documents.page_description_grouped') }}</p>
        </div>
        <div class="doc-actions-group">
            <div class="view-toggle">
                <a href="{{ route('hr.documents.index', ['view' => 'grouped']) }}" class="{{ request('view', 'grouped') === 'grouped' ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i> <span class="hidden sm:inline">{{ __('hr_documents.view_by_employee') }}</span>
                </a>
                <a href="{{ route('hr.documents.index', ['view' => 'list']) }}" class="{{ request('view') === 'list' ? 'active' : '' }}">
                    <i class="fa-solid fa-list"></i> <span class="hidden sm:inline">{{ __('hr_documents.view_list') }}</span>
                </a>
            </div>
            <button onclick="openUploadModal()" class="btn-upload">
                <i class="fa-solid fa-plus"></i>
                {{ __('hr_documents.upload_document') }}
            </button>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="doc-filter-bar">
        <form method="GET" action="{{ route('hr.documents.index') }}" class="filter-grid">
            <input type="hidden" name="view" value="grouped">

            <div class="filter-group">
                <label>{{ __('hr_documents.search_employee') }}</label>
                <div class="filter-input-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('hr_documents.search_employee') }}" class="filter-input has-icon">
                </div>
            </div>

            <div class="filter-group" style="display:flex; align-items:center; height:100%; padding-top:1.5rem;">
                <label style="display:flex; align-items:center; gap:0.5rem; margin:0; cursor:pointer;">
                    <input type="checkbox" name="has_documents" value="1" {{ request('has_documents') ? 'checked' : '' }} onchange="this.form.submit()" style="width:16px;height:16px;accent-color:var(--c-primary);">
                    <span style="font-size:0.8rem; font-weight:800; color:var(--c-text-main);">{{ __('hr_documents.only_with_documents') }}</span>
                </label>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-search">{{ __('hr_documents.search') }}</button>
                <a href="{{ route('hr.documents.index', ['view' => 'grouped']) }}" class="btn-reset" title="{{ __('hr_documents.reset_filters') }}">
                    <i class="fa-solid fa-rotate-right"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Employees Table -->
    @if($employees->count() > 0)
        <div class="master-table-card">
            <div class="master-table-wrap">
                <table class="master-table">
                    <thead>
                        <tr>
                            <th>{{ __('hr_documents.employee') }}</th>
                            <th>{{ __('hr_documents.department') }}</th>
                            <th>{{ __('hr_documents.total_documents') }}</th>
                            <th>{{ __('hr_documents.status') }}</th>
                            <th>{{ __('hr_documents.last_updated') }}</th>
                            <th style="text-align: center;">{{ __('hr_documents.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $employee)
                            @php
                                $allDocuments = collect();
                                $approvedCount = 0;
                                $pendingCount = 0;
                                $rejectedCount = 0;
                                $expiredCount = 0;

                                foreach($employee->employeeDocuments as $doc) {
                                    $isExpired = $doc->isExpired();
                                    $isExpiringSoon = $doc->isExpiringSoon();
                                    $status = $doc->status;
                                    
                                    if ($isExpired || $isExpiringSoon) {
                                        $expiredCount++;
                                    } elseif ($status === 'pending') {
                                        $pendingCount++;
                                    } elseif ($status === 'approved') {
                                        $approvedCount++;
                                    } elseif ($status === 'rejected') {
                                        $rejectedCount++;
                                    }

                                    $allDocuments->push([
                                        'id' => $doc->id,
                                        'type' => 'employee_document',
                                        'title' => $doc->title,
                                        'document_type' => $doc->document_type,
                                        'status' => $status,
                                        'created_at' => $doc->created_at,
                                        'expiry_date' => $doc->expiry_date,
                                        'is_expired' => $isExpired,
                                        'is_expiring_soon' => $isExpiringSoon,
                                        'original' => $doc
                                    ]);
                                }

                                foreach($employee->documents as $doc) {
                                    $approvedCount++;
                                    $allDocuments->push([
                                        'id' => $doc->id,
                                        'type' => 'document',
                                        'title' => $doc->name,
                                        'document_type' => $doc->category,
                                        'status' => 'approved',
                                        'created_at' => $doc->created_at,
                                        'expiry_date' => null,
                                        'is_expired' => false,
                                        'is_expiring_soon' => false,
                                        'original' => $doc
                                    ]);
                                }

                                $allDocuments = $allDocuments->sortByDesc('created_at');
                                $totalDocs = $allDocuments->count();
                                $latestDoc = $allDocuments->first();
                            @endphp
                            
                            <tr class="employee-row" id="emp-row-{{ $employee->id }}" onclick="toggleEmployeeDetails({{ $employee->id }})">
                                <td>
                                    <div class="user-profile-cell">
                                        <div class="user-avatar-circle">
                                            @php
                                                $words = explode(' ', $employee->name);
                                                $initials = '';
                                                if (count($words) >= 2) {
                                                    $initials = mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1);
                                                } else {
                                                    $initials = mb_substr($employee->name, 0, 2);
                                                }
                                                $initials = mb_strtoupper($initials);
                                            @endphp
                                            {{ $initials }}
                                        </div>
                                        <div class="user-name-info">
                                            <span class="user-full-name">{{ $employee->name }}</span>
                                            <span class="user-email-sub">{{ $employee->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="{{ __('hr_documents.department') }}">
                                    <span class="dep-badge">
                                        <i class="fa-solid fa-building me-1 text-xs"></i>
                                        {{ $employee->department ?? __('hr_documents.no_department') }}
                                    </span>
                                </td>
                                <td data-label="{{ __('hr_documents.total_documents') }}">
                                    <span class="doc-count-badge">
                                        <i class="fa-regular fa-file-lines text-xs"></i>
                                        {{ $totalDocs }} {{ __('hr_documents.documents') }}
                                    </span>
                                </td>
                                <td data-label="{{ __('hr_documents.status') }}">
                                    <div class="status-summary-group">
                                        @if($totalDocs > 0)
                                            @if($approvedCount > 0)
                                                <span class="status-summary-pill approved" title="{{ __('hr_documents.approved') }}">
                                                    <i class="fa-solid fa-circle-check text-xs"></i> {{ $approvedCount }}
                                                </span>
                                            @endif
                                            @if($pendingCount > 0)
                                                <span class="status-summary-pill pending" title="{{ __('hr_documents.pending_review') }}">
                                                    <i class="fa-solid fa-clock text-xs"></i> {{ $pendingCount }}
                                                </span>
                                            @endif
                                            @if($expiredCount > 0)
                                                <span class="status-summary-pill expired" title="{{ __('hr_documents.expired') }} / {{ __('hr_documents.expiring_soon') }}">
                                                    <i class="fa-solid fa-triangle-exclamation text-xs"></i> {{ $expiredCount }}
                                                </span>
                                            @endif
                                        @else
                                            <span style="color: var(--c-text-light); font-size: 0.8rem;">-</span>
                                        @endif
                                    </div>
                                </td>
                                <td data-label="{{ __('hr_documents.last_updated') }}">
                                    @if($latestDoc)
                                        <div style="display: flex; flex-direction: column;">
                                            <span style="font-size: 0.85rem; font-weight: 700; color: var(--c-text-main); max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $latestDoc['title'] }}">
                                                {{ $latestDoc['title'] }}
                                            </span>
                                            <span class="date-text" style="font-size: 0.75rem;">
                                                {{ $latestDoc['created_at']->format('Y/m/d') }}
                                            </span>
                                        </div>
                                    @else
                                        <span style="color: var(--c-text-light); font-size: 0.8rem;">-</span>
                                    @endif
                                </td>
                                <td data-label="{{ __('hr_documents.actions') }}">
                                    <div style="display: flex; align-items: center; justify-content: center; gap: 0.5rem;" onclick="event.stopPropagation()">
                                        <button onclick="openUploadModalForEmployee({{ $employee->id }})" class="action-btn edit" title="{{ __('hr_documents.upload_document') }}">
                                            <i class="fa-solid fa-file-circle-plus"></i>
                                        </button>
                                        <button id="expand-btn-{{ $employee->id }}" onclick="toggleEmployeeDetails({{ $employee->id }})" class="btn-toggle-expand" title="{{ __('hr_documents.view') }}">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Collapsible Detail Row -->
                            <tr class="detail-row" id="detail-row-{{ $employee->id }}" style="display: none; background-color: #f8fafc;" onclick="event.stopPropagation()">
                                <td colspan="6">
                                    <div class="detail-container">
                                        <h4 class="detail-box-title">
                                            <i class="fa-solid fa-folder-open text-xs"></i>
                                            {{ __('hr_documents.employee') }}: {{ $employee->name }}
                                        </h4>
                                        
                                        @if($totalDocs > 0)
                                            <div class="modern-table-wrap">
                                                <table class="modern-table sub-table" id="table-{{ $employee->id }}">
                                                    <thead>
                                                        <tr>
                                                            <th>{{ __('hr_documents.document_title') }}</th>
                                                            <th>{{ __('hr_documents.document_type') }}</th>
                                                            <th>{{ __('hr_documents.status') }}</th>
                                                            <th>{{ __('hr_documents.uploaded_on') }}</th>
                                                            <th>{{ __('hr_documents.expiry_date') }}</th>
                                                            <th style="text-align: center;">{{ __('hr_documents.actions') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($allDocuments as $index => $document)
                                                        <tr class="{{ $index >= 5 ? 'hidden-row' : '' }}" style="{{ $index >= 5 ? 'display: none;' : '' }}">
                                                            <td data-label="{{ __('hr_documents.document_title') }}">
                                                                <div class="doc-info">
                                                                    <i class="fa-solid fa-file-lines text-gray-400 text-lg"></i>
                                                                    <div>
                                                                        <div class="doc-title" title="{{ $document['title'] }}">{{ $document['title'] }}</div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td data-label="{{ __('hr_documents.document_type') }}">
                                                                <span class="doc-type">
                                                                    {{ __('hr_documents.' . $document['document_type']) ?? $document['document_type'] }}
                                                                </span>
                                                            </td>
                                                            <td data-label="{{ __('hr_documents.status') }}">
                                                                @if($document['is_expired'])
                                                                    <span class="badge badge-expired"><i class="fa-solid fa-circle-exclamation"></i> {{ __('hr_documents.expired') }}</span>
                                                                @elseif($document['is_expiring_soon'])
                                                                    <span class="badge badge-expiring"><i class="fa-solid fa-triangle-exclamation"></i> {{ __('hr_documents.expiring_soon') }}</span>
                                                                @elseif($document['status'] === 'pending')
                                                                    <span class="badge badge-pending"><i class="fa-solid fa-clock"></i> {{ __('hr_documents.pending') }}</span>
                                                                @elseif($document['status'] === 'approved')
                                                                    <span class="badge badge-approved"><i class="fa-solid fa-check"></i> {{ __('hr_documents.approved') }}</span>
                                                                @elseif($document['status'] === 'rejected')
                                                                    <span class="badge badge-rejected"><i class="fa-solid fa-xmark"></i> {{ __('hr_documents.rejected') }}</span>
                                                                @endif
                                                            </td>
                                                            <td data-label="{{ __('hr_documents.uploaded_on') }}">
                                                                <span class="date-text">{{ $document['created_at']->format('Y/m/d') }}</span>
                                                            </td>
                                                            <td data-label="{{ __('hr_documents.expiry_date') }}">
                                                                @if($document['expiry_date'])
                                                                    <span class="date-text {{ $document['is_expired'] ? 'text-red-600' : ($document['is_expiring_soon'] ? 'text-amber-600' : '') }}">
                                                                        {{ $document['expiry_date']->format('Y/m/d') }}
                                                                    </span>
                                                                @else
                                                                    <span class="text-gray-300">-</span>
                                                                @endif
                                                            </td>
                                                            <td data-label="{{ __('hr_documents.actions') }}">
                                                                <div class="row-actions">
                                                                    <div class="actions-group">
                                                                        <!-- Delete Button -->
                                                                        <button onclick="deleteDocument({{ $document['id'] }}, '{{ $document['type'] }}')" class="action-btn delete" title="{{ __('hr_documents.delete') }}">
                                                                            <i class="fa-solid fa-trash-can"></i>
                                                                        </button>
                                                                        <!-- Edit Button -->
                                                                        <button onclick="openEditModal({{ $document['id'] }}, '{{ $document['type'] }}')" class="action-btn edit" title="{{ __('hr_documents.edit') }}">
                                                                            <i class="fa-solid fa-pen"></i>
                                                                        </button>
                                                                        <!-- Logs Button -->
                                                                        <button onclick="openLogsModal({{ $document['id'] }}, '{{ $document['type'] }}')" class="action-btn logs" title="{{ __('hr_documents.logs') }}">
                                                                            <i class="fa-solid fa-history"></i>
                                                                        </button>
                                                                        
                                                                        <!-- AI Analysis (Only CVs/Others) -->
                                                                        @if(in_array($document['document_type'], ['cv', 'other']) || $document['type'] === 'employee_document')
                                                                        <button onclick="analyzeEmployeeDocument({{ $document['id'] }}, '{{ addslashes($employee->name) }}', '{{ $document['type'] }}')" class="action-btn ai" title="AI">
                                                                            <i class="fa-solid fa-robot"></i>
                                                                        </button>
                                                                        @endif
                                                                        
                                                                        @if($document['status'] === 'pending')
                                                                            <!-- Approve/Reject for pending documents -->
                                                                            <button onclick="approveDocument({{ $document['id'] }}, '{{ $document['type'] }}')" class="action-btn approve" title="{{ __('hr_documents.approve') }}">
                                                                                <i class="fa-solid fa-check"></i>
                                                                            </button>
                                                                            <button onclick="rejectDocument({{ $document['id'] }}, '{{ $document['type'] }}')" class="action-btn reject" title="{{ __('hr_documents.reject') }}">
                                                                                <i class="fa-solid fa-times"></i>
                                                                            </button>
                                                                        @endif
                                                                        
                                                                        <a href="{{ $document['type'] === 'employee_document' ? route('hr.documents.download', $document['id']) : route('documents.download', $document['id']) }}" class="action-btn download" title="{{ __('hr_documents.download') }}">
                                                                            <i class="fa-solid fa-download"></i>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                                @if($totalDocs > 5)
                                                    <button onclick="toggleRows({{ $employee->id }}, {{ $totalDocs - 5 }})" id="toggle-btn-{{ $employee->id }}" class="btn-show-more" style="margin-top: 0.75rem;">
                                                        <i class="fa-solid fa-chevron-down"></i> <span class="btn-text">{{ __('hr_documents.show_more') }} ({{ $totalDocs - 5 }})</span>
                                                    </button>
                                                @endif
                                            </div>
                                        @else
                                            <div class="empty-mini" style="background: white; border: 1px dashed var(--c-border); border-radius: 12px;">
                                                <div class="empty-mini-icon"><i class="fa-regular fa-folder-open"></i></div>
                                                <div class="empty-mini-title">{{ __('hr_documents.no_employee_documents') }}</div>
                                                <button onclick="openUploadModalForEmployee({{ $employee->id }})" class="btn-upload" style="margin-top:0.75rem; padding: 0.4rem 1rem; font-size:0.8rem;">
                                                    <i class="fa-solid fa-plus"></i> {{ __('hr_documents.upload_now') }}
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination Bar -->
        <div class="pagination-bar">
            <div class="page-info">
                {{ __('hr_documents.showing') }} <b>{{ $employees->firstItem() ?? 0 }}</b> {{ __('hr_documents.to') }} <b>{{ $employees->lastItem() ?? 0 }}</b> {{ __('hr_documents.of') }} <b>{{ $employees->total() }}</b>
            </div>

            <div class="page-controls">
                @if($employees->onFirstPage())
                    <button class="page-btn" disabled><i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}"></i></button>
                @else
                    <a href="{{ $employees->previousPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}"></i></a>
                @endif

                @php
                    $currentPage = $employees->currentPage();
                    $lastPage = $employees->lastPage();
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
                        <a href="{{ $employees->url($page) }}" class="page-btn">{{ $page }}</a>
                    @endif
                @endforeach

                @if($employees->hasMorePages())
                    <a href="{{ $employees->nextPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}"></i></a>
                @else
                    <button class="page-btn" disabled><i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}"></i></button>
                @endif
            </div>

            <div style="display:flex; align-items:center; gap:0.5rem;">
                <span style="font-size:0.8rem; font-weight:600; color:var(--c-text-muted);">{{ __('hr_documents.show') }}</span>
                <select onchange="changePerPage(this.value)" style="padding: 0.3rem; border-radius:6px; border:1px solid var(--c-border); outline:none; font-family:inherit; font-size:0.8rem;">
                    <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                    <option value="20" {{ request('per_page', 20) == 20 ? 'selected' : '' }}>20</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                </select>
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-icon"><i class="fa-solid fa-users-slash"></i></div>
            <h3 class="empty-title">{{ __('hr_documents.no_employees') }}</h3>
            <p class="empty-desc">
                @if(request('search') || request('has_documents'))
                    {{ __('hr_documents.no_employees_match') }}
                @else
                    {{ __('hr_documents.no_employees_registered') }}
                @endif
            </p>
            <div>
                @if(request('search') || request('has_documents'))
                    <a href="{{ route('hr.documents.index', ['view' => 'grouped']) }}" class="btn-reset" style="margin-inline-end: 0.5rem;">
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
                    <div class="form-group" id="employeeSelectDiv">
                        <label class="form-label">{{ __('hr_documents.employee') }} <span style="color:red">*</span></label>
                        <select name="employee_id" id="employeeSelect" class="form-input">
                            <option value="">{{ __('hr_documents.select_employee') }}</option>
                            @foreach(\App\Models\User::where('company_id', auth()->user()->company_id)->orderBy('name')->get() as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <input type="hidden" name="employee_id_hidden" id="uploadEmployeeId">

                    <div class="form-group">
                        <label class="form-label">{{ __('hr_documents.document_title') }} ({{ __('profile.english') }}) <span style="color:red">*</span></label>
                        <input type="text" name="title[en]" required placeholder="{{ __('hr_documents.document_title_placeholder') }} (EN)" class="form-input">
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ __('hr_documents.document_title') }} ({{ __('profile.arabic') }}) <span style="color:red">*</span></label>
                        <input type="text" name="title[ar]" required placeholder="{{ __('hr_documents.document_title_placeholder') }} (AR)" class="form-input">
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
                <h3><i class="fa-solid fa-pen"></i> {{ __('hr_documents.edit') }}</h3>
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
                    <button type="submit" class="btn-submit" style="background:#3b82f6;"><i class="fa-solid fa-save"></i> {{ __('hr_documents.edit') }}</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Logs Modal -->
    <div id="logsModal" class="modal-overlay">
        <div class="modal-card">
            <div class="modal-head">
                <h3><i class="fa-solid fa-list-ul"></i> {{ __('hr_documents.logs') }}</h3>
                <button type="button" class="btn-close" onclick="closeLogsModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="modal-body" style="background: var(--c-bg);">
                <div id="logsContainer" style="display: flex; flex-direction: column; gap: 1rem;">
                    <div style="text-align: center; padding: 2rem; color: var(--c-text-muted);">
                        <i class="fa-solid fa-spinner fa-spin text-2xl mb-2"></i>
                        <p>{{ __('hr_documents.loading') ?? 'جاري تحميل السجل...' }}</p>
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
        reject_reason_required: '{{ __("hr_documents.reject_reason_required") }}',
        reject_document: '{{ __("hr_documents.reject_document") }}',
        analyze_prompt: '{{ __("hr_documents.analyze_prompt") }}',
        analyze_sending: '{{ __("hr_documents.analyze_sending") }}',
        analyze_failed: '{{ __("hr_documents.analyze_failed") }}'
    };

    let selectedEmployeeIdForUpload = null;

    function changePerPage(val) {
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', val);
        url.searchParams.set('page', 1);
        window.location.href = url.toString();
    }

    // Dynamic Buttery-Smooth Accordion Expansion & Collapse using scrollHeight
    function toggleEmployeeDetails(employeeId) {
        const detailRow = document.getElementById(`detail-row-${employeeId}`);
        const masterRow = document.getElementById(`emp-row-${employeeId}`);
        const expandBtn = document.getElementById(`expand-btn-${employeeId}`);
        const icon = expandBtn.querySelector('i');
        const detailContainer = detailRow.querySelector('.detail-container');
        
        if (detailRow.style.display === 'none') {
            detailRow.style.display = '';
            
            // Allow display change to propagate, then trigger animation on next frame
            requestAnimationFrame(() => {
                masterRow.classList.add('expanded');
                detailRow.classList.add('expanded');
                expandBtn.classList.add('active');
                icon.classList.replace('fa-chevron-down', 'fa-chevron-up');
                
                // Transition max-height to the exact scrollHeight of the inner container
                detailContainer.style.maxHeight = detailContainer.scrollHeight + 'px';
            });
        } else {
            masterRow.classList.remove('expanded');
            detailRow.classList.remove('expanded');
            expandBtn.classList.remove('active');
            icon.classList.replace('fa-chevron-up', 'fa-chevron-down');
            
            // Transition back to 0px
            detailContainer.style.maxHeight = '0px';
            
            // Clean up display state once transition has completed
            const onTransitionEnd = (e) => {
                if (e.propertyName === 'max-height') {
                    detailRow.style.display = 'none';
                    detailContainer.removeEventListener('transitionend', onTransitionEnd);
                }
            };
            detailContainer.addEventListener('transitionend', onTransitionEnd);
        }
    }

    // Toggle hidden rows when click "Show More / Less"
    function toggleRows(employeeId, count) {
        const table = document.getElementById(`table-${employeeId}`);
        const btn = document.getElementById(`toggle-btn-${employeeId}`);
        const rows = table.querySelectorAll('.hidden-row');
        const icon = btn.querySelector('i');
        const textSpan = btn.querySelector('.btn-text');
        const detailRow = document.getElementById(`detail-row-${employeeId}`);
        const detailContainer = detailRow.querySelector('.detail-container');

        if (rows[0] && rows[0].style.display === 'none') {
            rows.forEach(r => r.style.display = '');
            icon.classList.replace('fa-chevron-down', 'fa-chevron-up');
            textSpan.textContent = '{{ __("hr_documents.show_less") }}';
            
            // Re-calculate details row max-height to fit new content seamlessly
            detailContainer.style.maxHeight = detailContainer.scrollHeight + 'px';
        } else {
            rows.forEach(r => r.style.display = 'none');
            icon.classList.replace('fa-chevron-up', 'fa-chevron-down');
            textSpan.textContent = `{{ __("hr_documents.show_more") }} (${count})`;
            
            // Shrink details row max-height back to match truncated content
            detailContainer.style.maxHeight = detailContainer.scrollHeight + 'px';
        }
    }

    function showToast(message, type = 'success') {
        const existing = document.querySelector('.toast-notification');
        if(existing) existing.remove();

        const toast = document.createElement('div');
        toast.className = 'toast-notification';
        
        let bgColor = '#10b981';
        let icon = 'fa-check-circle';
        if(type === 'error') { bgColor = '#ef4444'; icon = 'fa-circle-xmark'; }
        if(type === 'info') { bgColor = '#3b82f6'; icon = 'fa-circle-info'; }

        toast.style.cssText = `
            position: fixed; top: 20px; right: 20px; z-index: 9999;
            background: ${bgColor}; color: white; padding: 1rem 1.5rem;
            border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            display: flex; align-items: center; gap: 0.75rem; font-family: 'Tajawal', sans-serif;
            font-weight: 700; font-size: 0.9rem; transform: translateX(120%);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        `;

        toast.innerHTML = `<i class="fa-solid ${icon} text-lg"></i> <span>${message}</span>`;
        document.body.appendChild(toast);
        
        setTimeout(() => { toast.style.transform = 'translateX(0)'; }, 50);
        setTimeout(() => {
            toast.style.transform = 'translateX(120%)';
            setTimeout(() => toast.remove(), 400);
        }, 4000);
    }

    // Confirmation Popups
    function showConfirmPopup(title, message, confirmText, cancelText, onConfirm) {
        const overlay = document.createElement('div');
        overlay.style.cssText = 'position:fixed; inset:0; background:rgba(15,23,42,0.4); backdrop-filter:blur(3px); z-index:9999; display:flex; align-items:center; justify-content:center; opacity:0; transition:0.2s; font-family:"Tajawal",sans-serif;';
        
        const card = document.createElement('div');
        card.style.cssText = 'background:white; border-radius:20px; width:100%; max-width:400px; padding:2rem; text-align:center; transform:scale(0.9); transition:0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);';
        
        card.innerHTML = `
            <div style="width:48px; height:48px; border-radius:50%; background:#d1fae5; color:#10b981; display:flex; align-items:center; justify-content:center; font-size:1.5rem; margin:0 auto 1rem;"><i class="fa-solid fa-circle-check"></i></div>
            <h3 style="margin:0 0 0.5rem; font-size:1.2rem; font-weight:800; color:var(--c-text-main);">${title}</h3>
            <p style="margin:0 0 1.5rem; font-size:0.9rem; color:var(--c-text-muted); line-height:1.5;">${message}</p>
            <div style="display:flex; gap:0.5rem;">
                <button class="btn-cancel" style="flex:1; background:var(--c-bg); border:1px solid var(--c-border); padding:0.75rem; border-radius:10px; font-weight:700; color:var(--c-text-main); cursor:pointer;">${cancelText}</button>
                <button class="btn-confirm" style="flex:1; background:var(--c-primary); border:none; padding:0.75rem; border-radius:10px; font-weight:700; color:white; cursor:pointer;">${confirmText}</button>
            </div>
        `;
        
        overlay.appendChild(card);
        document.body.appendChild(overlay);
        
        setTimeout(() => { overlay.style.opacity = '1'; card.style.transform = 'scale(1)'; }, 10);
        
        overlay.querySelector('.btn-cancel').addEventListener('click', () => { overlay.style.opacity = '0'; setTimeout(()=>overlay.remove(), 200); });
        overlay.querySelector('.btn-confirm').addEventListener('click', () => { overlay.style.opacity = '0'; setTimeout(()=>overlay.remove(), 200); onConfirm(); });
    }

    // Upload Logic
    const uploadModal = document.getElementById('uploadModal');
    function openUploadModal() {
        selectedEmployeeIdForUpload = null;
        document.getElementById('uploadEmployeeId').value = '';
        document.getElementById('employeeSelectDiv').style.display = 'block';
        document.getElementById('employeeSelect').required = true;
        uploadModal.classList.add('active');
    }
    function openUploadModalForEmployee(empId) {
        selectedEmployeeIdForUpload = empId;
        document.getElementById('uploadEmployeeId').value = empId;
        document.getElementById('employeeSelectDiv').style.display = 'none';
        document.getElementById('employeeSelect').required = false;
        uploadModal.classList.add('active');
    }
    function closeUploadModal() {
        uploadModal.classList.remove('active');
        document.getElementById('uploadForm').reset();
    }
    uploadModal.addEventListener('click', function(e) { if (e.target === this) closeUploadModal(); });

    document.getElementById('uploadForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        if(selectedEmployeeIdForUpload) formData.set('employee_id', selectedEmployeeIdForUpload);
        
        const submitBtn = this.querySelector('button[type="submit"]');
        const origText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> ${translations.uploading}`;
        
        try {
            const response = await fetch('{{ route("hr.documents.store") }}', {
                method: 'POST', body: formData, headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (data.success) {
                showToast(data.message || '{{ __("hr_documents.document_uploaded") }}', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast(data.message || translations.upload_error, 'error');
                submitBtn.disabled = false; submitBtn.innerHTML = origText;
            }
        } catch (error) { showToast(translations.upload_error, 'error'); submitBtn.disabled = false; submitBtn.innerHTML = origText; }
    });

    // Approve Logic
    async function approveDocument(id, type = 'employee_document') {
        showConfirmPopup(translations.confirm_approve_title, translations.confirm_approve_message, translations.approve_document, translations.cancel, async () => {
            try {
                const url = type === 'employee_document' ? `/dashboard/hr/documents/${id}/approve` : `/dashboard/hr/regular-documents/${id}/approve`;
                const response = await fetch(url, {
                    method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
                });
                const data = await response.json();
                if (data.success) { showToast(data.message || '{{ __("hr_documents.document_approved") }}', 'success'); setTimeout(() => location.reload(), 1500); }
                else showToast(data.message || translations.error_occurred, 'error');
            } catch (error) { showToast(translations.error_occurred, 'error'); }
        });
    }

    // Reject Logic
    function rejectDocument(id, type = 'employee_document') {
        const overlay = document.createElement('div');
        overlay.style.cssText = 'position:fixed; inset:0; background:rgba(15,23,42,0.4); backdrop-filter:blur(3px); z-index:9999; display:flex; align-items:center; justify-content:center; opacity:0; transition:0.2s; font-family:"Tajawal",sans-serif;';
        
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
                if (data.success) { showToast(data.message || '{{ __("hr_documents.document_rejected") }}', 'success'); setTimeout(() => location.reload(), 1500); }
                else showToast(data.message || translations.error_occurred, 'error');
            } catch (error) { showToast(translations.error_occurred, 'error'); }
        });
    }

    // AI Analysis
    async function analyzeEmployeeDocument(documentId, employeeName = '', type = 'employee_document') {
        const atsJobs = @json($atsJobs ?? []);
        let optionsHtml = '<option value="">' + translations.analyze_prompt + '</option>';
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
                    ${employeeName ? `الموظف: ${employeeName}<br><br>` : ''}اختر الوظيفة المناسبة للتحليل:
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
        
        setTimeout(() => { overlay.style.opacity = '1'; card.style.transform = 'scale(1)'; }, 10);
        
        overlay.querySelector('.btn-cancel').addEventListener('click', () => { overlay.style.opacity = '0'; setTimeout(()=>overlay.remove(), 200); });
        overlay.querySelector('.btn-confirm').addEventListener('click', async () => { 
            const targetPositionSelect = overlay.querySelector('#targetPositionSelect');
            const targetPositionInput = targetPositionSelect.options[targetPositionSelect.selectedIndex].text;
            if(!targetPositionSelect.value) { showToast('يرجى اختيار الوظيفة', 'error'); return; }
            
            overlay.style.opacity = '0'; setTimeout(()=>overlay.remove(), 200); 
            showToast(translations.analyze_sending, 'info');
            try {
                const url = type === 'employee_document' ? `/dashboard/hr/documents/${documentId}/analyze-resume` : `/dashboard/hr/regular-documents/${documentId}/analyze-resume`;
                const response = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }, body: JSON.stringify({ target_position: targetPositionInput.trim() }) });
                const data = await response.json();
                if (data.success) { showToast(data.message, 'success'); return; }
                showToast(data.message || translations.analyze_failed, 'error');
            } catch (error) { console.error('Analyze error:', error); showToast(translations.analyze_failed, 'error'); }
        });
    }

    // Edit Logic
    const editModal = document.getElementById('editModal');
    function openEditModal(docId, type = 'employee_document') {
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
        submitBtn.disabled = true; submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> {{ __("hr_documents.uploading") }}';
        
        try {
            const response = await fetch(updateUrl, {
                method: 'POST', body: formData, headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (data.success) {
                showToast(data.message || '{{ __("hr_documents.document_uploaded") }}', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast(data.message || translations.error_occurred, 'error');
                submitBtn.disabled = false; submitBtn.innerHTML = origText;
            }
        } catch (error) { showToast(translations.error_occurred, 'error'); submitBtn.disabled = false; submitBtn.innerHTML = origText; }
    });

    // Delete Logic
    function deleteDocument(docId, type = 'employee_document') {
        showConfirmPopup('{{ __("hr_documents.delete") }}', '{{ __("hr_documents.confirm_delete") ?? "هل أنت متأكد من حذف هذا المستند نهائياً؟ لا يمكن التراجع عن هذا الإجراء." }}', '{{ __("hr_documents.delete") }}', '{{ __("hr_documents.cancel") }}', async () => {
            try {
                const url = type === 'employee_document' ? `/dashboard/hr/documents/${docId}` : `/dashboard/hr/regular-documents/${docId}`;
                const response = await fetch(url, {
                    method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }, body: JSON.stringify({ _method: 'DELETE' })
                });
                const data = await response.json();
                if (data.success) { showToast(data.message || '{{ __("hr_documents.access_revoked_successfully") }}', 'success'); setTimeout(() => location.reload(), 1000); }
                else showToast(data.message || translations.error_occurred, 'error');
            } catch (err) { showToast(translations.error_occurred, 'error'); }
        });
    }

    // Logs Logic
    const logsModal = document.getElementById('logsModal');
    const logsContainer = document.getElementById('logsContainer');
    function openLogsModal(docId, type = 'employee_document') {
        logsModal.classList.add('active');
        logsContainer.innerHTML = `<div style="text-align:center;padding:2rem;color:var(--c-text-muted);"><i class="fa-solid fa-spinner fa-spin text-2xl mb-2"></i><p>{{ __('hr_documents.loading') ?? 'جاري تحميل السجل...' }}</p></div>`;
        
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
