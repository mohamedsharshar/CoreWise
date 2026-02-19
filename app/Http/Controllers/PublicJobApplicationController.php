<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Company;
use App\Models\N8n\N8nJob;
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
     * عرض قائمة الوظائف المتاحة
     */
    public function listJobs()
    {
        try {
            $jobs = N8nJob::orderBy('created_at', 'desc')->get();
            return view('public.careers.index', compact('jobs'));
        } catch (\Exception $e) {
            Log::error('Error fetching jobs: ' . $e->getMessage());
            return view('public.careers.index', ['jobs' => collect()]);
        }
    }

    /**
     * عرض تفاصيل وظيفة محددة
     */
    public function showJob($id)
    {
        try {
            $job = N8nJob::findOrFail($id);
            return view('public.careers.job', compact('job'));
        } catch (\Exception $e) {
            Log::error('Error fetching job: ' . $e->getMessage());
            return redirect()->route('careers.index')->with('error', 'الوظيفة غير موجودة');
        }
    }

    /**
     * عرض نموذج التقديم لوظيفة محددة
     */
    public function showApplicationForm($jobId, Request $request)
    {
        try {
            $job = N8nJob::findOrFail($jobId);
            $company = Company::first();
            
            // التحقق من التقديم المسبق باستخدام البريد من الـ session أو query parameter
            $existingApplication = null;
            $canEdit = false;
            $email = $request->query('email');
            
            if ($email) {
                $existingApplication = Applicant::where('email', $email)
                    ->where('position', $job->title)
                    ->first();
                    
                if ($existingApplication) {
                    // التحقق من إمكانية التعديل
                    $editableStatuses = ['new', 'pending', 'under_review', 'reviewing'];
                    $canEdit = in_array($existingApplication->status, $editableStatuses);
                }
            }
            
            return view('public.apply', compact('job', 'company', 'existingApplication', 'canEdit'));
        } catch (\Exception $e) {
            Log::error('Error loading application form: ' . $e->getMessage());
            return redirect()->route('careers.index')->with('error', 'الوظيفة غير موجودة');
        }
    }

    /**
     * استقبال طلب التقديم
     */
    public function submitApplication(Request $request)
    {
        try {
            $jobId = $request->input('job_id');
            $email = $request->input('email');
            $position = $request->input('position');
            
            // التحقق من وجود طلب سابق
            $existingApplication = Applicant::where('email', $email)
                ->where('position', $position)
                ->first();
                
            if ($existingApplication) {
                // التحقق من حالة الطلب - هل يمكن التعديل؟
                $editableStatuses = ['new', 'pending', 'under_review'];
                
                if (in_array($existingApplication->status, $editableStatuses)) {
                    // يمكن التعديل - نحدث الطلب الموجود
                    $validated = $request->validate([
                        'name' => 'required|string|max:255',
                        'email' => 'required|email|max:255',
                        'phone' => 'required|string|max:50',
                        'position' => 'required|string|max:255',
                        'job_id' => 'required',
                        'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                        'cover_letter' => 'nullable|string',
                        'company_id' => 'required|exists:companies,id',
                    ]);
                    
                    // تحديث البيانات
                    $existingApplication->name = $validated['name'];
                    $existingApplication->phone = $validated['phone'];
                    $existingApplication->cover_letter = $validated['cover_letter'] ?? null;
                    
                    // إذا تم رفع سيرة ذاتية جديدة
                    if ($request->hasFile('resume')) {
                        // حذف السيرة القديمة
                        if ($existingApplication->resume_path) {
                            Storage::disk('public')->delete($existingApplication->resume_path);
                        }
                        
                        // رفع السيرة الجديدة
                        $resumePath = $request->file('resume')->store('resumes', 'public');
                        $existingApplication->resume_path = $resumePath;
                        
                        // إعادة تحليل السيرة الذاتية
                        $analysis = $this->aiAnalyzer->analyzeResume($resumePath, $validated['position']);
                        $recommendedStatus = $this->aiAnalyzer->calculateRanking($analysis);
                        
                        $existingApplication->ai_score = $analysis['score'] ?? 0;
                        $existingApplication->match_percentage = $analysis['match_percentage'] ?? 0;
                        $existingApplication->ai_analysis = $analysis;
                        $existingApplication->skills = $analysis['skills'] ?? [];
                        $existingApplication->experience_years = $analysis['experience_years'] ?? 0;
                        $existingApplication->education = $analysis['education'] ?? '';
                        $existingApplication->ranking_score = ($analysis['score'] ?? 0) * 0.6 + ($analysis['match_percentage'] ?? 0) * 0.4;
                    }
                    
                    $existingApplication->save();
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'تم تحديث طلبك بنجاح! سيتم التواصل معك قريباً.',
                        'updated' => true,
                        'applicant_id' => $existingApplication->id,
                    ], 200);
                    
                } else {
                    // الطلب في مرحلة متقدمة - لا يمكن التعديل
                    $statusMessages = [
                        'shortlisted' => 'تم اختيارك في القائمة المختصرة',
                        'interview_scheduled' => 'تم جدولة مقابلة لك',
                        'interviewed' => 'تمت مقابلتك',
                        'offered' => 'تم عرض الوظيفة عليك',
                        'hired' => 'تم توظيفك',
                        'rejected' => 'تم رفض طلبك',
                        'withdrawn' => 'تم سحب طلبك',
                    ];
                    
                    $statusMessage = $statusMessages[$existingApplication->status] ?? 'طلبك قيد المعالجة';
                    
                    return response()->json([
                        'success' => false,
                        'message' => 'لا يمكن تعديل الطلب. ' . $statusMessage . '.',
                        'already_applied' => true,
                        'cannot_edit' => true,
                        'status' => $existingApplication->status,
                    ], 422);
                }
            }
            
            // طلب جديد - إنشاء طلب جديد
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:50',
                'position' => 'required|string|max:255',
                'job_id' => 'required',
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
            
            // حفظ في الـ session
            $appliedJobs = session()->get('applied_jobs', []);
            $appliedJobs[] = $jobId;
            session()->put('applied_jobs', $appliedJobs);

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
     * التحقق من التقديم السابق
     */
    public function checkExistingApplication(Request $request)
    {
        $email = $request->input('email');
        $position = $request->input('position');
        
        $existingApplication = Applicant::where('email', $email)
            ->where('position', $position)
            ->first();
            
        if ($existingApplication) {
            $editableStatuses = ['new', 'pending', 'under_review', 'reviewing'];
            $canEdit = in_array($existingApplication->status, $editableStatuses);
            
            return response()->json([
                'exists' => true,
                'can_edit' => $canEdit,
                'status' => $existingApplication->status,
                'application' => [
                    'name' => $existingApplication->name,
                    'email' => $existingApplication->email,
                    'phone' => $existingApplication->phone,
                    'cover_letter' => $existingApplication->cover_letter,
                    'resume_name' => $existingApplication->resume_path ? basename($existingApplication->resume_path) : null,
                    'applied_at' => $existingApplication->applied_at->format('Y-m-d'),
                ],
            ]);
        }
        
        return response()->json(['exists' => false]);
    }

    /**
     * صفحة شكر بعد التقديم
     */
    public function thankYou()
    {
        return view('public.thank-you');
    }
}
