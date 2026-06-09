@extends('layouts.public')

@section('title', $page['title'] ?? 'Our Team')

@section('content')
@php
    $isArabic = app()->getLocale() === 'ar';
    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backLabel = $isArabic ? 'العودة للرئيسية' : 'Back to Home';
@endphp

<style>
    :root {
        --primary: #0B7988;
        --primary-dark: #064852;
        --text-dark: #0f172a;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
        --bg-main: #f8fafc;
    }

    /* الخلفية المخططة رأسياً تعطي طابعاً هندسياً */
    .team-wrap {
        font-family: 'Cairo', sans-serif;
        background-color: var(--bg-main);
        background-image: linear-gradient(90deg, rgba(0, 0, 0, 0.03) 1px, transparent 1px);
        background-size: 80px 100%;
        min-height: 100vh;
        overflow-x: hidden;
        color: var(--text-dark);
        padding-bottom: 4rem;
    }

    /* Fixed Back Navigation */
    .team-nav {
        position: fixed;
        top: 2rem;
        z-index: 100;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        padding: 0.7rem 1.5rem;
        border-radius: 99px;
        color: var(--text-dark);
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
    }

    .team-nav:hover {
        color: var(--primary);
        border-color: var(--primary);
        transform: translateY(-2px);
    }

    [dir="rtl"] .team-nav { right: 2rem; left: auto; }
    [dir="ltr"] .team-nav { left: 2rem; right: auto; }

    /* =========================================
       1. HERO SECTION
       ========================================= */
    .team-hero {
        text-align: center;
        padding: 10rem 2rem 6rem;
        max-width: 900px;
        margin: 0 auto;
        position: relative;
        z-index: 10;
        animation: fadeInDown 1s ease-out forwards;
    }

    .team-hero h1 {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 900;
        color: var(--primary-dark);
        line-height: 1.2;
        margin-bottom: 1.5rem;
    }

    .team-hero h1 span {
        display: block;
        font-size: clamp(1.5rem, 3vw, 2.2rem);
        color: var(--text-dark);
        font-weight: 700;
        margin-top: 0.5rem;
    }

    .team-hero p {
        font-size: 1.1rem;
        color: var(--text-muted);
        line-height: 1.8;
        max-width: 700px;
        margin: 0 auto;
    }

    /* =========================================
       2. BENTO GRID GALLERY
       ========================================= */
    .bento-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.5rem;
        max-width: 1100px;
        margin: 0 auto 8rem;
        padding: 0 2rem;
        position: relative;
        z-index: 10;
    }

    @media (min-width: 768px) {
        .bento-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (min-width: 1024px) {
        .bento-grid {
            grid-template-columns: repeat(3, 1fr);
            grid-template-rows: 1fr 1fr;
        }
        .card-mohamed { grid-column: 3; grid-row: 1 / span 2; }
    }

    .t-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        display: flex;
        flex-direction: column;
        border: 1px solid var(--border-color);
        transition: transform 0.3s, box-shadow 0.3s;
        height: 100%;
    }

    .t-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.08); }

    .img-wrapper {
        width: 100%;
        height: 250px;
        overflow: hidden;
    }

    .t-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top;
        transition: transform 0.5s ease;
    }

    .t-card:hover img {
        transform: scale(1.05);
    }

    .t-card.large-card .img-wrapper {
        height: 100%;
        min-height: 400px;
        flex-grow: 1;
    }

    .t-card-info {
        padding: 1.5rem;
        text-align: center;
        background: white;
        flex-shrink: 0;
    }

    .t-card-info h3 {
        font-size: 1.3rem;
        font-weight: 900;
        color: var(--text-dark);
    }

    .t-card-info p {
        font-size: 0.75rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 0.4rem;
        font-weight: 700;
    }

    /* =========================================
       3. CLARITY SECTION
       ========================================= */
    .clarity-section {
        max-width: 1100px;
        margin: 0 auto 8rem;
        padding: 0 2rem;
        display: grid;
        grid-template-columns: 1fr;
        gap: 4rem;
        align-items: center;
    }

    @media (min-width: 1024px) {
        .clarity-section { grid-template-columns: 1fr 1.2fr; }
    }

    .clarity-text h2 {
        font-size: 2rem;
        font-weight: 900;
        color: var(--primary-dark);
        margin-bottom: 1.5rem;
    }

    .clarity-text p {
        color: var(--text-muted);
        line-height: 1.8;
        font-size: 1.05rem;
        margin-bottom: 1rem;
    }

    .clarity-image img {
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        width: 100%;
        display: block;
    }

    /* =========================================
       4. PILLARS / VALUES SECTION
       ========================================= */
    .pillars-section {
        max-width: 1100px;
        margin: 0 auto 8rem;
        padding: 0 2rem;
    }

    .section-title {
        text-align: center;
        font-size: 2rem;
        font-weight: 900;
        color: var(--text-dark);
        margin-bottom: 3rem;
        position: relative;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 2px;
        background-color: var(--border-color);
    }

    .pillars-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
    }

    .pillar-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 3rem 2rem;
        text-align: center;
        transition: 0.3s;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }

    .pillar-card:hover {
        border-color: var(--primary);
        box-shadow: 0 15px 30px rgba(0,0,0,0.05);
        transform: translateY(-5px);
    }

    .pillar-icon {
        font-size: 1.5rem;
        color: var(--text-dark);
        margin-bottom: 1.5rem;
    }

    .pillar-card h3 {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 1rem;
    }

    .pillar-card p {
        color: var(--text-muted);
        line-height: 1.7;
        font-size: 0.95rem;
    }

    /* =========================================
       5. CTA SECTION
       ========================================= */
    .cta-section {
        text-align: center;
        padding: 4rem 2rem;
    }

    .cta-section h2 {
        font-size: 2.2rem;
        font-weight: 900;
        color: var(--primary-dark);
        margin-bottom: 1rem;
    }

    .cta-section p {
        color: var(--text-muted);
        font-size: 1.1rem;
        margin-bottom: 2.5rem;
    }

    .btn-dark-teal {
        background: var(--primary-dark);
        color: white;
        padding: 1rem 2.5rem;
        border-radius: 12px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn-dark-teal:hover {
        background: #032c32;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(6, 72, 82, 0.3);
    }

    /* Animations */
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-up { animation: fadeUp 1s ease-out forwards; opacity: 0; }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="team-wrap" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <!-- Navigation Back -->
    <a href="{{ route('home') }}" class="team-nav">
        <i class="fa-solid fa-arrow-{{ $isArabic ? 'right' : 'left' }}"></i> {{ $backLabel }}
    </a>

    <!-- 1. HERO SECTION -->
    <header class="team-hero">
        <h1>
            {{ $isArabic ? 'نلتقي بالأشخاص خلف الابتكار' : 'Meet the People Behind the Innovation' }}
            <span dir="ltr">{{ $isArabic ? 'Meet the People Behind the Innovation' : 'نلتقي بالأشخاص خلف الابتكار' }}</span>
        </h1>
        <p>
            {{ $page['subtitle'] ?? ($isArabic ? 'فريقنا هو جوهر شركتنا المميزة. نجمع بين الخبرة العميقة والرؤية المستقبلية لبناء حلول مستدامة تعكس الشفافية والقوة المؤسسية.' : 'Our team is the core of our distinctive company. We combine deep expertise and future vision to build sustainable solutions reflecting transparency and institutional strength.') }}
        </p>
    </header>

    <!-- 2. BENTO GRID GALLERY (5 Team Members) -->
    <div class="bento-grid">
        
        <!-- Card 1: Elsadat -->
        <div class="t-card animate-fade-up" style="animation-delay: 0.1s;">
            <div class="img-wrapper">
                <img src="{{ asset('images/elsadat.jpeg') }}" onerror="this.src='https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=500&q=80'" alt="Elsadat">
            </div>
            <div class="t-card-info">
                <h3>Elsadat</h3>
                <p>Flutter Developer</p>
            </div>
        </div>

        <!-- Card 2: Ahmed Elshrief -->
        <div class="t-card animate-fade-up" style="animation-delay: 0.2s;">
            <div class="img-wrapper">
                <img src="{{ asset('images/ahmed_elshrief.jpeg') }}" onerror="this.src='https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=500&q=80'" alt="Ahmed Elshrief">
            </div>
            <div class="t-card-info">
                <h3>Ahmed Elshrief</h3>
                <p>N8n Automation</p>
            </div>
        </div>

        <!-- Card 3: Mohamed Sharshar (Large Right Spanning Card) -->
        <div class="t-card large-card card-mohamed animate-fade-up" style="animation-delay: 0.3s;">
            <div class="img-wrapper">
                <img src="{{ asset('images/mohamed_sharshar.jpeg') }}" onerror="this.src='https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=800&q=80'" alt="Mohamed Sharshar">
            </div>
            <div class="t-card-info">
                <h3>Mohamed Sharshar</h3>
                <p>{{ $isArabic ? 'الرئيس التنفيذي | Chief Executive Officer' : 'Chief Executive Officer | الرئيس التنفيذي' }}</p>
            </div>
        </div>

        <!-- Card 4: Shahd Alrashidy -->
        <div class="t-card animate-fade-up" style="animation-delay: 0.4s;">
            <div class="img-wrapper">
                <img src="{{ asset('images/shahd_alrashidy.jpeg') }}" onerror="this.src='https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=500&q=80'" alt="Shahd Alrashidy">
            </div>
            <div class="t-card-info">
                <h3>Shahd Alrashidy</h3>
                <p>Design Lead</p>
            </div>
        </div>

        <!-- Card 5: Mostafa Labib -->
        <div class="t-card animate-fade-up" style="animation-delay: 0.5s;">
            <div class="img-wrapper">
                <img src="{{ asset('images/mostafa_labib.jpeg') }}" onerror="this.src='https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=500&q=80'" alt="Mostafa Labib">
            </div>
            <div class="t-card-info">
                <h3>Mostafa Labib</h3>
                <p>Data Engineer</p>
            </div>
        </div>
        
    </div>

    <!-- 3. CLARITY SECTION -->
    <div class="clarity-section">
        <div class="clarity-text">
            <h2>{{ $isArabic ? 'بيئة عمل مبنية على الوضوح' : 'A Workspace Built on Clarity' }}</h2>
            <p dir="rtl" class="{{ $isArabic ? '' : 'hidden' }}">في Corewise، نؤمن بأن المساحات التي نعمل بها تعكس طريقة تفكيرنا. بيئتنا مصممة لتشجيع الشفافية والتفكير الهيكلي. و كتقليد دقيق، نحن لا نبني فقط برمجيات، نحن نؤسس بنى تحتية رقمية متينة.</p>
            <p dir="ltr">Our workspace is a reflection of our brand—minimal, highly functional, and flooded with clarity. We prioritize structural integrity in our code, our relationships, and our daily operations.</p>
        </div>
        <div class="clarity-image">
            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1000&q=80" alt="Office Workspace">
        </div>
    </div>

    <!-- 4. STRUCTURAL PILLARS (VALUES) -->
    <div class="pillars-section">
        <h2 class="section-title">Our Structural Pillars</h2>
        <div class="pillars-grid">
            @if($cards->count() > 0)
                @foreach($cards as $index => $card)
                    @php $icons = ['fa-lightbulb', 'fa-handshake', 'fa-compass-drafting']; @endphp
                    <div class="pillar-card animate-fade-up" style="animation-delay: {{ 0.1 * $index }}s;">
                        <i class="fa-solid {{ $icons[$index % count($icons)] }} pillar-icon"></i>
                        <h3>{{ $card['title'] }}</h3>
                        <p>{{ $card['text'] }}</p>
                    </div>
                @endforeach
            @else
                <!-- Fallback Data matching the image -->
                <div class="pillar-card animate-fade-up" style="animation-delay: 0.1s;">
                    <i class="fa-regular fa-lightbulb pillar-icon"></i>
                    <h3>Clarity</h3>
                    <p>Operating with complete transparency, illuminating the path forward for our partners.</p>
                </div>
                <div class="pillar-card animate-fade-up" style="animation-delay: 0.2s;">
                    <i class="fa-solid fa-handshake-angle pillar-icon"></i>
                    <h3>التعاون المشترك</h3>
                    <p>نبني نجاحنا على أسس متينة من الثقة والشراكة الفعالة مع عملائنا وفريقنا.</p>
                </div>
                <div class="pillar-card animate-fade-up" style="animation-delay: 0.3s;">
                    <i class="fa-solid fa-compass-drafting pillar-icon"></i>
                    <h3>Precision</h3>
                    <p>Every decision is measured, calculated, and executed with the highest level of detail.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- 5. CTA SECTION -->
    <div class="cta-section">
        <h2>{{ $isArabic ? 'كن جزءاً من بنيتنا' : 'Become Part of Our Structure' }}</h2>
        <p>We are always looking for visionary architects of the digital world.</p>
        
        @if (!empty($page['primary']['href'] ?? null))
            <a href="{{ $page['primary']['href'] }}" class="btn-dark-teal mt-4">
                {{ $page['primary']['label'] }} <i class="fa-solid fa-arrow-{{ $isArabic ? 'left' : 'right' }}"></i>
            </a>
        @else
            <a href="{{ route('careers.index') }}" class="btn-dark-teal mt-4">
                <i class="fa-solid fa-arrow-{{ $isArabic ? 'left' : 'right' }}"></i> 
                {{ $isArabic ? 'عرض الوظائف المتاحة' : 'See Open Roles' }}
            </a>
        @endif
    </div>

</div>
@endsection