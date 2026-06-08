@extends('layouts.dashboard')

@section('title', __('payroll.my_salary'))
@section('page_title', __('payroll.my_salary'))

@push('styles')
<style>
    /* Design System Variables */
    .salary-page-wrap {
        --primary: #0B7988;
        --primary-hover: #085a66;
        --bg-light: #f8fafc;
        --card-bg: #ffffff;
        --text-dark: #0f172a;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
        --earn-bg: #f0fdf4;
        --earn-text: #16a34a;
        --deduct-bg: #fff1f2;
        --deduct-text: #e11d48;

        font-family: 'Cairo', sans-serif;
        padding-bottom: 3rem;
    }

    /* Main Grid Layout */
    .salary-layout {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.5rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    @media (min-width: 1024px) {
        .salary-layout {
            grid-template-columns: 2fr 1fr; /* Left: Breakdown, Right: History */
            align-items: start;
        }
    }

    /* Common Card Style */
    .s-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }

    /* Hero Card (Net Salary) */
    .hero-card {
        background: linear-gradient(135deg, var(--primary) 0%, #064852 100%);
        color: white;
        border-radius: 24px;
        padding: 2rem;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        box-shadow: 0 15px 30px -10px rgba(11, 121, 136, 0.4);
        position: relative;
        overflow: hidden;
    }

    .hero-card::after {
        content: '\f155'; /* fa-money-bill */
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        font-size: 10rem;
        color: rgba(255,255,255,0.05);
        bottom: -2rem;
        left: -1rem; /* Adjust for RTL/LTR natively by flipping */
        transform: rotate(-15deg);
        pointer-events: none;
    }

    [dir="rtl"] .hero-card::after { left: auto; right: -1rem; transform: rotate(15deg); }

    .hero-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .hero-badge {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(5px);
        padding: 0.4rem 1rem;
        border-radius: 99px;
        font-size: 0.85rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .net-amount {
        font-size: 3rem;
        font-weight: 900;
        line-height: 1.1;
        margin-top: 0.5rem;
    }

    .net-currency { font-size: 1.25rem; font-weight: 700; opacity: 0.8; }

    /* Quick Stats row inside hero */
    .hero-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 1rem;
        border-top: 1px solid rgba(255,255,255,0.15);
        padding-top: 1.5rem;
        margin-top: 0.5rem;
    }

    .h-stat p { font-size: 0.8rem; opacity: 0.7; text-transform: uppercase; font-weight: 700; margin-bottom: 0.25rem; }
    .h-stat h4 { font-size: 1.2rem; font-weight: 800; }

    /* Breakdown Section */
    .breakdown-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.5rem;
        margin-top: 1.5rem;
    }

    @media (min-width: 640px) {
        .breakdown-grid { grid-template-columns: 1fr 1fr; }
    }

    .bd-box {
        border-radius: 16px;
        padding: 1.5rem;
    }

    .bd-earn { background: var(--earn-bg); border: 1px solid #bbf7d0; }
    .bd-deduct { background: var(--deduct-bg); border: 1px solid #fecdd3; }

    .bd-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
        font-size: 1.1rem;
        font-weight: 800;
    }
    
    .bd-earn .bd-header { color: var(--earn-text); }
    .bd-deduct .bd-header { color: var(--deduct-text); }

    .bd-row {
        display: flex;
        justify-content: space-between;
        padding: 0.6rem 0;
        font-size: 0.95rem;
        border-bottom: 1px dashed rgba(0,0,0,0.05);
    }
    .bd-row:last-child { border-bottom: none; }

    .bd-label { color: var(--text-muted); font-weight: 600; }
    .bd-value { font-weight: 800; color: var(--text-dark); }

    .bd-total {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 2px solid rgba(0,0,0,0.08);
        display: flex;
        justify-content: space-between;
        font-size: 1.1rem;
        font-weight: 900;
    }

    /* History List */
    .history-header {
        font-size: 1.25rem;
        font-weight: 900;
        color: var(--text-dark);
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .history-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        margin-bottom: 0.75rem;
        transition: 0.2s;
        text-decoration: none;
        color: inherit;
    }

    .history-item:hover {
        border-color: var(--primary);
        background: #f1f9fa;
        transform: translateX(-4px);
    }
    [dir="ltr"] .history-item:hover { transform: translateX(4px); }

    .hi-date { font-weight: 800; color: var(--text-dark); font-size: 1.05rem; }
    .hi-meta { font-size: 0.8rem; color: var(--text-muted); font-weight: 600; margin-top: 0.2rem; }
    .hi-amount { font-weight: 900; color: var(--primary); font-size: 1.1rem; }

    /* Buttons & Status */
    .status-pill {
        padding: 0.25rem 0.75rem;
        border-radius: 99px;
        font-size: 0.75rem;
        font-weight: 800;
    }
    .status-sent { background: #dcfce7; color: #166534; }
    .status-viewed { background: #dbeafe; color: #1d4ed8; }
    .status-pending { background: #fef3c7; color: #92400e; }

    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.25rem;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.9rem;
        text-decoration: none;
        transition: 0.3s;
        cursor: pointer;
    }
    .btn-white { background: white; color: var(--primary); }
    .btn-white:hover { background: #f8fafc; }
    .btn-outline { border: 1px solid rgba(255,255,255,0.3); color: white; }
    .btn-outline:hover { background: rgba(255,255,255,0.1); }
</style>
@endpush

@section('content')
    @php
        $basicSalary = (float) ($displayData->basic_salary ?? 0);
        $totalAllowances = (float) ($displayData->total_allowances ?? 0);
        $totalDeductions = (float) ($displayData->total_deductions ?? 0);
        $incomeTax = (float) ($displayData->income_tax ?? 0);
        $socialInsurance = (float) ($displayData->social_insurance ?? 0);
        $grossSalary = (float) ($displayData->gross_salary ?? ($basicSalary + $totalAllowances));
        $netSalary = (float) ($displayData->net_salary ?? max($grossSalary - $incomeTax - $socialInsurance - $totalDeductions, 0));
        $combinedDeductions = $totalDeductions + $incomeTax + $socialInsurance;
        $currency = $salary?->currency ?? 'EGP';
        
        $paymentMethodKey = $salary?->payment_method ? 'payroll.' . $salary->payment_method : null;
        $paymentMethodLabel = $paymentMethodKey && \Illuminate\Support\Facades\Lang::has($paymentMethodKey)
            ? __($paymentMethodKey)
            : ($salary?->payment_method ? ucfirst(str_replace('_', ' ', $salary->payment_method)) : '--');
            
        $latestPeriod = $latestPayslip?->payrollRun?->period ?? '--';
        $latestPaymentDate = $latestPayslip?->payrollRun?->payment_date?->format('d M Y') ?? '--';
        $historyCount = $payslips->total();
        $allowancesBreakdown = $latestPayslip?->allowances_breakdown ?? null;
        $deductionsBreakdown = $latestPayslip?->deductions_breakdown ?? null;

        $statusLabel = $latestPayslip ? match ($latestPayslip->status) {
            'sent' => __('payroll.sent'),
            'viewed' => __('payroll.viewed'),
            default => __('payroll.pending'),
        } : '';
        
        $statusClass = $latestPayslip ? match ($latestPayslip->status) {
            'sent' => 'status-sent',
            'viewed' => 'status-viewed',
            default => 'status-pending',
        } : '';
    @endphp

    <div class="salary-page-wrap" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
        <div class="salary-layout">
            
            <!-- LEFT COLUMN: Main Info & Breakdown -->
            <div class="flex flex-col gap-6">
                
                <!-- Hero Card (Net Salary) -->
                <div class="hero-card">
                    <div class="hero-top">
                        <div class="hero-badge">
                            <i class="fa-solid fa-calendar-check"></i>
                            {{ $latestPayslip ? __('payroll.latest_payslip') . ' (' . $latestPeriod . ')' : __('payroll.current_salary') }}
                        </div>
                        @if($latestPayslip)
                            <span class="status-pill {{ $statusClass }}">{{ $statusLabel }}</span>
                        @endif
                    </div>

                    @if($displayData)
                        <div>
                            <p class="text-white/80 font-bold mb-1">{{ __('payroll.net_salary') }}</p>
                            <div class="net-amount">
                                {{ number_format($netSalary, 2) }} <span class="net-currency">{{ $currency }}</span>
                            </div>
                        </div>

                        <div class="hero-stats">
                            <div class="h-stat">
                                <p>{{ __('payroll.basic_salary') }}</p>
                                <h4>{{ number_format($basicSalary, 2) }}</h4>
                            </div>
                            <div class="h-stat">
                                <p>{{ __('payroll.gross_salary') }}</p>
                                <h4>{{ number_format($grossSalary, 2) }}</h4>
                            </div>
                            <div class="h-stat">
                                <p>{{ __('payroll.payment_method') }}</p>
                                <h4>{{ $paymentMethodLabel }}</h4>
                            </div>
                            <div class="h-stat">
                                <p>{{ __('payroll.payment_date') }}</p>
                                <h4>{{ $latestPaymentDate }}</h4>
                            </div>
                        </div>

                        @if($latestPayslip)
                        <div class="flex gap-3 mt-2 relative z-10">
                            <a href="{{ route('payroll.payslip', $latestPayslip->id) }}" class="action-btn btn-white">
                                <i class="fa-solid fa-eye"></i> {{ __('payroll.view_payslip') }}
                            </a>
                            <a href="{{ route('payroll.payslip', $latestPayslip->id) }}" class="action-btn btn-outline">
                                <i class="fa-solid fa-download"></i> {{ __('payroll.download_pdf') }}
                            </a>
                        </div>
                        @endif
                    @else
                        <div class="py-4">
                            <h2 class="text-3xl font-black mb-2">{{ __('payroll.no_salary') }}</h2>
                            <p class="text-white/80">{{ __('payroll.no_payslips') }}</p>
                        </div>
                    @endif
                </div>

                <!-- Salary Breakdown (Earnings vs Deductions) -->
                @if($displayData)
                <div class="s-card">
                    <h3 class="text-xl font-black text-slate-900 mb-2">{{ __('payroll.salary_breakdown') }}</h3>
                    <p class="text-sm text-slate-500 mb-4">{{ __('payroll.period') }}: {{ $latestPeriod }}</p>

                    <div class="breakdown-grid">
                        
                        <!-- Earnings Column -->
                        <div class="bd-box bd-earn">
                            <div class="bd-header">
                                <i class="fa-solid fa-circle-plus"></i>
                                {{ __('payroll.earnings') }}
                            </div>
                            
                            <div class="bd-row">
                                <span class="bd-label">{{ __('payroll.basic_salary') }}</span>
                                <span class="bd-value text-emerald-700">{{ number_format($basicSalary, 2) }}</span>
                            </div>

                            @if($latestPayslip && $allowancesBreakdown)
                                @if(($allowancesBreakdown['base_allowances'] ?? 0) > 0)
                                <div class="bd-row">
                                    <span class="bd-label">{{ __('payroll.base_allowances') }}</span>
                                    <span class="bd-value text-emerald-700">{{ number_format((float) $allowancesBreakdown['base_allowances'], 2) }}</span>
                                </div>
                                @endif
                                @if(($allowancesBreakdown['overtime'] ?? 0) > 0)
                                <div class="bd-row">
                                    <span class="bd-label">
                                        {{ __('payroll.overtime') }}
                                        @if($latestPayslip->overtime_hours) <small>({{ $latestPayslip->overtime_hours }} {{ __('payroll.hours') }})</small> @endif
                                    </span>
                                    <span class="bd-value text-emerald-700">{{ number_format((float) $allowancesBreakdown['overtime'], 2) }}</span>
                                </div>
                                @endif
                                @if(($allowancesBreakdown['additional'] ?? 0) > 0)
                                <div class="bd-row">
                                    <span class="bd-label">{{ __('payroll.additional_income') }}</span>
                                    <span class="bd-value text-emerald-700">{{ number_format((float) $allowancesBreakdown['additional'], 2) }}</span>
                                </div>
                                @endif
                            @else
                                <div class="bd-row">
                                    <span class="bd-label">{{ __('payroll.allowances') }}</span>
                                    <span class="bd-value text-emerald-700">{{ number_format($totalAllowances, 2) }}</span>
                                </div>
                            @endif

                            <div class="bd-total text-emerald-800">
                                <span>{{ __('payroll.gross_salary') }}</span>
                                <span>{{ number_format($grossSalary, 2) }}</span>
                            </div>
                        </div>

                        <!-- Deductions Column -->
                        <div class="bd-box bd-deduct">
                            <div class="bd-header">
                                <i class="fa-solid fa-circle-minus"></i>
                                {{ __('payroll.taxes_and_deductions') }}
                            </div>

                            <div class="bd-row">
                                <span class="bd-label">{{ __('payroll.income_tax') }}</span>
                                <span class="bd-value text-rose-700">{{ number_format($incomeTax, 2) }}</span>
                            </div>
                            <div class="bd-row">
                                <span class="bd-label">{{ __('payroll.social_insurance') }}</span>
                                <span class="bd-value text-rose-700">{{ number_format($socialInsurance, 2) }}</span>
                            </div>

                            @if($latestPayslip && $deductionsBreakdown)
                                @if(($deductionsBreakdown['base_deductions'] ?? 0) > 0)
                                <div class="bd-row">
                                    <span class="bd-label">{{ __('payroll.base_deductions') }}</span>
                                    <span class="bd-value text-rose-700">{{ number_format((float) $deductionsBreakdown['base_deductions'], 2) }}</span>
                                </div>
                                @endif
                                @if(($deductionsBreakdown['late'] ?? 0) > 0)
                                <div class="bd-row">
                                    <span class="bd-label">{{ __('payroll.late_deduction') }}</span>
                                    <span class="bd-value text-rose-700">{{ number_format((float) $deductionsBreakdown['late'], 2) }}</span>
                                </div>
                                @endif
                                @if(($deductionsBreakdown['absent'] ?? 0) > 0)
                                <div class="bd-row">
                                    <span class="bd-label">{{ __('payroll.absent_deduction') }}</span>
                                    <span class="bd-value text-rose-700">{{ number_format((float) $deductionsBreakdown['absent'], 2) }}</span>
                                </div>
                                @endif
                            @else
                                <div class="bd-row">
                                    <span class="bd-label">{{ __('payroll.deductions') }}</span>
                                    <span class="bd-value text-rose-700">{{ number_format($totalDeductions, 2) }}</span>
                                </div>
                            @endif

                            <div class="bd-total text-rose-800">
                                <span>{{ __('payroll.total_deductions') }}</span>
                                <span>{{ number_format($combinedDeductions, 2) }}</span>
                            </div>
                        </div>

                    </div>
                </div>
                @endif
            </div>

            <!-- RIGHT COLUMN: History & Summary -->
            <div class="flex flex-col gap-6">
                <div class="s-card">
                    <div class="history-header">
                        <h3>{{ __('payroll.salary_history') }}</h3>
                        <span class="text-sm bg-slate-100 text-slate-600 px-3 py-1 rounded-full">{{ $historyCount }}</span>
                    </div>

                    @if($payslips->count() > 0)
                        <div class="flex flex-col gap-2">
                            @foreach($payslips as $payslip)
                                @php
                                    $itemStatusClass = match ($payslip->status) {
                                        'sent' => 'status-sent',
                                        'viewed' => 'status-viewed',
                                        default => 'status-pending',
                                    };
                                    $itemStatusLabel = match ($payslip->status) {
                                        'sent' => __('payroll.sent'),
                                        'viewed' => __('payroll.viewed'),
                                        default => __('payroll.pending'),
                                    };
                                @endphp
                                <a href="{{ route('payroll.payslip', $payslip->id) }}" class="history-item">
                                    <div>
                                        <div class="hi-date">{{ $payslip->payrollRun->period }}</div>
                                        <div class="hi-meta">
                                            {{ __('payroll.gross_salary') }}: {{ number_format((float) $payslip->gross_salary, 0) }}
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="hi-amount">{{ number_format((float) $payslip->net_salary, 2) }}</div>
                                        <span class="status-pill {{ $itemStatusClass }} inline-block mt-1 scale-90 origin-right rtl:origin-left">{{ $itemStatusLabel }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        
                        <div class="mt-4">
                            {{ $payslips->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fa-solid fa-clock-rotate-left text-4xl text-slate-300 mb-3"></i>
                            <p class="text-slate-600 font-bold">{{ __('payroll.no_payslips') }}</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
@endsection