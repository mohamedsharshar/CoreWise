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
    .solutions-layout,
    .sol-tag,
    .sol-btn-primary,
    .sol-card,
    .sol-icon,
    .sol-steps,
    .back-nav {
        --brand-900: #0E3237;
        --brand-800: #183B3F;
        --brand-700: #24464A;
        --brand-600: #2F636A;
        --brand-100: #eaf4f5;
        --brand-050: #f6fbfb;
        --text-main: #102a30;
        --text-muted: #60757c;
    }

    .solutions-layout {
        font-family: 'Cairo', sans-serif;
        background: radial-gradient(circle at top right, rgba(47, 99, 106, 0.14) 0%, #ffffff 40%),
                    radial-gradient(circle at bottom left, rgba(24, 59, 63, 0.12) 0%, #ffffff 40%);
        min-height: 100vh;
        overflow: hidden;
    }

    .sol-hero {
        position: relative;
        padding: 6rem 2rem 4rem;
        text-align: center;
        max-width: 1200px;
        margin: 0 auto;
        animation: fadeDown 1s ease-out;
    }

    .sol-tag {
        display: inline-block;
        background: linear-gradient(90deg, var(--brand-600), var(--brand-800));
        color: white;
        padding: 0.5rem 1.5rem;
        border-radius: 99px;
        font-size: 0.9rem;
        font-weight: bold;
        margin-bottom: 2rem;
        box-shadow: 0 10px 22px rgba(24, 59, 63, 0.16);
    }

    .sol-title {
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        font-weight: 900;
        color: var(--brand-900);
        line-height: 1.1;
        margin-bottom: 1.5rem;
        background: linear-gradient(135deg, var(--brand-900), var(--brand-600));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .sol-subtitle {
        font-size: 1.2rem;
        color: var(--text-muted);
        max-width: 600px;
        margin: 0 auto 3rem;
        line-height: 1.8;
    }

    .sol-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-bottom: 5rem;
    }

    .sol-btn {
        padding: 1rem 2rem;
        border-radius: 99px;
        font-weight: bold;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .sol-btn-primary {
        background: linear-gradient(135deg, var(--brand-800), var(--brand-600));
        color: white;
        box-shadow: 0 16px 30px rgba(24, 59, 63, 0.18);
    }
    
    .sol-btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 34px rgba(14, 50, 55, 0.24);
    }

    .sol-btn-secondary {
        background: white;
        color: var(--brand-900);
        box-shadow: 0 4px 15px rgba(14, 50, 55, 0.05);
        border: 1px solid rgba(47, 99, 106, 0.12);
    }

    .sol-btn-secondary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .sol-dashboard-mockup {
        background: white;
        border-radius: 20px;
        padding: 1rem;
        box-shadow: 0 30px 60px rgba(14, 50, 55, 0.1);
        transform: perspective(1000px) rotateX(10deg);
        transition: transform 0.5s ease;
        border: 1px solid rgba(47, 99, 106, 0.1);
        margin-bottom: 4rem;
    }

    .sol-dashboard-mockup:hover {
        transform: perspective(1000px) rotateX(0deg) scale(1.02);
    }

    .sol-dashboard-mockup img {
        width: 100%;
        border-radius: 12px;
        display: block;
    }

    .sol-features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem 5rem;
    }

    .sol-card {
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(47, 99, 106, 0.12);
        border-radius: 20px;
        padding: 2.5rem;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .sol-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--brand-600), var(--brand-800));
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s ease;
    }

    .sol-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
    }

    .sol-card:hover::before {
        transform: scaleX(1);
    }

    .sol-icon {
        width: 60px;
        height: 60px;
        background: rgba(47, 99, 106, 0.12);
        color: var(--brand-700);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .sol-card:hover .sol-icon {
        background: var(--brand-700);
        color: white;
        transform: scale(1.1) rotate(5deg);
    }

    .sol-card h3 {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--brand-900);
        margin-bottom: 1rem;
    }

    .sol-card p {
        color: var(--text-muted);
        line-height: 1.7;
    }

    .sol-steps {
        background: linear-gradient(135deg, var(--brand-800), var(--brand-900));
        color: white;
        padding: 6rem 2rem;
        border-radius: 40px;
        margin: 0 1rem 5rem;
    }

    .steps-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .step-item {
        display: flex;
        align-items: flex-start;
        gap: 2rem;
        margin-bottom: 3rem;
        opacity: 0;
        animation: slideInRight 0.8s forwards;
    }

    .step-number {
        font-size: 3rem;
        font-weight: 900;
        color: transparent;
        -webkit-text-stroke: 2px rgba(255, 255, 255, 0.2);
        line-height: 1;
    }

    .step-content h4 {
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        color: #dcebed;
    }

    .step-content p {
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.8;
    }

    @keyframes fadeDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideInRight {
        to { opacity: 1; transform: translateX(0); }
    }

    .back-nav {
        position: absolute;
        top: 2rem;
        left: 2rem;
        z-index: 10;
        color: var(--brand-900);
        font-weight: bold;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: white;
        padding: 0.5rem 1rem;
        border-radius: 99px;
        box-shadow: 0 4px 10px rgba(14, 50, 55, 0.06);
        transition: 0.3s;
    }

    .back-nav:hover {
        background: var(--brand-800);
        color: white;
    }
</style>

<div class="solutions-layout" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <a href="{{ route('home') }}" class="back-nav" style="{{ $isArabic ? 'right: 2rem; left: auto;' : '' }}">
        <i class="fa-solid fa-arrow-{{ $isArabic ? 'right' : 'left' }}"></i> {{ $backLabel }}
    </a>

    <header class="sol-hero">
        <div class="sol-tag">{{ $page['eyebrow'] ?? 'Solution' }}</div>
        <h1 class="sol-title">{{ $page['title'] }}</h1>
        <p class="sol-subtitle">{{ $page['subtitle'] }}</p>
        
        <div class="sol-actions">
            @if (!empty($page['primary']['href'] ?? null))
                <a href="{{ $page['primary']['href'] }}" class="sol-btn sol-btn-primary">
                    {{ $page['primary']['label'] }} <i class="fa-solid fa-arrow-{{ $isArabic ? 'left' : 'right' }}"></i>
                </a>
            @endif
            @if (!empty($page['secondary']['href'] ?? null))
                <a href="{{ $page['secondary']['href'] }}" class="sol-btn sol-btn-secondary">
                    {{ $page['secondary']['label'] }}
                </a>
            @endif
        </div>

        <div class="sol-dashboard-mockup">
            @php
                $imgSrc = 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=1200&q=80'; // default HR
                if ($pageSlug === 'payroll') $imgSrc = 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=1200&q=80';
                if ($pageSlug === 'attendance') $imgSrc = 'https://images.unsplash.com/photo-1506784983877-45594efa4cbe?auto=format&fit=crop&w=1200&q=80';
            @endphp
            <img src="{{ $imgSrc }}" alt="{{ $page['title'] }}" style="width: 100%; height: 500px; object-fit: cover; border-radius: 12px;">
        </div>
    </header>

    <div class="sol-features">
        @foreach ($cards as $index => $card)
            @php
                $icons = ['fa-bolt', 'fa-shield-halved', 'fa-chart-pie', 'fa-layer-group', 'fa-leaf'];
            @endphp
            <div class="sol-card" style="animation: fadeDown 0.8s ease-out {{ $index * 0.2 }}s both;">
                <div class="sol-icon">
                    <i class="fa-solid {{ $icons[$index % count($icons)] }}"></i>
                </div>
                <h3>{{ $card['title'] }}</h3>
                <p>{{ $card['text'] }}</p>
            </div>
        @endforeach
    </div>

    @if($sections->count() > 0)
    <div class="sol-steps">
        <div class="steps-container">
            <div style="text-align: center; margin-bottom: 4rem;">
                <h2 style="font-size: 2.5rem; font-weight: 900;">{{ $isArabic ? 'كيف تعمل الآلية؟' : 'How it works' }}</h2>
            </div>
            
            @foreach ($sections as $index => $section)
                <div class="step-item" style="animation-delay: {{ $index * 0.3 }}s; transform: translateX({{ $isArabic ? '50px' : '-50px' }});">
                    <div class="step-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="step-content">
                        <h4>{{ $section['title'] }}</h4>
                        <p>{{ $section['body'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
