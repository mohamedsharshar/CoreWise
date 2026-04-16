<?php

namespace Database\Seeders;

use App\Models\Applicant;
use App\Models\Company;
use Illuminate\Database\Seeder;

class ApplicantSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();

        if (!$company) {
            $this->command->warn('No company found. Please create a company first.');
            return;
        }

        // Create HR user for ATS testing
        $hrUser = \App\Models\User::firstOrCreate(
            ['email' => 'hr@test.com'],
            [
                'name' => 'HR Manager (ATS)',
                'username' => 'hr_ats',
                'password' => bcrypt('password'),
                'company_id' => $company->id,
                'role' => 'hr',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Created HR user (ATS): hr@test.com / password');

        $applicants = [
            [
                'name' => 'أحمد محمد علي',
                'email' => 'ahmed.mohamed@example.com',
                'phone' => '01012345678',
                'position' => 'Business Analyst',
                'status' => 'new',
                'ai_score' => 0,
                'match_percentage' => 0,
                'resume_path' => 'resumes/sample_cv_1.pdf',
            ],
            [
                'name' => 'فاطمة حسن',
                'email' => 'fatma.hassan@example.com',
                'phone' => '01123456789',
                'position' => 'Software Engineer',
                'status' => 'new',
                'ai_score' => 0,
                'match_percentage' => 0,
                'resume_path' => 'resumes/sample_cv_2.pdf',
            ],
            [
                'name' => 'محمود عبدالله',
                'email' => 'mahmoud.abdullah@example.com',
                'phone' => '01234567890',
                'position' => 'Marketing Manager',
                'status' => 'new',
                'ai_score' => 0,
                'match_percentage' => 0,
                'resume_path' => 'resumes/sample_cv_3.pdf',
            ],
        ];

        foreach ($applicants as $applicant) {
            Applicant::updateOrCreate(
                [
                    'company_id' => $company->id,
                    'email' => $applicant['email'],
                    'position' => $applicant['position'],
                ],
                [
                    'name' => $applicant['name'],
                    'phone' => $applicant['phone'],
                    'status' => $applicant['status'],
                    'ai_score' => $applicant['ai_score'],
                    'match_percentage' => $applicant['match_percentage'],
                    'resume_path' => $applicant['resume_path'],
                    'applied_at' => now()->subDays(rand(1, 10)),
                    'source' => 'automation',
                ]
            );
        }

        $this->command->info('Created ' . count($applicants) . ' test applicants.');
    }
}
