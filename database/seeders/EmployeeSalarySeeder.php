<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\EmployeeSalary;

class EmployeeSalarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::whereDoesntHave('employeeSalary')->get();
        
        foreach ($users as $user) {
            // راتب أساسي عشوائي بين 5000 و 20000
            $basicSalary = rand(5000, 20000);
            $allowances = $basicSalary * 0.3; // 30% بدلات
            $grossSalary = $basicSalary + $allowances;
            
            // حساب الضرائب والتأمينات (مصر كمثال)
            $socialInsurance = min($basicSalary, 10900) * 0.14; // 14% تأمينات
            $annualTaxable = $grossSalary * 12;
            
            // حساب الضريبة التصاعدية
            $incomeTax = 0;
            if ($annualTaxable > 15000) {
                if ($annualTaxable <= 30000) {
                    $incomeTax = ($annualTaxable - 15000) * 0.025;
                } elseif ($annualTaxable <= 45000) {
                    $incomeTax = 15000 * 0.025 + ($annualTaxable - 30000) * 0.10;
                } elseif ($annualTaxable <= 60000) {
                    $incomeTax = 15000 * 0.025 + 15000 * 0.10 + ($annualTaxable - 45000) * 0.15;
                } elseif ($annualTaxable <= 200000) {
                    $incomeTax = 15000 * 0.025 + 15000 * 0.10 + 15000 * 0.15 + ($annualTaxable - 60000) * 0.20;
                } elseif ($annualTaxable <= 400000) {
                    $incomeTax = 15000 * 0.025 + 15000 * 0.10 + 15000 * 0.15 + 140000 * 0.20 + ($annualTaxable - 200000) * 0.225;
                } else {
                    $incomeTax = 15000 * 0.025 + 15000 * 0.10 + 15000 * 0.15 + 140000 * 0.20 + 200000 * 0.225 + ($annualTaxable - 400000) * 0.25;
                }
            }
            $monthlyTax = $incomeTax / 12;
            
            $deductions = 0; // خصومات أخرى
            $netSalary = $grossSalary - $monthlyTax - $socialInsurance - $deductions;
            
            EmployeeSalary::create([
                'user_id' => $user->id,
                'basic_salary' => $basicSalary,
                'gross_salary' => $grossSalary,
                'net_salary' => $netSalary,
                'total_allowances' => $allowances,
                'total_deductions' => $deductions,
                'income_tax' => $monthlyTax,
                'social_insurance' => $socialInsurance,
                'currency' => 'EGP',
                'payment_method' => 'bank_transfer',
                'effective_date' => now()->startOfMonth(),
                'is_active' => true,
            ]);
        }
        
        $this->command->info('Employee salaries created successfully!');
    }
}
