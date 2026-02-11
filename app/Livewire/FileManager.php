<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\DocumentFolder;
use App\Models\DocumentAccess;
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
    
    // Folder Form
    public $folderName = '';
    public $folderDescription = '';
    public $folderColor = '#00838f';
    
    // File Upload
    public $uploadedFile = null;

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
        $this->folderName = '';
        $this->folderDescription = '';
        $this->folderColor = '#00838f';
    }

    public function createFolder()
    {
        $this->validate([
            'folderName' => 'required|string|max:255',
            'folderDescription' => 'nullable|string|max:500',
            'folderColor' => 'required|string'
        ]);

        DocumentFolder::create([
            'name' => $this->folderName,
            'description' => $this->folderDescription,
            'color' => $this->folderColor,
            'parent_id' => $this->currentFolderId,
            'user_id' => Auth::id()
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
        if (!$this->selectedId || !$this->selectedType) {
            return;
        }

        $this->showAccessModal = true;
        $this->loadAccessUsers();
    }

    public function closeAccessModal()
    {
        $this->showAccessModal = false;
        $this->accessUsers = [];
        $this->userSearch = '';
        $this->searchResults = [];
    }

    public function loadAccessUsers()
    {
        if ($this->selectedType === 'folder') {
            $folder = DocumentFolder::with('accessPermissions.user')->find($this->selectedId);
            if ($folder) {
                $this->accessUsers = $folder->accessPermissions->map(function($access) {
                    return [
                        'id' => $access->user->id,
                        'name' => $access->user->name,
                        'email' => $access->user->email,
                        'avatar' => $access->user->avatar_url ?? '/images/default-avatar.png'
                    ];
                })->toArray();
            }
        } else {
            $document = Document::with('accessPermissions.user')->find($this->selectedId);
            if ($document) {
                $this->accessUsers = $document->accessPermissions->map(function($access) {
                    return [
                        'id' => $access->user->id,
                        'name' => $access->user->name,
                        'email' => $access->user->email,
                        'avatar' => $access->user->avatar_url ?? '/images/default-avatar.png'
                    ];
                })->toArray();
            }
        }
    }

    public function updatedUserSearch()
    {
        if (strlen($this->userSearch) < 2) {
            $this->searchResults = [];
            return;
        }

        $existingUserIds = collect($this->accessUsers)->pluck('id')->toArray();
        $existingUserIds[] = Auth::id(); // Exclude current user

        $this->searchResults = User::where(function($query) {
                $query->where('email', 'like', '%' . $this->userSearch . '%')
                      ->orWhere('name', 'like', '%' . $this->userSearch . '%');
            })
            ->whereNotIn('id', $existingUserIds)
            ->limit(5)
            ->get()
            ->map(function($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar_url ?? '/images/default-avatar.png'
                ];
            })
            ->toArray();
    }

    public function addUser($userId)
    {
        $user = User::find($userId);
        if (!$user) {
            return;
        }

        $this->accessUsers[] = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar_url ?? '/images/default-avatar.png'
        ];

        $this->userSearch = '';
        $this->searchResults = [];
    }

    public function removeUser($userId)
    {
        $this->accessUsers = array_filter($this->accessUsers, function($user) use ($userId) {
            return $user['id'] != $userId;
        });
        $this->accessUsers = array_values($this->accessUsers);
    }

    public function saveAccess()
    {
        if (!$this->selectedId || !$this->selectedType) {
            return;
        }

        $userIds = collect($this->accessUsers)->pluck('id')->toArray();

        if ($this->selectedType === 'folder') {
            $folder = DocumentFolder::find($this->selectedId);
            if ($folder && $folder->user_id === Auth::id()) {
                // Delete existing access
                DocumentAccess::where('folder_id', $folder->id)->delete();
                
                // Add new access
                foreach ($userIds as $userId) {
                    DocumentAccess::create([
                        'folder_id' => $folder->id,
                        'user_id' => $userId,
                        'granted_by' => Auth::id()
                    ]);
                }

                // Share all documents in folder
                $this->shareFolderDocuments($folder, $userIds);

                session()->flash('success', __('documents.access_updated'));
            }
        } else {
            $document = Document::find($this->selectedId);
            if ($document && $document->user_id === Auth::id()) {
                // Delete existing access
                DocumentAccess::where('document_id', $document->id)->delete();
                
                // Add new access
                foreach ($userIds as $userId) {
                    DocumentAccess::create([
                        'document_id' => $document->id,
                        'user_id' => $userId,
                        'granted_by' => Auth::id()
                    ]);
                }

                session()->flash('success', __('documents.access_updated'));
            }
        }

        $this->closeAccessModal();
        $this->selectItem($this->selectedType, $this->selectedId);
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
                    'granted_by' => Auth::id()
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
                    'granted_by' => Auth::id()
                ]);
            }
            $this->shareFolderDocuments($subfolder, $userIds);
        }
    }

    public function render()
    {
        $userId = Auth::id();

        // Get folders
        $foldersQuery = DocumentFolder::where(function($query) use ($userId) {
            $query->where('user_id', $userId)
                  ->orWhereHas('accessPermissions', function($q) use ($userId) {
                      $q->where('user_id', $userId);
                  });
        });

        if ($this->currentFolderId) {
            $foldersQuery->where('parent_id', $this->currentFolderId);
        } else {
            $foldersQuery->whereNull('parent_id');
        }

        // Get documents
        $documentsQuery = Document::where(function($query) use ($userId) {
            $query->where('user_id', $userId)
                  ->orWhereHas('accessPermissions', function($q) use ($userId) {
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
            'currentFolder' => $this->currentFolderId ? DocumentFolder::find($this->currentFolderId) : null
        ]);
    }
}
