@extends('layouts.public')

@section('content')

<!-- Header -->
<div class="gradient-bg text-white py-12">
    <div class="max-w-4xl mx-auto px-4">
        <div class="mb-4">
            <a href="{{ route('careers.index') }}" class="text-white hover:underline inline-flex items-center">
                <i class="fa-solid fa-arrow-right ml-2"></i>
                العودة إلى الوظائف
            </a>
        </div>
        <h1 class="text-4xl font-bold mb-2">{{ $job->title }}</h1>
        <p class="text-lg opacity-90">
            <i class="fa-solid fa-calendar ml-2"></i>
            نُشرت {{ $job->created_at ? $job->created_at->diffForHumans() : 'منذ فترة' }}
        </p>
    </div>
</div>

<!-- Job Details -->
<div class="max-w-4xl mx-auto px-4 py-12">
    
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        
        <!-- Job Description -->
        <div class="p-8 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">
                <i class="fa-solid fa-file-lines text-teal-600 ml-2"></i>
                وصف الوظيفة
            </h2>
            <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                {{ $job->description }}
            </div>
        </div>
        
        <!-- Job Requirements -->
        @if($job->requirements)
        <div class="p-8 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">
                <i class="fa-solid fa-list-check text-teal-600 ml-2"></i>
                المتطلبات
            </h2>
            <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                {{ $job->requirements }}
            </div>
        </div>
        @endif
        
        <!-- Apply Section -->
        <div class="p-8 bg-gradient-to-br from-teal-50 to-blue-50">
            <div class="text-center">
                <h3 class="text-2xl font-bold text-gray-800 mb-3">هل أنت مهتم بهذه الوظيفة؟</h3>
                <p class="text-gray-600 mb-6">قدم طلبك الآن وسيتم تحليل سيرتك الذاتية تلقائياً باستخدام الذكاء الاصطناعي</p>
                
                <a href="{{ route('public.apply', $job->id) }}" 
                   class="inline-block gradient-bg text-white px-8 py-4 rounded-lg font-bold text-lg hover:opacity-90 transition">
                    <i class="fa-solid fa-paper-plane ml-2"></i>
                    تقدم للوظيفة الآن
                </a>
            </div>
        </div>
        
    </div>
    
</div>

<style>
    .gradient-bg {
        background: linear-gradient(135deg, #00838f 0%, #006064 100%);
    }
</style>

@endsection
