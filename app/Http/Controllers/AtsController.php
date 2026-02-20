<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\N8nJob;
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

        // If request wants JSON, return JSON
        if (request()->wantsJson() || request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'id' => $applicant->id,
                'name' => $applicant->name,
                'email' => $applicant->email,
                'phone' => $applicant->phone,
                'position' => $applicant->position,
                'status' => $applicant->status,
                'ai_score' => $applicant->ai_score,
                'match_percentage' => $applicant->match_percentage,
                'ai_analysis' => $applicant->ai_analysis,
            ]);
        }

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

        if (!$applicant->resume_path) {
            return response()->json([
                'success' => false,
                'message' => 'لا توجد سيرة ذاتية لهذا المتقدم',
            ], 400);
        }

        try {
            // Get resume file path
            $resumePath = storage_path('app/public/' . $applicant->resume_path);
            
            if (!file_exists($resumePath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'ملف السيرة الذاتية غير موجود',
                ], 404);
            }
            
            // Send to n8n for analysis
            $webhookUrl = config('n8n.webhook_url');
            
            Log::info('Sending to n8n webhook', [
                'url' => $webhookUrl,
                'applicant_id' => $applicant->id,
                'applicant_email' => $applicant->email,
                'resume_path' => $resumePath
            ]);
            
            // Update status to reviewing before sending
            $applicant->update(['status' => 'reviewing']);
            
            // Prepare multipart form data matching n8n workflow expectations
            $response = Http::timeout(config('n8n.timeout', 60))
                ->attach('resume', file_get_contents($resumePath), basename($resumePath))
                ->post($webhookUrl, [
                    'job_id' => 1, // Default job ID - يمكنك تغييره حسب الوظيفة
                    'full_name' => $applicant->name,
                    'phone' => $applicant->phone ?? $applicant->email, // Use email as fallback if phone is null
                    'email' => $applicant->email, // Add email for better tracking
                ]);

            Log::info('n8n response', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            if ($response->successful()) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم تحليل السيرة الذاتية بنجاح! جاري تحديث النتائج...',
                    'reload' => true, // Signal to reload the page
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'فشل الاتصال بخدمة التحليل. تأكد من أن n8n يعمل.',
            ], 500);

        } catch (\Exception $e) {
            Log::error('Resume analysis error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في التحليل. يرجى المحاولة مرة أخرى.',
            ], 500);
        }
    }

    /**
     * Update applicant AI scores from n8n
     */
    public function updateScores(Request $request)
    {
        try {
            Log::info('Received n8n response', $request->all());
            
            $validated = $request->validate([
                'phone' => 'nullable|string',
                'email' => 'nullable|email',
                'ats_score' => 'required|numeric|min:0|max:100',
                'recommendation' => 'required|string',
                'summary' => 'nullable|string',
            ]);

            // Find applicant in hr_genie by email first, then phone
            $applicant = null;
            
            if (!empty($validated['email'])) {
                $applicant = Applicant::where('email', $validated['email'])->first();
            }
            
            if (!$applicant && !empty($validated['phone'])) {
                $applicant = Applicant::where('phone', $validated['phone'])->first();
            }
            
            if (!$applicant) {
                Log::error('Applicant not found', [
                    'email' => $validated['email'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'المتقدم غير موجود في hr_genie',
                ], 404);
            }
            
            // Map recommendation to match_percentage
            $matchPercentage = match($validated['recommendation']) {
                'strong_yes' => 95,
                'yes' => 80,
                'maybe' => 60,
                'no' => 30,
                default => 50,
            };
            
            // Update applicant in hr_genie
            $applicant->update([
                'ai_score' => $validated['ats_score'],
                'match_percentage' => $matchPercentage,
                'ai_analysis' => [
                    'recommendation' => $validated['recommendation'],
                    'summary' => $validated['summary'] ?? '',
                ],
                'ranking_score' => ($validated['ats_score'] * 0.6) + ($matchPercentage * 0.4),
                'status' => 'reviewing',
            ]);

            Log::info('Applicant updated successfully', [
                'applicant_id' => $applicant->id,
                'email' => $applicant->email,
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

    /**
     * Get jobs list
     */
    public function jobsList()
    {
        $jobs = N8nJob::orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'jobs' => $jobs,
        ]);
    }

    /**
     * Create new job
     */
    public function createJob(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
        ]);

        try {
            $job = N8nJob::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'تم إضافة الوظيفة بنجاح',
                'job' => $job,
            ]);
        } catch (\Exception $e) {
            Log::error('Create job error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في إضافة الوظيفة',
            ], 500);
        }
    }

    /**
     * Update job
     */
    public function updateJob(Request $request, $jobId)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
        ]);

        try {
            $job = N8nJob::findOrFail($jobId);
            $job->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الوظيفة بنجاح',
                'job' => $job,
            ]);
        } catch (\Exception $e) {
            Log::error('Update job error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في تحديث الوظيفة',
            ], 500);
        }
    }

    /**
     * Delete job
     */
    public function deleteJob($jobId)
    {
        try {
            $job = N8nJob::findOrFail($jobId);
            $job->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف الوظيفة بنجاح',
            ]);
        } catch (\Exception $e) {
            Log::error('Delete job error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في حذف الوظيفة',
            ], 500);
        }
    }

    /**
     * Schedule interview for candidate
     */
    public function scheduleInterview(Request $request, $id)
    {
        $applicant = Applicant::where('company_id', auth()->user()->company_id)
            ->findOrFail($id);

        $validated = $request->validate([
            'interview_datetime' => 'required|date',
        ]);

        try {
            $applicant->update([
                'status' => 'interview',
                'reviewed_at' => $validated['interview_datetime'],
                'reviewed_by' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم جدولة المقابلة بنجاح',
            ]);
        } catch (\Exception $e) {
            Log::error('Schedule interview error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في جدولة المقابلة',
            ], 500);
        }
    }

}
