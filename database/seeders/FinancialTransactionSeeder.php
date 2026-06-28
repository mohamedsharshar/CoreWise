<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\FinancialTransaction;
use App\Models\OvertimeRecord;
use Carbon\Carbon;

class FinancialTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating financial transactions and overtime records...');
        $faker = \Faker\Factory::create('ar_SA');
        
        $users = User::role('employee')->get();
        if ($users->isEmpty()) return;

        $admin = User::role('admin')->first();
        $adminId = $admin ? $admin->id : 1;

        foreach ($users as $user) {
            // Financial Transactions
            for ($i = 0; $i < rand(2, 5); $i++) {
                $type = $faker->randomElement(['bonus', 'penalty', 'allowance', 'deduction']);
                $category = $type === 'bonus' ? 'performance' : ($type === 'penalty' ? 'late' : 'other');

                FinancialTransaction::create([
                    'user_id' => $user->id,
                    'type' => $type,
                    'category' => $category,
                    'name' => 'معاملة ' . $type,
                    'amount' => $faker->randomFloat(2, 100, 2000),
                    'calculation_type' => 'inside_payroll',
                    'is_taxable' => true,
                    'is_social_insurance' => true,
                    'is_recurring' => false,
                    'status' => $faker->randomElement(['pending', 'approved', 'processed']),
                    'effective_date' => Carbon::now()->subDays(rand(1, 90)),
                    'notes' => $faker->sentence(),
                    'source' => 'manual',
                    'created_by' => $adminId,
                    'approved_by' => $adminId,
                    'approved_at' => Carbon::now()->subDays(rand(1, 10)),
                ]);
            }

            // Overtime Records
            for ($i = 0; $i < rand(2, 5); $i++) {
                $hours = $faker->randomFloat(1, 1, 5);
                $hourlyRate = $faker->randomFloat(2, 20, 100);
                $rateMultiplier = $faker->randomElement([1.5, 2.0]);
                
                OvertimeRecord::create([
                    'user_id' => $user->id,
                    'overtime_date' => Carbon::now()->subDays(rand(1, 60)),
                    'hours' => $hours,
                    'overtime_type' => 'regular',
                    'rate_multiplier' => $rateMultiplier,
                    'hourly_rate' => $hourlyRate,
                    'total_amount' => $hours * $hourlyRate * $rateMultiplier,
                    'status' => $faker->randomElement(['pending', 'approved', 'processed']),
                    'reason' => $faker->sentence(),
                    'created_by' => $adminId,
                    'approved_by' => $adminId,
                    'approved_at' => Carbon::now()->subDays(rand(1, 10)),
                ]);
            }
        }
    }
}
