<?php

namespace App\Http\Controllers;

use App\Models\OcrHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OcrController extends Controller
{
    public function index()
    {
        $history = OcrHistory::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('ocr.index', compact('history'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string',
            'file_type' => 'required|in:pdf,image',
            'extracted_text' => 'required|string',
            'file_size' => 'nullable|integer',
        ]);

        $history = OcrHistory::create([
            'user_id' => Auth::id(),
            'file_name' => $request->file_name,
            'file_type' => $request->file_type,
            'extracted_text' => $request->extracted_text,
            'file_size' => $request->file_size,
        ]);

        return response()->json([
            'success' => true,
            'history' => $history,
        ]);
    }

    public function show($id)
    {
        $history = OcrHistory::where('user_id', Auth::id())
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'history' => $history,
        ]);
    }

    public function destroy($id)
    {
        $history = OcrHistory::where('user_id', Auth::id())
            ->findOrFail($id);
            
        $history->delete();

        return response()->json([
            'success' => true,
            'message' => __('ocr.history_deleted'),
        ]);
    }
    
    public function paginate(Request $request)
    {
        $page = $request->get('page', 1);
        
        $history = OcrHistory::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'page', $page);
            
        return response()->json([
            'success' => true,
            'history' => $history->items(),
            'current_page' => $history->currentPage(),
            'last_page' => $history->lastPage(),
            'total' => $history->total(),
        ]);
    }
}
