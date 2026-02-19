<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\FinancialTransaction;
use App\Models\OvertimeRecord;
use Carbon\Carbon;

class PayrollDemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::limit(3)->get();
        $hrUser = User::role('hr')->first() ?? User::first();
        
        // إضافة معاملات مالية
        $transactionTypes = [
            ['type' => 'income', 'category' => 'Bonus', 'amount' => 1000],
            ['type' => 'income', 'category' => 'Commission', 'amount' => 500],
            ['type' => 'deduction', 'category' => 'Loan Deduction', 'amount' => 300],
            ['type' => 'income', 'category' => 'Transportation Allowance', 'amount' => 200],
        ];
        
        foreach ($users as $user) {
            foreach ($transactionTypes as $index => $transaction) {
                FinancialTransaction::create([
                    'user_id' => $user->id,
                    'type' => $transaction['type'],
                    'category' => $transaction['category'],
                    'name' => $transaction['category'],
                    'amount' => $transaction['amount'],
                    'notes' => 'Demo transaction for ' . $user->name,
                    'effective_date' => Carbon::now()->subDays($index),
                    'is_recurring' => false,
                    'is_taxable' => $transaction['type'] === 'income',
                    'is_social_insurance' => false,
                    'status' => 'approved',
                    'created_by' => $hrUser->id,
                ]);
            }
        }
        
        // إضافة سجلات وقت إضافي
        foreach ($users as $user) {
            for ($i = 0; $i < 3; $i++) {
                $hours = rand(2, 8);
                $hourlyRate = 50;
                
                OvertimeRecord::create([
                    'user_id' => $user->id,
                    'overtime_date' => Carbon::now()->subDays($i * 3),
                    'hours' => $hours,
                    'overtime_type' => ['regular', 'weekend', 'holiday'][rand(0, 2)],
                    'hourly_rate' => $hourlyRate,
                    'total_amount' => $hours * $hourlyRate,
                    'reason' => 'Overtime work on project',
                    'status' => 'approved',
                    'approved_by' => $hrUser->id,
                    'approved_at' => now(),
                    'created_by' => $hrUser->id,
                ]);
            }
        }
        
        $this->command->info('Payroll demo data created successfully!');
        $this->command->info('- Financial Transactions: ' . FinancialTransaction::count());
        $this->command->info('- Overtime Records: ' . OvertimeRecord::count());
    }
}
