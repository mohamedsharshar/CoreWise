<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\User;
use App\Models\Asset;
use App\Models\AssetAssignment;
use Carbon\Carbon;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating assets and assignments...');
        $faker = \Faker\Factory::create('ar_SA');
        
        $companies = Company::all();
        if ($companies->isEmpty()) return;

        foreach ($companies as $company) {
            $users = User::where('company_id', $company->id)->get();
            if ($users->isEmpty()) continue;

            $assetTypes = ['laptop', 'monitor', 'phone', 'furniture', 'vehicle'];
            $adminId = User::where('company_id', $company->id)->whereHas('roles', fn($q) => $q->where('name', 'admin'))->first()->id ?? 1;

            $assets = [];

            // Create 30 assets for the company
            for ($i = 1; $i <= 30; $i++) {
                $assets[] = Asset::create([
                    'company_id' => $company->id,
                    'name' => ['en' => 'Asset ' . $faker->word, 'ar' => 'أصل ' . $faker->word],
                    'asset_type' => $faker->randomElement(['laptop', 'phone', 'monitor', 'furniture', 'vehicle', 'other']),
                    'serial_number' => strtoupper($faker->bothify('???-####-???')),
                    'status' => $faker->randomElement(['available', 'assigned', 'maintenance', 'retired', 'lost']),
                    'purchase_date' => $faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
                    'notes' => ['en' => 'Notes ' . $faker->sentence, 'ar' => 'ملاحظات ' . $faker->sentence],
                    'created_by' => $adminId,
                ]);
            }

            // Assign some assets to users
            $assignedCount = 0;
            foreach ($users as $user) {
                if ($assignedCount >= 20) break; // Don't assign all

                $asset = $assets[$assignedCount];
                
                AssetAssignment::create([
                    'asset_id' => $asset->id,
                    'user_id' => $user->id,
                    'assigned_at' => Carbon::now()->subDays(rand(1, 100)),
                    'assigned_by' => User::where('company_id', $company->id)->whereHas('roles', fn($q) => $q->where('name', 'admin'))->first()->id ?? 1,
                    'notes' => 'Initial assignment',
                ]);

                $asset->update(['status' => 'assigned']);
                $assignedCount++;
            }
        }
    }
}
