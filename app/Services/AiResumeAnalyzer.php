<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiResumeAnalyzer
{
    protected $webhookUrl;

    public function __construct()
    {
        $this->webhookUrl = 'https://u4371-156-198-100-143.ngrok-free.app/webhook-test/ats/apply';
    }

    /**
     * تحليل السيرة الذاتية باستخدام AI Model
     */
    public function analyzeResume($resumePath, $jobPosition)
    {
        try {
            // إرسال السيرة الذاتية للـ AI Model للتحليل
            $response = Http::timeout(30)
                ->attach('resume', file_get_contents(storage_path('app/public/' . $resumePath)), basename($resumePath))
                ->post($this->webhookUrl, [
                    'job_position' => $jobPosition,
                    'action' => 'analyze'
                ]);

            if ($response->successful()) {
                $data = $response->json();
                
                return [
                    'success' => true,
                    'score' => $data['score'] ?? 0,
                    'skills' => $data['skills'] ?? [],
                    'experience_years' => $data['experience_years'] ?? 0,
                    'education' => $data['education'] ?? '',
                    'match_percentage' => $data['match_percentage'] ?? 0,
                    'strengths' => $data['strengths'] ?? [],
                    'weaknesses' => $data['weaknesses'] ?? [],
                    'recommendation' => $data['recommendation'] ?? 'reviewing',
                ];
            }

            return $this->getFallbackAnalysis();

        } catch (\Exception $e) {
            Log::error('AI Resume Analysis Error: ' . $e->getMessage());
            return $this->getFallbackAnalysis();
        }
    }

    /**
     * تحليل احتياطي في حالة فشل الـ AI
     */
    protected function getFallbackAnalysis()
    {
        return [
            'success' => false,
            'score' => 50,
            'skills' => [],
            'experience_years' => 0,
            'education' => '',
            'match_percentage' => 50,
            'strengths' => [],
            'weaknesses' => [],
            'recommendation' => 'reviewing',
        ];
    }

    /**
     * حساب الترتيب بناءً على التحليل
     */
    public function calculateRanking($analysis)
    {
        $score = $analysis['score'] ?? 0;
        $matchPercentage = $analysis['match_percentage'] ?? 0;
        
        // حساب الترتيب النهائي
        $finalScore = ($score * 0.6) + ($matchPercentage * 0.4);
        
        // تحديد التوصية
        if ($finalScore >= 80) {
            return 'shortlisted';
        } elseif ($finalScore >= 60) {
            return 'reviewing';
        } else {
            return 'new';
        }
    }
}
