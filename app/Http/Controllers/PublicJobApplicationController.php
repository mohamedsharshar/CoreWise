<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Company;
use App\Services\AiResumeAnalyzer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PublicJobApplicationController extends Controller
{
    protected $aiAnalyzer;

    public function __construct(AiResumeAnalyzer $aiAnalyzer)
    {
        $this->aiAnalyzer = $aiAnalyzer;
    }

    /**
     * عرض صفحة التقديم
     */
    public function showApplicationForm($companySlug = null)
    {
        $company = null;
        
        if ($companySlug) {
            $company = Company::where('slug', $companySlug)->firstOrFail();
        }
        
        // يمكن إضافة قائمة الوظائف المتاحة
        $availablePositions = [
            'مطور برمجيات',
            'مصمم جرافيك',
            'مدير مشروع',
            'محاسب',
            'موظف مبيعات',
            'موظف خدمة عملاء',
            'مهندس',
            'أخرى'
        ];
        
        return view('public.apply', compact('company', 'availablePositions'));
    }

    /**
     * استقبال طلب التقديم
     */
    public function submitApplication(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:50',
                'position' => 'required|string|max:255',
                'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',
                'cover_letter' => 'nullable|string',
                'company_id' => 'required|exists:companies,id',
            ]);

            // رفع السيرة الذاتية
            $resumePath = $request->file('resume')->store('resumes', 'public');

            // إنشاء المتقدم بحالة مؤقتة
            $applicant = Applicant::create([
                'company_id' => $validated['company_id'],
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'position' => $validated['position'],
                'resume_path' => $resumePath,
                'cover_letter' => $validated['cover_letter'] ?? null,
                'status' => 'new',
                'source' => 'website',
                'applied_at' => now(),
            ]);

            // تحليل السيرة الذاتية بالـ AI
            $analysis = $this->aiAnalyzer->analyzeResume($resumePath, $validated['position']);
            
            // تحديث المتقدم بنتائج التحليل
            $recommendedStatus = $this->aiAnalyzer->calculateRanking($analysis);
            
            $applicant->update([
                'ai_score' => $analysis['score'] ?? 0,
                'match_percentage' => $analysis['match_percentage'] ?? 0,
                'ai_analysis' => $analysis,
                'skills' => $analysis['skills'] ?? [],
                'experience_years' => $analysis['experience_years'] ?? 0,
                'education' => $analysis['education'] ?? '',
                'ranking_score' => ($analysis['score'] ?? 0) * 0.6 + ($analysis['match_percentage'] ?? 0) * 0.4,
                'status' => $recommendedStatus,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم استلام طلبك بنجاح! سيتم التواصل معك قريباً.',
                'applicant_id' => $applicant->id,
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'يرجى التحقق من البيانات المدخلة',
                'errors' => $e->errors(),
            ], 422);
            
        } catch (\Exception $e) {
            Log::error('Application Submission Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في معالجة طلبك. يرجى المحاولة مرة أخرى.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * صفحة شكر بعد التقديم
     */
    public function thankYou()
    {
        return view('public.thank-you');
    }
}
