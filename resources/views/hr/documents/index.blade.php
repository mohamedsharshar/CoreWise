@extends('layouts.dashboard')

@section('title', __('hr_documents.page_title'))
@section('page_title', __('hr_documents.page_title'))

@push('styles')
<style>
    /* ── Stat Cards ── */
    .stat-card {
        position: relative;
        background: #fff;
        border-radius: 0.875rem;
        padding: 1.5rem;
        border: 1px solid #e5e7eb;
        transition: all 0.25s cubic-bezier(.4,0,.2,1);
        overflow: hidden;
    }
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        inset-inline-start: 0;
        width: 4px;
        border-radius: 0 4px 4px 0;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    }
    .stat-card.blue::before   { background: linear-gradient(180deg, #3b82f6, #2563eb); }
    .stat-card.orange::before { background: linear-gradient(180deg, #f59e0b, #d97706); }
    .stat-card.green::before  { background: linear-gradient(180deg, #10b981, #059669); }
    .stat-card.red::before    { background: linear-gradient(180deg, #ef4444, #dc2626); }
    .stat-card.yellow::before { background: linear-gradient(180deg, #eab308, #ca8a04); }
    .stat-card.teal::before   { background: linear-gradient(180deg, #00838f, #006064); }

    /* ── Table ── */
    .doc-table-wrap {
        background: #fff;
        border-radius: 0.875rem;
        border: 1px solid #e5e7eb;
        overflow: hidden;
    }
    .doc-table {
        width: 100%;
        border-collapse: collapse;
    }
    .doc-table thead th {
        background: #f8fafc;
        padding: 0.75rem 1rem;
        font-size: 0.75rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
        text-align: start;
    }
    .doc-table tbody tr {
        transition: background 0.15s;
        border-bottom: 1px solid #f1f5f9;
    }
    .doc-table tbody tr:last-child { border-bottom: none; }
    .doc-table tbody tr:hover { background: #f8fafc; }
    .doc-table tbody td {
        padding: 0.875rem 1rem;
        font-size: 0.875rem;
        color: #334155;
        vertical-align: middle;
    }

    /* ── Status Badges ── */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.3rem 0.7rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .badge-pending  { background: #fff7ed; color: #c2410c; }
    .badge-approved { background: #f0fdf4; color: #15803d; }
    .badge-rejected { background: #fef2f2; color: #b91c1c; }
    .badge-expired  { background: #fef2f2; color: #b91c1c; }
    .badge-expiring { background: #fefce8; color: #a16207; }

    /* ── Pagination ── */
    .pagination-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        padding: 1rem 1.25rem;
        border-top: 1px solid #f1f5f9;
        background: #fafbfc;
        border-radius: 0 0 0.875rem 0.875rem;
    }
    .page-btn {
        min-width: 2.25rem;
        height: 2.25rem;
        padding: 0 0.5rem;
        border-radius: 0.5rem;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }
    .page-btn:hover:not(:disabled):not(.active) {
        background: #f1f5f9;
        border-color: #cbd5e1;
        color: #0f172a;
    }
    .page-btn.active {
        background: #00838f;
        color: #fff;
        border-color: #00838f;
        box-shadow: 0 2px 8px rgba(0,131,143,0.25);
    }
    .page-btn:disabled { opacity: 0.4; cursor: not-allowed; }

    /* ── Action Buttons ── */
    .act-btn {
        width: 2rem;
        height: 2rem;
        border-radius: 0.375rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        font-size: 0.75rem;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }
    .act-btn.view     { background: #eff6ff; color: #2563eb; }
    .act-btn.view:hover     { background: #2563eb; color: #fff; }
    .act-btn.download { background: #f1f5f9; color: #475569; }
    .act-btn.download:hover { background: #475569; color: #fff; }
    .act-btn.ai       { background: #f5f3ff; color: #7c3aed; }
    .act-btn.ai:hover       { background: #7c3aed; color: #fff; }
    .act-btn.approve  { background: #f0fdf4; color: #16a34a; }
    .act-btn.approve:hover  { background: #16a34a; color: #fff; }
    .act-btn.reject   { background: #fef2f2; color: #dc2626; }
    .act-btn.reject:hover   { background: #dc2626; color: #fff; }

    /* ── Toast ── */
    .toast {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        animation: slideInRight 0.3s ease-out;
        max-width: 400px;
    }
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(100px); }
        to   { opacity: 1; transform: translateX(0); }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to   { opacity: 1; }
    }
    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.9); }
        to   { opacity: 1; transform: scale(1); }
    }
    .animate-fadeIn  { animation: fadeIn  0.2s ease-out; }
    .animate-scaleIn { animation: scaleIn 0.3s ease-out; }

    /* ── Responsive Table ── */
    @media (max-width: 1024px) {
        .doc-table thead { display: none; }
        .doc-table tbody tr {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }
        .doc-table tbody td {
            padding: 0;
            border: none;
        }
        .doc-table tbody td:first-child { flex: 1 1 100%; }
        .doc-table tbody td[data-label]::before {
            content: attr(data-label) ": ";
            font-weight: 700;
            color: #64748b;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
    }
</style>
@endpush

@section('content')
    <!-- Page Header -->
    <div class="mb-8 flex items-center justify-between flex-wrap gap-4">
        <div>
            <h1 class="text-2xl font-black text-gray-900 mb-1">{{ __('hr_documents.page_title') }}</h1>
            <p class="text-gray-500 text-sm">{{ __('hr_documents.page_description') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <!-- View Toggle -->
            <div class="flex bg-gray-100 rounded-lg p-0.5">
                <a href="{{ route('hr.documents.index', ['view' => 'grouped']) }}" class="px-3.5 py-2 rounded-md font-bold text-xs transition {{ request('view') === 'grouped' ? 'bg-white text-[#00838f] shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                    <i class="fa-solid fa-users me-1"></i>
                    {{ __('hr_documents.view_by_employee') }}
                </a>
                <a href="{{ route('hr.documents.index', ['view' => 'list']) }}" class="px-3.5 py-2 rounded-md font-bold text-xs transition {{ request('view', 'list') === 'list' ? 'bg-white text-[#00838f] shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                    <i class="fa-solid fa-table-list me-1"></i>
                    {{ __('hr_documents.view_list') }}
                </a>
            </div>
            <button onclick="openUploadModal()" class="bg-[#00838f] hover:bg-[#006064] text-white px-5 py-2.5 rounded-lg font-bold text-sm transition flex items-center gap-2 shadow-sm shadow-[#00838f]/20">
                <i class="fa-solid fa-plus text-xs"></i>
                {{ __('hr_documents.upload_document') }}
            </button>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
        <div class="stat-card blue">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-file-lines text-lg"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-black text-gray-900 leading-none mb-0.5">{{ $stats['total'] }}</p>
                    <p class="text-[0.7rem] font-semibold text-gray-400 uppercase tracking-wide truncate">{{ __('hr_documents.total_documents') }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card orange">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-orange-50 text-orange-500 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-hourglass-half text-lg"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-black text-gray-900 leading-none mb-0.5">{{ $stats['pending'] }}</p>
                    <p class="text-[0.7rem] font-semibold text-gray-400 uppercase tracking-wide truncate">{{ __('hr_documents.pending_review') }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card green">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-circle-check text-lg"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-black text-gray-900 leading-none mb-0.5">{{ $stats['approved'] }}</p>
                    <p class="text-[0.7rem] font-semibold text-gray-400 uppercase tracking-wide truncate">{{ __('hr_documents.approved') }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card red">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-50 text-red-500 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-circle-xmark text-lg"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-black text-gray-900 leading-none mb-0.5">{{ $stats['rejected'] }}</p>
                    <p class="text-[0.7rem] font-semibold text-gray-400 uppercase tracking-wide truncate">{{ __('hr_documents.rejected') }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card red">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-50 text-red-500 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-calendar-xmark text-lg"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-black text-gray-900 leading-none mb-0.5">{{ $stats['expired'] }}</p>
                    <p class="text-[0.7rem] font-semibold text-gray-400 uppercase tracking-wide truncate">{{ __('hr_documents.expired') }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card yellow">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-yellow-50 text-yellow-600 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-bell text-lg"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-black text-gray-900 leading-none mb-0.5">{{ $stats['expiring_soon'] }}</p>
                    <p class="text-[0.7rem] font-semibold text-gray-400 uppercase tracking-wide truncate">{{ __('hr_documents.expiring_soon') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="doc-table-wrap p-5 mb-5">
        <form method="GET" action="{{ route('hr.documents.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <input type="hidden" name="view" value="list">

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">
                    <i class="fa-solid fa-magnifying-glass text-[#00838f] me-1"></i>{{ __('hr_documents.search') }}
                </label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('hr_documents.search_document') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f] transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">
                    <i class="fa-solid fa-user text-[#00838f] me-1"></i>{{ __('hr_documents.employee') }}
                </label>
                <select name="employee_id" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f] transition">
                    <option value="">{{ __('hr_documents.all_employees') }}</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>{{ $employee->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">
                    <i class="fa-solid fa-tag text-[#00838f] me-1"></i>{{ __('hr_documents.document_type') }}
                </label>
                <select name="document_type" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f] transition">
                    <option value="">{{ __('hr_documents.all_types') }}</option>
                    @foreach($documentTypes as $key => $label)
                        <option value="{{ $key }}" {{ request('document_type') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">
                    <i class="fa-solid fa-info-circle text-[#00838f] me-1"></i>{{ __('hr_documents.status') }}
                </label>
                <select name="status" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f] transition">
                    <option value="">{{ __('hr_documents.all_statuses') }}</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('hr_documents.pending') }}</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ __('hr_documents.approved') }}</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('hr_documents.rejected') }}</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-[#00838f] hover:bg-[#006064] text-white px-4 py-2 rounded-lg font-bold text-sm transition">
                    <i class="fa-solid fa-magnifying-glass me-1"></i>{{ __('hr_documents.search') }}
                </button>
                <a href="{{ route('hr.documents.index', ['view' => 'list']) }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-3 py-2 rounded-lg transition flex items-center" title="{{ __('hr_documents.reset_filters') }}">
                    <i class="fa-solid fa-rotate-right text-sm"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Documents Table -->
    @if($documents->count() > 0)
        <div class="doc-table-wrap">
            <table class="doc-table">
                <thead>
                    <tr>
                        <th>{{ __('hr_documents.document_title') }}</th>
                        <th>{{ __('hr_documents.employee') }}</th>
                        <th>{{ __('hr_documents.document_type') }}</th>
                        <th>{{ __('hr_documents.status') }}</th>
                        <th>{{ __('hr_documents.issue_date') }}</th>
                        <th>{{ __('hr_documents.expiry_date') }}</th>
                        <th class="text-center">{{ __('hr_documents.actions') ?? 'إجراءات' }}</th>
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
                            {{-- Document Title --}}
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-gradient-to-br from-[#00838f]/10 to-[#006064]/10 text-[#00838f] rounded-lg flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-file-lines text-sm"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-gray-900 text-sm truncate max-w-[200px]" title="{{ $title }}">{{ $title }}</p>
                                        @if($fileName)
                                            <p class="text-[0.7rem] text-gray-400 truncate max-w-[200px]">{{ $fileName }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- Employee --}}
                            <td data-label="{{ __('hr_documents.employee') }}">
                                <span class="font-semibold text-gray-700 text-sm">{{ $employeeName }}</span>
                            </td>

                            {{-- Type --}}
                            <td data-label="{{ __('hr_documents.document_type') }}">
                                <span class="text-sm text-gray-600">{{ $documentTypes[$docType] ?? $docType }}</span>
                            </td>

                            {{-- Status --}}
                            <td data-label="{{ __('hr_documents.status') }}">
                                @if($isExpired)
                                    <span class="badge badge-expired"><i class="fa-solid fa-triangle-exclamation text-[0.6rem]"></i>{{ __('hr_documents.expired') }}</span>
                                @elseif($isExpiringSoon)
                                    <span class="badge badge-expiring"><i class="fa-solid fa-bell text-[0.6rem]"></i>{{ __('hr_documents.expiring_soon') }}</span>
                                @elseif($status === 'pending')
                                    <span class="badge badge-pending"><i class="fa-solid fa-clock text-[0.6rem]"></i>{{ __('hr_documents.pending') }}</span>
                                @elseif($status === 'approved')
                                    <span class="badge badge-approved"><i class="fa-solid fa-circle-check text-[0.6rem]"></i>{{ __('hr_documents.approved') }}</span>
                                @elseif($status === 'rejected')
                                    <span class="badge badge-rejected"><i class="fa-solid fa-circle-xmark text-[0.6rem]"></i>{{ __('hr_documents.rejected') }}</span>
                                @endif
                            </td>

                            {{-- Created Date --}}
                            <td data-label="{{ __('hr_documents.issue_date') }}">
                                <span class="text-sm text-gray-500">{{ $createdAt->format('Y/m/d') }}</span>
                            </td>

                            {{-- Expiry --}}
                            <td data-label="{{ __('hr_documents.expiry_date') }}">
                                @if($expiryDate)
                                    <span class="text-sm {{ $isExpired ? 'text-red-600 font-bold' : ($isExpiringSoon ? 'text-yellow-600 font-bold' : 'text-gray-500') }}">
                                        {{ $expiryDate->format('Y/m/d') }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-300">—</span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="flex items-center justify-center gap-1">
                                    @if($docSourceType === 'employee_document')
                                        <button onclick="analyzeEmployeeDocument({{ $docId }}, '{{ addslashes($employeeName) }}')" class="act-btn ai" title="تحليل AI">
                                            <i class="fa-solid fa-robot"></i>
                                        </button>
                                        <a href="{{ route('hr.documents.download', $docId) }}" class="act-btn download" title="{{ __('hr_documents.download') }}">
                                            <i class="fa-solid fa-download"></i>
                                        </a>
                                        @if($status === 'pending')
                                            <button onclick="approveDocument({{ $docId }})" class="act-btn approve" title="{{ __('hr_documents.approve') }}">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                            <button onclick="rejectDocument({{ $docId }})" class="act-btn reject" title="{{ __('hr_documents.reject') }}">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        @endif
                                    @else
                                        <a href="{{ route('documents.download', $docId) }}" class="act-btn download" title="{{ __('hr_documents.download') }}">
                                            <i class="fa-solid fa-download"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination-wrap">
                <p class="text-xs text-gray-500 font-medium">
                    {{ __('hr_documents.showing') }}
                    <span class="font-bold text-gray-800">{{ $documents->firstItem() ?? 0 }}</span>
                    {{ __('hr_documents.to') }}
                    <span class="font-bold text-gray-800">{{ $documents->lastItem() ?? 0 }}</span>
                    {{ __('hr_documents.of') }}
                    <span class="font-bold text-gray-800">{{ $documents->total() }}</span>
                    {{ __('hr_documents.documents') }}
                </p>

                <div class="flex items-center gap-1">
                    {{-- Previous --}}
                    @if($documents->onFirstPage())
                        <button class="page-btn" disabled><i class="fa-solid fa-chevron-right text-[0.65rem]"></i></button>
                    @else
                        <a href="{{ $documents->previousPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-right text-[0.65rem]"></i></a>
                    @endif

                    {{-- Page Numbers --}}
                    @php
                        $currentPage = $documents->currentPage();
                        $lastPage = $documents->lastPage();
                        $pages = [];
                        if ($lastPage <= 7) {
                            $pages = range(1, $lastPage);
                        } else {
                            $pages = [1];
                            if ($currentPage > 3) $pages[] = '...';
                            for ($i = max(2, $currentPage - 1); $i <= min($lastPage - 1, $currentPage + 1); $i++) {
                                $pages[] = $i;
                            }
                            if ($currentPage < $lastPage - 2) $pages[] = '...';
                            $pages[] = $lastPage;
                        }
                    @endphp

                    @foreach($pages as $page)
                        @if($page === '...')
                            <span class="px-1 text-xs text-gray-400">…</span>
                        @elseif($page == $currentPage)
                            <span class="page-btn active">{{ $page }}</span>
                        @else
                            <a href="{{ $documents->url($page) }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if($documents->hasMorePages())
                        <a href="{{ $documents->nextPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-left text-[0.65rem]"></i></a>
                    @else
                        <button class="page-btn" disabled><i class="fa-solid fa-chevron-left text-[0.65rem]"></i></button>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    <label class="text-xs text-gray-500 font-semibold">{{ __('hr_documents.show') }}</label>
                    <select onchange="changePerPage(this.value)" class="px-2 py-1 border border-gray-200 rounded-md text-xs font-bold focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f]">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="20" {{ request('per_page', 20) == 20 ? 'selected' : '' }}>20</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
            </div>
        </div>
    @else
        <div class="doc-table-wrap border-dashed p-12 text-center">
            <div class="max-w-sm mx-auto">
                <div class="w-20 h-20 bg-gradient-to-br from-[#00838f]/5 to-[#00838f]/15 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <i class="fa-solid fa-folder-open text-4xl text-[#00838f]/30"></i>
                </div>
                <h3 class="text-lg font-black text-gray-800 mb-2">{{ __('hr_documents.no_documents') }}</h3>
                <p class="text-gray-500 text-sm mb-6 leading-relaxed">
                    @if(request('search') || request('employee_id') || request('document_type') || request('status'))
                        {{ __('hr_documents.no_documents_match') }}
                    @else
                        {{ __('hr_documents.no_documents_yet') }}
                    @endif
                </p>
                <div class="flex items-center justify-center gap-2">
                    @if(request('search') || request('employee_id') || request('document_type') || request('status'))
                        <a href="{{ route('hr.documents.index', ['view' => 'list']) }}" class="bg-[#00838f] hover:bg-[#006064] text-white px-5 py-2.5 rounded-lg font-bold text-sm transition">
                            <i class="fa-solid fa-rotate-right me-1"></i>{{ __('hr_documents.reset_filters') }}
                        </a>
                    @endif
                    <button onclick="openUploadModal()" class="bg-white hover:bg-gray-50 text-[#00838f] border border-[#00838f] px-5 py-2.5 rounded-lg font-bold text-sm transition">
                        <i class="fa-solid fa-plus me-1"></i>{{ __('hr_documents.upload_now') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Upload Modal -->
    <div id="uploadModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto animate-scaleIn">
            <div class="bg-gradient-to-r from-[#00838f] to-[#006064] px-6 py-4 flex items-center justify-between rounded-t-2xl">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    {{ __('hr_documents.upload_new_document') }}
                </h3>
                <button onclick="closeUploadModal()" class="text-white/70 hover:text-white transition w-8 h-8 rounded-lg hover:bg-white/10 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form id="uploadForm" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">{{ __('hr_documents.employee') }} <span class="text-red-500">*</span></label>
                    <select name="employee_id" required class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f]">
                        <option value="">{{ __('hr_documents.select_employee') }}</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}">{{ $employee->name }} ({{ $employee->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">{{ __('hr_documents.document_title') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="title" required class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f]" placeholder="{{ __('hr_documents.document_title_placeholder') }}">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">{{ __('hr_documents.document_type') }} <span class="text-red-500">*</span></label>
                    <select name="document_type" required class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f]">
                        <option value="">{{ __('hr_documents.select_type') }}</option>
                        @foreach($documentTypes as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">{{ __('hr_documents.description') }}</label>
                    <textarea name="description" rows="2" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f]" placeholder="{{ __('hr_documents.description_placeholder') }}"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">{{ __('hr_documents.issue_date') }}</label>
                        <input type="date" name="issue_date" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">{{ __('hr_documents.expiry_date') }}</label>
                        <input type="date" name="expiry_date" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">{{ __('hr_documents.file') }} <span class="text-red-500">*</span> <span class="text-gray-400 normal-case">({{ __('hr_documents.max_file_size') }})</span></label>
                    <input type="file" name="file" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f]">
                    <p class="text-[0.7rem] text-gray-400 mt-1">{{ __('hr_documents.supported_formats') }}</p>
                </div>

                <div class="flex gap-2 pt-3 border-t border-gray-100">
                    <button type="submit" class="flex-1 bg-[#00838f] hover:bg-[#006064] text-white px-5 py-2.5 rounded-lg font-bold text-sm transition">
                        <i class="fa-solid fa-upload me-1"></i>{{ __('hr_documents.upload_document') }}
                    </button>
                    <button type="button" onclick="closeUploadModal()" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg font-bold text-sm transition">
                        {{ __('hr_documents.cancel') }}
                    </button>
                </div>
            </form>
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

function showToast(message, type = 'success') {
    const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500';
    const icon = type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-times-circle' : 'fa-info-circle';
    const toast = document.createElement('div');
    toast.className = `toast ${bgColor} text-white px-4 py-3 rounded-lg shadow-2xl flex items-center gap-2`;
    toast.innerHTML = `<i class="fa-solid ${icon} text-lg"></i><span class="font-bold text-sm">${message}</span>`;
    document.body.appendChild(toast);
    setTimeout(() => { toast.style.animation = 'slideInRight 0.3s ease-out reverse'; setTimeout(() => toast.remove(), 300); }, 3000);
}

function openUploadModal() { document.getElementById('uploadModal').style.display = 'flex'; }
function closeUploadModal() { document.getElementById('uploadModal').style.display = 'none'; document.getElementById('uploadForm').reset(); }

// Close modal on backdrop click
document.getElementById('uploadModal')?.addEventListener('click', function(e) { if (e.target === this) closeUploadModal(); });

document.getElementById('uploadForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i>' + translations.uploading;
    try {
        const response = await fetch('{{ route("hr.documents.store") }}', { method: 'POST', body: formData, headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } });
        const data = await response.json();
        if (data.success) { showToast(data.message, 'success'); setTimeout(() => { closeUploadModal(); location.reload(); }, 1500); }
        else { showToast(data.message || translations.upload_error, 'error'); submitBtn.disabled = false; submitBtn.innerHTML = originalText; }
    } catch (error) { console.error('Upload error:', error); showToast(translations.upload_error, 'error'); submitBtn.disabled = false; submitBtn.innerHTML = originalText; }
});

async function approveDocument(documentId) {
    showConfirmPopup(translations.confirm_approve_title, translations.confirm_approve_message, translations.approve_document, translations.cancel, async () => {
        try {
            const response = await fetch(`/dashboard/hr/documents/${documentId}/approve`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } });
            const data = await response.json();
            if (data.success) { showToast(data.message, 'success'); setTimeout(() => location.reload(), 1500); }
            else { showToast(data.message || translations.error_occurred, 'error'); }
        } catch (error) { console.error('Approve error:', error); showToast(translations.approve_error, 'error'); }
    });
}

async function rejectDocument(documentId) { showRejectPopup(documentId); }

async function analyzeEmployeeDocument(documentId, employeeName = '') {
    const targetPositionInput = prompt(`${translations.analyze_prompt}${employeeName ? `\nالموظف: ${employeeName}` : ''}`, '');
    if (targetPositionInput === null) return;
    showToast(translations.analyze_sending, 'info');
    try {
        const response = await fetch(`/dashboard/hr/documents/${documentId}/analyze-resume`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }, body: JSON.stringify({ target_position: targetPositionInput.trim() || null }) });
        const data = await response.json();
        if (data.success) { showToast(data.message, 'success'); return; }
        showToast(data.message || translations.analyze_failed, 'error');
    } catch (error) { console.error('Analyze error:', error); showToast(translations.analyze_failed, 'error'); }
}

function showConfirmPopup(title, message, confirmText, cancelText, onConfirm) {
    const popup = document.createElement('div');
    popup.className = 'fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-[9999] animate-fadeIn';
    popup.innerHTML = `
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 animate-scaleIn">
            <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 px-6 py-4 rounded-t-2xl">
                <h3 class="text-lg font-bold text-white flex items-center gap-2"><i class="fa-solid fa-circle-check"></i>${title}</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-600 mb-6">${message}</p>
                <div class="flex gap-2">
                    <button onclick="this.closest('.fixed').remove()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-600 px-5 py-2.5 rounded-xl font-bold text-sm transition">${cancelText}</button>
                    <button id="confirmBtn" class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm transition">${confirmText}</button>
                </div>
            </div>
        </div>`;
    document.body.appendChild(popup);
    popup.querySelector('#confirmBtn').addEventListener('click', () => { popup.remove(); onConfirm(); });
}

function showRejectPopup(documentId) {
    const popup = document.createElement('div');
    popup.className = 'fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-[9999] animate-fadeIn';
    popup.innerHTML = `
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 animate-scaleIn">
            <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4 rounded-t-2xl">
                <h3 class="text-lg font-bold text-white flex items-center gap-2"><i class="fa-solid fa-circle-xmark"></i>${translations.reject_document_title}</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-600 mb-3">${translations.reject_reason_prompt}</p>
                <textarea id="rejectReason" rows="3" class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition" placeholder="${translations.reject_reason_placeholder}"></textarea>
                <div class="flex gap-2 mt-4">
                    <button onclick="this.closest('.fixed').remove()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-600 px-5 py-2.5 rounded-xl font-bold text-sm transition">${translations.cancel}</button>
                    <button id="rejectBtn" class="flex-1 bg-red-500 hover:bg-red-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm transition">${translations.reject_document}</button>
                </div>
            </div>
        </div>`;
    document.body.appendChild(popup);
    popup.querySelector('#rejectBtn').addEventListener('click', async () => {
        const reason = popup.querySelector('#rejectReason').value.trim();
        if (!reason) { showToast(translations.reject_reason_required, 'error'); return; }
        popup.remove();
        try {
            const response = await fetch(`/dashboard/hr/documents/${documentId}/reject`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }, body: JSON.stringify({ reason: reason }) });
            const data = await response.json();
            if (data.success) { showToast(data.message, 'success'); setTimeout(() => location.reload(), 1500); }
            else { showToast(data.message || translations.error_occurred, 'error'); }
        } catch (error) { console.error('Reject error:', error); showToast(translations.reject_error, 'error'); }
    });
}
</script>
@endpush
