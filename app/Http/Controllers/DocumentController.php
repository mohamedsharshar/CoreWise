<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentFolder;
use App\Models\DocumentLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Services\FileSecurityService;
use App\Http\Requests\FileUploadRequest;

class DocumentController extends Controller
{
    /**
     * Display a listing of the user's documents.
     */
    public function index()
    {
        $user = Auth::user();

        // Admin users should not have personal document uploads.
        // Redirect them to employee documents management.
        if ($user?->hasRole(['admin', 'super-admin'])) {
            return redirect()->route('dashboard.employee-documents.index');
        }

        // Get or create "Documents" folder
        $documentsFolder = DocumentFolder::firstOrCreate(
            [
                'user_id' => $user->id,
                'name' => 'Documents',
                'is_system' => true,
            ],
            [
                'created_by' => $user->id,
                'description' => __('profile.auto_created_docs_folder'),
                'color' => '#00838f',
            ]
        );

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
        if (Auth::user()?->hasRole(['admin', 'super-admin'])) {
            return response()->json([
                'success' => false,
                'message' => __('profile.unauthorized'),
            ], 403);
        }

        // Check if user owns the document
        if ($document->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => __('profile.unauthorized'),
            ], 403);
        }

        return response()->json([
            'success' => true,
            'document' => [
                'id' => $document->id,
                'name' => $document->name,
                'file_name' => $document->file_name,
                'description' => $document->description,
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
            if (!$validation['valid']) {
                return response()->json([
                    'success' => false,
                    'message' => $validation['error'],
                ], 422);
            }

            // Get or create "Documents" folder in File Manager
            $documentsFolder = DocumentFolder::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'name' => 'Documents',
                    'is_system' => true,
                ],
                [
                    'created_by' => $user->id,
                    'description' => __('profile.auto_created_docs_folder'),
                    'color' => '#00838f',
                ]
            );

            // Securely store file
            $storeResult = $securityService->secureStore(
                $file,
                'documents/' . $user->id,
                'private' // Store in private disk for security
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

            // Create document record linked to Documents folder
            $document = Document::create([
                'user_id' => $user->id,
                'folder_id' => $documentsFolder->id,
                'uploaded_by' => $user->id,
                'name' => $request->title,
                'file_name' => $securityService->sanitizeFilename($metadata['original_name']),
                'description' => $request->description,
                'file_path' => $path,
                'file_type' => strtolower($metadata['extension']),
                'file_size' => $metadata['size'],
                'mime_type' => $metadata['mime_type'],
                'category' => $request->input('category', 'other'),
            ]);

            // Log the upload
            $document->logAction('created', 'Document uploaded by ' . $user->name);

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
            Log::error('Document upload error: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => __('profile.document_upload_error') . ': ' . $e->getMessage(),
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error',
            ], 500);
        }
    }

    /**
     * Download a document.
     */
    public function download(Document $document, FileSecurityService $securityService): StreamedResponse
    {
        if (Auth::user()?->hasRole(['admin', 'super-admin'])) {
            abort(403, __('profile.unauthorized'));
        }

        // Check if user owns the document
        if ($document->user_id !== Auth::id()) {
            abort(403, __('profile.unauthorized'));
        }

        // Try both disks (for backward compatibility)
        $disk = Storage::disk('private')->exists($document->file_path) ? 'private' : 'public';

        if (!Storage::disk($disk)->exists($document->file_path)) {
            abort(404, __('profile.file_not_found'));
        }

        // Log the download
        $document->logAction('downloaded', 'Document downloaded by ' . Auth::user()->name);

        // Sanitize filename before download
        $safeFilename = $securityService->sanitizeFilename($document->file_name);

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
        if (Auth::user()?->hasRole(['admin', 'super-admin'])) {
            return response()->json([
                'success' => false,
                'message' => __('profile.unauthorized'),
            ], 403);
        }

        // Check if user owns the document
        if ($document->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => __('profile.unauthorized'),
            ], 403);
        }

        try {
            // Log before deletion
            $document->logAction('deleted', 'Document deleted by ' . Auth::user()->name);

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
        if (Auth::user()?->hasRole(['admin', 'super-admin'])) {
            return response()->json([
                'success' => false,
                'message' => __('profile.unauthorized'),
            ], 403);
        }

        // Check if user owns the document
        if ($document->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => __('profile.unauthorized'),
            ], 403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:cv,certificate,contract,id,passport,training,other',
            'description' => 'nullable|string|max:1000',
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
            $document->logAction('updated', 'Document updated by ' . Auth::user()->name, $oldValues, $newValues);

            return response()->json([
                'success' => true,
                'message' => __('profile.document_updated'),
                'document' => [
                    'id' => $document->id,
                    'name' => $document->name,
                    'category' => $document->category,
                    'category_label' => $document->category_label,
                    'description' => $document->description,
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
        if (Auth::user()?->hasRole(['admin', 'super-admin'])) {
            return response()->json([
                'success' => false,
                'message' => __('profile.unauthorized'),
            ], 403);
        }

        // Check if user owns the document
        if ($document->user_id !== Auth::id()) {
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
            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

            // Store new file
            $path = $file->storeAs(
                'documents/' . $user->id,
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
            $changeNotes = $request->change_notes ? ' - ' . $request->change_notes : '';
            $document->logAction(
                'replaced',
                'File replaced by ' . $user->name . ' (v' . $oldValues['version'] . ' → v' . $newVersion . ')' . $changeNotes,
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
            Log::error('Document replace error: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'document_id' => $document->id,
                'trace' => $e->getTraceAsString()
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
}
