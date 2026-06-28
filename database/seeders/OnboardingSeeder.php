<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\User;
use App\Models\OnboardingTemplate;
use App\Models\OnboardingTemplateItem;
use App\Models\EmployeeOnboarding;
use App\Models\EmployeeOnboardingTask;
use Carbon\Carbon;

class OnboardingSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating onboarding templates and assignments...');
        $faker = \Faker\Factory::create('ar_SA');
        
        $companies = Company::all();
        if ($companies->isEmpty()) return;

        foreach ($companies as $company) {
            // Create Templates
            $template1 = OnboardingTemplate::create([
                'company_id' => $company->id,
                'title' => 'General Employee Onboarding',
                'description' => 'Standard onboarding process for all new hires.',
                'type' => 'onboarding',
            ]);

            $template2 = OnboardingTemplate::create([
                'company_id' => $company->id,
                'title' => 'Engineering Onboarding',
                'description' => 'Specific onboarding for software engineers.',
                'type' => 'onboarding',
            ]);

            // Create Items for Template 1
            $items1 = [
                ['title' => 'Submit ID Document'],
                ['title' => 'Sign Contract'],
                ['title' => 'Setup Workspace'],
                ['title' => 'Company Policy Training'],
            ];

            foreach ($items1 as $index => $item) {
                OnboardingTemplateItem::create([
                    'template_id' => $template1->id,
                    'title' => $item['title'],
                    'description' => $faker->sentence(),
                    'is_required' => true,
                    'order' => $index + 1,
                ]);
            }

            // Create Items for Template 2
            $items2 = [
                ['title' => 'Access to GitHub'],
                ['title' => 'Setup Development Environment'],
                ['title' => 'Review Code Standards'],
            ];

            foreach ($items2 as $index => $item) {
                OnboardingTemplateItem::create([
                    'template_id' => $template2->id,
                    'title' => $item['title'],
                    'description' => $faker->sentence(),
                    'is_required' => true,
                    'order' => $index + 1,
                ]);
            }

            // Assign onboarding to some users
            $users = User::where('company_id', $company->id)->take(5)->get();
            foreach ($users as $user) {
                $onboarding = EmployeeOnboarding::create([
                    'company_id' => $company->id,
                    'employee_id' => $user->id,
                    'template_id' => $template1->id,
                    'type' => 'onboarding',
                    'status' => 'in_progress',
                    'start_date' => Carbon::now()->subDays(rand(1, 10)),
                ]);

                foreach ($template1->items as $item) {
                    $isCompleted = rand(0, 1);
                    EmployeeOnboardingTask::create([
                        'employee_onboarding_id' => $onboarding->id,
                        'template_item_id' => $item->id,
                        'title' => $item->title,
                        'description' => $item->description,
                        'is_required' => $item->is_required,
                        'is_completed' => (bool)$isCompleted,
                        'completed_at' => $isCompleted ? Carbon::now()->subDays(rand(1, 3)) : null,
                        'order' => $item->order,
                    ]);
                }
            }
        }
    }
}
