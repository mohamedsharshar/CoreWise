<?php

namespace App\Http\Controllers;

use App\Models\EmployeeDocument;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Services\FileSecurityService;
use App\Http\Requests\FileUploadRequest;

class EmployeeDocumentController extends Controller
{
    /**
     * Display employee documents management page
     */
    public function index(Request $request)
    {
        // Check if we want grouped view (by employee)
        $viewMode = $request->get('view', 'grouped'); // 'grouped' or 'list'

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
        $query = User::with(['employeeDocuments' => function($q) {
            $q->latest();
        }]);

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
            $query->has('employeeDocuments');
        }

        $perPage = $request->get('per_page', 20);
        $employees = $query->orderBy('name')->paginate($perPage)->appends($request->except('page'));

        // Get statistics
        $stats = [
            'total' => EmployeeDocument::count(),
            'pending' => EmployeeDocument::where('status', 'pending')->count(),
            'approved' => EmployeeDocument::where('status', 'approved')->count(),
            'rejected' => EmployeeDocument::where('status', 'rejected')->count(),
            'expired' => EmployeeDocument::whereNotNull('expiry_date')
                ->whereDate('expiry_date', '<', now())->count(),
            'expiring_soon' => EmployeeDocument::whereNotNull('expiry_date')
                ->whereDate('expiry_date', '>', now())
                ->whereDate('expiry_date', '<=', now()->addDays(30))->count(),
            'employees_with_docs' => User::has('employeeDocuments')->count(),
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

        return view('hr.documents.grouped', compact(
            'employees',
            'stats',
            'documentTypes'
        ));
    }

    /**
     * List view - all documents in a list
     */
    private function listView(Request $request)
    {
        $query = EmployeeDocument::with(['employee', 'uploadedBy', 'reviewedBy']);

        // Filter by employee
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by document type
        if ($request->filled('document_type')) {
            $query->where('document_type', $request->document_type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhereHas('employee', function ($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        $documents = $query->latest()->paginate($request->get('per_page', 20))->appends($request->except('page'));

        // Get all employees for filter
        $employees = User::select('id', 'name', 'email')->orderBy('name')->get();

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

        // Get statistics
        $stats = [
            'total' => EmployeeDocument::count(),
            'pending' => EmployeeDocument::where('status', 'pending')->count(),
            'approved' => EmployeeDocument::where('status', 'approved')->count(),
            'rejected' => EmployeeDocument::where('status', 'rejected')->count(),
            'expired' => EmployeeDocument::whereNotNull('expiry_date')
                ->whereDate('expiry_date', '<', now())->count(),
            'expiring_soon' => EmployeeDocument::whereNotNull('expiry_date')
                ->whereDate('expiry_date', '>', now())
                ->whereDate('expiry_date', '<=', now()->addDays(30))->count(),
        ];

        return view('hr.documents.index', compact(
            'documents',
            'employees',
            'documentTypes',
            'stats'
        ));
    }

    /**
     * Store a new employee document
     */
    public function store(FileUploadRequest $request, FileSecurityService $securityService): JsonResponse
    {
        $request->validate([
            'employee_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'document_type' => 'required|string',
            'description' => 'nullable|string',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:issue_date',
        ]);

        try {
            $file = $request->file('file');
            
            // Additional security validation
            $validation = $securityService->validateFile($file, 'document');
            if (!$validation['valid']) {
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

            if (!$storeResult['success']) {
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
            $document->logAction('uploaded', 'Document uploaded by ' . Auth::user()->name);

            return response()->json([
                'success' => true,
                'message' => 'تم رفع المستند بنجاح',
                'document' => $document->load(['employee', 'uploadedBy']),
            ]);
        } catch (\Exception $e) {
            \Log::error('Employee document upload error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء رفع المستند',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get document details with audit log
     */
    public function show(EmployeeDocument $document): JsonResponse
    {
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
        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'document_type' => 'sometimes|required|string',
            'description' => 'nullable|string',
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
                'message' => 'تم تحديث المستند بنجاح',
                'document' => $document->load(['employee', 'uploadedBy', 'reviewedBy']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تحديث المستند',
            ], 500);
        }
    }

    /**
     * Approve document
     */
    public function approve(EmployeeDocument $document): JsonResponse
    {
        try {
            $document->update([
                'status' => 'approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);

            // Log the approval
            $document->logAction('approved', 'Document approved by ' . Auth::user()->name);

            return response()->json([
                'success' => true,
                'message' => 'تم قبول المستند بنجاح',
                'document' => $document->load(['employee', 'uploadedBy', 'reviewedBy']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء قبول المستند',
            ], 500);
        }
    }

    /**
     * Reject document
     */
    public function reject(Request $request, EmployeeDocument $document): JsonResponse
    {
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
            $document->logAction('rejected', 'Document rejected by ' . Auth::user()->name . '. Reason: ' . $request->reason);

            return response()->json([
                'success' => true,
                'message' => 'تم رفض المستند',
                'document' => $document->load(['employee', 'uploadedBy', 'reviewedBy']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء رفض المستند',
            ], 500);
        }
    }

    /**
     * Grant access to user by email
     */
    public function grantAccess(Request $request, EmployeeDocument $document): JsonResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'permission' => 'required|in:view,edit,delete',
        ]);

        try {
            $user = User::where('email', $request->email)->firstOrFail();

            // Check if user already has access
            $existingAccess = $document->accessPermissions()
                ->where('user_id', $user->id)
                ->where('permission', $request->permission)
                ->exists();

            if ($existingAccess) {
                return response()->json([
                    'success' => false,
                    'message' => 'المستخدم لديه صلاحية بالفعل',
                ], 400);
            }

            $document->grantAccess($user->id, $request->permission);

            return response()->json([
                'success' => true,
                'message' => 'تم منح الصلاحية بنجاح',
                'access' => $document->accessPermissions()->with('user')->get(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء منح الصلاحية',
            ], 500);
        }
    }

    /**
     * Revoke access from user
     */
    public function revokeAccess(Request $request, EmployeeDocument $document): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'permission' => 'nullable|in:view,edit,delete',
        ]);

        try {
            $document->revokeAccess($request->user_id, $request->permission);

            return response()->json([
                'success' => true,
                'message' => 'تم إلغاء الصلاحية بنجاح',
                'access' => $document->accessPermissions()->with('user')->get(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إلغاء الصلاحية',
            ], 500);
        }
    }

    /**
     * Get audit logs for document
     */
    public function logs(EmployeeDocument $document): JsonResponse
    {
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
        // Check if user has access
        if (!$document->userHasAccess(Auth::id(), 'view')) {
            abort(403, 'ليس لديك صلاحية لتحميل هذا المستند');
        }

        if (!Storage::disk('private')->exists($document->file_path)) {
            abort(404, 'الملف غير موجود');
        }

        // Log the download
        $document->logAction('downloaded', 'Document downloaded by ' . Auth::user()->name);

        // Sanitize filename before download
        $safeFilename = $securityService->sanitizeFilename($document->file_name);

        return Storage::disk('private')->download(
            $document->file_path,
            $safeFilename
        );
    }

    /**
     * Delete document
     */
    public function destroy(EmployeeDocument $document): JsonResponse
    {
        try {
            // Delete file from storage
            if (Storage::disk('private')->exists($document->file_path)) {
                Storage::disk('private')->delete($document->file_path);
            }

            // Log before deletion
            $document->logAction('deleted', 'Document deleted by ' . Auth::user()->name);

            // Soft delete
            $document->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف المستند بنجاح',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء حذف المستند',
            ], 500);
        }
    }
}
