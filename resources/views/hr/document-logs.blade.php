@extends('layouts.dashboard')

@section('title', 'سجل تعديلات المستندات')
@section('page_title', 'سجل تعديلات المستندات')

@php
function formatBytes($bytes, $precision = 2) {
    if ($bytes == 0) return '0 B';
    $k = 1024;
    $sizes = ['B', 'KB', 'MB', 'GB'];
    $i = floor(log($bytes) / log($k));
    return round($bytes / pow($k, $i), $precision) . ' ' . $sizes[$i];
}
@endphp

@push('styles')
<style>
    .log-card {
        background: white;
        border-radius: 0.75rem;
        padding: 1rem;
        border: 1px solid #e5e7eb;
        transition: all 0.2s;
    }
    .log-card:hover {
        border-color: #00838f;
        box-shadow: 0 2px 8px rgba(0,131,143,0.1);
    }
    .action-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 700;
    }
</style>
@endpush

@section('content')
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-black text-gray-800 mb-2">سجل تعديلات المستندات</h1>
        <p class="text-gray-600">تتبع جميع التعديلات على مستندات الموظفين</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-4 border border-green-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-green-600 font-bold mb-1">رفع</p>
                    <p class="text-2xl font-black text-green-700">{{ $logs->where('action', 'created')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-upload text-white text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4 border border-blue-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-blue-600 font-bold mb-1">تعديل</p>
                    <p class="text-2xl font-black text-blue-700">{{ $logs->where('action', 'updated')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-edit text-white text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-4 border border-purple-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-purple-600 font-bold mb-1">استبدال</p>
                    <p class="text-2xl font-black text-purple-700">{{ $logs->where('action', 'replaced')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-file-arrow-up text-white text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl p-4 border border-indigo-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-indigo-600 font-bold mb-1">تحميل</p>
                    <p class="text-2xl font-black text-indigo-700">{{ $logs->where('action', 'downloaded')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-indigo-500 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-download text-white text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl p-4 border border-red-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-red-600 font-bold mb-1">حذف</p>
                    <p class="text-2xl font-black text-red-700">{{ $logs->where('action', 'deleted')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-trash text-white text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <form method="GET" action="{{ route('hr.document-logs') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">الموظف</label>
                <select name="user_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    <option value="">جميع الموظفين</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">نوع العملية</label>
                <select name="action" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    <option value="">جميع العمليات</option>
                    <option value="created" {{ request('action') == 'created' ? 'selected' : '' }}>رفع</option>
                    <option value="updated" {{ request('action') == 'updated' ? 'selected' : '' }}>تعديل</option>
                    <option value="replaced" {{ request('action') == 'replaced' ? 'selected' : '' }}>استبدال الملف</option>
                    <option value="downloaded" {{ request('action') == 'downloaded' ? 'selected' : '' }}>تحميل</option>
                    <option value="deleted" {{ request('action') == 'deleted' ? 'selected' : '' }}>حذف</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">من تاريخ</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">إلى تاريخ</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
            </div>

            <div class="md:col-span-4 flex gap-2">
                <button type="submit" class="bg-[#00838f] hover:bg-[#006064] text-white px-6 py-2 rounded-lg font-bold transition">
                    <i class="fa-solid fa-search mr-2"></i>
                    بحث
                </button>
                <a href="{{ route('hr.document-logs') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-bold transition">
                    <i class="fa-solid fa-redo mr-2"></i>
                    إعادة تعيين
                </a>
            </div>
        </form>
    </div>


    <!-- Logs List -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6">
            <h2 class="text-xl font-black text-gray-800 mb-4">السجل</h2>

            @if($logs->count() > 0)
                <div class="space-y-3">
                    @foreach($logs as $log)
                        <div class="log-card">
                            <div class="flex items-start gap-4">
                                <!-- Icon -->
                                <div class="w-12 h-12 rounded-lg flex items-center justify-center shrink-0
                                    {{ $log->action === 'created' ? 'bg-green-100 text-green-600' : '' }}
                                    {{ $log->action === 'updated' ? 'bg-blue-100 text-blue-600' : '' }}
                                    {{ $log->action === 'replaced' ? 'bg-purple-100 text-purple-600' : '' }}
                                    {{ $log->action === 'downloaded' ? 'bg-purple-100 text-purple-600' : '' }}
                                    {{ $log->action === 'deleted' ? 'bg-red-100 text-red-600' : '' }}">
                                    @if($log->action === 'created')
                                        <i class="fa-solid fa-upload text-xl"></i>
                                    @elseif($log->action === 'updated')
                                        <i class="fa-solid fa-edit text-xl"></i>
                                    @elseif($log->action === 'replaced')
                                        <i class="fa-solid fa-file-arrow-up text-xl"></i>
                                    @elseif($log->action === 'downloaded')
                                        <i class="fa-solid fa-download text-xl"></i>
                                    @elseif($log->action === 'deleted')
                                        <i class="fa-solid fa-trash text-xl"></i>
                                    @endif
                                </div>

                                <!-- Content -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1">
                                        <h3 class="font-bold text-gray-800">{{ $log->user->name }}</h3>
                                        <span class="action-badge
                                            {{ $log->action === 'created' ? 'bg-green-100 text-green-700' : '' }}
                                            {{ $log->action === 'updated' ? 'bg-blue-100 text-blue-700' : '' }}
                                            {{ $log->action === 'replaced' ? 'bg-purple-100 text-purple-700' : '' }}
                                            {{ $log->action === 'downloaded' ? 'bg-purple-100 text-purple-700' : '' }}
                                            {{ $log->action === 'deleted' ? 'bg-red-100 text-red-700' : '' }}">
                                            @if($log->action === 'created')
                                                رفع مستند
                                            @elseif($log->action === 'updated')
                                                تعديل مستند
                                            @elseif($log->action === 'replaced')
                                                استبدال ملف
                                            @elseif($log->action === 'downloaded')
                                                تحميل مستند
                                            @elseif($log->action === 'deleted')
                                                حذف مستند
                                            @endif
                                        </span>
                                    </div>
                                    
                                    <p class="text-sm text-gray-600 mb-2">
                                        <strong>المستند:</strong> 
                                        @if($log->document)
                                            <a href="{{ route('documents.download', $log->document) }}" class="text-[#00838f] hover:underline">
                                                {{ $log->document->name }}
                                            </a>
                                            <span class="text-gray-400 text-xs ml-2">
                                                ({{ $log->document->category_label ?? 'غير مصنف' }})
                                            </span>
                                        @else
                                            <span class="text-red-500">محذوف</span>
                                        @endif
                                    </p>
                                    
                                    @if($log->description)
                                        <p class="text-sm text-gray-600 mb-2">
                                            <i class="fa-solid fa-info-circle text-blue-500 mr-1"></i>
                                            {{ $log->description }}
                                        </p>
                                    @endif

                                    @if($log->action === 'replaced' && $log->old_values && $log->new_values)
                                        <div class="mt-2 p-3 bg-purple-50 border border-purple-200 rounded-lg text-sm">
                                            <p class="font-bold text-purple-800 mb-2">
                                                <i class="fa-solid fa-code-compare mr-1"></i>
                                                تفاصيل الاستبدال:
                                            </p>
                                            <div class="grid grid-cols-2 gap-3">
                                                <div>
                                                    <p class="text-xs text-gray-500 mb-1">الملف القديم:</p>
                                                    <p class="font-bold text-gray-700">{{ $log->old_values['file_name'] ?? 'N/A' }}</p>
                                                    <p class="text-xs text-gray-500">{{ formatBytes($log->old_values['file_size'] ?? 0) }}</p>
                                                    <p class="text-xs text-purple-600 font-bold">v{{ $log->old_values['version'] ?? 1 }}</p>
                                                </div>
                                                <div>
                                                    <p class="text-xs text-gray-500 mb-1">الملف الجديد:</p>
                                                    <p class="font-bold text-gray-700">{{ $log->new_values['file_name'] ?? 'N/A' }}</p>
                                                    <p class="text-xs text-gray-500">{{ formatBytes($log->new_values['file_size'] ?? 0) }}</p>
                                                    <p class="text-xs text-green-600 font-bold">v{{ $log->new_values['version'] ?? 1 }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if($log->action === 'updated' && $log->old_values && $log->new_values)
                                        <div class="mt-2 p-3 bg-gray-50 rounded-lg text-sm">
                                            <p class="font-bold text-gray-700 mb-2">
                                                <i class="fa-solid fa-pen-to-square mr-1"></i>
                                                التغييرات:
                                            </p>
                                            @foreach($log->new_values as $key => $newValue)
                                                @if(isset($log->old_values[$key]) && $log->old_values[$key] != $newValue)
                                                    <div class="mb-1">
                                                        <span class="text-gray-600">{{ ucfirst($key) }}:</span>
                                                        <span class="text-red-600 line-through">{{ $log->old_values[$key] }}</span>
                                                        <i class="fa-solid fa-arrow-left mx-2 text-gray-400"></i>
                                                        <span class="text-green-600 font-bold">{{ $newValue }}</span>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif

                                    <div class="flex items-center gap-4 mt-2 text-xs text-gray-500">
                                        <span><i class="fa-solid fa-clock mr-1"></i>{{ $log->created_at->format('Y/m/d H:i') }}</span>
                                        <span><i class="fa-solid fa-network-wired mr-1"></i>{{ $log->ip_address }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $logs->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fa-solid fa-history text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg">لا توجد سجلات</p>
                </div>
            @endif
        </div>
    </div>
@endsection
