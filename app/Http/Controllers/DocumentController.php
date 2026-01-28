<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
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
        $folders = \App\Models\DocumentFolder::withCount('documents')
            ->orderBy('order')
            ->get();

        return view('documents.index', [
            'folders' => $folders,
        ]);
    }

    /**
     * Store a newly uploaded document.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                'max:10240', // 10MB
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,gif,webp,txt,zip,rar',
            ],
            'title' => 'required|string|max:255',
            'category' => 'required|in:cv,certificate,contract,id,passport,training,other',
            'description' => 'nullable|string|max:1000',
        ]);

        try {
            $file = $request->file('file');
            $user = Auth::user();

            // Generate unique filename
            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

            // Store file in user's documents folder
            $path = $file->storeAs(
                'documents/' . $user->id,
                $fileName,
                'public'
            );

            // Create document record
            $document = Document::create([
                'user_id' => $user->id,
                'uploaded_by' => $user->id,
                'title' => $request->title,
                'description' => $request->description,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => strtolower($file->getClientOriginalExtension()),
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'category' => $request->category,
            ]);

            return response()->json([
                'success' => true,
                'message' => __('profile.document_uploaded'),
                'document' => [
                    'id' => $document->id,
                    'title' => $document->title,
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
            return response()->json([
                'success' => false,
                'message' => __('profile.document_upload_error'),
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Download a document.
     */
    public function download(Document $document): StreamedResponse
    {
        // Check if user owns the document
        if ($document->user_id !== Auth::id()) {
            abort(403);
        }

        if (!Storage::disk('public')->exists($document->file_path)) {
            abort(404);
        }

        return Storage::disk('public')->download(
            $document->file_path,
            $document->file_name
        );
    }

    /**
     * Delete a document.
     */
    public function destroy(Document $document): JsonResponse
    {
        // Check if user owns the document
        if ($document->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => __('profile.unauthorized'),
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
            $document->update([
                'title' => $request->title,
                'category' => $request->category,
                'description' => $request->description,
            ]);

            return response()->json([
                'success' => true,
                'message' => __('profile.document_updated'),
                'document' => [
                    'id' => $document->id,
                    'title' => $document->title,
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
}
