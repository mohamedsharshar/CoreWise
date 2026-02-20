<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\N8nJob;
use Illuminate\Http\Request;

class CandidatesController extends Controller
{
    public function index(Request $request)
    {
        $companyId = auth()->user()->company_id;
        
        // Get all jobs for the dropdown
        $jobs = N8nJob::orderBy('title')->get();
        
        // Get selected job from request
        $selectedJobId = $request->get('job_id');
        
        // Build base query
        $baseQuery = Applicant::where('company_id', $companyId);
        
        // Filter by job/position if selected
        if ($selectedJobId) {
            $selectedJob = N8nJob::find($selectedJobId);
            if ($selectedJob) {
                $baseQuery->where('position', $selectedJob->title);
            }
        }
        
        // جلب المتقدمين حسب الحالة مع تحميل علاقة المستخدم
        $candidates = [
            'new' => (clone $baseQuery)
                ->where('status', 'new')
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->get(),
            
            'reviewing' => (clone $baseQuery)
                ->where('status', 'reviewing')
                ->with('user')
                ->orderBy('ai_score', 'desc')
                ->get(),
            
            'interview' => (clone $baseQuery)
                ->where('status', 'interview')
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->get(),
            
            'shortlisted' => (clone $baseQuery)
                ->where('status', 'shortlisted')
                ->with('user')
                ->orderBy('ai_score', 'desc')
                ->get(),
            
            'hired' => (clone $baseQuery)
                ->where('status', 'hired')
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->get(),
        ];
        
        return view('candidates.index', compact('candidates', 'jobs', 'selectedJobId'));
    }
}
