<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Document;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUpload extends Component
{
    use WithFileUploads;

    public $file;
    public $folderId;
    public $uploading = false;
    public $uploadProgress = 0;

    protected $rules = [
        'file' => 'required|file|max:10240', // 10MB max
    ];

    public function mount($folderId = null)
    {
        $this->folderId = $folderId;
    }

    public function updatedFile()
    {
        $this->validate();
    }

    public function upload()
    {
        $this->validate();

        $this->uploading = true;

        try {
            $originalName = $this->file->getClientOriginalName();
            $extension = $this->file->getClientOriginalExtension();
            $fileName = Str::uuid() . '.' . $extension;
            
            $path = $this->file->storeAs(
                'documents/' . auth()->id(),
                $fileName,
                'public'
            );

            Document::create([
                'user_id' => auth()->id(),
                'folder_id' => $this->folderId,
                'name' => $originalName,
                'file_path' => $path,
                'file_type' => $extension,
                'file_size' => $this->file->getSize(),
            ]);

            session()->flash('success', __('documents.upload_success'));
            
            $this->reset(['file', 'uploading', 'uploadProgress']);
            $this->dispatch('fileUploaded');
            $this->dispatch('closeModal', 'upload-modal');

        } catch (\Exception $e) {
            session()->flash('error', __('documents.upload_error'));
            $this->uploading = false;
        }
    }

    public function render()
    {
        return view('livewire.file-upload');
    }
}
