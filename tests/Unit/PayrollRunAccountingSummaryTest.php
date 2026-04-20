<?php

namespace Tests\Unit;

use App\Models\EmployeeSalary;
use App\Models\PayrollRun;
use App\Models\Payslip;
use App\Models\User;
use Tests\TestCase;

class PayrollRunAccountingSummaryTest extends TestCase
{
    public function test_it_builds_balanced_accounting_summary_from_payslips(): void
    {
        $user = User::factory()->create();

        $salary = EmployeeSalary::create([
            'user_id' => $user->id,
            'basic_salary' => 7000,
            'gross_salary' => 10000,
            'net_salary' => 8000,
            'total_allowances' => 3000,
            'total_deductions' => 500,
            'income_tax' => 1000,
            'social_insurance' => 500,
            'currency' => 'EGP',
            'payment_method' => 'bank_transfer',
            'effective_date' => now()->toDateString(),
            'is_active' => true,
        ]);

        $run = PayrollRun::create([
            'period' => '2026-04',
            'start_date' => '2026-04-01',
            'end_date' => '2026-04-30',
            'payment_date' => '2026-05-01',
            'status' => 'draft',
        ]);

        Payslip::create([
            'payroll_run_id' => $run->id,
            'user_id' => $user->id,
            'employee_salary_id' => $salary->id,
            'payslip_number' => 'PS-2026-04-00001',
            'basic_salary' => 7000,
            'total_allowances' => 3000,
            'total_deductions' => 500,
            'gross_salary' => 10000,
            'income_tax' => 1000,
            'social_insurance' => 500,
            'net_salary' => 8000,
            'allowances_breakdown' => ['base_allowances' => 2700, 'bonuses' => 300],
            'deductions_breakdown' => ['base_deductions' => 380, 'penalties' => 120],
            'total_bonuses' => 300,
            'total_penalties' => 120,
        ]);

        Payslip::create([
            'payroll_run_id' => $run->id,
            'user_id' => $user->id,
            'employee_salary_id' => $salary->id,
            'payslip_number' => 'PS-2026-04-00002',
            'basic_salary' => 6000,
            'total_allowances' => 3000,
            'total_deductions' => 450,
            'gross_salary' => 9000,
            'income_tax' => 900,
            'social_insurance' => 450,
            'net_salary' => 7200,
            'allowances_breakdown' => ['base_allowances' => 2800, 'bonuses' => 200],
            'deductions_breakdown' => ['base_deductions' => 370, 'penalties' => 80],
            'total_bonuses' => 200,
            'total_penalties' => 80,
        ]);

        $summary = $run->fresh()->buildAccountingSummary();

        $this->assertTrue((bool) ($summary['totals']['is_balanced'] ?? false));
        $this->assertSame(19000.0, (float) ($summary['totals']['debit'] ?? 0));
        $this->assertSame(19000.0, (float) ($summary['totals']['credit'] ?? 0));
        $this->assertSame(500.0, (float) ($summary['components']['bonuses'] ?? 0));
        $this->assertSame(200.0, (float) ($summary['components']['penalties'] ?? 0));
        $this->assertSame(950.0, (float) ($summary['components']['other_deductions'] ?? 0));
    }
}
