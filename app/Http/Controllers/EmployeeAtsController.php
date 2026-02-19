<?php

namespace App\Http\Controllers;

use App\Models\N8n\N8nApplication;
use App\Models\N8n\N8nAtsEvaluation;
use App\Models\N8n\N8nJob;
use App\Models\N8n\N8nCandidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class EmployeeAtsController extends Controller
{
    /**
     * عرض صفحة التقديم للموظفين
     */
    public function showApplicationForm()
    {
        $jobs = N8nJob::orderBy('created_at', 'desc')->get();
        
        return view('employee.ats.apply', compact('jobs'));
    }

    /**
     * استقبال طلب التقديم من الموظف
     */
    public function submitApplication(Request $request)
    {
        try {
            $validated = $request->validate([
                'full_name' => 'required|string|max:255',
                'phone' => 'required|string|max:30',
                'job_id' => 'required|exists:n8n.jobs,id',
                'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',
            ]);

            // رفع السيرة الذاتية
            $resumePath = $request->file('resume')->store('resumes', 'public');
            
            // استخراج النص من الـ PDF (يمكن استخدام مكتبة مثل Smalot\PdfParser)
            $resumeText = $this->extractTextFromPdf(storage_path('app/public/' . $resumePath));

            // البحث عن المتقدم أو إنشاء جديد
            $candidate = N8nCandidate::firstOrCreate(
                ['phone' => $validated['phone']],
                ['full_name' => $validated['full_name']]
            );

            // إنشاء الطلب
            $application = N8nApplication::create([
                'candidate_id' => $candidate->id,
                'job_id' => $validated['job_id'],
                'resume_text' => $resumeText,
                'ats_status' => 'pending',
                'status' => 'pending',
            ]);

            // حفظ مسار الملف في Laravel database للرجوع إليه
            \App\Models\Applicant::create([
                'company_id' => auth()->user()->company_id,
                'name' => $validated['full_name'],
                'email' => auth()->user()->email,
                'phone' => $validated['phone'],
                'position' => N8nJob::find($validated['job_id'])->title,
                'resume_path' => $resumePath,
                'status' => 'new',
                'source' => 'employee',
                'applied_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال طلبك بنجاح! سيتم تحليله تلقائياً.',
                'application_id' => $application->id,
            ], 201);

        } catch (\Exception $e) {
            Log::error('Employee Application Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في إرسال الطلب',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * عرض حالة الطلب
     */
    public function checkStatus($applicationId)
    {
        $application = N8nApplication::with(['candidate', 'job', 'evaluation'])
            ->findOrFail($applicationId);

        return view('employee.ats.status', compact('application'));
    }

    /**
     * عرض جميع طلبات الموظف
     */
    public function myApplications()
    {
        $phone = auth()->user()->phone;
        
        $candidate = N8nCandidate::where('phone', $phone)->first();
        
        if (!$candidate) {
            $applications = collect();
        } else {
            $applications = N8nApplication::with(['job', 'evaluation'])
                ->where('candidate_id', $candidate->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('employee.ats.my-applications', compact('applications'));
    }

    /**
     * استخراج النص من PDF
     */
    protected function extractTextFromPdf($filePath)
    {
        try {
            // يمكن استخدام مكتبة مثل Smalot\PdfParser
            // composer require smalot/pdfparser
            
            if (class_exists('\Smalot\PdfParser\Parser')) {
                $parser = new \Smalot\PdfParser\Parser();
                $pdf = $parser->parseFile($filePath);
                return $pdf->getText();
            }
            
            // Fallback: قراءة الملف كـ binary
            return file_get_contents($filePath);
            
        } catch (\Exception $e) {
            Log::error('PDF Extraction Error: ' . $e->getMessage());
            return '';
        }
    }
}
