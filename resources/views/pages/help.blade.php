@php($dashboardLayout = auth()->check() ? 'layouts.dashboard' : 'layouts.public')
@extends($dashboardLayout)

@section('title', __('pages.help.title'))
@section('page_title', __('pages.help.title'))

@section('content')
@php($isDashboard = auth()->check())
<div class="{{ $isDashboard ? 'space-y-6' : 'mx-auto max-w-7xl px-4 pb-16 pt-28 sm:px-6 lg:px-8' }}">
    <section class="overflow-hidden rounded-[2rem] bg-slate-950 px-6 py-8 text-white shadow-[0_28px_80px_rgba(15,23,42,0.24)] sm:px-8">
        <div class="grid gap-6 xl:grid-cols-[1.2fr,0.8fr] xl:items-end">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-slate-200">
                    <i class="fa-solid fa-circle-question"></i>
                    <span>{{ __('pages.help.title') }}</span>
                </div>
                <h1 class="mt-5 text-3xl font-black sm:text-4xl">{{ __('pages.help.title') }}</h1>
                <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300 sm:text-base">
                    {{ __('pages.help.subtitle') }}
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    @if($dashboardHomeUrl)
                        <a href="{{ $dashboardHomeUrl }}" class="inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-sm font-bold text-slate-950 transition hover:bg-slate-100">
                            <i class="fa-solid fa-gauge"></i>
                            <span>{{ __('pages.common.back_dashboard') }}</span>
                        </a>
                    @else
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-sm font-bold text-slate-950 transition hover:bg-slate-100">
                            <i class="fa-solid fa-house"></i>
                            <span>{{ __('pages.common.back_home') }}</span>
                        </a>
                    @endif
                    <a href="#contact-support" class="inline-flex items-center gap-2 rounded-2xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/10">
                        <i class="fa-solid fa-life-ring"></i>
                        <span>{{ __('pages.help.sections.contact') }}</span>
                    </a>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                @foreach($supportChannels as $channel)
                    <a href="{{ $channel['href'] }}" class="rounded-[1.5rem] border border-white/10 bg-white/5 p-4 transition hover:border-white/20 hover:bg-white/10">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 text-xl text-white">
                            <i class="fa-solid {{ $channel['icon'] }}"></i>
                        </div>
                        <h2 class="mt-4 text-lg font-black">{{ $channel['title'] }}</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-300">{{ $channel['description'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        @foreach($quickLinks as $link)
            <a href="{{ $link['href'] }}" class="rounded-[1.5rem] border border-slate-200 bg-white p-5 shadow-[0_12px_28px_rgba(15,23,42,0.05)] transition hover:-translate-y-1 hover:shadow-[0_18px_34px_rgba(15,23,42,0.08)]">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#eef9fb] text-[#0b7d88]">
                    <i class="fa-solid {{ $link['icon'] }} text-lg"></i>
                </div>
                <h2 class="mt-4 text-lg font-black text-slate-900">{{ $link['title'] }}</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">{{ $link['description'] }}</p>
            </a>
        @endforeach
    </section>

    <section class="grid gap-6 xl:grid-cols-[1.25fr,0.95fr]">
        <div id="guides" class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_12px_30px_rgba(15,23,42,0.05)]">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-black text-slate-900">{{ __('pages.help.sections.guides') }}</h2>
                    <p class="mt-2 text-sm text-slate-500">{{ __('pages.help.intro') }}</p>
                </div>
                <i class="fa-solid fa-compass-drafting text-2xl text-[#0b7d88]"></i>
            </div>

            <div class="mt-6 grid gap-4 lg:grid-cols-2">
                @foreach($guides as $guide)
                    <article id="{{ $guide['anchor'] }}" class="rounded-[1.5rem] border border-slate-200 p-5">
                        <div class="inline-flex items-center gap-2 rounded-full bg-[#eef9fb] px-3 py-1 text-xs font-black uppercase tracking-[0.18em] text-[#0b7d88]">
                            <i class="fa-solid fa-sparkles"></i>
                            <span>{{ $guide['title'] }}</span>
                        </div>
                        <p class="mt-4 text-sm leading-7 text-slate-600">{{ $guide['description'] }}</p>
                        <ul class="mt-4 space-y-3">
                            @foreach($guide['bullets'] as $bullet)
                                <li class="flex gap-3 text-sm text-slate-700">
                                    <i class="fa-solid fa-circle-check mt-1 text-xs text-emerald-500"></i>
                                    <span>{{ $bullet }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>

        <div class="space-y-6">
            <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_12px_30px_rgba(15,23,42,0.05)]">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900">{{ __('pages.help.support_title') }}</h2>
                        <p class="mt-2 text-sm text-slate-500">{{ __('pages.help.support_subtitle') }}</p>
                    </div>
                    <i class="fa-solid fa-life-ring text-2xl text-[#0b7d88]"></i>
                </div>
                <ul class="mt-5 space-y-3">
                    @foreach(trans('pages.help.support_checklist') as $item)
                        <li class="flex gap-3 rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
                            <i class="fa-solid fa-check mt-1 text-xs text-[#0b7d88]"></i>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_12px_30px_rgba(15,23,42,0.05)]">
                <h2 class="text-2xl font-black text-slate-900">{{ __('pages.help.faq_title') }}</h2>
                <div class="mt-5 space-y-4">
                    @foreach($faqs as $faq)
                        <article class="rounded-[1.25rem] border border-slate-200 p-4">
                            <h3 class="font-black text-slate-900">{{ $faq['question'] }}</h3>
                            <p class="mt-2 text-sm leading-7 text-slate-600">{{ $faq['answer'] }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-3">
        <article class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_12px_30px_rgba(15,23,42,0.05)] xl:col-span-2">
            <h2 id="updates" class="text-2xl font-black text-slate-900">{{ __('pages.help.sections.updates') }}</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">{{ __('pages.help.updates_body') }}</p>
            <div class="mt-6 grid gap-4 md:grid-cols-2">
                @foreach(trans('pages.help.resource_cards') as $card)
                    <div class="rounded-[1.5rem] border border-slate-200 p-5">
                        <h3 class="text-lg font-black text-slate-900">{{ $card['title'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $card['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </article>

        <article id="compliance" class="rounded-[2rem] bg-[#0b2239] p-6 text-white shadow-[0_18px_40px_rgba(11,34,57,0.18)]">
            <h2 class="text-2xl font-black">{{ __('pages.help.sections.compliance') }}</h2>
            <p class="mt-3 text-sm leading-7 text-slate-300">{{ __('pages.help.compliance_body') }}</p>
            <ul class="mt-5 space-y-3">
                @foreach(trans('pages.help.compliance_points') as $point)
                    <li class="flex gap-3 text-sm text-slate-200">
                        <i class="fa-solid fa-shield-halved mt-1 text-xs text-emerald-300"></i>
                        <span>{{ $point }}</span>
                    </li>
                @endforeach
            </ul>
        </article>
    </section>

    <section class="grid gap-6 xl:grid-cols-2">
        <article id="about" class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_12px_30px_rgba(15,23,42,0.05)]">
            <h2 class="text-2xl font-black text-slate-900">{{ __('pages.help.sections.about') }}</h2>
            <ul class="mt-5 space-y-3">
                @foreach(trans('pages.help.about_points') as $point)
                    <li class="flex gap-3 text-sm leading-7 text-slate-700">
                        <i class="fa-solid fa-circle-check mt-1 text-xs text-[#0b7d88]"></i>
                        <span>{{ $point }}</span>
                    </li>
                @endforeach
            </ul>
        </article>

        <article id="partners" class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_12px_30px_rgba(15,23,42,0.05)]">
            <h2 class="text-2xl font-black text-slate-900">{{ __('pages.help.sections.partners') }}</h2>
            <p class="mt-4 text-sm leading-7 text-slate-600">{{ __('pages.help.partners_body') }}</p>
            <div class="mt-6 rounded-[1.5rem] bg-[#eef9fb] p-5 text-sm leading-7 text-slate-700">
                {{ __('pages.help.partners_note') }}
            </div>
        </article>
    </section>

    <section id="contact-support" class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_12px_30px_rgba(15,23,42,0.05)]">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <h2 class="text-2xl font-black text-slate-900">{{ __('pages.help.sections.contact') }}</h2>
                <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-600">{{ __('pages.help.contact_body') }}</p>
            </div>
            <a href="mailto:{{ config('mail.from.address') ?: 'support@hrgenie.local' }}" class="inline-flex items-center gap-2 rounded-2xl bg-[#0b7d88] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#096973]">
                <i class="fa-solid fa-envelope"></i>
                <span>{{ config('mail.from.address') ?: 'support@hrgenie.local' }}</span>
            </a>
        </div>
    </section>
</div>
@endsection
