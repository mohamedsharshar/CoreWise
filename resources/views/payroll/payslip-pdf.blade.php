<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('payroll.payslip') }} - {{ $payslip->payslip_number }}</title>
    <style>
        body {
            font-size: 14px;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0 0 10px 0;
            color: #0f172a;
        }
        .header p {
            margin: 0;
            color: #64748b;
        }
        .info-table {
            width: 100%;
            margin-bottom: 30px;
            border-collapse: collapse;
        }
        .info-table th {
            text-align: left;
            background-color: #f8fafc;
            padding: 10px;
            border: 1px solid #e2e8f0;
            color: #475569;
            width: 25%;
        }
        [dir="rtl"] .info-table th {
            text-align: right;
        }
        .info-table td {
            padding: 10px;
            border: 1px solid #e2e8f0;
            font-weight: bold;
            width: 25%;
        }
        
        .details-wrapper {
            width: 100%;
            margin-bottom: 30px;
        }
        .details-table {
            width: 48%;
            border-collapse: collapse;
            float: left;
        }
        [dir="rtl"] .details-table {
            float: right;
        }
        .details-table.right {
            float: right;
        }
        [dir="rtl"] .details-table.right {
            float: left;
        }
        .details-table th {
            background-color: #1e293b;
            color: white;
            padding: 10px;
            text-align: left;
        }
        [dir="rtl"] .details-table th {
            text-align: right;
        }
        .details-table td {
            padding: 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        .details-table td.amount {
            text-align: right;
            font-weight: bold;
        }
        [dir="rtl"] .details-table td.amount {
            text-align: left;
        }
        .details-table tfoot td {
            background-color: #f8fafc;
            font-weight: bold;
            border-top: 2px solid #e2e8f0;
            border-bottom: none;
        }
        
        .summary-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin-bottom: 30px;
            clear: both;
        }
        .summary-box h3 {
            margin: 0 0 10px 0;
            color: #64748b;
            text-transform: uppercase;
            font-size: 12px;
        }
        .summary-box .net-salary {
            font-size: 32px;
            font-weight: bold;
            color: #0f172a;
        }
        
        .footer {
            margin-top: 50px;
            width: 100%;
        }
        .signature-box {
            width: 48%;
            float: left;
            text-align: center;
        }
        [dir="rtl"] .signature-box {
            float: right;
        }
        .signature-box.right {
            float: right;
        }
        [dir="rtl"] .signature-box.right {
            float: left;
        }
        .signature-line {
            border-bottom: 1px solid #94a3b8;
            width: 200px;
            margin: 50px auto 10px auto;
        }
        .signature-title {
            color: #64748b;
            text-transform: uppercase;
            font-size: 12px;
            font-weight: bold;
        }
        .clear {
            clear: both;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ __('payroll.payslip') }}</h1>
        <p>{{ __('payroll.payslip_number') }}: {{ $payslip->payslip_number }} | {{ __('payroll.period') }}: {{ $payslip->payrollRun->period }}</p>
    </div>

    <table class="info-table">
        <tr>
            <th>{{ __('payroll.employee_name') }}</th>
            <td>{{ $payslip->user->name }}</td>
            <th>{{ __('payroll.employee_id') }}</th>
            <td>{{ $payslip->user->employee_id ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>{{ __('payroll.payment_date') }}</th>
            <td>{{ $payslip->payrollRun->payment_date->format('d M Y') }}</td>
            <th>{{ __('payroll.period') }}</th>
            <td dir="ltr">{{ $payslip->payrollRun->start_date->format('d M') }} - {{ $payslip->payrollRun->end_date->format('d M Y') }}</td>
        </tr>
    </table>

    <div class="details-wrapper">
        <!-- Earnings -->
        <table class="details-table">
            <thead>
                <tr>
                    <th colspan="2">{{ __('payroll.earnings') }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ __('payroll.basic_salary') }}</td>
                    <td class="amount">{{ number_format($payslip->basic_salary, 2) }}</td>
                </tr>
                @if($payslip->allowances_breakdown)
                    @if(isset($payslip->allowances_breakdown['base_allowances']) && $payslip->allowances_breakdown['base_allowances'] > 0)
                        <tr>
                            <td>{{ __('payroll.base_allowances') }}</td>
                            <td class="amount">{{ number_format($payslip->allowances_breakdown['base_allowances'], 2) }}</td>
                        </tr>
                    @endif
                    @if(isset($payslip->allowances_breakdown['overtime']) && $payslip->allowances_breakdown['overtime'] > 0)
                        <tr>
                            <td>{{ __('payroll.overtime') }}</td>
                            <td class="amount">{{ number_format($payslip->allowances_breakdown['overtime'], 2) }}</td>
                        </tr>
                    @endif
                    @if(isset($payslip->allowances_breakdown['additional']) && $payslip->allowances_breakdown['additional'] > 0)
                        <tr>
                            <td>{{ __('payroll.additional') }}</td>
                            <td class="amount">{{ number_format($payslip->allowances_breakdown['additional'], 2) }}</td>
                        </tr>
                    @endif
                @endif
            </tbody>
            <tfoot>
                <tr>
                    <td>{{ __('payroll.gross_salary') }}</td>
                    <td class="amount">{{ number_format($payslip->gross_salary, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <!-- Deductions -->
        <table class="details-table right">
            <thead>
                <tr>
                    <th colspan="2">{{ __('payroll.deductions') }}</th>
                </tr>
            </thead>
            <tbody>
                @if($payslip->income_tax > 0)
                    <tr>
                        <td>{{ __('payroll.income_tax') }}</td>
                        <td class="amount">{{ number_format($payslip->income_tax, 2) }}</td>
                    </tr>
                @endif
                @if($payslip->social_insurance > 0)
                    <tr>
                        <td>{{ __('payroll.social_insurance') }}</td>
                        <td class="amount">{{ number_format($payslip->social_insurance, 2) }}</td>
                    </tr>
                @endif
                @if($payslip->deductions_breakdown)
                    @if(isset($payslip->deductions_breakdown['base_deductions']) && $payslip->deductions_breakdown['base_deductions'] > 0)
                        <tr>
                            <td>{{ __('payroll.base_deductions') }}</td>
                            <td class="amount">{{ number_format($payslip->deductions_breakdown['base_deductions'], 2) }}</td>
                        </tr>
                    @endif
                    @if(isset($payslip->deductions_breakdown['late']) && $payslip->deductions_breakdown['late'] > 0)
                        <tr>
                            <td>{{ __('payroll.late_deduction') }}</td>
                            <td class="amount">{{ number_format($payslip->deductions_breakdown['late'], 2) }}</td>
                        </tr>
                    @endif
                    @if(isset($payslip->deductions_breakdown['absent']) && $payslip->deductions_breakdown['absent'] > 0)
                        <tr>
                            <td>{{ __('payroll.absent_deduction') }}</td>
                            <td class="amount">{{ number_format($payslip->deductions_breakdown['absent'], 2) }}</td>
                        </tr>
                    @endif
                    @if(isset($payslip->deductions_breakdown['additional']) && $payslip->deductions_breakdown['additional'] > 0)
                        <tr>
                            <td>{{ __('payroll.additional') }}</td>
                            <td class="amount">{{ number_format($payslip->deductions_breakdown['additional'], 2) }}</td>
                        </tr>
                    @endif
                @endif
            </tbody>
            <tfoot>
                <tr>
                    @php
                        $totalDeds = ($payslip->total_deductions ?? 0) + ($payslip->income_tax ?? 0) + ($payslip->social_insurance ?? 0);
                    @endphp
                    <td>{{ __('payroll.total_deductions') }}</td>
                    <td class="amount">{{ number_format($totalDeds, 2) }}</td>
                </tr>
            </tfoot>
        </table>
        
        <div class="clear"></div>
    </div>

    <div class="summary-box">
        <h3>{{ __('payroll.net_salary') }} ({{ __('payroll.amount_transferred') }})</h3>
        <div class="net-salary">{{ number_format($payslip->net_salary, 2) }} EGP</div>
    </div>

    <div class="footer">
        <div class="signature-box">
            <div class="signature-line"></div>
            <div class="signature-title">{{ __('payroll.employee_signature') }}</div>
        </div>
        <div class="signature-box right">
            <div class="signature-line"></div>
            <div class="signature-title">{{ __('payroll.manager_signature') }}</div>
        </div>
        <div class="clear"></div>
    </div>
</body>
</html>
