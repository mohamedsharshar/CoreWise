<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\User;
use App\Models\DisciplinaryAction;
use App\Models\HrLetter;
use Carbon\Carbon;

class DisciplinaryAndLetterSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating disciplinary actions and HR letters...');
        $faker = \Faker\Factory::create('ar_SA');
        
        $companies = Company::all();
        if ($companies->isEmpty()) return;

        foreach ($companies as $company) {
            $users = User::where('company_id', $company->id)->role('employee')->get();
            $admin = User::where('company_id', $company->id)->role('admin')->first();
            $adminId = $admin ? $admin->id : 1;

            if ($users->isEmpty()) continue;

            foreach ($users as $user) {
                // Ensure every 3rd user gets a disciplinary action
                if (rand(1, 3) == 1) {
                    DisciplinaryAction::create([
                        'company_id' => $company->id,
                        'employee_id' => $user->id,
                        'action_by' => $adminId,
                        'violation_type' => $faker->randomElement(['late_attendance', 'unauthorized_absence', 'misconduct', 'poor_performance']),
                        'action_type' => $faker->randomElement(['verbal_warning', 'written_warning', 'final_warning', 'suspension']),
                        'description' => $faker->realText(200),
                        'status' => $faker->randomElement(['draft', 'active', 'appealed', 'resolved']),
                    ]);
                }

                // Give everyone at least one HR letter for testing
                HrLetter::create([
                    'company_id' => $company->id,
                    'employee_id' => $user->id,
                    'issued_by' => $adminId,
                    'letter_type' => $faker->randomElement(['introduction', 'salary', 'experience']),
                    'content' => $faker->realText(300),
                    'status' => $faker->randomElement(['draft', 'issued']),
                ]);
            }
        }
    }
}
