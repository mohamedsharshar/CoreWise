@extends('layouts.public')

@section('title', $page['title'])

@section('content')
@php
    $isArabic = app()->getLocale() === 'ar';
    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backLabel = $isArabic ? 'حملات التوظيف' : 'Hiring Campaigns';
@endphp

<style>
    .ats-wrap {
        font-family: 'Cairo', sans-serif;
        background: #f8fafc;
        min-height: 100vh;
        overflow-x: hidden;
    }

    .ats-nav {
        position: fixed;
        top: 2rem;
        z-index: 100;
        background: white;
        border: 1px solid #e0f2fe;
        color: #0c4a6e;
        padding: 0.8rem 1.5rem;
        border-radius: 99px;
        text-decoration: none;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 10px 20px rgba(14, 165, 233, 0.1);
        transition: 0.3s;
    }
    .ats-nav:hover {
        background: #0ea5e9;
        color: white;
    }

    .ats-header {
        text-align: center;
        padding: 10rem 2rem 6rem;
        background: linear-gradient(180deg, #e0f2fe 0%, #f8fafc 100%);
        animation: fadeDown 1s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .ats-tag {
        display: inline-block;
        background: white;
        color: #0ea5e9;
        font-weight: 800;
        padding: 0.5rem 1.2rem;
        border-radius: 99px;
        border: 1px solid #bae6fd;
        margin-bottom: 2rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .ats-title {
        font-size: clamp(3rem, 5vw, 4.5rem);
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
        margin-bottom: 1.5rem;
    }

    .ats-title span {
        color: #0ea5e9;
    }

    .ats-subtitle {
        font-size: 1.2rem;
        color: #475569;
        max-width: 700px;
        margin: 0 auto 3rem;
        line-height: 1.8;
    }

    .ats-btn {
        background: #0ea5e9;
        color: white;
        padding: 1.2rem 3rem;
        border-radius: 99px;
        font-weight: bold;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.8rem;
        box-shadow: 0 10px 25px rgba(14, 165, 233, 0.4);
        transition: 0.3s;
    }

    .ats-btn:hover {
        transform: translateY(-5px);
        background: #0284c7;
        box-shadow: 0 15px 35px rgba(14, 165, 233, 0.5);
    }

    .ats-img {
        max-width: 1000px;
        margin: -3rem auto 5rem;
        position: relative;
        z-index: 10;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 40px 80px rgba(30, 27, 75, 0.1);
        border: 10px solid white;
        animation: scaleUp 1s ease-out 0.2s both;
    }

    .ats-img img {
        width: 100%;
        display: block;
        aspect-ratio: 16/9;
        object-fit: cover;
    }

    .ats-pipeline {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem 5rem;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 2rem;
    }

    .ats-pipe-card {
        background: white;
        padding: 2.5rem 1.5rem;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        border: 1px solid #f1f5f9;
        position: relative;
        transition: 0.4s;
        border-top: 4px solid #bae6fd;
    }
    
    .ats-pipe-card:nth-child(n) { border-top-color: #7dd3fc; }
    .ats-pipe-card:nth-child(2n) { border-top-color: #38bdf8; }
    .ats-pipe-card:nth-child(3n) { border-top-color: #0ea5e9; }
    .ats-pipe-card:nth-child(4n) { border-top-color: #0284c7; }

    .ats-pipe-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(14, 165, 233, 0.1);
    }

    .ats-pipe-icon {
        width: 60px; height: 60px;
        background: #e0f2fe;
        color: #0ea5e9;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 1.5rem; font-size: 1.5rem;
    }

    .ats-pipe-card h3 {
        font-size: 1.2rem; font-weight: 900; color: #0f172a; margin-bottom: 0.8rem;
    }
    
    .ats-pipe-card p {
        color: #64748b; font-size: 0.9rem; line-height: 1.6;
    }

    .ats-bullets-section {
        background: #0f172a;
        color: white;
        padding: 8rem 2rem;
        text-align: center;
    }

    .ats-bullets-grid {
        max-width: 1000px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        text-align: {{ $isArabic ? 'right' : 'left' }};
    }

    .ats-b-item {
        background: rgba(255, 255, 255, 0.05);
        padding: 2rem;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .ats-b-item i {
        color: #38bdf8; font-size: 1.5rem;
        margin-top: 5px;
    }

    @keyframes fadeDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes scaleUp {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }

    @media (max-width: 1024px) {
        .ats-pipeline { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
        .ats-pipeline { grid-template-columns: 1fr; }
    }
</style>

<div class="ats-wrap" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <a href="{{ route('home') }}" class="ats-nav" style="{{ $isArabic ? 'right: 2rem; left: auto;' : 'left: 2rem; right: auto;' }}">
        <i class="fa-solid fa-arrow-{{ $isArabic ? 'right' : 'left' }}"></i> {{ $backLabel }}
    </a>

    <header class="ats-header">
        <span class="ats-tag">{{ $page['eyebrow'] }}</span>
        <h1 class="ats-title">{!! preg_replace('/ /', ' <span>', $page['title'], 1) !!}</span></h1>
        <p class="ats-subtitle">{{ $page['subtitle'] }}</p>
        
        @if (!empty($page['primary']['href'] ?? null))
            <a href="{{ $page['primary']['href'] }}" class="ats-btn">
                {{ $page['primary']['label'] }} <i class="fa-solid fa-users-viewfinder"></i>
            </a>
        @endif
    </header>

    <div class="ats-img">
        <!-- Awesome hiring / interview pipeline unsplash image -->
        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=1200&q=80" alt="Hiring ATS">
    </div>

    @if($cards->count() > 0)
    <div class="ats-pipeline">
        @foreach($cards->take(4) as $index => $card)
        @php $icons = ['fa-bullhorn', 'fa-filter', 'fa-handshake', 'fa-file-signature']; @endphp
        <div class="ats-pipe-card">
            <div class="ats-pipe-icon"><i class="fa-solid {{ $icons[$index % count($icons)] }}"></i></div>
            <h3>{{ $card['title'] }}</h3>
            <p>{{ $card['text'] }}</p>
        </div>
        @endforeach
    </div>
    @endif

    @if($bullets->count() > 0)
    <div class="ats-bullets-section">
        <h2 style="font-size: 2.5rem; font-weight: 900; margin-bottom: 3rem;">
            {{ $isArabic ? 'لماذا تختار نظام التوظيف لدينا؟' : 'Why choose our ATS?' }}
        </h2>
        <div class="ats-bullets-grid">
            @foreach($bullets as $bullet)
                <div class="ats-b-item">
                    <i class="fa-solid fa-check"></i>
                    <div>
                        <p style="font-size: 1.1rem; line-height: 1.7;">{{ $bullet }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
