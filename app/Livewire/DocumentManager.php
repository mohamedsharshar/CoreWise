<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\DocumentAccess;
use App\Models\DocumentFolder;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class DocumentManager extends Component
{
    use WithFileUploads;

    // Modals state
    public $showCreateFolderModal = false;

    public $showCreateFileModal = false;

    public $showUploadModal = false;

    public $showEditModal = false;

    public $showDeleteModal = false;

    // Folder data
    public $folderName = ['ar' => '', 'en' => ''];

    public $folderColor = '#00838f';

    public $currentFolderId = null;

    // File data
    public $fileName;

    public $fileContent = '';

    public $fileLanguage = 'plaintext';

    // Upload data
    public $uploadFile;

    // Edit data
    public $editingDocument;

    public $editContent;

    public $editLanguage;

    // Delete data
    public $deleteType;

    public $deleteId;

    // Move data
    public $showMoveModal = false;

    public $movingDocumentId;

    public $targetFolderId;

    // Share/Access data
    public $showShareModal = false;

    public $sharingType; // 'folder' or 'document'

    public $sharingItemId;

    public $sharingItem;

    public $searchUserQuery = '';

    public $searchResults = [];

    public $sharedUsers = [];

    // Sort/Filter
    public $sortBy = 'newest';

    // Data
    public $folders;

    public $documents;

    protected $listeners = ['fileUploaded' => 'refreshData'];

    public function mount($folderId = null)
    {
        $this->currentFolderId = $folderId;
        $this->loadData();
    }

    public function sortByOption($option)
    {
        $this->sortBy = $option;
        $this->loadData();
    }

    public function loadData()
    {
        // Determine sort order
        $sortColumn = 'created_at';
        $sortDirection = 'desc';

        switch ($this->sortBy) {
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

        $this->folders = DocumentFolder::where('user_id', auth()->id())
            ->where('parent_id', $this->currentFolderId)
            ->withCount('documents')
            ->with('sharedUsers')
            ->orderBy('is_system', 'desc')
            ->orderBy($sortColumn, $sortDirection)
            ->get();

        $this->documents = Document::where('user_id', auth()->id())
            ->where('folder_id', $this->currentFolderId)
            ->with('sharedUsers')
            ->orderBy($sortColumn, $sortDirection)
            ->get();
    }

    public function getAllFolders()
    {
        return DocumentFolder::where('user_id', auth()->id())
            ->orderBy('name')
            ->get();
    }

    public function refreshData()
    {
        $this->loadData();
    }

    // Folder operations
    public function openCreateFolderModal()
    {
        $this->showCreateFolderModal = true;
    }

    public function closeCreateFolderModal()
    {
        $this->showCreateFolderModal = false;
        $this->reset(['folderColor']);
        $this->folderName = ['ar' => '', 'en' => ''];
    }

    public function createFolder()
    {
        $this->validate([
            'folderName.ar' => 'required|string|max:255',
            'folderName.en' => 'required|string|max:255',
        ]);

        DocumentFolder::create([
            'user_id' => auth()->id(),
            'parent_id' => $this->currentFolderId,
            'name' => $this->folderName,
            'color' => $this->folderColor,
            'order' => DocumentFolder::where('user_id', auth()->id())->max('order') + 1,
        ]);

        session()->flash('success', __('documents.folder_created'));
        $this->closeCreateFolderModal();
        $this->loadData();
    }

    // File operations
    public function openCreateFileModal()
    {
        $this->showCreateFileModal = true;
    }

    public function closeCreateFileModal()
    {
        $this->showCreateFileModal = false;
        $this->reset(['fileName', 'fileContent', 'fileLanguage']);
    }

    public function createFile()
    {
        $this->validate([
            'fileName' => 'required|string|max:255',
            'fileContent' => 'required',
        ]);

        $extension = pathinfo($this->fileName, PATHINFO_EXTENSION);
        $uniqueName = Str::uuid().'.'.$extension;

        $path = 'documents/'.auth()->id().'/'.$uniqueName;
        Storage::disk('public')->put($path, $this->fileContent);

        Document::create([
            'user_id' => auth()->id(),
            'folder_id' => $this->currentFolderId,
            'name' => $this->fileName,
            'file_path' => $path,
            'file_type' => $extension,
            'file_size' => strlen($this->fileContent),
        ]);

        session()->flash('success', __('documents.file_created'));
        $this->closeCreateFileModal();
        $this->loadData();
    }

    // Upload operations
    public function openUploadModal()
    {
        $this->showUploadModal = true;
    }

    public function closeUploadModal()
    {
        $this->showUploadModal = false;
        $this->reset(['uploadFile']);
    }

    // Edit operations
    public function openEditModal($documentId)
    {
        $this->editingDocument = Document::findOrFail($documentId);

        if ($this->editingDocument->user_id !== auth()->id()) {
            abort(403);
        }

        $this->editContent = Storage::disk('public')->get($this->editingDocument->file_path);
        $this->editLanguage = $this->editingDocument->file_type;
        $this->showEditModal = true;
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->reset(['editingDocument', 'editContent', 'editLanguage']);
    }

    public function saveEdit()
    {
        $this->validate([
            'editContent' => 'required',
        ]);

        Storage::disk('public')->put($this->editingDocument->file_path, $this->editContent);
        $this->editingDocument->update([
            'file_size' => strlen($this->editContent),
        ]);

        session()->flash('success', __('documents.file_updated'));
        $this->closeEditModal();
        $this->loadData();
    }

    // Delete operations
    public function confirmDelete($type, $id)
    {
        $this->deleteType = $type;
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->showDeleteModal = false;
        $this->reset(['deleteType', 'deleteId']);
    }

    public function delete()
    {
        if ($this->deleteType === 'folder') {
            $folder = DocumentFolder::findOrFail($this->deleteId);

            if ($folder->user_id !== auth()->id()) {
                abort(403);
            }

            // Delete all documents in folder
            foreach ($folder->documents as $doc) {
                if (Storage::disk('public')->exists($doc->file_path)) {
                    Storage::disk('public')->delete($doc->file_path);
                }
                $doc->delete();
            }

            $folder->delete();
            session()->flash('success', __('documents.folder_deleted'));

        } elseif ($this->deleteType === 'document') {
            $document = Document::findOrFail($this->deleteId);

            if ($document->user_id !== auth()->id()) {
                abort(403);
            }

            if (Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            $document->delete();
            session()->flash('success', __('documents.file_deleted'));
        }

        $this->closeDeleteModal();
        $this->loadData();
    }

    // Move operations
    public function moveDocument($documentId, $targetFolderId)
    {
        $document = Document::findOrFail($documentId);

        if ($document->user_id !== auth()->id()) {
            abort(403);
        }

        // Verify target folder belongs to user
        if ($targetFolderId) {
            $targetFolder = DocumentFolder::findOrFail($targetFolderId);
            if ($targetFolder->user_id !== auth()->id()) {
                abort(403);
            }
        }

        $document->update(['folder_id' => $targetFolderId]);

        session()->flash('success', __('documents.file_moved'));
        $this->loadData();
    }

    public function moveToFolder($documentId, $folderId)
    {
        $this->moveDocument($documentId, $folderId);
    }

    public function moveToRoot($documentId)
    {
        $this->moveDocument($documentId, null);
    }

    // Move modal operations
    public function openMoveModal($documentId)
    {
        $this->movingDocumentId = $documentId;
        $this->targetFolderId = null;
        $this->showMoveModal = true;
    }

    public function closeMoveModal()
    {
        $this->showMoveModal = false;
        $this->reset(['movingDocumentId', 'targetFolderId']);
    }

    public function moveToSelectedFolder()
    {
        if (! $this->targetFolderId) {
            session()->flash('error', __('documents.select_folder'));

            return;
        }

        $this->moveDocument($this->movingDocumentId, $this->targetFolderId);
        $this->closeMoveModal();
    }

    // Share/Access operations
    public function openShareModal($type, $id)
    {
        $this->sharingType = $type;
        $this->sharingItemId = $id;

        if ($type === 'folder') {
            $this->sharingItem = DocumentFolder::findOrFail($id);
            if ($this->sharingItem->user_id !== auth()->id()) {
                abort(403);
            }
            $this->sharedUsers = DocumentAccess::where('folder_id', $id)
                ->with('user')
                ->get();
        } else {
            $this->sharingItem = Document::findOrFail($id);
            if ($this->sharingItem->user_id !== auth()->id()) {
                abort(403);
            }
            $this->sharedUsers = DocumentAccess::where('document_id', $id)
                ->with('user')
                ->get();
        }

        $this->showShareModal = true;
    }

    public function closeShareModal()
    {
        $this->showShareModal = false;
        $this->reset(['sharingType', 'sharingItemId', 'sharingItem', 'searchUserQuery', 'searchResults', 'sharedUsers']);
    }

    public function updatedSearchUserQuery()
    {
        if (strlen($this->searchUserQuery) >= 2) {
            $existingUserIds = $this->sharedUsers->pluck('user_id')->toArray();
            $existingUserIds[] = auth()->id(); // Exclude current user

            $this->searchResults = User::where(function ($query) {
                $query->where('name', 'like', '%'.$this->searchUserQuery.'%')
                    ->orWhere('email', 'like', '%'.$this->searchUserQuery.'%');
            })
                ->whereNotIn('id', $existingUserIds)
                ->limit(10)
                ->get();
        } else {
            $this->searchResults = [];
        }
    }

    public function addUserAccess($userId)
    {
        $user = User::findOrFail($userId);

        $accessData = [
            'user_id' => $userId,
            'granted_by' => auth()->id(),
            'permission' => 'view', // Default permission
        ];

        if ($this->sharingType === 'folder') {
            $accessData['folder_id'] = $this->sharingItemId;
        } else {
            $accessData['document_id'] = $this->sharingItemId;
        }

        DocumentAccess::create($accessData);

        // Refresh shared users list
        $this->refreshSharedUsers();
        $this->searchUserQuery = '';
        $this->searchResults = [];

        session()->flash('success', __('documents.access_updated'));
    }

    public function updateUserPermission($accessId, $permission)
    {
        $access = DocumentAccess::findOrFail($accessId);

        // Verify ownership
        if ($this->sharingType === 'folder') {
            $item = DocumentFolder::findOrFail($access->folder_id);
        } else {
            $item = Document::findOrFail($access->document_id);
        }

        if ($item->user_id !== auth()->id()) {
            abort(403);
        }

        $access->update(['permission' => $permission]);

        session()->flash('success', __('documents.access_updated'));
    }

    public function removeUserAccess($accessId)
    {
        $access = DocumentAccess::findOrFail($accessId);

        // Verify ownership
        if ($this->sharingType === 'folder') {
            $item = DocumentFolder::findOrFail($access->folder_id);
        } else {
            $item = Document::findOrFail($access->document_id);
        }

        if ($item->user_id !== auth()->id()) {
            abort(403);
        }

        $access->delete();

        // Refresh shared users list
        $this->refreshSharedUsers();

        session()->flash('success', __('documents.access_updated'));
    }

    protected function refreshSharedUsers()
    {
        if ($this->sharingType === 'folder') {
            $this->sharedUsers = DocumentAccess::where('folder_id', $this->sharingItemId)
                ->with('user')
                ->get();
        } else {
            $this->sharedUsers = DocumentAccess::where('document_id', $this->sharingItemId)
                ->with('user')
                ->get();
        }
    }

    public function render()
    {
        return view('livewire.document-manager');
    }
}
