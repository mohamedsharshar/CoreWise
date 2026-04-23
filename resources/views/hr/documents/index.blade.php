@extends('layouts.dashboard')

@section('title', __('hr_documents.page_title'))
@section('page_title', __('hr_documents.page_title'))

@push('styles')
<style>
    .stat-card {
        background: white;
        border-radius: 1rem;
        padding: 1.25rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        transition: all 0.3s;
        border: 1px solid #f3f4f6;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        border-color: #00838f;
    }
    .document-card {
        background: white;
        border-radius: 0.75rem;
        padding: 1.25rem;
        border: 2px solid #e5e7eb;
        transition: all 0.3s;
        animation: fadeInUp 0.5s ease-out;
    }
    .document-card:hover {
        border-color: #00838f;
        box-shadow: 0 4px 12px rgba(0,131,143,0.1);
        transform: translateY(-2px);
    }
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .toast {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        animation: slideInRight 0.3s ease-out;
        max-width: 400px;
    }
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translate(-50%, -20px);
        }
        to {
            opacity: 1;
            transform: translate(-50%, 0);
        }
    }
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    .animate-fadeIn {
        animation: fadeIn 0.2s ease-out;
    }
    .animate-scaleIn {
        animation: scaleIn 0.3s ease-out;
    }
</style>
@endpush

@section('content')
    <!-- Page Header -->
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-800 mb-2">{{ __('hr_documents.page_title') }}</h1>
            <p class="text-gray-600">{{ __('hr_documents.page_description') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <!-- View Toggle -->
            <div class="flex bg-gray-100 rounded-lg p-1">
                <a href="{{ route('hr.documents.index', ['view' => 'grouped']) }}" class="px-4 py-2 rounded-md font-bold text-sm transition {{ request('view') === 'grouped' ? 'bg-white text-[#00838f] shadow-sm' : 'text-gray-600 hover:text-gray-800' }}">
                    <i class="fa-solid fa-users mr-1"></i>
                    {{ __('hr_documents.view_by_employee') }}
                </a>
                <a href="{{ route('hr.documents.index', ['view' => 'list']) }}" class="px-4 py-2 rounded-md font-bold text-sm transition {{ request('view', 'list') === 'list' ? 'bg-white text-[#00838f] shadow-sm' : 'text-gray-600 hover:text-gray-800' }}">
                    <i class="fa-solid fa-list mr-1"></i>
                    {{ __('hr_documents.view_list') }}
                </a>
            </div>
            <button onclick="openUploadModal()" class="bg-[#00838f] hover:bg-[#006064] text-white px-6 py-3 rounded-xl font-bold transition flex items-center gap-2">
                <i class="fa-solid fa-upload"></i>
                {{ __('hr_documents.upload_document') }}
            </button>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-file-alt text-xl"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-2xl font-black text-gray-800">{{ $stats['total'] }}</h3>
                    <p class="text-xs text-gray-600 truncate">{{ __('hr_documents.total_documents') }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-clock text-xl"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-2xl font-black text-gray-800">{{ $stats['pending'] }}</h3>
                    <p class="text-xs text-gray-600 truncate">{{ __('hr_documents.pending_review') }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-check-circle text-xl"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-2xl font-black text-gray-800">{{ $stats['approved'] }}</h3>
                    <p class="text-xs text-gray-600 truncate">{{ __('hr_documents.approved') }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-red-100 text-red-600 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-times-circle text-xl"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-2xl font-black text-gray-800">{{ $stats['rejected'] }}</h3>
                    <p class="text-xs text-gray-600 truncate">{{ __('hr_documents.rejected') }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-red-100 text-red-600 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-exclamation-triangle text-xl"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-2xl font-black text-gray-800">{{ $stats['expired'] }}</h3>
                    <p class="text-xs text-gray-600 truncate">{{ __('hr_documents.expired') }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-yellow-100 text-yellow-600 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-bell text-xl"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-2xl font-black text-gray-800">{{ $stats['expiring_soon'] }}</h3>
                    <p class="text-xs text-gray-600 truncate">{{ __('hr_documents.expiring_soon') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <form method="GET" action="{{ route('hr.documents.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="hidden" name="view" value="list">

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa-solid fa-search text-[#00838f] mr-1"></i>
                    {{ __('hr_documents.search') }}
                </label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('hr_documents.search_document') }}" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa-solid fa-user text-[#00838f] mr-1"></i>
                    {{ __('hr_documents.employee') }}
                </label>
                <select name="employee_id" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition">
                    <option value="">{{ __('hr_documents.all_employees') }}</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                            {{ $employee->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa-solid fa-tag text-[#00838f] mr-1"></i>
                    {{ __('hr_documents.document_type') }}
                </label>
                <select name="document_type" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition">
                    <option value="">{{ __('hr_documents.all_types') }}</option>
                    @foreach($documentTypes as $key => $label)
                        <option value="{{ $key }}" {{ request('document_type') == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa-solid fa-info-circle text-[#00838f] mr-1"></i>
                    {{ __('hr_documents.status') }}
                </label>
                <select name="status" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition">
                    <option value="">{{ __('hr_documents.all_statuses') }}</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('hr_documents.pending') }}</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ __('hr_documents.approved') }}</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('hr_documents.rejected') }}</option>
                </select>
            </div>

            <div class="md:col-span-4 flex gap-2">
                <button type="submit" class="bg-[#00838f] hover:bg-[#006064] text-white px-6 py-2 rounded-lg font-bold transition">
                    <i class="fa-solid fa-search mr-2"></i>
                    {{ __('hr_documents.search') }}
                </button>
                <a href="{{ route('hr.documents.index', ['view' => 'list']) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-bold transition">
                    <i class="fa-solid fa-redo mr-2"></i>
                    {{ __('hr_documents.reset_filters') }}
                </a>
            </div>
        </form>
    </div>

    <!-- Documents List -->
    @if($documents->count() > 0)
        <div class="space-y-3">
            @foreach($documents as $document)
                <div class="document-card">
                    <div class="flex items-center gap-4 flex-wrap">
                        <!-- File Icon -->
                        <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl flex items-center justify-center shrink-0 shadow-lg">
                            <i class="fa-solid fa-file-alt text-2xl"></i>
                        </div>

                        <!-- Document Info -->
                        <div class="flex-1 min-w-0">
                            <h3 class="font-black text-gray-800 text-lg mb-1 truncate">{{ is_array($document) ? $document['title'] : $document->title }}</h3>
                            <div class="flex items-center gap-4 text-sm text-gray-600 flex-wrap">
                                <span class="flex items-center gap-1">
                                    <i class="fa-solid fa-user text-[#00838f]"></i>
                                    <span class="font-bold">{{ is_array($document) ? $document['employee']->name : $document->employee->name }}</span>
                                </span>
                                <span class="flex items-center gap-1">
                                    <i class="fa-solid fa-tag text-[#00838f]"></i>
                                    {{ $documentTypes[is_array($document) ? $document['document_type'] : $document->document_type] ?? (is_array($document) ? $document['document_type'] : $document->document_type) }}
                                </span>
                                <span class="flex items-center gap-1">
                                    <i class="fa-regular fa-calendar text-[#00838f]"></i>
                                    {{ is_array($document) ? $document['created_at']->format('Y/m/d') : $document->created_at->format('Y/m/d') }}
                                </span>
                                @if((is_array($document) && $document['expiry_date']) || (!is_array($document) && $document->expiry_date))
                                    @php
                                        $isExpired = is_array($document) ? $document['is_expired'] : $document->isExpired();
                                        $isExpiringSoon = is_array($document) ? $document['is_expiring_soon'] : $document->isExpiringSoon();
                                        $expiryDate = is_array($document) ? $document['expiry_date'] : $document->expiry_date;
                                    @endphp
                                    <span class="flex items-center gap-1 {{ $isExpired ? 'text-red-600 font-bold' : ($isExpiringSoon ? 'text-yellow-600 font-bold' : '') }}">
                                        <i class="fa-solid fa-clock"></i>
                                        {{ __('hr_documents.expires_on') }}: {{ $expiryDate->format('Y/m/d') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Status Badge -->
                        <div class="shrink-0">
                            @php
                                $status = is_array($document) ? $document['status'] : $document->status;
                                $isExpired = is_array($document) ? $document['is_expired'] : $document->isExpired();
                            @endphp
                            @if($status === 'pending')
                                <span class="bg-orange-100 text-orange-700 px-4 py-2 rounded-full font-bold text-sm inline-flex items-center gap-2">
                                    <i class="fa-solid fa-clock"></i>
                                    {{ __('hr_documents.pending') }}
                                </span>
                            @elseif($status === 'approved')
                                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full font-bold text-sm inline-flex items-center gap-2">
                                    <i class="fa-solid fa-check-circle"></i>
                                    {{ __('hr_documents.approved') }}
                                </span>
                            @elseif($status === 'rejected')
                                <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full font-bold text-sm inline-flex items-center gap-2">
                                    <i class="fa-solid fa-times-circle"></i>
                                    {{ __('hr_documents.rejected') }}
                                </span>
                            @elseif($isExpired)
                                <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full font-bold text-sm inline-flex items-center gap-2">
                                    <i class="fa-solid fa-exclamation-triangle"></i>
                                    {{ __('hr_documents.expired') }}
                                </span>
                            @endif
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2 shrink-0">
                            @if(is_array($document))
                                @if($document['type'] === 'employee_document')
                                    <button onclick="analyzeEmployeeDocument({{ $document['id'] }}, '{{ addslashes($document['employee']->name) }}')" class="w-10 h-10 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition flex items-center justify-center" title="تحليل AI">
                                        <i class="fa-solid fa-robot"></i>
                                    </button>
                                    <a href="{{ route('hr.documents.download', $document['id']) }}" class="w-10 h-10 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition flex items-center justify-center" title="{{ __('hr_documents.download') }}">
                                        <i class="fa-solid fa-download"></i>
                                    </a>
                                @else
                                    <a href="{{ route('documents.download', $document['id']) }}" class="w-10 h-10 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition flex items-center justify-center" title="{{ __('hr_documents.download') }}">
                                        <i class="fa-solid fa-download"></i>
                                    </a>
                                @endif
                                @if($document['status'] === 'pending' && $document['type'] === 'employee_document')
                                    <button onclick="approveDocument({{ $document['id'] }})" class="w-10 h-10 bg-green-500 hover:bg-green-600 text-white rounded-lg transition flex items-center justify-center" title="{{ __('hr_documents.approve') }}">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                    <button onclick="rejectDocument({{ $document['id'] }})" class="w-10 h-10 bg-red-500 hover:bg-red-600 text-white rounded-lg transition flex items-center justify-center" title="{{ __('hr_documents.reject') }}">
                                        <i class="fa-solid fa-times"></i>
                                    </button>
                                @endif
                            @else
                                <button onclick="analyzeEmployeeDocument({{ $document->id }}, '{{ addslashes($document->employee->name) }}')" class="w-10 h-10 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition flex items-center justify-center" title="تحليل AI">
                                    <i class="fa-solid fa-robot"></i>
                                </button>
                                <a href="{{ route('hr.documents.download', $document) }}" class="w-10 h-10 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition flex items-center justify-center" title="{{ __('hr_documents.download') }}">
                                    <i class="fa-solid fa-download"></i>
                                </a>
                                @if($document->status === 'pending')
                                    <button onclick="approveDocument({{ $document->id }})" class="w-10 h-10 bg-green-500 hover:bg-green-600 text-white rounded-lg transition flex items-center justify-center" title="{{ __('hr_documents.approve') }}">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                    <button onclick="rejectDocument({{ $document->id }})" class="w-10 h-10 bg-red-500 hover:bg-red-600 text-white rounded-lg transition flex items-center justify-center" title="{{ __('hr_documents.reject') }}">
                                        <i class="fa-solid fa-times"></i>
                                    </button>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <!-- Pagination Info -->
                    <div class="text-sm text-gray-600">
                        <span class="font-bold text-gray-800">{{ __('hr_documents.showing') }} {{ $documents->firstItem() ?? 0 }} {{ __('hr_documents.to') }} {{ $documents->lastItem() ?? 0 }}</span>
                        {{ __('hr_documents.of') }}
                        <span class="font-bold text-gray-800">{{ $documents->total() }}</span>
                        {{ __('hr_documents.documents') }}
                    </div>

                    <!-- Pagination Links -->
                    <div class="flex items-center gap-2">
                        {{ $documents->links() }}
                    </div>

                    <!-- Per Page Selector -->
                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-600 font-bold">{{ __('hr_documents.show') }}</label>
                        <select onchange="changePerPage(this.value)" class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-bold focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                            <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                            <option value="20" {{ request('per_page', 20) == 20 ? 'selected' : '' }}>20</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border-2 border-dashed border-gray-300 p-12 text-center">
            <div class="max-w-lg mx-auto">
                <div class="w-32 h-32 bg-gradient-to-br from-blue-50 to-[#00838f]/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa-folder-open text-6xl text-gray-400"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-800 mb-3">{{ __('hr_documents.no_documents') }}</h3>
                <p class="text-gray-600 mb-8 text-lg">
                    @if(request('search') || request('employee_id') || request('document_type') || request('status'))
                        {{ __('hr_documents.no_documents_match') }}
                        <br>
                        <span class="text-sm">{{ __('hr_documents.try_different_filters') }}</span>
                    @else
                        {{ __('hr_documents.no_documents_yet') }}
                        <br>
                        <span class="text-sm">{{ __('hr_documents.start_uploading') }}</span>
                    @endif
                </p>
                <div class="flex items-center justify-center gap-3">
                    @if(request('search') || request('employee_id') || request('document_type') || request('status'))
                        <a href="{{ route('hr.documents.index', ['view' => 'list']) }}" class="bg-[#00838f] hover:bg-[#006064] text-white px-8 py-3 rounded-xl font-bold transition shadow-lg">
                            <i class="fa-solid fa-redo mr-2"></i>
                            {{ __('hr_documents.reset_filters') }}
                        </a>
                    @endif
                    <button onclick="openUploadModal()" class="bg-white hover:bg-gray-50 text-[#00838f] border-2 border-[#00838f] px-8 py-3 rounded-xl font-bold transition shadow-lg">
                        <i class="fa-solid fa-upload mr-2"></i>
                        {{ __('hr_documents.upload_now') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Upload Modal -->
    <div id="uploadModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-[#00838f] to-[#006064] px-6 py-4 flex items-center justify-between rounded-t-2xl">
                <h3 class="text-xl font-bold text-white">{{ __('hr_documents.upload_new_document') }}</h3>
                <button onclick="closeUploadModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            <form id="uploadForm" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('hr_documents.employee') }} *</label>
                    <select name="employee_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                        <option value="">{{ __('hr_documents.select_employee') }}</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}">{{ $employee->name }} ({{ $employee->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('hr_documents.document_title') }} *</label>
                    <input type="text" name="title" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent" placeholder="{{ __('hr_documents.document_title_placeholder') }}">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('hr_documents.document_type') }} *</label>
                    <select name="document_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                        <option value="">{{ __('hr_documents.select_type') }}</option>
                        @foreach($documentTypes as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('hr_documents.description') }}</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent" placeholder="{{ __('hr_documents.description_placeholder') }}"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('hr_documents.issue_date') }}</label>
                        <input type="date" name="issue_date" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('hr_documents.expiry_date') }}</label>
                        <input type="date" name="expiry_date" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('hr_documents.file') }} * ({{ __('hr_documents.max_file_size') }})</label>
                    <input type="file" name="file" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    <p class="text-xs text-gray-500 mt-1">{{ __('hr_documents.supported_formats') }}</p>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit" class="flex-1 bg-[#00838f] hover:bg-[#006064] text-white px-6 py-3 rounded-lg font-bold transition">
                        <i class="fa-solid fa-upload mr-2"></i>
                        {{ __('hr_documents.upload_document') }}
                    </button>
                    <button type="button" onclick="closeUploadModal()" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-bold transition">
                        {{ __('hr_documents.cancel') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
// Translations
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

// Change Per Page
function changePerPage(perPage) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', perPage);
    url.searchParams.set('page', 1); // Reset to first page
    window.location.href = url.toString();
}

// Toast notification helper
function showToast(message, type = 'success') {
    const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500';
    const icon = type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-times-circle' : 'fa-info-circle';

    const toast = document.createElement('div');
    toast.className = `toast ${bgColor} text-white px-4 py-3 rounded-lg shadow-2xl flex items-center gap-2`;
    toast.innerHTML = `
        <i class="fa-solid ${icon} text-lg"></i>
        <span class="font-bold text-sm">${message}</span>
    `;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = 'slideInRight 0.3s ease-out reverse';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Upload Modal
function openUploadModal() {
    document.getElementById('uploadModal').style.display = 'flex';
}

function closeUploadModal() {
    document.getElementById('uploadModal').style.display = 'none';
    document.getElementById('uploadForm').reset();
}

// Upload Form Submit
document.getElementById('uploadForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>' + translations.uploading;

    try {
        const response = await fetch('{{ route("hr.documents.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        const data = await response.json();

        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => {
                closeUploadModal();
                location.reload();
            }, 1500);
        } else {
            showToast(data.message || translations.upload_error, 'error');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    } catch (error) {
        console.error('Upload error:', error);
        showToast(translations.upload_error, 'error');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
});

// Approve Document
async function approveDocument(documentId) {
    showConfirmPopup(
        translations.confirm_approve_title,
        translations.confirm_approve_message,
        translations.approve_document,
        translations.cancel,
        async () => {
            try {
                const response = await fetch(`/dashboard/hr/documents/${documentId}/approve`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const data = await response.json();

                if (data.success) {
                    showToast(data.message, 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.message || translations.error_occurred, 'error');
                }
            } catch (error) {
                console.error('Approve error:', error);
                showToast(translations.approve_error, 'error');
            }
        }
    );
}

// Reject Document
async function rejectDocument(documentId) {
    showRejectPopup(documentId);
}

async function analyzeEmployeeDocument(documentId, employeeName = '') {
    const targetPositionInput = prompt(
        `${translations.analyze_prompt}${employeeName ? `\nالموظف: ${employeeName}` : ''}`,
        ''
    );

    if (targetPositionInput === null) {
        return;
    }

    showToast(translations.analyze_sending, 'info');

    try {
        const response = await fetch(`/dashboard/hr/documents/${documentId}/analyze-resume`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                target_position: targetPositionInput.trim() || null
            })
        });

        const data = await response.json();

        if (data.success) {
            showToast(data.message, 'success');
            return;
        }

        showToast(data.message || translations.analyze_failed, 'error');
    } catch (error) {
        console.error('Analyze document error:', error);
        showToast(translations.analyze_failed, 'error');
    }
}

// Show Confirm Popup
function showConfirmPopup(title, message, confirmText, cancelText, onConfirm) {
    const popup = document.createElement('div');
    popup.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[9999] animate-fadeIn';
    popup.innerHTML = `
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 animate-scaleIn">
            <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4 rounded-t-2xl">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-check-circle"></i>
                    ${title}
                </h3>
            </div>
            <div class="p-6">
                <p class="text-gray-700 text-lg mb-6">${message}</p>
                <div class="flex gap-3">
                    <button onclick="this.closest('.fixed').remove()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-xl font-bold transition">
                        ${cancelText}
                    </button>
                    <button id="confirmBtn" class="flex-1 bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-xl font-bold transition">
                        ${confirmText}
                    </button>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(popup);

    popup.querySelector('#confirmBtn').addEventListener('click', () => {
        popup.remove();
        onConfirm();
    });
}

// Show Reject Popup
function showRejectPopup(documentId) {
    const popup = document.createElement('div');
    popup.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[9999] animate-fadeIn';
    popup.innerHTML = `
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 animate-scaleIn">
            <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4 rounded-t-2xl">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-times-circle"></i>
                    ${translations.reject_document_title}
                </h3>
            </div>
            <div class="p-6">
                <p class="text-gray-700 mb-4">${translations.reject_reason_prompt}</p>
                <textarea id="rejectReason" rows="4" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition" placeholder="${translations.reject_reason_placeholder}"></textarea>
                <div class="flex gap-3 mt-6">
                    <button onclick="this.closest('.fixed').remove()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-xl font-bold transition">
                        ${translations.cancel}
                    </button>
                    <button id="rejectBtn" class="flex-1 bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-xl font-bold transition">
                        ${translations.reject_document}
                    </button>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(popup);

    popup.querySelector('#rejectBtn').addEventListener('click', async () => {
        const reason = popup.querySelector('#rejectReason').value.trim();
        if (!reason) {
            showToast(translations.reject_reason_required, 'error');
            return;
        }

        popup.remove();

        try {
            const response = await fetch(`/dashboard/hr/documents/${documentId}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ reason: reason })
            });

            const data = await response.json();

            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showToast(data.message || translations.error_occurred, 'error');
            }
        } catch (error) {
            console.error('Reject error:', error);
            showToast(translations.reject_error, 'error');
        }
    });
}
</script>
@endpush
