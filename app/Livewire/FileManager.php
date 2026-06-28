<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\DocumentAccess;
use App\Models\DocumentFolder;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class FileManager extends Component
{
    use WithFileUploads;

    public $currentFolderId = null;

    public $selectedType = null;

    public $selectedId = null;

    public $selectedItem = null;

    public $breadcrumbs = [];

    public $sort = 'newest';

    // Modals
    public $showCreateFolderModal = false;

    public $showUploadModal = false;

    public $showCreateFileModal = false;

    // Access Management
    public $showAccessModal = false;

    public $accessUsers = [];

    public $userSearch = '';

    public $searchResults = [];

    public $selectedFolders = [];

    public $selectedDocuments = [];

    public $allFolders = [];

    public $allDocuments = [];

    // Folder Form
    public $folderName = ['ar' => '', 'en' => ''];

    public $folderDescription = ['ar' => '', 'en' => ''];

    public $folderColor = '#00838f';

    // File Upload
    public $uploadedFile = null;
    public $fileTitle = ['ar' => '', 'en' => ''];
    public $fileDescription = ['ar' => '', 'en' => ''];

    protected $queryString = ['currentFolderId' => ['except' => null], 'sort' => ['except' => 'newest']];

    public function mount($folder = null)
    {
        $this->currentFolderId = $folder;
        $this->loadBreadcrumbs();
    }

    public function loadBreadcrumbs()
    {
        $this->breadcrumbs = [];
        if ($this->currentFolderId) {
            $folder = DocumentFolder::find($this->currentFolderId);
            if ($folder) {
                $this->breadcrumbs = $this->getFolderPath($folder);
            }
        }
    }

    private function getFolderPath($folder, $path = [])
    {
        $path[] = ['id' => $folder->id, 'name' => $folder->name];
        if ($folder->parent_id) {
            $parent = DocumentFolder::find($folder->parent_id);
            if ($parent) {
                return $this->getFolderPath($parent, $path);
            }
        }

        return array_reverse($path);
    }

    public function selectItem($type, $id)
    {
        $this->selectedType = $type;
        $this->selectedId = $id;

        if ($type === 'folder') {
            $this->selectedItem = DocumentFolder::with(['accessPermissions.user'])->find($id);
        } else {
            $this->selectedItem = Document::with(['accessPermissions.user', 'user'])->find($id);
        }
    }

    public function openFolder($folderId)
    {
        $this->currentFolderId = $folderId;
        $this->selectedType = null;
        $this->selectedId = null;
        $this->selectedItem = null;
        $this->loadBreadcrumbs();
    }

    public function openCreateFolderModal()
    {
        $this->showCreateFolderModal = true;
        $this->folderName = '';
        $this->folderDescription = '';
        $this->folderColor = '#00838f';
    }

    public function closeCreateFolderModal()
    {
        $this->showCreateFolderModal = false;
        $this->folderName = ['ar' => '', 'en' => ''];
        $this->folderDescription = ['ar' => '', 'en' => ''];
        $this->folderColor = '#00838f';
    }

    public function createFolder()
    {
        $this->validate([
            'folderName.ar' => 'required|string|max:255',
            'folderName.en' => 'required|string|max:255',
            'folderDescription.ar' => 'nullable|string|max:500',
            'folderDescription.en' => 'nullable|string|max:500',
            'folderColor' => 'required|string|max:20',
        ]);

        DocumentFolder::create([
            'company_id' => auth()->user()->company_id,
            'name' => $this->folderName,
            'description' => $this->folderDescription,
            'color' => $this->folderColor,
            'parent_id' => $this->currentFolderId,
            'user_id' => Auth::id(),
        ]);

        session()->flash('success', __('documents.folder_created'));
        $this->closeCreateFolderModal();
    }

    public function openUploadModal()
    {
        $this->showUploadModal = true;
    }

    public function closeUploadModal()
    {
        $this->showUploadModal = false;
        $this->uploadedFile = null;
        $this->fileTitle = ['ar' => '', 'en' => ''];
        $this->fileDescription = ['ar' => '', 'en' => ''];
    }

    public function uploadFile()
    {
        $this->validate([
            'uploadedFile' => 'required|file|max:10240', // 10MB max
            'fileTitle.ar' => 'required|string|max:255',
            'fileTitle.en' => 'nullable|string|max:255',
        ]);

        $path = $this->uploadedFile->store('documents', 'public');

        $document = Document::create([
            'title' => $this->fileTitle,
            'description' => $this->fileDescription,
            'file_name' => $this->uploadedFile->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $this->uploadedFile->getClientOriginalExtension(),
            'file_size' => $this->uploadedFile->getSize(),
            'user_id' => Auth::id(),
            'folder_id' => $this->currentFolderId,
            'status' => 'approved',
        ]);

        session()->flash('success', __('documents.file_uploaded'));
        $this->closeUploadModal();
    }

    public function openCreateFileModal()
    {
        $this->showCreateFileModal = true;
    }

    public function closeCreateFileModal()
    {
        $this->showCreateFileModal = false;
    }

    public function openAccessModal()
    {
        $this->showAccessModal = true;
        $this->selectedFolders = [];
        $this->selectedDocuments = [];
        $this->accessUsers = [];
        $this->userSearch = '';
        $this->searchResults = [];

        // Load all user's folders and documents
        $userId = Auth::id();
        $this->allFolders = DocumentFolder::where('user_id', $userId)->get();
        $this->allDocuments = Document::where('user_id', $userId)->get();

        // Load all users immediately when modal opens
        $this->loadAllUsers();
    }

    public function closeAccessModal()
    {
        $this->showAccessModal = false;
        $this->accessUsers = [];
        $this->userSearch = '';
        $this->searchResults = [];
        $this->selectedFolders = [];
        $this->selectedDocuments = [];
        $this->allFolders = [];
        $this->allDocuments = [];
    }

    public function updatedUserSearch()
    {
        if (strlen($this->userSearch) < 2) {
            $this->loadAllUsers();

            return;
        }

        $existingUserIds = collect($this->accessUsers)->pluck('id')->toArray();
        $existingUserIds[] = Auth::id(); // Exclude current user

        $this->searchResults = User::where('company_id', Auth::user()->company_id)
            ->where(function ($query) {
                $query->where('email', 'like', '%'.$this->userSearch.'%')
                    ->orWhere('name', 'like', '%'.$this->userSearch.'%');
            })
            ->whereNotIn('id', $existingUserIds)
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar_url ?? '/images/default-avatar.png',
                ];
            })
            ->toArray();
    }

    public function loadAllUsers()
    {
        $existingUserIds = collect($this->accessUsers)->pluck('id')->toArray();
        $existingUserIds[] = Auth::id(); // Exclude current user

        $this->searchResults = User::where('company_id', Auth::user()->company_id)
            ->whereNotIn('id', $existingUserIds)
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar_url ?? '/images/default-avatar.png',
                ];
            })
            ->toArray();
    }

    public function addUser($userId)
    {
        $user = User::find($userId);
        if (! $user) {
            return;
        }

        $this->accessUsers[] = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar_url ?? '/images/default-avatar.png',
        ];

        // Reload users list to exclude the newly added user
        $this->loadAllUsers();
    }

    public function removeUser($userId)
    {
        $this->accessUsers = array_filter($this->accessUsers, function ($user) use ($userId) {
            return $user['id'] != $userId;
        });
        $this->accessUsers = array_values($this->accessUsers);

        // Reload users list to include the removed user
        $this->loadAllUsers();
    }

    public function saveAccess()
    {
        if (count($this->selectedFolders) == 0 && count($this->selectedDocuments) == 0) {
            session()->flash('error', __('documents.select_items_error'));

            return;
        }

        if (count($this->accessUsers) == 0) {
            session()->flash('error', __('documents.select_users_error'));

            return;
        }

        $userIds = collect($this->accessUsers)->pluck('id')->toArray();
        $currentUserId = Auth::id();

        // Process selected folders
        foreach ($this->selectedFolders as $folderId) {
            $folder = DocumentFolder::find($folderId);
            if ($folder && $folder->user_id == $currentUserId) {
                // Delete existing access
                DocumentAccess::where('folder_id', $folder->id)->delete();

                // Add new access
                foreach ($userIds as $userId) {
                    DocumentAccess::create([
                        'folder_id' => $folder->id,
                        'user_id' => $userId,
                        'granted_by' => $currentUserId,
                    ]);
                }

                // Share all documents in folder
                $this->shareFolderDocuments($folder, $userIds);
            }
        }

        // Process selected documents
        foreach ($this->selectedDocuments as $docId) {
            $document = Document::find($docId);
            if ($document && $document->user_id == $currentUserId) {
                // Delete existing access
                DocumentAccess::where('document_id', $document->id)->delete();

                // Add new access
                foreach ($userIds as $userId) {
                    DocumentAccess::create([
                        'document_id' => $document->id,
                        'user_id' => $userId,
                        'granted_by' => $currentUserId,
                    ]);
                }
            }
        }

        session()->flash('success', __('documents.access_updated'));
        $this->closeAccessModal();
    }

    private function shareFolderDocuments($folder, $userIds)
    {
        // Share all documents in this folder
        $documents = Document::where('folder_id', $folder->id)->get();
        foreach ($documents as $document) {
            DocumentAccess::where('document_id', $document->id)->delete();
            foreach ($userIds as $userId) {
                DocumentAccess::create([
                    'document_id' => $document->id,
                    'user_id' => $userId,
                    'granted_by' => Auth::id(),
                ]);
            }
        }

        // Share all subfolders and their documents recursively
        $subfolders = DocumentFolder::where('parent_id', $folder->id)->get();
        foreach ($subfolders as $subfolder) {
            DocumentAccess::where('folder_id', $subfolder->id)->delete();
            foreach ($userIds as $userId) {
                DocumentAccess::create([
                    'folder_id' => $subfolder->id,
                    'user_id' => $userId,
                    'granted_by' => Auth::id(),
                ]);
            }
            $this->shareFolderDocuments($subfolder, $userIds);
        }
    }

    public function deleteFolder()
    {
        if (! $this->selectedId || $this->selectedType !== 'folder') {
            return;
        }

        $folder = DocumentFolder::find($this->selectedId);
        if (! $folder) {
            session()->flash('error', __('documents.folder_delete_error'));

            return;
        }

        // Delete all access permissions
        DocumentAccess::where('folder_id', $folder->id)->delete();

        // Delete all documents in this folder
        $documents = Document::where('folder_id', $folder->id)->get();
        foreach ($documents as $document) {
            DocumentAccess::where('document_id', $document->id)->delete();
            if ($document->file_path) {
                Storage::delete($document->file_path);
            }
            $document->delete();
        }

        // Delete subfolders recursively
        $this->deleteFolderRecursive($folder);

        // Delete the folder itself
        $folder->delete();

        $this->selectedType = null;
        $this->selectedId = null;
        $this->selectedItem = null;

        session()->flash('success', __('documents.folder_deleted'));
    }

    private function deleteFolderRecursive($folder)
    {
        $subfolders = DocumentFolder::where('parent_id', $folder->id)->get();
        foreach ($subfolders as $subfolder) {
            DocumentAccess::where('folder_id', $subfolder->id)->delete();

            $documents = Document::where('folder_id', $subfolder->id)->get();
            foreach ($documents as $document) {
                DocumentAccess::where('document_id', $document->id)->delete();
                if ($document->file_path) {
                    Storage::delete($document->file_path);
                }
                $document->delete();
            }

            $this->deleteFolderRecursive($subfolder);
            $subfolder->delete();
        }
    }

    public function deleteDocument()
    {
        if (! $this->selectedId || $this->selectedType !== 'document') {
            return;
        }

        $document = Document::find($this->selectedId);
        if (! $document) {
            session()->flash('error', __('documents.file_delete_error'));

            return;
        }

        // Delete access permissions
        DocumentAccess::where('document_id', $document->id)->delete();

        // Delete the file from storage
        if ($document->file_path) {
            Storage::delete($document->file_path);
        }

        // Delete the document record
        $document->delete();

        $this->selectedType = null;
        $this->selectedId = null;
        $this->selectedItem = null;

        session()->flash('success', __('documents.file_deleted'));
    }

    public function render()
    {
        $userId = Auth::id();

        // Get folders
        $foldersQuery = DocumentFolder::where(function ($query) use ($userId) {
            $query->where('user_id', $userId)
                ->orWhereHas('accessPermissions', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                });
        });

        if ($this->currentFolderId) {
            $foldersQuery->where('parent_id', $this->currentFolderId);
        } else {
            $foldersQuery->whereNull('parent_id');
        }

        // Get documents
        $documentsQuery = Document::where(function ($query) use ($userId) {
            $query->where('user_id', $userId)
                ->orWhereHas('accessPermissions', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                });
        });

        if ($this->currentFolderId) {
            $documentsQuery->where('folder_id', $this->currentFolderId);
        } else {
            $documentsQuery->whereNull('folder_id');
        }

        // Apply sorting
        switch ($this->sort) {
            case 'oldest':
                $foldersQuery->orderBy('created_at', 'asc');
                $documentsQuery->orderBy('created_at', 'asc');
                break;
            case 'name':
                $foldersQuery->orderBy('name', 'asc');
                $documentsQuery->orderBy('name', 'asc');
                break;
            default: // newest
                $foldersQuery->orderBy('created_at', 'desc');
                $documentsQuery->orderBy('created_at', 'desc');
                break;
        }

        $folders = $foldersQuery->get();
        $documents = $documentsQuery->get();

        return view('livewire.file-manager', [
            'folders' => $folders,
            'documents' => $documents,
            'currentFolder' => $this->currentFolderId ? DocumentFolder::find($this->currentFolderId) : null,
        ]);
    }
}
