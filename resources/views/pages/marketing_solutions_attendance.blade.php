@extends('layouts.public')

@section('title', $page['title'])

@section('content')
@php
    $isArabic = app()->getLocale() === 'ar';
    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backLabel = $isArabic ? 'الرجوع للحلول' : 'Back to Solutions';
@endphp

<style>
    /* * Corewise Clean Design System Variables */
    .att-sys-wrap {
        --primary: #0B7988;
        --primary-hover: #085a66;
        --bg-white: #ffffff;
        --bg-gray: #f8fafc;
        --text-dark: #0f172a;
        --text-muted: #64748b;
        --border-color: #e2e8f0;

        font-family: 'Cairo', sans-serif;
        background-color: var(--bg-white);
        /* Subtle grid background */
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
    .att-nav {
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

    .att-nav:hover {
        background: var(--bg-gray);
        color: var(--primary);
        border-color: rgba(11, 121, 136, 0.3);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(11, 121, 136, 0.15);
    }

    [dir="rtl"] .att-nav { right: 2rem; }
    [dir="ltr"] .att-nav { left: 2rem; }

    /* Hero Section (Centered & Clean) */
    .att-hero {
        padding: 10rem 2rem 4rem;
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

    .att-hero-inner {
        max-width: 1000px;
        margin: 0 auto;
        animation: fadeInDown 1s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .att-hero h1 {
        font-size: clamp(2.5rem, 5vw, 4.2rem);
        font-weight: 900;
        color: #ffffff;
        line-height: 1.15;
        margin-bottom: 1.5rem;
        letter-spacing: -0.03em;
    }

    .att-hero h1 span {
        color: #2ed2c4; /* Bright cyan for contrast */
    }

    .att-hero p {
        font-size: 1.15rem;
        color: #cbd5e1;
        line-height: 1.7;
        max-width: 700px;
        margin: 0 auto 2.5rem;
        font-weight: 500;
    }

    .att-btn-main {
        background-color: var(--primary);
        color: white;
        padding: 0.9rem 2.5rem;
        border-radius: 0.5rem;
        font-weight: 700;
        font-size: 1rem;
        text-decoration: none;
        box-shadow: 0 10px 25px -5px rgba(11, 121, 136, 0.4);
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .att-btn-main:hover {
        background-color: var(--primary-hover);
        transform: translateY(-3px);
        box-shadow: 0 15px 30px -5px rgba(11, 121, 136, 0.5);
    }

    /* Floating Hero Visuals - Composite Layout */
    .att-composite-wrapper {
        position: relative;
        max-width: 1200px;
        margin: 6rem auto 3rem;
        height: 600px; /* Reduced from 680px to fix empty space */
    }

    .att-comp-shape {
        position: absolute;
        background-color: var(--primary);
        border-radius: 8px;
        transform: rotate(45deg);
        z-index: 1;
        opacity: 0.9;
        box-shadow: 0 10px 20px rgba(11, 121, 136, 0.2);
    }

    /* Decorative Floating Diamonds */
    .shape-1 { width: 70px; height: 70px; top: 10%; right: 0%; }
    .shape-2 { width: 45px; height: 45px; bottom: 20%; right: -2%; opacity: 0.6; }
    .shape-3 { width: 110px; height: 110px; bottom: 5%; left: 5%; }
    .shape-4 { width: 55px; height: 55px; top: -5%; left: 20%; opacity: 0.5; }

    /* Main Dashboard Image */
    .att-comp-main {
        position: absolute;
        right: 0%;
        top: 5%;
        width: 82%;
        z-index: 2;
        border-radius: 16px;
        box-shadow: 0 25px 60px -15px rgba(11, 121, 136, 0.3);
        border: 4px solid white;
        transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .att-comp-main img {
        width: 100%; height: auto; border-radius: 12px; display: block;
    }

    /* Mobile Phone Image */
    .att-comp-mobile {
        position: absolute;
        left: 2%;
        top: -5%;
        width: 26%;
        z-index: 3;
        border-radius: 24px;
        box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.25);
        border: 5px solid white;
        transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .att-comp-mobile img {
        width: 100%; height: auto; border-radius: 19px; display: block;
    }

    /* Stats Small Card Image */
    .att-comp-card {
        position: absolute;
        right: 15%; /* Moved slightly left */
        bottom: 15%; /* Moved up so it overlaps with the main image */
        width: 45%;
        z-index: 4;
        border-radius: 16px;
        box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.2);
        border: 4px solid white;
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .att-comp-card img {
        width: 100%; height: auto; border-radius: 12px; display: block;
    }

    /* Hover Animations for the composite */
    .att-composite-wrapper:hover .att-comp-main { transform: translateY(-5px); }
    .att-composite-wrapper:hover .att-comp-mobile { transform: translateY(-12px); }
    .att-composite-wrapper:hover .att-comp-card { transform: translateY(-8px) scale(1.02); }

    /* Two Column Macro Layout (Like the mockup) */
    .att-macro-layout {
        max-width: 1400px;
        margin: 6rem auto 4rem;
        padding: 0 2rem;
        display: grid;
        grid-template-columns: 1fr;
        gap: 5rem;
    }

    @media (min-width: 1024px) {
        .att-macro-layout {
            grid-template-columns: 1.1fr 0.9fr; /* Left side slightly larger */
        }
    }

    /* --- LEFT COLUMN --- */
    .att-left-col {
        display: flex;
        flex-direction: column;
        gap: 5rem;
    }

    /* Features Grid */
    .att-features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.5rem;
    }

    .att-f-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 2rem;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        text-align: start;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }

    .att-f-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.06);
        border-color: rgba(11, 121, 136, 0.2);
    }

    .att-f-icon {
        color: var(--primary);
        font-size: 2rem;
        margin-bottom: 1.25rem;
        background: rgba(11, 121, 136, 0.08);
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }

    .att-f-card h3 {
        font-size: 1.15rem;
        font-weight: 800;
        margin-bottom: 0.75rem;
        color: var(--text-dark);
    }

    .att-f-card p {
        color: var(--text-muted);
        line-height: 1.6;
        font-size: 0.9rem;
    }

    /* Split Section (Image + Bullets) */
    .att-split-section {
        background: white;
        border-radius: 24px;
        border: 1px solid var(--border-color);
        overflow: hidden;
        display: grid;
        grid-template-columns: 1fr;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }

    @media (min-width: 640px) {
        .att-split-section {
            grid-template-columns: 1fr 1fr;
        }
    }

    .att-split-img {
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--bg-gray);
        padding: 2rem;
        overflow: hidden;
    }

    .att-split-img img {
        width: 100%;
        height: auto;
        object-fit: contain;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }

    .att-split-content {
        padding: 3rem 2rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .att-split-content h2 {
        font-size: 1.8rem;
        font-weight: 900;
        margin-bottom: 2rem;
        color: var(--text-dark);
        line-height: 1.2;
    }

    .att-bullet {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .att-bullet i {
        color: white;
        background: var(--primary);
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        flex-shrink: 0;
        margin-top: 3px;
    }

    .att-bullet p {
        color: var(--text-dark);
        font-weight: 700;
        font-size: 1rem;
    }


    /* --- RIGHT COLUMN --- */
    .att-right-col {
        display: flex;
        flex-direction: column;
        gap: 4rem;
    }

    /* Timeline Workflow */
    .att-workflow-title {
        font-size: 2rem;
        font-weight: 900;
        margin-bottom: 3rem;
        color: var(--text-dark);
        text-align: center;
        line-height: 1.2;
    }

    .att-timeline {
        position: relative;
    }

    /* Directional Borders for Timeline */
    [dir="rtl"] .att-timeline {
        padding-right: 2rem;
        border-right: 2px solid var(--border-color);
    }
    [dir="ltr"] .att-timeline {
        padding-left: 2rem;
        border-left: 2px solid var(--border-color);
    }

    .att-time-item {
        position: relative;
        margin-bottom: 4rem;
    }

    .att-time-item:last-child {
        margin-bottom: 0;
    }

    .att-time-dot {
        position: absolute;
        top: 0;
        width: 20px;
        height: 20px;
        background-color: var(--primary);
        border: 4px solid var(--bg-white);
        border-radius: 50%;
        box-shadow: 0 0 0 4px rgba(11, 121, 136, 0.15);
    }

    [dir="rtl"] .att-time-dot { right: -2.65rem; }
    [dir="ltr"] .att-time-dot { left: -2.65rem; }

    .att-time-content h3 {
        font-size: 1rem;
        color: var(--primary);
        font-weight: 800;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .att-time-content h4 {
        font-size: 1.4rem;
        font-weight: 900;
        color: var(--text-dark);
        margin-bottom: 1rem;
    }

    .att-time-content p {
        color: var(--text-muted);
        line-height: 1.6;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
    }

    .att-time-img {
        background: white;
        padding: 0.75rem;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }

    .att-time-img img {
        width: 100%;
        border-radius: 6px;
        display: block;
    }

    /* CTA Box */
    .att-cta-box {
        background: #064852; /* Dark matching color */
        border-radius: 24px;
        padding: 3rem 2rem;
        text-align: center;
        color: white;
        box-shadow: 0 20px 40px -10px rgba(6, 72, 82, 0.4);
        background-image: radial-gradient(circle at top right, rgba(255,255,255,0.08) 0%, transparent 60%);
        margin-top: auto; /* Pushes it to the bottom of the column if needed */
    }

    .att-cta-box h2 {
        font-size: 1.8rem;
        font-weight: 900;
        margin-bottom: 1rem;
        line-height: 1.3;
    }

    .att-cta-box p {
        font-size: 1rem;
        opacity: 0.8;
        margin-bottom: 2rem;
    }

    .btn-white {
        background: white;
        color: var(--primary);
        padding: 0.85rem 2rem;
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
    @media (max-width: 900px) {
        .att-nav { top: auto; bottom: 2rem; }
        .att-hero { padding-top: 6rem; }
        .att-macro-layout { gap: 4rem; }
        .att-composite-wrapper { height: 350px; }
    }

    @media (max-width: 600px) {
        .att-composite-wrapper { height: 260px; margin-top: 3rem; }
        .att-comp-main { width: 85%; right: 0; top: 20%; }
        .att-comp-mobile { width: 30%; left: 0; top: 5%; border-width: 3px; }
        .att-comp-card { width: 55%; right: 5%; bottom: 0; border-width: 2px; }
        .att-comp-shape { display: none; }
    }
</style>

<div class="att-sys-wrap" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <!-- Fixed Back Button -->
    <a href="{{ route('home') }}" class="att-nav">
        <i class="fa-solid fa-arrow-{{ $isArabic ? 'right' : 'left' }}"></i> {{ $backLabel }}
    </a>

    <!-- 1. Hero Section -->
    <header class="att-hero">
        <div class="att-hero-inner">
            <h1>
                {{ $isArabic ? 'حسّن وقتك،' : 'Optimize Time,' }} <br>
                <span>{{ $isArabic ? 'مكّن قوى العمل لديك.' : 'Empower Your Workforce.' }}</span>
            </h1>
            <p>{{ $isArabic ? 'يقوم نظامنا بأتمتة تتبع الوقت، الجدولة، وإدارة الإجازات لفريق أكثر إنتاجية وكفاءة.' : 'Corewise automates time tracking, scheduling, and leave management for a more productive team.' }}</p>
            
            @if (!empty($page['primary']['href'] ?? null))
                <a href="{{ $page['primary']['href'] }}" class="att-btn-main">
                    <i class="fa-regular fa-clock"></i> {{ $page['primary']['label'] }} 
                </a>
            @endif

            <!-- Hero Main Visual Composite -->
            <div class="att-composite-wrapper">
                <!-- Decorative Shapes (Floating Diamonds) -->
                <div class="att-comp-shape shape-1"></div>
                <div class="att-comp-shape shape-2"></div>
                <div class="att-comp-shape shape-3"></div>
                <div class="att-comp-shape shape-4"></div>

                <!-- Main Dashboard Image -->
                <div class="att-comp-main">
                    <img src="{{ asset('images/attendance_dashboard.png') }}" alt="Attendance Dashboard">
                </div>
                
                <!-- Mobile App Image -->
                <div class="att-comp-mobile">
                    <img src="{{ asset('images/mobile_img1.jpeg') }}" alt="Attendance Mobile App">
                </div>

                <!-- Stats Card Image (Bottom Overlap) -->
                <div class="att-comp-card">
                    <img src="{{ asset('images/attendance_stats.png') }}" alt="Attendance Stats">
                </div>
            </div>
        </div>
    </header>

    <!-- 2. Macro Layout (2 Columns on Desktop) -->
    <div class="att-macro-layout">
        
        <!-- LEFT COLUMN -->
        <div class="att-left-col">
            
            <!-- Features Cards -->
            @if($cards->count() > 0)
            <div class="att-features-grid">
                @foreach($cards->take(3) as $index => $card)
                @php 
                    // Icons mapping based on the image (Clock, Calendar, Chart)
                    $icons = ['fa-clock-rotate-left', 'fa-calendar-check', 'fa-chart-pie']; 
                @endphp
                <div class="att-f-card">
                    <div class="att-f-icon">
                        <i class="fa-solid {{ $icons[$index % count($icons)] }}"></i>
                    </div>
                    <h3>{{ $card['title'] }}</h3>
                    <p>{{ $card['text'] }}</p>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Split Section (Image + Bullets) -->
            @if($bullets->count() > 0)
            <div class="att-split-section">
                <div class="att-split-img">
                    <img src="{{ asset('images/attendance_stats.png') }}" alt="Team Management">
                </div>
                <div class="att-split-content">
                    <h2>{{ $isArabic ? 'إدارة وقت بلا مجهود' : 'Effortless Time Management' }}</h2>
                    @foreach($bullets as $bullet)
                    <div class="att-bullet">
                        <i class="fa-solid fa-check"></i>
                        <p>{{ $bullet }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>

        <!-- RIGHT COLUMN -->
        <div class="att-right-col">
            
            <!-- Workflow Timeline Section -->
            @if($sections->count() > 0)
            <div>
                <h2 class="att-workflow-title">{{ $isArabic ? 'كيف نسهل سير عملك' : 'How Corewise Streamlines Your Workflow' }}</h2>
                <div class="att-timeline">
                    @foreach ($sections as $index => $section)
                        <div class="att-time-item">
                            <div class="att-time-dot"></div>
                            <div class="att-time-content">
                                <h3>{{ $isArabic ? 'الخطوة' : 'Step' }} {{ $index + 1 }}</h3>
                                <h4>{{ $section['title'] }}</h4>
                                <p>{{ $section['body'] }}</p>
                                @php
                                    $timeImages = ['images/attendance.png', 'images/attendance2.png', 'images/attendance_stats.png'];
                                @endphp
                                <div class="att-time-img">
                                    <img src="{{ asset($timeImages[$index % count($timeImages)]) }}" alt="{{ $section['title'] }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- CTA Box -->
            <div class="att-cta-box">
                <h2>{{ $isArabic ? 'مستعد لتحويل إدارة وقتك؟' : 'Ready to transform your time management?' }}</h2>
                <p>{{ $isArabic ? 'ابدأ معنا اليوم واكتشف الفرق.' : 'Get started with Corewise today.' }}</p>
                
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

        </div>

    </div>

</div>
@endsection