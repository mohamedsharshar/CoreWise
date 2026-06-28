<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DocumentResource;
use App\Models\Document;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * List documents for the authenticated user.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->integer('per_page', 20), 100);

        $query = Document::where('user_id', $request->user()->id)
            ->with('folder:id,name');

        if ($request->filled('category')) {
            $query->where('category', $request->string('category'));
        }

        if ($request->filled('search')) {
            $search = '%' . $request->string('search') . '%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                    ->orWhere('file_name', 'like', $search);
            });
        }

        $documents = $query->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => DocumentResource::collection($documents->getCollection()),
            'meta' => [
                'current_page' => $documents->currentPage(),
                'last_page' => $documents->lastPage(),
                'per_page' => $documents->perPage(),
                'total' => $documents->total(),
                'categories' => Document::categories(),
            ],
        ]);
    }

    /**
     * Upload a new document.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|max:' . (Document::maxSize() / 1024),
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'category' => 'required|string|in:' . implode(',', Document::categories()),
        ]);

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());

        if (! in_array($extension, Document::allowedTypes())) {
            return response()->json([
                'success' => false,
                'message' => 'File type not allowed. Allowed types: ' . implode(', ', Document::allowedTypes()),
            ], 422);
        }

        $path = $file->store('documents/' . $request->user()->id, 'private');

        $document = Document::create([
            'user_id' => $request->user()->id,
            'uploaded_by' => $request->user()->id,
            'name' => $request->input('name', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)),
            'file_name' => $file->getClientOriginalName(),
            'description' => $request->input('description'),
            'file_path' => $path,
            'file_type' => $extension,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'category' => $request->input('category'),
            'version' => 1,
        ]);

        $document->logAction('uploaded', 'Document uploaded via mobile app');

        return response()->json([
            'success' => true,
            'message' => 'Document uploaded successfully',
            'data' => new DocumentResource($document),
        ], 201);
    }

    /**
     * Show a specific document.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $document = Document::where('user_id', $request->user()->id)
            ->with('folder:id,name')
            ->findOrFail($id);

        $document->logAction('viewed', 'Document viewed via mobile app');

        return response()->json([
            'success' => true,
            'data' => new DocumentResource($document),
        ]);
    }

    /**
     * Download a document.
     */
    public function download(Request $request, int $id)
    {
        $document = Document::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $document->logAction('downloaded', 'Document downloaded via mobile app');

        // Try different storage disks
        foreach (['private', 'local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($document->file_path)) {
                return Storage::disk($disk)->download(
                    $document->file_path,
                    $document->file_name
                );
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'File not found',
        ], 404);
    }

    /**
     * Delete a document.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $document = Document::where('user_id', $request->user()->id)
            ->findOrFail($id);

        // Delete file from storage
        foreach (['private', 'local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($document->file_path)) {
                Storage::disk($disk)->delete($document->file_path);
                break;
            }
        }

        $document->delete();

        return response()->json([
            'success' => true,
            'message' => 'Document deleted successfully',
        ]);
    }
}
