<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentFolder;
use App\Services\CodeExecutionService;
use App\Http\Requests\DocumentFolder\StoreFolderRequest;
use App\Http\Requests\DocumentFolder\UpdateFolderRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentFolderController extends Controller
{
    private function canManageCompanyDocuments(): bool
    {
        $user = Auth::user();

        return (bool) ($user?->hasRole(['hr', 'file_manager']) ?? false);
    }

    private function ensureSameCompanyUser(?\App\Models\User $owner): void
    {
        $current = Auth::user();
        if (! $owner || ! $current || empty($current->company_id) || $owner->company_id !== $current->company_id) {
            abort(403, __('documents.unauthorized'));
        }
    }

    private function canAccessFolder(DocumentFolder $folder): bool
    {
        if ($this->canManageCompanyDocuments()) {
            $this->ensureSameCompanyUser($folder->user);

            return true;
        }

        return $folder->user_id === Auth::id()
            || $folder->accessPermissions()->where('user_id', Auth::id())->exists();
    }

    private function canAccessDocument(Document $document): bool
    {
        if ($this->canManageCompanyDocuments()) {
            $this->ensureSameCompanyUser($document->user);

            return true;
        }

        return $document->user_id === Auth::id()
            || $document->accessPermissions()->where('user_id', Auth::id())->exists();
    }

    private function canEditFolder(DocumentFolder $folder): bool
    {
        if ($this->canManageCompanyDocuments()) {
            $this->ensureSameCompanyUser($folder->user);

            return true;
        }

        return $folder->user_id === Auth::id();
    }

    private function canEditDocument(Document $document): bool
    {
        if ($this->canManageCompanyDocuments()) {
            $this->ensureSameCompanyUser($document->user);

            return true;
        }

        return $document->user_id === Auth::id();
    }

    /**
     * Display the documents page.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $folderId = $request->get('folder');
        $sort = $request->get('sort', 'newest'); // Default sort
        $currentFolder = null;
        $breadcrumbs = [];

        $canManageCompanyDocs = $this->canManageCompanyDocuments();

        if ($folderId) {
            if ($canManageCompanyDocs) {
                // HR/File manager can access any folder in the same company
                $currentFolder = DocumentFolder::whereHas('user', function ($q) use ($user) {
                    $q->where('company_id', $user->company_id);
                })->findOrFail($folderId);
            } else {
                $currentFolder = DocumentFolder::where('user_id', $user->id)
                    ->orWhereHas('accessPermissions', function ($q) use ($user) {
                        $q->where('user_id', $user->id);
                    })
                    ->findOrFail($folderId);
            }
            $breadcrumbs = $currentFolder->breadcrumbs;
        }

        // Determine sort order
        $sortColumn = 'created_at';
        $sortDirection = 'desc';

        switch ($sort) {
            case 'oldest':
                $sortColumn = 'created_at';
                $sortDirection = 'asc';
                break;
            case 'name':
                $sortColumn = 'name';
                $sortDirection = 'asc';
                break;
            case 'newest':
            default:
                $sortColumn = 'created_at';
                $sortDirection = 'desc';
                break;
        }

        // Get folders - owned by user OR user has access to OR all if HR/File manager
        $foldersQuery = DocumentFolder::with('user');

        if (! $canManageCompanyDocs) {
            $foldersQuery->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhereHas('accessPermissions', function ($q) use ($user) {
                        $q->where('user_id', $user->id);
                    });
            });
        } else {
            // HR/File manager can see all folders in the same company
            $foldersQuery->whereHas('user', function ($q) use ($user) {
                $q->where('company_id', $user->company_id);
            });
        }

        $folders = $foldersQuery->where('parent_id', $folderId)
            ->orderBy('is_system', 'desc')
            ->orderBy($sortColumn, $sortDirection)
            ->get();

        // Get documents - owned by user OR user has access to OR all if HR/File manager
        $documentsQuery = Document::query();

        if (! $canManageCompanyDocs) {
            $documentsQuery->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhereHas('accessPermissions', function ($q) use ($user) {
                        $q->where('user_id', $user->id);
                    });
            });
        } else {
            // HR/File manager can see all documents in the same company
            $documentsQuery->whereHas('user', function ($q) use ($user) {
                $q->where('company_id', $user->company_id);
            });
        }

        $documents = $documentsQuery->where('folder_id', $folderId)
            ->orderBy($sortColumn, $sortDirection)
            ->get();

        // Get uncategorized files count
        $uncategorizedQuery = Document::query();

        if (! $canManageCompanyDocs) {
            $uncategorizedQuery->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhereHas('accessPermissions', function ($q) use ($user) {
                        $q->where('user_id', $user->id);
                    });
            });
        } else {
            // HR/File manager can see all uncategorized documents in the same company
            $uncategorizedQuery->whereHas('user', function ($q) use ($user) {
                $q->where('company_id', $user->company_id);
            });
        }

        $uncategorizedCount = $uncategorizedQuery->whereNull('folder_id')->count();

        return view('file-manager.index', compact(
            'folders',
            'documents',
            'currentFolder',
            'breadcrumbs',
            'uncategorizedCount',
            'sort'
        ));
    }

    /**
     * Store a new folder.
     */
    public function store(StoreFolderRequest $request): JsonResponse
    {
        $data = $request->validated();

        try {
            $user = Auth::user();

            // Verify parent belongs to user
            if ($request->parent_id) {
                if ($this->canManageCompanyDocuments()) {
                    $parent = DocumentFolder::whereHas('user', function ($q) use ($user) {
                        $q->where('company_id', $user->company_id);
                    })->findOrFail($request->parent_id);
                } else {
                    $parent = DocumentFolder::where('user_id', $user->id)
                        ->findOrFail($request->parent_id);
                }
            }

            $folderOwnerId = $user->id;
            if (! empty($parent) && $this->canManageCompanyDocuments()) {
                $folderOwnerId = $parent->user_id;
            }

            $folder = DocumentFolder::create([
                'user_id' => $folderOwnerId,
                'parent_id' => $request->parent_id,
                'created_by' => $user->id,
                'name' => $request->name,
                'description' => $request->description,
                'color' => $request->color ?? '#00838f',
            ]);

            return response()->json([
                'success' => true,
                'message' => __('documents.folder_created'),
                'folder' => [
                    'id' => $folder->id,
                    'name' => $folder->name,
                    'color' => $folder->color,
                    'total_files' => 0,
                    'formatted_size' => '0 B',
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('documents.folder_create_error'),
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a folder.
     */
    public function update(UpdateFolderRequest $request, DocumentFolder $folder): JsonResponse
    {
        if (! $this->canEditFolder($folder)) {
            return response()->json([
                'success' => false,
                'message' => __('documents.unauthorized'),
            ], 403);
        }

        if ($folder->is_system) {
            return response()->json([
                'success' => false,
                'message' => __('documents.cannot_edit_system_folder'),
            ], 403);
        }

        $data = $request->validated();

        try {
            $folder->update([
                'name' => $request->name,
                'description' => $request->description,
                'color' => $request->color ?? $folder->color,
            ]);

            return response()->json([
                'success' => true,
                'message' => __('documents.folder_updated'),
                'folder' => [
                    'id' => $folder->id,
                    'name' => $folder->name,
                    'description' => $folder->description,
                    'color' => $folder->color,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('documents.folder_update_error'),
            ], 500);
        }
    }

    /**
     * Delete a folder.
     */
    public function destroy(DocumentFolder $folder): JsonResponse
    {
        if (! $this->canEditFolder($folder)) {
            return response()->json([
                'success' => false,
                'message' => __('documents.unauthorized'),
            ], 403);
        }

        if ($folder->is_system) {
            return response()->json([
                'success' => false,
                'message' => __('documents.cannot_delete_system_folder'),
            ], 403);
        }

        try {
            // Delete all documents in folder
            foreach ($folder->documents as $document) {
                if (Storage::disk('public')->exists($document->file_path)) {
                    Storage::disk('public')->delete($document->file_path);
                }
                $document->delete();
            }

            // Recursively delete child folders
            foreach ($folder->children as $child) {
                $this->destroy($child);
            }

            $folder->delete();

            return response()->json([
                'success' => true,
                'message' => __('documents.folder_deleted'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('documents.folder_delete_error'),
            ], 500);
        }
    }

    /**
     * Get folder details for sidebar.
     */
    public function show(DocumentFolder $folder): JsonResponse
    {
        if (! $this->canAccessFolder($folder)) {
            return response()->json([
                'success' => false,
                'message' => __('documents.unauthorized'),
            ], 403);
        }

        return response()->json([
            'success' => true,
            'folder' => [
                'id' => $folder->id,
                'name' => $folder->name,
                'description' => $folder->description,
                'color' => $folder->color,
                'total_files' => $folder->total_files,
                'formatted_size' => $folder->formatted_size,
                'file_types' => $folder->file_types,
                'created_by' => $folder->creator->name ?? 'Unknown',
                'created_at' => $folder->created_at->format('Y/m/d'),
                'is_system' => $folder->is_system,
                'is_owner' => $folder->user_id === Auth::id(),
            ],
        ]);
    }

    /**
     * Upload document to folder.
     */
    public function uploadDocument(Request $request): JsonResponse
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                'max:10240', // 10MB
            ],
            'folder_id' => 'nullable|exists:document_folders,id',
            'title.ar' => 'nullable|string|max:255',
            'title.en' => 'nullable|string|max:255',
            'description.ar' => 'nullable|string|max:1000',
            'description.en' => 'nullable|string|max:1000',
        ]);

        try {
            $file = $request->file('file');
            $user = Auth::user();

            // Verify folder belongs to user
            if ($request->folder_id) {
                if ($this->canManageCompanyDocuments()) {
                    $folder = DocumentFolder::with('user')
                        ->whereHas('user', function ($q) use ($user) {
                            $q->where('company_id', $user->company_id);
                        })->findOrFail($request->folder_id);
                } else {
                    $folder = DocumentFolder::with('user')
                        ->where('user_id', $user->id)
                        ->findOrFail($request->folder_id);
                }
            } else {
                if ($this->canManageCompanyDocuments()) {
                    return response()->json([
                        'success' => false,
                        'message' => __('documents.unauthorized'),
                    ], 422);
                }
            }

            // Generate unique filename
            $fileName = Str::uuid().'.'.$file->getClientOriginalExtension();

            // Store file
            $path = $file->storeAs(
                'documents/'.$user->id,
                $fileName,
                'public'
            );

            // Create document record
            $ownerId = $user->id;
            if (! empty($folder) && $this->canManageCompanyDocuments()) {
                $ownerId = $folder->user_id;
            }

            $document = Document::create([
                'user_id' => $ownerId,
                'folder_id' => $request->folder_id,
                'name' => [
                    'en' => $request->input('title.en') ?? $file->getClientOriginalName(),
                    'ar' => $request->input('title.ar') ?? $file->getClientOriginalName(),
                ],
                'description' => [
                    'en' => $request->input('description.en'),
                    'ar' => $request->input('description.ar'),
                ],
                'file_path' => $path,
                'file_type' => strtolower($file->getClientOriginalExtension()),
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'category' => 'other',
            ]);

            return response()->json([
                'success' => true,
                'message' => __('documents.file_uploaded'),
                'document' => [
                    'id' => $document->id,
                    'title' => $document->name,
                    'file_name' => $document->name,
                    'file_type' => $document->file_type,
                    'file_size' => $document->file_size_formatted,
                    'file_icon' => $document->file_icon,
                    'file_icon_color' => $document->file_icon_color,
                    'created_at' => $document->created_at->format('Y/m/d'),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Document upload error: '.$e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => __('documents.file_upload_error'),
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error',
            ], 500);
        }
    }

    /**
     * Get document details for sidebar.
     */
    public function showDocument(Document $document): JsonResponse
    {
        if (! $this->canAccessDocument($document)) {
            return response()->json([
                'success' => false,
                'message' => __('documents.unauthorized'),
            ], 403);
        }

        return response()->json([
            'success' => true,
            'document' => [
                'id' => $document->id,
                'title' => $document->name,
                'file_name' => $document->name,
                'description' => $document->description,
                'file_type' => $document->file_type,
                'file_size' => $document->file_size_formatted,
                'file_icon' => $document->file_icon,
                'file_icon_color' => $document->file_icon_color,
                'uploaded_by' => $document->user->name ?? 'Unknown',
                'created_at' => $document->created_at->format('Y/m/d'),
                'is_owner' => $document->user_id === Auth::id(),
            ],
        ]);
    }

    /**
     * Move document to folder.
     */
    public function moveDocument(Request $request, Document $document): JsonResponse
    {
        if (! $this->canEditDocument($document)) {
            return response()->json([
                'success' => false,
                'message' => __('documents.unauthorized'),
            ], 403);
        }

        $request->validate([
            'folder_id' => 'nullable|exists:document_folders,id',
        ]);

        try {
            // Verify folder belongs to user
            if ($request->folder_id) {
                if ($this->canManageCompanyDocuments()) {
                    DocumentFolder::whereHas('user', function ($q) {
                        $q->where('company_id', Auth::user()->company_id);
                    })->findOrFail($request->folder_id);
                } else {
                    DocumentFolder::where('user_id', Auth::id())
                        ->findOrFail($request->folder_id);
                }
            }

            $document->update(['folder_id' => $request->folder_id]);

            return response()->json([
                'success' => true,
                'message' => __('documents.file_moved'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('documents.file_move_error'),
            ], 500);
        }
    }

    /**
     * Move folder to another folder.
     */
    public function moveFolder(Request $request, DocumentFolder $folder): JsonResponse
    {
        if (! $this->canEditFolder($folder)) {
            return response()->json([
                'success' => false,
                'message' => __('documents.unauthorized'),
            ], 403);
        }

        if ($folder->is_system) {
            return response()->json([
                'success' => false,
                'message' => __('documents.cannot_move_system_folder'),
            ], 403);
        }

        $request->validate([
            'parent_id' => 'nullable|exists:document_folders,id',
        ]);

        try {
            $newParentId = $request->parent_id;

            // Verify new parent folder belongs to user
            if ($newParentId) {
                if ($this->canManageCompanyDocuments()) {
                    $newParent = DocumentFolder::whereHas('user', function ($q) {
                        $q->where('company_id', Auth::user()->company_id);
                    })->findOrFail($newParentId);
                } else {
                    $newParent = DocumentFolder::where('user_id', Auth::id())
                        ->findOrFail($newParentId);
                }

                // Check for circular reference (can't move folder into itself or its children)
                if ($this->isCircularReference($folder->id, $newParentId)) {
                    return response()->json([
                        'success' => false,
                        'message' => __('documents.circular_reference_error'),
                    ], 400);
                }
            }

            $folder->update(['parent_id' => $newParentId]);

            return response()->json([
                'success' => true,
                'message' => __('documents.folder_moved'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('documents.folder_move_error'),
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check if moving folder would create circular reference.
     */
    private function isCircularReference($folderId, $targetParentId): bool
    {
        if ($folderId == $targetParentId) {
            return true;
        }

        $currentFolder = DocumentFolder::find($targetParentId);

        while ($currentFolder && $currentFolder->parent_id) {
            if ($currentFolder->parent_id == $folderId) {
                return true;
            }
            $currentFolder = DocumentFolder::find($currentFolder->parent_id);
        }

        return false;
    }

    /**
     * Delete a document.
     */
    public function destroyDocument(Document $document): JsonResponse
    {
        if (! $this->canEditDocument($document)) {
            return response()->json([
                'success' => false,
                'message' => __('documents.unauthorized'),
            ], 403);
        }

        try {
            // Delete file from storage
            if (Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            // Delete database record
            $document->delete();

            return response()->json([
                'success' => true,
                'message' => __('documents.file_deleted'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('documents.file_delete_error'),
            ], 500);
        }
    }

    /**
     * Download a document.
     */
    public function downloadDocument(Document $document)
    {
        if (! $this->canAccessDocument($document)) {
            abort(403);
        }

        if (! Storage::disk('public')->exists($document->file_path)) {
            abort(404);
        }

        return response()->download(
            Storage::disk('public')->path($document->file_path),
            $document->name
        );
    }

    /**
     * Get folder access list.
     */
    public function getFolderAccess(DocumentFolder $folder): JsonResponse
    {
        if (! $this->canAccessFolder($folder)) {
            return response()->json([
                'success' => false,
                'message' => __('documents.unauthorized'),
            ], 403);
        }

        // Only owner can see/manage access list
        if (! $this->canEditFolder($folder)) {
            return response()->json([
                'success' => true,
                'access' => [],
                'is_owner' => false,
            ]);
        }

        $accessList = $folder->accessPermissions()
            ->with('user:id,name,email,avatar')
            ->get()
            ->map(function (\App\Models\DocumentAccess $access) {
                return [
                    'id' => $access->id,
                    'user_id' => $access->user_id,
                    'name' => $access->user->name,
                    'email' => $access->user->email,
                    'avatar' => $access->user->avatar_url ?? null,
                    'permission' => $access->permission,
                ];
            });

        return response()->json([
            'success' => true,
            'access' => $accessList,
            'is_owner' => true,
        ]);
    }

    /**
     * Update folder access.
     */
    public function updateFolderAccess(Request $request, DocumentFolder $folder): JsonResponse
    {
        if (! $this->canEditFolder($folder)) {
            return response()->json([
                'success' => false,
                'message' => __('documents.unauthorized'),
            ], 403);
        }

        $request->validate([
            'users' => 'required|array',
            'users.*.user_id' => 'required|exists:users,id',
            'users.*.permission' => 'required|in:view,edit,full',
        ]);

        try {
            // Remove all existing access
            $folder->accessPermissions()->delete();

            // Remove all existing access for folder
            $folder->accessPermissions()->delete();

            // Add new access for folder
            foreach ($request->users as $userData) {
                \App\Models\DocumentAccess::create([
                    'folder_id' => $folder->id,
                    'user_id' => $userData['user_id'],
                    'granted_by' => Auth::id(),
                    'permission' => $userData['permission'],
                ]);

                // Create notification for user
                \App\Helpers\NotificationHelper::create(
                    $userData['user_id'],
                    __('dashboard.folder_shared'),
                    Auth::user()->name.' '.__('dashboard.shared_folder_with_you').': '.$folder->name,
                    'info',
                    'fa-solid fa-folder-open',
                    route('dashboard.file-manager', ['folder' => $folder->id])
                );
            }

            // Share all documents in this folder with the same users
            $this->shareFolderDocuments($folder, $request->users);

            return response()->json([
                'success' => true,
                'message' => __('documents.access_updated'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('documents.access_update_error'),
            ], 500);
        }
    }

    /**
     * Recursively share all documents in folder and subfolders.
     */
    private function shareFolderDocuments(DocumentFolder $folder, array $users): void
    {
        Log::info('Sharing folder documents', [
            'folder_id' => $folder->id,
            'folder_name' => $folder->name,
            'users_count' => count($users),
        ]);

        // Share all documents in this folder
        $documents = $folder->documents()->get();
        Log::info('Documents in folder', ['count' => $documents->count()]);

        /** @var \App\Models\Document $document */
        foreach ($documents as $document) {
            // Remove existing access for this document
            $document->accessPermissions()->delete();

            // Add new access
            foreach ($users as $userData) {
                \App\Models\DocumentAccess::create([
                    'document_id' => $document->id,
                    'user_id' => $userData['user_id'],
                    'granted_by' => Auth::id(),
                    'permission' => $userData['permission'],
                ]);
            }
            Log::info('Shared document', ['document_id' => $document->id, 'document_name' => $document->name]);
        }

        // Recursively share documents in subfolders
        $children = $folder->children()->get();
        Log::info('Subfolders', ['count' => $children->count()]);

        /** @var \App\Models\DocumentFolder $child */
        foreach ($children as $child) {
            // Share the subfolder itself
            $child->accessPermissions()->delete();
            foreach ($users as $userData) {
                \App\Models\DocumentAccess::create([
                    'folder_id' => $child->id,
                    'user_id' => $userData['user_id'],
                    'granted_by' => Auth::id(),
                    'permission' => $userData['permission'],
                ]);
            }

            // Share documents in subfolder
            $this->shareFolderDocuments($child, $users);
        }
    }

    /**
     * Search users for sharing.
     */
    public function searchUsers(Request $request): JsonResponse
    {
        $query = trim((string) $request->get('q', ''));
        $currentUser = Auth::user();

        $users = \App\Models\User::query()
            ->where('id', '!=', $currentUser->id)
            ->when($currentUser->company_id, function ($q) use ($currentUser) {
                $q->where('company_id', $currentUser->company_id);
            })
            ->when($query !== '', function ($q) use ($query) {
                $q->where(function ($searchQuery) use ($query) {
                    $searchQuery->where('name', 'LIKE', "%{$query}%")
                        ->orWhere('email', 'LIKE', "%{$query}%");
                });
            })
            ->select('id', 'name', 'email', 'avatar')
            ->orderBy('name')
            ->get()
            ->map(function (\App\Models\User $user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar_url ?? null,
                ];
            });

        return response()->json([
            'success' => true,
            'users' => $users,
        ]);
    }

    /**
     * Download folder as ZIP.
     */
    public function downloadFolder(DocumentFolder $folder)
    {
        if ($folder->user_id !== Auth::id()) {
            abort(403);
        }

        // Check if folder has any content
        $hasContent = $this->folderHasContent($folder);

        if (! $hasContent) {
            return back()->with('error', __('documents.folder_empty'));
        }

        $zipFileName = Str::slug($folder->name).'.zip';
        $zipPath = storage_path('app/temp/'.$zipFileName);

        // Ensure temp directory exists
        if (! file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        // Delete old zip if exists
        if (file_exists($zipPath)) {
            unlink($zipPath);
        }

        $zip = new \ZipArchive;
        $result = $zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

        if ($result !== true) {
            Log::error('Failed to create ZIP file', ['error_code' => $result, 'path' => $zipPath]);

            return back()->with('error', __('documents.zip_create_error'));
        }

        // Add all documents in this folder
        $filesAdded = $this->addFolderToZip($zip, $folder, '');

        $zip->close();

        if ($filesAdded === 0) {
            // Clean up empty zip
            if (file_exists($zipPath)) {
                unlink($zipPath);
            }

            return back()->with('error', __('documents.folder_empty'));
        }

        return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
    }

    /**
     * Check if folder has any content (documents or subfolders with documents).
     */
    private function folderHasContent(DocumentFolder $folder): bool
    {
        if ($folder->documents()->count() > 0) {
            return true;
        }

        foreach ($folder->children()->get() as $child) {
            if ($this->folderHasContent($child)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Recursively add folder contents to ZIP.
     * Returns the number of files added.
     */
    private function addFolderToZip(\ZipArchive $zip, DocumentFolder $folder, string $path): int
    {
        $folderPath = $path ? $path.'/'.$folder->name : $folder->name;
        $filesAdded = 0;

        // Add documents
        /** @var \App\Models\Document $document */
        foreach ($folder->documents()->get() as $document) {
            $filePath = Storage::disk('public')->path($document->file_path);
            if (file_exists($filePath)) {
                $zip->addFile($filePath, $folderPath.'/'.$document->name);
                $filesAdded++;
            }
        }

        // Add child folders
        /** @var \App\Models\DocumentFolder $child */
        foreach ($folder->children()->get() as $child) {
            $filesAdded += $this->addFolderToZip($zip, $child, $folderPath);
        }

        return $filesAdded;
    }

    /**
     * Create a new document (Word, Text, etc.)
     */
    public function createDocument(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:txt,html,css,js,ts,json,xml,md,php,py,java,cpp,c,cs,sql,sh,yaml',
            'folder_id' => 'nullable|exists:document_folders,id',
            'content' => 'nullable|string',
        ]);

        try {
            $user = Auth::user();

            // Verify folder belongs to user
            if ($request->folder_id) {
                if ($this->canManageCompanyDocuments()) {
                    $folder = DocumentFolder::with('user')
                        ->whereHas('user', function ($q) use ($user) {
                            $q->where('company_id', $user->company_id);
                        })->findOrFail($request->folder_id);
                } else {
                    $folder = DocumentFolder::with('user')
                        ->where('user_id', $user->id)
                        ->findOrFail($request->folder_id);
                }
            } else {
                if ($this->canManageCompanyDocuments()) {
                    return response()->json([
                        'success' => false,
                        'message' => __('documents.unauthorized'),
                    ], 422);
                }
            }

            // Create file
            $fileName = Str::uuid().'.'.$request->type;
            $content = (string) $request->input('content', '');

            // Set default content based on type
            if (empty($content)) {
                switch ($request->type) {
                    case 'html':
                        $content = '<!DOCTYPE html><html><head><title>'.$request->name.'</title></head><body></body></html>';
                        break;
                    case 'md':
                        $content = '# '.$request->name;
                        break;
                    default:
                        $content = '';
                }
            }

            $path = 'documents/'.$user->id.'/'.$fileName;
            Storage::disk('public')->put($path, $content);

            // Create document record
            $ownerId = $user->id;
            if (! empty($folder) && $this->canManageCompanyDocuments()) {
                $ownerId = $folder->user_id;
            }

            $document = Document::create([
                'user_id' => $ownerId,
                'folder_id' => $request->folder_id,
                'name' => $request->name.'.'.$request->type,
                'file_path' => $path,
                'file_type' => $request->type,
                'file_size' => strlen($content),
                'mime_type' => $this->getMimeType($request->type),
                'category' => 'other',
            ]);

            return response()->json([
                'success' => true,
                'message' => __('documents.file_created'),
                'document' => [
                    'id' => $document->id,
                    'title' => $document->name,
                    'file_name' => $document->name,
                    'file_type' => $document->file_type,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('documents.file_create_error'),
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get MIME type for file extension.
     */
    private function getMimeType(string $extension): string
    {
        $mimeTypes = [
            'txt' => 'text/plain',
            'html' => 'text/html',
            'css' => 'text/css',
            'js' => 'application/javascript',
            'json' => 'application/json',
            'xml' => 'application/xml',
            'md' => 'text/markdown',
            'php' => 'application/x-httpd-php',
            'py' => 'text/x-python',
            'java' => 'text/x-java-source',
            'cpp' => 'text/x-c++src',
            'c' => 'text/x-csrc',
            'cs' => 'text/x-csharp',
            'sql' => 'application/sql',
            'sh' => 'application/x-sh',
            'yaml' => 'application/x-yaml',
        ];

        return $mimeTypes[$extension] ?? 'application/octet-stream';
    }

    /**
     * Preview document (for images, PDFs, etc.)
     */
    public function previewDocument(Document $document)
    {
        if (! $this->canAccessDocument($document)) {
            abort(403);
        }

        if (! Storage::disk('public')->exists($document->file_path)) {
            abort(404);
        }

        $path = Storage::disk('public')->path($document->file_path);
        $mimeType = $document->mime_type ?? mime_content_type($path);

        return response()->file($path, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.$document->name.'"',
        ]);
    }

    /**
     * Get document content for editing.
     */
    public function getDocumentContent(Document $document): JsonResponse
    {
        if (! $this->canEditDocument($document)) {
            return response()->json([
                'success' => false,
                'message' => __('documents.unauthorized'),
            ], 403);
        }

        $editableTypes = ['txt', 'html', 'md', 'css', 'js', 'json', 'xml', 'php', 'py', 'java', 'cpp', 'c', 'cs', 'sql', 'sh', 'yaml'];

        if (! in_array($document->file_type, $editableTypes)) {
            return response()->json([
                'success' => false,
                'message' => __('documents.not_editable'),
                'editable' => false,
            ]);
        }

        $content = Storage::disk('public')->get($document->file_path);

        return response()->json([
            'success' => true,
            'editable' => true,
            'content' => $content,
            'document' => [
                'id' => $document->id,
                'title' => $document->name,
                'file_name' => $document->name,
                'file_type' => $document->file_type,
            ],
        ]);
    }

    /**
     * Save document content.
     */
    public function saveDocumentContent(Request $request, Document $document): JsonResponse
    {
        if (! $this->canEditDocument($document)) {
            return response()->json([
                'success' => false,
                'message' => __('documents.unauthorized'),
            ], 403);
        }

        $request->validate([
            'content' => 'required|string',
        ]);

        try {
            $content = (string) $request->input('content');
            Storage::disk('public')->put($document->file_path, $content);

            $document->update([
                'file_size' => strlen($content),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => __('documents.file_saved'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('documents.file_save_error'),
            ], 500);
        }
    }

    /**
     * Get document access list.
     */
    public function getDocumentAccess(Document $document): JsonResponse
    {
        if (! $this->canAccessDocument($document)) {
            return response()->json([
                'success' => false,
                'message' => __('documents.unauthorized'),
            ], 403);
        }

        // Only owner can see/manage access list
        if (! $this->canEditDocument($document)) {
            return response()->json([
                'success' => true,
                'users' => [],
                'is_owner' => false,
            ]);
        }

        $accessList = $document->accessPermissions()
            ->with('user:id,name,email,avatar')
            ->get()
            ->map(function (\App\Models\DocumentAccess $access) {
                return [
                    'id' => $access->id,
                    'user_id' => $access->user_id,
                    'name' => $access->user->name,
                    'email' => $access->user->email,
                    'avatar' => $access->user->avatar_url ?? null,
                    'permission' => $access->permission,
                ];
            });

        return response()->json([
            'success' => true,
            'users' => $accessList,
            'is_owner' => true,
        ]);
    }

    /**
     * Update document access.
     */
    public function updateDocumentAccess(Request $request, Document $document): JsonResponse
    {
        if (! $this->canEditDocument($document)) {
            return response()->json([
                'success' => false,
                'message' => __('documents.unauthorized'),
            ], 403);
        }

        $request->validate([
            'users' => 'required|array',
            'users.*.user_id' => 'required|exists:users,id',
            'users.*.permission' => 'required|in:view,edit,full',
        ]);

        try {
            // Remove all existing access
            $document->accessPermissions()->delete();

            // Add new access
            foreach ($request->users as $userData) {
                \App\Models\DocumentAccess::create([
                    'document_id' => $document->id,
                    'user_id' => $userData['user_id'],
                    'granted_by' => Auth::id(),
                    'permission' => $userData['permission'],
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => __('documents.access_updated'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('documents.access_update_error'),
            ], 500);
        }
    }

    /**
     * Execute code locally for the file manager IDE.
     */
    public function executeCode(Request $request, CodeExecutionService $codeExecutionService): JsonResponse
    {
        if (! app()->environment('local')) {
            return response()->json([
                'success' => false,
                'message' => 'Local code execution is disabled outside the local environment.',
            ], 403);
        }

        $validated = $request->validate([
            'language' => 'required|string|max:50',
            'code' => 'required|string|max:200000',
        ]);

        try {
            $result = $codeExecutionService->execute(
                $validated['language'],
                $validated['code'],
            );

            return response()->json([
                'success' => true,
                'result' => $result,
            ]);
        } catch (\RuntimeException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        } catch (\Throwable $exception) {
            Log::error('Code execution failed', [
                'message' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Code execution failed.',
            ], 500);
        }
    }
}
