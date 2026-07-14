<?php

namespace App\Http\Controllers;

use App\Models\HrLetter;
use App\Models\User;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HrLetterController extends Controller
{
    public function index(Request $request)
    {
        $companyId = Auth::user()->company_id;
        $query = HrLetter::where('company_id', $companyId)
            ->with(['employee', 'issuer']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('name_en', 'LIKE', "%{$search}%")
                    ->orWhere('employee_id', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('letter_type')) {
            $query->where('letter_type', $request->letter_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $letters = $query->latest()->paginate(15);

        $stats = [
            'total' => HrLetter::where('company_id', $companyId)->count(),
            'draft' => HrLetter::where('company_id', $companyId)->where('status', 'draft')->count(),
            'issued' => HrLetter::where('company_id', $companyId)->where('status', 'issued')->count(),
        ];

        return view('admin.hr-letters.index', compact('letters', 'stats'));
    }

    public function create()
    {
        $companyId = Auth::user()->company_id;
        $employees = User::where('company_id', $companyId)
            ->whereIn('employment_status', ['active', 'onboarding'])
            ->orderBy('name')
            ->get(['id', 'name', 'name_en', 'employee_id', 'job_title', 'job_title_en', 'department', 'hire_date', 'salary', 'salary_currency']);

        return view('admin.hr-letters.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'letter_type' => 'required|in:introduction,salary,experience',
            'content' => 'nullable|string',
            'status' => 'sometimes|in:draft,issued',
            'notes' => 'nullable|string|max:1000',
        ]);

        $employee = User::findOrFail($validated['employee_id']);
        abort_if($employee->company_id !== $companyId, 403);

        $letter = HrLetter::create([
            'company_id' => $companyId,
            'employee_id' => $validated['employee_id'],
            'issued_by' => Auth::id(),
            'letter_type' => $validated['letter_type'],
            'content' => $validated['content'] ?? $this->generateContent($employee, $validated['letter_type']),
            'status' => $request->input('status', 'draft'),
            'issued_at' => $request->input('status') === 'issued' ? now() : null,
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('admin.hr-letters.show', $letter)
            ->with('success', __('hr_letters.created'));
    }

    public function show(HrLetter $hrLetter)
    {
        $this->authorizeAccess($hrLetter);
        return view('admin.hr-letters.show', ['letter' => $hrLetter->load(['employee', 'issuer'])]);
    }

    public function edit(HrLetter $hrLetter)
    {
        $this->authorizeAccess($hrLetter);
        abort_if($hrLetter->status === 'issued', 403, __('hr_letters.cannot_edit_issued'));

        $companyId = Auth::user()->company_id;
        $employees = User::where('company_id', $companyId)
            ->whereIn('employment_status', ['active', 'onboarding'])
            ->orderBy('name')
            ->get(['id', 'name', 'name_en', 'employee_id', 'job_title', 'job_title_en', 'department', 'hire_date', 'salary', 'salary_currency']);

        return view('admin.hr-letters.create', compact('hrLetter', 'employees'));
    }

    public function update(Request $request, HrLetter $hrLetter)
    {
        $this->authorizeAccess($hrLetter);
        abort_if($hrLetter->status === 'issued', 403, __('hr_letters.cannot_edit_issued'));

        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'letter_type' => 'required|in:introduction,salary,experience',
            'content' => 'nullable|string',
            'status' => 'sometimes|in:draft,issued',
            'notes' => 'nullable|string|max:1000',
        ]);

        $data = [
            'employee_id' => $validated['employee_id'],
            'letter_type' => $validated['letter_type'],
            'content' => $validated['content'],
            'notes' => $validated['notes'],
        ];

        if ($request->input('status') === 'issued' && $hrLetter->status === 'draft') {
            $data['status'] = 'issued';
            $data['issued_at'] = now();
        }

        $hrLetter->update($data);

        return redirect()->route('admin.hr-letters.show', $hrLetter)
            ->with('success', __('hr_letters.updated'));
    }

    public function destroy(HrLetter $hrLetter)
    {
        $this->authorizeAccess($hrLetter);
        $hrLetter->delete();
        return redirect()->route('admin.hr-letters.index')
            ->with('success', __('hr_letters.deleted'));
    }

    public function issue(HrLetter $hrLetter)
    {
        $this->authorizeAccess($hrLetter);
        abort_if($hrLetter->status === 'issued', 403);

        $hrLetter->update([
            'status' => 'issued',
            'issued_at' => now(),
        ]);

        return redirect()->route('admin.hr-letters.show', $hrLetter)
            ->with('success', __('hr_letters.issued'));
    }

    public function downloadPdf(HrLetter $hrLetter)
    {
        $this->authorizeAccess($hrLetter);
        $letter = $hrLetter->load(['employee.company', 'issuer']);

        $locale = app()->getLocale();
        $filename = match($letter->letter_type) {
            'introduction' => __('hr_letters.introduction_filename'),
            'salary' => __('hr_letters.salary_filename'),
            'experience' => __('hr_letters.experience_filename'),
        };

        $pdf = LaravelMpdf::loadView('admin.hr-letters.pdf.letter', compact('letter', 'locale'));
        return $pdf->download("{$filename}_{$letter->employee->name}.pdf");
    }

    public function previewPdf(HrLetter $hrLetter)
    {
        $this->authorizeAccess($hrLetter);
        $letter = $hrLetter->load(['employee.company', 'issuer']);
        $locale = app()->getLocale();

        $pdf = LaravelMpdf::loadView('admin.hr-letters.pdf.letter', compact('letter', 'locale'));
        return $pdf->stream("letter_{$letter->id}.pdf");
    }

    private function generateContent(User $employee, string $type): string
    {
        $company = $employee->company;
        $name = app()->getLocale() === 'ar' ? $employee->name : ($employee->name_en ?: $employee->name);
        $jobTitle = app()->getLocale() === 'ar' ? $employee->job_title : ($employee->job_title_en ?: $employee->job_title);
        $currency = $employee->salary_currency ?? 'SAR';
        $salary = $employee->salary ? number_format((float) $employee->salary, 2) : '______';
        $hireDate = $employee->hire_date ? $employee->hire_date->format('Y/m/d') : '______';
        $today = now()->format('Y/m/d');

        return match($type) {
            'introduction' => __("hr_letters.introduction_template", [
                'employee_name' => $name,
                'job_title' => $jobTitle,
                'today' => $today,
            ]),
            'salary' => __("hr_letters.salary_template", [
                'employee_name' => $name,
                'job_title' => $jobTitle,
                'salary' => $salary,
                'currency' => $currency,
                'today' => $today,
            ]),
            'experience' => __("hr_letters.experience_template", [
                'employee_name' => $name,
                'job_title' => $jobTitle,
                'hire_date' => $hireDate,
                'today' => $today,
            ]),
            default => '',
        };
    }

    private function authorizeAccess(HrLetter $letter): void
    {
        abort_if($letter->company_id !== Auth::user()->company_id, 403);
    }
}
