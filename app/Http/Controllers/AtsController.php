<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\N8n\N8nJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class AtsController extends Controller
{
    /**
     * Display ATS dashboard for HR
     */
    public function index()
    {
        $companyId = auth()->user()->company_id;
        
        // ترتيب المتقدمين حسب الـ ranking score
        $applicants = Applicant::where('company_id', $companyId)
            ->orderBy('ranking_score', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        $stats = [
            'total' => Applicant::where('company_id', $companyId)->count(),
            'new' => Applicant::where('company_id', $companyId)->where('status', 'new')->count(),
            'reviewing' => Applicant::where('company_id', $companyId)->where('status', 'reviewing')->count(),
            'shortlisted' => Applicant::where('company_id', $companyId)->where('status', 'shortlisted')->count(),
            'rejected' => Applicant::where('company_id', $companyId)->where('status', 'rejected')->count(),
            'avg_score' => Applicant::where('company_id', $companyId)->avg('ai_score') ?? 0,
        ];
        
        // جلب الوظائف المتاحة
        $jobs = N8nJob::orderBy('created_at', 'desc')->get();
        
        return view('hr.ats.index', compact('applicants', 'stats', 'jobs'));
    }

    /**
     * Handle webhook from automation
     */
    public function webhookApply(Request $request)
    {
        try {
            Log::info('ATS Webhook received', $request->all());

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'nullable|string|max:50',
                'position' => 'required|string|max:255',
                'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'cover_letter' => 'nullable|string',
                'company_id' => 'required|exists:companies,id',
            ]);

            // Handle resume upload
            $resumePath = null;
            if ($request->hasFile('resume')) {
                $resumePath = $request->file('resume')->store('resumes', 'public');
            }

            $applicant = Applicant::create([
                'company_id' => $validated['company_id'],
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'position' => $validated['position'],
                'resume_path' => $resumePath,
                'cover_letter' => $validated['cover_letter'] ?? null,
                'status' => 'new',
                'source' => 'automation',
                'applied_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم استلام الطلب بنجاح',
                'applicant_id' => $applicant->id,
            ], 201);

        } catch (\Exception $e) {
            Log::error('ATS Webhook error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في معالجة الطلب',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update applicant status
     */
    public function updateStatus(Request $request, $id)
    {
        $applicant = Applicant::where('company_id', auth()->user()->company_id)
            ->findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:new,reviewing,shortlisted,interview,rejected,hired',
            'notes' => 'nullable|string',
        ]);

        $applicant->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $applicant->notes,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الحالة بنجاح',
        ]);
    }

    /**
     * Show applicant details
     */
    public function show($id)
    {
        $applicant = Applicant::where('company_id', auth()->user()->company_id)
            ->with('reviewer')
            ->findOrFail($id);

        return view('hr.ats.show', compact('applicant'));
    }

    /**
     * Download applicant resume
     */
    public function downloadResume($id)
    {
        $applicant = Applicant::where('company_id', auth()->user()->company_id)
            ->findOrFail($id);

        if (!$applicant->resume_path || !Storage::disk('public')->exists($applicant->resume_path)) {
            abort(404, 'السيرة الذاتية غير موجودة');
        }

        return Storage::disk('public')->download($applicant->resume_path);
    }

    /**
     * Delete applicant
     */
    public function destroy($id)
    {
        $applicant = Applicant::where('company_id', auth()->user()->company_id)
            ->findOrFail($id);

        // Delete resume file if exists
        if ($applicant->resume_path && Storage::disk('public')->exists($applicant->resume_path)) {
            Storage::disk('public')->delete($applicant->resume_path);
        }

        $applicant->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المتقدم بنجاح',
        ]);
    }

    /**
     * Analyze applicant resume with n8n
     */
    public function analyzeResume(Request $request, $id)
    {
        $applicant = Applicant::where('company_id', auth()->user()->company_id)
            ->findOrFail($id);

        try {
            // Send to n8n for analysis
            $webhookUrl = 'https://1b78-156-198-100-143.ngrok-free.app/webhook/ats/apply';
            
            $response = Http::post($webhookUrl, [
                'applicant_id' => $applicant->id,
                'name' => $applicant->name,
                'email' => $applicant->email,
                'phone' => $applicant->phone,
                'position' => $applicant->position,
                'company_id' => $applicant->company_id,
                'resume_path' => $applicant->resume_path,
            ]);

            if ($response->successful()) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم إرسال السيرة الذاتية للتحليل بنجاح',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'فشل الاتصال بخدمة التحليل',
            ], 500);

        } catch (\Exception $e) {
            Log::error('Resume analysis error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في التحليل',
            ], 500);
        }
    }

    /**
     * Update applicant AI scores from n8n
     */
    public function updateScores(Request $request)
    {
        try {
            $validated = $request->validate([
                'applicant_id' => 'required|exists:applicants,id',
                'ai_score' => 'required|numeric|min:0|max:100',
                'match_percentage' => 'required|numeric|min:0|max:100',
                'ai_analysis' => 'nullable|array',
                'skills' => 'nullable|array',
                'experience_years' => 'nullable|integer',
                'education' => 'nullable|string',
            ]);

            $applicant = Applicant::findOrFail($validated['applicant_id']);
            
            $applicant->update([
                'ai_score' => $validated['ai_score'],
                'match_percentage' => $validated['match_percentage'],
                'ai_analysis' => $validated['ai_analysis'] ?? null,
                'skills' => $validated['skills'] ?? null,
                'experience_years' => $validated['experience_years'] ?? null,
                'education' => $validated['education'] ?? null,
                'ranking_score' => ($validated['ai_score'] * 0.6) + ($validated['match_percentage'] * 0.4),
                'status' => 'reviewing',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث النتائج بنجاح',
                'applicant' => $applicant,
            ]);

        } catch (\Exception $e) {
            Log::error('Update scores error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في تحديث النتائج',
            ], 500);
        }
    }

    /**
     * Upload resume for applicant
     */
    public function uploadResume(Request $request, $id)
    {
        $applicant = Applicant::where('company_id', auth()->user()->company_id)
            ->findOrFail($id);

        $request->validate([
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        try {
            // Delete old resume if exists
            if ($applicant->resume_path && Storage::disk('public')->exists($applicant->resume_path)) {
                Storage::disk('public')->delete($applicant->resume_path);
            }

            // Upload new resume
            $path = $request->file('resume')->store('resumes', 'public');
            
            $applicant->update([
                'resume_path' => $path,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم رفع السيرة الذاتية بنجاح',
                'resume_path' => $path,
            ]);

        } catch (\Exception $e) {
            Log::error('Resume upload error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في رفع الملف',
            ], 500);
        }
    }
}
