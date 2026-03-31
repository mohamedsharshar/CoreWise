<?php

namespace Database\Seeders;

use App\Models\EmployeeSalary;
use App\Models\FinancialTransaction;
use App\Models\OvertimeRecord;
use App\Models\PayrollRun;
use App\Models\Payslip;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PayrollDemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::query()
            ->whereNotNull('company_id')
            ->orderBy('id')
            ->get();

        if ($users->isEmpty()) {
            $this->command->warn('No users found for payroll demo data.');
            return;
        }

        $hrUser = User::role('hr')->first() ?? $users->first();
        $salaryMap = [];

        foreach ($users as $index => $user) {
            $basicSalary = 8500 + ($index * 1750);
            $allowances = round($basicSalary * 0.22, 2);
            $incomeTax = round($basicSalary * 0.08, 2);
            $socialInsurance = round(min($basicSalary, 10900) * 0.11, 2);
            $baseDeductions = 220 + ($index * 45);
            $grossSalary = $basicSalary + $allowances;
            $netSalary = max($grossSalary - $incomeTax - $socialInsurance - $baseDeductions, 0);

            $salary = EmployeeSalary::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'basic_salary' => $basicSalary,
                    'gross_salary' => $grossSalary,
                    'net_salary' => $netSalary,
                    'total_allowances' => $allowances,
                    'total_deductions' => $baseDeductions,
                    'income_tax' => $incomeTax,
                    'social_insurance' => $socialInsurance,
                    'currency' => 'EGP',
                    'payment_method' => 'bank_transfer',
                    'bank_name' => 'National Bank of Egypt',
                    'bank_account' => 'ACC-' . str_pad((string) $user->id, 6, '0', STR_PAD_LEFT),
                    'iban' => 'EG' . str_pad((string) (1000000000000000 + $user->id), 27, '0', STR_PAD_LEFT),
                    'effective_date' => now()->startOfYear(),
                    'is_active' => true,
                ]
            );

            $salaryMap[$user->id] = $salary;
        }

        $periodStarts = collect(range(3, 0))->map(
            fn (int $offset) => now()->startOfMonth()->subMonths($offset)
        );

        foreach ($periodStarts as $periodStart) {
            $periodEnd = $periodStart->copy()->endOfMonth();
            $paymentDate = $periodEnd->copy()->addDays(3);

            $run = PayrollRun::query()->updateOrCreate(
                ['period' => $periodStart->format('Y-m')],
                [
                    'start_date' => $periodStart->toDateString(),
                    'end_date' => $periodEnd->toDateString(),
                    'payment_date' => $paymentDate->toDateString(),
                    'status' => 'paid',
                    'approved_by' => $hrUser?->id,
                    'approved_at' => $paymentDate->copy()->setTime(9, 30),
                    'notes' => 'Demo payroll run',
                    'employee_count' => $users->count(),
                ]
            );

            $runGross = 0;
            $runNet = 0;
            $runTax = 0;
            $runInsurance = 0;

            foreach ($users as $index => $user) {
                $salary = $salaryMap[$user->id];
                $overtimeHours = 2 + (($index + $periodStart->month) % 5);
                $overtimeAmount = round($overtimeHours * (48 + ($index * 4)), 2);
                $additionalIncome = 180 + ($index * 40) + (($periodStart->month % 3) * 35);
                $lateDays = ($periodStart->month + $index) % 2;
                $absentDays = $periodStart->month % 3 === 0 ? ($index % 2) : 0;
                $lateDeduction = $lateDays * 85;
                $absentDeduction = round($absentDays * ($salary->basic_salary / 22), 2);
                $manualDeductions = round((float) $salary->total_deductions, 2);

                $allowancesBreakdown = [
                    'base_allowances' => round((float) $salary->total_allowances, 2),
                    'overtime' => $overtimeAmount,
                    'additional' => $additionalIncome,
                ];

                $deductionsBreakdown = [
                    'base_deductions' => $manualDeductions,
                    'late' => $lateDeduction,
                    'absent' => $absentDeduction,
                    'additional' => 0,
                ];

                $totalAllowances = array_sum($allowancesBreakdown);
                $totalDeductions = $manualDeductions + $lateDeduction + $absentDeduction;
                $grossSalary = round((float) $salary->basic_salary + $totalAllowances, 2);
                $netSalary = round($grossSalary - (float) $salary->income_tax - (float) $salary->social_insurance - $totalDeductions, 2);

                $payslip = Payslip::query()->updateOrCreate(
                    ['payslip_number' => sprintf('PS-%s-%03d', $periodStart->format('Ym'), $user->id)],
                    [
                        'payroll_run_id' => $run->id,
                        'user_id' => $user->id,
                        'employee_salary_id' => $salary->id,
                        'basic_salary' => $salary->basic_salary,
                        'total_allowances' => $totalAllowances,
                        'total_deductions' => $totalDeductions,
                        'gross_salary' => $grossSalary,
                        'income_tax' => $salary->income_tax,
                        'social_insurance' => $salary->social_insurance,
                        'net_salary' => $netSalary,
                        'allowances_breakdown' => $allowancesBreakdown,
                        'deductions_breakdown' => $deductionsBreakdown,
                        'working_days' => 22,
                        'absent_days' => $absentDays,
                        'late_days' => $lateDays,
                        'overtime_hours' => $overtimeHours,
                        'overtime_amount' => $overtimeAmount,
                        'late_deduction' => $lateDeduction,
                        'absent_deduction' => $absentDeduction,
                        'status' => $periodStart->equalTo(now()->startOfMonth()->subMonth()) ? 'viewed' : 'sent',
                        'sent_at' => $paymentDate->copy()->setTime(11, 0),
                        'viewed_at' => $periodStart->equalTo(now()->startOfMonth()->subMonth())
                            ? $paymentDate->copy()->setTime(14, 15)
                            : null,
                    ]
                );

                $payslip->forceFill([
                    'created_at' => $paymentDate->copy()->setTime(10, 0),
                    'updated_at' => $paymentDate->copy()->setTime(10, 0),
                ])->saveQuietly();

                $runGross += $grossSalary;
                $runNet += $netSalary;
                $runTax += (float) $salary->income_tax;
                $runInsurance += (float) $salary->social_insurance;

                $this->seedTransactionsForUser($user, $hrUser, $periodStart, $index);
                $this->seedOvertimeForUser($user, $hrUser, $periodStart, $overtimeHours, $overtimeAmount);
            }

            $run->update([
                'total_gross' => round($runGross, 2),
                'total_net' => round($runNet, 2),
                'total_tax' => round($runTax, 2),
                'total_insurance' => round($runInsurance, 2),
                'employee_count' => $users->count(),
            ]);
        }

        $this->command->info('Payroll demo data created successfully!');
        $this->command->info('- Employee Salaries: ' . EmployeeSalary::count());
        $this->command->info('- Payroll Runs: ' . PayrollRun::count());
        $this->command->info('- Payslips: ' . Payslip::count());
    }

    private function seedTransactionsForUser(User $user, ?User $hrUser, Carbon $periodStart, int $index): void
    {
        $definitions = [
            ['type' => 'income', 'category' => 'Bonus', 'amount' => 650 + ($index * 80)],
            ['type' => 'income', 'category' => 'Transportation', 'amount' => 220 + ($index * 25)],
            ['type' => 'deduction', 'category' => 'Loan Deduction', 'amount' => 180 + ($index * 20)],
        ];

        foreach ($definitions as $offset => $definition) {
            $effectiveDate = $periodStart->copy()->addDays(6 + ($offset * 4));

            FinancialTransaction::query()->updateOrCreate(
                [
                    'user_id' => $user->id,
                    'category' => $definition['category'],
                    'effective_date' => $effectiveDate->toDateString(),
                ],
                [
                    'type' => $definition['type'],
                    'name' => $definition['category'],
                    'amount' => $definition['amount'],
                    'notes' => 'Demo payroll transaction',
                    'is_recurring' => false,
                    'is_taxable' => $definition['type'] === 'income',
                    'is_social_insurance' => false,
                    'status' => 'approved',
                    'created_by' => $hrUser?->id ?? $user->id,
                ]
            );
        }
    }

    private function seedOvertimeForUser(User $user, ?User $hrUser, Carbon $periodStart, float $hours, float $amount): void
    {
        OvertimeRecord::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'overtime_date' => $periodStart->copy()->addDays(18)->toDateString(),
            ],
            [
                'hours' => $hours,
                'overtime_type' => 'regular',
                'hourly_rate' => round($amount / max($hours, 1), 2),
                'total_amount' => $amount,
                'reason' => 'Demo overtime entry',
                'status' => 'approved',
                'approved_by' => $hrUser?->id ?? $user->id,
                'approved_at' => $periodStart->copy()->addDays(19)->setTime(10, 0),
                'created_by' => $hrUser?->id ?? $user->id,
            ]
        );
    }
}
