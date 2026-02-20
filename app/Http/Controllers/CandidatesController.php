<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use Illuminate\Http\Request;

class CandidatesController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->company_id;
        
        // جلب المتقدمين حسب الحالة مع تحميل علاقة المستخدم
        $candidates = [
            'new' => Applicant::where('company_id', $companyId)
                ->where('status', 'new')
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->get(),
            
            'reviewing' => Applicant::where('company_id', $companyId)
                ->where('status', 'reviewing')
                ->with('user')
                ->orderBy('ai_score', 'desc')
                ->get(),
            
            'interview' => Applicant::where('company_id', $companyId)
                ->where('status', 'interview')
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->get(),
            
            'shortlisted' => Applicant::where('company_id', $companyId)
                ->where('status', 'shortlisted')
                ->with('user')
                ->orderBy('ai_score', 'desc')
                ->get(),
            
            'hired' => Applicant::where('company_id', $companyId)
                ->where('status', 'hired')
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->get(),
        ];
        
        return view('candidates.index', compact('candidates'));
    }
}
