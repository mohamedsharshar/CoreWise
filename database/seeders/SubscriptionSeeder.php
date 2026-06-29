<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Plan;
use App\Models\Feature;

class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Features
        $features = [
            ['name' => 'Employee Management', 'slug' => 'employee-management'],
            ['name' => 'Attendance Tracking', 'slug' => 'attendance'],
            ['name' => 'Leave Management', 'slug' => 'leaves'],
            ['name' => 'Payroll Processing', 'slug' => 'payroll'],
            ['name' => 'Performance Reviews', 'slug' => 'performance'],
            ['name' => 'ATS (Recruitment)', 'slug' => 'ats'],
            ['name' => 'Asset Tracking', 'slug' => 'assets'],
        ];

        foreach ($features as $feature) {
            Feature::firstOrCreate(['slug' => $feature['slug']], $feature);
        }

        // Create Plans
        $essential = Plan::updateOrCreate(['slug' => 'essential'], [
            'name' => 'Essential',
            'price_monthly' => json_encode(['EGP' => 50, 'SAR' => 15, 'AED' => 15, 'USD' => 2]),
            'price_yearly' => json_encode(['EGP' => 500, 'SAR' => 150, 'AED' => 150, 'USD' => 20]),
            'description' => 'Core HR features for small teams.',
        ]);
        
        $growth = Plan::updateOrCreate(['slug' => 'growth'], [
            'name' => 'Growth',
            'price_monthly' => json_encode(['EGP' => 100, 'SAR' => 30, 'AED' => 30, 'USD' => 4]),
            'price_yearly' => json_encode(['EGP' => 1000, 'SAR' => 300, 'AED' => 300, 'USD' => 40]),
            'description' => 'Advanced features including Payroll and Performance.',
        ]);
        
        $premium = Plan::updateOrCreate(['slug' => 'premium'], [
            'name' => 'Premium',
            'price_monthly' => json_encode(['EGP' => 150, 'SAR' => 45, 'AED' => 45, 'USD' => 6]),
            'price_yearly' => json_encode(['EGP' => 1500, 'SAR' => 450, 'AED' => 450, 'USD' => 60]),
            'description' => 'All features including ATS and Assets.',
        ]);

        // Attach Features
        $essentialFeatures = Feature::whereIn('slug', ['employee-management', 'attendance', 'leaves'])->pluck('id');
        $essential->features()->sync($essentialFeatures);

        $growthFeatures = Feature::whereIn('slug', ['employee-management', 'attendance', 'leaves', 'payroll', 'performance'])->pluck('id');
        $growth->features()->sync($growthFeatures);

        $premiumFeatures = Feature::pluck('id');
        $premium->features()->sync($premiumFeatures);
    }
}
