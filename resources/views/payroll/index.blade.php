@extends('layouts.dashboard')

@section('title', __('payroll.my_salary'))
@section('page_title', __('payroll.my_salary'))

@section('content')
    <div class="space-y-6">

            @if($displayData)
                {{-- Current Salary Card --}}
                <div style="background-color: #0A6270;" class="rounded-2xl shadow-xl p-8 mb-8 text-white">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <p class="text-white/80 text-sm font-medium">
                                @if($latestPayslip)
                                    {{ __('payroll.latest_payslip') }} - {{ $latestPayslip->payrollRun->period }}
                                @else
                                    {{ __('payroll.current_salary') }}
                                @endif
                            </p>
                            <h2 class="text-4xl font-bold mt-2">{{ number_format($displayData->net_salary, 2) }} {{ $displayData->currency ?? 'EGP' }}</h2>
                        </div>
                        <div class="bg-white/20 backdrop-blur-sm rounded-full p-4">
                            <i class="fa-solid fa-wallet text-4xl"></i>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                            <p class="text-white/80 text-xs font-medium">{{ __('payroll.basic_salary') }}</p>
                            <p class="text-2xl font-bold mt-1">{{ number_format($displayData->basic_salary, 2) }}</p>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                            <p class="text-white/80 text-xs font-medium">{{ __('payroll.allowances') }}</p>
                            <p class="text-2xl font-bold mt-1 text-green-300">+{{ number_format($displayData->total_allowances, 2) }}</p>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                            <p class="text-white/80 text-xs font-medium">{{ __('payroll.deductions') }}</p>
                            <p class="text-2xl font-bold mt-1 text-red-300">-{{ number_format(($displayData->total_deductions ?? 0) + ($displayData->income_tax ?? 0) + ($displayData->social_insurance ?? 0), 2) }}</p>
                        </div>
                    </div>
                </div>

                {{-- Salary Breakdown --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    {{-- Earnings --}}
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fa-solid fa-arrow-trend-up text-green-600 mr-2"></i>
                            {{ __('payroll.earnings') }}
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600">{{ __('payroll.basic_salary') }}</span>
                                <span class="font-semibold text-gray-900">{{ number_format($displayData->basic_salary, 2) }}</span>
                            </div>
                            @if($latestPayslip && isset($latestPayslip->allowances_breakdown))
                                @php
                                    $breakdown = is_array($latestPayslip->allowances_breakdown) 
                                        ? $latestPayslip->allowances_breakdown 
                                        : json_decode($latestPayslip->allowances_breakdown, true);
                                @endphp
                                @if(isset($breakdown['base_allowances']) && $breakdown['base_allowances'] > 0)
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-600 text-sm">{{ __('payroll.base_allowances') }}</span>
                                        <span class="font-semibold text-green-600">{{ number_format($breakdown['base_allowances'], 2) }}</span>
                                    </div>
                                @endif
                                @if(isset($breakdown['overtime']) && $breakdown['overtime'] > 0)
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-600 text-sm flex items-center">
                                            <i class="fa-solid fa-clock text-amber-500 mr-1"></i>
                                            {{ __('payroll.overtime') }}
                                            @if(isset($latestPayslip->overtime_hours))
                                                <span class="text-xs text-gray-400 mr-1">({{ $latestPayslip->overtime_hours }} {{ __('payroll.hours') }})</span>
                                            @endif
                                        </span>
                                        <span class="font-semibold text-amber-600">{{ number_format($breakdown['overtime'], 2) }}</span>
                                    </div>
                                @endif
                                @if(isset($breakdown['additional']) && $breakdown['additional'] > 0)
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-600 text-sm">{{ __('payroll.additional_income') }}</span>
                                        <span class="font-semibold text-green-600">{{ number_format($breakdown['additional'], 2) }}</span>
                                    </div>
                                @endif
                            @else
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-gray-600">{{ __('payroll.allowances') }}</span>
                                    <span class="font-semibold text-green-600">{{ number_format($displayData->total_allowances, 2) }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between items-center py-3 bg-green-50 rounded-lg px-3">
                                <span class="font-bold text-gray-900">{{ __('payroll.gross_salary') }}</span>
                                <span class="font-bold text-green-600 text-lg">{{ number_format($displayData->gross_salary ?? ($displayData->basic_salary + $displayData->total_allowances), 2) }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Deductions --}}
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fa-solid fa-arrow-trend-down text-red-600 mr-2"></i>
                            {{ __('payroll.taxes_and_deductions') }}
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600">{{ __('payroll.income_tax') }}</span>
                                <span class="font-semibold text-red-600">{{ number_format($displayData->income_tax ?? 0, 2) }}</span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600">{{ __('payroll.social_insurance') }}</span>
                                <span class="font-semibold text-red-600">{{ number_format($displayData->social_insurance ?? 0, 2) }}</span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600">{{ __('payroll.deductions') }}</span>
                                <span class="font-semibold text-red-600">{{ number_format($displayData->total_deductions ?? 0, 2) }}</span>
                            </div>
                            <div class="flex justify-between items-center py-3 rounded-lg px-3" style="background-color: rgba(10, 98, 112, 0.1);">
                                <span class="font-bold text-gray-900">{{ __('payroll.net_salary') }}</span>
                                <span class="font-bold text-lg" style="color: #0A6270;">{{ number_format($displayData->net_salary, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Salary History --}}
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fa-solid fa-clock-rotate-left text-teal-600 mr-2"></i>
                    {{ __('payroll.salary_history') }}
                </h3>

                @if($payslips->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($payslips as $payslip)
                            <a href="{{ route('payroll.payslip', $payslip->id) }}" class="block bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg p-5 hover:shadow-lg transition-all duration-200 border-2 border-transparent hover:border-teal-500">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-sm font-medium text-gray-600">{{ $payslip->payrollRun->period }}</span>
                                    @if($payslip->status === 'sent')
                                        <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                                            {{ __('payroll.sent') }}
                                        </span>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <p class="text-2xl font-bold text-gray-900">{{ number_format($payslip->net_salary, 2) }}</p>
                                    <p class="text-xs text-gray-500 mt-1">{{ $payslip->payslip_number }}</p>
                                </div>
                                <div class="flex items-center justify-between text-xs text-gray-600">
                                    <span><i class="fa-solid fa-calendar mr-1"></i> {{ $payslip->created_at->format('d M Y') }}</span>
                                    <span class="text-teal-600 font-medium">{{ __('payroll.view_payslip') }} <i class="fa-solid fa-arrow-right ml-1"></i></span>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-6">
                        {{ $payslips->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fa-solid fa-file-invoice-dollar text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 text-lg">{{ __('payroll.no_payslips') }}</p>
                    </div>
                @endif
            </div>

        </div>
@endsection
