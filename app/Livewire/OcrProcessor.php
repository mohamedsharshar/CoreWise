<?php

namespace App\Livewire;

use App\Models\OcrHistory;
use Illuminate\Support\Facades\Http;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class OcrProcessor extends Component
{
    use WithFileUploads, WithPagination;

    protected string $paginationTheme = 'tailwind';

    public $files = [];
    public $extractedText = '';
    public $isProcessing = false;
    public $showResults = false;
    public $deleteModalId = null;
    public $activeTab = 'images';
    public $historyPerPage = 5;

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
            $this->dispatch('showToast', message: 'Invalid file type: ' . $e->getMessage(), type: 'error');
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

            $apiUrl = $this->activeTab === 'pdf'
                ? 'https://sharshar1-ocr.hf.space/ocr-pdf'
                : 'https://sharshar1-ocr.hf.space/ocr';

            \Log::info('Processing files', [
                'count' => count($this->files),
                'api' => $apiUrl,
                'tab' => $this->activeTab,
            ]);

            foreach ($this->files as $index => $file) {
                if (!$file) {
                    continue;
                }

                \Log::info('Processing file ' . ($index + 1), [
                    'name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                ]);

                try {
                    $response = Http::timeout(180)
                        ->attach(
                            'file',
                            file_get_contents($file->getRealPath()),
                            $file->getClientOriginalName()
                        )
                        ->post($apiUrl);

                    \Log::info('API Response', [
                        'status' => $response->status(),
                        'body' => $response->body(),
                        'headers' => $response->headers(),
                    ]);

                    if ($response->successful()) {
                        $result = $response->json();

                        $text = '';
                        if (isset($result['text'])) {
                            $text = $result['text'];
                        } elseif (isset($result['extracted_text'])) {
                            $text = $result['extracted_text'];
                        } elseif (isset($result['result'])) {
                            $text = $result['result'];
                        } elseif (isset($result['data'])) {
                            $text = is_array($result['data']) ? implode("\n", $result['data']) : $result['data'];
                        } elseif (is_string($result)) {
                            $text = $result;
                        }

                        $text = trim($text);

                        if ($text !== '') {
                            $allText[] = $text;
                            \Log::info('Text extracted successfully', [
                                'length' => strlen($text),
                                'preview' => substr($text, 0, 100),
                            ]);
                        } else {
                            \Log::warning('Empty text extracted from file', [
                                'file' => $file->getClientOriginalName(),
                                'response' => $result,
                            ]);
                        }
                    } else {
                        throw new \Exception($this->formatApiError($response, $file->getClientOriginalName()));
                    }
                } catch (\Exception $e) {
                    \Log::error('Error processing file', [
                        'file' => $file->getClientOriginalName(),
                        'error' => $e->getMessage(),
                    ]);
                    throw $e;
                }
            }

            if (empty($allText)) {
                throw new \Exception('No text was extracted from the uploaded files.');
            }

            $this->extractedText = implode("\n\n---\n\n", $allText);
            $this->showResults = true;
            $this->isProcessing = false;
            $this->dispatch('showToast', message: __('ocr.text_extracted_success'), type: 'success');
        } catch (\Exception $e) {
            \Log::error('OCR Processing Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            $this->isProcessing = false;
            $this->dispatch('showToast', message: __('ocr.error_processing') . ': ' . $e->getMessage(), type: 'error');
        }
    }

    private function formatApiError($response, string $filename): string
    {
        $responseData = $response->json();
        $detail = $responseData['detail'] ?? null;

        \Log::error('API request failed', [
            'status' => $response->status(),
            'body' => $response->body(),
            'parsed' => $responseData,
        ]);

        if (is_array($detail)) {
            $parts = array_filter([
                $detail['message'] ?? null,
                $detail['error'] ?? null,
                isset($detail['versions']) ? 'versions=' . json_encode($detail['versions']) : null,
            ]);

            if (!empty($parts)) {
                return 'OCR API error: ' . implode(' | ', $parts);
            }
        }

        if (is_string($detail) && $detail !== '') {
            return 'OCR API error: ' . $detail;
        }

        return 'Failed to process file: ' . $filename;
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
            ->paginate($this->historyPerPage);

        return view('livewire.ocr-processor', [
            'history' => $history,
        ]);
    }
}
