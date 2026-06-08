@extends('layouts.dashboard')

@section('title', __('payroll.payslip'))
@section('page_title', __('payroll.payslip'))

@push('styles')
<style>
    /* Design System Variables */
    :root {
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-600: #475569;
        --slate-500: #64748b;
        --slate-400: #94a3b8;
        --slate-200: #e2e8f0;
        --slate-50: #f8fafc;
        
        --primary: #0B7988;
        --primary-hover: #085a66;
    }

    .payslip-wrapper {
        font-family: 'Almarai', 'Cairo', sans-serif;
        max-width: 850px;
        margin: 0 auto;
        padding-bottom: 3rem;
    }

    .ps-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        border: 1px solid var(--slate-200);
        overflow: hidden;
    }

    /* Direction-aware typography helper */
    .text-lbl {
        text-align: left;
    }
    [dir="rtl"] .text-lbl {
        text-align: right;
    }

    .text-val {
        text-align: right;
    }
    [dir="rtl"] .text-val {
        text-align: left;
    }

    /* Action Buttons */
    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 700;
        transition: 0.3s;
        cursor: pointer;
        text-decoration: none;
        border: none;
    }
    .btn-primary { background: var(--primary); color: white; }
    .btn-primary:hover { background: var(--primary-hover); }
    .btn-back { color: var(--slate-500); }
    .btn-back:hover { color: var(--primary); background: rgba(11, 121, 136, 0.05); }

    /* Print Overrides */
    @media print {
        #dashboard-sidebar,
        #dashboard-sidebar-overlay,
        header,
        .no-print,
        .btn-action,
        .x-toast,
        #sidebar-chat-badge,
        #sidebar-chat-badge-icon {
            display: none !important;
        }

        body, main {
            background: white !important;
            color: black !important;
            padding: 0 !important;
            margin: 0 !important;
            height: auto !important;
            overflow: visible !important;
        }

        .payslip-wrapper {
            max-width: 100% !important;
            width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .ps-card {
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        /* Side-by-side columns on print to fit on one page */
        .print-side-by-side {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 1.5rem !important;
            margin-bottom: 0.75rem !important;
        }

        .md\:grid-cols-4, .grid-cols-2 {
            grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
        }
        .md\:grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }

        /* Scale down spacing on print to fit on A4 */
        .p-6, .sm\:p-8, .p-4, .sm\:p-6 {
            padding: 0 !important;
        }

        .ps-card table td, .ps-card table th {
            padding: 6px 12px !important;
        }

        .border-b-2 {
            padding-bottom: 0.75rem !important;
            margin-bottom: 0.75rem !important;
        }

        .mb-6 {
            margin-bottom: 0.75rem !important;
        }

        .mt-12 {
            margin-top: 1.5rem !important;
        }

        .mb-16 {
            margin-bottom: 2.5rem !important;
        }

        .print-grid-4 {
            grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
        }
        
        .print-grid-4 > div {
            border-top: none !important;
            padding: 0.5rem 0.25rem !important;
        }

        /* Background adjustments for printing */
        .bg-slate-50 {
            background-color: #f8fafc !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .bg-slate-800 {
            background-color: #1e293b !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .text-white {
            color: #ffffff !important;
        }

        /* Ensure borders print clearly */
        .border-slate-200 {
            border-color: #cbd5e1 !important;
        }
    }
</style>
@endpush

@section('content')
    <div class="payslip-wrapper" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
        
        {{-- Back Button --}}
        <div class="no-print mb-6">
            <a href="{{ route('payroll.index') }}" class="btn-action btn-back">
                <i class="fa-solid fa-arrow-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}"></i>
                {{ __('payroll.salary_history') }}
            </a>
        </div>

        {{-- Payslip Card --}}
        <div class="ps-card p-6 sm:p-8 bg-white">
                
            {{-- Header --}}
            <div class="border-b-2 border-slate-800 pb-6 mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">{{ __('payroll.payslip') }}</h1>
                    <p class="text-slate-500 font-medium text-sm mt-1">{{ __('payroll.period') }}: {{ $payslip->payrollRun->period }}</p>
                </div>
                <div class="text-lbl sm:text-val bg-slate-50 border border-slate-200 p-4 rounded-lg">
                    <p class="text-xs text-slate-500 font-bold uppercase tracking-wider mb-1">{{ __('payroll.payslip_number') }}</p>
                    <p class="text-lg font-bold text-slate-900 num-font">{{ $payslip->payslip_number }}</p>
                </div>
            </div>

            {{-- Employee Info Grid --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-px bg-slate-200 border border-slate-200 rounded-lg overflow-hidden mb-6">
                <div class="bg-slate-50 p-3 text-lbl font-semibold text-slate-600 text-xs uppercase">{{ __('payroll.employee_name') }}</div>
                <div class="bg-white p-3 text-lbl text-sm font-bold text-slate-800">{{ $payslip->user->name }}</div>
                <div class="bg-slate-50 p-3 text-lbl font-semibold text-slate-600 text-xs uppercase">{{ __('payroll.employee_id') }}</div>
                <div class="bg-white p-3 text-lbl text-sm font-bold text-slate-800 num-font">{{ $payslip->user->employee_id ?? 'N/A' }}</div>
                
                <div class="bg-slate-50 p-3 text-lbl font-semibold text-slate-600 text-xs uppercase">{{ __('payroll.payment_date') }}</div>
                <div class="bg-white p-3 text-lbl text-sm font-bold text-slate-800 num-font">{{ $payslip->payrollRun->payment_date->format('d M Y') }}</div>
                <div class="bg-slate-50 p-3 text-lbl font-semibold text-slate-600 text-xs uppercase">{{ __('payroll.period') }}</div>
                <div class="bg-white p-3 text-lbl text-sm font-bold text-slate-800 num-font" dir="ltr">
                    {{ $payslip->payrollRun->start_date->format('d M') }} - {{ $payslip->payrollRun->end_date->format('d M Y') }}
                </div>
            </div>

            {{-- Salary Details Grid (Earnings vs Deductions) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                
                {{-- Earnings --}}
                <div class="border border-slate-200 rounded-lg overflow-hidden">
                    <div class="bg-slate-800 text-white p-3 font-bold text-sm flex items-center gap-2">
                        <i class="fa-solid fa-circle-plus"></i>
                        {{ __('payroll.earnings') }}
                    </div>
                    <div>
                        <table class="w-full text-sm">
                            <tbody>
                                <tr class="border-b border-slate-100">
                                    <td class="p-3 text-lbl text-slate-600 font-medium">{{ __('payroll.basic_salary') }}</td>
                                    <td class="p-3 text-val font-bold text-slate-800 num-font">{{ number_format($payslip->basic_salary, 2) }}</td>
                                </tr>
                                @if($payslip->allowances_breakdown)
                                    @if(isset($payslip->allowances_breakdown['base_allowances']) && $payslip->allowances_breakdown['base_allowances'] > 0)
                                        <tr class="border-b border-slate-100">
                                            <td class="p-3 text-lbl text-slate-600 font-medium">{{ __('payroll.base_allowances') }}</td>
                                            <td class="p-3 text-val font-bold text-slate-800 num-font">{{ number_format($payslip->allowances_breakdown['base_allowances'], 2) }}</td>
                                        </tr>
                                    @endif
                                    @if(isset($payslip->allowances_breakdown['overtime']) && $payslip->allowances_breakdown['overtime'] > 0)
                                        <tr class="border-b border-slate-100">
                                            <td class="p-3 text-lbl text-slate-600 font-medium">
                                                {{ __('payroll.overtime') }} <small class="text-slate-400">({{ $payslip->overtime_hours }} {{ __('payroll.hours') }})</small>
                                            </td>
                                            <td class="p-3 text-val font-bold text-slate-800 num-font">{{ number_format($payslip->allowances_breakdown['overtime'], 2) }}</td>
                                        </tr>
                                    @endif
                                    @if(isset($payslip->allowances_breakdown['additional']) && $payslip->allowances_breakdown['additional'] > 0)
                                        <tr class="border-b border-slate-100">
                                            <td class="p-3 text-lbl text-slate-600 font-medium">{{ __('payroll.additional') }}</td>
                                            <td class="p-3 text-val font-bold text-slate-800 num-font">{{ number_format($payslip->allowances_breakdown['additional'], 2) }}</td>
                                        </tr>
                                    @endif
                                @endif
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-50 font-bold text-slate-800 border-t-2 border-slate-200">
                                    <td class="p-3 text-lbl">{{ __('payroll.gross_salary') }}</td>
                                    <td class="p-3 text-val num-font">{{ number_format($payslip->gross_salary, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- Deductions --}}
                <div class="border border-slate-200 rounded-lg overflow-hidden">
                    <div class="bg-slate-800 text-white p-3 font-bold text-sm flex items-center gap-2">
                        <i class="fa-solid fa-circle-minus"></i>
                        {{ __('payroll.deductions') }}
                    </div>
                    <div>
                        <table class="w-full text-sm">
                            <tbody>
                                @if($payslip->income_tax > 0)
                                    <tr class="border-b border-slate-100">
                                        <td class="p-3 text-lbl text-slate-600 font-medium">{{ __('payroll.income_tax') }}</td>
                                        <td class="p-3 text-val font-bold text-slate-800 num-font">{{ number_format($payslip->income_tax, 2) }}</td>
                                    </tr>
                                @endif
                                @if($payslip->social_insurance > 0)
                                    <tr class="border-b border-slate-100">
                                        <td class="p-3 text-lbl text-slate-600 font-medium">{{ __('payroll.social_insurance') }}</td>
                                        <td class="p-3 text-val font-bold text-slate-800 num-font">{{ number_format($payslip->social_insurance, 2) }}</td>
                                    </tr>
                                @endif
                                @if($payslip->deductions_breakdown)
                                    @if(isset($payslip->deductions_breakdown['base_deductions']) && $payslip->deductions_breakdown['base_deductions'] > 0)
                                        <tr class="border-b border-slate-100">
                                            <td class="p-3 text-lbl text-slate-600 font-medium">{{ __('payroll.base_deductions') }}</td>
                                            <td class="p-3 text-val font-bold text-slate-800 num-font">{{ number_format($payslip->deductions_breakdown['base_deductions'], 2) }}</td>
                                        </tr>
                                    @endif
                                    @if(isset($payslip->deductions_breakdown['late']) && $payslip->deductions_breakdown['late'] > 0)
                                        <tr class="border-b border-slate-100">
                                            <td class="p-3 text-lbl text-slate-600 font-medium">
                                                {{ __('payroll.late_deduction') }} <small class="text-slate-400">({{ $payslip->late_days }} {{ __('payroll.late_days') }})</small>
                                            </td>
                                            <td class="p-3 text-val font-bold text-slate-800 num-font">{{ number_format($payslip->deductions_breakdown['late'], 2) }}</td>
                                        </tr>
                                    @endif
                                    @if(isset($payslip->deductions_breakdown['absent']) && $payslip->deductions_breakdown['absent'] > 0)
                                        <tr class="border-b border-slate-100">
                                            <td class="p-3 text-lbl text-slate-600 font-medium">
                                                {{ __('payroll.absent_deduction') }} <small class="text-slate-400">({{ $payslip->absent_days }} {{ __('payroll.absent_days') }})</small>
                                            </td>
                                            <td class="p-3 text-val font-bold text-slate-800 num-font">{{ number_format($payslip->deductions_breakdown['absent'], 2) }}</td>
                                        </tr>
                                    @endif
                                    @if(isset($payslip->deductions_breakdown['additional']) && $payslip->deductions_breakdown['additional'] > 0)
                                        <tr class="border-b border-slate-100">
                                            <td class="p-3 text-lbl text-slate-600 font-medium">{{ __('payroll.additional') }}</td>
                                            <td class="p-3 text-val font-bold text-slate-800 num-font">{{ number_format($payslip->deductions_breakdown['additional'], 2) }}</td>
                                        </tr>
                                    @endif
                                @endif
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-50 font-bold text-slate-800 border-t-2 border-slate-200">
                                    @php
                                        $totalDeds = ($payslip->total_deductions ?? 0) + ($payslip->income_tax ?? 0) + ($payslip->social_insurance ?? 0);
                                    @endphp
                                    <td class="p-3 text-lbl">{{ __('payroll.total_deductions') }}</td>
                                    <td class="p-3 text-val num-font">{{ number_format($totalDeds, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Net Salary Highlight & Attendance Summary (Grid on screen, side-by-side on print) --}}
            <div class="grid grid-cols-1 print-side-by-side gap-6 mb-6">
                {{-- Net Salary Highlight --}}
                <div class="border border-slate-200 bg-slate-50 rounded-lg p-5 sm:p-6 flex flex-col justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-500 uppercase tracking-wider text-lbl">{{ __('payroll.net_salary') }}</h3>
                        <p class="text-xs text-slate-400 mt-1 font-semibold text-lbl">{{ __('payroll.amount_transferred') }}</p>
                    </div>
                    <div class="flex items-center justify-between mt-4">
                        <span class="text-2xl sm:text-3xl font-black text-slate-800 num-font">{{ number_format($payslip->net_salary, 2) }}</span>
                        <span class="text-xs font-bold text-slate-500 bg-slate-200 px-2 py-1 rounded">EGP</span>
                    </div>
                </div>

                {{-- Attendance Summary --}}
                <div class="border border-slate-200 rounded-lg overflow-hidden">
                    <div class="bg-slate-50 border-b border-slate-200 px-4 py-3">
                        <h4 class="text-xs font-bold text-slate-600 uppercase tracking-wider text-lbl">{{ __('payroll.attendance_summary') }}</h4>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-slate-200 rtl:divide-x-reverse print-grid-4">
                        <div class="p-4 text-center">
                            <p class="text-xs text-slate-500 font-semibold leading-tight">{{ __('payroll.working_days') }}</p>
                            <p class="text-xl font-bold text-slate-800 mt-1 num-font">{{ $payslip->working_days }}</p>
                        </div>
                        <div class="p-4 text-center">
                            <p class="text-xs text-slate-500 font-semibold leading-tight">{{ __('payroll.absent_days') }}</p>
                            <p class="text-xl font-bold text-slate-800 mt-1 num-font">{{ $payslip->absent_days }}</p>
                        </div>
                        <div class="p-4 text-center">
                            <p class="text-xs text-slate-500 font-semibold leading-tight">{{ __('payroll.late_days') }}</p>
                            <p class="text-xl font-bold text-slate-800 mt-1 num-font">{{ $payslip->late_days }}</p>
                        </div>
                        <div class="p-4 text-center">
                            <p class="text-xs text-slate-500 font-semibold leading-tight">{{ __('payroll.overtime_hours') }}</p>
                            <p class="text-xl font-bold text-slate-800 mt-1 num-font">{{ $payslip->overtime_hours }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Signatures Section --}}
            <div class="grid grid-cols-2 gap-8 mt-12 pt-8 border-t border-dashed border-slate-200">
                <div class="text-center">
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-16 text-lbl text-center">{{ __('payroll.employee_signature') }}</p>
                    <div class="w-48 mx-auto border-b border-slate-300"></div>
                </div>
                <div class="text-center">
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-16 text-lbl text-center">{{ __('payroll.manager_signature') }}</p>
                    <div class="w-48 mx-auto border-b border-slate-300"></div>
                </div>
            </div>

            {{-- Footer / Actions --}}
            <div class="border-t border-slate-200 bg-slate-50 px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-4 no-print mt-8">
                <div class="text-sm text-slate-500 font-semibold">
                    @if($payslip->sent_at)
                        <i class="fa-solid fa-check-circle text-emerald-600 mr-1 rtl:ml-1 rtl:mr-0"></i>
                        {{ __('payroll.sent_at') }}: {{ $payslip->sent_at->format('d M Y H:i') }}
                    @else
                        <i class="fa-regular fa-clock text-amber-500 mr-1 rtl:ml-1 rtl:mr-0"></i>
                        {{ __('payroll.pending') }}
                    @endif
                </div>
                
                <button onclick="window.print()" class="btn-action btn-primary w-full sm:w-auto justify-center">
                    <i class="fa-solid fa-print"></i>
                    {{ __('payroll.download_pdf') }}
                </button>
            </div>

        </div>
    </div>
@endsection
