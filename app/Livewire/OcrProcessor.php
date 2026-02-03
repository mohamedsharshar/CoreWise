<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Models\OcrHistory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class OcrProcessor extends Component
{
    use WithFileUploads, WithPagination;

    public $files = [];
    public $extractedText = '';
    public $isProcessing = false;
    public $showResults = false;
    public $deleteModalId = null;
    public $activeTab = 'images'; // 'images' or 'pdf'

    protected $listeners = ['fileUploaded' => 'handleFileUpload'];

    public function updatedFiles()
    {
        $acceptedTypes = $this->activeTab === 'pdf' 
            ? 'file|max:20480|mimes:pdf'
            : 'file|max:20480|mimes:jpg,jpeg,png,gif,bmp,tiff';
            
        try {
            $this->validate([
                'files.*' => $acceptedTypes,
            ]);
        } catch (\Exception $e) {
            $this->dispatch('showToast', message: 'خطأ في نوع الملف: ' . $e->getMessage(), type: 'error');
            $this->reset('files');
        }
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
        $this->reset(['files', 'extractedText', 'showResults']);
    }

    public function processFiles()
    {
        if (empty($this->files)) {
            $this->dispatch('showToast', message: __('ocr.no_files_selected'), type: 'error');
            return;
        }

        $this->isProcessing = true;
        $this->showResults = false;
        $this->extractedText = '';

        try {
            $allText = [];
            
            // Select API based on active tab
            $apiUrl = $this->activeTab === 'pdf' 
                ? 'https://sharshar1-ocr.hf.space/ocr-pdf'
                : 'https://sharshar1-ocr.hf.space/ocr';

            \Log::info('Processing files', [
                'count' => count($this->files),
                'api' => $apiUrl,
                'tab' => $this->activeTab
            ]);

            foreach ($this->files as $index => $file) {
                \Log::info('Processing file ' . ($index + 1), [
                    'name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType()
                ]);

                $response = Http::timeout(120)
                    ->attach(
                        'file',
                        file_get_contents($file->getRealPath()),
                        $file->getClientOriginalName()
                    )
                    ->post($apiUrl);

                \Log::info('API Response', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                if ($response->successful()) {
                    $result = $response->json();
                    $text = $result['text'] ?? $result['extracted_text'] ?? '';
                    if (!empty($text)) {
                        $allText[] = $text;
                    }
                } else {
                    throw new \Exception('API request failed: ' . $response->status() . ' - ' . $response->body());
                }
            }

            if (empty($allText)) {
                throw new \Exception('No text extracted from files');
            }

            $this->extractedText = implode("\n\n---\n\n", $allText);
            $this->showResults = true;
            $this->isProcessing = false;
            $this->dispatch('showToast', message: __('ocr.text_extracted_success'), type: 'success');

        } catch (\Exception $e) {
            \Log::error('OCR Processing Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $this->isProcessing = false;
            $this->dispatch('showToast', message: __('ocr.error_processing') . ': ' . $e->getMessage(), type: 'error');
        }
    }

    public function saveToHistory()
    {
        if (empty($this->extractedText) || empty($this->files)) {
            return;
        }

        $file = $this->files[0];

        OcrHistory::create([
            'user_id' => auth()->id(),
            'file_name' => $file->getClientOriginalName(),
            'file_type' => $this->activeTab === 'pdf' ? 'pdf' : 'image',
            'extracted_text' => $this->extractedText,
            'file_size' => round($file->getSize() / 1024),
        ]);

        $this->dispatch('showToast', message: __('ocr.saved_successfully'), type: 'success');
        $this->reset(['files', 'extractedText', 'showResults']);
        $this->resetPage();
    }

    public function loadHistory($id)
    {
        $history = OcrHistory::where('user_id', auth()->id())->findOrFail($id);
        $this->extractedText = $history->extracted_text;
        $this->showResults = true;
        $this->dispatch('showToast', message: __('ocr.history_loaded'), type: 'success');
    }

    public function confirmDelete($id)
    {
        $this->deleteModalId = $id;
    }

    public function deleteHistory()
    {
        if ($this->deleteModalId) {
            OcrHistory::where('user_id', auth()->id())
                ->where('id', $this->deleteModalId)
                ->delete();

            $this->dispatch('showToast', message: __('ocr.history_deleted'), type: 'success');
            $this->deleteModalId = null;
            $this->resetPage();
        }
    }

    public function cancelDelete()
    {
        $this->deleteModalId = null;
    }

    public function resetUpload()
    {
        $this->reset(['files', 'extractedText', 'showResults']);
    }

    public function downloadText()
    {
        return response()->streamDownload(function () {
            echo $this->extractedText;
        }, 'extracted-text.txt');
    }

    public function render()
    {
        $history = OcrHistory::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('livewire.ocr-processor', [
            'history' => $history
        ]);
    }
}
