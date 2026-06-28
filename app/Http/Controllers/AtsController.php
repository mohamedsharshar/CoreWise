<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Document;
use App\Models\EmployeeOnboarding;
use App\Models\N8nJob;
use App\Models\OnboardingTemplate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
            'interviews_today' => Applicant::where('company_id', $companyId)->where('status', 'interview')->count(),
            'avg_score' => round(Applicant::where('company_id', $companyId)->avg('ai_score') ?? 0),
        ];

        // جلب الوظائف المتاحة
        $jobs = N8nJob::orderBy('created_at', 'desc')->get();

        // جلب ملفات الـ CV من مستندات المستخدمين
        $cvDocuments = Document::where('category', 'cv')
            ->whereHas('user', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
            ->with(['user', 'folder:id,name'])
            ->latest()
            ->paginate(20, ['*'], 'cv_page');

        return view('hr.ats.index', compact('applicants', 'stats', 'jobs', 'cvDocuments'));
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
            Log::error('ATS Webhook error: '.$e->getMessage());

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
            'notes' => 'nullable|array',
            'notes.en' => 'nullable|string',
            'notes.ar' => 'nullable|string',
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

        if (! $applicant->resume_path || ! Storage::disk('public')->exists($applicant->resume_path)) {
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

        if (! $applicant->resume_path) {
            return response()->json([
                'success' => false,
                'message' => 'لا توجد سيرة ذاتية لهذا المتقدم',
            ], 400);
        }

        try {
            // Get resume file path
            $resumePath = storage_path('app/public/'.$applicant->resume_path);

            if (! file_exists($resumePath)) {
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
                'resume_path' => $resumePath,
            ]);

            // Update status to reviewing before sending
            $applicant->update(['status' => 'reviewing']);

            $jobId = $this->resolveJobIdForPosition($applicant->position);

            if (! $jobId) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا توجد وظائف متاحة للتحليل. أضف وظيفة أولاً.',
                ], 422);
            }

            // Send request to n8n - fire and forget
            // n8n takes 1-2 minutes to process, so we don't wait for the full response.
            // n8n will call back via updateScores webhook when done.
            try {
                Http::timeout(10)
                    ->connectTimeout(5)
                    ->attach('resume', file_get_contents($resumePath), basename($resumePath))
                    ->post($webhookUrl, [
                        'job_id' => $jobId,
                        'job_position' => $applicant->position,
                        'applicant_id' => $applicant->id,
                        'company_id' => $applicant->company_id,
                        'full_name' => $applicant->name,
                        'phone' => $applicant->phone ?? $applicant->email,
                        'email' => $applicant->email,
                    ]);
            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                // Timeout is expected - n8n is still processing in the background
                Log::info('n8n request timed out (expected - processing in background)', [
                    'applicant_id' => $applicant->id,
                ]);
            }

            // Always return success - n8n processes in background
            return response()->json([
                'success' => true,
                'message' => 'تم إرسال السيرة الذاتية للتحليل بنجاح! جاري المعالجة...',
            ]);
        } catch (\Exception $e) {
            Log::error('Resume analysis error: '.$e->getMessage());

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
                'applicant_id' => 'nullable|integer|exists:applicants,id',
                'company_id' => 'nullable|integer',
                'phone' => 'nullable|string',
                'email' => 'nullable|email',
                'job_id' => 'nullable|integer',
                'job_position' => 'nullable|string|max:255',
                'ats_score' => 'required|numeric|min:0|max:100',
                'recommendation' => 'required|string',
                'summary' => 'nullable|string',
            ]);

            // Find applicant by explicit ID first. Fallback to contact info.
            $applicant = null;

            if (! empty($validated['applicant_id'])) {
                $applicant = Applicant::find($validated['applicant_id']);
            }

            if (! $applicant) {
                if (empty($validated['email']) && empty($validated['phone']) && empty($validated['applicant_id'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'بيانات التتبع غير كافية لتحديد المتقدم (applicant_id أو email أو phone مطلوب).',
                    ], 422);
                }

                $jobTitle = $validated['job_position'] ?? null;

                if (! $jobTitle && ! empty($validated['job_id'])) {
                    $jobTitle = N8nJob::where('id', $validated['job_id'])->value('title');
                }

                $query = Applicant::query();

                if (! empty($validated['company_id'])) {
                    $query->where('company_id', (int) $validated['company_id']);
                }

                if (! empty($validated['email']) || ! empty($validated['phone'])) {
                    $query->where(function ($q) use ($validated) {
                        if (! empty($validated['email'])) {
                            $q->where('email', $validated['email']);
                        }

                        if (! empty($validated['phone'])) {
                            if (! empty($validated['email'])) {
                                $q->orWhere('phone', $validated['phone']);
                            } else {
                                $q->where('phone', $validated['phone']);
                            }
                        }
                    });
                }

                if (! empty($jobTitle)) {
                    $applicant = (clone $query)
                        ->where('position', $jobTitle)
                        ->orderByRaw("CASE WHEN status = 'reviewing' THEN 0 ELSE 1 END")
                        ->orderByDesc('applied_at')
                        ->orderByDesc('id')
                        ->first();
                }

                if (! $applicant) {
                    $applicant = $query
                        ->orderByRaw("CASE WHEN status = 'reviewing' THEN 0 ELSE 1 END")
                        ->orderByDesc('applied_at')
                        ->orderByDesc('id')
                        ->first();
                }
            }

            if (! $applicant) {
                Log::error('Applicant not found', [
                    'applicant_id' => $validated['applicant_id'] ?? null,
                    'company_id' => $validated['company_id'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                    'job_id' => $validated['job_id'] ?? null,
                    'job_position' => $validated['job_position'] ?? null,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'المتقدم غير موجود في hr_genie',
                ], 404);
            }

            // Map recommendation to match_percentage
            $matchPercentage = match ($validated['recommendation']) {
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
                'position' => $applicant->position,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث النتائج بنجاح',
                'applicant' => $applicant,
            ]);
        } catch (\Exception $e) {
            Log::error('Update scores error: '.$e->getMessage());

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
            Log::error('Resume upload error: '.$e->getMessage());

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
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'description.ar' => 'required|string',
            'description.en' => 'required|string',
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
            Log::error('Create job error: '.$e->getMessage());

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
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'description.ar' => 'required|string',
            'description.en' => 'required|string',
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
            Log::error('Update job error: '.$e->getMessage());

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
            Log::error('Delete job error: '.$e->getMessage());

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
            Log::error('Schedule interview error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في جدولة المقابلة',
            ], 500);
        }
    }

    /**
     * Analyze a CV document from user's My Documents
     */
    public function analyzeCvDocument(Request $request, $documentId)
    {
        $companyId = auth()->user()->company_id;

        $document = Document::where('category', 'cv')
            ->whereHas('user', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
            ->with('user')
            ->findOrFail($documentId);

        $user = $document->user;
        if (! $user || empty($user->email)) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن تحليل هذا المستند: البريد الإلكتروني للمستخدم غير متوفر.',
            ], 422);
        }

        if (! Storage::disk('public')->exists($document->file_path)) {
            return response()->json([
                'success' => false,
                'message' => 'ملف السيرة الذاتية غير موجود.',
            ], 404);
        }

        $extension = strtolower($document->file_type);
        if (! in_array($extension, ['pdf', 'doc', 'docx'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'تحليل الـ AI يدعم ملفات CV من نوع PDF أو DOC أو DOCX فقط.',
            ], 422);
        }

        $job = N8nJob::orderBy('created_at', 'desc')->first();

        $position = $job?->title ?? ($user->job_title ?? 'General Application');

        try {
            $publicPath = storage_path('app/public/'.$document->file_path);

            $applicant = Applicant::updateOrCreate(
                [
                    'company_id' => $companyId,
                    'email' => $user->email,
                    'position' => $position,
                    'source' => 'cv_document',
                ],
                [
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'resume_path' => $document->file_path,
                    'status' => 'reviewing',
                    'applied_at' => now(),
                    'notes' => 'array',
            'notes.en' => 'مستخرج من مستندات المستخدم - ملف: ',
            'notes.ar' => 'مستخرج من مستندات المستخدم - ملف: '.$document->name,
                ]
            );

            $webhookUrl = config('n8n.webhook_url');

            try {
                Http::timeout(10)
                    ->connectTimeout(5)
                    ->attach('resume', file_get_contents($publicPath), basename($document->file_path))
                    ->post($webhookUrl, [
                        'job_id' => $job?->id,
                        'job_position' => $position,
                        'applicant_id' => $applicant->id,
                        'company_id' => $applicant->company_id,
                        'full_name' => $applicant->name,
                        'phone' => $applicant->phone ?: $applicant->email,
                        'email' => $applicant->email,
                        'source' => 'cv_document',
                        'document_id' => $document->id,
                    ]);
            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                Log::info('n8n CV document analysis request timed out (expected - processing in background)', [
                    'document_id' => $document->id,
                    'applicant_id' => $applicant->id,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال السيرة الذاتية للتحليل بنجاح! جاري المعالجة...',
                'applicant_id' => $applicant->id,
            ]);
        } catch (\Exception $e) {
            Log::error('CV document analysis error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في التحليل. يرجى المحاولة مرة أخرى.',
            ], 500);
        }
    }

    /**
     * Start onboarding for a hired candidate
     */
    public function startOnboarding(Request $request, $id)
    {
        $companyId = auth()->user()->company_id;

        $applicant = Applicant::where('company_id', $companyId)->findOrFail($id);

        if ($applicant->status !== 'hired') {
            return response()->json([
                'success' => false,
                'message' => __('لا يمكن بدء الإعداد إلا للمرشحين الذين تم توظيفهم'),
            ], 422);
        }

        $validated = $request->validate([
            'template_id' => 'required|exists:onboarding_templates,id',
            'start_date' => 'nullable|date',
            'notes' => 'nullable|array',
            'notes.en' => 'nullable|string|max:1000',
            'notes.ar' => 'nullable|string|max:1000',
        ]);

        $template = OnboardingTemplate::where('company_id', $companyId)->findOrFail($validated['template_id']);

        // Create user account if not exists
        $user = User::firstOrCreate(
            ['email' => $applicant->email],
            [
                'name' => $applicant->name,
                'phone' => $applicant->phone ?? '',
                'company_id' => $companyId,
                'password' => bcrypt(Str::random(32)),
                'employment_status' => 'onboarding',
                'email_verified_at' => now(),
            ]
        );

        // Assign employee role if needed
        if (! $user->hasRole('employee')) {
            $user->assignRole('employee');
        }

        // Update employment status to onboarding
        if ($user->employment_status !== 'onboarding') {
            $user->update(['employment_status' => 'onboarding']);
        }

        // Create onboarding record
        $onboarding = EmployeeOnboarding::create([
            'company_id' => $companyId,
            'employee_id' => $user->id,
            'template_id' => $template->id,
            'type' => 'onboarding',
            'status' => 'in_progress',
            'start_date' => $validated['start_date'] ?? now(),
            'assigned_by' => auth()->id(),
            'notes' => $validated['notes'] ?? null,
        ]);

        // Create tasks from template items
        foreach ($template->items as $item) {
            $onboarding->tasks()->create([
                'template_item_id' => $item->id,
                'title' => $item->title,
                'description' => $item->description,
                'is_required' => $item->is_required,
                'order' => $item->order,
                'is_completed' => false,
            ]);
        }

        // Update applicant notes
        $existingNotes = $applicant->notes ?? '';
        $onboardingNote = 'تم بدء الإعداد: '.now()->format('Y-m-d').' - القالب: '.$template->title;
        $applicant->update([
            'notes' => $existingNotes ? $existingNotes."\n".$onboardingNote : $onboardingNote,
        ]);

        Log::info('Onboarding started for hired candidate', [
            'applicant_id' => $applicant->id,
            'user_id' => $user->id,
            'onboarding_id' => $onboarding->id,
            'template_id' => $template->id,
            'company_id' => $companyId,
        ]);

        return response()->json([
            'success' => true,
            'message' => __('ats.onboarding_started_success', ['name' => $applicant->name]),
        ]);
    }

    /**
     * Resolve an ATS job ID based on applicant position with safe fallbacks.
     */
    private function resolveJobIdForPosition(?string $position): ?int
    {
        if (! empty($position)) {
            $normalized = trim($position);

            $exactMatch = N8nJob::where('title', $normalized)->value('id');
            if ($exactMatch) {
                return (int) $exactMatch;
            }

            $likeMatch = N8nJob::where('title', 'like', "%{$normalized}%")
                ->orWhere('description', 'like', "%{$normalized}%")
                ->value('id');

            if ($likeMatch) {
                return (int) $likeMatch;
            }
        }

        $fallbackId = N8nJob::orderBy('id')->value('id');

        return $fallbackId ? (int) $fallbackId : null;
    }
}
