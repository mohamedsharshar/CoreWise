@extends('layouts.dashboard')

@section('title', __('payroll.calculate_payroll'))
@section('page_title', __('payroll.payroll_management'))

@section('content')
    <div class="space-y-6">
        
        {{-- Navigation Tabs --}}
        <div class="bg-white rounded-xl shadow-md p-2">
            <div class="flex gap-2 overflow-x-auto">
                <a href="{{ route('hr.payroll.transactions') }}" class="px-6 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('hr.payroll.transactions') ? 'bg-teal-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-money-bill-transfer mr-2"></i>
                    {{ __('payroll.financial_transactions') }}
                </a>
                <a href="{{ route('hr.payroll.overtime') }}" class="px-6 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('hr.payroll.overtime') ? 'bg-teal-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-clock mr-2"></i>
                    {{ __('payroll.overtime_management') }}
                </a>
                <a href="{{ route('hr.payroll.calculate') }}" class="px-6 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('hr.payroll.calculate') ? 'bg-teal-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-calculator mr-2"></i>
                    {{ __('payroll.calculate_payroll') }}
                </a>
                <a href="{{ route('hr.payroll.runs') }}" class="px-6 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('hr.payroll.runs*') ? 'bg-teal-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-list mr-2"></i>
                    {{ __('payroll.payroll_runs') }}
                </a>
            </div>
        </div>
        
        {{-- Coming Soon --}}
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <i class="fa-solid fa-calculator text-6xl text-teal-600 mb-4"></i>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ __('payroll.calculate_payroll') }}</h2>
            <p class="text-gray-600">{{ __('Coming Soon') }}</p>
        </div>

    </div>
@endsection
