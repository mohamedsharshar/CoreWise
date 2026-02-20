<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use Illuminate\Http\Request;

class CandidatesController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->company_id;
        
        // جلب المتقدمين حسب الحالة
        $candidates = [
            'new' => Applicant::where('company_id', $companyId)
                ->where('status', 'new')
                ->orderBy('created_at', 'desc')
                ->get(),
            
            'reviewing' => Applicant::where('company_id', $companyId)
                ->where('status', 'reviewing')
                ->orderBy('ai_score', 'desc')
                ->get(),
            
            'interview' => Applicant::where('company_id', $companyId)
                ->where('status', 'interview')
                ->orderBy('created_at', 'desc')
                ->get(),
            
            'shortlisted' => Applicant::where('company_id', $companyId)
                ->where('status', 'shortlisted')
                ->orderBy('ai_score', 'desc')
                ->get(),
            
            'hired' => Applicant::where('company_id', $companyId)
                ->where('status', 'hired')
                ->orderBy('created_at', 'desc')
                ->get(),
        ];
        
        return view('candidates.index', compact('candidates'));
    }
}
