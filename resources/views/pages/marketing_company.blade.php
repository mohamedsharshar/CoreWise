@extends('layouts.public')

@section('title', $page['title'] ?? 'About Us')

@section('content')
@php
    $isArabic = app()->getLocale() === 'ar';
    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backLabel = $isArabic ? 'العودة' : 'Back';
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&display=swap');

    :root {
        --primary: #0B7988;
        --primary-hover: #085a66;
        --text-dark: #0f172a;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
        --bg-light: #f8fafc;
    }

    body {
        background-color: #ffffff;
    }

    /* =========================================
       1. HERO SECTION (SLANTED CARDS & BG)
       ========================================= */
    .full-page-bg {
        position: relative;
        min-height: 100vh;
        background-image: url('images/about_hero.png');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }

    .bg-overlay {
        position: absolute;
        inset: 0;
        /* Fades from light at top to dark teal at bottom */
        background: linear-gradient(to bottom, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.6) 40%, rgba(11, 121, 136, 0.95) 100%);
        z-index: 1;
    }

    .content-wrapper {
        position: relative;
        z-index: 10;
        max-width: 1050px;
        margin: 0 auto;
        padding: 6rem 2rem 6rem;
    }

    /* Typography */
    html[dir="ltr"] .serif-heading {
        font-family: 'Playfair Display', Georgia, serif;
    }
    html[dir="rtl"] .serif-heading {
        font-family: 'Cairo', sans-serif;
        font-weight: 900;
    }

    /* Fixed Back Navigation */
    .about-nav {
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
        font-family: 'Cairo', sans-serif;
    }

    .about-nav:hover {
        color: var(--primary);
        border-color: var(--primary);
        transform: translateY(-2px);
    }

    [dir="rtl"] .about-nav { right: 2rem; left: auto; }
    [dir="ltr"] .about-nav { left: 2rem; right: auto; }

    /* Slanted Card Styling */
    .j-card {
        background: white;
        border-radius: 24px;
        padding: 0.75rem; 
        display: flex;
        margin-bottom: 2.5rem;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        align-items: stretch;
        gap: 1.5rem;
        font-family: 'Cairo', sans-serif;
    }

    .j-card-reverse { flex-direction: row-reverse; }

    .j-img-box {
        flex: 1;
        border-radius: 18px;
        overflow: hidden;
        min-height: 250px;
    }

    .j-img-box img {
        width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;
    }
    
    .j-card:hover .j-img-box img { transform: scale(1.05); }

    .j-text-box {
        flex: 1.5;
        padding: 1.5rem 2rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        border-top: 5px solid var(--primary);
        margin-top: 0.5rem; 
    }

    /* Slanted Shapes using Clip-Path */
    [dir="ltr"] .shape-slant-right { clip-path: polygon(0 0, 100% 0, 85% 100%, 0% 100%); }
    [dir="rtl"] .shape-slant-right { clip-path: polygon(0 0, 100% 0, 100% 100%, 15% 100%); }


    /* =========================================
       2. DETAILED SECTIONS (MINIMALIST)
       ========================================= */
    .detailed-sections-wrap {
        background-color: white;
        position: relative;
        z-index: 20;
        font-family: 'Cairo', sans-serif;
    }

    /* Section Headings */
    .section-heading-min {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        margin-bottom: 3rem;
    }

    .section-num-min {
        font-size: 3.5rem;
        font-weight: 900;
        color: var(--border-color);
        line-height: 1;
        letter-spacing: -0.05em;
    }

    .section-title-min {
        font-size: 2rem;
        font-weight: 900;
        color: var(--text-dark);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    /* Our Story Section */
    .story-section {
        max-width: 1200px;
        margin: 0 auto;
        padding: 8rem 2rem 4rem;
    }

    .story-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 4rem;
        align-items: center;
    }

    @media (min-width: 1024px) {
        .story-grid { grid-template-columns: 1fr 1fr; }
    }

    .story-text { font-size: 1.1rem; color: var(--text-muted); line-height: 1.8; }
    .story-text p { margin-bottom: 1.5rem; }

    .story-img-wrap {
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
    }
    .story-img-wrap img {
        width: 100%; height: auto; aspect-ratio: 4/3; object-fit: cover; display: block; transition: transform 0.5s;
    }
    .story-img-wrap:hover img { transform: scale(1.03); }

    /* Our Values Section */
    .values-section {
        background: var(--bg-light);
        padding: 6rem 2rem;
    }

    .values-container { max-width: 1200px; margin: 0 auto; }
    .values-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; }

    .val-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 2.5rem;
        transition: all 0.3s ease;
    }
    .val-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.05);
        border-color: rgba(11, 121, 136, 0.3);
    }

    .val-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
    .val-title-wrap { display: flex; align-items: center; gap: 0.75rem; }
    .val-num-small { font-size: 0.85rem; font-weight: 800; color: var(--text-muted); }
    .val-card h3 { font-size: 1.25rem; font-weight: 800; color: var(--text-dark); text-transform: uppercase; letter-spacing: 0.05em; }
    .val-icon { font-size: 1.5rem; color: #cbd5e1; transition: 0.3s; }
    .val-card:hover .val-icon { color: var(--primary); }
    .val-card p { color: var(--text-muted); line-height: 1.7; font-size: 0.95rem; }

    /* Join Us Section */
    .join-section {
        max-width: 1000px;
        margin: 0 auto;
        padding: 8rem 2rem 4rem;
    }

    .join-card {
        background: var(--bg-light);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 4rem;
        display: grid;
        grid-template-columns: 1fr;
        gap: 4rem;
        align-items: center;
    }

    @media (min-width: 768px) {
        .join-card { grid-template-columns: 1.5fr 1fr; }
    }

    .join-card p { color: var(--text-muted); line-height: 1.7; font-size: 1.1rem; margin-bottom: 2.5rem; }

    .btn-join {
        background: var(--primary);
        color: white;
        padding: 1rem 3rem;
        border-radius: 99px;
        font-weight: 800;
        font-size: 1.1rem;
        text-decoration: none;
        display: inline-block;
        transition: 0.3s;
        box-shadow: 0 10px 25px rgba(11, 121, 136, 0.3);
    }
    .btn-join:hover {
        background: var(--primary-hover);
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(11, 121, 136, 0.4);
    }

    .join-visual { display: flex; justify-content: center; align-items: center; }
    .join-icon-box {
        width: 180px; height: 180px; border: 2px solid var(--border-color); border-radius: 20px;
        display: flex; align-items: center; justify-content: center; position: relative;
    }
    .join-icon-box::before { content: ''; position: absolute; inset: 10px; border: 1px solid var(--border-color); border-radius: 12px; }
    .join-icon-box i { font-size: 3rem; color: #cbd5e1; }

    /* Footer Meta */
    .footer-cta { text-align: center; padding: 2rem 2rem 6rem; background: white; }

    /* Animations */
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
    
    .animate-fade-in { animation: fadeIn 1s ease-out forwards; }
    .animate-slide-up { animation: slideUp 0.8s ease-out forwards; opacity: 0; }

    /* Responsive Overrides */
    @media (max-width: 768px) {
        .j-card, .j-card-reverse { flex-direction: column !important; padding: 1rem; gap: 1rem; }
        .j-img-box { clip-path: none !important; min-height: 200px; }
        .j-text-box { padding: 1rem 0.5rem; border-top-width: 4px; }
        .content-wrapper { padding-top: 8rem; }
        .join-card { padding: 2rem; gap: 2rem; }
    }
</style>

<!-- =========================================
     1. HERO SECTION (SLANTED CARDS INDEX)
     ========================================= -->
<div class="full-page-bg" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <div class="bg-overlay"></div>
    
    <!-- Navigation -->
    <a href="{{ route('home') }}" class="about-nav">
        <i class="fa-solid fa-arrow-{{ $isArabic ? 'right' : 'left' }}"></i> {{ $backLabel }}
    </a>
    
    <div class="content-wrapper">
        
        <!-- Hero Titles -->
        <div class="text-center mb-16 animate-fade-in">
            <h1 class="serif-heading text-4xl md:text-5xl lg:text-6xl font-bold text-slate-900 mb-4 tracking-tight">
                {{ $page['title'] ?? 'COREWISE: Building the Future Together.' }}
            </h1>
            <p class="text-xl md:text-2xl text-slate-800 font-medium font-sans">
                {{ $page['subtitle'] ?? 'Our Story, Our People, Our Commitment.' }}
            </p>
        </div>

        <!-- Slanted Card 1: Story Summary -->
        <div class="j-card animate-slide-up" style="animation-delay: 0.1s;">
            <div class="j-img-box shape-slant-right">
                <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=800&q=80" alt="Our Story">
            </div>
            <div class="j-text-box">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="serif-heading text-2xl md:text-3xl font-bold uppercase text-slate-900">{{ $isArabic ? 'قصتنا' : 'OUR STORY' }}</h2>
                    <span class="serif-heading text-3xl md:text-4xl font-bold text-slate-900">01</span>
                </div>
                <div class="text-slate-600 text-sm md:text-base leading-relaxed">
                    <p>{{ $isArabic ? 'تأسست شركتنا على الإيمان بأن الابتكار يبدأ بالناس. نحن مجموعة من المفكرين المبدعين المكرسين لبناء عالم أذكى وأكثر ترابطاً.' : 'Corewise was founded on the belief that innovation begins with people. We are a collective of forward-thinkers dedicated to shaping a smarter, more connected world.' }}</p>
                </div>
            </div>
        </div>

        <!-- Slanted Card 2: Values Summary -->
        <div class="j-card j-card-reverse animate-slide-up" style="animation-delay: 0.2s;">
            <div class="j-img-box">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" alt="Our Values">
            </div>
            <div class="j-text-box">
                <div class="flex items-center gap-4 md:gap-6 mb-6">
                    <span class="serif-heading text-3xl md:text-4xl font-bold text-slate-900">02</span>
                    <h2 class="serif-heading text-2xl md:text-3xl font-bold uppercase text-slate-900">{{ $isArabic ? 'قيمنا' : 'OUR VALUES' }}</h2>
                </div>
                <div class="flex flex-col">
                    <div class="py-3 border-b border-slate-200 text-sm text-slate-600">
                        <strong class="text-slate-900">01 {{ $isArabic ? 'النزاهة' : 'INTEGRITY' }}.</strong> {{ $isArabic ? 'نلتزم بأعلى معايير الأخلاق.' : 'We uphold the highest standards of ethics.' }}
                    </div>
                    <div class="py-3 border-b border-slate-200 text-sm text-slate-600">
                        <strong class="text-slate-900">02 {{ $isArabic ? 'التعاون' : 'COLLABORATION' }}.</strong> {{ $isArabic ? 'نعمل معاً لتلبية احتياجات عملائنا.' : 'We work together to meet the needs of our clients.' }}
                    </div>
                    <div class="py-3 text-sm text-slate-600">
                        <strong class="text-slate-900">03 {{ $isArabic ? 'الابتكار' : 'INNOVATION' }}.</strong> {{ $isArabic ? 'نعزز ثقافة الإبداع والتطوير.' : 'We foster a culture of creativity and continuous improvement.' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Slanted Card 3: Join Us Summary -->
        <div class="j-card animate-slide-up" style="animation-delay: 0.3s;">
            <div class="j-img-box shape-slant-right">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=800&q=80" alt="Join Us">
            </div>
            <div class="j-text-box">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="serif-heading text-2xl md:text-3xl font-bold uppercase text-slate-900">{{ $isArabic ? 'انضم إلينا' : 'JOIN US' }}</h2>
                    <span class="serif-heading text-3xl md:text-4xl font-bold text-slate-900">03</span>
                </div>
                <div class="text-slate-600 text-sm md:text-base leading-relaxed">
                    <p>{{ $isArabic ? 'كن جزءاً من فريق يقدّر خبراتك وشغفك. استكشف الفرص المتاحة في Corewise وساعدنا في بناء المستقبل.' : 'Be a part of a team that values your expertise and passion. Explore opportunities at Corewise.' }}</p>
                </div>
            </div>
        </div>

    </div>
</div>


<!-- =========================================
     2. DETAILED SECTIONS (MINIMALIST)
     ========================================= -->
<div class="detailed-sections-wrap" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">

    <!-- 01. OUR STORY DETAILED -->
    @if($sections->count() > 0)
    <section class="story-section">
        <div class="story-grid">
            <div>
                <div class="section-heading-min">
                    <span class="section-num-min">01</span>
                    <h2 class="section-title-min">{{ $isArabic ? 'قصتنا بالتفصيل' : 'OUR STORY' }}</h2>
                </div>
                <div class="story-text">
                    @foreach($sections as $section)
                        <p>{{ $section['body'] }}</p>
                    @endforeach
                </div>
            </div>
            <div class="story-img-wrap">
                @php
                    $imgSrc = 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1000&q=80';
                    if ($pageSlug === 'team') $imgSrc = 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1000&q=80';
                @endphp
                <img src="{{ $imgSrc }}" alt="Our Story Detailed">
            </div>
        </div>
    </section>
    @endif

    <!-- 02. OUR VALUES DETAILED -->
    @if($cards->count() > 0)
    <section class="values-section">
        <div class="values-container">
            <div class="section-heading-min">
                <span class="section-num-min">02</span>
                <h2 class="section-title-min">{{ $isArabic ? 'قيمنا الأساسية' : 'OUR CORE VALUES' }}</h2>
            </div>
            <div class="values-grid">
                @foreach($cards as $index => $card)
                @php 
                    $icons = ['fa-shield-halved', 'fa-people-group', 'fa-lightbulb', 'fa-gem']; 
                    $num = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                @endphp
                <div class="val-card">
                    <div class="val-header">
                        <div class="val-title-wrap">
                            <span class="val-num-small">{{ $num }}</span>
                            <h3>{{ $card['title'] }}</h3>
                        </div>
                        <i class="fa-solid {{ $icons[$index % count($icons)] }} val-icon"></i>
                    </div>
                    <p>{{ $card['text'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 03. JOIN US DETAILED CTA -->
    <section class="join-section">
        <div class="join-card">
            <div>
                <div class="section-heading-min" style="margin-bottom: 2rem;">
                    <span class="section-num-min">03</span>
                    <h2 class="section-title-min">{{ $isArabic ? 'انضم إلينا' : 'JOIN US' }}</h2>
                </div>
                <p>
                    {{ $isArabic 
                        ? 'نحن دائماً نبحث عن مواهب جديدة تساهم في تحقيق رؤيتنا. إذا كنت مستعداً لتحدي جديد وبيئة عمل إيجابية، يسعدنا أن تنضم إلينا.' 
                        : 'We are always looking for new talent to help achieve our vision. If you are ready for a new challenge in a positive environment, we would love to have you.' }}
                </p>
                @if (!empty($page['primary']['href'] ?? null))
                    <a href="{{ $page['primary']['href'] }}" class="btn-join">
                        {{ $page['primary']['label'] }}
                    </a>
                @else
                    <a href="{{ route('careers.index') }}" class="btn-join">
                        {{ $isArabic ? 'استكشف الوظائف' : 'Explore Careers' }}
                    </a>
                @endif
            </div>
            <div class="join-visual">
                <div class="join-icon-box">
                    <i class="fa-solid fa-compass-drafting"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Meta -->
    <div class="footer-cta">
        <div class="flex justify-center gap-6 text-slate-400 text-2xl mb-4">
            <a href="#" class="hover:text-[#0B7988] transition transform hover:scale-110"><i class="fa-brands fa-linkedin"></i></a>
            <a href="#" class="hover:text-[#0B7988] transition transform hover:scale-110"><i class="fa-brands fa-twitter"></i></a>
            <a href="#" class="hover:text-[#0B7988] transition transform hover:scale-110"><i class="fa-brands fa-instagram"></i></a>
        </div>
        <p class="text-xs text-slate-500 font-medium">
            © {{ date('Y') }} Corewise. All rights reserved.
        </p>
    </div>

</div>
@endsection