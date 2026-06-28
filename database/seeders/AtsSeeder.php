<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\N8nJob;
use App\Models\N8nCandidate;
use App\Models\N8nApplication;
use App\Models\N8nAtsEvaluation;
use Carbon\Carbon;

class AtsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating ATS dummy data (n8n integration simulation)...');
        $faker = \Faker\Factory::create('ar_SA');
        
        $jobs = N8nJob::all();
        if ($jobs->isEmpty()) {
            $this->command->warn('No jobs found. Run N8nJobSeeder first.');
            return;
        }

        foreach ($jobs as $job) {
            // Create 3-5 candidates per job
            $numCandidates = rand(3, 5);
            
            for ($i = 0; $i < $numCandidates; $i++) {
                $candidate = N8nCandidate::create([
                    'full_name' => $faker->name,
                    'phone' => $faker->unique()->phoneNumber,
                    'created_at' => Carbon::now()->subDays(rand(1, 30)),
                ]);

                $overallScore = rand(40, 95);
                $recommendation = $overallScore > 75 ? 'hire' : ($overallScore > 60 ? 'interview' : 'reject');

                $application = N8nApplication::create([
                    'candidate_id' => $candidate->id,
                    'job_id' => $job->id,
                    'resume_text' => $faker->realText(500),
                    'ats_status' => $recommendation === 'hire' ? 'shortlisted' : 'pending',
                    'ats_score' => $overallScore,
                    'overall_score' => $overallScore,
                    'recommendation' => $recommendation,
                    'status' => $faker->randomElement(['pending', 'reviewed', 'interviewed', 'rejected']),
                    'created_at' => $candidate->created_at->copy()->addMinutes(rand(10, 120)),
                ]);

                N8nAtsEvaluation::create([
                    'application_id' => $application->id,
                    'candidate_id' => $candidate->id,
                    'job_id' => $job->id,
                    'model' => 'gpt-4o',
                    'overall_score' => $overallScore,
                    'skills_score' => rand(50, 100),
                    'experience_score' => rand(50, 100),
                    'education_score' => rand(50, 100),
                    'language_score' => rand(50, 100),
                    'recommendation' => $recommendation,
                    'strengths' => implode("\n", $faker->sentences(3)),
                    'gaps' => implode("\n", $faker->sentences(2)),
                    'suggested_questions' => implode("\n", $faker->sentences(3)),
                    'summary' => $faker->paragraph,
                    'raw_json' => json_encode(['processed_by' => 'n8n_dummy', 'confidence' => 0.95]),
                    'created_at' => $application->created_at->copy()->addMinutes(rand(1, 5)),
                ]);
            }
        }
    }
}
