@extends('layouts.dashboard')

@section('title', 'نظام تتبع المرشحين - ATS')
@section('page_title', 'نظام تتبع المرشحين (ATS)')

@section('content')
<div class="ats-kanban-wrapper">
    {{-- Header --}}
    <div class="ats-kanban-header">
        <div class="flex items-center gap-3">
            <h2 class="text-2xl font-bold text-gray-800">نظام تتبع المرشحين (ATS)</h2>
            <span class="bg-teal-50 text-[#00838f] text-xs font-bold px-3 py-1 rounded-full border border-teal-100 flex items-center gap-1">
                <i class="fa-solid fa-wand-magic-sparkles"></i> تحليل الذكاء الاصطناعي مفعل
            </span>
        </div>
        <div class="flex items-center gap-4">
            <button onclick="location.reload()" class="flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-xs font-bold hover:bg-gray-200 transition">
                <i class="fa-solid fa-refresh"></i> تحديث
            </button>
            <div class="h-8 w-px bg-gray-200 mx-2"></div>
            <button class="bg-[#00838f] hover:bg-[#006064] text-white px-5 py-2.5 rounded-lg font-bold shadow-md transition flex items-center gap-2 text-sm">
                <i class="fa-solid fa-plus"></i> إضافة مرشح
            </button>
        </div>
    </div>

    {{-- Filters Bar --}}
    <div class="ats-filters-bar">
        <div class="relative">
            <select class="pl-8 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm font-bold text-gray-600 focus:ring-[#00838f] focus:border-[#00838f] appearance-none cursor-pointer">
                <option>Senior UX Designer</option>
                <option>Backend Developer (Laravel)</option>
                <option>HR Specialist</option>
            </select>
            <i class="fa-solid fa-chevron-down absolute left-3 top-3 text-gray-400 text-xs pointer-events-none"></i>
        </div>
        <div class="flex -space-x-2 space-x-reverse ml-4">
            <img class="w-8 h-8 rounded-full border-2 border-white" src="https://i.pravatar.cc/150?img=12" title="Recruiter">
            <img class="w-8 h-8 rounded-full border-2 border-white" src="https://i.pravatar.cc/150?img=32" title="Hiring Manager">
            <button class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 border-2 border-white text-xs">
                <i class="fa-solid fa-plus"></i>
            </button>
        </div>
        <div class="mr-auto flex gap-2">
            <button class="text-gray-400 hover:text-[#00838f] p-2">
                <i class="fa-solid fa-list"></i>
            </button>
            <button class="text-[#00838f] bg-teal-50 p-2 rounded-lg">
                <i class="fa-solid fa-border-all"></i>
            </button>
        </div>
    </div>

    {{-- Kanban Board --}}
    <div class="ats-kanban-board">
        {{-- Column 1: New Applied --}}
        <div class="kanban-col">
            <div class="kanban-header">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                    <h3 class="font-bold text-gray-700 text-sm">متقدم جديد</h3>
                    <span class="bg-white px-2 py-0.5 rounded text-xs font-bold text-gray-500 shadow-sm" id="new-count">{{ $candidates['new']->count() }}</span>
                </div>
                <button class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-ellipsis"></i>
                </button>
            </div>
            <div class="kanban-body" ondrop="handleDrop(event, 'new')" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                @forelse($candidates['new'] as $candidate)
                <div class="candidate-card" draggable="true" data-candidate-id="{{ $candidate->id }}" ondragstart="handleDragStart(event)" ondragend="handleDragEnd(event)">
                    @if($candidate->ai_score)
                    <div class="ai-score {{ $candidate->ai_score >= 80 ? 'score-high' : 'score-med' }}">
                        <i class="fa-solid fa-wand-magic-sparkles text-xs"></i> {{ $candidate->ai_score }}%
                    </div>
                    @endif
                    <div class="flex items-center gap-3 mb-3 {{ $candidate->ai_score ? 'mt-4' : '' }}">
                        @if($candidate->resume_path)
                        <img src="https://i.pravatar.cc/150?img={{ $candidate->id }}" class="w-10 h-10 rounded-full object-cover border border-gray-100">
                        @else
                        <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm">
                            {{ strtoupper(mb_substr($candidate->name, 0, 2)) }}
                        </div>
                        @endif
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">{{ $candidate->name }}</h4>
                            <p class="text-xs text-gray-500">{{ $candidate->position }}</p>
                        </div>
                    </div>
                    @if($candidate->skills && is_array($candidate->skills))
                    <div class="flex gap-2 mb-3 flex-wrap">
                        @foreach(array_slice($candidate->skills, 0, 3) as $skill)
                        <span class="px-2 py-1 bg-gray-50 text-gray-500 text-[10px] rounded border border-gray-100">{{ $skill }}</span>
                        @endforeach
                    </div>
                    @endif
                    <div class="flex justify-between items-center text-xs text-gray-400 border-t border-gray-50 pt-2">
                        <span class="num-font">{{ $candidate->applied_at ? $candidate->applied_at->diffForHumans() : 'منذ يوم' }}</span>
                        <div class="flex gap-2">
                            <button onclick="viewCandidate({{ $candidate->id }})" class="hover:text-[#00838f]">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                            @if($candidate->resume_path)
                            <a href="{{ route('hr.ats.resume', $candidate->id) }}" class="hover:text-[#00838f]">
                                <i class="fa-solid fa-file-pdf"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-gray-400 text-sm">
                    <i class="fa-solid fa-inbox text-2xl mb-2"></i>
                    <p>لا يوجد متقدمين جدد</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Column 2: AI Screening --}}
        <div class="kanban-col">
            <div class="kanban-header">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-purple-500"></div>
                    <h3 class="font-bold text-gray-700 text-sm">فرز ذكي (AI Screening)</h3>
                    <span class="bg-white px-2 py-0.5 rounded text-xs font-bold text-gray-500 shadow-sm">{{ $candidates['reviewing']->count() }}</span>
                </div>
                <button class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-ellipsis"></i>
                </button>
            </div>
            <div class="kanban-body" ondrop="handleDrop(event, 'reviewing')" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                @forelse($candidates['reviewing'] as $candidate)
                <div class="candidate-card border-l-4 border-l-purple-500" draggable="true" data-candidate-id="{{ $candidate->id }}" ondragstart="handleDragStart(event)" ondragend="handleDragEnd(event)">
                    @if($candidate->ai_score)
                    <div class="ai-score {{ $candidate->ai_score >= 80 ? 'score-high' : 'score-med' }}">
                        <i class="fa-solid fa-wand-magic-sparkles text-xs"></i> {{ $candidate->ai_score }}%
                    </div>
                    @endif
                    <div class="flex items-center gap-3 mb-3 {{ $candidate->ai_score ? 'mt-4' : '' }}">
                        <img src="https://i.pravatar.cc/150?img={{ $candidate->id }}" class="w-10 h-10 rounded-full object-cover border border-gray-100">
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">{{ $candidate->name }}</h4>
                            <p class="text-xs text-gray-500">{{ $candidate->position }}</p>
                        </div>
                    </div>
                    @if($candidate->ai_analysis && isset($candidate->ai_analysis['summary']))
                    <p class="text-xs text-green-600 bg-green-50 p-2 rounded mb-2 leading-relaxed">
                        <i class="fa-solid fa-check-circle"></i> {{ Str::limit($candidate->ai_analysis['summary'], 80) }}
                    </p>
                    @endif
                    <div class="flex justify-between items-center text-xs text-gray-400 border-t border-gray-50 pt-2">
                        <span class="num-font">{{ $candidate->reviewed_at ? $candidate->reviewed_at->diffForHumans() : '-' }}</span>
                        <button onclick="viewAnalysis({{ $candidate->id }})" class="text-purple-600 font-bold hover:underline">عرض التحليل</button>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-gray-400 text-sm">
                    <i class="fa-solid fa-inbox text-2xl mb-2"></i>
                    <p>لا يوجد مرشحين قيد المراجعة</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Column 3: Interview --}}
        <div class="kanban-col">
            <div class="kanban-header">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-orange-500"></div>
                    <h3 class="font-bold text-gray-700 text-sm">مقابلة أولية</h3>
                    <span class="bg-white px-2 py-0.5 rounded text-xs font-bold text-gray-500 shadow-sm">{{ $candidates['interview']->count() }}</span>
                </div>
                <button class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-ellipsis"></i>
                </button>
            </div>
            <div class="kanban-body" ondrop="handleDrop(event, 'interview')" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                @forelse($candidates['interview'] as $candidate)
                <div class="candidate-card" draggable="true" data-candidate-id="{{ $candidate->id }}" ondragstart="handleDragStart(event)" ondragend="handleDragEnd(event)">
                    <div class="flex items-center gap-3 mb-3">
                        <img src="https://i.pravatar.cc/150?img={{ $candidate->id }}" class="w-10 h-10 rounded-full object-cover border border-gray-100">
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">{{ $candidate->name }}</h4>
                            <p class="text-xs text-gray-500">{{ $candidate->position }}</p>
                        </div>
                    </div>
                    <div class="bg-orange-50 p-2 rounded border border-orange-100 mb-2">
                        <div class="flex items-center gap-2 text-xs font-bold text-orange-700 mb-1">
                            <i class="fa-regular fa-calendar"></i>
                            <span class="num-font">{{ $candidate->reviewed_at ? $candidate->reviewed_at->format('d/m/Y H:i') : 'لم يتم الجدولة' }}</span>
                        </div>
                        <p class="text-[10px] text-orange-600">
                            @if($candidate->reviewed_at)
                                مقابلة مجدولة
                            @else
                                في انتظار جدولة المقابلة
                            @endif
                        </p>
                    </div>
                    <button onclick="scheduleInterview({{ $candidate->id }})" class="w-full mt-2 bg-orange-100 border border-orange-200 text-orange-700 text-xs font-bold py-1.5 rounded hover:bg-orange-200">
                        <i class="fa-solid fa-calendar-plus"></i> جدولة مقابلة
                    </button>
                </div>
                @empty
                <div class="text-center py-8 text-gray-400 text-sm">
                    <i class="fa-solid fa-inbox text-2xl mb-2"></i>
                    <p>لا يوجد مقابلات مجدولة</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Column 4: Offer --}}
        <div class="kanban-col">
            <div class="kanban-header">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-teal-500"></div>
                    <h3 class="font-bold text-gray-700 text-sm">عرض عمل</h3>
                    <span class="bg-white px-2 py-0.5 rounded text-xs font-bold text-gray-500 shadow-sm">{{ $candidates['shortlisted']->count() }}</span>
                </div>
                <button class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-ellipsis"></i>
                </button>
            </div>
            <div class="kanban-body" ondrop="handleDrop(event, 'shortlisted')" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                @forelse($candidates['shortlisted'] as $candidate)
                <div class="candidate-card border-l-4 border-l-teal-500" draggable="true" data-candidate-id="{{ $candidate->id }}" ondragstart="handleDragStart(event)" ondragend="handleDragEnd(event)">
                    <div class="flex items-center gap-3 mb-3">
                        <img src="https://i.pravatar.cc/150?img={{ $candidate->id }}" class="w-10 h-10 rounded-full object-cover border border-gray-100">
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">{{ $candidate->name }}</h4>
                            <p class="text-xs text-gray-500">{{ $candidate->position }}</p>
                        </div>
                    </div>
                    @if($candidate->ai_score)
                    <div class="bg-teal-50 p-2 rounded border border-teal-100 mb-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-teal-700 font-bold">تقييم AI</span>
                            <span class="text-teal-900 font-bold num-font">{{ $candidate->ai_score }}%</span>
                        </div>
                    </div>
                    @endif
                </div>
                @empty
                <div class="bg-white/30 rounded-lg border-2 border-dashed border-gray-200 flex items-center justify-center h-full">
                    <p class="text-xs text-gray-400 font-bold">اسحب هنا</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Column 5: Hired --}}
        <div class="kanban-col">
            <div class="kanban-header">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                    <h3 class="font-bold text-gray-700 text-sm">تم التعيين</h3>
                    <span class="bg-white px-2 py-0.5 rounded text-xs font-bold text-gray-500 shadow-sm">{{ $candidates['hired']->count() }}</span>
                </div>
                <button class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-ellipsis"></i>
                </button>
            </div>
            <div class="kanban-body" ondrop="handleDrop(event, 'hired')" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                @forelse($candidates['hired'] as $candidate)
                <div class="candidate-card border-green-200 bg-green-50/50" draggable="true" data-candidate-id="{{ $candidate->id }}" ondragstart="handleDragStart(event)" ondragend="handleDragEnd(event)">
                    <div class="flex items-center gap-3 mb-2">
                        <img src="https://i.pravatar.cc/150?img={{ $candidate->id }}" class="w-10 h-10 rounded-full object-cover border-2 border-green-200">
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">{{ $candidate->name }}</h4>
                            <span class="text-[10px] bg-green-200 text-green-800 px-2 py-0.5 rounded-full font-bold">موظف جديد</span>
                        </div>
                    </div>
                    <button class="w-full mt-2 bg-white border border-green-200 text-green-700 text-xs font-bold py-1.5 rounded hover:bg-green-50">
                        بدء تهيئة الموظف (Onboarding)
                    </button>
                </div>
                @empty
                <div class="text-center py-8 text-gray-400 text-sm">
                    <i class="fa-solid fa-inbox text-2xl mb-2"></i>
                    <p>لا يوجد موظفين جدد</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    :root {
        --color-primary: #00838f;
        --color-bg-light: #f3f6fc;
        --color-text: #1e293b;
    }

    body {
        font-family: 'Almarai', sans-serif;
        background-color: var(--color-bg-light);
        color: var(--color-text);
    }

    .num-font {
        font-family: 'Inter', sans-serif;
    }

    /* Kanban Wrapper */
    .ats-kanban-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        height: calc(100vh - 120px);
    }

    /* Header */
    .ats-kanban-header {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
    }

    /* Filters Bar */
    .ats-filters-bar {
        background: white;
        border-radius: 16px;
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
    }

    /* Kanban Board */
    .ats-kanban-board {
        flex: 1;
        overflow-x: auto;
        overflow-y: hidden;
        display: flex;
        gap: 1.5rem;
        padding-bottom: 1rem;
    }

    /* Kanban Column */
    .kanban-col {
        background: #f1f5f9;
        border-radius: 16px;
        padding: 16px;
        min-width: 280px;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .kanban-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e2e8f0;
    }

    .kanban-body {
        flex: 1;
        overflow-y: auto;
        padding-right: 4px;
    }

    /* Candidate Card */
    .candidate-card {
        background: white;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.03);
        border: 1px solid transparent;
        transition: all 0.2s;
        cursor: grab;
        position: relative;
        overflow: hidden;
    }

    .candidate-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.05);
        border-color: #cbd5e1;
    }

    .candidate-card:active {
        cursor: grabbing;
    }

    /* AI Score Badge */
    .ai-score {
        position: absolute;
        top: 12px;
        left: 12px;
        font-size: 0.7rem;
        font-weight: bold;
        font-family: 'Inter';
        padding: 2px 8px;
        border-radius: 9999px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .score-high {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }

    .score-med {
        background: #fffbeb;
        color: #d97706;
        border: 1px solid #fde68a;
    }

    /* Scrollbar */
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    ::-webkit-scrollbar-track {
        background: transparent;
    }

    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }
</style>
@endpush

@push('scripts')
<script>
let draggedElement = null;
let draggedCandidateId = null;

// Drag and Drop Functions
function handleDragStart(e) {
    draggedElement = e.target;
    draggedCandidateId = e.target.dataset.candidateId;
    e.target.style.opacity = '0.5';
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/html', e.target.innerHTML);
}

function handleDragEnd(e) {
    e.target.style.opacity = '1';
}

function handleDragOver(e) {
    if (e.preventDefault) {
        e.preventDefault();
    }
    e.dataTransfer.dropEffect = 'move';
    e.currentTarget.classList.add('bg-blue-50');
    return false;
}

function handleDragLeave(e) {
    e.currentTarget.classList.remove('bg-blue-50');
}

async function handleDrop(e, newStatus) {
    if (e.stopPropagation) {
        e.stopPropagation();
    }
    e.preventDefault();
    e.currentTarget.classList.remove('bg-blue-50');
    
    if (!draggedCandidateId) return false;
    
    // Update candidate status
    try {
        const response = await fetch(`/dashboard/hr/ats/${draggedCandidateId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                status: newStatus
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Reload page to show updated status
            location.reload();
        } else {
            alert('حدث خطأ في تحديث الحالة');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('حدث خطأ في تحديث الحالة');
    }
    
    return false;
}

// Schedule Interview
function scheduleInterview(candidateId) {
    const datetime = prompt('أدخل تاريخ ووقت المقابلة (مثال: 2024-02-25 10:00)');
    
    if (!datetime) return;
    
    fetch(`/dashboard/hr/ats/${candidateId}/schedule-interview`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            interview_datetime: datetime
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('تم جدولة المقابلة بنجاح!');
            location.reload();
        } else {
            alert(data.message || 'حدث خطأ');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('حدث خطأ في جدولة المقابلة');
    });
}

function viewCandidate(id) {
    window.location.href = `/dashboard/hr/ats/${id}`;
}

function viewAnalysis(id) {
    window.location.href = `/dashboard/hr/ats/${id}`;
}
</script>
@endpush
