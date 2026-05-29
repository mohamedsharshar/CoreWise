<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    /**
     * Display company settings for the admin's company.
     */
    public function index()
    {
        $user = Auth::user();

        if (!$user->company_id) {
            return redirect()->route('dashboard.admin')->with('error', 'حسابك غير مرتبط بأي شركة.');
        }

        $company = Company::withCount(['users as active_users_count' => function ($query) {
            $query->where('employment_status', 'active');
        }])->findOrFail($user->company_id);

        return view('admin.companies.index', compact('company'));
    }

    /**
     * Update the admin's company.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $company = Company::findOrFail($user->company_id);

        $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'industry' => 'nullable|string|max:100',
        ]);

        $company->update([
            'name' => $request->name,
            'name_en' => $request->name_en,
            'email' => $request->email,
            'phone' => $request->phone,
            'industry' => $request->industry,
        ]);

        return back()->with('success', 'تم تحديث بيانات الشركة بنجاح.');
    }

    /**
     * Regenerate join code for the admin's company.
     */
    public function regenerateCode()
    {
        $user = Auth::user();
        $company = Company::findOrFail($user->company_id);
        
        $newCode = Company::generateJoinCode();
        $company->update(['join_code' => $newCode]);

        return back()->with('success', 'تم تجديد كود الانضمام للشركة بنجاح. الكود الجديد: ' . $newCode);
    }
}
