<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Payslip
 */
class PayslipResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'payslip_number' => $this->payslip_number,
            'period' => $this->whenLoaded('payrollRun', function () {
                return $this->payrollRun?->period;
            }),
            'payment_date' => $this->whenLoaded('payrollRun', function () {
                return $this->payrollRun?->payment_date?->format('Y-m-d');
            }),
            'basic_salary' => (float) $this->basic_salary,
            'total_allowances' => (float) $this->total_allowances,
            'total_deductions' => (float) $this->total_deductions,
            'gross_salary' => (float) $this->gross_salary,
            'income_tax' => (float) $this->income_tax,
            'social_insurance' => (float) $this->social_insurance,
            'net_salary' => (float) $this->net_salary,
            'allowances_breakdown' => $this->allowances_breakdown ?? [],
            'deductions_breakdown' => $this->deductions_breakdown ?? [],
            'financial_transactions' => $this->financial_transactions ?? [],
            'working_days' => $this->working_days,
            'absent_days' => $this->absent_days,
            'late_days' => $this->late_days,
            'overtime_hours' => (float) ($this->overtime_hours ?? 0),
            'overtime_amount' => (float) ($this->overtime_amount ?? 0),
            'total_bonuses' => (float) ($this->total_bonuses ?? 0),
            'total_penalties' => (float) ($this->total_penalties ?? 0),
            'late_deduction' => (float) ($this->late_deduction ?? 0),
            'absent_deduction' => (float) ($this->absent_deduction ?? 0),
            'status' => $this->status,
            'sent_at' => $this->sent_at?->format('Y-m-d H:i:s'),
            'viewed_at' => $this->viewed_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
