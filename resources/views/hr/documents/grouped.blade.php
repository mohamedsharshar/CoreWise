@extends('layouts.dashboard')

@section('title', __('hr_documents.page_title'))
@section('page_title', __('hr_documents.page_title'))

@push('styles')
<style>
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
        top: 0; bottom: 0;
        inset-inline-start: 0;
        width: 4px;
        border-radius: 0 4px 4px 0;
    }
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
    .stat-card.blue::before   { background: linear-gradient(180deg,#3b82f6,#2563eb); }
    .stat-card.purple::before { background: linear-gradient(180deg,#8b5cf6,#7c3aed); }
    .stat-card.orange::before { background: linear-gradient(180deg,#f59e0b,#d97706); }
    .stat-card.green::before  { background: linear-gradient(180deg,#10b981,#059669); }
    .stat-card.red::before    { background: linear-gradient(180deg,#ef4444,#dc2626); }
    .stat-card.yellow::before { background: linear-gradient(180deg,#eab308,#ca8a04); }

    .employee-card {
        background: #fff;
        border-radius: 0.875rem;
        border: 1px solid #e5e7eb;
        transition: all 0.3s;
        overflow: hidden;
        animation: fadeInUp 0.4s ease-out;
    }
    .employee-card:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.06); }

    .doc-mini-table { width: 100%; border-collapse: collapse; }
    .doc-mini-table thead th {
        background: #f8fafc; padding: 0.5rem 0.75rem;
        font-size: 0.7rem; font-weight: 700; color: #94a3b8;
        text-transform: uppercase; letter-spacing: 0.05em;
        text-align: start; border-bottom: 1px solid #f1f5f9;
    }
    .doc-mini-table tbody tr { transition: background 0.15s; border-bottom: 1px solid #f8fafc; }
    .doc-mini-table tbody tr:last-child { border-bottom: none; }
    .doc-mini-table tbody tr:hover { background: #fafbfc; }
    .doc-mini-table tbody td { padding: 0.6rem 0.75rem; font-size: 0.8rem; color: #475569; vertical-align: middle; }

    .badge { display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.2rem 0.55rem; border-radius: 999px; font-size: 0.65rem; font-weight: 700; white-space: nowrap; }
    .badge-pending  { background: #fff7ed; color: #c2410c; }
    .badge-approved { background: #f0fdf4; color: #15803d; }
    .badge-rejected { background: #fef2f2; color: #b91c1c; }
    .badge-expired  { background: #fef2f2; color: #b91c1c; }
    .badge-expiring { background: #fefce8; color: #a16207; }

    .act-btn { width: 1.75rem; height: 1.75rem; border-radius: 0.35rem; display: inline-flex; align-items: center; justify-content: center; border: none; font-size: 0.65rem; cursor: pointer; transition: all 0.2s; text-decoration: none; }
    .act-btn.download { background: #f1f5f9; color: #475569; }
    .act-btn.download:hover { background: #475569; color: #fff; }
    .act-btn.ai { background: #f5f3ff; color: #7c3aed; }
    .act-btn.ai:hover { background: #7c3aed; color: #fff; }
    .act-btn.approve { background: #f0fdf4; color: #16a34a; }
    .act-btn.approve:hover { background: #16a34a; color: #fff; }
    .act-btn.reject { background: #fef2f2; color: #dc2626; }
    .act-btn.reject:hover { background: #dc2626; color: #fff; }

    .pagination-wrap { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; padding: 1rem 1.25rem; background: #fff; border-radius: 0.875rem; border: 1px solid #e5e7eb; }
    .page-btn { min-width: 2.25rem; height: 2.25rem; padding: 0 0.5rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; background: #fff; color: #475569; font-size: 0.8rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.2s; }
    .page-btn:hover:not(:disabled):not(.active) { background: #f1f5f9; border-color: #cbd5e1; color: #0f172a; }
    .page-btn.active { background: #00838f; color: #fff; border-color: #00838f; box-shadow: 0 2px 8px rgba(0,131,143,0.25); }
    .page-btn:disabled { opacity: 0.4; cursor: not-allowed; }

    .toast { position: fixed; top: 20px; right: 20px; z-index: 9999; animation: slideInRight 0.3s ease-out; max-width: 400px; }
    @keyframes fadeInUp { from { opacity:0; transform:translateY(15px); } to { opacity:1; transform:translateY(0); } }
    @keyframes slideInRight { from { opacity:0; transform:translateX(100px); } to { opacity:1; transform:translateX(0); } }
    @keyframes fadeIn { from { opacity:0; } to { opacity:1; } }
    @keyframes scaleIn { from { opacity:0; transform:scale(0.9); } to { opacity:1; transform:scale(1); } }
    .animate-fadeIn { animation: fadeIn 0.2s ease-out; }
    .animate-scaleIn { animation: scaleIn 0.3s ease-out; }

    @media (max-width:768px) {
        .doc-mini-table thead { display: none; }
        .doc-mini-table tbody tr { display: flex; flex-direction: column; gap: 0.25rem; padding: 0.75rem; border-bottom: 1px solid #f1f5f9; }
        .doc-mini-table tbody td { padding: 0; }
    }
</style>
@endpush

@section('content')
<div class="mb-8 flex items-center justify-between flex-wrap gap-4">
    <div>
        <h1 class="text-2xl font-black text-gray-900 mb-1">{{ __('hr_documents.page_title') }}</h1>
        <p class="text-gray-500 text-sm">{{ __('hr_documents.page_description_grouped') }}</p>
    </div>
    <div class="flex items-center gap-3">
        <div class="flex bg-gray-100 rounded-lg p-0.5">
            <a href="{{ route('hr.documents.index', ['view' => 'grouped']) }}" class="px-3.5 py-2 rounded-md font-bold text-xs transition {{ request('view', 'grouped') === 'grouped' ? 'bg-white text-[#00838f] shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                <i class="fa-solid fa-users me-1"></i>{{ __('hr_documents.view_by_employee') }}
            </a>
            <a href="{{ route('hr.documents.index', ['view' => 'list']) }}" class="px-3.5 py-2 rounded-md font-bold text-xs transition {{ request('view') === 'list' ? 'bg-white text-[#00838f] shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                <i class="fa-solid fa-table-list me-1"></i>{{ __('hr_documents.view_list') }}
            </a>
        </div>
        <button onclick="openUploadModal()" class="bg-[#00838f] hover:bg-[#006064] text-white px-5 py-2.5 rounded-lg font-bold text-sm transition flex items-center gap-2 shadow-sm shadow-[#00838f]/20">
            <i class="fa-solid fa-plus text-xs"></i>{{ __('hr_documents.upload_document') }}
        </button>
    </div>
</div>

<!-- Statistics -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 mb-6">
    <div class="stat-card blue">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center shrink-0"><i class="fa-solid fa-file-lines text-lg"></i></div>
            <div class="min-w-0">
                <p class="text-2xl font-black text-gray-900 leading-none mb-0.5">{{ $stats['total'] }}</p>
                <p class="text-[0.7rem] font-semibold text-gray-400 uppercase tracking-wide truncate">{{ __('hr_documents.total_documents') }}</p>
            </div>
        </div>
    </div>
    <div class="stat-card purple">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-purple-50 text-purple-600 rounded-lg flex items-center justify-center shrink-0"><i class="fa-solid fa-users text-lg"></i></div>
            <div class="min-w-0">
                <p class="text-2xl font-black text-gray-900 leading-none mb-0.5">{{ $stats['employees_with_docs'] }}</p>
                <p class="text-[0.7rem] font-semibold text-gray-400 uppercase tracking-wide truncate">{{ __('hr_documents.employees_with_docs') }}</p>
            </div>
        </div>
    </div>
    <div class="stat-card orange">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-orange-50 text-orange-500 rounded-lg flex items-center justify-center shrink-0"><i class="fa-solid fa-hourglass-half text-lg"></i></div>
            <div class="min-w-0">
                <p class="text-2xl font-black text-gray-900 leading-none mb-0.5">{{ $stats['pending'] }}</p>
                <p class="text-[0.7rem] font-semibold text-gray-400 uppercase tracking-wide truncate">{{ __('hr_documents.pending_review') }}</p>
            </div>
        </div>
    </div>
    <div class="stat-card green">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center shrink-0"><i class="fa-solid fa-circle-check text-lg"></i></div>
            <div class="min-w-0">
                <p class="text-2xl font-black text-gray-900 leading-none mb-0.5">{{ $stats['approved'] }}</p>
                <p class="text-[0.7rem] font-semibold text-gray-400 uppercase tracking-wide truncate">{{ __('hr_documents.approved') }}</p>
            </div>
        </div>
    </div>
    <div class="stat-card red">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-red-50 text-red-500 rounded-lg flex items-center justify-center shrink-0"><i class="fa-solid fa-circle-xmark text-lg"></i></div>
            <div class="min-w-0">
                <p class="text-2xl font-black text-gray-900 leading-none mb-0.5">{{ $stats['rejected'] }}</p>
                <p class="text-[0.7rem] font-semibold text-gray-400 uppercase tracking-wide truncate">{{ __('hr_documents.rejected') }}</p>
            </div>
        </div>
    </div>
    <div class="stat-card red">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-red-50 text-red-500 rounded-lg flex items-center justify-center shrink-0"><i class="fa-solid fa-calendar-xmark text-lg"></i></div>
            <div class="min-w-0">
                <p class="text-2xl font-black text-gray-900 leading-none mb-0.5">{{ $stats['expired'] }}</p>
                <p class="text-[0.7rem] font-semibold text-gray-400 uppercase tracking-wide truncate">{{ __('hr_documents.expired') }}</p>
            </div>
        </div>
    </div>
    <div class="stat-card yellow">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-yellow-50 text-yellow-600 rounded-lg flex items-center justify-center shrink-0"><i class="fa-solid fa-bell text-lg"></i></div>
            <div class="min-w-0">
                <p class="text-2xl font-black text-gray-900 leading-none mb-0.5">{{ $stats['expiring_soon'] }}</p>
                <p class="text-[0.7rem] font-semibold text-gray-400 uppercase tracking-wide truncate">{{ __('hr_documents.expiring_soon') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Search -->
<div class="bg-white rounded-xl border border-gray-200 p-5 mb-6">
    <form method="GET" action="{{ route('hr.documents.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
        <input type="hidden" name="view" value="grouped">
        <div class="md:col-span-2">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5"><i class="fa-solid fa-magnifying-glass text-[#00838f] me-1"></i>{{ __('hr_documents.search_employee') }}</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('hr_documents.search_employee') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f] transition">
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="flex-1 bg-[#00838f] hover:bg-[#006064] text-white px-5 py-2 rounded-lg font-bold text-sm transition"><i class="fa-solid fa-magnifying-glass me-1"></i>{{ __('hr_documents.search') }}</button>
            <a href="{{ route('hr.documents.index', ['view' => 'grouped']) }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-3 py-2 rounded-lg transition flex items-center"><i class="fa-solid fa-rotate-right text-sm"></i></a>
        </div>
        <div class="md:col-span-3 flex items-center gap-4">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="has_documents" value="1" {{ request('has_documents') ? 'checked' : '' }} onchange="this.form.submit()" class="w-4 h-4 text-[#00838f] border-gray-300 rounded focus:ring-[#00838f]">
                <span class="text-xs font-bold text-gray-600"><i class="fa-solid fa-filter text-[#00838f] me-1"></i>{{ __('hr_documents.only_with_documents') }}</span>
            </label>
            <span class="text-[0.7rem] text-gray-400 font-semibold">({{ __('hr_documents.showing') }} {{ $employees->total() }} {{ __('hr_documents.employees') }})</span>
        </div>
    </form>
</div>

<!-- Employees -->
@if($employees->count() > 0)
<div class="space-y-4">
    @foreach($employees as $employee)
    <div class="employee-card">
        <div class="bg-gradient-to-l from-[#00838f] to-[#006064] px-5 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/15 backdrop-blur-sm rounded-lg flex items-center justify-center"><i class="fa-solid fa-user text-white text-sm"></i></div>
                <div>
                    <h3 class="text-base font-black text-[#e0f7fa]">{{ $employee->name }}</h3>
                    <p class="text-xs text-[#b2ebf2]">{{ $employee->email }} • {{ $employee->department ?? 'لا يوجد قسم' }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="bg-white/10 text-white/90 px-3 py-1.5 rounded-lg font-bold text-xs"><i class="fa-solid fa-file-lines me-1"></i>{{ $employee->employeeDocuments->count() + $employee->documents->count() }} {{ __('hr_documents.documents_count_label') }}</span>
                <button onclick="openUploadModalForEmployee({{ $employee->id }})" class="bg-white text-[#00838f] hover:bg-gray-50 px-3 py-1.5 rounded-lg font-bold text-xs transition"><i class="fa-solid fa-plus me-1"></i>{{ __('hr_documents.add_document') }}</button>
            </div>
        </div>
        <div class="p-4">
            @php
                $allDocuments = collect();
                foreach($employee->employeeDocuments as $doc) {
                    $allDocuments->push(['id'=>$doc->id,'type'=>'employee_document','title'=>$doc->title,'document_type'=>$doc->document_type,'status'=>$doc->status,'created_at'=>$doc->created_at,'expiry_date'=>$doc->expiry_date,'is_expired'=>$doc->isExpired(),'is_expiring_soon'=>$doc->isExpiringSoon(),'original'=>$doc]);
                }
                foreach($employee->documents as $doc) {
                    $allDocuments->push(['id'=>$doc->id,'type'=>'document','title'=>$doc->name,'document_type'=>$doc->category,'status'=>'approved','created_at'=>$doc->created_at,'expiry_date'=>null,'is_expired'=>false,'is_expiring_soon'=>false,'original'=>$doc]);
                }
                $allDocuments = $allDocuments->sortByDesc('created_at');
                $totalDocs = $allDocuments->count();
            @endphp
            @if($totalDocs > 0)
            <div class="overflow-x-auto rounded-lg border border-gray-100">
                <table class="doc-mini-table" id="table-{{ $employee->id }}">
                    <thead><tr>
                        <th>{{ __('hr_documents.document_title') }}</th>
                        <th>{{ __('hr_documents.document_type') }}</th>
                        <th>{{ __('hr_documents.status') }}</th>
                        <th>{{ __('hr_documents.issue_date') }}</th>
                        <th>{{ __('hr_documents.expiry_date') }}</th>
                        <th class="text-center">{{ __('hr_documents.actions') ?? 'إجراءات' }}</th>
                    </tr></thead>
                    <tbody>
                    @foreach($allDocuments as $index => $document)
                    <tr class="{{ $index >= 5 ? 'hidden-row hidden' : '' }}">
                        <td><span class="font-bold text-gray-800">{{ $document['title'] }}</span></td>
                        <td>{{ $documentTypes[$document['document_type']] ?? $document['document_type'] }}</td>
                        <td>
                            @if($document['is_expired'])<span class="badge badge-expired"><i class="fa-solid fa-triangle-exclamation text-[0.55rem]"></i>{{ __('hr_documents.expired') }}</span>
                            @elseif($document['is_expiring_soon'])<span class="badge badge-expiring"><i class="fa-solid fa-bell text-[0.55rem]"></i>{{ __('hr_documents.expiring_soon') }}</span>
                            @elseif($document['status']==='pending')<span class="badge badge-pending"><i class="fa-solid fa-clock text-[0.55rem]"></i>{{ __('hr_documents.pending') }}</span>
                            @elseif($document['status']==='approved')<span class="badge badge-approved"><i class="fa-solid fa-circle-check text-[0.55rem]"></i>{{ __('hr_documents.approved') }}</span>
                            @elseif($document['status']==='rejected')<span class="badge badge-rejected"><i class="fa-solid fa-circle-xmark text-[0.55rem]"></i>{{ __('hr_documents.rejected') }}</span>
                            @endif
                        </td>
                        <td class="text-gray-500">{{ $document['created_at']->format('Y/m/d') }}</td>
                        <td>
                            @if($document['expiry_date'])<span class="{{ $document['is_expired'] ? 'text-red-600 font-bold' : ($document['is_expiring_soon'] ? 'text-yellow-600 font-bold' : 'text-gray-500') }}">{{ $document['expiry_date']->format('Y/m/d') }}</span>
                            @else<span class="text-gray-300">—</span>@endif
                        </td>
                        <td>
                            <div class="flex items-center justify-center gap-1">
                                @if($document['type']==='employee_document')
                                <button onclick="analyzeEmployeeDocument({{ $document['id'] }},'{{ addslashes($employee->name) }}')" class="act-btn ai" title="تحليل AI"><i class="fa-solid fa-robot"></i></button>
                                <a href="{{ route('hr.documents.download', $document['original']) }}" class="act-btn download" title="{{ __('hr_documents.download') }}"><i class="fa-solid fa-download"></i></a>
                                @if($document['status']==='pending')
                                <button onclick="approveDocument({{ $document['id'] }})" class="act-btn approve" title="{{ __('hr_documents.approve') }}"><i class="fa-solid fa-check"></i></button>
                                <button onclick="rejectDocument({{ $document['id'] }})" class="act-btn reject" title="{{ __('hr_documents.reject') }}"><i class="fa-solid fa-xmark"></i></button>
                                @endif
                                @else
                                <a href="{{ Storage::disk('private')->exists($document['original']->file_path) ? route('documents.download', $document['original']) : '#' }}" class="act-btn download" title="{{ __('hr_documents.download') }}"><i class="fa-solid fa-download"></i></a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @if($totalDocs > 5)
            <div class="mt-3 text-center">
                <button onclick="toggleRows({{ $employee->id }},{{ $totalDocs - 5 }})" id="toggle-btn-{{ $employee->id }}" class="bg-gray-50 hover:bg-gray-100 text-gray-600 px-4 py-1.5 rounded-lg font-bold text-xs transition inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-chevron-down text-[0.6rem]"></i><span>عرض المزيد ({{ $totalDocs - 5 }})</span>
                </button>
            </div>
            @endif
            @else
            <div class="text-center py-10 border border-dashed border-gray-200 rounded-lg">
                <div class="w-14 h-14 bg-gray-50 rounded-xl flex items-center justify-center mx-auto mb-3"><i class="fa-solid fa-folder-open text-2xl text-gray-300"></i></div>
                <p class="text-gray-500 font-bold text-sm mb-1">{{ __('hr_documents.no_employee_documents') }}</p>
                <p class="text-[0.7rem] text-gray-400 mb-3">{{ __('hr_documents.start_uploading_employee') }}</p>
                <button onclick="openUploadModalForEmployee({{ $employee->id }})" class="bg-[#00838f] hover:bg-[#006064] text-white px-4 py-1.5 rounded-lg font-bold text-xs transition inline-flex items-center gap-1.5"><i class="fa-solid fa-plus"></i>{{ __('hr_documents.upload_now') }}</button>
            </div>
            @endif
        </div>
    </div>
    @endforeach
</div>

<!-- Pagination -->
<div class="mt-6 pagination-wrap">
    <p class="text-xs text-gray-500 font-medium">{{ __('hr_documents.showing') }} <span class="font-bold text-gray-800">{{ $employees->firstItem() ?? 0 }}</span> {{ __('hr_documents.to') }} <span class="font-bold text-gray-800">{{ $employees->lastItem() ?? 0 }}</span> {{ __('hr_documents.of') }} <span class="font-bold text-gray-800">{{ $employees->total() }}</span> {{ __('hr_documents.employees') }}</p>
    <div class="flex items-center gap-1">
        @if($employees->onFirstPage())<button class="page-btn" disabled><i class="fa-solid fa-chevron-right text-[0.65rem]"></i></button>
        @else<a href="{{ $employees->previousPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-right text-[0.65rem]"></i></a>@endif
        @php
            $cp=$employees->currentPage(); $lp=$employees->lastPage(); $pgs=[];
            if($lp<=7){$pgs=range(1,$lp);}else{$pgs=[1];if($cp>3)$pgs[]='...';for($i=max(2,$cp-1);$i<=min($lp-1,$cp+1);$i++)$pgs[]=$i;if($cp<$lp-2)$pgs[]='...';$pgs[]=$lp;}
        @endphp
        @foreach($pgs as $pg)
            @if($pg==='...')<span class="px-1 text-xs text-gray-400">…</span>
            @elseif($pg==$cp)<span class="page-btn active">{{ $pg }}</span>
            @else<a href="{{ $employees->url($pg) }}" class="page-btn">{{ $pg }}</a>@endif
        @endforeach
        @if($employees->hasMorePages())<a href="{{ $employees->nextPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-left text-[0.65rem]"></i></a>
        @else<button class="page-btn" disabled><i class="fa-solid fa-chevron-left text-[0.65rem]"></i></button>@endif
    </div>
    <div class="flex items-center gap-2">
        <label class="text-xs text-gray-500 font-semibold">{{ __('hr_documents.show') }}</label>
        <select onchange="changePerPage(this.value)" class="px-2 py-1 border border-gray-200 rounded-md text-xs font-bold focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f]">
            <option value="10" {{ request('per_page')==10?'selected':'' }}>10</option>
            <option value="20" {{ request('per_page',20)==20?'selected':'' }}>20</option>
            <option value="50" {{ request('per_page')==50?'selected':'' }}>50</option>
            <option value="100" {{ request('per_page')==100?'selected':'' }}>100</option>
        </select>
    </div>
</div>
@else
<div class="bg-white rounded-xl border border-dashed border-gray-300 p-12 text-center">
    <div class="max-w-sm mx-auto">
        <div class="w-20 h-20 bg-gradient-to-br from-[#00838f]/5 to-[#00838f]/15 rounded-2xl flex items-center justify-center mx-auto mb-5">
            @if(request('search'))<i class="fa-solid fa-magnifying-glass text-4xl text-gray-300"></i>
            @elseif(request('has_documents'))<i class="fa-solid fa-file-circle-xmark text-4xl text-gray-300"></i>
            @else<i class="fa-solid fa-users-slash text-4xl text-gray-300"></i>@endif
        </div>
        <h3 class="text-lg font-black text-gray-800 mb-2">
            @if(request('search')){{ __('hr_documents.no_results') }}
            @elseif(request('has_documents')){{ __('hr_documents.no_documents_yet') }}
            @else{{ __('hr_documents.no_employees') }}@endif
        </h3>
        <p class="text-gray-500 text-sm mb-6 leading-relaxed">
            @if(request('search')){{ __('hr_documents.no_employees_match') }} "<span class="font-bold text-[#00838f]">{{ request('search') }}</span>"
            @elseif(request('has_documents')){{ __('hr_documents.no_employees_with_docs') }}
            @else{{ __('hr_documents.no_employees_registered') }}@endif
        </p>
        <div class="flex items-center justify-center gap-2">
            @if(request('search') || request('has_documents'))
            <a href="{{ route('hr.documents.index', ['view' => 'grouped']) }}" class="bg-[#00838f] hover:bg-[#006064] text-white px-5 py-2.5 rounded-lg font-bold text-sm transition"><i class="fa-solid fa-list me-1"></i>{{ __('hr_documents.view_all_employees') }}</a>
            @endif
            <button onclick="openUploadModal()" class="bg-white hover:bg-gray-50 text-[#00838f] border border-[#00838f] px-5 py-2.5 rounded-lg font-bold text-sm transition"><i class="fa-solid fa-plus me-1"></i>{{ __('hr_documents.upload_new_document') }}</button>
        </div>
    </div>
</div>
@endif

<!-- Upload Modal -->
<div id="uploadModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50" style="display:none;">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto animate-scaleIn">
        <div class="bg-gradient-to-r from-[#00838f] to-[#006064] px-6 py-4 flex items-center justify-between rounded-t-2xl">
            <h3 class="text-lg font-bold text-white flex items-center gap-2"><i class="fa-solid fa-cloud-arrow-up"></i>{{ __('hr_documents.upload_new_document') }}</h3>
            <button onclick="closeUploadModal()" class="text-white/70 hover:text-white transition w-8 h-8 rounded-lg hover:bg-white/10 flex items-center justify-center"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="uploadForm" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="employee_id" id="uploadEmployeeId">
            <div id="employeeSelectDiv">
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">{{ __('hr_documents.employee') }} <span class="text-red-500">*</span></label>
                <select name="employee_id_select" id="employeeSelect" required class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f]">
                    <option value="">{{ __('hr_documents.select_employee') }}</option>
                    @foreach(\App\Models\User::where('company_id', auth()->user()->company_id)->orderBy('name')->get() as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->email }})</option>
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
                    @foreach($documentTypes as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">{{ __('hr_documents.description') }}</label>
                <textarea name="description" rows="2" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f]" placeholder="{{ __('hr_documents.description_placeholder') }}"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">{{ __('hr_documents.issue_date') }}</label><input type="date" name="issue_date" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f]"></div>
                <div><label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">{{ __('hr_documents.expiry_date') }}</label><input type="date" name="expiry_date" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f]"></div>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">{{ __('hr_documents.file') }} <span class="text-red-500">*</span></label>
                <input type="file" name="file" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-[#00838f]/20 focus:border-[#00838f]">
                <p class="text-[0.7rem] text-gray-400 mt-1">{{ __('hr_documents.supported_formats') }}</p>
            </div>
            <div class="flex gap-2 pt-3 border-t border-gray-100">
                <button type="submit" class="flex-1 bg-[#00838f] hover:bg-[#006064] text-white px-5 py-2.5 rounded-lg font-bold text-sm transition"><i class="fa-solid fa-upload me-1"></i>{{ __('hr_documents.upload_document') }}</button>
                <button type="button" onclick="closeUploadModal()" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg font-bold text-sm transition">{{ __('hr_documents.cancel') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const trans={confirm_approve_title:"{{ __('hr_documents.confirm_approve_title') }}",confirm_approve_message:"{{ __('hr_documents.confirm_approve_message') }}",approve_document:"{{ __('hr_documents.approve_document') }}",cancel:"{{ __('hr_documents.cancel') }}",reject_document_title:"{{ __('hr_documents.reject_document_title') }}",reject_reason_prompt:"{{ __('hr_documents.reject_reason_prompt') }}",reject_reason_placeholder:"{{ __('hr_documents.reject_reason_placeholder') }}",reject_reason_required:"{{ __('hr_documents.reject_reason_required') }}",reject_document:"{{ __('hr_documents.reject_document') }}",upload_error:"{{ __('hr_documents.upload_error') }}",error_occurred:"{{ __('hr_documents.error_occurred') }}",show_more:"عرض المزيد",show_less:"عرض أقل",documents_count:"{{ __('hr_documents.documents_count_label') }}",uploading:"{{ __('hr_documents.uploading') }}",analyze_prompt:"اكتب اسم الوظيفة المستهدفة للتحليل (اختياري).",analyze_sending:"جاري إرسال السيرة للتحليل...",analyze_failed:"فشل إرسال السيرة للتحليل"};
let selectedEmployeeId=null;

function changePerPage(v){const u=new URL(window.location.href);u.searchParams.set('per_page',v);u.searchParams.set('page',1);window.location.href=u.toString();}

function toggleRows(eid,cnt){const t=document.getElementById(`table-${eid}`),b=document.getElementById(`toggle-btn-${eid}`),rows=t.querySelectorAll('.hidden-row'),ic=b.querySelector('i'),sp=b.querySelector('span');if(rows[0]&&rows[0].classList.contains('hidden')){rows.forEach(r=>r.classList.remove('hidden'));ic.classList.replace('fa-chevron-down','fa-chevron-up');sp.textContent=trans.show_less;}else{rows.forEach(r=>r.classList.add('hidden'));ic.classList.replace('fa-chevron-up','fa-chevron-down');sp.textContent=`${trans.show_more} (${cnt})`;}}

function showToast(m,t='success'){const bg=t==='success'?'bg-green-500':t==='error'?'bg-red-500':'bg-blue-500';const ic=t==='success'?'fa-check-circle':t==='error'?'fa-times-circle':'fa-info-circle';const el=document.createElement('div');el.className=`toast ${bg} text-white px-4 py-3 rounded-lg shadow-2xl flex items-center gap-2`;el.innerHTML=`<i class="fa-solid ${ic} text-lg"></i><span class="font-bold text-sm">${m}</span>`;document.body.appendChild(el);setTimeout(()=>{el.style.animation='slideInRight 0.3s ease-out reverse';setTimeout(()=>el.remove(),300);},3000);}

function openUploadModal(){selectedEmployeeId=null;document.getElementById('uploadEmployeeId').value='';document.getElementById('employeeSelectDiv').style.display='block';document.getElementById('employeeSelect').required=true;document.getElementById('uploadModal').style.display='flex';}
function openUploadModalForEmployee(id){selectedEmployeeId=id;document.getElementById('uploadEmployeeId').value=id;document.getElementById('employeeSelectDiv').style.display='none';document.getElementById('employeeSelect').required=false;document.getElementById('uploadModal').style.display='flex';}
function closeUploadModal(){document.getElementById('uploadModal').style.display='none';document.getElementById('uploadForm').reset();}
document.getElementById('uploadModal')?.addEventListener('click',function(e){if(e.target===this)closeUploadModal();});

document.getElementById('uploadForm').addEventListener('submit',async function(e){
    e.preventDefault();const fd=new FormData(this);
    if(!selectedEmployeeId){const es=document.getElementById('employeeSelect');if(es.value)fd.set('employee_id',es.value);}else fd.set('employee_id',selectedEmployeeId);
    const btn=this.querySelector('button[type="submit"]'),orig=btn.innerHTML;btn.disabled=true;btn.innerHTML=`<i class="fa-solid fa-spinner fa-spin me-1"></i>${trans.uploading}`;
    try{const r=await fetch('{{ route("hr.documents.store") }}',{method:'POST',body:fd,headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}});const d=await r.json();
    if(d.success){showToast(d.message,'success');setTimeout(()=>{closeUploadModal();location.reload();},1500);}else{showToast(d.message||trans.upload_error,'error');btn.disabled=false;btn.innerHTML=orig;}}
    catch(err){console.error(err);showToast(trans.upload_error,'error');btn.disabled=false;btn.innerHTML=orig;}});

async function approveDocument(id){showConfirmPopup(trans.confirm_approve_title,trans.confirm_approve_message,trans.approve_document,trans.cancel,async()=>{try{const r=await fetch(`/dashboard/hr/documents/${id}/approve`,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}});const d=await r.json();if(d.success){showToast(d.message,'success');setTimeout(()=>location.reload(),1500);}else showToast(d.message||trans.error_occurred,'error');}catch(e){showToast(trans.error_occurred,'error');}});}
async function rejectDocument(id){showRejectPopup(id);}
async function analyzeEmployeeDocument(id,name=''){const t=prompt(`${trans.analyze_prompt}${name?`\nالموظف: ${name}`:''}`,''  );if(t===null)return;showToast(trans.analyze_sending,'info');try{const r=await fetch(`/dashboard/hr/documents/${id}/analyze-resume`,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},body:JSON.stringify({target_position:t.trim()||null})});const d=await r.json();if(d.success){showToast(d.message,'success');return;}showToast(d.message||trans.analyze_failed,'error');}catch(e){showToast(trans.analyze_failed,'error');}}

function showConfirmPopup(title,message,confirmText,cancelText,onConfirm){const p=document.createElement('div');p.className='fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-[9999] animate-fadeIn';p.innerHTML=`<div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 animate-scaleIn"><div class="bg-gradient-to-r from-emerald-500 to-emerald-600 px-6 py-4 rounded-t-2xl"><h3 class="text-lg font-bold text-white flex items-center gap-2"><i class="fa-solid fa-circle-check"></i>${title}</h3></div><div class="p-6"><p class="text-gray-600 mb-6">${message}</p><div class="flex gap-2"><button onclick="this.closest('.fixed').remove()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-600 px-5 py-2.5 rounded-xl font-bold text-sm transition">${cancelText}</button><button id="confirmBtn" class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm transition">${confirmText}</button></div></div></div>`;document.body.appendChild(p);p.querySelector('#confirmBtn').addEventListener('click',()=>{p.remove();onConfirm();});}

function showRejectPopup(docId){const p=document.createElement('div');p.className='fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-[9999] animate-fadeIn';p.innerHTML=`<div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 animate-scaleIn"><div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4 rounded-t-2xl"><h3 class="text-lg font-bold text-white flex items-center gap-2"><i class="fa-solid fa-circle-xmark"></i>${trans.reject_document_title}</h3></div><div class="p-6"><p class="text-gray-600 mb-3">${trans.reject_reason_prompt}</p><textarea id="rejectReason" rows="3" class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition" placeholder="${trans.reject_reason_placeholder}"></textarea><div class="flex gap-2 mt-4"><button onclick="this.closest('.fixed').remove()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-600 px-5 py-2.5 rounded-xl font-bold text-sm transition">${trans.cancel}</button><button id="rejectBtn" class="flex-1 bg-red-500 hover:bg-red-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm transition">${trans.reject_document}</button></div></div></div>`;document.body.appendChild(p);p.querySelector('#rejectBtn').addEventListener('click',async()=>{const reason=p.querySelector('#rejectReason').value.trim();if(!reason){showToast(trans.reject_reason_required,'error');return;}p.remove();try{const r=await fetch(`/dashboard/hr/documents/${docId}/reject`,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},body:JSON.stringify({reason})});const d=await r.json();if(d.success){showToast(d.message,'success');setTimeout(()=>location.reload(),1500);}else showToast(d.message||trans.error_occurred,'error');}catch(e){showToast(trans.error_occurred,'error');}});}
</script>
@endpush
