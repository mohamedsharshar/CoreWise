@extends('layouts.public')

@section('title', $page['title'])

@section('content')
@php
    $isArabic = app()->getLocale() === 'ar';
    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backLabel = $isArabic ? 'العودة' : 'Back';
@endphp

<style>
    .comp-wrap,
    .comp-nav,
    .comp-value-card,
    .comp-v-icon,
    .comp-cta-banner,
    .comp-btn {
        --brand-900: #0E3237;
        --brand-800: #183B3F;
        --brand-700: #24464A;
        --brand-600: #2F636A;
        --brand-100: #eaf4f5;
        --brand-050: #f6fbfb;
        --text-main: #102a30;
        --text-muted: #60757c;
    }

    .comp-wrap {
        font-family: 'Cairo', sans-serif;
        background: linear-gradient(180deg, var(--brand-100) 0%, #ffffff 58%, var(--brand-050) 100%);
        color: var(--text-main);
        overflow-x: hidden;
    }

    .comp-nav {
        position: fixed;
        top: 2rem;
        z-index: 100;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        padding: 0.8rem 1.5rem;
        border-radius: 99px;
        color: var(--brand-900);
        font-weight: bold;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 4px 20px rgba(14, 50, 55, 0.06);
        transition: 0.3s;
        border: 1px solid rgba(47, 99, 106, 0.14);
    }

    .comp-hero {
        min-height: 90vh;
        display: flex;
        align-items: center;
        padding: 8rem 2rem 4rem;
        position: relative;
    }

    .comp-hero::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(120deg, rgba(255,255,255,0.96) 0%, rgba(234,244,245,0.92) 100%);
        z-index: -1;
    }

    .comp-hero-inner {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
    }

    .comp-title-area {
        animation: fadeUp 1s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .comp-eyebrow {
        font-size: 1rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--brand-700);
        margin-bottom: 1.5rem;
        display: block;
    }

    .comp-title-area h1 {
        font-size: clamp(3rem, 5vw, 5rem);
        line-height: 1.1;
        font-weight: 900;
        color: var(--brand-900);
        margin-bottom: 2rem;
    }

    .comp-title-area p {
        font-size: 1.3rem;
        color: var(--text-muted);
        line-height: 1.8;
        max-width: 500px;
    }

    .comp-image-area {
        position: relative;
        animation: scaleIn 1s cubic-bezier(0.16, 1, 0.3, 1) 0.2s both;
    }

    .comp-main-img {
        border-radius: 20px;
        box-shadow: 0 30px 60px rgba(14, 50, 55, 0.12);
        width: 100%;
        display: block;
    }

    .comp-floating-card {
        position: absolute;
        bottom: -2rem;
        background: white;
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(14, 50, 55, 0.1);
        border: 1px solid rgba(47, 99, 106, 0.12);
        max-width: 300px;
        animation: float 6s ease-in-out infinite;
    }

    .comp-floating-card strong {
        display: block;
        font-size: 1.2rem;
        color: var(--brand-900);
        margin-bottom: 0.5rem;
    }

    .comp-floating-card span {
        color: var(--text-muted);
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .comp-values {
        padding: 8rem 2rem;
        background: white;
    }

    .comp-values-grid {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 3rem;
    }

    .comp-value-card {
        padding: 3rem;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(47, 99, 106, 0.12);
        transition: 0.4s;
    }

    .comp-value-card:hover {
        background: white;
        box-shadow: 0 30px 60px rgba(14, 50, 55, 0.08);
        transform: translateY(-10px);
    }

    .comp-v-icon {
        font-size: 2.5rem;
        color: var(--brand-700);
        margin-bottom: 1.5rem;
    }

    .comp-value-card h3 {
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 1rem;
        color: var(--brand-900);
    }

    .comp-value-card p {
        color: var(--text-muted);
        line-height: 1.7;
    }

    .comp-story {
        max-width: 1000px;
        margin: 0 auto;
        padding: 6rem 2rem;
        text-align: center;
    }

    .comp-story h2 {
        font-size: 3rem;
        font-weight: 900;
        color: var(--brand-900);
        margin-bottom: 3rem;
    }

    .comp-story-content {
        font-size: 1.5rem;
        color: var(--text-muted);
        line-height: 1.9;
        font-weight: 600;
    }

    .comp-cta-banner {
        background: linear-gradient(135deg, var(--brand-800), var(--brand-900));
        color: white;
        padding: 6rem 2rem;
        text-align: center;
    }

    .comp-btn {
        background: white;
        color: var(--brand-900);
        padding: 1.2rem 3rem;
        border-radius: 99px;
        font-weight: bold;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 1rem;
        margin-top: 2rem;
        transition: 0.3s;
    }

    .comp-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 40px rgba(255, 255, 255, 0.2);
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    @media (max-width: 900px) {
        .comp-hero-inner { grid-template-columns: 1fr; }
        .comp-values-grid { grid-template-columns: 1fr; }
        .comp-floating-card { display: none; }
    }
</style>

<div class="comp-wrap" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <a href="{{ route('home') }}" class="comp-nav" style="{{ $isArabic ? 'right: 2rem; left: auto;' : 'left: 2rem; right: auto;' }}">
        <i class="fa-solid fa-arrow-{{ $isArabic ? 'right' : 'left' }}"></i> {{ $backLabel }}
    </a>

    <header class="comp-hero">
        <div class="comp-hero-inner">
            <div class="comp-title-area">
                <span class="comp-eyebrow">{{ $page['eyebrow'] }}</span>
                <h1>{{ $page['title'] }}</h1>
                <p>{{ $page['subtitle'] }}</p>
            </div>
            <div class="comp-image-area">
                @php
                    $imgSrc = 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80';
                    if ($pageSlug === 'team') $imgSrc = 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80';
                    if ($pageSlug === 'contact') $imgSrc = 'https://images.unsplash.com/photo-1516387938699-a93567ec168e?auto=format&fit=crop&w=1200&q=80';
                @endphp
                <img src="{{ $imgSrc }}" alt="{{ $page['title'] }}" class="comp-main-img" style="object-fit: cover; aspect-ratio: 4/3; border-radius: 20px;">
                
                @if($cards->first())
                <div class="comp-floating-card" style="{{ $isArabic ? 'left: -2rem;' : 'right: -2rem;' }}">
                    <strong>{{ $cards->first()['title'] ?? 'Corewise' }}</strong>
                    <span>{{ $cards->first()['text'] ?? $page['subtitle'] }}</span>
                </div>
                @endif
            </div>
        </div>
    </header>

    @if($cards->count() > 0)
    <section class="comp-values">
        <div class="comp-values-grid">
            @foreach($cards as $index => $card)
            @php $icons = ['fa-handshake', 'fa-globe', 'fa-star', 'fa-award']; @endphp
            <div class="comp-value-card">
                <i class="fa-solid {{ $icons[$index % count($icons)] }} comp-v-icon"></i>
                <h3>{{ $card['title'] }}</h3>
                <p>{{ $card['text'] }}</p>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    @if($sections->count() > 0)
    <section class="comp-story">
        <h2>{{ $isArabic ? 'القصة وراء ما نفعله' : 'The Story Behind What We Do' }}</h2>
        <div class="comp-story-content">
            @foreach($sections as $section)
                <p style="margin-bottom: 2rem;">{{ $section['body'] }}</p>
            @endforeach
        </div>
    </section>
    @endif

    <section class="comp-cta-banner">
        <h2 style="font-size: 2.5rem; font-weight: 900; margin-bottom: 1rem;">
            {{ $isArabic ? 'مستعد للانضمام إلينا؟' : 'Ready to join us?' }}
        </h2>
        @if (!empty($page['primary']['href'] ?? null))
        <a href="{{ $page['primary']['href'] }}" class="comp-btn">
            {{ $page['primary']['label'] }} <i class="fa-solid fa-arrow-{{ $isArabic ? 'left' : 'right' }}"></i>
        </a>
        @endif
    </section>
</div>
@endsection
