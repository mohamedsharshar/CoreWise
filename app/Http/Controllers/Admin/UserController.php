<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the users for the admin's company.
     */
    public function index(Request $request)
    {
        $query = User::with('roles');

        if (!Auth::user()->hasRole('super-admin')) {
            $companyId = Auth::user()->company_id;
            $query->where('company_id', $companyId);
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('national_id', 'like', "%{$search}%");
            });
        }

        if ($request->has('role') && $request->role != '') {
            $query->role($request->role);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|string|exists:roles,name',
        ]);

        $baseUsername = explode('@', $request->email)[0];
        $username = $baseUsername . rand(100, 999);
        while (\App\Models\User::where('username', $username)->exists()) {
            $username = $baseUsername . rand(1000, 9999);
        }

        $user = User::create([
            'name' => $request->name,
            'name_en' => $request->name_en,
            'email' => $request->email,
            'username' => $username,
            'password' => Hash::make($request->password),
            'company_id' => Auth::user()->company_id,
            'employment_status' => 'active',
        ]);

        $user->assignRole($request->role);

        return back()->with('success', 'تم إضافة المستخدم بنجاح.');
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        // Ensure the user belongs to the same company or the current user is super-admin
        if (!Auth::user()->hasRole('super-admin') && $user->company_id !== Auth::user()->company_id) {
            abort(403, 'غير مصرح لك بتعديل هذا المستخدم.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|string|exists:roles,name',
            'password' => 'nullable|string|min:8',
        ]);

        $user->name = $request->name;
        $user->name_en = $request->name_en;
        $user->email = $request->email;
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        $user->save();

        // Prevent admin from removing their own admin role
        if ($user->id === Auth::id() && $request->role !== 'admin' && $user->hasRole('admin')) {
            return back()->with('warning', 'تم تحديث البيانات، ولكن لا يمكنك إزالة صلاحية الأدمن من حسابك الخاص.');
        }

        $user->syncRoles([$request->role]);

        return back()->with('success', 'تم تحديث بيانات المستخدم وصلاحياته بنجاح.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        // Ensure the user belongs to the same company or the current user is super-admin
        if (!Auth::user()->hasRole('super-admin') && $user->company_id !== Auth::user()->company_id) {
            abort(403, 'غير مصرح لك بحذف هذا المستخدم.');
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'لا يمكنك حذف حسابك الخاص.');
        }

        $user->delete();

        return back()->with('success', 'تم حذف المستخدم بنجاح.');
    }
}
