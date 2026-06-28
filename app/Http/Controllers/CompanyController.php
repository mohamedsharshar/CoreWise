<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    /**
     * Display company information
     */
    public function index()
    {
        $user = Auth::user();

        if (! $user->company_id) {
            return redirect()->route('dashboard')
                ->with('error', 'أنت غير مرتبط بأي شركة');
        }

        $company = Company::with(['users' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }])->findOrFail($user->company_id);

        return view('company.index', compact('company'));
    }

    /**
     * Show company settings (HR only)
     */
    public function settings()
    {
        $user = Auth::user();

        if (! $user->hasRole('hr')) {
            return redirect()->route('dashboard')
                ->with('error', 'غير مصرح لك بالوصول لهذه الصفحة');
        }

        $company = Company::findOrFail($user->company_id);

        return view('company.settings', compact('company'));
    }

    /**
     * Update company information (HR only)
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        if (! $user->hasRole('hr')) {
            return back()->with('error', 'غير مصرح لك بتحديث بيانات الشركة');
        }

        $company = Company::findOrFail($user->company_id);

        $request->validate([
            'name' => 'required|array',
            'name.en' => 'required|string|max:255',
            'name.ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
            'industry' => 'nullable|string|max:100',
        ]);

        $company->update($request->only([
            'name',
            'name_en',
            'email',
            'phone',
            'website',
            'address',
            'industry',
        ]));

        return back()->with('success', 'تم تحديث بيانات الشركة بنجاح');
    }

    /**
     * Regenerate join code (HR only)
     */
    public function regenerateCode()
    {
        $user = Auth::user();

        if (! $user->hasRole('hr')) {
            return back()->with('error', 'غير مصرح لك بتجديد كود الانضمام');
        }

        $company = Company::findOrFail($user->company_id);
        $oldCode = $company->join_code;
        $newCode = Company::generateJoinCode();

        $company->update(['join_code' => $newCode]);

        return back()->with('success', 'تم تجديد كود الانضمام بنجاح. الكود الجديد: '.$newCode);
    }

    /**
     * Toggle company active status (Super Admin only)
     */
    public function toggleStatus()
    {
        // This would be for super admin only
        // Implementation depends on your admin system
    }
}
