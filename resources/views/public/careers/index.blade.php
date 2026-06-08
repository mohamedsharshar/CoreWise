@extends('layouts.public')

@section('title', __('home.careers.title'))

@section('content')
<style>
    .careers-container {
        background-color: #f8fafc;
        min-height: 100vh;
        padding: 2rem 1rem;
    }

    /* Header Area */
    .jobs-header-wrap {
        max-width: 1000px;
        margin: 0 auto 3rem;
        text-align: center;
    }
    .jobs-header-wrap h1 { font-size: 2.5rem; font-weight: 900; color: #0f172a; margin-bottom: 1rem; }

    /* Search Bar Design */
    .search-filter-bar {
        max-width: 900px;
        margin: 0 auto 3rem;
        display: flex;
        gap: 0.5rem;
        background: white;
        padding: 0.5rem;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.06);
        border: 1px solid #e2e8f0;
    }
    .search-input { flex: 1; padding: 1rem 1.5rem; border: none; outline: none; font-size: 1rem; }
    .search-input:focus {
        outline: none !important;
        border: none !important;
        box-shadow: none !important;
    }
    .search-btn {
        background: #0B7988; color: white; padding: 0 2rem; border-radius: 12px; font-weight: 700;
    }

    .main-grid {
        max-width: 1100px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 2rem;
        align-items: start;
    }

    /* Sidebar Filters Styling */
    .sidebar { background: white; padding: 1.5rem; border-radius: 20px; border: 1px solid #e2e8f0; }
    .filter-group h4 { font-size: 1rem; font-weight: 800; margin-bottom: 1.25rem; color: #0f172a; }
    .filter-group label { display: block; margin-bottom: 0.75rem; color: #64748b; font-size: 0.95rem; cursor: pointer; }

    /* Job Card Styling - Matches Image */
    .job-card {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        margin-bottom: 1.25rem;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 1.5rem;
        transition: all 0.3s ease;
    }
    .job-card:hover { border-color: #0B7988; box-shadow: 0 15px 30px rgba(0,0,0,0.05); }

    .logo-box {
        width: 65px; height: 65px; background: #f1f5f9; border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .job-info h3 { font-size: 1.25rem; font-weight: 800; color: #0f172a; margin-bottom: 0.5rem; }
    .job-meta { display: flex; gap: 1rem; color: #64748b; font-size: 0.9rem; margin-bottom: 0.5rem; }
    .job-tags { display: flex; gap: 0.5rem; }
    .tag { background: #f1f5f9; padding: 0.25rem 0.75rem; border-radius: 6px; font-size: 0.8rem; color: #475569; }

    .apply-btn {
        background: #0B7988; color: white; padding: 0.8rem 1.5rem;
        border-radius: 12px; font-weight: 700; text-decoration: none;
        transition: 0.3s;
    }
    .apply-btn:hover { background: #085a66; }

    .details-btn {
        background: white; color: #0B7988; padding: 0.8rem 1.5rem;
        border-radius: 12px; font-weight: 700; text-decoration: none;
        border: 2px solid #0B7988; transition: 0.3s;
    }
    .details-btn:hover { background: #f0fdfa; }

    @media (max-width: 768px) {
        .main-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="careers-container" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

    <div class="jobs-header-wrap">
        <h1>{{ __('home.careers.title') }}</h1>
        <p>{{ __('home.careers.subtitle') }}</p>
    </div>

    <!-- Search Bar -->
    <div class="search-filter-bar">
        <input type="text" id="searchInput" class="search-input" placeholder="{{ __('بحث عن وظيفة...') }}">
        <button class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
    </div>

    <div class="main-grid">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="filter-group">
                <h4>{{ __('نوع الوظيفة') }}</h4>
                <label><input type="checkbox" class="mr-2 type-filter" value="دوام كامل"> {{ __('دوام كامل') }}</label>
                <label><input type="checkbox" class="mr-2 type-filter" value="دوام جزئي"> {{ __('دوام جزئي') }}</label>
            </div>
            <div class="filter-group">
                <h4>{{ __('الموقع') }}</h4>
                <select id="locationFilter" class="w-full p-2 border border-gray-200 rounded-lg text-sm">
                    <option value="">{{ __('الكل') }}</option>
                    <option value="القاهرة">القاهرة</option>
                    <option value="الإسكندرية">الإسكندرية</option>
                    <option value="عن بعد">عن بعد</option>
                </select>
            </div>
        </aside>

        <!-- List -->
        <main id="jobsContainer">
            @foreach($jobs as $job)
            <div class="job-card" data-title="{{ mb_strtolower($job->title) }}" data-type="دوام كامل" data-location="القاهرة">
                <div class="logo-box">
                    <i class="fa-solid fa-building text-2xl text-[#0B7988]"></i>
                </div>
                <div class="job-info">
                    <h3>{{ $job->title }}</h3>
                    <div class="job-meta">
                        <span><i class="fa-solid fa-location-dot"></i> القاهرة</span>
                        <span><i class="fa-solid fa-clock"></i> {{ $job->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="job-tags">
                        <span class="tag">دوام كامل</span>
                        <span class="tag">مستوى متوسط</span>
                    </div>
                </div>
                <div class="flex gap-2 mr-auto" style="margin-right: auto; margin-left: 0;">
                    <a href="{{ route('careers.job', $job->id) }}" class="details-btn">عرض التفاصيل</a>
                    <a href="{{ route('public.apply', $job->id) }}" class="apply-btn">{{ __('تقديم') }}</a>
                </div>
            </div>
            @endforeach
        </main>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const typeFilters = document.querySelectorAll('.type-filter');
        const locationFilter = document.getElementById('locationFilter');
        const jobCards = document.querySelectorAll('.job-card');

        function filterJobs() {
            const searchTerm = searchInput.value.toLowerCase();
            const selectedLocation = locationFilter.value;
            
            const selectedTypes = Array.from(typeFilters)
                .filter(cb => cb.checked)
                .map(cb => cb.value);

            jobCards.forEach(card => {
                const title = card.getAttribute('data-title') || '';
                const type = card.getAttribute('data-type') || '';
                const location = card.getAttribute('data-location') || '';

                const matchesSearch = title.includes(searchTerm);
                const matchesLocation = selectedLocation === '' || location.includes(selectedLocation);
                const matchesType = selectedTypes.length === 0 || selectedTypes.includes(type);

                if (matchesSearch && matchesLocation && matchesType) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        searchInput.addEventListener('input', filterJobs);
        locationFilter.addEventListener('change', filterJobs);
        typeFilters.forEach(cb => cb.addEventListener('change', filterJobs));
    });
</script>
@endsection
