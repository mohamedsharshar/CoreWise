@extends('layouts.dashboard')

@section('title', 'تفاصيل المتقدم')
@section('page_title', 'تفاصيل المتقدم')

@push('styles')
<style>
    .detail-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #f1f5f9;
    }
    .info-row {
        display: flex;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .info-row:last-child {
        border-bottom: none;
    }
    .info-label {
        font-weight: bold;
        color: #64748b;
        width: 150px;
        flex-shrink: 0;
    }
    .info-value {
        color: #1e293b;
        flex: 1;
    }
    .status-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .status-new { background: #dbeafe; color: #1e40af; }
    .status-reviewing { background: #fef3c7; color: #92400e; }
    .status-shortlisted { background: #d1fae5; color: #065f46; }
    .status-interview { background: #e0e7ff; color: #3730a3; }
    .status-rejected { background: #fee2e2; color: #991b1b; }
    .status-hired { background: #d1fae5; color: #065f46; }
</style>
@endpush

@section('content')
<div class="w-full max-w-4xl mx-auto px-4 py-6">
    
    <!-- Header -->
    <div class="detail-card mb-6">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-teal-400 to-teal-600 text-white flex items-center justify-center font-bold text-2xl">
                    {{ strtoupper(mb_substr($applicant->name, 0, 2)) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">{{ $applicant->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $applicant->position }}</p>
                </div>
            </div>
            <div>
                <span class="status-badge status-{{ $applicant->status }}">
                    @switch($applicant->status)
                        @case('new')
                            <i class="fa-solid fa-circle-dot"></i> جديد
                            @break
                        @case('reviewing')
                            <i class="fa-solid fa-eye"></i> قيد المراجعة
                            @break
                        @case('shortlisted')
                            <i class="fa-solid fa-star"></i> القائمة المختصرة
                            @break
                        @case('interview')
                            <i class="fa-solid fa-calendar"></i> مقابلة
                            @break
                        @case('rejected')
                            <i class="fa-solid fa-times"></i> مرفوض
                            @break
                        @case('hired')
                            <i class="fa-solid fa-check"></i> تم التوظيف
                            @break
                    @endswitch
                </span>
            </div>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('hr.ats.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                <i class="fa-solid fa-arrow-right ml-2"></i>
                رجوع
            </a>
            @if($applicant->resume_path)
            <a href="{{ route('hr.ats.resume', $applicant->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fa-solid fa-download ml-2"></i>
                تحميل السيرة الذاتية
            </a>
            @endif
            <button onclick="updateStatus()" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                <i class="fa-solid fa-edit ml-2"></i>
                تحديث الحالة
            </button>
        </div>
    </div>

    <!-- معلومات الاتصال -->
    <div class="detail-card mb-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">معلومات الاتصال</h3>
        <div class="info-row">
            <div class="info-label">البريد الإلكتروني:</div>
            <div class="info-value">
                <a href="mailto:{{ $applicant->email }}" class="text-teal-600 hover:underline">
                    {{ $applicant->email }}
                </a>
            </div>
        </div>
        <div class="info-row">
            <div class="info-label">الهاتف:</div>
            <div class="info-value num-font">
                @if($applicant->phone)
                    <a href="tel:{{ $applicant->phone }}" class="text-teal-600 hover:underline">
                        {{ $applicant->phone }}
                    </a>
                @else
                    <span class="text-gray-400">غير متوفر</span>
                @endif
            </div>
        </div>
    </div>

    <!-- معلومات التقديم -->
    <div class="detail-card mb-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">معلومات التقديم</h3>
        <div class="info-row">
            <div class="info-label">الوظيفة المتقدم لها:</div>
            <div class="info-value font-bold">{{ $applicant->position }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">تاريخ التقديم:</div>
            <div class="info-value num-font">
                {{ $applicant->applied_at ? $applicant->applied_at->format('d/m/Y h:i A') : '-' }}
            </div>
        </div>
        <div class="info-row">
            <div class="info-label">المصدر:</div>
            <div class="info-value">
                <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-bold">
                    {{ $applicant->source }}
                </span>
            </div>
        </div>
        @if($applicant->reviewed_at)
        <div class="info-row">
            <div class="info-label">تاريخ المراجعة:</div>
            <div class="info-value num-font">
                {{ $applicant->reviewed_at->format('d/m/Y h:i A') }}
            </div>
        </div>
        @endif
        @if($applicant->reviewer)
        <div class="info-row">
            <div class="info-label">تمت المراجعة بواسطة:</div>
            <div class="info-value">{{ $applicant->reviewer->name }}</div>
        </div>
        @endif
    </div>

    <!-- تحليل الذكاء الاصطناعي -->
    @if($applicant->ai_score > 0)
    <div class="detail-card mb-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">
            <i class="fa-solid fa-robot text-purple-600 ml-2"></i>
            تحليل الذكاء الاصطناعي
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-4 text-center">
                <p class="text-sm text-gray-600 mb-2">التقييم العام</p>
                <div class="text-4xl font-bold text-purple-600 num-font">{{ $applicant->ai_score }}</div>
                <p class="text-xs text-gray-500 mt-1">من 100</p>
            </div>
            
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4 text-center">
                <p class="text-sm text-gray-600 mb-2">نسبة التطابق</p>
                <div class="text-4xl font-bold text-blue-600 num-font">{{ $applicant->match_percentage }}%</div>
                <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                    <div class="h-2 rounded-full bg-blue-600" style="width: {{ $applicant->match_percentage }}%"></div>
                </div>
            </div>
            
            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-4 text-center">
                <p class="text-sm text-gray-600 mb-2">سنوات الخبرة</p>
                <div class="text-4xl font-bold text-green-600 num-font">{{ $applicant->experience_years }}</div>
                <p class="text-xs text-gray-500 mt-1">سنة</p>
            </div>
        </div>

        @if($applicant->skills && count($applicant->skills) > 0)
        <div class="mb-4">
            <p class="text-sm font-bold text-gray-700 mb-2">المهارات المكتشفة:</p>
            <div class="flex flex-wrap gap-2">
                @foreach($applicant->skills as $skill)
                <span class="px-3 py-1 bg-teal-100 text-teal-700 rounded-full text-xs font-bold">
                    {{ $skill }}
                </span>
                @endforeach
            </div>
        </div>
        @endif

        @if($applicant->education)
        <div class="info-row">
            <div class="info-label">المؤهل التعليمي:</div>
            <div class="info-value">{{ $applicant->education }}</div>
        </div>
        @endif

        @if($applicant->ai_analysis)
        <div class="mt-4 p-4 bg-gray-50 rounded-lg">
            <p class="text-xs text-gray-500 mb-2">تفاصيل التحليل:</p>
            <pre class="text-xs text-gray-600 whitespace-pre-wrap">{{ json_encode($applicant->ai_analysis, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </div>
        @endif
    </div>
    @endif

    <!-- رسالة التغطية -->
    @if($applicant->cover_letter)
    <div class="detail-card mb-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">رسالة التغطية</h3>
        <div class="text-gray-700 leading-relaxed whitespace-pre-wrap">
            {{ $applicant->cover_letter }}
        </div>
    </div>
    @endif

    <!-- الملاحظات -->
    @if($applicant->notes)
    <div class="detail-card mb-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">ملاحظات</h3>
        <div class="text-gray-700 leading-relaxed whitespace-pre-wrap">
            {{ $applicant->notes }}
        </div>
    </div>
    @endif

</div>

<!-- Modal لتحديث الحالة -->
<div id="statusModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
        <h3 class="text-lg font-bold text-gray-800 mb-4">تحديث حالة المتقدم</h3>
        <form id="statusForm">
            <div class="mb-4">
                <label class="block text-sm font-bold text-gray-700 mb-2">الحالة</label>
                <select id="newStatus" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                    <option value="new" {{ $applicant->status == 'new' ? 'selected' : '' }}>جديد</option>
                    <option value="reviewing" {{ $applicant->status == 'reviewing' ? 'selected' : '' }}>قيد المراجعة</option>
                    <option value="shortlisted" {{ $applicant->status == 'shortlisted' ? 'selected' : '' }}>القائمة المختصرة</option>
                    <option value="interview" {{ $applicant->status == 'interview' ? 'selected' : '' }}>مقابلة</option>
                    <option value="rejected" {{ $applicant->status == 'rejected' ? 'selected' : '' }}>مرفوض</option>
                    <option value="hired" {{ $applicant->status == 'hired' ? 'selected' : '' }}>تم التوظيف</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold text-gray-700 mb-2">ملاحظات</label>
                <textarea id="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">{{ $applicant->notes }}</textarea>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition">
                    حفظ
                </button>
                <button type="button" onclick="closeModal()" class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                    إلغاء
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function updateStatus() {
    document.getElementById('statusModal').classList.remove('hidden');
    document.getElementById('statusModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('statusModal').classList.add('hidden');
    document.getElementById('statusModal').classList.remove('flex');
}

document.getElementById('statusForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const status = document.getElementById('newStatus').value;
    const notes = document.getElementById('notes').value;
    
    try {
        const response = await fetch(`/dashboard/hr/ats/{{ $applicant->id }}/status`, {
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
            alert('حدث خطأ في تحديث الحالة');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('حدث خطأ في تحديث الحالة');
    }
});
</script>
@endpush
@endsection
