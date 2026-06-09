@extends('layouts.public')

@section('title', $page['title'])

@section('content')
@php
    $isArabic = app()->getLocale() === 'ar';
    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backLabel = $isArabic ? 'العودة للرئيسية' : 'Back to Home';
@endphp

<style>
    /* Design System Variables */
    :root {
        --primary: #0B7988;
        --primary-dark: #064852; /* لون الزر والخط العلوي للفورم */
        --bg-main: #f8fafc;
        --bg-input: #f1f5f9;
        --text-dark: #0f172a;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
    }

    .contact-wrap {
        font-family: 'Cairo', sans-serif;
        background-color: var(--bg-main);
        min-height: 100vh;
        color: var(--text-dark);
        padding-bottom: 6rem;
    }

    /* Fixed Back Navigation */
    .contact-nav {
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

    .contact-nav:hover {
        color: var(--primary);
        border-color: var(--primary);
        transform: translateY(-2px);
    }

    [dir="rtl"] .contact-nav { right: 2rem; left: auto; }
    [dir="ltr"] .contact-nav { left: 2rem; right: auto; }

    /* Header Section */
    .contact-header {
        text-align: center;
        padding: 8rem 2rem 4rem;
        max-width: 800px;
        margin: 0 auto;
        animation: fadeInDown 0.8s ease-out;
    }

    .contact-header h1 {
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        font-weight: 900;
        color: var(--primary-dark);
        margin-bottom: 1rem;
        letter-spacing: -0.02em;
    }

    .contact-header p {
        font-size: 1.1rem;
        color: var(--text-muted);
        font-weight: 500;
    }

    /* Main Grid Layout */
    .contact-grid {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 2rem;
        display: grid;
        grid-template-columns: 1fr;
        gap: 4rem;
        align-items: start;
    }

    @media (min-width: 900px) {
        .contact-grid {
            grid-template-columns: 1fr 1.1fr; /* Form column slightly wider */
        }
    }

    /* Left Column: Info & Image */
    .info-col {
        animation: fadeInLeft 0.8s ease-out 0.2s both;
    }

    .info-image {
        width: 100%;
        height: 240px;
        border-radius: 12px;
        object-fit: cover;
        margin-bottom: 3rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    .info-content h2 {
        font-size: 1.5rem;
        font-weight: 900;
        color: var(--primary-dark);
        margin-bottom: 2rem;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        margin-bottom: 2rem;
    }

    .info-icon {
        width: 45px;
        height: 45px;
        background-color: var(--border-color);
        color: var(--text-dark);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
        transition: 0.3s;
    }

    .info-item:hover .info-icon {
        background-color: var(--primary);
        color: white;
    }

    .info-text h4 {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-bottom: 0.25rem;
        font-weight: 600;
    }

    .info-text p {
        font-size: 1rem;
        color: var(--text-dark);
        font-weight: 800;
        line-height: 1.4;
    }

    /* Right Column: Form */
    .form-col {
        background: white;
        padding: 3rem 2.5rem;
        border-radius: 16px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.04);
        border-top: 4px solid var(--primary-dark); /* الخط العلوي الداكن */
        animation: fadeInRight 0.8s ease-out 0.4s both;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-muted);
        margin-bottom: 0.5rem;
    }

    .form-input {
        width: 100%;
        background-color: var(--bg-input);
        border: 1px solid transparent;
        border-radius: 8px;
        padding: 1rem 1.25rem;
        font-size: 0.95rem;
        color: var(--text-dark);
        transition: all 0.3s ease;
        outline: none;
        font-family: inherit;
    }

    .form-input:focus {
        background-color: white;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(11, 121, 136, 0.1);
    }

    .form-input::placeholder {
        color: #94a3b8;
    }

    textarea.form-input {
        resize: vertical;
        min-height: 120px;
    }

    .btn-submit {
        width: 100%;
        background-color: var(--primary-dark);
        color: white;
        padding: 1rem;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 800;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: 0.3s;
        margin-top: 1rem;
    }

    .btn-submit:hover {
        background-color: #032c32;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(6, 72, 82, 0.2);
    }

    /* Animations */
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeInLeft {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    @keyframes fadeInRight {
        from { opacity: 0; transform: translateX(30px); }
        to { opacity: 1; transform: translateX(0); }
    }
</style>

<div class="contact-wrap" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <!-- Navigation Back -->
    <a href="{{ route('home') }}" class="contact-nav">
        <i class="fa-solid fa-arrow-{{ $isArabic ? 'right' : 'left' }}"></i> {{ $backLabel }}
    </a>

    <!-- Header -->
    <div class="contact-header">
        <h1>{{ $page['title'] ?? ($isArabic ? 'تواصل معنا' : 'Contact Us') }}</h1>
        <p>{{ $page['subtitle'] ?? ($isArabic ? 'نحن هنا للإجابة على استفساراتكم ومناقشة كيف يمكن لـ Corewise دعم أهدافكم المعمارية والاستشارية.' : 'We are here to answer your questions and discuss how Corewise can support your goals.') }}</p>
    </div>

    <!-- Main Grid -->
    <div class="contact-grid">
        
        <!-- Left Column: Info -->
        <div class="info-col">
            <!-- Interactive Map -->
            <iframe class="info-image" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14494.619149021957!2d46.675295!3d24.7135517!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2f03890d489399%3A0xba974d1c98e79fd5!2sRiyadh%20Saudi%20Arabia!5e0!3m2!1sen!2seg!4v1718000000000!5m2!1sen!2seg" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            
            <div class="info-content">
                <h2>{{ $isArabic ? 'معلومات الاتصال' : 'Contact Information' }}</h2>
                
                @if($cards->count() > 0)
                    @foreach($cards as $index => $card)
                    @php $icons = ['fa-location-dot', 'fa-phone-volume', 'fa-envelope']; @endphp
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fa-solid {{ $icons[$index % count($icons)] }}"></i>
                        </div>
                        <div class="info-text">
                            <h4>{{ $card['title'] }}</h4>
                            <p>{!! nl2br(e($card['text'])) !!}</p>
                        </div>
                    </div>
                    @endforeach
                @else
                    <!-- Fallback if no cards data -->
                    <div class="info-item">
                        <div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
                        <div class="info-text">
                            <h4>{{ $isArabic ? 'المقر الرئيسي' : 'Headquarters' }}</h4>
                            <p>{{ $isArabic ? 'برج الابتكار، الطابق 42' : 'Innovation Tower, Floor 42' }}<br>
                               {{ $isArabic ? 'شارع الملك فهد، الرياض 12214' : 'King Fahd Road, Riyadh 12214' }}<br>
                               {{ $isArabic ? 'المملكة العربية السعودية' : 'Saudi Arabia' }}</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fa-solid fa-phone-volume"></i></div>
                        <div class="info-text">
                            <h4>{{ $isArabic ? 'الهاتف المباشر' : 'Direct Phone' }}</h4>
                            <p dir="ltr" class="{{ $isArabic ? 'text-end' : 'text-start' }}">+966 11 234 5678</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
                        <div class="info-text">
                            <h4>{{ $isArabic ? 'الدعم والاستفسارات' : 'Support & Inquiries' }}</h4>
                            <p>contact@corewise.com</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column: Form -->
        <div class="form-col">
            @if(session('success'))
                <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 600;">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('contact.submit') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">{{ $isArabic ? 'الاسم الكامل' : 'Full Name' }}</label>
                    <input type="text" name="name" class="form-input" placeholder="{{ $isArabic ? 'محمد أحمد' : 'John Doe' }}" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">{{ $isArabic ? 'البريد الإلكتروني' : 'Email Address' }}</label>
                    <input type="email" name="email" class="form-input" placeholder="email@example.com" dir="ltr" style="text-align: {{ $isArabic ? 'right' : 'left' }}" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">{{ $isArabic ? 'الموضوع' : 'Subject' }}</label>
                    <input type="text" name="subject" class="form-input" placeholder="{{ $isArabic ? 'استشارة معمارية' : 'General Inquiry' }}" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">{{ $isArabic ? 'الرسالة' : 'Message' }}</label>
                    <textarea name="message" class="form-input" placeholder="{{ $isArabic ? 'كيف يمكننا مساعدتك؟' : 'How can we help you?' }}" required></textarea>
                </div>
                
                <button type="submit" class="btn-submit">
                    {{ $isArabic ? 'إرسال الرسالة' : 'Send Message' }}
                    <i class="fa-regular fa-paper-plane {{ $isArabic ? 'mr-2' : 'ml-2' }}"></i>
                </button>
            </form>
        </div>

    </div>
</div>
@endsection