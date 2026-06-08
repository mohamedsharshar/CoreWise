@extends('layouts.public')

@section('title', $page['title'])

@section('content')
@php
    $isArabic = app()->getLocale() === 'ar';
    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backLabel = $isArabic ? 'الرجوع' : 'Back';
@endphp

<style>
    /* * Corewise Clean Design System Variables 
     * Matching the provided visual reference
     */
    .pay-sys-wrap {
        --primary: #0B7988;
        --primary-hover: #085a66;
        --bg-white: #ffffff;
        --bg-gray: #f8fafc;
        --text-dark: #0f172a;
        --text-muted: #64748b;
        --border-color: #e2e8f0;

        font-family: 'Cairo', sans-serif;
        background-color: var(--bg-white);
        /* Subtle grid background matching the image aesthetic */
        background-image: 
            linear-gradient(rgba(11, 121, 136, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(11, 121, 136, 0.03) 1px, transparent 1px);
        background-size: 60px 60px;
        background-position: center top;
        min-height: 100vh;
        overflow-x: hidden;
        color: var(--text-dark);
    }

    /* Fixed Back Navigation */
    .pay-nav {
        position: fixed;
        top: 6rem; 
        z-index: 50;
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
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .pay-nav:hover {
        background: var(--bg-gray);
        color: var(--primary);
        border-color: rgba(11, 121, 136, 0.3);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(11, 121, 136, 0.15);
    }

    [dir="rtl"] .pay-nav { right: 2rem; }
    [dir="ltr"] .pay-nav { left: 2rem; }

    /* Hero Section (Centered & Clean) */
    .pay-hero {
        padding: 10rem 2rem 6rem;
        background-color: #0E3135;
        background-image: 
            linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        background-size: 60px 60px;
        background-position: center top;
        width: 100%;
        text-align: center;
        position: relative;
    }

    .pay-hero-inner {
        max-width: 1000px;
        margin: 0 auto;
        animation: fadeInDown 1s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .pay-hero h1 {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
        margin-bottom: 1.5rem;
        letter-spacing: -0.03em;
    }

    .pay-hero h1 span {
        color: #2ed2c4; /* Brighter variant of primary color for dark bg */
    }

    .pay-hero p {
        font-size: 1.15rem;
        color: #cbd5e1;
        line-height: 1.7;
        max-width: 700px;
        margin: 0 auto 2.5rem;
        font-weight: 500;
    }

    .pay-btn-main {
        background-color: var(--primary);
        color: white;
        padding: 0.9rem 2.5rem;
        border-radius: 0.5rem; /* slightly less rounded, more professional */
        font-weight: 700;
        font-size: 1rem;
        text-decoration: none;
        box-shadow: 0 10px 25px -5px rgba(11, 121, 136, 0.4);
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .pay-btn-main:hover {
        background-color: var(--primary-hover);
        transform: translateY(-3px);
        box-shadow: 0 15px 30px -5px rgba(11, 121, 136, 0.5);
    }

    /* 3D Stacked Mockups */
    .hero-mockups {
        position: relative;
        width: 100%;
        max-width: 800px;
        margin: 5rem auto 0;
        height: 450px;
        perspective: 1500px;
    }

    .mockup-layer {
        position: absolute;
        left: 0;
        right: 0;
        margin: auto;
        width: 85%;
        border-radius: 12px;
        box-shadow: 0 25px 50px -12px rgba(0,0,0,0.15);
        border: 1px solid rgba(255,255,255,0.5);
        background: white;
        transition: transform 0.5s ease;
    }

    .mockup-layer img {
        width: 100%;
        height: auto;
        border-radius: 12px;
        display: block;
    }

    .layer-1 { transform: translateY(100px) rotateX(45deg) rotateZ(-5deg) scale(0.9); z-index: 1; opacity: 0.6; }
    .layer-2 { transform: translateY(50px) rotateX(45deg) rotateZ(-5deg) scale(0.95); z-index: 2; opacity: 0.8; }
    .layer-3 { transform: translateY(0px) rotateX(45deg) rotateZ(-5deg) scale(1); z-index: 3; box-shadow: -20px 30px 50px rgba(11, 121, 136, 0.2); }

    .hero-mockups:hover .layer-1 { transform: translateY(120px) rotateX(40deg) rotateZ(-2deg) scale(0.9); }
    .hero-mockups:hover .layer-2 { transform: translateY(60px) rotateX(40deg) rotateZ(-2deg) scale(0.95); }
    .hero-mockups:hover .layer-3 { transform: translateY(0px) rotateX(40deg) rotateZ(-2deg) scale(1.05); }


    /* Features Section (Clean White Cards) */
    .features-section {
        padding: 6rem 2rem;
        background: var(--bg-white);
        text-align: center;
    }

    .section-title {
        font-size: 2.2rem;
        font-weight: 900;
        margin-bottom: 4rem;
        color: var(--text-dark);
        letter-spacing: -0.02em;
    }

    .features-grid {
        max-width: 1100px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    .feat-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 2.5rem 2rem;
        transition: all 0.3s ease;
        text-align: center;
    }

    .feat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
        border-color: rgba(11, 121, 136, 0.2);
    }

    .feat-icon {
        color: var(--primary);
        font-size: 2.5rem;
        margin-bottom: 1.5rem;
    }

    .feat-card h3 {
        font-size: 1.25rem;
        font-weight: 800;
        margin-bottom: 1rem;
        color: var(--text-dark);
    }

    .feat-card p {
        color: var(--text-muted);
        line-height: 1.6;
        font-size: 0.95rem;
    }


    /* Workflow / Timeline Section */
    .workflow-section {
        padding: 6rem 2rem;
        background: var(--bg-gray);
        position: relative;
    }

    .timeline-container {
        max-width: 1200px;
        margin: 0 auto;
        position: relative;
    }

    /* Vertical Line */
    .timeline-container::before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        width: 2px;
        background-color: var(--border-color);
        /* Positioning based on language direction */
        left: 50%;
        transform: translateX(-50%);
    }

    .timeline-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6rem;
        position: relative;
        z-index: 2;
    }

    /* Alternating logic */
    .timeline-item:nth-child(even) {
        flex-direction: row-reverse;
    }

    .timeline-content {
        width: 35%;
    }
    
    .timeline-image-wrap {
        width: 55%;
        background: white;
        padding: 1rem;
        border-radius: 16px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        border: 1px solid var(--border-color);
    }

    .timeline-image-wrap img {
        width: 100%;
        border-radius: 8px;
        display: block;
    }

    /* The Dot */
    .timeline-dot {
        width: 20px;
        height: 20px;
        background-color: var(--primary);
        border: 4px solid var(--bg-gray);
        border-radius: 50%;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        box-shadow: 0 0 0 4px rgba(11, 121, 136, 0.2);
    }

    .timeline-content h3 {
        color: var(--primary);
        font-size: 1rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .timeline-content h4 {
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 1rem;
        color: var(--text-dark);
    }

    .timeline-content p {
        color: var(--text-muted);
        line-height: 1.7;
    }


    /* Bottom CTA Banner */
    .bottom-cta-section {
        padding: 4rem 2rem 8rem;
        background: var(--bg-white);
    }

    .cta-box {
        max-width: 900px;
        margin: 0 auto;
        background: #064852; /* Dark matching color */
        border-radius: 24px;
        padding: 4rem 2rem;
        text-align: center;
        color: white;
        box-shadow: 0 25px 50px -12px rgba(6, 72, 82, 0.4);
        background-image: radial-gradient(circle at top right, rgba(255,255,255,0.1) 0%, transparent 50%);
    }

    .cta-box h2 {
        font-size: 2.2rem;
        font-weight: 900;
        margin-bottom: 1rem;
    }

    .cta-box p {
        font-size: 1.1rem;
        opacity: 0.8;
        margin-bottom: 2.5rem;
    }

    .btn-white {
        background: white;
        color: var(--primary);
        padding: 0.9rem 2.5rem;
        border-radius: 0.5rem;
        font-weight: 800;
        text-decoration: none;
        display: inline-block;
        transition: 0.3s;
    }

    .btn-white:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    /* Animations */
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .hero-mockups { height: 350px; }
    }

    @media (max-width: 768px) {
        .pay-hero { padding-top: 8rem; }
        .hero-mockups { height: 250px; perspective: 800px; margin-top: 3rem; }
        .layer-1, .layer-2 { display: none; } /* Simplify on mobile */
        .layer-3 { transform: translateY(0) rotateX(10deg); width: 95%; }
        .hero-mockups:hover .layer-3 { transform: translateY(0) rotateX(5deg); }
        
        /* Timeline adjustment for mobile */
        .timeline-container::before { display: none; }
        .timeline-dot { display: none; }
        .timeline-item, .timeline-item:nth-child(even) {
            flex-direction: column;
            text-align: center;
            gap: 2rem;
            margin-bottom: 4rem;
        }
        .timeline-content, .timeline-image-wrap { width: 100%; }
        
        .pay-nav { top: auto; bottom: 2rem; }
    }
</style>

<div class="pay-sys-wrap" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <!-- Fixed Back Button -->
    <a href="{{ route('home') }}" class="pay-nav">
        <i class="fa-solid fa-arrow-{{ $isArabic ? 'right' : 'left' }}"></i> {{ $backLabel }}
    </a>

    <!-- 1. Hero Section -->
    <header class="pay-hero">
        <div class="pay-hero-inner">
            <h1>
                {{ $isArabic ? 'بسط عملياتك المالية،' : 'Simplify Your Payroll,' }} <br>
                <span>{{ $isArabic ? 'مكن فريقك.' : 'Empower Your Team.' }}</span>
            </h1>
            <p>{{ $isArabic ? 'نظام Corewise يقوم بأتمتة سير العمل المالي المعقد. جرب منصة سلسة تدمج الرواتب، الضرائب المحلية، الحضور، والموارد البشرية في مكان واحد.' : 'Corewise automates complex financial workflows. Experience seamless payroll with localized taxes, attendance, and HR in one intuitive platform.' }}</p>
            
            @if (!empty($page['primary']['href'] ?? null))
                <a href="{{ $page['primary']['href'] }}" class="pay-btn-main">
                    {{ $page['primary']['label'] }} 
                </a>
            @endif

            <!-- 3D Stacked Dashboard Mockup -->
            <div class="hero-mockups">
                <!-- Using a generic internal path, you can replace with your actual images -->
                <div class="mockup-layer layer-1"><img src="{{ asset('images/payroll1.png') }}" alt="Dashboard Background"></div>
                <div class="mockup-layer layer-2"><img src="{{ asset('images/payroll2.png') }}" alt="Dashboard Middle"></div>
                <div class="mockup-layer layer-3"><img src="{{ asset('images/payroll3.png') }}" alt="Dashboard Front"></div>
            </div>
        </div>
    </header>

    <!-- 2. Features Section (Cards) -->
    @if($cards->count() > 0)
    <section class="features-section">
        <h2 class="section-title">{{ $isArabic ? 'لماذا تختار Corewise للرواتب؟' : 'Why Corewise is the Smart Choice for Payroll' }}</h2>
        
        <div class="features-grid">
            @foreach($cards as $index => $card)
            @php 
                // Mapping icons to match the image style (Gears, Globe, Analytics)
                $icons = ['fa-gears', 'fa-globe', 'fa-chart-line', 'fa-shield-halved']; 
            @endphp
            <div class="feat-card">
                <div class="feat-icon">
                    <i class="fa-solid {{ $icons[$index % count($icons)] }}"></i>
                </div>
                <h3>{{ $card['title'] }}</h3>
                <p>{{ $card['text'] }}</p>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- 3. Workflow Timeline Section -->
    @if($sections->count() > 0)
    <section class="workflow-section">
        <h2 class="section-title" style="text-align: center;">{{ $isArabic ? 'كيف يسهل Corewise سير عملك' : 'How Corewise Streamlines Your Workflow' }}</h2>
        
        <div class="timeline-container">
            @foreach ($sections as $index => $section)
                <div class="timeline-item">
                    <!-- Text Content -->
                    <div class="timeline-content" style="{{ $isArabic ? 'text-align: right;' : 'text-align: left;' }}">
                        <h3>{{ $isArabic ? 'الخطوة' : 'Step' }} {{ $index + 1 }}</h3>
                        <h4>{{ $section['title'] }}</h4>
                        <p>{{ $section['body'] }}</p>
                    </div>

                    <!-- Center Dot -->
                    <div class="timeline-dot"></div>

                    <!-- Image Content -->
                    <div class="timeline-image-wrap">
                        <img src="{{ asset('images/payroll' . ($index + 1) . '.png') }}" alt="{{ $section['title'] }}">
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- 4. Bottom CTA Section -->
    <section class="bottom-cta-section">
        <div class="cta-box">
            <h2>{{ $isArabic ? 'مستعد لتحويل عملياتك المالية؟' : 'Ready to transform your financial operations?' }}</h2>
            <p>{{ $isArabic ? 'ابدأ مع Corewise اليوم واكتشف الفرق.' : 'Get started with Corewise today.' }}</p>
            
            @if (!empty($page['secondary']['href'] ?? null))
                <a href="{{ $page['secondary']['href'] }}" class="btn-white">
                    {{ $page['secondary']['label'] }}
                </a>
            @else
                <a href="#" class="btn-white">
                    {{ $isArabic ? 'احجز عرضاً توضيحياً' : 'Schedule a Demo' }}
                </a>
            @endif
        </div>
    </section>

</div>
@endsection