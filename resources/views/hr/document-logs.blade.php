@extends('layouts.dashboard')

@section('title', 'سجل تعديلات المستندات')
@section('page_title', 'سجل تعديلات المستندات')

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
                                    {{ $log->action === 'downloaded' ? 'bg-purple-100 text-purple-600' : '' }}
                                    {{ $log->action === 'deleted' ? 'bg-red-100 text-red-600' : '' }}">
                                    @if($log->action === 'created')
                                        <i class="fa-solid fa-upload text-xl"></i>
                                    @elseif($log->action === 'updated')
                                        <i class="fa-solid fa-edit text-xl"></i>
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
                                            {{ $log->action === 'downloaded' ? 'bg-purple-100 text-purple-700' : '' }}
                                            {{ $log->action === 'deleted' ? 'bg-red-100 text-red-700' : '' }}">
                                            @if($log->action === 'created')
                                                رفع مستند
                                            @elseif($log->action === 'updated')
                                                تعديل مستند
                                            @elseif($log->action === 'downloaded')
                                                تحميل مستند
                                            @elseif($log->action === 'deleted')
                                                حذف مستند
                                            @endif
                                        </span>
                                    </div>
                                    
                                    <p class="text-sm text-gray-600 mb-2">
                                        <strong>المستند:</strong> {{ $log->document->name ?? 'محذوف' }}
                                    </p>
                                    
                                    @if($log->description)
                                        <p class="text-sm text-gray-600 mb-2">{{ $log->description }}</p>
                                    @endif

                                    @if($log->action === 'updated' && $log->old_values && $log->new_values)
                                        <div class="mt-2 p-3 bg-gray-50 rounded-lg text-sm">
                                            <p class="font-bold text-gray-700 mb-2">التغييرات:</p>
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
