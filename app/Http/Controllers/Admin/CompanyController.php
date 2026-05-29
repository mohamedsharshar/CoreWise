<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    /**
     * Display a listing of companies.
     */
    public function index(Request $request)
    {
        $query = Company::withCount(['users as active_users_count' => function ($query) {
            $query->where('employment_status', 'active');
        }]);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%")
                  ->orWhere('join_code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status != '') {
            $status = $request->status === 'active' ? 1 : 0;
            $query->where('is_active', $status);
        }

        $companies = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.companies.index', compact('companies'));
    }

    /**
     * Store a newly created company.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'industry' => 'nullable|string|max:100',
        ]);

        $company = Company::create([
            'name' => $request->name,
            'name_en' => $request->name_en,
            'email' => $request->email,
            'phone' => $request->phone,
            'industry' => $request->industry,
            'join_code' => Company::generateJoinCode(),
            'is_active' => true,
        ]);

        return back()->with('success', 'تم إضافة الشركة بنجاح. كود الانضمام: ' . $company->join_code);
    }

    /**
     * Update the specified company.
     */
    public function update(Request $request, Company $company)
    {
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
     * Regenerate join code.
     */
    public function regenerateCode(Company $company)
    {
        $newCode = Company::generateJoinCode();
        $company->update(['join_code' => $newCode]);

        return back()->with('success', 'تم تجديد كود الانضمام للشركة بنجاح. الكود الجديد: ' . $newCode);
    }

    /**
     * Toggle company active status.
     */
    public function toggleStatus(Company $company)
    {
        $company->update(['is_active' => !$company->is_active]);
        
        $statusStr = $company->is_active ? 'تفعيل' : 'تعطيل';
        return back()->with('success', "تم $statusStr الشركة بنجاح.");
    }

    /**
     * Remove the specified company.
     */
    public function destroy(Company $company)
    {
        // For safety, let's just make sure we don't accidentally delete the admin's own company
        if (Auth::user()->company_id === $company->id) {
            return back()->with('error', 'لا يمكنك حذف الشركة التي تنتمي إليها حالياً.');
        }

        $companyName = $company->name;
        $company->delete();

        return back()->with('success', "تم حذف الشركة ($companyName) وجميع بياناتها بنجاح.");
    }
}
