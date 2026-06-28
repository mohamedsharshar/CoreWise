@extends('layouts.dashboard')

@section('title', 'تعديل المهمة')
@section('page_title', 'تعديل المهمة')

@push('styles')
<style>
    .category-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }
    .category-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -5px rgba(0, 131, 143, 0.2);
    }
    input[type="radio"]:checked + .category-card {
        border-color: #00838f !important;
        background-color: rgba(0, 131, 143, 0.1) !important;
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.2);
        transform: scale(1.02);
    }
    input[type="radio"]:checked + .category-card::before {
        content: '';
        position: absolute;
        top: -3px;
        left: -3px;
        right: -3px;
        bottom: -3px;
        border: 2px solid #00838f;
        border-radius: 0.5rem;
        pointer-events: none;
    }
</style>
@endpush

@section('content')
<div class="max-w-6xl mx-auto py-4">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">تعديل المهمة</h2>
            <a href="{{ route('dashboard.jobs') }}" class="text-gray-500 hover:text-gray-700 transition">
                <i class="fa-solid fa-times text-2xl"></i>
            </a>
        </div>
        
        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Title -->
            <div class="mb-5">
                <label for="title" class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa-solid fa-heading text-[#00838f] ml-1"></i>
                    عنوان المهمة (عربي)
                </label>
                <input type="text" id="title_ar" name="title[ar]" value="{{ old('title.ar', $task->getTranslation('title', 'ar', false) ?? '') }}" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition"
                       placeholder="أدخل عنوان المهمة (عربي)">
                @error('title.ar')
                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-5">
                <label for="title" class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa-solid fa-heading text-[#00838f] ml-1"></i>
                    عنوان المهمة (English)
                </label>
                <input type="text" id="title_en" name="title[en]" value="{{ old('title.en', $task->getTranslation('title', 'en', false) ?? '') }}" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition"
                       placeholder="أدخل عنوان المهمة (English)">
                @error('title.en')
                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            
            <!-- Description -->
            <div class="mb-5">
                <label for="description" class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa-solid fa-align-left text-[#00838f] ml-1"></i>
                    الوصف (عربي)
                </label>
                <textarea id="description_ar" name="description[ar]" rows="4"
                          class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition"
                          placeholder="أدخل وصف تفصيلي للمهمة (عربي)">{{ old('description.ar', $task->getTranslation('description', 'ar', false) ?? '') }}</textarea>
                @error('description.ar')
                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-5">
                <label for="description" class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa-solid fa-align-left text-[#00838f] ml-1"></i>
                    الوصف (English)
                </label>
                <textarea id="description_en" name="description[en]" rows="4"
                          class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition"
                          placeholder="أدخل وصف تفصيلي للمهمة (English)">{{ old('description.en', $task->getTranslation('description', 'en', false) ?? '') }}</textarea>
                @error('description.en')
                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
                <!-- Assigned To -->
                <div>
                    <label for="assigned_to" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fa-solid fa-user text-[#00838f] ml-1"></i>
                        تعيين إلى
                    </label>
                    <select id="assigned_to" name="assigned_to" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                        @foreach(\App\Models\User::where('company_id', auth()->user()->company_id)->get() as $user)
                            <option value="{{ $user->id }}" {{ $task->assigned_to == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('assigned_to')
                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Priority -->
                <div>
                    <label for="priority" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fa-solid fa-flag text-[#00838f] ml-1"></i>
                        الأولوية
                    </label>
                    <select id="priority" name="priority" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                        <option value="low" {{ $task->priority == 'low' ? 'selected' : '' }}>منخفضة</option>
                        <option value="medium" {{ $task->priority == 'medium' ? 'selected' : '' }}>متوسطة</option>
                        <option value="high" {{ $task->priority == 'high' ? 'selected' : '' }}>عالية</option>
                        <option value="urgent" {{ $task->priority == 'urgent' ? 'selected' : '' }}>عاجلة</option>
                    </select>
                    @error('priority')
                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Due Date -->
                <div>
                    <label for="due_date" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fa-solid fa-calendar text-[#00838f] ml-1"></i>
                        تاريخ الاستحقاق
                    </label>
                    <input type="date" id="due_date" name="due_date" value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    @error('due_date')
                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <!-- Category -->
            <div class="mb-8">
                <label class="block text-sm font-bold text-gray-700 mb-3">
                    <i class="fa-solid fa-tag text-[#00838f] ml-1"></i>
                    الفئة
                </label>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="backend" class="peer sr-only" {{ $task->category == 'backend' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-server text-2xl text-purple-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Backend</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="frontend" class="peer sr-only" {{ $task->category == 'frontend' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-layer-group text-2xl text-blue-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Frontend</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="bug" class="peer sr-only" {{ $task->category == 'bug' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-bug text-2xl text-red-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Bug</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="feature" class="peer sr-only" {{ $task->category == 'feature' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-star text-2xl text-yellow-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Feature</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="design" class="peer sr-only" {{ $task->category == 'design' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-palette text-2xl text-pink-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Design</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="testing" class="peer sr-only" {{ $task->category == 'testing' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-flask text-2xl text-green-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Testing</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="documentation" class="peer sr-only" {{ $task->category == 'documentation' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-book text-2xl text-indigo-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Documentation</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="security" class="peer sr-only" {{ $task->category == 'security' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-shield text-2xl text-orange-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Security</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="database" class="peer sr-only" {{ $task->category == 'database' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-database text-2xl text-teal-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Database</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="api" class="peer sr-only" {{ $task->category == 'api' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-plug text-2xl text-cyan-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">API</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="deployment" class="peer sr-only" {{ $task->category == 'deployment' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-rocket text-2xl text-red-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Deployment</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="other" class="peer sr-only" {{ $task->category == 'other' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-ellipsis text-2xl text-gray-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">أخرى</p>
                        </div>
                    </label>
                </div>
                @error('category')
                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                @enderror
            </div>
            
            <!-- Status -->
            <div class="mb-6">
                <label for="status" class="block text-sm font-bold text-gray-700 mb-2">الحالة</label>
                <select id="status" name="status"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    <option value="todo" {{ $task->status == 'todo' ? 'selected' : '' }}>قيد الانتظار</option>
                    <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>قيد التنفيذ</option>
                    <option value="review" {{ $task->status == 'review' ? 'selected' : '' }}>قيد المراجعة</option>
                    <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>مكتملة</option>
                </select>
                @error('status')
                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                @enderror
            </div>
            
            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 pt-6 border-t border-gray-200">
                <button type="submit" class="bg-[#00838f] hover:bg-[#006064] text-white font-bold py-3 px-12 rounded-lg transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 w-full sm:w-auto">
                    <i class="fa-solid fa-save ml-2"></i>
                    حفظ التعديلات
                </button>
                <a href="{{ route('dashboard.jobs') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-3 px-12 rounded-lg transition hover:shadow-md text-center w-full sm:w-auto">
                    <i class="fa-solid fa-times ml-2"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

