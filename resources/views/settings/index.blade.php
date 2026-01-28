@extends('layouts.dashboard')

@section('title', __('dashboard.nav.settings'))
@section('page_title', __('dashboard.nav.settings'))

@section('content')
<div class="glass-card rounded-2xl p-6 min-h-[70vh]">
    <div class="text-center py-16">
        <div class="w-24 h-24 mx-auto mb-4 rounded-full bg-[#00838f]/10 flex items-center justify-center">
            <i class="fa-solid fa-gear text-4xl text-[#00838f]"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('dashboard.nav.settings') }}</h3>
        <p class="text-gray-500">Settings page coming soon</p>
    </div>
</div>
@endsection
