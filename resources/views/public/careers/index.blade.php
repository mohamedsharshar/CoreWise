@extends('layouts.public')

@section('title', __('home.careers.title'))

@section('content')

<!-- Header -->
<div class="gradient-bg text-white py-16">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center">
            <h1 class="text-5xl font-bold mb-4">
                <i class="fa-solid fa-briefcase {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}"></i>
                {{ __('home.careers.title') }}
            </h1>
            <p class="text-xl opacity-90">{{ __('home.careers.subtitle') }}</p>
        </div>
    </div>
</div>

<!-- Jobs List -->
<div class="max-w-6xl mx-auto px-4 py-12">

    @if($jobs->isEmpty())
    <!-- No Jobs Available -->
    <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
        <i class="fa-solid fa-briefcase text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ __('home.careers.no_jobs_title') }}</h3>
        <p class="text-gray-600">{{ __('home.careers.no_jobs_desc') }}</p>
    </div>
    @else

    <!-- Jobs Grid -->
    <div class="grid md:grid-cols-2 gap-6">
        @foreach($jobs as $job)
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow overflow-hidden">
            <div class="p-6">
                <!-- Job Title -->
                <h3 class="text-2xl font-bold text-gray-800 mb-3">
                    {{ $job->title }}
                </h3>

                <!-- Job Description -->
                <p class="text-gray-600 mb-4 line-clamp-3">
                    {{ Str::limit($job->description, 150) }}
                </p>

                <!-- Job Meta -->
                <div class="flex items-center gap-4 text-sm text-gray-500 mb-4">
                    <span>
                        <i class="fa-solid fa-calendar {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                        {{ $job->created_at ? $job->created_at->diffForHumans() : __('home.careers.time_ago_fallback') }}
                    </span>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3">
                    <a href="{{ route('careers.job', $job->id) }}"
                        class="flex-1 bg-white border-2 border-[#0a6270] text-[#0a6270] px-6 py-3 rounded-lg font-bold text-center hover:bg-[#0a6270] hover:text-white transition">
                        <i class="fa-solid fa-eye {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('home.careers.view_details') }}
                    </a>
                    <a href="{{ route('public.apply', $job->id) }}"
                        class="flex-1 gradient-bg text-white px-6 py-3 rounded-lg font-bold text-center hover:opacity-90 transition">
                        <i class="fa-solid fa-paper-plane {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('home.careers.apply_now') }}
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @endif

</div>

<style>
    .gradient-bg {
        background: #0a6270;
    }

    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

@endsection