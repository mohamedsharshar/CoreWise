@extends('layouts.dashboard')

@section('title', __('tasks.add_new_task'))
@section('page_title', __('tasks.add_new_task'))

@push('styles')
<style>
    .category-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .category-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px -5px rgba(0, 131, 143, 0.2);
    }
    .category-card.selected {
        transform: scale(1.05);
        box-shadow: 0 15px 30px -5px rgba(0, 131, 143, 0.3);
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-10">
        <div class="flex items-center justify-between mb-10">
            <h2 class="text-4xl font-bold text-gray-800">{{ __('tasks.add_new_task') }}</h2>
            <a href="{{ route('dashboard.jobs') }}" class="text-gray-500 hover:text-gray-700 transition">
                <i class="fa-solid fa-times text-3xl"></i>
            </a>
        </div>
        
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            
            <!-- Title -->
            <div class="mb-8">
                <label for="title" class="block text-base font-bold text-gray-700 mb-3">
                    <i class="fa-solid fa-heading text-[#00838f] ml-2"></i>
                    {{ __('tasks.task_title') }}
                </label>
                <input type="text" id="title" name="title" required
                       class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent text-lg transition"
                       placeholder="{{ __('tasks.enter_task_title') }}">
                @error('title')
                    <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span>
                @enderror
            </div>
            
            <!-- Description -->
            <div class="mb-8">
                <label for="description" class="block text-base font-bold text-gray-700 mb-3">
                    <i class="fa-solid fa-align-left text-[#00838f] ml-2"></i>
                    {{ __('tasks.description') }}
                </label>
                <textarea id="description" name="description" rows="6"
                          class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent text-base transition"
                          placeholder="{{ __('tasks.enter_detailed_description') }}"></textarea>
                @error('description')
                    <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <!-- Assigned To -->
                <div>
                    <label for="assigned_to" class="block text-base font-bold text-gray-700 mb-3">
                        <i class="fa-solid fa-user text-[#00838f] ml-2"></i>
                        {{ __('tasks.assigned_to') }}
                    </label>
                    <select id="assigned_to" name="assigned_to" required
                            class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent text-base transition">
                        <option value="">{{ __('tasks.choose_employee') }}</option>
                        @foreach(\App\Models\User::where('company_id', auth()->user()->company_id)->get() as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('assigned_to')
                        <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Priority -->
                <div>
                    <label for="priority" class="block text-base font-bold text-gray-700 mb-3">
                        <i class="fa-solid fa-flag text-[#00838f] ml-2"></i>
                        {{ __('tasks.priority') }}
                    </label>
                    <select id="priority" name="priority" required
                            class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent text-base transition">
                        <option value="low">🟢 {{ __('tasks.low') }}</option>
                        <option value="medium" selected>🟡 {{ __('tasks.medium') }}</option>
                        <option value="high">🟠 {{ __('tasks.high') }}</option>
                        <option value="urgent">🔴 {{ __('tasks.urgent') }}</option>
                    </select>
                    @error('priority')
                        <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Due Date -->
                <div>
                    <label for="due_date" class="block text-base font-bold text-gray-700 mb-3">
                        <i class="fa-solid fa-calendar text-[#00838f] ml-2"></i>
                        {{ __('tasks.due_date') }}
                    </label>
                    <input type="date" id="due_date" name="due_date" required
                           class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent text-base transition">
                    @error('due_date')
                        <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <!-- Category -->
            <div class="mb-10">
                <label class="block text-base font-bold text-gray-700 mb-4">
                    <i class="fa-solid fa-tag text-[#00838f] ml-2"></i>
                    {{ __('tasks.category') }}
                </label>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="backend" class="peer sr-only" checked>
                        <div class="category-card p-5 border-2 border-gray-200 rounded-xl text-center transition-all peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10 peer-checked:selected hover:shadow-lg">
                            <i class="fa-solid fa-server text-3xl text-purple-500 mb-3 transition-transform group-hover:scale-110"></i>
                            <p class="text-sm font-bold text-gray-700">Backend</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="frontend" class="peer sr-only">
                        <div class="category-card p-5 border-2 border-gray-200 rounded-xl text-center transition-all peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10 peer-checked:selected hover:shadow-lg">
                            <i class="fa-solid fa-layer-group text-3xl text-blue-500 mb-3 transition-transform group-hover:scale-110"></i>
                            <p class="text-sm font-bold text-gray-700">Frontend</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="bug" class="peer sr-only">
                        <div class="category-card p-5 border-2 border-gray-200 rounded-xl text-center transition-all peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10 peer-checked:selected hover:shadow-lg">
                            <i class="fa-solid fa-bug text-3xl text-red-500 mb-3 transition-transform group-hover:scale-110"></i>
                            <p class="text-sm font-bold text-gray-700">Bug</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="feature" class="peer sr-only">
                        <div class="category-card p-5 border-2 border-gray-200 rounded-xl text-center transition-all peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10 peer-checked:selected hover:shadow-lg">
                            <i class="fa-solid fa-star text-3xl text-yellow-500 mb-3 transition-transform group-hover:scale-110"></i>
                            <p class="text-sm font-bold text-gray-700">Feature</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="design" class="peer sr-only">
                        <div class="category-card p-5 border-2 border-gray-200 rounded-xl text-center transition-all peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10 peer-checked:selected hover:shadow-lg">
                            <i class="fa-solid fa-palette text-3xl text-pink-500 mb-3 transition-transform group-hover:scale-110"></i>
                            <p class="text-sm font-bold text-gray-700">Design</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="testing" class="peer sr-only">
                        <div class="category-card p-5 border-2 border-gray-200 rounded-xl text-center transition-all peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10 peer-checked:selected hover:shadow-lg">
                            <i class="fa-solid fa-flask text-3xl text-green-500 mb-3 transition-transform group-hover:scale-110"></i>
                            <p class="text-sm font-bold text-gray-700">Testing</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="documentation" class="peer sr-only">
                        <div class="category-card p-5 border-2 border-gray-200 rounded-xl text-center transition-all peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10 peer-checked:selected hover:shadow-lg">
                            <i class="fa-solid fa-book text-3xl text-indigo-500 mb-3 transition-transform group-hover:scale-110"></i>
                            <p class="text-sm font-bold text-gray-700">Documentation</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="security" class="peer sr-only">
                        <div class="category-card p-5 border-2 border-gray-200 rounded-xl text-center transition-all peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10 peer-checked:selected hover:shadow-lg">
                            <i class="fa-solid fa-shield text-3xl text-orange-500 mb-3 transition-transform group-hover:scale-110"></i>
                            <p class="text-sm font-bold text-gray-700">Security</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="database" class="peer sr-only">
                        <div class="category-card p-5 border-2 border-gray-200 rounded-xl text-center transition-all peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10 peer-checked:selected hover:shadow-lg">
                            <i class="fa-solid fa-database text-3xl text-teal-500 mb-3 transition-transform group-hover:scale-110"></i>
                            <p class="text-sm font-bold text-gray-700">Database</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="api" class="peer sr-only">
                        <div class="category-card p-5 border-2 border-gray-200 rounded-xl text-center transition-all peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10 peer-checked:selected hover:shadow-lg">
                            <i class="fa-solid fa-plug text-3xl text-cyan-500 mb-3 transition-transform group-hover:scale-110"></i>
                            <p class="text-sm font-bold text-gray-700">API</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="deployment" class="peer sr-only">
                        <div class="category-card p-5 border-2 border-gray-200 rounded-xl text-center transition-all peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10 peer-checked:selected hover:shadow-lg">
                            <i class="fa-solid fa-rocket text-3xl text-red-500 mb-3 transition-transform group-hover:scale-110"></i>
                            <p class="text-sm font-bold text-gray-700">Deployment</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="other" class="peer sr-only">
                        <div class="category-card p-5 border-2 border-gray-200 rounded-xl text-center transition-all peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10 peer-checked:selected hover:shadow-lg">
                            <i class="fa-solid fa-ellipsis text-3xl text-gray-500 mb-3 transition-transform group-hover:scale-110"></i>
                            <p class="text-sm font-bold text-gray-700">{{ __('tasks.other') }}</p>
                        </div>
                    </label>
                </div>
                @error('category')
                    <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span>
                @enderror
            </div>
            
            <!-- Subtasks Section -->
            <div class="mb-10">
                <div class="flex items-center justify-between mb-4">
                    <label class="block text-base font-bold text-gray-700">
                        <i class="fa-solid fa-list-check text-[#00838f] ml-2"></i>
                        {{ __('tasks.subtasks') }} <span class="text-sm text-gray-500 font-normal">({{ __('tasks.optional') }})</span>
                    </label>
                    <button type="button" id="addSubtaskBtn" class="bg-[#00838f] hover:bg-[#006064] text-white px-4 py-2 rounded-lg text-sm font-bold transition">
                        <i class="fa-solid fa-plus ml-1"></i>
                        {{ __('tasks.add_subtask') }}
                    </button>
                </div>
                
                <div id="subtasksContainer" class="space-y-3">
                    <!-- Subtasks will be added here dynamically -->
                </div>
            </div>
            
            <!-- Buttons -->
            <div class="flex items-center justify-between gap-4 pt-6 border-t border-gray-200">
                <button type="submit" class="bg-[#00838f] hover:bg-[#006064] text-white font-bold py-4 px-12 rounded-lg transition shadow-lg text-lg">
                    <i class="fa-solid fa-plus ml-2"></i>
                    إضافة المهمة
                </button>
                <a href="{{ route('dashboard.jobs') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-4 px-12 rounded-lg transition text-lg">
                    <i class="fa-solid fa-times ml-2"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
