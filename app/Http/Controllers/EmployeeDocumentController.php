<?php

namespace App\Http\Controllers;

use App\Http\Requests\FileUploadRequest;
use App\Models\Applicant;
use App\Models\Document;
use App\Models\EmployeeDocument;
use App\Models\N8nJob;
use App\Models\User;
use App\Services\FileSecurityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmployeeDocumentController extends Controller
{
    /**
     * Display employee documents management page
     */
    public function index(Request $request)
    {
        // Check if we want grouped view (by employee)
        $viewMode = $request->get('view', 'list'); // 'grouped' or 'list'

        if ($viewMode === 'grouped') {
            return $this->groupedView($request);
        }

        return $this->listView($request);
    }

    /**
     * Grouped view - employees with their documents
     */
    private function groupedView(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $query = User::where('company_id', $companyId)
            ->with([
                'employeeDocuments' => function ($q) {
                    $q->with(['uploadedBy', 'reviewedBy'])->latest();
                },
                'documents' => function ($q) {
                    $q->with('uploader')->latest();
                },
            ]);

        // Filter by search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Only employees with documents or all employees
        if ($request->get('has_documents') === '1') {
            $query->where(function ($q) {
                $q->has('employeeDocuments')
                    ->orHas('documents');
            });
        }

        $perPage = $request->get('per_page', 20);
        $employees = $query->orderBy('name')->paginate($perPage)->appends($request->except('page'));

        // Get statistics filtered by company
        $employeeDocsCount = EmployeeDocument::whereHas('employee', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })->count();

        $regularDocsCount = Document::whereHas('user', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })->count();

        $stats = [
            'total' => $employeeDocsCount + $regularDocsCount,
            'pending' => EmployeeDocument::where('status', 'pending')
                ->whereHas('employee', function ($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })->count(),
            'approved' => EmployeeDocument::where('status', 'approved')
                ->whereHas('employee', function ($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })->count(),
            'rejected' => EmployeeDocument::where('status', 'rejected')
                ->whereHas('employee', function ($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })->count(),
            'expired' => EmployeeDocument::whereNotNull('expiry_date')
                ->whereDate('expiry_date', '<', now())
                ->whereHas('employee', function ($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })->count(),
            'expiring_soon' => EmployeeDocument::whereNotNull('expiry_date')
                ->whereDate('expiry_date', '>', now())
                ->whereDate('expiry_date', '<=', now()->addDays(30))
                ->whereHas('employee', function ($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })->count(),
            'employees_with_docs' => User::where('company_id', $companyId)
                ->where(function ($q) {
                    $q->has('employeeDocuments')
                        ->orHas('documents');
                })->count(),
        ];

        // Get document types
        $documentTypes = [
            'contract' => 'عقد عمل',
            'id_card' => 'بطاقة هوية',
            'passport' => 'جواز سفر',
            'certificate' => 'شهادة',
            'license' => 'رخصة',
            'medical' => 'تقرير طبي',
            'other' => 'أخرى',
        ];

        $atsJobs = N8nJob::orderBy('title')
            ->get(['id', 'title']);

        return view('hr.documents.grouped', compact(
            'employees',
            'stats',
            'documentTypes',
            'atsJobs'
        ));
    }

    /**
     * List view - all documents in a list
     */
    private function listView(Request $request)
    {
        $companyId = Auth::user()->company_id;

        // Get employee documents
        $employeeDocuments = EmployeeDocument::with(['employee', 'uploadedBy', 'reviewedBy'])
            ->whereHas('employee', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            });

        // Get regular documents
        $regularDocuments = Document::with(['user', 'uploader'])
            ->whereHas('user', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            });

        // Filter by employee
        if ($request->filled('employee_id')) {
            $employeeDocuments->where('employee_id', $request->employee_id);
            $regularDocuments->where('user_id', $request->employee_id);
        }

        // Filter by document type (only for employee documents)
        if ($request->filled('document_type')) {
            $employeeDocuments->where('document_type', $request->document_type);
        }

        // Filter by status (only for employee documents)
        if ($request->filled('status')) {
            $employeeDocuments->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $employeeDocuments->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhereHas('employee', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    });
            });

            $regularDocuments->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    });
            });
        }

        // Combine both collections
        $employeeDocs = $employeeDocuments->get()->map(function ($doc) {
            return [
                'id' => $doc->id,
                'type' => 'employee_document',
                'employee' => $doc->employee,
                'title' => $doc->title,
                'document_type' => $doc->document_type,
                'file_name' => $doc->file_name,
                'file_size' => $doc->file_size,
                'file_type' => strtolower($doc->file_type ?? pathinfo($doc->file_name, PATHINFO_EXTENSION)),
                'status' => $doc->status,
                'uploaded_by' => $doc->uploadedBy,
                'reviewed_by' => $doc->reviewedBy,
                'created_at' => $doc->created_at,
                'updated_at' => $doc->updated_at,
                'expiry_date' => $doc->expiry_date,
                'is_expired' => $doc->isExpired(),
                'is_expiring_soon' => $doc->isExpiringSoon(),
            ];
        });

        $regularDocs = $regularDocuments->get()->map(function ($doc) {
            return [
                'id' => $doc->id,
                'type' => 'document',
                'employee' => $doc->user,
                'title' => $doc->name,
                'document_type' => $doc->category,
                'file_name' => $doc->file_name,
                'file_size' => $doc->file_size,
                'file_type' => strtolower($doc->file_type ?? pathinfo($doc->file_name, PATHINFO_EXTENSION)),
                'status' => 'approved', // Regular documents don't have status
                'uploaded_by' => $doc->uploader,
                'reviewed_by' => null,
                'created_at' => $doc->created_at,
                'updated_at' => $doc->updated_at,
                'expiry_date' => null,
                'is_expired' => false,
                'is_expiring_soon' => false,
            ];
        });

        // Merge and sort by created_at
        $allDocuments = $employeeDocs->concat($regularDocs)->sortByDesc('created_at');

        // Paginate manually
        $perPage = $request->get('per_page', 20);
        $currentPage = $request->get('page', 1);
        $documents = new \Illuminate\Pagination\LengthAwarePaginator(
            $allDocuments->forPage($currentPage, $perPage),
            $allDocuments->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Get all employees for filter (filtered by company)
        $employees = User::where('company_id', $companyId)
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();

        // Get document types
        $documentTypes = [
            'contract' => 'عقد عمل',
            'id_card' => 'بطاقة هوية',
            'passport' => 'جواز سفر',
            'certificate' => 'شهادة',
            'license' => 'رخصة',
            'medical' => 'تقرير طبي',
            'other' => 'أخرى',
        ];

        $atsJobs = N8nJob::orderBy('title')
            ->get(['id', 'title']);

        // Get statistics filtered by company
        $employeeDocsCount = EmployeeDocument::whereHas('employee', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })->count();

        $regularDocsCount = Document::whereHas('user', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })->count();

        $stats = [
            'total' => $employeeDocsCount + $regularDocsCount,
            'pending' => EmployeeDocument::where('status', 'pending')
                ->whereHas('employee', function ($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })->count(),
            'approved' => EmployeeDocument::where('status', 'approved')
                ->whereHas('employee', function ($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })->count(),
            'rejected' => EmployeeDocument::where('status', 'rejected')
                ->whereHas('employee', function ($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })->count(),
            'expired' => EmployeeDocument::whereNotNull('expiry_date')
                ->whereDate('expiry_date', '<', now())
                ->whereHas('employee', function ($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })->count(),
            'expiring_soon' => EmployeeDocument::whereNotNull('expiry_date')
                ->whereDate('expiry_date', '>', now())
                ->whereDate('expiry_date', '<=', now()->addDays(30))
                ->whereHas('employee', function ($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })->count(),
        ];

        $atsJobs = N8nJob::orderBy('title')
            ->get(['id', 'title']);

        return view('hr.documents.index', compact(
            'documents',
            'employees',
            'documentTypes',
            'stats',
            'atsJobs'
        ));
    }

    /**
     * Store a new employee document
     */
    public function store(FileUploadRequest $request, FileSecurityService $securityService): JsonResponse
    {
        $companyId = Auth::user()->company_id;

        $request->validate([
            'employee_id' => [
                'required',
                'exists:users,id',
                function ($attribute, $value, $fail) use ($companyId) {
                    $user = User::find($value);
                    if (! $user || $user->company_id !== $companyId) {
                        $fail(__('hr_documents.employee_not_in_company'));
                    }
                },
            ],
            'title' => 'required|array',
            'title.en' => 'required|string|max:255',
            'title.ar' => 'required|string|max:255',
            'document_type' => 'required|string',
            'description' => 'nullable|array',
            'description.en' => 'nullable|string',
            'description.ar' => 'nullable|string',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:issue_date',
        ]);

        try {
            $file = $request->file('file');

            // Additional security validation
            $validation = $securityService->validateFile($file, 'document');
            if (! $validation['valid']) {
                return response()->json([
                    'success' => false,
                    'message' => $validation['error'],
                ], 422);
            }

            // Securely store file
            $storeResult = $securityService->secureStore(
                $file,
                'employee_documents',
                'private'
            );

            if (! $storeResult['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $storeResult['error'],
                ], 500);
            }

            $path = $storeResult['path'];

            // Get file metadata
            $metadata = $securityService->getFileMetadata($file);

            // Create document record
            $document = EmployeeDocument::create([
                'employee_id' => $request->employee_id,
                'title' => $request->title,
                'document_type' => $request->document_type,
                'description' => $request->description,
                'file_path' => $path,
                'file_name' => $securityService->sanitizeFilename($metadata['original_name']),
                'file_type' => $metadata['extension'],
                'file_size' => $metadata['size'],
                'status' => 'pending',
                'issue_date' => $request->issue_date,
                'expiry_date' => $request->expiry_date,
                'uploaded_by' => Auth::id(),
            ]);

            // Log the upload
            $document->logAction('uploaded', 'Document uploaded by '.Auth::user()->name);

            return response()->json([
                'success' => true,
                'message' => __('hr_documents.document_uploaded'),
                'document' => $document->load(['employee', 'uploadedBy']),
            ]);
        } catch (\Exception $e) {
            Log::error('Employee document upload error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => __('hr_documents.upload_error'),
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get document details with audit log
     */
    public function show(EmployeeDocument $document): JsonResponse
    {
        $companyId = Auth::user()->company_id;

        // Check if document belongs to user's company
        if (! $document->belongsToCompany($companyId)) {
            return response()->json([
                'success' => false,
                'message' => __('hr_documents.unauthorized'),
            ], 403);
        }

        $document->load(['employee', 'uploadedBy', 'reviewedBy', 'logs.user', 'accessPermissions.user']);

        return response()->json([
            'success' => true,
            'document' => $document,
        ]);
    }

    /**
     * Update document information
     */
    public function update(Request $request, EmployeeDocument $document): JsonResponse
    {
        $companyId = Auth::user()->company_id;

        // Check if document belongs to user's company
        if (! $document->belongsToCompany($companyId)) {
            return response()->json([
                'success' => false,
                'message' => __('hr_documents.unauthorized'),
            ], 403);
        }

        $request->validate([
            'title' => 'sometimes|required|array',
            'title.en' => 'sometimes|required|string|max:255',
            'title.ar' => 'sometimes|required|string|max:255',
            'document_type' => 'sometimes|required|string',
            'description' => 'nullable|array',
            'description.en' => 'nullable|string',
            'description.ar' => 'nullable|string',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date',
        ]);

        try {
            $oldValues = $document->only(['title', 'document_type', 'description', 'issue_date', 'expiry_date']);

            $document->update($request->only([
                'title',
                'document_type',
                'description',
                'issue_date',
                'expiry_date',
            ]));

            $newValues = $document->only(['title', 'document_type', 'description', 'issue_date', 'expiry_date']);

            // Log the update
            $document->logAction('updated', 'Document information updated', $oldValues, $newValues);

            return response()->json([
                'success' => true,
                'message' => __('hr_documents.document_updated'),
                'document' => $document->load(['employee', 'uploadedBy', 'reviewedBy']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('hr_documents.update_error'),
            ], 500);
        }
    }

    /**
     * Approve document
     */
    public function approve(EmployeeDocument $document): JsonResponse
    {
        $companyId = Auth::user()->company_id;

        // Check if document belongs to user's company
        if (! $document->belongsToCompany($companyId)) {
            return response()->json([
                'success' => false,
                'message' => __('hr_documents.unauthorized'),
            ], 403);
        }

        try {
            $document->update([
                'status' => 'approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);

            // Log the approval
            $document->logAction('approved', 'Document approved by '.Auth::user()->name);

            return response()->json([
                'success' => true,
                'message' => __('hr_documents.document_approved'),
                'document' => $document->load(['employee', 'uploadedBy', 'reviewedBy']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('hr_documents.approve_error'),
            ], 500);
        }
    }

    /**
     * Reject document
     */
    public function reject(Request $request, EmployeeDocument $document): JsonResponse
    {
        $companyId = Auth::user()->company_id;

        // Check if document belongs to user's company
        if (! $document->belongsToCompany($companyId)) {
            return response()->json([
                'success' => false,
                'message' => __('hr_documents.unauthorized'),
            ], 403);
        }

        $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        try {
            $document->update([
                'status' => 'rejected',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'rejection_reason' => $request->reason,
            ]);

            // Log the rejection
            $document->logAction('rejected', 'Document rejected by '.Auth::user()->name.'. Reason: '.$request->reason);

            return response()->json([
                'success' => true,
                'message' => __('hr_documents.document_rejected'),
                'document' => $document->load(['employee', 'uploadedBy', 'reviewedBy']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('hr_documents.reject_error'),
            ], 500);
        }
    }

    /**
     * Grant access to user by email
     */
    public function grantAccess(Request $request, EmployeeDocument $document): JsonResponse
    {
        $companyId = Auth::user()->company_id;

        // Check if document belongs to user's company
        if (! $document->belongsToCompany($companyId)) {
            return response()->json([
                'success' => false,
                'message' => __('hr_documents.unauthorized'),
            ], 403);
        }

        $request->validate([
            'email' => 'required|email|exists:users,email',
            'permission' => 'required|in:view,edit,delete',
        ]);

        try {
            $user = User::where('email', $request->email)->firstOrFail();

            // Check if user belongs to same company
            if ($user->company_id !== $companyId) {
                return response()->json([
                    'success' => false,
                    'message' => __('hr_documents.user_not_in_company'),
                ], 400);
            }

            // Check if user already has access
            $existingAccess = $document->accessPermissions()
                ->where('user_id', $user->id)
                ->where('permission', $request->permission)
                ->exists();

            if ($existingAccess) {
                return response()->json([
                    'success' => false,
                    'message' => __('hr_documents.user_already_has_access'),
                ], 400);
            }

            $document->grantAccess($user->id, $request->permission);

            return response()->json([
                'success' => true,
                'message' => __('hr_documents.access_granted_successfully'),
                'access' => $document->accessPermissions()->with('user')->get(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('hr_documents.access_grant_error'),
            ], 500);
        }
    }

    /**
     * Revoke access from user
     */
    public function revokeAccess(Request $request, EmployeeDocument $document): JsonResponse
    {
        $companyId = Auth::user()->company_id;

        // Check if document belongs to user's company
        if (! $document->belongsToCompany($companyId)) {
            return response()->json([
                'success' => false,
                'message' => __('hr_documents.unauthorized'),
            ], 403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'permission' => 'nullable|in:view,edit,delete',
        ]);

        try {
            $document->revokeAccess($request->user_id, $request->permission);

            return response()->json([
                'success' => true,
                'message' => __('hr_documents.access_revoked_successfully'),
                'access' => $document->accessPermissions()->with('user')->get(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('hr_documents.access_revoke_error'),
            ], 500);
        }
    }

    /**
     * Get audit logs for document
     */
    public function logs(EmployeeDocument $document): JsonResponse
    {
        $companyId = Auth::user()->company_id;

        // Check if document belongs to user's company
        if (! $document->belongsToCompany($companyId)) {
            return response()->json([
                'success' => false,
                'message' => __('hr_documents.unauthorized'),
            ], 403);
        }

        $logs = $document->logs()
            ->with('user')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'logs' => $logs,
        ]);
    }

    /**
     * Download document
     */
    public function download(EmployeeDocument $document, FileSecurityService $securityService)
    {
        $companyId = Auth::user()->company_id;

        // Check if document belongs to user's company
        if (! $document->belongsToCompany($companyId)) {
            abort(403, __('hr_documents.unauthorized'));
        }

        // Check if user has access
        if (! $document->userHasAccess(Auth::id(), 'view')) {
            abort(403, __('hr_documents.unauthorized'));
        }

        if (! Storage::disk('private')->exists($document->file_path)) {
            abort(404, __('hr_documents.file_not_found'));
        }

        // Log the download
        $document->logAction('downloaded', 'Document downloaded by '.Auth::user()->name);

        // Sanitize filename before download, fallback to title or basename if file_name is null
        $safeFilename = $securityService->sanitizeFilename($document->file_name ?? $document->title ?? basename($document->file_path));

        return Storage::disk('private')->download(
            $document->file_path,
            $safeFilename
        );
    }

    /**
     * Send employee document CV to ATS AI analysis pipeline.
     */
    public function analyzeResume(Request $request, EmployeeDocument $document): JsonResponse
    {
        $companyId = Auth::user()->company_id;

        if (! $document->belongsToCompany($companyId)) {
            return response()->json([
                'success' => false,
                'message' => __('hr_documents.unauthorized'),
            ], 403);
        }

        $validated = $request->validate([
            'job_id' => 'nullable|integer|exists:n8n_jobs,id',
            'target_position' => 'nullable|string|max:255',
        ]);

        $employee = $document->employee;
        if (! $employee || empty($employee->email)) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن تحليل هذا المستند: البريد الإلكتروني للموظف غير متوفر.',
            ], 422);
        }

        if (! Storage::disk('private')->exists($document->file_path)) {
            return response()->json([
                'success' => false,
                'message' => __('hr_documents.file_not_found'),
            ], 404);
        }

        $extension = strtolower(pathinfo($document->file_name, PATHINFO_EXTENSION));
        if (empty($extension) && ! empty($document->file_type)) {
            $extension = strtolower((string) $document->file_type);
        }

        if (! in_array($extension, ['pdf', 'doc', 'docx'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'تحليل الـ AI يدعم ملفات CV من نوع PDF أو DOC أو DOCX فقط.',
            ], 422);
        }

        $job = $this->resolveTargetJob($validated, $employee->job_title ?? null);
        if (! $job) {
            return response()->json([
                'success' => false,
                'message' => 'لا توجد وظيفة مناسبة للتحليل. اختر وظيفة من قائمة الوظائف المتاحة أولاً.',
            ], 422);
        }

        try {
            $privateContent = Storage::disk('private')->get($document->file_path);
            $publicResumePath = 'resumes/employee-doc-'.$document->id.'-'.Str::uuid().'.'.$extension;
            Storage::disk('public')->put($publicResumePath, $privateContent);

            $applicant = Applicant::updateOrCreate(
                [
                    'company_id' => $companyId,
                    'email' => $employee->email,
                    'position' => $job->title,
                    'source' => 'employee_document',
                ],
                [
                    'name' => $employee->name,
                    'phone' => $employee->phone,
                    'resume_path' => $publicResumePath,
                    'status' => 'reviewing',
                    'applied_at' => now(),
                    'notes' => 'Generated from employee document #'.$document->id,
                ]
            );

            $webhookUrl = config('n8n.webhook_url');

            try {
                Http::timeout(10)
                    ->connectTimeout(5)
                    ->attach('resume', $privateContent, basename($publicResumePath))
                    ->post($webhookUrl, [
                        'job_id' => $job->id,
                        'job_position' => $job->title,
                        'applicant_id' => $applicant->id,
                        'company_id' => $applicant->company_id,
                        'full_name' => $applicant->name,
                        'phone' => $applicant->phone ?: $applicant->email,
                        'email' => $applicant->email,
                        'source' => 'employee_document',
                        'employee_document_id' => $document->id,
                    ]);
            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                Log::info('n8n document analysis request timed out (expected - processing in background)', [
                    'document_id' => $document->id,
                    'applicant_id' => $applicant->id,
                ]);
            }

            $document->logAction('ats_analyzed', 'Document sent to ATS AI analysis for job: '.$job->title);

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال السيرة للتحليل بنجاح على وظيفة: '.$job->title,
                'applicant_id' => $applicant->id,
                'job_title' => $job->title,
            ]);
        } catch (\Exception $e) {
            Log::error('Employee document ATS analysis error', [
                'document_id' => $document->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إرسال المستند للتحليل.',
            ], 500);
        }
    }

    /**
     * Resolve ATS job from explicit job_id, target_position, employee job title, then fallback.
     */
    private function resolveTargetJob(array $validated, ?string $employeeJobTitle): ?N8nJob
    {
        // If a specific job ID is selected
        if (! empty($validated['job_id'])) {
            return N8nJob::find((int) $validated['job_id']);
        }

        // If a specific target position string is provided
        if (! empty($validated['target_position'])) {
            $position = trim((string) $validated['target_position']);

            $exact = N8nJob::where('title', $position)->first();
            if ($exact) {
                return $exact;
            }

            $like = N8nJob::where('title', 'like', "%{$position}%")
                ->orWhere('description', 'like', "%{$position}%")
                ->first();

            if ($like) {
                return $like;
            }
        }

        // Default to General Assessment if no specific job was selected
        return \App\Models\N8nJob::firstOrCreate(
            ['title' => 'تقييم عام للقدرات'],
            [
                'company_id' => \Illuminate\Support\Facades\Auth::user()->company_id ?? 1,
                'description' => 'تحليل عام للسيرة الذاتية لتقييم مهارات الموظف أو المتقدم بشكل شامل دون التقيد بوظيفة محددة.',
                'requirements' => 'لا توجد متطلبات محددة، قم بتقييم عام لنقاط القوة والضعف.',
                'status' => 'active'
            ]
        );
    }

    /**
     * Delete document
     */
    public function destroy(EmployeeDocument $document): JsonResponse
    {
        $companyId = Auth::user()->company_id;

        // Check if document belongs to user's company
        if (! $document->belongsToCompany($companyId)) {
            return response()->json([
                'success' => false,
                'message' => __('hr_documents.unauthorized'),
            ], 403);
        }

        try {
            // Delete file from storage
            if (Storage::disk('private')->exists($document->file_path)) {
                Storage::disk('private')->delete($document->file_path);
            }

            // Log before deletion
            $document->logAction('deleted', 'Document deleted by '.Auth::user()->name);

            // Soft delete
            $document->delete();

            return response()->json([
                'success' => true,
                'message' => __('hr_documents.document_deleted'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('hr_documents.delete_error'),
            ], 500);
        }
    }
}
