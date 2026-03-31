@extends('layouts.dashboard')

@section('title', __('payroll.payslip'))
@section('page_title', __('payroll.payslip'))

@push('styles')
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .payslip-content, .payslip-content * {
            visibility: visible;
        }
        .payslip-content {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .no-print {
            display: none !important;
        }
    }
</style>
@endpush

@section('content')
    <div class="space-y-6">
        
        {{-- Back Button --}}
        <div class="no-print">
            <a href="{{ route('payroll.index') }}" class="inline-flex items-center text-teal-600 hover:text-teal-700 font-medium">
                <i class="fa-solid fa-arrow-left mr-2"></i>
                {{ __('payroll.salary_history') }}
            </a>
        </div>

        {{-- Payslip Card --}}
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden payslip-content">
                
                {{-- Header --}}
                <div class="bg-gradient-to-r from-teal-600 to-teal-700 px-4 py-5 text-white sm:px-6 lg:px-8">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h1 class="text-2xl font-bold">{{ __('payroll.payslip') }}</h1>
                            <p class="text-teal-100 mt-1">{{ $payslip->payrollRun->period }}</p>
                        </div>
                        <div class="text-start md:text-right">
                            <p class="text-sm text-teal-100">{{ __('payroll.payslip_number') }}</p>
                            <p class="text-lg font-bold">{{ $payslip->payslip_number }}</p>
                        </div>
                    </div>
                </div>

                {{-- Employee Info --}}
                <div class="border-b border-gray-200 bg-gray-50 px-4 py-5 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">{{ __('payroll.employee_name') }}</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $payslip->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">{{ __('payroll.employee_id') }}</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $payslip->user->employee_id ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">{{ __('payroll.payment_date') }}</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $payslip->payrollRun->payment_date->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">{{ __('payroll.period') }}</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $payslip->payrollRun->start_date->format('d M') }} - {{ $payslip->payrollRun->end_date->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Salary Details --}}
                <div class="px-4 py-5 sm:px-6 lg:px-8">
                    
                    {{-- Earnings --}}
                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fa-solid fa-plus-circle text-green-600 mr-2"></i>
                            {{ __('payroll.earnings') }}
                        </h3>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-700">{{ __('payroll.basic_salary') }}</span>
                                <span class="font-semibold text-gray-900">{{ number_format($payslip->basic_salary, 2) }}</span>
                            </div>
                            
                            @if($payslip->allowances_breakdown)
                                @if(isset($payslip->allowances_breakdown['base_allowances']) && $payslip->allowances_breakdown['base_allowances'] > 0)
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-700">{{ __('payroll.base_allowances') }}</span>
                                        <span class="font-semibold text-green-600">{{ number_format($payslip->allowances_breakdown['base_allowances'], 2) }}</span>
                                    </div>
                                @endif
                                
                                @if(isset($payslip->allowances_breakdown['overtime']) && $payslip->allowances_breakdown['overtime'] > 0)
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-700">{{ __('payroll.overtime') }} ({{ $payslip->overtime_hours }} {{ __('payroll.hours') }})</span>
                                        <span class="font-semibold text-green-600">{{ number_format($payslip->allowances_breakdown['overtime'], 2) }}</span>
                                    </div>
                                @endif
                                
                                @if(isset($payslip->allowances_breakdown['additional']) && $payslip->allowances_breakdown['additional'] > 0)
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-700">{{ __('payroll.additional') }}</span>
                                        <span class="font-semibold text-green-600">{{ number_format($payslip->allowances_breakdown['additional'], 2) }}</span>
                                    </div>
                                @endif
                            @endif
                            
                            <div class="flex justify-between items-center py-3 bg-green-50 rounded-lg px-3 mt-2">
                                <span class="font-bold text-gray-900">{{ __('payroll.gross_salary') }}</span>
                                <span class="font-bold text-green-600 text-lg">{{ number_format($payslip->gross_salary, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Deductions --}}
                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fa-solid fa-minus-circle text-red-600 mr-2"></i>
                            {{ __('payroll.deductions') }}
                        </h3>
                        <div class="space-y-2">
                            @if($payslip->income_tax > 0)
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-gray-700">{{ __('payroll.income_tax') }}</span>
                                    <span class="font-semibold text-red-600">{{ number_format($payslip->income_tax, 2) }}</span>
                                </div>
                            @endif
                            
                            @if($payslip->social_insurance > 0)
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-gray-700">{{ __('payroll.social_insurance') }}</span>
                                    <span class="font-semibold text-red-600">{{ number_format($payslip->social_insurance, 2) }}</span>
                                </div>
                            @endif
                            
                            @if($payslip->deductions_breakdown)
                                @if(isset($payslip->deductions_breakdown['base_deductions']) && $payslip->deductions_breakdown['base_deductions'] > 0)
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-700">{{ __('payroll.base_deductions') }}</span>
                                        <span class="font-semibold text-red-600">{{ number_format($payslip->deductions_breakdown['base_deductions'], 2) }}</span>
                                    </div>
                                @endif
                                
                                @if(isset($payslip->deductions_breakdown['late']) && $payslip->deductions_breakdown['late'] > 0)
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-700">{{ __('payroll.late_deduction') }} ({{ $payslip->late_days }} {{ __('payroll.late_days') }})</span>
                                        <span class="font-semibold text-red-600">{{ number_format($payslip->deductions_breakdown['late'], 2) }}</span>
                                    </div>
                                @endif
                                
                                @if(isset($payslip->deductions_breakdown['absent']) && $payslip->deductions_breakdown['absent'] > 0)
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-700">{{ __('payroll.absent_deduction') }} ({{ $payslip->absent_days }} {{ __('payroll.absent_days') }})</span>
                                        <span class="font-semibold text-red-600">{{ number_format($payslip->deductions_breakdown['absent'], 2) }}</span>
                                    </div>
                                @endif
                                
                                @if(isset($payslip->deductions_breakdown['additional']) && $payslip->deductions_breakdown['additional'] > 0)
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-700">{{ __('payroll.additional') }}</span>
                                        <span class="font-semibold text-red-600">{{ number_format($payslip->deductions_breakdown['additional'], 2) }}</span>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>

                    {{-- Net Salary --}}
                    <div class="bg-gradient-to-r from-teal-50 to-teal-100 rounded-xl border-2 border-teal-200 p-5 sm:p-6">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-teal-700 font-medium mb-1">{{ __('payroll.net_salary') }}</p>
                                <p class="text-3xl font-bold text-teal-900 sm:text-4xl">{{ number_format($payslip->net_salary, 2) }}</p>
                            </div>
                            <div class="bg-teal-600 text-white rounded-full p-4">
                                <i class="fa-solid fa-money-bill-wave text-3xl"></i>
                            </div>
                        </div>
                    </div>

                    {{-- Attendance Summary --}}
                    <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 rounded-lg p-4 text-center">
                            <p class="text-sm text-blue-700 font-medium">{{ __('payroll.working_days') }}</p>
                            <p class="text-2xl font-bold text-blue-900 mt-1">{{ $payslip->working_days }}</p>
                        </div>
                        <div class="bg-red-50 rounded-lg p-4 text-center">
                            <p class="text-sm text-red-700 font-medium">{{ __('payroll.absent_days') }}</p>
                            <p class="text-2xl font-bold text-red-900 mt-1">{{ $payslip->absent_days }}</p>
                        </div>
                        <div class="bg-orange-50 rounded-lg p-4 text-center">
                            <p class="text-sm text-orange-700 font-medium">{{ __('payroll.late_days') }}</p>
                            <p class="text-2xl font-bold text-orange-900 mt-1">{{ $payslip->late_days }}</p>
                        </div>
                        <div class="bg-green-50 rounded-lg p-4 text-center">
                            <p class="text-sm text-green-700 font-medium">{{ __('payroll.overtime_hours') }}</p>
                            <p class="text-2xl font-bold text-green-900 mt-1">{{ $payslip->overtime_hours }}</p>
                        </div>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50 px-4 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                    <div class="text-sm text-gray-600">
                        @if($payslip->sent_at)
                            <i class="fa-solid fa-check-circle text-green-600 mr-1"></i>
                            {{ __('payroll.sent_at') }}: {{ $payslip->sent_at->format('d M Y H:i') }}
                        @endif
                    </div>
                    <button onclick="window.print()" class="no-print px-6 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors font-medium">
                        <i class="fa-solid fa-download mr-2"></i>
                        {{ __('payroll.download_pdf') }}
                    </button>
                </div>

            </div>

        </div>
@endsection
