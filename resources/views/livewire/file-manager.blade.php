<div class="flex gap-6 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : 'flex-row' }}">
    {{-- Main Content --}}
    <div class="flex-1">
        {{-- Header with gradient --}}
        <div class="bg-gradient-to-r from-teal-50 via-purple-50 to-pink-50 rounded-3xl p-8 mb-6">
            <h1 class="text-3xl font-bold text-[#00838f] mb-6">{{ __('documents.resources_documents') }}</h1>

            {{-- Actions Bar --}}
            <div class="flex items-center justify-between">
                {{-- Breadcrumb --}}
                <div class="flex items-center gap-2 text-[#00838f] font-semibold">
                    <a href="{{ route('dashboard.file-manager') }}" class="hover:underline px-3 py-2 rounded-lg transition">
                        <i class="fa-solid fa-home mr-1"></i>
                        {{ __('documents.all_folders') }}
                    </a>
                    @foreach($breadcrumbs as $crumb)
                        <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-gray-400 text-xs mx-1"></i>
                        @if($loop->last)
                            <span class="px-3 py-2">{{ $crumb['name'] }}</span>
                        @else
                            <button wire:click="openFolder({{ $crumb['id'] }})" class="hover:underline px-3 py-2 rounded-lg transition">
                                {{ $crumb['name'] }}
                            </button>
                        @endif
                    @endforeach
                </div>

                {{-- Right Actions --}}
                <div class="flex items-center gap-3">
                    <button wire:click="openAccessModal" class="px-5 py-2.5 bg-indigo-500 text-white rounded-xl hover:bg-indigo-600 transition font-semibold text-sm shadow-sm">
                        <i class="fa-solid fa-users {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('documents.manage_access') }}
                    </button>
                    <button wire:click="openCreateFileModal" class="px-5 py-2.5 bg-white border-2 border-purple-500 text-purple-500 rounded-xl hover:bg-purple-500 hover:text-white transition font-semibold text-sm">
                        <i class="fa-solid fa-file-circle-plus {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('documents.create_file') }}
                    </button>
                    <button wire:click="openUploadModal" class="px-5 py-2.5 bg-white border-2 border-[#00838f] text-[#00838f] rounded-xl hover:bg-[#00838f] hover:text-white transition font-semibold text-sm">
                        <i class="fa-solid fa-upload {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('documents.upload_file') }}
                    </button>
                    <button wire:click="openCreateFolderModal" class="px-5 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm shadow-sm">
                        <i class="fa-solid fa-folder-plus {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('documents.create_folder') }}
                    </button>

                    {{-- Sort Dropdown --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-600 hover:border-gray-300 transition">
                            <span>
                                @if($sort == 'newest')
                                    {{ __('documents.newest_first') }}
                                @elseif($sort == 'oldest')
                                    {{ __('documents.oldest_first') }}
                                @else
                                    {{ __('documents.name_asc') }}
                                @endif
                            </span>
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-full mt-2 w-44 bg-white rounded-xl shadow-lg border z-20">
                            <button wire:click="$set('sort', 'newest')" class="block w-full text-left px-4 py-2 text-sm hover:bg-gray-50 rounded-t-xl {{ $sort == 'newest' ? 'text-[#00838f] font-semibold bg-teal-50' : 'text-gray-700' }}">
                                <i class="fa-solid fa-clock {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                                {{ __('documents.newest_first') }}
                            </button>
                            <button wire:click="$set('sort', 'oldest')" class="block w-full text-left px-4 py-2 text-sm hover:bg-gray-50 {{ $sort == 'oldest' ? 'text-[#00838f] font-semibold bg-teal-50' : 'text-gray-700' }}">
                                <i class="fa-solid fa-clock-rotate-left {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                                {{ __('documents.oldest_first') }}
                            </button>
                            <button wire:click="$set('sort', 'name')" class="block w-full text-left px-4 py-2 text-sm hover:bg-gray-50 rounded-b-xl {{ $sort == 'name' ? 'text-[#00838f] font-semibold bg-teal-50' : 'text-gray-700' }}">
                                <i class="fa-solid fa-arrow-down-a-z {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                                {{ __('documents.name_asc') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Items Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 min-h-[400px]">
            {{-- Folders --}}
            @foreach($folders as $folder)
                <div class="cursor-pointer group relative {{ $selectedType === 'folder' && $selectedId === $folder->id ? 'ring-2 ring-[#00838f]' : '' }}"
                     wire:click="selectItem('folder', {{ $folder->id }})"
                     @dblclick="$wire.openFolder({{ $folder->id }})">
                    <div class="bg-white rounded-2xl border-2 border-gray-100 p-5 hover:shadow-md transition-all min-h-[140px] flex flex-col items-center justify-center">
                        <div class="text-5xl mb-3" style="color: {{ $folder->color ?? '#00838f' }}">
                            <i class="fa-solid fa-folder"></i>
                        </div>
                        <h4 class="text-sm font-bold text-gray-800 text-center truncate w-full">{{ $folder->name }}</h4>
                        @if($folder->user_id !== Auth::id())
                            <span class="text-xs text-blue-500 mt-1 flex items-center gap-1">
                                <i class="fa-solid fa-users"></i>
                                {{ __('documents.shared') }}
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- Documents --}}
            @foreach($documents as $document)
                <div class="cursor-pointer group relative {{ $selectedType === 'document' && $selectedId === $document->id ? 'ring-2 ring-[#00838f]' : '' }}"
                     wire:click="selectItem('document', {{ $document->id }})">
                    <div class="bg-white rounded-2xl border-2 border-dashed border-gray-200 p-5 hover:shadow-md transition-all min-h-[140px] flex flex-col items-center justify-center">
                        <div class="mb-3">
                            @include('documents.partials.file-icon', ['type' => $document->file_type ?? 'file'])
                        </div>
                        <h4 class="text-xs font-semibold text-gray-700 text-center truncate w-full" title="{{ $document->name }}">{{ $document->name }}</h4>
                        @if($document->user_id !== Auth::id())
                            <span class="text-xs text-blue-500 mt-1 flex items-center gap-1">
                                <i class="fa-solid fa-users"></i>
                                {{ __('documents.shared') }}
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- Empty State --}}
            @if($folders->isEmpty() && $documents->isEmpty())
                <div class="col-span-full text-center py-16">
                    <div class="w-24 h-24 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                        <i class="fa-solid fa-folder-open text-4xl text-gray-300"></i>
                    </div>
                    <p class="text-gray-400 mb-4">{{ __('documents.empty_folder') }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Right Sidebar --}}
    <div class="w-72 shrink-0 hidden lg:block">
        <div class="bg-white rounded-2xl border border-gray-100 p-5 sticky top-6">
            @if(!$selectedItem)
                {{-- Default State --}}
                <h3 class="font-bold text-gray-800 mb-4">{{ __('documents.folder_details') }}</h3>
                <div class="text-center py-8">
                    <i class="fa-solid fa-hand-pointer text-4xl text-gray-200 mb-4"></i>
                    <p class="text-gray-400 text-sm">{{ __('documents.select_item_hint') }}</p>
                </div>
            @elseif($selectedType === 'folder')
                {{-- Folder Details --}}
                <h3 class="font-bold text-gray-800 mb-4">{{ __('documents.folder_details') }}</h3>
                <div class="bg-gray-50 rounded-xl p-4 mb-5 flex flex-col items-center">
                    <div class="text-5xl mb-2" style="color: {{ $selectedItem->color ?? '#00838f' }}">
                        <i class="fa-solid fa-folder"></i>
                    </div>
                    <p class="font-bold text-gray-800 text-center">{{ $selectedItem->name }}</p>
                </div>

                <h4 class="font-semibold text-gray-700 mb-3">{{ __('documents.folder_overview') }}</h4>
                <div class="space-y-3 text-sm mb-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-layer-group w-4"></i>
                            <span>{{ __('documents.total_files') }}</span>
                        </div>
                        <span class="font-semibold text-gray-800">{{ $selectedItem->documents()->count() }}</span>
                    </div>
                </div>

                @if($selectedItem->description)
                    <div class="mb-5">
                        <h4 class="font-semibold text-gray-700 mb-2">{{ __('documents.description') }}</h4>
                        <p class="text-sm text-gray-500 leading-relaxed">{{ $selectedItem->description }}</p>
                    </div>
                @endif

                {{-- Action Buttons --}}
                <div class="space-y-2">
                    <a href="{{ route('dashboard.folders.download', $selectedItem->id) }}" class="block w-full px-4 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm text-center">
                        <i class="fa-solid fa-download {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>{{ __('documents.download_folder') }}
                    </a>
                    <button wire:click="deleteFolder" class="w-full px-4 py-2.5 bg-red-50 text-red-500 border border-red-200 rounded-xl hover:bg-red-500 hover:text-white transition font-semibold text-sm">
                        <i class="fa-solid fa-trash {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>{{ __('documents.delete') }}
                    </button>
                </div>
            @else
                {{-- Document Details --}}
                <h3 class="font-bold text-gray-800 mb-4">{{ __('documents.file_details') }}</h3>
                <div class="bg-gray-50 rounded-xl p-4 mb-5 flex flex-col items-center">
                    <div class="mb-2">
                        @include('documents.partials.file-icon', ['type' => $selectedItem->file_type ?? 'file'])
                    </div>
                    <p class="font-bold text-gray-800 text-sm text-center">{{ $selectedItem->name }}</p>
                </div>

                <h4 class="font-semibold text-gray-700 mb-3">{{ __('documents.file_overview') }}</h4>
                <div class="space-y-3 text-sm mb-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-user w-4"></i>
                            <span>{{ __('documents.uploaded_by') }}</span>
                        </div>
                        <span class="font-semibold text-gray-800">{{ $selectedItem->user->name ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-calendar w-4"></i>
                            <span>{{ __('documents.uploaded_on') }}</span>
                        </div>
                        <span class="font-semibold text-gray-800">{{ $selectedItem->created_at->format('Y-m-d') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-hard-drive w-4"></i>
                            <span>{{ __('documents.size') }}</span>
                        </div>
                        <span class="font-semibold text-gray-800">{{ $selectedItem->formatted_size ?? '-' }}</span>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="space-y-2">
                    {{-- Preview Button --}}
                    @php
                        $previewableTypes = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'txt', 'html', 'md'];
                        $isPreviewable = in_array(strtolower($selectedItem->file_type ?? ''), $previewableTypes);
                    @endphp
                    @if($isPreviewable)
                        <a href="{{ route('dashboard.file-manager.preview', $selectedItem->id) }}" target="_blank" class="block w-full px-4 py-2.5 bg-purple-500 text-white rounded-xl hover:bg-purple-600 transition font-semibold text-sm text-center">
                            <i class="fa-solid fa-eye {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>{{ __('documents.preview') }}
                        </a>
                    @endif

                    {{-- Edit Button --}}
                    @php
                        $editableTypes = ['txt', 'html', 'md', 'css', 'js', 'json', 'xml', 'py', 'cpp', 'cs', 'java', 'php', 'sql', 'yaml', 'sh'];
                        $isEditable = in_array(strtolower($selectedItem->file_type ?? ''), $editableTypes);
                    @endphp
                    @if($isEditable)
                        <a href="{{ route('dashboard.file-manager.details', $selectedItem->id) }}?edit=true" class="block w-full px-4 py-2.5 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition font-semibold text-sm text-center">
                            <i class="fa-solid fa-edit {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>{{ __('documents.edit') }}
                        </a>
                    @endif

                    <a href="{{ route('dashboard.file-manager.download', $selectedItem->id) }}" class="block w-full px-4 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm text-center">
                        <i class="fa-solid fa-download {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>{{ __('documents.download') }}
                    </a>
                    <button wire:click="deleteDocument" class="w-full px-4 py-2.5 bg-red-50 text-red-500 border border-red-200 rounded-xl hover:bg-red-500 hover:text-white transition font-semibold text-sm">
                        <i class="fa-solid fa-trash {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>{{ __('documents.delete') }}
                    </button>
                </div>
            @endif
        </div>
    </div>

    {{-- Access Management Modal --}}
    @if($showAccessModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" x-data="{ activeTab: 'items', showSearch: false }">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="closeAccessModal"></div>

                <div class="relative bg-white rounded-2xl shadow-xl max-w-2xl w-full p-6">
                    {{-- Header --}}
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-gray-900">{{ __('documents.manage_access') }}</h3>
                        <button wire:click="closeAccessModal" class="text-gray-400 hover:text-gray-600 transition">
                            <i class="fa-solid fa-times text-lg"></i>
                        </button>
                    </div>

                    {{-- Description --}}
                    <p class="text-sm text-gray-500 mb-4 leading-relaxed">
                        {{ __('documents.access_description') }}
                    </p>

                    {{-- Tabs --}}
                    <div class="flex border-b border-gray-200 mb-4">
                        <button @click="activeTab = 'items'"
                                :class="activeTab === 'items' ? 'border-[#00838f] text-[#00838f]' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="px-4 py-2 border-b-2 font-semibold text-sm transition">
                            <i class="fa-solid fa-folder-open {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                            {{ __('documents.select_items') }}
                        </button>
                        <button @click="activeTab = 'users'"
                                :class="activeTab === 'users' ? 'border-[#00838f] text-[#00838f]' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="px-4 py-2 border-b-2 font-semibold text-sm transition">
                            <i class="fa-solid fa-users {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                            {{ __('documents.select_users') }}
                        </button>
                    </div>

                    {{-- Items Tab --}}
                    <div x-show="activeTab === 'items'" class="mb-4">
                        <div class="max-h-64 overflow-y-auto border border-gray-200 rounded-xl p-3">
                            {{-- Folders --}}
                            @if(count($allFolders) > 0)
                                <div class="mb-3">
                                    <h5 class="text-xs font-semibold text-gray-500 uppercase mb-2">{{ __('documents.folders') }}</h5>
                                    <div class="space-y-2">
                                        @foreach($allFolders as $folder)
                                            <label class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 cursor-pointer transition">
                                                <input type="checkbox"
                                                       wire:model.live="selectedFolders"
                                                       value="{{ $folder->id }}"
                                                       class="w-4 h-4 text-[#00838f] border-gray-300 rounded focus:ring-[#00838f]">
                                                <i class="fa-solid fa-folder text-xl" style="color: {{ $folder->color ?? '#00838f' }}"></i>
                                                <span class="text-sm text-gray-700">{{ $folder->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- Documents --}}
                            @if(count($allDocuments) > 0)
                                <div>
                                    <h5 class="text-xs font-semibold text-gray-500 uppercase mb-2">{{ __('documents.files') }}</h5>
                                    <div class="space-y-2">
                                        @foreach($allDocuments as $doc)
                                            <label class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 cursor-pointer transition">
                                                <input type="checkbox"
                                                       wire:model.live="selectedDocuments"
                                                       value="{{ $doc->id }}"
                                                       class="w-4 h-4 text-[#00838f] border-gray-300 rounded focus:ring-[#00838f]">
                                                <i class="fa-solid fa-file text-xl text-gray-400"></i>
                                                <span class="text-sm text-gray-700">{{ $doc->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if(count($allFolders) == 0 && count($allDocuments) == 0)
                                <p class="text-center text-gray-400 py-8">{{ __('documents.no_items') }}</p>
                            @endif
                        </div>

                        {{-- Selected Count --}}
                        <div class="mt-2 text-sm text-gray-500">
                            {{ __('documents.selected') }}:
                            <span class="font-semibold text-[#00838f]">{{ count($selectedFolders) + count($selectedDocuments) }}</span>
                        </div>
                    </div>

                    {{-- Users Tab --}}
                    <div x-show="activeTab === 'users'" class="mb-4">
                        {{-- Search Box --}}
                        <div class="mb-4">
                            <input type="text"
                                   wire:model.live.debounce.300ms="userSearch"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] text-sm"
                                   placeholder="{{ __('documents.search_by_name_or_email') }}">
                        </div>

                        {{-- Available Users List --}}
                        <div class="mb-4">
                            <h5 class="text-sm font-semibold text-gray-700 mb-3">{{ __('documents.available_users') }}</h5>
                            <div class="max-h-64 overflow-y-auto border border-gray-200 rounded-xl p-3">
                                @if(count($searchResults) > 0)
                                    <div class="space-y-2">
                                        @foreach($searchResults as $user)
                                            <button wire:click="addUser({{ $user['id'] }})"
                                                    class="w-full flex items-center gap-3 px-3 py-2.5 hover:bg-teal-50 rounded-lg transition border border-transparent hover:border-[#00838f]">
                                                <img src="{{ $user['avatar'] }}" alt="{{ $user['name'] }}" class="w-10 h-10 rounded-full border-2 border-gray-200">
                                                <div class="flex-1 text-left">
                                                    <p class="font-semibold text-gray-800 text-sm">{{ $user['name'] }}</p>
                                                    <p class="text-xs text-gray-500">{{ $user['email'] }}</p>
                                                </div>
                                                <i class="fa-solid fa-plus text-[#00838f]"></i>
                                            </button>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-sm text-gray-400 text-center py-8">{{ __('documents.no_users_found') }}</p>
                                @endif
                            </div>
                        </div>

                        {{-- Selected Users --}}
                        @if(count($accessUsers) > 0)
                            <div>
                                <h5 class="text-sm font-semibold text-gray-700 mb-3">{{ __('documents.selected_users') }} ({{ count($accessUsers) }})</h5>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($accessUsers as $index => $user)
                                        <div class="flex items-center gap-2 bg-teal-50 border-2 border-[#00838f] rounded-full px-3 py-2 transition">
                                            <img src="{{ $user['avatar'] }}" alt="{{ $user['name'] }}" class="w-7 h-7 rounded-full border border-gray-200">
                                            <span class="text-sm font-semibold text-gray-800">{{ $user['name'] }}</span>
                                            <button wire:click="removeUser({{ $user['id'] }})"
                                                    class="w-5 h-5 rounded-full bg-red-500 text-white hover:bg-red-600 flex items-center justify-center transition">
                                                <i class="fa-solid fa-times text-xs"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="text-center py-4 bg-gray-50 rounded-xl">
                                <i class="fa-solid fa-users text-3xl text-gray-300 mb-2"></i>
                                <p class="text-gray-400 text-sm">{{ __('documents.no_users_selected') }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
                        <button wire:click="closeAccessModal"
                                class="flex-1 px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-semibold text-sm">
                            {{ __('documents.cancel') }}
                        </button>
                        <button wire:click="saveAccess"
                                class="flex-1 px-6 py-3 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm"
                                {{ (count($selectedFolders) + count($selectedDocuments) == 0) || count($accessUsers) == 0 ? 'disabled' : '' }}>
                            {{ __('documents.update') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Create Folder Modal --}}
    @if($showCreateFolderModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="closeCreateFolderModal"></div>

                <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">
                        <i class="fa-solid fa-folder-plus text-[#00838f] {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('documents.create_folder') }}
                    </h3>

                    <div class="mb-4 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">اسم المجلد (العربية)</label>
                            <input type="text" wire:model="folderName.ar" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f]" placeholder="العنوان بالعربية">
                            @error('folderName.ar') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Folder Name (English)</label>
                            <input type="text" wire:model="folderName.en" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f]" placeholder="Folder Name in English">
                            @error('folderName.en') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-5 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">وصف المجلد (العربية)</label>
                            <textarea wire:model="folderDescription.ar" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] resize-none" placeholder="الوصف بالعربية"></textarea>
                            @error('folderDescription.ar') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Folder Description (English)</label>
                            <textarea wire:model="folderDescription.en" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] resize-none" placeholder="Description in English"></textarea>
                            @error('folderDescription.en') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.folder_color') }}</label>
                        <div class="flex gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" wire:model="folderColor" value="#00838f" class="hidden">
                                <div class="w-8 h-8 rounded-full bg-[#00838f] {{ $folderColor === '#00838f' ? 'ring-2 ring-offset-2 ring-[#00838f]' : '' }}"></div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" wire:model="folderColor" value="#f59e0b" class="hidden">
                                <div class="w-8 h-8 rounded-full bg-[#f59e0b] {{ $folderColor === '#f59e0b' ? 'ring-2 ring-offset-2 ring-[#f59e0b]' : '' }}"></div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" wire:model="folderColor" value="#8b5cf6" class="hidden">
                                <div class="w-8 h-8 rounded-full bg-[#8b5cf6] {{ $folderColor === '#8b5cf6' ? 'ring-2 ring-offset-2 ring-[#8b5cf6]' : '' }}"></div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" wire:model="folderColor" value="#ef4444" class="hidden">
                                <div class="w-8 h-8 rounded-full bg-[#ef4444] {{ $folderColor === '#ef4444' ? 'ring-2 ring-offset-2 ring-[#ef4444]' : '' }}"></div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" wire:model="folderColor" value="#10b981" class="hidden">
                                <div class="w-8 h-8 rounded-full bg-[#10b981] {{ $folderColor === '#10b981' ? 'ring-2 ring-offset-2 ring-[#10b981]' : '' }}"></div>
                            </label>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <button wire:click="closeCreateFolderModal" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-semibold">
                            {{ __('documents.cancel') }}
                        </button>
                        <button wire:click="createFolder" class="px-6 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold">
                            <i class="fa-solid fa-folder-plus {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                            {{ __('documents.create') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Upload Modal --}}
    @if($showUploadModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="closeUploadModal"></div>

                <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">
                        <i class="fa-solid fa-upload text-[#00838f] {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('documents.upload_file') }}
                    </h3>

                    <div class="mb-4 space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.file_title') }} (العربية)</label>
                            <input type="text" wire:model="fileTitle.ar" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f]" placeholder="العنوان بالعربية">
                            @error('fileTitle.ar') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.file_title') }} (English)</label>
                            <input type="text" wire:model="fileTitle.en" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f]" placeholder="Title in English">
                            @error('fileTitle.en') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-6 space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.description') }} (العربية)</label>
                            <textarea wire:model="fileDescription.ar" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] resize-none" placeholder="الوصف بالعربية"></textarea>
                            @error('fileDescription.ar') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.description') }} (English)</label>
                            <textarea wire:model="fileDescription.en" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] resize-none" placeholder="Description in English"></textarea>
                            @error('fileDescription.en') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.select_file') }}</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center">
                            <i class="fa-solid fa-cloud-arrow-up text-4xl text-gray-400 mb-3"></i>
                            <p class="text-gray-600 mb-2">{{ __('documents.drag_drop') }}</p>
                            <p class="text-gray-400 text-sm mb-4">{{ __('documents.or') }}</p>
                            <input type="file" wire:model="uploadedFile" class="hidden" id="file-upload">
                            <label for="file-upload" class="px-4 py-2 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition cursor-pointer inline-block">
                                {{ __('documents.browse') }}
                            </label>
                        </div>
                        @if($uploadedFile)
                            <p class="text-sm text-gray-600 mt-2">{{ $uploadedFile->getClientOriginalName() }}</p>
                        @endif
                        @error('uploadedFile') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <button wire:click="closeUploadModal" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-semibold">
                            {{ __('documents.cancel') }}
                        </button>
                        <button wire:click="uploadFile" class="px-6 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold">
                            <i class="fa-solid fa-upload {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                            {{ __('documents.upload') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Create File Modal - Redirect to old page with Monaco Editor --}}
    @if($showCreateFileModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="closeCreateFileModal"></div>

                <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">
                        <i class="fa-solid fa-file-circle-plus text-purple-500 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('documents.create_file') }}
                    </h3>

                    <p class="text-gray-600 mb-6">{{ __('documents.create_file') }} يتطلب محرر الأكواد. سيتم فتح الصفحة الكاملة.</p>

                    <div class="flex items-center justify-end gap-3">
                        <button wire:click="closeCreateFileModal" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-semibold">
                            {{ __('documents.cancel') }}
                        </button>
                        <a href="{{ route('dashboard.file-manager') }}?create=file&folder={{ $currentFolderId }}" class="px-6 py-2.5 bg-purple-500 text-white rounded-xl hover:bg-purple-600 transition font-semibold inline-block">
                            <i class="fa-solid fa-arrow-right {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                            {{ __('documents.continue') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
