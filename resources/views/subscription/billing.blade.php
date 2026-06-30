@extends('layouts.dashboard')
@section('title', 'إدارة الاشتراك والدفع')

@section('content')
<div class="px-4 py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">إدارة الاشتراك والدفع</h1>
            <p class="mt-2 text-sm text-gray-600">إدارة باقة الاشتراك الحالية والترقية للشركة.</p>
        </div>
        <a href="{{ route('pricing') }}" class="px-4 py-2 text-sm font-medium text-white bg-[#00838f] rounded-lg hover:bg-teal-700">
            الذهاب لصفحة الأسعار
        </a>
    </div>

    @if(session('error'))
        <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-200 dark:text-red-800" role="alert">
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    @endif
    @if(session('success'))
        <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-200 dark:text-green-800" role="alert">
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="p-6 mb-8 bg-white border border-gray-200 rounded-xl shadow-sm">
        <h3 class="mb-4 text-lg font-bold text-gray-900">حالة الاشتراك الحالية</h3>
        
        @php
            $company = auth()->user()->company;
            $currency = session('currency', 'EGP');
        @endphp
        
        @if($company)
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="p-4 bg-gray-50 border border-gray-200 rounded-lg">
                    <p class="text-sm text-gray-500">الباقة الحالية</p>
                    <p class="font-semibold text-gray-900 capitalize">{{ $company->plan->name ?? 'فترة تجريبية مجانية' }}</p>
                </div>
                <div class="p-4 bg-gray-50 border border-gray-200 rounded-lg">
                    <p class="text-sm text-gray-500">حالة الاشتراك</p>
                    <p class="font-semibold text-gray-900 capitalize">
                        @if($company->isOnTrial())
                            <span class="text-yellow-600"><i class="fa-solid fa-clock mr-1"></i> فترة تجريبية</span>
                        @else
                            <span class="{{ $company->subscription_status == 'active' ? 'text-green-600' : 'text-red-600' }}">
                                <i class="fa-solid fa-circle text-[10px] mr-1"></i> {{ ucfirst($company->subscription_status) }}
                            </span>
                        @endif
                    </p>
                </div>
                <div class="p-4 bg-gray-50 border border-gray-200 rounded-lg">
                    <p class="text-sm text-gray-500">تاريخ الانتهاء</p>
                    <p class="font-semibold text-gray-900 num-font">
                        @if($company->isOnTrial())
                            {{ $company->trial_ends_at ? $company->trial_ends_at->format('Y-m-d') : 'غير محدد' }}
                        @else
                            {{ $company->subscription_ends_at ? $company->subscription_ends_at->format('Y-m-d') : 'غير محدد' }}
                        @endif
                    </p>
                </div>
            </div>
        @else
            <p class="text-gray-500">ليس لديك شركة مرتبطة بحسابك.</p>
        @endif
    </div>

    <h3 class="mb-4 text-lg font-bold text-gray-900">الباقات المتاحة للترقية</h3>
    
    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        @foreach(\App\Models\Plan::all() as $plan)
        @php
            $planSlug = $plan->slug;
            if ($planSlug == 'essential') $planSlug = 'starter';
            if ($planSlug == 'premium') $planSlug = 'enterprise';
        @endphp
        <div class="flex flex-col p-6 border {{ ($company && $company->plan_id == $plan->id) ? 'border-[#00838f] ring-2 ring-[#00838f]/20 bg-teal-50/10' : 'border-gray-200' }} rounded-xl bg-white shadow-sm hover:shadow-md transition">
            <h4 class="text-xl font-bold text-gray-900 mb-2">{{ __('home.pricing.' . $planSlug . '_name') ?? $plan->name }}</h4>
            <p class="mb-4 text-sm text-gray-500 min-h-[40px]">{{ __('home.pricing.' . $planSlug . '_desc') ?? $plan->description }}</p>
            @php
                $priceArray = is_array($plan->price_monthly) ? $plan->price_monthly : json_decode($plan->price_monthly, true);
                $unitPrice = $priceArray[$currency] ?? $priceArray['EGP'] ?? 0;
            @endphp
            
            <div class="mb-6 text-3xl font-black text-gray-900">
                {{ $unitPrice }} <span class="text-xl">{{ $currency }}</span> <span class="text-sm font-normal text-gray-500">/ موظف / شهرياً</span>
            </div>

            <form action="{{ route('subscription.checkout') }}" method="POST" class="mt-auto">
                @csrf
                <input type="hidden" name="plan" value="{{ $plan->slug }}">
                <button type="submit" class="w-full px-4 py-2.5 font-bold text-white transition duration-150 ease-in-out bg-[#00838f] rounded-lg hover:bg-teal-700">
                    {{ ($company && $company->plan_id == $plan->id) ? 'تجديد الباقة' : 'اختيار باقة ' . ($planSlug == 'starter' ? 'البداية' : ($planSlug == 'growth' ? 'النمو' : 'الشركات')) }}
                </button>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endsection
