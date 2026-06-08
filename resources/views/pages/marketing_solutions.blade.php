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
    /* * Corewise New Design System Variables 
     * Matching the Login Form identity
     */
    .solutions-layout {
        --primary: #00A896;
        --primary-hover: #028c7d;
        --bg-light: #f4f9f9;
        --panel-dark: #085f58;
        --panel-darker: #043b37;
        --text-main: #111827; /* gray-900 */
        --text-muted: #6b7280; /* gray-500 */
        
        font-family: 'Cairo', sans-serif;
        background-color: var(--bg-light);
        background-image: 
            radial-gradient(circle at top right, rgba(0, 168, 150, 0.06) 0%, transparent 40%),
            radial-gradient(circle at bottom left, rgba(0, 168, 150, 0.04) 0%, transparent 40%);
        min-height: 100vh;
        overflow: hidden;
        color: var(--text-main);
    }

    .sol-hero {
        position: relative;
        padding: 6rem 2rem 4rem;
        text-align: center;
        max-width: 1200px;
        margin: 0 auto;
        animation: fadeDown 1s ease-out;
    }

    /* Tag aligned with the new 'magical' badge style */
    .sol-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(0, 168, 150, 0.08);
        color: var(--primary);
        border: 1px solid rgba(0, 168, 150, 0.2);
        padding: 0.5rem 1.25rem;
        border-radius: 99px;
        font-size: 0.85rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
    }

    .sol-title {
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        font-weight: 900;
        color: var(--text-main);
        line-height: 1.2;
        margin-bottom: 1.5rem;
        letter-spacing: -0.02em;
    }

    .sol-subtitle {
        font-size: 1.15rem;
        color: var(--text-muted);
        max-width: 600px;
        margin: 0 auto 3rem;
        line-height: 1.8;
        font-weight: 500;
    }

    .sol-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-bottom: 5rem;
    }

    .sol-btn {
        padding: 0.85rem 2rem;
        border-radius: 0.75rem; /* rounded-xl */
        font-weight: 700;
        font-size: 0.95rem;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Primary Button matching Login Button */
    .sol-btn-primary {
        background-color: var(--primary);
        color: white;
        box-shadow: 0 8px 20px -6px rgba(0, 168, 150, 0.4);
    }

    .sol-btn-primary:hover {
        background-color: var(--primary-hover);
        transform: translateY(-2px);
        box-shadow: 0 12px 25px -6px rgba(0, 168, 150, 0.5);
    }

    /* Secondary Button matching Google/Github outline style */
    .sol-btn-secondary {
        background: white;
        color: var(--text-main);
        border: 1px solid #e5e7eb;
    }

    .sol-btn-secondary:hover {
        background: #f9fafb;
        transform: translateY(-2px);
    }

    /* Dashboard Mockup - Matching the split screen container */
    .sol-dashboard-mockup {
        max-width: 1040px;
        margin: 0 auto 4rem;
        background: transparent;
        border-radius: 2.5rem;
        padding: 0; /* تم إزالة الحواف الفاتحة (Padding) */
        overflow: hidden; /* لقص الصورة حتى تأخذ شكل الانحناء الدائري للكارد */
        box-shadow: 0 20px 60px -15px rgba(0, 168, 150, 0.2);
        transform: perspective(1000px) rotateX(8deg);
        transition: transform 0.5s ease, box-shadow 0.5s ease;
        border: 1px solid rgba(0, 168, 150, 0.1);
    }

    .sol-dashboard-mockup:hover {
        transform: perspective(1000px) rotateX(0deg) scale(1.02);
        box-shadow: 0 30px 70px -15px rgba(0, 168, 150, 0.25);
    }

    /* Frame Wrapper */
    .sol-dashboard-frame {
        position: relative;
        display: flex;
        width: 100%;
        height: 100%;
    }

    .sol-dashboard-mockup img {
        position: relative;
        z-index: 1;
        width: 100%;
        height: auto;
        object-fit: cover;
        display: block;
    }

    /* Features Section */
    .sol-features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem 5rem;
    }

    .sol-card {
        background: white;
        border: 1px solid rgba(0, 168, 150, 0.08);
        border-radius: 1.5rem;
        padding: 2.5rem;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
    }

    /* Bottom accent line on hover */
    .sol-card::before {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 4px;
        background: var(--primary);
        transform: scaleX(0);
        transform-origin: center;
        transition: transform 0.4s ease;
    }

    .sol-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 168, 150, 0.08);
        border-color: rgba(0, 168, 150, 0.2);
    }

    .sol-card:hover::before {
        transform: scaleX(1);
    }

    .sol-icon {
        width: 64px;
        height: 64px;
        background: rgba(0, 168, 150, 0.08);
        color: var(--primary);
        border-radius: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .sol-card:hover .sol-icon {
        background: var(--primary);
        color: white;
        transform: scale(1.05) rotate(5deg);
        box-shadow: 0 10px 20px rgba(0, 168, 150, 0.2);
    }

    .sol-card h3 {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 0.75rem;
    }

    .sol-card p {
        color: var(--text-muted);
        line-height: 1.7;
        font-size: 0.95rem;
    }

    /* Steps Section - Styled like the Login Form's Right Panel */
    .sol-steps {
        background: linear-gradient(135deg, var(--panel-dark) 0%, var(--panel-darker) 100%);
        color: white;
        padding: 6rem 2rem;
        border-radius: 2.5rem;
        margin: 0 1rem 5rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 60px -15px rgba(0, 168, 150, 0.3);
    }

    /* Decorative circles for the Steps section */
    .sol-steps::before {
        content: '';
        position: absolute;
        top: -150px; right: -150px;
        width: 500px; height: 500px;
        border: 2px solid rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        pointer-events: none;
    }
    
    .sol-steps::after {
        content: '';
        position: absolute;
        bottom: -50px; left: -100px;
        width: 300px; height: 300px;
        border: 2px solid rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        pointer-events: none;
    }

    .steps-container {
        max-width: 1000px;
        margin: 0 auto;
        position: relative;
        z-index: 10;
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
        font-size: 3.5rem;
        font-weight: 900;
        color: transparent;
        -webkit-text-stroke: 1.5px rgba(255, 255, 255, 0.2);
        line-height: 0.9;
        font-family: monospace;
    }

    .step-content h4 {
        font-size: 1.4rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        color: white;
    }

    .step-content p {
        color: rgba(255, 255, 255, 0.7);
        line-height: 1.8;
        font-size: 0.95rem;
    }

    @keyframes fadeDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideInRight {
        to { opacity: 1; transform: translateX(0); }
    }

    /* Back Navigation */
    .back-nav {
        position: fixed; /* تغيير خاصية الـ position ليكون ثابتاً دائمًا */
        top: 6rem; 
        left: 2rem;
        z-index: 50; /* زيادة الـ z-index لضمان كونه فوق كل العناصر الأخرى */
        color: var(--text-muted);
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: white;
        padding: 0.6rem 1.25rem;
        border-radius: 99px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08); /* تحسين الظل ليعطي عمق بيكسل رائع */
        transition: all 0.3s ease;
    }

    .back-nav:hover {
        background: rgba(0, 168, 150, 0.05);
        color: var(--primary);
        border-color: rgba(0, 168, 150, 0.2);
        transform: translateY(-2px); /* حركة انيميشن بسيطة للأعلى عند الوقوف عليه */
        box-shadow: 0 6px 20px rgba(0, 168, 150, 0.15);
    }

    @media (max-width: 900px) {
        .sol-dashboard-mockup {
            transform: none;
            border-radius: 1.5rem;
        }

        .sol-steps {
            padding: 4rem 1.5rem;
            border-radius: 1.5rem;
        }
        
        .back-nav {
            top: auto;
            bottom: 2rem; /* في الشاشات الصغيرة يتم تثبيته أسفل الشاشة لسهولة الوصول باليد */
            left: 2rem;
        }
    }
</style>

<div class="solutions-layout" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <a href="{{ route('home') }}" class="back-nav" style="{{ $isArabic ? 'right: 2rem; left: auto;' : '' }}">
        <i class="fa-solid fa-arrow-{{ $isArabic ? 'right' : 'left' }}"></i> {{ $backLabel }}
    </a>

    <header class="sol-hero">
        <div class="sol-tag">
            <i class="fa-solid fa-wand-magic-sparkles"></i>
            {{ $page['eyebrow'] ?? 'Solution' }}
        </div>
        <h1 class="sol-title">{{ $page['title'] }}</h1>
        <p class="sol-subtitle">{{ $page['subtitle'] }}</p>

        <div class="sol-actions">
            @if (!empty($page['primary']['href'] ?? null))
                <a href="{{ $page['primary']['href'] }}" class="sol-btn sol-btn-primary">
                    {{ $page['primary']['label'] }} <i class="fa-solid fa-arrow-{{ $isArabic ? 'left' : 'right' }} text-sm"></i>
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
                $imgSrc = asset('images/corwwise_mok.png');
            @endphp
            <div class="sol-dashboard-frame">
                <img src="{{ $imgSrc }}" alt="{{ $page['title'] }}">
            </div>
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
                <h2 style="font-size: 2.5rem; font-weight: 900; letter-spacing: -0.02em;">{{ $isArabic ? 'كيف تعمل الآلية؟' : 'How it works' }}</h2>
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