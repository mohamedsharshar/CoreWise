@extends('layouts.dashboard')

@section('title', __('payroll.calculate_payroll'))
@section('page_title', __('payroll.payroll_management'))

@section('content')
    <div class="space-y-6">
        
        {{-- Navigation Tabs --}}
        <div class="bg-white rounded-xl shadow-sm p-1.5 mb-8 flex flex-wrap gap-2 w-fit">
            <a href="{{ route('hr.payroll.transactions') }}" class="flex items-center gap-2 px-6 py-2.5 {{ request()->routeIs('hr.payroll.transactions') ? 'bg-[#00838f] text-white' : 'text-gray-500 hover:bg-gray-50 hover:text-[#00838f]' }} rounded-lg font-bold text-sm shadow-sm transition">
                <i class="fa-solid fa-money-bill-transfer"></i>
                {{ __('payroll.financial_transactions') }}
            </a>
            <a href="{{ route('hr.payroll.overtime') }}" class="flex items-center gap-2 px-6 py-2.5 {{ request()->routeIs('hr.payroll.overtime') ? 'bg-[#00838f] text-white' : 'text-gray-500 hover:bg-gray-50 hover:text-[#00838f]' }} rounded-lg font-bold text-sm shadow-sm transition">
                <i class="fa-regular fa-clock"></i>
                {{ __('payroll.overtime_management') }}
            </a>
            <a href="{{ route('hr.payroll.calculate') }}" class="flex items-center gap-2 px-6 py-2.5 {{ request()->routeIs('hr.payroll.calculate') ? 'bg-[#00838f] text-white' : 'text-gray-500 hover:bg-gray-50 hover:text-[#00838f]' }} rounded-lg font-bold text-sm shadow-sm transition">
                <i class="fa-solid fa-calculator"></i>
                {{ __('payroll.calculate_payroll') }}
            </a>
            <a href="{{ route('hr.payroll.runs') }}" class="flex items-center gap-2 px-6 py-2.5 {{ request()->routeIs('hr.payroll.runs*') ? 'bg-[#00838f] text-white' : 'text-gray-500 hover:bg-gray-50 hover:text-[#00838f]' }} rounded-lg font-bold text-sm shadow-sm transition">
                <i class="fa-solid fa-list-ul"></i>
                {{ __('payroll.payroll_runs') }}
            </a>
        </div>
        
        {{-- Coming Soon --}}
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <i class="fa-solid fa-calculator text-6xl text-teal-600 mb-4"></i>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ __('payroll.calculate_payroll') }}</h2>
            <p class="text-gray-600">{{ __('Coming Soon') }}</p>
        </div>

    </div>
@endsection
