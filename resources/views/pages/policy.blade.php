@php($pageLayout = auth()->check() ? 'layouts.dashboard' : 'layouts.public')
@extends($pageLayout)

@section('title', $policy['title'])
@section('page_title', $policy['title'])

@section('content')
@php($isDashboard = auth()->check())
<div class="{{ $isDashboard ? 'space-y-6' : 'mx-auto max-w-6xl px-4 pb-16 pt-28 sm:px-6 lg:px-8' }}">
    <section class="overflow-hidden rounded-[2rem] bg-slate-950 px-6 py-8 text-white shadow-[0_28px_80px_rgba(15,23,42,0.24)] sm:px-8">
        <div class="grid gap-6 xl:grid-cols-[1.15fr,0.85fr] xl:items-end">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-slate-200">
                    <i class="fa-solid fa-scale-balanced"></i>
                    <span>{{ $policy['title'] }}</span>
                </div>
                <h1 class="mt-5 text-3xl font-black sm:text-4xl">{{ $policy['title'] }}</h1>
                <p class="mt-4 max-w-3xl text-sm leading-7 text-slate-300 sm:text-base">{{ $policy['intro'] }}</p>
                <div class="mt-5 inline-flex items-center gap-2 rounded-full bg-white/5 px-4 py-2 text-sm text-slate-200">
                    <i class="fa-regular fa-calendar"></i>
                    <span>{{ __('pages.common.last_updated') }}: {{ $policy['updated'] }}</span>
                </div>
            </div>

            <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-5">
                <h2 class="text-lg font-black">{{ __('pages.common.key_points') }}</h2>
                <ul class="mt-4 space-y-3">
                    @foreach($policy['highlights'] as $highlight)
                        <li class="flex gap-3 text-sm text-slate-200">
                            <i class="fa-solid fa-circle-check mt-1 text-xs text-emerald-300"></i>
                            <span>{{ $highlight }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-[0.9fr,1.1fr]">
        <aside class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_12px_30px_rgba(15,23,42,0.05)]">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-xl font-black text-slate-900">{{ __('pages.common.open_help') }}</h2>
                <i class="fa-solid fa-circle-question text-2xl text-[#0b7d88]"></i>
            </div>
            <p class="mt-3 text-sm leading-7 text-slate-600">{{ __('pages.common.policy_help_text') }}</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('help') }}" class="inline-flex items-center gap-2 rounded-2xl bg-[#0b7d88] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#096973]">
                    <i class="fa-solid fa-book-open"></i>
                    <span>{{ __('pages.common.open_help') }}</span>
                </a>
                @if($dashboardHomeUrl)
                    <a href="{{ $dashboardHomeUrl }}" class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 px-5 py-3 text-sm font-bold text-slate-700 transition hover:border-[#0b7d88] hover:text-[#0b7d88]">
                        <i class="fa-solid fa-gauge"></i>
                        <span>{{ __('pages.common.back_dashboard') }}</span>
                    </a>
                @else
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 px-5 py-3 text-sm font-bold text-slate-700 transition hover:border-[#0b7d88] hover:text-[#0b7d88]">
                        <i class="fa-solid fa-house"></i>
                        <span>{{ __('pages.common.back_home') }}</span>
                    </a>
                @endif
            </div>
        </aside>

        <div class="space-y-4">
            @foreach($policy['sections'] as $section)
                <article class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_12px_30px_rgba(15,23,42,0.05)]">
                    <h2 class="text-xl font-black text-slate-900">{{ $section['title'] }}</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $section['body'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
</div>
@endsection
