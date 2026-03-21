@extends('layouts.public')

@section('title', $page['title'])

@section('content')
@php
    $isArabic = app()->getLocale() === 'ar';
    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backLabel = $isArabic ? 'رجوع' : 'Back';
@endphp

<style>
    .cont-wrap,
    .cont-nav,
    .cont-card,
    .cont-overlay,
    .cont-btn {
        --brand-900: #0E3237;
        --brand-800: #183B3F;
        --brand-700: #24464A;
        --brand-600: #2F636A;
        --brand-100: #eaf4f5;
        --brand-050: #f6fbfb;
        --text-main: #102a30;
        --text-muted: #60757c;
    }

    .cont-wrap {
        font-family: 'Cairo', sans-serif;
        background: linear-gradient(180deg, var(--brand-100) 0%, #ffffff 58%, var(--brand-050) 100%);
        min-height: 100vh;
        color: var(--text-main);
        overflow-x: hidden;
    }

    .cont-nav {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.92);
        padding: 0.8rem 1.5rem;
        border-radius: 99px;
        color: var(--brand-900);
        font-weight: bold;
        text-decoration: none;
        margin: 2rem;
        transition: 0.3s;
        border: 1px solid rgba(47, 99, 106, 0.16);
        box-shadow: 0 12px 28px rgba(14, 50, 55, 0.08);
    }
    
    .cont-nav:hover {
        background: var(--brand-800);
        color: white;
    }

    .cont-layout {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        min-height: calc(100vh - 100px);
        align-items: center;
    }

    .cont-info {
        padding: 4rem;
        animation: fadeInLeft 1s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .cont-tag {
        color: var(--brand-600);
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.15em;
        margin-bottom: 1rem;
        display: block;
    }

    .cont-info h1 {
        font-size: clamp(3.5rem, 5vw, 5rem);
        font-weight: 900;
        line-height: 1.1;
        margin-bottom: 2rem;
    }

    .cont-info p {
        font-size: 1.2rem;
        color: var(--text-muted);
        line-height: 1.8;
        margin-bottom: 3rem;
    }

    .cont-cards {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }

    .cont-card {
        background: white;
        border: 1px solid rgba(47, 99, 106, 0.12);
        padding: 2rem;
        border-radius: 20px;
        transition: 0.4s;
        box-shadow: 0 16px 30px rgba(14, 50, 55, 0.06);
    }

    .cont-card:hover {
        background: var(--brand-050);
        transform: translateY(-5px);
        border-color: rgba(47, 99, 106, 0.22);
    }

    .cont-card i {
        color: var(--brand-600);
        font-size: 1.8rem;
        margin-bottom: 1.5rem;
        display: block;
    }

    .cont-card h3 {
        font-size: 1.2rem;
        font-weight: 900;
        margin-bottom: 0.5rem;
    }
    
    .cont-card p {
        color: var(--text-muted);
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .cont-visual {
        height: 100%;
        position: relative;
        border-top-left-radius: 60px;
        border-bottom-left-radius: 60px;
        overflow: hidden;
        animation: fadeInRight 1s cubic-bezier(0.16, 1, 0.3, 1) 0.2s both;
    }

    .cont-visual img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        top: 0; left: 0;
    }

    .cont-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to right, rgba(14, 50, 55, 0.92) 0%, rgba(14, 50, 55, 0.18) 100%);
        padding: 4rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .cont-btn {
        background: linear-gradient(135deg, var(--brand-600), var(--brand-700));
        color: white;
        padding: 1.2rem 3rem;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 900;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 1rem;
        align-self: flex-start;
        transition: 0.3s;
        box-shadow: 0 15px 30px rgba(24, 59, 63, 0.24);
    }

    .cont-btn:hover {
        transform: translateY(-3px) scale(1.05);
        background: linear-gradient(135deg, var(--brand-900), var(--brand-700));
    }

    @keyframes fadeInLeft {
        from { opacity: 0; transform: translateX(-40px); }
        to { opacity: 1; transform: translateX(0); }
    }
    @keyframes fadeInRight {
        from { opacity: 0; transform: translateX(40px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @media (max-width: 1024px) {
        .cont-layout { grid-template-columns: 1fr; }
        .cont-visual { min-height: 500px; border-radius: 60px 60px 0 0; }
        .cont-overlay { background: linear-gradient(to top, rgba(14, 50, 55, 0.92) 0%, rgba(14, 50, 55, 0.18) 100%); }
        .cont-cards { grid-template-columns: 1fr; }
    }
</style>

<div class="cont-wrap" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <a href="{{ route('home') }}" class="cont-nav">
        <i class="fa-solid fa-arrow-{{ $isArabic ? 'right' : 'left' }}"></i> {{ $backLabel }}
    </a>

    <div class="cont-layout">
        <div class="cont-info">
            <span class="cont-tag">{{ $page['eyebrow'] }}</span>
            <h1>{{ $page['title'] }}</h1>
            <p>{{ $page['subtitle'] }}</p>

            @if($cards->count() > 0)
            <div class="cont-cards">
                @foreach($cards as $index => $card)
                @php $icons = ['fa-envelope-open-text', 'fa-map-location-dot', 'fa-phone-volume', 'fa-headset']; @endphp
                <div class="cont-card">
                    <i class="fa-solid {{ $icons[$index % count($icons)] }}"></i>
                    <h3>{{ $card['title'] }}</h3>
                    <p>{{ $card['text'] }}</p>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <div class="cont-visual" style="{{ $isArabic ? 'border-top-right-radius: 60px; border-bottom-right-radius: 60px; border-top-left-radius: 0; border-bottom-left-radius: 0;' : '' }}">
            <img src="https://images.unsplash.com/photo-1516387938699-a93567ec168e?auto=format&fit=crop&w=1200&q=80" alt="Contact Support">
            <div class="cont-overlay" style="{{ $isArabic ? 'background: linear-gradient(to left, rgba(14, 50, 55, 0.92) 0%, rgba(14, 50, 55, 0.18) 100%);' : '' }}">
                @if (!empty($page['primary']['href'] ?? null))
                    <a href="{{ $page['primary']['href'] }}" class="cont-btn">
                        {{ $page['primary']['label'] }} <i class="fa-solid fa-seedling"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
