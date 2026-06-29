@extends('layouts.public')

@section('title', __('home.pricing.badge'))

@section('content')

@php
    $currency = session('currency', 'EGP');
    
    // Fetch plans from DB
    $essentialPlan = \App\Models\Plan::where('slug', 'essential')->first();
    $growthPlan = \App\Models\Plan::where('slug', 'growth')->first();
    $premiumPlan = \App\Models\Plan::where('slug', 'premium')->first();

    // Helper function to extract price
    $getPrice = function($plan, $type) use ($currency) {
        if (!$plan) return 0;
        $priceData = $type == 'monthly' ? $plan->price_monthly : $plan->price_yearly;
        $priceArray = is_array($priceData) ? $priceData : json_decode($priceData, true);
        return $priceArray[$currency] ?? $priceArray['EGP'] ?? 0;
    };

    $essentialMonthly = $getPrice($essentialPlan, 'monthly');
    $essentialYearly = $getPrice($essentialPlan, 'yearly');

    $growthMonthly = $getPrice($growthPlan, 'monthly');
    $growthYearly = $getPrice($growthPlan, 'yearly');

    $premiumMonthly = $getPrice($premiumPlan, 'monthly');
    $premiumYearly = $getPrice($premiumPlan, 'yearly');
@endphp

<style>
    body {
        overflow-x: hidden;
    }
    
    .glass-panel {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .gradient-text {
        background: linear-gradient(135deg, #00838f 0%, #0284c7 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .toggle-checkbox:checked {
        right: 0;
        border-color: #00838f;
    }

    .toggle-checkbox:checked+.toggle-label {
        background-color: #00838f;
    }

    .toggle-checkbox:checked+.toggle-label:after {
        transform: translateX(-100%);
    }

    @keyframes blob {
        0% {
            transform: translate(0px, 0px) scale(1);
        }

        33% {
            transform: translate(30px, -50px) scale(1.1);
        }

        66% {
            transform: translate(-20px, 20px) scale(0.9);
        }

        100% {
            transform: translate(0px, 0px) scale(1);
        }
    }

    .animate-blob {
        animation: blob 7s infinite;
    }

    .hide-scroll::-webkit-scrollbar {
        display: none;
    }

    .hide-scroll {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    
    /* Fix for RTL layout */
    [dir="rtl"] .grid {
        direction: rtl;
    }
    
    /* Ensure cards don't overflow */
    .grid > * {
        min-width: 0;
    }
</style>

<!-- Pricing Hero Section -->
<section class="relative pt-12 pb-20 bg-[#f8fafc] overflow-hidden">
    <!-- Background Decor -->
    <div class="absolute top-[-10%] {{ app()->getLocale() == 'ar' ? 'right-[-5%]' : 'left-[-5%]' }} w-[500px] h-[500px] rounded-full bg-[#00838f]/10 blur-[100px] animate-blob z-0"></div>
    <div class="absolute top-[20%] {{ app()->getLocale() == 'ar' ? 'left-[-10%]' : 'right-[-10%]' }} w-[400px] h-[400px] rounded-full bg-[#00838f] blur-[100px] animate-blob z-0" style="animation-delay: 2s"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="text-[#00838f] font-bold text-sm tracking-widest uppercase mb-4 block mt-8">{{ __('home.pricing.badge') }}</span>
        <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black text-slate-900 mb-6 leading-tight px-4">
            {{ __('home.pricing.title_1') }} <br>
            <span class="gradient-text">{{ __('home.pricing.title_2') }}</span>
        </h1>
        <p class="text-base sm:text-lg text-slate-600 max-w-2xl mx-auto mb-6 px-4">
            {{ __('home.pricing.subtitle') }}
        </p>
        @php
            $showTrialText = true;
            if (auth()->check() && auth()->user()->company) {
                $company = auth()->user()->company;
                if ($company->subscription_status === 'active' || ($company->trial_ends_at && $company->trial_ends_at->isPast())) {
                    $showTrialText = false;
                }
            }
        @endphp
        
        @if($showTrialText)
        <div class="inline-block bg-teal-50 text-teal-700 px-4 py-2 rounded-full font-medium text-sm mb-12">
            ✨ {{ __('home.pricing.trial_text') }}
        </div>
        @endif

        <!-- Error Alert -->
        @if(session('error'))
            <div class="max-w-2xl mx-auto mb-8 px-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <!-- Billing Toggle -->
        <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4 mb-16 px-4">
            <span class="font-bold text-slate-800 text-sm sm:text-base" id="monthly-label">{{ __('home.pricing.monthly') }}</span>

            <div class="relative inline-block w-16 align-middle select-none transition duration-200 ease-in {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}">
                <input type="checkbox" name="toggle" id="billing-toggle" class="toggle-checkbox absolute block w-8 h-8 rounded-full bg-white border-4 border-slate-300 appearance-none cursor-pointer z-10 transition-transform duration-300 ease-in-out" checked />
                <label for="billing-toggle" class="toggle-label block overflow-hidden h-8 rounded-full bg-slate-300 cursor-pointer transition-colors duration-300 ease-in-out"></label>
            </div>

            <div class="flex items-center gap-2">
                <span class="font-bold text-slate-500 text-sm sm:text-base" id="annual-label">{{ __('home.pricing.annual') }}</span>
                <span class="bg-green-100 text-green-700 text-xs font-black px-2 sm:px-3 py-1 rounded-full border border-green-200 whitespace-nowrap">{{ __('home.pricing.save') }}</span>
            </div>
        </div>

        <!-- Pricing Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 max-w-7xl mx-auto {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }} px-4 sm:px-6 lg:px-8">

            <!-- Plan 1: Starter -->
            <div class="bg-white rounded-[2.5rem] p-6 lg:p-8 border border-slate-200 shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col relative z-10 w-full mx-auto max-w-md md:max-w-none">
                <div class="mb-8">
                    <div class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center text-2xl text-slate-600 mb-6 border border-slate-100">
                        <i class="fa-solid fa-seedling"></i>
                    </div>
                    <h3 class="text-2xl font-black text-slate-800 mb-2">{{ __('home.pricing.starter_name') }}</h3>
                    <p class="text-slate-500 text-sm min-h-[2.5rem]">{{ __('home.pricing.starter_desc') }}</p>
                </div>

                <div class="mb-8">
                    <div class="flex items-end gap-1 mb-2">
                        <span class="text-5xl font-black text-slate-900 plan-price" data-monthly="{{ $essentialMonthly }}" data-annual="{{ $essentialYearly }}">{{ $essentialYearly }}</span>
                        <span class="text-slate-500 font-bold mb-1">{{ __('home.pricing.per_employee') }}</span>
                    </div>
                    <p class="text-slate-400 text-xs">{{ __('home.pricing.billed') }} <span class="billing-period text-slate-500 font-bold">{{ __('home.pricing.annually') }}</span></p>
                </div>

                <form action="{{ route('subscription.checkout') }}" method="POST" class="w-full mb-8">
                    @csrf
                    <input type="hidden" name="plan" value="essential">
                    <input type="hidden" name="billing" value="monthly" class="billing-input">
                    <button type="submit" class="w-full bg-slate-50 hover:bg-slate-100 text-slate-800 font-bold py-4 rounded-2xl border border-slate-200 transition-colors">
                        {{ __('home.pricing.starter_cta') }}
                    </button>
                </form>

                <div class="space-y-4 flex-1">
                    <p class="font-bold text-slate-800 mb-4 text-sm">{{ __('home.pricing.starter_includes') }}</p>
                    <ul class="space-y-3 text-sm text-slate-600">
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check text-green-500 mt-1"></i> {{ __('home.pricing.starter_f1') }}</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check text-green-500 mt-1"></i> {{ __('home.pricing.starter_f2') }}</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check text-green-500 mt-1"></i> {{ __('home.pricing.starter_f3') }}</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check text-green-500 mt-1"></i> {{ __('home.pricing.starter_f4') }}</li>
                    </ul>
                </div>
            </div>

            <!-- Plan 2: Growth (Highlighted) -->
            <div class="bg-white rounded-[2.5rem] p-6 lg:p-8 border-4 border-[#00838f] shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col relative z-20 transform md:scale-105 w-full mx-auto max-w-md md:max-w-none">
                <!-- Badge -->
                <div class="absolute -top-5 left-1/2 -translate-x-1/2 bg-[#00838f] text-white px-6 py-1.5 rounded-full text-sm font-black tracking-wide shadow-lg">
                    {{ __('home.pricing.growth_badge') }}
                </div>

                <div class="mb-8 mt-2">
                    <div class="w-14 h-14 bg-teal-50 rounded-2xl flex items-center justify-center text-2xl text-[#00838f] mb-6 border border-teal-100">
                        <i class="fa-solid fa-rocket"></i>
                    </div>
                    <h3 class="text-2xl font-black text-slate-800 mb-2">{{ __('home.pricing.growth_name') }}</h3>
                    <p class="text-slate-500 text-sm min-h-[2.5rem]">{{ __('home.pricing.growth_desc') }}</p>
                </div>

                <div class="mb-8 border-b border-slate-100 pb-8">
                    <div class="flex items-end gap-1 mb-2 text-slate-900">
                        <span class="text-5xl font-black plan-price" data-monthly="{{ $growthMonthly }}" data-annual="{{ $growthYearly }}">{{ $growthYearly }}</span>
                        <span class="text-slate-500 font-bold mb-1">{{ __('home.pricing.per_employee') }}</span>
                    </div>
                    <p class="text-slate-400 text-xs">{{ __('home.pricing.billed') }} <span class="billing-period text-slate-500 font-bold">{{ __('home.pricing.annually') }}</span></p>
                </div>

                <form action="{{ route('subscription.checkout') }}" method="POST" class="w-full mb-8">
                    @csrf
                    <input type="hidden" name="plan" value="growth">
                    <input type="hidden" name="billing" value="monthly" class="billing-input">
                    <button type="submit" class="w-full bg-[#00838f] hover:bg-[#00565e] text-white font-bold py-4 rounded-2xl shadow-lg shadow-[#00838f]/30 transition-all hover:scale-[1.02]">
                        {{ __('home.pricing.growth_cta') }}
                    </button>
                </form>

                <div class="space-y-4 flex-1 text-slate-600">
                    <p class="font-bold text-slate-800 mb-4 text-sm">{{ __('home.pricing.growth_includes') }}</p>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check text-green-500 mt-1"></i> {{ __('home.pricing.growth_f1') }}</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check text-green-500 mt-1"></i> {{ __('home.pricing.growth_f2') }}</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check text-green-500 mt-1"></i> {{ __('home.pricing.growth_f3') }}</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check text-green-500 mt-1"></i> {{ __('home.pricing.growth_f4') }}</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check text-green-500 mt-1"></i> {{ __('home.pricing.growth_f5') }}</li>
                    </ul>
                </div>
            </div>

            <!-- Plan 3: Enterprise -->
            <div class="bg-white rounded-[2.5rem] p-6 lg:p-8 border border-slate-200 shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col relative z-10 w-full mx-auto max-w-md md:max-w-none">
                <div class="mb-8">
                    <div class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center text-2xl text-slate-600 mb-6 border border-slate-100">
                        <i class="fa-solid fa-building"></i>
                    </div>
                    <h3 class="text-2xl font-black text-slate-800 mb-2">{{ __('home.pricing.enterprise_name') }}</h3>
                    <p class="text-slate-500 text-sm min-h-[2.5rem]">{{ __('home.pricing.enterprise_desc') }}</p>
                </div>

                <div class="mb-8 border-b border-slate-100 pb-8">
                    <div class="flex items-end gap-1 mb-2">
                        <span class="text-5xl font-black text-slate-900 plan-price" data-monthly="{{ $premiumMonthly }}" data-annual="{{ $premiumYearly }}">{{ $premiumYearly }}</span>
                        <span class="text-slate-500 font-bold mb-1">{{ __('home.pricing.per_employee') }}</span>
                    </div>
                    <p class="text-slate-400 text-xs">{{ __('home.pricing.billed') }} <span class="billing-period text-slate-500 font-bold">{{ __('home.pricing.annually') }}</span></p>
                </div>

                <form action="{{ route('subscription.checkout') }}" method="POST" class="w-full mb-8">
                    @csrf
                    <input type="hidden" name="plan" value="premium">
                    <input type="hidden" name="billing" value="monthly" class="billing-input">
                    <button type="submit" class="w-full bg-slate-50 hover:bg-slate-100 text-slate-800 font-bold py-4 rounded-2xl border border-slate-200 transition-colors">
                        {{ __('home.pricing.enterprise_cta') }}
                    </button>
                </form>

                <div class="space-y-4 flex-1">
                    <p class="font-bold text-slate-800 mb-4 text-sm">{{ __('home.pricing.enterprise_includes') }}</p>
                    <ul class="space-y-3 text-sm text-slate-600">
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check text-green-500 mt-1"></i> {{ __('home.pricing.enterprise_f1') }}</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check text-green-500 mt-1"></i> {{ __('home.pricing.enterprise_f2') }}</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check text-green-500 mt-1"></i> {{ __('home.pricing.enterprise_f3') }}</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check text-green-500 mt-1"></i> {{ __('home.pricing.enterprise_f4') }}</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check text-green-500 mt-1"></i> {{ __('home.pricing.enterprise_f5') }}</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Features Comparison Table -->
<section class="py-24 bg-white border-t border-slate-100">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-black text-slate-900 mb-4">{{ __('home.pricing.compare_title') }}</h2>
            <p class="text-slate-600">{{ __('home.pricing.compare_subtitle') }}</p>
        </div>

        <div class="overflow-x-auto hide-scroll rounded-3xl border border-slate-200 shadow-sm">
            <table class="w-full {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }} border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-slate-50 text-slate-800 border-b border-slate-200">
                        <th class="p-6 font-bold w-1/4">{{ __('home.pricing.feature') }}</th>
                        <th class="p-6 font-black text-center w-1/4">{{ __('home.pricing.starter_name') }}</th>
                        <th class="p-6 font-black text-center text-[#00838f] w-1/4 bg-teal-50/50">{{ __('home.pricing.growth_name') }}</th>
                        <th class="p-6 font-black text-center w-1/4">{{ __('home.pricing.enterprise_name') }}</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600 text-sm">
                    <!-- Category 1 -->
                    <tr class="bg-slate-100/50">
                        <td colspan="4" class="p-4 font-bold text-slate-800 text-xs">{{ __('home.pricing.cat_employees') }}</td>
                    </tr>
                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                        <td class="p-5 font-medium">{{ __('home.pricing.max_employees') }}</td>
                        <td class="p-5 text-center">50</td>
                        <td class="p-5 text-center font-bold bg-teal-50/20">500</td>
                        <td class="p-5 text-center">{{ __('home.pricing.unlimited') }}</td>
                    </tr>
                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                        <td class="p-5 font-medium">{{ __('home.pricing.doc_management') }}</td>
                        <td class="p-5 text-center"><i class="fa-solid fa-check text-green-500"></i></td>
                        <td class="p-5 text-center bg-teal-50/20"><i class="fa-solid fa-check text-green-500"></i></td>
                        <td class="p-5 text-center"><i class="fa-solid fa-check text-green-500"></i></td>
                    </tr>

                    <!-- Category 2 -->
                    <tr class="bg-slate-100/50">
                        <td colspan="4" class="p-4 font-bold text-slate-800 text-xs mt-4">{{ __('home.pricing.cat_payroll') }}</td>
                    </tr>
                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                        <td class="p-5 font-medium">{{ __('home.pricing.payroll_local') }}</td>
                        <td class="p-5 text-center"><i class="fa-solid fa-minus text-slate-300"></i></td>
                        <td class="p-5 text-center bg-teal-50/20"><i class="fa-solid fa-check text-green-500"></i></td>
                        <td class="p-5 text-center"><i class="fa-solid fa-check text-green-500"></i></td>
                    </tr>
                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                        <td class="p-5 font-medium">{{ __('home.pricing.mobile_gps') }}</td>
                        <td class="p-5 text-center"><i class="fa-solid fa-minus text-slate-300"></i></td>
                        <td class="p-5 text-center bg-teal-50/20"><i class="fa-solid fa-check text-green-500"></i></td>
                        <td class="p-5 text-center"><i class="fa-solid fa-check text-green-500"></i></td>
                    </tr>

                    <!-- Category 3 -->
                    <tr class="bg-slate-100/50">
                        <td colspan="4" class="p-4 font-bold text-slate-800 text-xs mt-4">{{ __('home.pricing.cat_support') }}</td>
                    </tr>
                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                        <td class="p-5 font-medium">{{ __('home.pricing.support_level') }}</td>
                        <td class="p-5 text-center">{{ __('home.pricing.support_email') }}</td>
                        <td class="p-5 text-center font-bold bg-teal-50/20">{{ __('home.pricing.support_chat') }}</td>
                        <td class="p-5 text-center">{{ __('home.pricing.support_manager') }}</td>
                    </tr>
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="p-5 font-medium">{{ __('home.pricing.api_integration') }}</td>
                        <td class="p-5 text-center"><i class="fa-solid fa-minus text-slate-300"></i></td>
                        <td class="p-5 text-center bg-teal-50/20"><i class="fa-solid fa-minus text-slate-300"></i></td>
                        <td class="p-5 text-center"><i class="fa-solid fa-check text-green-500"></i></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- FAQs Section -->
<section class="py-24 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-black text-slate-900 mb-4">{{ __('home.pricing.faq_title') }}</h2>
            <p class="text-slate-600">{{ __('home.pricing.faq_subtitle') }}</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                <h4 class="font-bold text-slate-800 text-lg mb-3">{{ __('home.pricing.faq1_q') }}</h4>
                <p class="text-slate-600 text-sm leading-relaxed">{{ __('home.pricing.faq1_a') }}</p>
            </div>
            <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                <h4 class="font-bold text-slate-800 text-lg mb-3">{{ __('home.pricing.faq2_q') }}</h4>
                <p class="text-slate-600 text-sm leading-relaxed">{{ __('home.pricing.faq2_a') }}</p>
            </div>
            <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                <h4 class="font-bold text-slate-800 text-lg mb-3">{{ __('home.pricing.faq3_q') }}</h4>
                <p class="text-slate-600 text-sm leading-relaxed">{{ __('home.pricing.faq3_a') }}</p>
            </div>
            <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                <h4 class="font-bold text-slate-800 text-lg mb-3">{{ __('home.pricing.faq4_q') }}</h4>
                <p class="text-slate-600 text-sm leading-relaxed">{{ __('home.pricing.faq4_a') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA Section -->
<section class="relative py-24 overflow-hidden" style="background: linear-gradient(135deg, #0B1A1E 0%, #00838f 100%);">
    <div class="absolute inset-0" style="opacity: 0.15;">
        <div class="absolute top-10 {{ app()->getLocale() == 'ar' ? 'right-10' : 'left-10' }} w-72 h-72 rounded-full" style="background: white; filter: blur(100px);"></div>
        <div class="absolute bottom-10 {{ app()->getLocale() == 'ar' ? 'left-10' : 'right-10' }} w-96 h-96 rounded-full" style="background: #5eead4; filter: blur(120px);"></div>
    </div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 relative text-center" style="z-index: 10;">
        <h2 class="text-3xl md:text-5xl font-black mb-6" style="color: #ffffff;">{{ __('home.pricing.cta_title') }}</h2>
        <p class="text-base md:text-lg mb-10 max-w-2xl mx-auto" style="color: #b2f5ea;">{{ __('home.pricing.cta_subtitle') }}</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">

            <a href="{{ route('company.show', ['page' => 'contact']) }}" class="font-bold px-8 md:px-10 py-4 rounded-full transition-all text-base md:text-lg" style="border: 2px solid rgba(255,255,255,0.8); color: #ffffff; background: rgba(255,255,255,0.1);" onmouseover="this.style.background='rgba(255,255,255,0.2)';" onmouseout="this.style.background='rgba(255,255,255,0.1)';">
                {{ __('home.pricing.cta_contact') }}
            </a>
        </div>
    </div>
</section>

<!-- Toggle Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggle = document.getElementById('billing-toggle');
        const prices = document.querySelectorAll('.plan-price');
        const periods = document.querySelectorAll('.billing-period');

        const mLabel = document.getElementById('monthly-label');
        const aLabel = document.getElementById('annual-label');

        const translations = {
            annually: @json(__('home.pricing.annually')),
            monthly: @json(__('home.pricing.monthly_period')),
        };

        const currencySymbol = '{{ $currency }} ';
        const isRTL = {{ app()->getLocale() == 'ar' ? 'true' : 'false' }};
        const billingInputs = document.querySelectorAll('.billing-input');

        const syncBilling = () => {
            if (toggle.checked) {
                // Annual
                prices.forEach(p => {
                    const price = p.getAttribute('data-annual');
                    p.textContent = isRTL ? price + ' ' + currencySymbol : currencySymbol + price;
                });
                periods.forEach(p => p.textContent = translations.annually);
                billingInputs.forEach(i => i.value = 'annually');
                aLabel.classList.replace('text-slate-500', 'text-slate-800');
                mLabel.classList.replace('text-slate-800', 'text-slate-500');
            } else {
                // Monthly
                prices.forEach(p => {
                    const price = p.getAttribute('data-monthly');
                    p.textContent = isRTL ? price + ' ' + currencySymbol : currencySymbol + price;
                });
                periods.forEach(p => p.textContent = translations.monthly);
                billingInputs.forEach(i => i.value = 'monthly');
                mLabel.classList.replace('text-slate-500', 'text-slate-800');
                aLabel.classList.replace('text-slate-800', 'text-slate-500');
            }
        };

        toggle.addEventListener('change', syncBilling);
        
        // Sync on page load
        syncBilling();
    });
</script>

@endsection
