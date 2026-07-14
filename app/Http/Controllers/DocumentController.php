<?php

namespace App\Http\Controllers;

use App\Http\Requests\FileUploadRequest;
use App\Models\Document;
use App\Models\DocumentFolder;
use App\Models\DocumentLog;
use App\Services\FileSecurityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    /**
     * Display a listing of the user's documents.
     */
    public function index()
    {
        $user = Auth::user();

        // Admin users should not have personal document uploads (unless they are super-admin).
        // Redirect them to employee documents management.
        if ($user && $user->hasRole('admin') && !$user->hasRole('super-admin')) {
            return redirect()->route('dashboard.employee-documents.index');
        }

        // Get or create "Documents" folder
        $documentsFolder = DocumentFolder::where('user_id', $user->id)
            ->where('is_system', true)
            ->first();

        if (!$documentsFolder) {
            $documentsFolder = DocumentFolder::create([
                'user_id' => $user->id,
                'name' => ['en' => 'Documents', 'ar' => 'المستندات'],
                'is_system' => true,
                'created_by' => $user->id,
                'description' => ['en' => __('profile.auto_created_docs_folder'), 'ar' => __('profile.auto_created_docs_folder')],
                'color' => '#00838f',
            ]);
        }

        // Get user's documents ONLY from Documents folder, grouped by category
        $documents = Document::where('user_id', $user->id)
            ->where('folder_id', $documentsFolder->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('category');

        return view('documents.my-documents', [
            'documents' => $documents,
        ]);
    }

    /**
     * Get document details
     */
    public function show(Document $document): JsonResponse
    {
        // Check if user has access (owner or HR/Admin of same company)
        if (!$this->canAccess($document)) {
            return response()->json([
                'success' => false,
                'message' => __('profile.unauthorized'),
            ], 403);
        }

        return response()->json([
            'success' => true,
            'document' => [
                'id' => $document->id,
                'name' => $document->getTranslations('name'),
                'file_name' => $document->file_name,
                'description' => $document->getTranslations('description'),
                'category' => $document->category,
                'category_label' => $document->category_label,
                'file_type' => $document->file_type,
                'file_size' => $document->file_size_formatted,
                'created_at' => $document->created_at->format('Y/m/d H:i'),
                'updated_at' => $document->updated_at->format('Y/m/d H:i'),
            ],
        ]);
    }

    /**
     * Store a newly uploaded document.
     */
    public function store(FileUploadRequest $request, FileSecurityService $securityService): JsonResponse
    {
        if (Auth::user()?->hasRole(['admin', 'super-admin'])) {
            return response()->json([
                'success' => false,
                'message' => __('profile.unauthorized'),
            ], 403);
        }

        $request->merge(['category' => $request->input('category', 'document')]);

        try {
            $file = $request->file('file');
            $user = Auth::user();

            // Additional security validation
            $validation = $securityService->validateFile($file, 'document');
            if (! $validation['valid']) {
                return response()->json([
                    'success' => false,
                    'message' => $validation['error'],
                ], 422);
            }

            // Get or create "Documents" folder in File Manager
            $documentsFolder = DocumentFolder::where('user_id', $user->id)
                ->where('is_system', true)
                ->first();

            if (!$documentsFolder) {
                $documentsFolder = DocumentFolder::create([
                    'user_id' => $user->id,
                    'name' => ['en' => 'Documents', 'ar' => 'المستندات'],
                    'is_system' => true,
                    'created_by' => $user->id,
                    'description' => ['en' => __('profile.auto_created_docs_folder'), 'ar' => __('profile.auto_created_docs_folder')],
                    'color' => '#00838f',
                ]);
            }

            // Securely store file
            $storeResult = $securityService->secureStore(
                $file,
                'documents/'.$user->id,
                'private' // Store in private disk for security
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

            // Create document record linked to Documents folder
            $document = Document::create([
                'user_id' => $user->id,
                'folder_id' => $documentsFolder->id,
                'uploaded_by' => $user->id,
                'name' => $request->input('title'), // it's already an array from request
                'file_name' => $securityService->sanitizeFilename($metadata['original_name']),
                'description' => $request->input('description'),
                'file_path' => $path,
                'file_type' => strtolower($metadata['extension']),
                'file_size' => $metadata['size'],
                'mime_type' => $metadata['mime_type'],
                'category' => $request->input('category', 'other'),
            ]);

            // Log the upload
            $document->logAction('created', 'Document uploaded by '.$user->name);

            return response()->json([
                'success' => true,
                'message' => __('profile.document_uploaded'),
                'document' => [
                    'id' => $document->id,
                    'title' => $document->name,
                    'file_name' => $document->file_name,
                    'file_type' => $document->file_type,
                    'file_size' => $document->file_size_formatted,
                    'file_icon' => $document->file_icon,
                    'file_icon_color' => $document->file_icon_color,
                    'category' => $document->category,
                    'category_label' => $document->category_label,
                    'created_at' => $document->created_at->format('d/m/Y'),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Document upload error: '.$e->getMessage(), [
                'user_id' => Auth::id(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => __('profile.document_upload_error').': '.$e->getMessage(),
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error',
            ], 500);
        }
    }

    /**
     * Download a document.
     */
    public function download(Document $document, FileSecurityService $securityService): StreamedResponse
    {
        // Check if user has access (owner or HR/Admin of same company)
        if (!$this->canAccess($document)) {
            abort(403, __('profile.unauthorized'));
        }

        // Try both disks (for backward compatibility)
        $disk = Storage::disk('private')->exists($document->file_path) ? 'private' : 'public';

        if (! Storage::disk($disk)->exists($document->file_path)) {
            abort(404, __('profile.file_not_found'));
        }

        // Log the download
        $document->logAction('downloaded', 'Document downloaded by '.Auth::user()->name);

        // Sanitize filename before download, fallback to name or basename if file_name is null
        $safeFilename = $securityService->sanitizeFilename($document->file_name ?? $document->name ?? basename($document->file_path));

        return Storage::disk($disk)->download(
            $document->file_path,
            $safeFilename
        );
    }

    /**
     * Delete a document.
     */
    public function destroy(Document $document): JsonResponse
    {
        // Check if user has access
        if (!$this->canAccess($document)) {
            return response()->json([
                'success' => false,
                'message' => __('profile.unauthorized'),
            ], 403);
        }

        try {
            // Log before deletion
            $document->logAction('deleted', 'Document deleted by '.Auth::user()->name);

            // Delete file from storage (try both disks)
            if (Storage::disk('private')->exists($document->file_path)) {
                Storage::disk('private')->delete($document->file_path);
            } elseif (Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            // Delete database record
            $document->delete();

            return response()->json([
                'success' => true,
                'message' => __('profile.document_deleted'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('profile.document_delete_error'),
            ], 500);
        }
    }

    /**
     * Update document details.
     */
    public function update(Request $request, Document $document): JsonResponse
    {
        // Check if user has access
        if (!$this->canAccess($document)) {
            return response()->json([
                'success' => false,
                'message' => __('profile.unauthorized'),
            ], 403);
        }

        $request->validate([
            'title' => 'required|array',
            'title.en' => 'required|string|max:255',
            'title.ar' => 'required|string|max:255',
            'category' => 'required|in:cv,certificate,contract,id,passport,training,other',
            'description' => 'nullable|array',
            'description.en' => 'nullable|string|max:1000',
            'description.ar' => 'nullable|string|max:1000',
        ]);

        try {
            // Store old values for logging
            $oldValues = [
                'name' => $document->name,
                'category' => $document->category,
                'description' => $document->description,
            ];

            // Update document
            $document->update([
                'name' => $request->title,
                'category' => $request->category,
                'description' => $request->description,
            ]);

            // Store new values for logging
            $newValues = [
                'name' => $document->name,
                'category' => $document->category,
                'description' => $document->description,
            ];

            // Log the update
            $document->logAction('updated', 'Document updated by '.Auth::user()->name, $oldValues, $newValues);

            return response()->json([
                'success' => true,
                'message' => __('profile.document_updated'),
                'document' => [
                    'id' => $document->id,
                    'name' => $document->getTranslations('name'),
                    'category' => $document->category,
                    'category_label' => $document->category_label,
                    'description' => $document->getTranslations('description'),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('profile.document_update_error'),
            ], 500);
        }
    }

    /**
     * Replace document file with new version.
     */
    public function replace(Request $request, Document $document): JsonResponse
    {
        // Check if user has access
        if (!$this->canAccess($document)) {
            return response()->json([
                'success' => false,
                'message' => __('profile.unauthorized'),
            ], 403);
        }

        $request->validate([
            'file' => [
                'required',
                'file',
                'max:10240', // 10MB
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,gif,webp,txt,zip,rar',
            ],
            'change_notes' => 'nullable|string|max:500',
        ]);

        try {
            $file = $request->file('file');
            $user = Auth::user();

            // Store old values for logging
            $oldValues = [
                'file_name' => $document->file_name,
                'file_path' => $document->file_path,
                'file_size' => $document->file_size,
                'version' => $document->version,
            ];

            // Create new version of the document
            $newVersion = $document->version + 1;

            // Generate unique filename
            $fileName = Str::uuid().'.'.$file->getClientOriginalExtension();

            // Store new file
            $path = $file->storeAs(
                'documents/'.$user->id,
                $fileName,
                'public'
            );

            // Update document record
            $document->update([
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => strtolower($file->getClientOriginalExtension()),
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'version' => $newVersion,
            ]);

            // Store new values for logging
            $newValues = [
                'file_name' => $document->file_name,
                'file_path' => $document->file_path,
                'file_size' => $document->file_size,
                'version' => $document->version,
            ];

            // Log the replacement
            $changeNotes = $request->change_notes ? ' - '.$request->change_notes : '';
            $document->logAction(
                'replaced',
                'File replaced by '.$user->name.' (v'.$oldValues['version'].' → v'.$newVersion.')'.$changeNotes,
                $oldValues,
                $newValues
            );

            // Delete old file (optional - you might want to keep it for version history)
            if (Storage::disk('public')->exists($oldValues['file_path'])) {
                Storage::disk('public')->delete($oldValues['file_path']);
            }

            return response()->json([
                'success' => true,
                'message' => __('profile.file_replaced'),
                'document' => [
                    'id' => $document->id,
                    'name' => $document->name,
                    'file_name' => $document->file_name,
                    'version' => $document->version,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Document replace error: '.$e->getMessage(), [
                'user_id' => Auth::id(),
                'document_id' => $document->id,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => __('profile.replace_error'),
            ], 500);
        }
    }

    /**
     * HR: View all document logs (audit trail)
     */
    public function hrLogs(Request $request)
    {
        // Get all document logs with relationships
        $query = DocumentLog::with(['document', 'user'])
            ->orderBy('created_at', 'desc');

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->paginate(50);
        $users = \App\Models\User::select('id', 'name')->orderBy('name')->get();

        return view('hr.document-logs', compact('logs', 'users'));
    }

    /**
     * Get document logs as JSON for modal
     */
    public function logs(Document $document): JsonResponse
    {
        if (!$this->canAccess($document)) {
            return response()->json([
                'success' => false,
                'message' => __('profile.unauthorized'),
            ], 403);
        }

        $logs = DocumentLog::where('document_id', $document->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function (\App\Models\DocumentLog $log) {
                return [
                    'id' => $log->id,
                    'action' => $log->action,
                    'action_description' => $log->action_description,
                    'description' => $log->description,
                    'user' => $log->user ? ['name' => $log->user->name] : null,
                    'created_at' => $log->created_at->toISOString(),
                ];
            });

        return response()->json([
            'success' => true,
            'logs' => $logs,
        ]);
    }

    /**
     * Approve a regular document (HR action)
     */
    public function approve(Document $document): JsonResponse
    {
        if (!$this->canAccess($document)) {
            return response()->json(['success' => false, 'message' => __('profile.unauthorized')], 403);
        }

        $document->update([
            'status' => 'approved',
            'rejection_reason' => null
        ]);

        $document->logAction('approved', 'Document approved by ' . Auth::user()->name);

        return response()->json([
            'success' => true,
            'message' => 'تم قبول المستند بنجاح',
            'status' => 'approved'
        ]);
    }

    /**
     * Reject a regular document (HR action)
     */
    public function reject(Request $request, Document $document): JsonResponse
    {
        if (!$this->canAccess($document)) {
            return response()->json(['success' => false, 'message' => __('profile.unauthorized')], 403);
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:1000'
        ]);

        $document->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason
        ]);

        $document->logAction('rejected', 'Document rejected by ' . Auth::user()->name . '. Reason: ' . $request->rejection_reason);

        return response()->json([
            'success' => true,
            'message' => 'تم رفض المستند بنجاح',
            'status' => 'rejected'
        ]);
    }

    /**
     * Analyze a regular document with AI
     */
    public function analyzeResume(Request $request, Document $document): JsonResponse
    {
        if (!$this->canAccess($document)) {
            return response()->json(['success' => false, 'message' => __('profile.unauthorized')], 403);
        }

        if (!in_array(strtolower($document->file_type), ['pdf', 'doc', 'docx'])) {
            return response()->json([
                'success' => false,
                'message' => 'يمكن تحليل السير الذاتية (CVs) من نوع PDF أو DOC أو DOCX فقط.'
            ], 422);
        }

        try {
            $disk = Storage::disk('private')->exists($document->file_path) ? 'private' : 'public';
            if (!Storage::disk($disk)->exists($document->file_path)) {
                return response()->json([
                    'success' => false,
                    'message' => 'الملف غير موجود.'
                ], 404);
            }

            $user = Auth::user();
            $jobTitle = trim((string)$request->input('target_position', ''));

            if ($jobTitle === '') {
                $job = \App\Models\N8nJob::firstOrCreate(
                    ['title' => 'تقييم عام للقدرات'],
                    [
                        'company_id' => $user->company_id ?? 1,
                        'description' => 'تحليل عام للسيرة الذاتية لتقييم مهارات الموظف أو المتقدم بشكل شامل دون التقيد بوظيفة محددة.',
                        'requirements' => 'لا توجد متطلبات محددة، قم بتقييم عام لنقاط القوة والضعف.',
                        'status' => 'active'
                    ]
                );
            } else {
                $job = \App\Models\N8nJob::where('title', 'like', "%{$jobTitle}%")->first() 
                    ?? \App\Models\N8nJob::firstOrCreate(
                        ['title' => $jobTitle],
                        [
                            'company_id' => $user->company_id ?? 1,
                            'description' => "الوظيفة: {$jobTitle}",
                            'requirements' => 'لا توجد متطلبات محددة',
                            'status' => 'active'
                        ]
                    );
            }

            $fileContent = Storage::disk($disk)->get($document->file_path);
            $extension = strtolower($document->file_type);
            $publicResumePath = 'resumes/user-doc-'.$document->id.'-'.\Illuminate\Support\Str::uuid().'.'.$extension;
            Storage::disk('public')->put($publicResumePath, $fileContent);

            $applicant = \App\Models\Applicant::updateOrCreate(
                [
                    'company_id' => $user->company_id ?? 1,
                    'email' => $user->email,
                    'position' => $job->title,
                    'source' => 'user_document',
                ],
                [
                    'name' => $user->name,
                    'phone' => $user->phone ?? '',
                    'resume_path' => $publicResumePath,
                    'status' => 'reviewing',
                    'applied_at' => now(),
                    'notes' => 'Generated from user document #'.$document->id,
                ]
            );

            $webhookUrl = config('n8n.webhook_url');

            try {
                \Illuminate\Support\Facades\Http::timeout(10)
                    ->connectTimeout(5)
                    ->attach('resume', $fileContent, basename($publicResumePath))
                    ->post($webhookUrl, [
                        'job_id' => $job->id,
                        'job_position' => $job->title,
                        'applicant_id' => $applicant->id,
                        'company_id' => $applicant->company_id,
                        'full_name' => $applicant->name,
                        'phone' => $applicant->phone ?: $applicant->email,
                        'email' => $applicant->email,
                        'source' => 'user_document',
                        'document_id' => $document->id,
                    ]);
            } catch (\Exception $e) {
                Log::info('n8n document analysis request timed out or failed (expected - processing in background)', [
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
            Log::error('AI Analysis failed for regular document: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'فشل تحليل السيرة الذاتية: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check if the authenticated user has access to the document
     */
    private function canAccess(Document $document): bool
    {
        $user = Auth::user();
        if (!$user) return false;

        // Owner always has access
        if ($document->user_id === $user->id) {
            return true;
        }

        // HR, Admin, Super Admin can access if they are in the same company
        if ($user->hasRole(['hr', 'admin', 'super-admin'])) {
            $documentOwner = \App\Models\User::find($document->user_id);
            if ($documentOwner && $documentOwner->company_id === $user->company_id) {
                return true;
            }
        }

        return false;
    }
}
