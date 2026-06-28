<div class="space-y-6">
    {{-- Success/Error Messages --}}
    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Action Buttons --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex gap-3 flex-wrap">
            <button wire:click="openCreateFolderModal"
                    class="px-4 py-2 bg-teal-600 text-white rounded-md hover:bg-teal-700 transition">
                <i class="fa-solid fa-folder-plus {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                {{ __('documents.new_folder') }}
            </button>

            <button wire:click="openCreateFileModal"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                <i class="fa-solid fa-file-plus {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                {{ __('documents.new_file') }}
            </button>

            <button wire:click="openUploadModal"
                    class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition">
                <i class="fa-solid fa-upload {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                {{ __('documents.upload') }}
            </button>
        </div>

        {{-- Sort Dropdown --}}
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open"
                    class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm text-gray-600 hover:border-gray-300 transition">
                <span>
                    @if($sortBy == 'newest')
                        {{ __('documents.newest_first') }}
                    @elseif($sortBy == 'oldest')
                        {{ __('documents.oldest_first') }}
                    @else
                        {{ __('documents.name_asc') }}
                    @endif
                </span>
                <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
            </button>
            <div x-show="open"
                 @click.away="open = false"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-full mt-2 w-44 bg-white rounded-xl shadow-lg border z-20">
                <button wire:click="sortByOption('newest')" @click="open = false"
                        class="w-full text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} px-4 py-2 text-sm hover:bg-gray-50 rounded-t-xl {{ $sortBy == 'newest' ? 'text-teal-600 font-semibold bg-teal-50' : 'text-gray-700' }}">
                    <i class="fa-solid fa-clock {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('documents.newest_first') }}
                </button>
                <button wire:click="sortByOption('oldest')" @click="open = false"
                        class="w-full text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} px-4 py-2 text-sm hover:bg-gray-50 {{ $sortBy == 'oldest' ? 'text-teal-600 font-semibold bg-teal-50' : 'text-gray-700' }}">
                    <i class="fa-solid fa-clock-rotate-left {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('documents.oldest_first') }}
                </button>
                <button wire:click="sortByOption('name')" @click="open = false"
                        class="w-full text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} px-4 py-2 text-sm hover:bg-gray-50 rounded-b-xl {{ $sortBy == 'name' ? 'text-teal-600 font-semibold bg-teal-50' : 'text-gray-700' }}">
                    <i class="fa-solid fa-arrow-down-a-z {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('documents.name_asc') }}
                </button>
            </div>
        </div>
    </div>

    {{-- Folders Grid --}}
    @if($folders->count() > 0)
        <div>
            <h3 class="text-lg font-semibold mb-3">{{ __('documents.folders') }}</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
                @foreach($folders as $folder)
                    <div class="bg-white rounded-lg p-4 shadow hover:shadow-md transition cursor-pointer group"
                         x-data="{
                             dragOver: false,
                             handleDragOver(e) {
                                 e.preventDefault();
                                 this.dragOver = true;
                             },
                             handleDragLeave(e) {
                                 this.dragOver = false;
                             },
                             handleDrop(e) {
                                 e.preventDefault();
                                 this.dragOver = false;
                                 const documentId = e.dataTransfer.getData('documentId');
                                 if (documentId) {
                                     @this.call('moveToFolder', documentId, {{ $folder->id }});
                                 }
                             }
                         }"
                         @dragover="handleDragOver"
                         @dragleave="handleDragLeave"
                         @drop="handleDrop"
                         :class="{ 'ring-4 ring-teal-500 bg-teal-50': dragOver }">
                        <div class="flex flex-col items-center">
                            <i class="fa-solid fa-folder text-5xl mb-2" style="color: {{ $folder->color }}"></i>
                            <p class="text-sm font-medium text-center truncate w-full">{{ $folder->name }}</p>
                            <p class="text-xs text-gray-500">{{ $folder->documents_count }} {{ __('documents.files') }}</p>
                        </div>

                        <div class="mt-2 flex gap-2 opacity-0 group-hover:opacity-100 transition">
                            <button wire:click="openShareModal('folder', {{ $folder->id }})"
                                    class="flex-1 text-xs px-2 py-1 bg-indigo-100 text-indigo-600 rounded hover:bg-indigo-200"
                                    title="{{ __('documents.manage_access') }}">
                                <i class="fa-solid fa-share-nodes"></i>
                            </button>
                            <button wire:click="confirmDelete('folder', {{ $folder->id }})"
                                    class="flex-1 text-xs px-2 py-1 bg-red-100 text-red-600 rounded hover:bg-red-200">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                        @if($folder->sharedUsers && $folder->sharedUsers->count() > 0)
                            <div class="mt-2 flex items-center gap-1">
                                <i class="fa-solid fa-users text-indigo-500 text-xs"></i>
                                <span class="text-xs text-gray-500">{{ __('documents.shared_with') }}: {{ $folder->sharedUsers->count() }}</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Documents Grid --}}
    @if($documents->count() > 0)
        <div>
            <h3 class="text-lg font-semibold mb-3">{{ __('documents.files') }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($documents as $document)
                    <div class="bg-white rounded-lg p-4 shadow hover:shadow-md transition group"
                         draggable="true"
                         x-data="{
                             dragStart(e) {
                                 e.dataTransfer.effectAllowed = 'move';
                                 e.dataTransfer.setData('documentId', {{ $document->id }});
                                 e.target.classList.add('opacity-50');
                             },
                             dragEnd(e) {
                                 e.target.classList.remove('opacity-50');
                             }
                         }"
                         @dragstart="dragStart"
                         @dragend="dragEnd">
                        <div class="flex items-start gap-3">
                            <div class="text-3xl">
                                @include('documents.partials.file-icon', ['type' => $document->file_type])
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium truncate">{{ $document->name }}</p>
                                <p class="text-xs text-gray-500">{{ $document->file_type }} • {{ number_format($document->file_size / 1024, 2) }} KB</p>
                                <p class="text-xs text-gray-400">{{ $document->created_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        <div class="mt-3 flex gap-2 opacity-0 group-hover:opacity-100 transition">
                            @if(in_array($document->file_type, ['txt', 'html', 'css', 'js', 'json', 'xml', 'py', 'php', 'md']))
                                <button wire:click="openEditModal({{ $document->id }})"
                                        class="flex-1 text-xs px-2 py-1 bg-blue-100 text-blue-600 rounded hover:bg-blue-200">
                                    <i class="fa-solid fa-edit"></i> {{ __('documents.edit') }}
                                </button>
                            @endif

                            <button wire:click="openShareModal('document', {{ $document->id }})"
                                    class="flex-1 text-xs px-2 py-1 bg-indigo-100 text-indigo-600 rounded hover:bg-indigo-200"
                                    title="{{ __('documents.manage_access') }}">
                                <i class="fa-solid fa-share-nodes"></i>
                            </button>

                            <button wire:click="openMoveModal({{ $document->id }})"
                                    class="flex-1 text-xs px-2 py-1 bg-purple-100 text-purple-600 rounded hover:bg-purple-200"
                                    title="{{ __('documents.move') }}">
                                <i class="fa-solid fa-folder-arrow-up"></i>
                            </button>

                            <a href="{{ route('documents.download', $document) }}"
                               class="flex-1 text-center text-xs px-2 py-1 bg-green-100 text-green-600 rounded hover:bg-green-200">
                                <i class="fa-solid fa-download"></i>
                            </a>

                            <button wire:click="confirmDelete('document', {{ $document->id }})"
                                    class="flex-1 text-xs px-2 py-1 bg-red-100 text-red-600 rounded hover:bg-red-200">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($folders->count() === 0 && $documents->count() === 0)
        <div class="text-center py-12 text-gray-500">
            <i class="fa-solid fa-folder-open text-6xl mb-4 opacity-50"></i>
            <p class="text-lg">{{ __('documents.no_items') }}</p>
            <p class="text-sm">{{ __('documents.create_first') }}</p>
        </div>
    @endif

    {{-- Create Folder Modal --}}
    @if($showCreateFolderModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
             wire:click.self="closeCreateFolderModal">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h3 class="text-lg font-semibold mb-4">{{ __('documents.new_folder') }}</h3>

                <form wire:submit.prevent="createFolder">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">اسم المجلد (العربية)</label>
                                <input type="text"
                                       wire:model="folderName.ar"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-[#00838f] transition-shadow"
                                       placeholder="أدخل اسم المجلد بالعربية">
                                @error('folderName.ar') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Folder Name (English)</label>
                                <input type="text"
                                       wire:model="folderName.en"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-[#00838f] transition-shadow"
                                       placeholder="Enter folder name in English">
                                @error('folderName.en') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">{{ __('documents.color') }}</label>
                        <input type="color"
                               wire:model="folderColor"
                               class="w-20 h-10 border rounded cursor-pointer">
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button"
                                wire:click="closeCreateFolderModal"
                                class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                            {{ __('documents.cancel') }}
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-teal-600 text-white rounded-md hover:bg-teal-700">
                            {{ __('documents.create') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Create File Modal --}}
    @if($showCreateFileModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
             wire:click.self="closeCreateFileModal">
            <div class="bg-white rounded-lg p-6 w-full max-w-4xl max-h-[90vh] overflow-y-auto">
                <h3 class="text-lg font-semibold mb-4">{{ __('documents.new_file') }}</h3>

                <form wire:submit.prevent="createFile">
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">{{ __('documents.file_name') }}</label>
                        <input type="text"
                               wire:model="fileName"
                               class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-blue-500"
                               placeholder="example.txt">
                        @error('fileName') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">{{ __('documents.content') }}</label>
                        <textarea wire:model="fileContent"
                                  rows="15"
                                  class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-blue-500 font-mono text-sm"
                                  placeholder="{{ __('documents.enter_content') }}"></textarea>
                        @error('fileContent') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button"
                                wire:click="closeCreateFileModal"
                                class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                            {{ __('documents.cancel') }}
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            {{ __('documents.create') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Upload Modal --}}
    @if($showUploadModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
             wire:click.self="closeUploadModal">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h3 class="text-lg font-semibold mb-4">{{ __('documents.upload') }}</h3>
                <livewire:file-upload :folderId="$currentFolderId" />
            </div>
        </div>
    @endif

    {{-- Edit Modal --}}
    @if($showEditModal && $editingDocument)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
             wire:click.self="closeEditModal">
            <div class="bg-white rounded-lg p-6 w-full max-w-4xl max-h-[90vh] overflow-y-auto">
                <h3 class="text-lg font-semibold mb-4">{{ __('documents.edit') }}: {{ $editingDocument->name }}</h3>

                <form wire:submit.prevent="saveEdit">
                    <div class="mb-4">
                        <textarea wire:model="editContent"
                                  rows="20"
                                  class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-blue-500 font-mono text-sm"></textarea>
                        @error('editContent') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button"
                                wire:click="closeEditModal"
                                class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                            {{ __('documents.cancel') }}
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            {{ __('documents.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Delete Confirmation Modal --}}
    @if($showDeleteModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
             wire:click.self="closeDeleteModal">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h3 class="text-lg font-semibold mb-4 text-red-600">{{ __('documents.confirm_delete') }}</h3>
                <p class="mb-6">{{ __('documents.delete_warning') }}</p>

                <div class="flex justify-end gap-3">
                    <button wire:click="closeDeleteModal"
                            class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                        {{ __('documents.cancel') }}
                    </button>
                    <button wire:click="delete"
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        {{ __('documents.delete') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Move Modal --}}
    @if($showMoveModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
             wire:click.self="closeMoveModal">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h3 class="text-lg font-semibold mb-4">{{ __('documents.move_to_folder') }}</h3>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">{{ __('documents.select_destination') }}</label>

                    {{-- Root folder option --}}
                    <div class="mb-2">
                        <label class="flex items-center p-3 border rounded-md cursor-pointer hover:bg-gray-50 transition">
                            <input type="radio"
                                   wire:model="targetFolderId"
                                   value=""
                                   class="mr-3">
                            <i class="fa-solid fa-home text-gray-500 mr-2"></i>
                            <span>{{ __('documents.root_folder') }}</span>
                        </label>
                    </div>

                    {{-- All folders --}}
                    @foreach($this->getAllFolders() as $folder)
                        <div class="mb-2">
                            <label class="flex items-center p-3 border rounded-md cursor-pointer hover:bg-gray-50 transition">
                                <input type="radio"
                                       wire:model="targetFolderId"
                                       value="{{ $folder->id }}"
                                       class="mr-3">
                                <i class="fa-solid fa-folder mr-2" style="color: {{ $folder->color }}"></i>
                                <span>{{ $folder->name }}</span>
                                <span class="ml-auto text-xs text-gray-500">({{ $folder->documents_count }} {{ __('documents.files') }})</span>
                            </label>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-end gap-3">
                    <button wire:click="closeMoveModal"
                            class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                        {{ __('documents.cancel') }}
                    </button>
                    <button wire:click="moveToSelectedFolder"
                            class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700">
                        {{ __('documents.move') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Share/Access Modal --}}
    @if($showShareModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
             wire:click.self="closeShareModal">
            <div class="bg-white rounded-lg p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-share-nodes text-indigo-600"></i>
                        {{ __('documents.manage_access') }}
                    </h3>
                    <button wire:click="closeShareModal" class="text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>

                @if($sharingItem)
                    <div class="bg-gray-50 rounded-lg p-4 mb-4">
                        <div class="flex items-center gap-3">
                            @if($sharingType === 'folder')
                                <i class="fa-solid fa-folder text-3xl" style="color: {{ $sharingItem->color ?? '#00838f' }}"></i>
                            @else
                                <div class="text-3xl">
                                    @include('documents.partials.file-icon', ['type' => $sharingItem->file_type ?? 'file'])
                                </div>
                            @endif
                            <div>
                                <p class="font-medium">{{ $sharingItem->name }}</p>
                                <p class="text-xs text-gray-500">{{ $sharingType === 'folder' ? __('documents.folder') : __('documents.file') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <p class="text-sm text-gray-600 mb-4">{{ __('documents.access_description') }}</p>

                {{-- Search Users --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">{{ __('documents.add_user') }}</label>
                    <div class="relative">
                        <input type="text"
                               wire:model.live.debounce.300ms="searchUserQuery"
                               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="{{ __('documents.search_users_placeholder') }}">
                        <i class="fa-solid fa-search absolute {{ app()->getLocale() == 'ar' ? 'left-3' : 'right-3' }} top-1/2 -translate-y-1/2 text-gray-400"></i>
                    </div>

                    {{-- Search Results --}}
                    @if($searchUserQuery && $searchResults && count($searchResults) > 0)
                        <div class="mt-2 border rounded-lg max-h-40 overflow-y-auto">
                            @foreach($searchResults as $user)
                                <button wire:click="addUserAccess({{ $user->id }})"
                                        class="w-full flex items-center gap-3 p-3 hover:bg-gray-50 transition text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}">
                                    <img src="{{ $user->avatar_url }}"
                                         alt="{{ $user->name }}"
                                         class="w-8 h-8 rounded-full">
                                    <div>
                                        <p class="font-medium text-sm">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                    </div>
                                    <i class="fa-solid fa-plus {{ app()->getLocale() == 'ar' ? 'mr-auto' : 'ml-auto' }} text-indigo-600"></i>
                                </button>
                            @endforeach
                        </div>
                    @elseif($searchUserQuery && (!$searchResults || count($searchResults) === 0))
                        <p class="text-sm text-gray-500 mt-2 text-center py-2">{{ __('documents.no_users_found') }}</p>
                    @endif
                </div>

                {{-- Current Shared Users --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">{{ __('documents.shared_with') }}</label>
                    @if($sharedUsers && count($sharedUsers) > 0)
                        <div class="space-y-2">
                            @foreach($sharedUsers as $access)
                                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                                    <img src="{{ $access->user->avatar_url }}"
                                         alt="{{ $access->user->name }}"
                                         class="w-10 h-10 rounded-full">
                                    <div class="flex-1">
                                        <p class="font-medium text-sm">{{ $access->user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $access->user->email }}</p>
                                    </div>
                                    <select wire:change="updateUserPermission({{ $access->id }}, $event.target.value)"
                                            class="text-sm border rounded-md px-2 py-1 focus:ring-2 focus:ring-indigo-500">
                                        <option value="view" {{ $access->permission === 'view' ? 'selected' : '' }}>{{ __('documents.can_view') }}</option>
                                        <option value="edit" {{ $access->permission === 'edit' ? 'selected' : '' }}>{{ __('documents.can_edit') }}</option>
                                    </select>
                                    <button wire:click="removeUserAccess({{ $access->id }})"
                                            class="text-red-500 hover:text-red-700 transition p-1"
                                            title="{{ __('documents.delete') }}">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6 text-gray-500 bg-gray-50 rounded-lg">
                            <i class="fa-solid fa-users text-3xl mb-2 opacity-50"></i>
                            <p class="text-sm">{{ __('documents.no_shared_users') }}</p>
                        </div>
                    @endif
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button wire:click="closeShareModal"
                            class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300 transition">
                        {{ __('documents.close') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
