@extends('layouts.app')

@section('title', __('documents.title'))

@section('content')
<div class="min-h-screen bg-gradient-to-br from-[#E7E9F8] via-[#F0E6F0] to-[#E6EBF5]">
    <div class="flex">
        {{-- Main Content --}}
        <div class="flex-1 p-6">
            <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-lg p-6 min-h-[80vh]">
                {{-- Header --}}
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-[#00838f]">{{ __('documents.resources_documents') }}</h1>
                </div>

                {{-- Breadcrumbs & Actions --}}
                <div class="flex items-center justify-between mb-6">
                    {{-- Breadcrumbs --}}
                    <div class="flex items-center gap-2 text-sm">
                        <a href="{{ route('documents.index') }}" class="text-[#00838f] font-semibold hover:underline">
                            {{ __('documents.all_folders') }}
                        </a>
                        @foreach($breadcrumbs ?? [] as $crumb)
                            @if(isset($crumb['id']) && isset($crumb['name']))
                                <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-gray-400 text-xs"></i>
                                @if($loop->last)
                                    <span class="text-[#00838f] font-semibold">{{ $crumb['name'] }}</span>
                                @else
                                    <a href="{{ route('documents.index', ['folder' => $crumb['id']]) }}" class="text-[#00838f] hover:underline">
                                        {{ $crumb['name'] }}
                                    </a>
                                @endif
                            @endif
                        @endforeach
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-3">
                        <button onclick="openCreateFolderModal()" class="px-4 py-2 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition font-semibold text-sm">
                            {{ __('documents.create_folder') }}
                        </button>
                        <button onclick="openUploadModal()" class="px-4 py-2 bg-white border-2 border-[#00838f] text-[#00838f] rounded-lg hover:bg-[#00838f] hover:text-white transition font-semibold text-sm">
                            <i class="fa-solid fa-upload {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                            {{ __('documents.upload') }}
                        </button>
                        <div class="relative">
                            <select class="appearance-none bg-white border border-gray-200 rounded-lg px-4 py-2 pr-8 text-sm text-gray-600 cursor-pointer">
                                <option>{{ __('documents.newest_first') }}</option>
                                <option>{{ __('documents.oldest_first') }}</option>
                                <option>{{ __('documents.name_asc') }}</option>
                            </select>
                            <i class="fa-solid fa-chevron-down absolute {{ app()->getLocale() == 'ar' ? 'left-3' : 'right-3' }} top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                        </div>
                    </div>
                </div>

                {{-- Uncategorized Files Notice --}}
                @if(!$currentFolder && $uncategorizedCount > 0)
                    <div class="mb-4 p-3 bg-amber-50 border border-amber-200 rounded-lg text-sm text-amber-700">
                        <i class="fa-solid fa-circle-info {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('documents.uncategorized_notice', ['count' => $uncategorizedCount]) }}
                    </div>
                @endif

                {{-- Folders & Files Grid --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4" id="items-grid">
                    {{-- Uncategorized Files Folder (only at root) --}}
                    @if(!$currentFolder && $uncategorizedCount > 0)
                        <div class="item-card folder-card cursor-pointer group"
                             onclick="loadFolder(null, true)"
                             data-type="uncategorized">
                            <div class="bg-white rounded-2xl border-2 border-dashed border-amber-300 p-4 hover:border-amber-400 hover:shadow-lg transition-all">
                                <div class="flex flex-col items-center">
                                    <div class="text-6xl mb-3 text-amber-400">
                                        <i class="fa-solid fa-folder"></i>
                                    </div>
                                    <h4 class="text-sm font-bold text-amber-600 text-center">{{ __('documents.uncategorized_files') }}</h4>
                                    <p class="text-xs text-gray-400 mt-1">{{ $uncategorizedCount }} {{ __('documents.files') }}</p>
                                </div>
                                <div class="absolute top-2 {{ app()->getLocale() == 'ar' ? 'left-2' : 'right-2' }} opacity-0 group-hover:opacity-100 transition">
                                    <button class="p-1.5 text-gray-400 hover:text-gray-600">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Folders --}}
                    @foreach($folders as $folder)
                        <div class="item-card folder-card cursor-pointer group relative"
                             onclick="selectItem('folder', {{ $folder->id }})"
                             ondblclick="loadFolder({{ $folder->id }})"
                             data-type="folder"
                             data-id="{{ $folder->id }}">
                            <div class="bg-white rounded-2xl border-2 border-gray-100 p-4 hover:border-[#00838f] hover:shadow-lg transition-all">
                                <div class="flex flex-col items-center">
                                    <div class="text-6xl mb-3" style="color: {{ $folder->color }}">
                                        <i class="fa-solid fa-folder"></i>
                                    </div>
                                    <h4 class="text-sm font-bold text-gray-800 text-center truncate w-full">{{ $folder->name }}</h4>
                                    <p class="text-xs text-gray-400 mt-1">{{ $folder->total_files }} {{ __('documents.files') }}</p>
                                </div>
                                <div class="absolute top-2 {{ app()->getLocale() == 'ar' ? 'left-2' : 'right-2' }} opacity-0 group-hover:opacity-100 transition">
                                    <button onclick="event.stopPropagation(); showFolderMenu({{ $folder->id }})" class="p-1.5 text-gray-400 hover:text-gray-600">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- Documents --}}
                    @foreach($documents as $document)
                        <div class="item-card document-card cursor-pointer group relative"
                             onclick="selectItem('document', {{ $document->id }})"
                             data-type="document"
                             data-id="{{ $document->id }}">
                            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-200 p-4 hover:border-[#00838f] hover:shadow-lg transition-all">
                                <div class="flex flex-col items-center">
                                    @if(in_array($document->file_type, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                        <div class="w-full h-24 mb-3 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden">
                                            <i class="fa-solid fa-image text-4xl text-gray-400"></i>
                                        </div>
                                    @else
                                        <div class="h-20 mb-3 flex items-center justify-center">
                                            @include('documents.partials.file-icon', ['type' => $document->file_type])
                                        </div>
                                    @endif
                                    <h4 class="text-xs font-semibold text-gray-700 text-center truncate w-full">{{ $document->file_name }}</h4>
                                </div>
                                <div class="absolute top-2 {{ app()->getLocale() == 'ar' ? 'left-2' : 'right-2' }} opacity-0 group-hover:opacity-100 transition">
                                    <button onclick="event.stopPropagation(); showDocumentMenu({{ $document->id }})" class="p-1.5 text-gray-400 hover:text-gray-600">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- Empty State --}}
                    @if($folders->isEmpty() && $documents->isEmpty() && !$uncategorizedCount)
                        <div class="col-span-full text-center py-16">
                            <div class="w-24 h-24 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                                <i class="fa-solid fa-folder-open text-4xl text-gray-300"></i>
                            </div>
                            <p class="text-gray-400 mb-4">{{ __('documents.empty_folder') }}</p>
                            <div class="flex items-center justify-center gap-3">
                                <button onclick="openCreateFolderModal()" class="px-4 py-2 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition font-semibold text-sm">
                                    {{ __('documents.create_folder') }}
                                </button>
                                <button onclick="openUploadModal()" class="px-4 py-2 border border-[#00838f] text-[#00838f] rounded-lg hover:bg-[#00838f] hover:text-white transition font-semibold text-sm">
                                    {{ __('documents.upload_file') }}
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="w-80 bg-white/80 backdrop-blur-sm border-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} border-gray-200 p-6 hidden lg:block" id="details-sidebar">
            {{-- Default State --}}
            <div id="sidebar-default" class="text-center py-12">
                <i class="fa-solid fa-hand-pointer text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-400 text-sm">{{ __('documents.select_item_hint') }}</p>
            </div>

            {{-- Folder Details --}}
            <div id="sidebar-folder" class="hidden">
                <h3 class="font-bold text-gray-800 mb-4">{{ __('documents.folder_details') }}</h3>
                <div class="bg-gray-50 rounded-xl p-4 mb-4 flex flex-col items-center">
                    <div class="text-6xl mb-2" id="folder-icon-preview">
                        <i class="fa-solid fa-folder text-[#00838f]"></i>
                    </div>
                    <p class="font-bold text-gray-800" id="folder-name-preview">Folder Name</p>
                </div>
                <h4 class="font-semibold text-gray-700 mb-3">{{ __('documents.folder_overview') }}</h4>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-files text-gray-400 w-5"></i>
                        <span class="text-gray-500">{{ __('documents.total_files') }}</span>
                        <span class="ml-auto font-semibold text-gray-800" id="folder-total-files">0</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-user text-gray-400 w-5"></i>
                        <span class="text-gray-500">{{ __('documents.created_by') }}</span>
                        <span class="ml-auto font-semibold text-gray-800" id="folder-created-by">-</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-calendar text-gray-400 w-5"></i>
                        <span class="text-gray-500">{{ __('documents.created_on') }}</span>
                        <span class="ml-auto font-semibold text-gray-800" id="folder-created-at">-</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-hard-drive text-gray-400 w-5"></i>
                        <span class="text-gray-500">{{ __('documents.size') }}</span>
                        <span class="ml-auto font-semibold text-gray-800" id="folder-size">0 B</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-file-lines text-gray-400 w-5"></i>
                        <span class="text-gray-500">{{ __('documents.file_types') }}</span>
                        <span class="ml-auto font-semibold text-gray-800" id="folder-file-types">-</span>
                    </div>
                </div>
                <div class="mt-4">
                    <h4 class="font-semibold text-gray-700 mb-2">{{ __('documents.description') }}</h4>
                    <p class="text-sm text-gray-500" id="folder-description">-</p>
                </div>
                <div class="mt-6 space-y-2">
                    <div class="flex gap-2">
                        <button onclick="editSelectedFolder()" class="flex-1 px-4 py-2 border border-[#00838f] text-[#00838f] rounded-lg hover:bg-[#00838f] hover:text-white transition font-semibold text-sm">
                            <i class="fa-solid fa-pen {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i> {{ __('documents.edit') }}
                        </button>
                        <button onclick="deleteSelectedFolder()" class="flex-1 px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition font-semibold text-sm">
                            <i class="fa-solid fa-trash {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i> {{ __('documents.delete') }}
                        </button>
                    </div>
                </div>
            </div>

            {{-- Document Details --}}
            <div id="sidebar-document" class="hidden">
                <h3 class="font-bold text-gray-800 mb-4">{{ __('documents.file_details') }}</h3>
                <div class="bg-gray-50 rounded-xl p-4 mb-4 flex flex-col items-center">
                    <div id="document-icon-preview" class="mb-2">
                        {{-- Icon will be inserted here --}}
                    </div>
                    <p class="font-bold text-gray-800 text-sm text-center" id="document-name-preview">File Name</p>
                </div>
                <h4 class="font-semibold text-gray-700 mb-3">{{ __('documents.file_overview') }}</h4>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-user text-gray-400 w-5"></i>
                        <span class="text-gray-500">{{ __('documents.uploaded_by') }}</span>
                        <span class="ml-auto font-semibold text-gray-800" id="document-uploaded-by">-</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-calendar text-gray-400 w-5"></i>
                        <span class="text-gray-500">{{ __('documents.uploaded_on') }}</span>
                        <span class="ml-auto font-semibold text-gray-800" id="document-uploaded-at">-</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-hard-drive text-gray-400 w-5"></i>
                        <span class="text-gray-500">{{ __('documents.size') }}</span>
                        <span class="ml-auto font-semibold text-gray-800" id="document-size">0 B</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-file text-gray-400 w-5"></i>
                        <span class="text-gray-500">{{ __('documents.file_type') }}</span>
                        <span class="ml-auto font-semibold text-gray-800" id="document-type">-</span>
                    </div>
                </div>
                <div class="mt-4">
                    <h4 class="font-semibold text-gray-700 mb-2">{{ __('documents.description') }}</h4>
                    <p class="text-sm text-gray-500" id="document-description">-</p>
                </div>
                <div class="mt-6">
                    <a href="#" id="document-preview-link" class="block w-full px-4 py-2 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition font-semibold text-sm text-center">
                        <i class="fa-solid fa-eye {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i> {{ __('documents.preview_manage') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Create Folder Modal --}}
<div id="create-folder-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-start justify-center min-h-screen pt-20 px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeCreateFolderModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">
                <i class="fa-solid fa-folder-plus text-[#00838f] {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                {{ __('documents.create_folder') }}
            </h3>
            <form id="create-folder-form">
                @csrf
                <input type="hidden" name="parent_id" value="{{ $currentFolder?->id }}">
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.folder_name') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="name" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f]" placeholder="{{ __('documents.folder_name_placeholder') }}" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.description') }}</label>
                    <textarea name="description" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] resize-none" placeholder="{{ __('documents.folder_description_placeholder') }}"></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.folder_color') }}</label>
                    <div class="flex gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="color" value="#00838f" class="hidden" checked>
                            <div class="w-8 h-8 rounded-full bg-[#00838f] ring-2 ring-offset-2 ring-[#00838f]"></div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="color" value="#f59e0b" class="hidden">
                            <div class="w-8 h-8 rounded-full bg-[#f59e0b] hover:ring-2 ring-offset-2 ring-[#f59e0b]"></div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="color" value="#10b981" class="hidden">
                            <div class="w-8 h-8 rounded-full bg-[#10b981] hover:ring-2 ring-offset-2 ring-[#10b981]"></div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="color" value="#8b5cf6" class="hidden">
                            <div class="w-8 h-8 rounded-full bg-[#8b5cf6] hover:ring-2 ring-offset-2 ring-[#8b5cf6]"></div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="color" value="#ef4444" class="hidden">
                            <div class="w-8 h-8 rounded-full bg-[#ef4444] hover:ring-2 ring-offset-2 ring-[#ef4444]"></div>
                        </label>
                    </div>
                </div>
                <div class="flex gap-3 justify-end">
                    <button type="button" onclick="closeCreateFolderModal()" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition font-semibold">
                        {{ __('documents.cancel') }}
                    </button>
                    <button type="submit" class="px-6 py-2 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition font-semibold">
                        {{ __('documents.create') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Upload Modal --}}
<div id="upload-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-start justify-center min-h-screen pt-20 px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeUploadModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">
                <i class="fa-solid fa-cloud-arrow-up text-[#00838f] {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                {{ __('documents.upload_file') }}
            </h3>
            <form id="upload-form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="folder_id" value="{{ $currentFolder?->id }}">
                <div class="mb-4">
                    <div id="drop-zone" class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-[#00838f] transition cursor-pointer">
                        <input type="file" id="file-input" name="file" class="hidden" multiple>
                        <i class="fa-solid fa-cloud-arrow-up text-5xl text-gray-300 mb-3"></i>
                        <p class="text-gray-500 text-sm mb-1" id="file-name">{{ __('documents.drag_drop') }}</p>
                        <p class="text-xs text-gray-400">{{ __('documents.max_size') }}</p>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.file_title') }}</label>
                    <input type="text" name="title" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f]" placeholder="{{ __('documents.file_title_placeholder') }}">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.description') }}</label>
                    <textarea name="description" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] resize-none" placeholder="{{ __('documents.file_description_placeholder') }}"></textarea>
                </div>
                <div class="flex gap-3 justify-end">
                    <button type="button" onclick="closeUploadModal()" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition font-semibold">
                        {{ __('documents.cancel') }}
                    </button>
                    <button type="submit" id="upload-btn" class="px-6 py-2 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition font-semibold">
                        {{ __('documents.upload') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Manage Access Modal --}}
<div id="access-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-start justify-center min-h-screen pt-20 px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeAccessModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl max-w-lg w-full p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-gray-900">{{ __('documents.manage_access') }}</h3>
                <button onclick="closeAccessModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>
            <p class="text-sm text-gray-500 mb-6">{{ __('documents.access_description') }}</p>

            {{-- Search Input --}}
            <div class="mb-4">
                <div class="relative">
                    <input type="text" id="user-search" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] {{ app()->getLocale() == 'ar' ? 'pr-10' : 'pl-10' }}" placeholder="{{ __('documents.search_users_placeholder') }}">
                    <i class="fa-solid fa-search absolute {{ app()->getLocale() == 'ar' ? 'right-4' : 'left-4' }} top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>
                <div id="user-search-results" class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-xl shadow-lg hidden max-h-48 overflow-y-auto"></div>
            </div>

            {{-- Selected Users --}}
            <div class="flex flex-wrap gap-2 mb-6" id="selected-users">
                {{-- Add button --}}
                <button type="button" onclick="document.getElementById('user-search').focus()" class="flex items-center justify-center w-10 h-10 border-2 border-dashed border-gray-300 rounded-full hover:border-[#00838f] transition">
                    <i class="fa-solid fa-plus text-gray-400"></i>
                </button>
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-3">
                <button type="button" onclick="closeAccessModal()" class="flex-1 px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-100 transition font-semibold">
                    {{ __('documents.cancel') }}
                </button>
                <button type="button" onclick="saveAccess()" class="flex-1 px-6 py-3 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold">
                    {{ __('documents.update') }}
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let selectedItem = { type: null, id: null };
    let accessUsers = [];
    const currentFolderId = {{ $currentFolder?->id ?? 'null' }};

    // Folder Modal
    function openCreateFolderModal() {
        document.getElementById('create-folder-modal').classList.remove('hidden');
    }
    function closeCreateFolderModal() {
        document.getElementById('create-folder-modal').classList.add('hidden');
        document.getElementById('create-folder-form').reset();
    }

    // Upload Modal
    function openUploadModal() {
        document.getElementById('upload-modal').classList.remove('hidden');
    }
    function closeUploadModal() {
        document.getElementById('upload-modal').classList.add('hidden');
        document.getElementById('upload-form').reset();
        document.getElementById('file-name').textContent = '{{ __("documents.drag_drop") }}';
    }

    // File input handling
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('file-input');
    const fileName = document.getElementById('file-name');

    dropZone?.addEventListener('click', () => fileInput.click());
    dropZone?.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-[#00838f]', 'bg-[#00838f]/5');
    });
    dropZone?.addEventListener('dragleave', () => {
        dropZone.classList.remove('border-[#00838f]', 'bg-[#00838f]/5');
    });
    dropZone?.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-[#00838f]', 'bg-[#00838f]/5');
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            fileName.textContent = e.dataTransfer.files[0].name;
        }
    });
    fileInput?.addEventListener('change', () => {
        if (fileInput.files.length) {
            fileName.textContent = fileInput.files[0].name;
        }
    });

    // Color selection
    document.querySelectorAll('input[name="color"]').forEach(input => {
        input.addEventListener('change', function() {
            document.querySelectorAll('input[name="color"]').forEach(i => {
                i.nextElementSibling.classList.remove('ring-2');
            });
            this.nextElementSibling.classList.add('ring-2');
        });
    });

    // Create Folder Form
    document.getElementById('create-folder-form')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        try {
            const response = await fetch('{{ route("folders.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            const data = await response.json();
            if (data.success) {
                closeCreateFolderModal();
                location.reload();
            } else {
                alert(data.message);
            }
        } catch (error) {
            console.error('Error:', error);
        }
    });

    // Upload Form
    document.getElementById('upload-form')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const btn = document.getElementById('upload-btn');

        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

        try {
            const response = await fetch('{{ route("documents.upload") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            const data = await response.json();
            if (data.success) {
                closeUploadModal();
                location.reload();
            } else {
                alert(data.message);
            }
        } catch (error) {
            console.error('Error:', error);
        } finally {
            btn.disabled = false;
            btn.innerHTML = '{{ __("documents.upload") }}';
        }
    });

    // Select Item
    function selectItem(type, id) {
        // Remove previous selection
        document.querySelectorAll('.item-card').forEach(card => {
            card.querySelector('div').classList.remove('border-[#00838f]', 'bg-[#00838f]/5');
        });

        // Add selection
        const card = document.querySelector(`.item-card[data-type="${type}"][data-id="${id}"]`);
        if (card) {
            card.querySelector('div').classList.add('border-[#00838f]', 'bg-[#00838f]/5');
        }

        selectedItem = { type, id };
        loadItemDetails(type, id);
    }

    // Load Item Details
    async function loadItemDetails(type, id) {
        document.getElementById('sidebar-default').classList.add('hidden');
        document.getElementById('sidebar-folder').classList.add('hidden');
        document.getElementById('sidebar-document').classList.add('hidden');

        if (type === 'folder') {
            const response = await fetch(`/folders/${id}`);
            const data = await response.json();
            if (data.success) {
                const f = data.folder;
                document.getElementById('folder-name-preview').textContent = f.name;
                document.getElementById('folder-icon-preview').innerHTML = `<i class="fa-solid fa-folder" style="color: ${f.color}"></i>`;
                document.getElementById('folder-total-files').textContent = f.total_files;
                document.getElementById('folder-created-by').textContent = f.created_by;
                document.getElementById('folder-created-at').textContent = f.created_at;
                document.getElementById('folder-size').textContent = f.formatted_size;
                document.getElementById('folder-file-types').textContent = f.file_types;
                document.getElementById('folder-description').textContent = f.description || '-';
                document.getElementById('sidebar-folder').classList.remove('hidden');
            }
        } else if (type === 'document') {
            const response = await fetch(`/documents/${id}/details`);
            const data = await response.json();
            if (data.success) {
                const d = data.document;
                document.getElementById('document-name-preview').textContent = d.file_name;
                document.getElementById('document-icon-preview').innerHTML = getFileIconSvg(d.file_type);
                document.getElementById('document-uploaded-by').textContent = d.uploaded_by;
                document.getElementById('document-uploaded-at').textContent = d.created_at;
                document.getElementById('document-size').textContent = d.file_size;
                document.getElementById('document-type').textContent = d.file_type.toUpperCase();
                document.getElementById('document-description').textContent = d.description || '-';
                document.getElementById('document-preview-link').href = `/documents/${id}/download`;
                document.getElementById('sidebar-document').classList.remove('hidden');
            }
        }
    }

    // Load Folder (navigate)
    function loadFolder(id, isUncategorized = false) {
        if (isUncategorized) {
            window.location.href = '{{ route("documents.index") }}?uncategorized=1';
        } else if (id) {
            window.location.href = '{{ route("documents.index") }}?folder=' + id;
        } else {
            window.location.href = '{{ route("documents.index") }}';
        }
    }

    // Delete folder
    async function deleteSelectedFolder() {
        if (!selectedItem.id || selectedItem.type !== 'folder') return;
        if (!confirm('{{ __("documents.confirm_delete_folder") }}')) return;

        try {
            const response = await fetch(`/folders/${selectedItem.id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            const data = await response.json();
            if (data.success) {
                location.reload();
            } else {
                alert(data.message);
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    function getFileIconSvg(type) {
        const icons = {
            'pdf': '<svg class="w-16 h-16" viewBox="0 0 80 80"><rect width="80" height="80" rx="8" fill="#FEE2E2"/><text x="40" y="50" text-anchor="middle" fill="#EF4444" font-size="16" font-weight="bold">PDF</text></svg>',
            'doc': '<svg class="w-16 h-16" viewBox="0 0 80 80"><rect width="80" height="80" rx="8" fill="#DBEAFE"/><text x="40" y="50" text-anchor="middle" fill="#3B82F6" font-size="16" font-weight="bold">DOC</text></svg>',
            'docx': '<svg class="w-16 h-16" viewBox="0 0 80 80"><rect width="80" height="80" rx="8" fill="#DBEAFE"/><text x="40" y="50" text-anchor="middle" fill="#3B82F6" font-size="16" font-weight="bold">DOC</text></svg>',
            'xls': '<svg class="w-16 h-16" viewBox="0 0 80 80"><rect width="80" height="80" rx="8" fill="#D1FAE5"/><text x="40" y="50" text-anchor="middle" fill="#10B981" font-size="16" font-weight="bold">XLS</text></svg>',
            'xlsx': '<svg class="w-16 h-16" viewBox="0 0 80 80"><rect width="80" height="80" rx="8" fill="#D1FAE5"/><text x="40" y="50" text-anchor="middle" fill="#10B981" font-size="16" font-weight="bold">XLS</text></svg>',
            'png': '<svg class="w-16 h-16" viewBox="0 0 80 80"><rect width="80" height="80" rx="8" fill="#E0E7FF"/><path d="M25 55L35 40L45 50L55 35L65 55H25Z" fill="#818CF8"/></svg>',
            'jpg': '<svg class="w-16 h-16" viewBox="0 0 80 80"><rect width="80" height="80" rx="8" fill="#E0E7FF"/><path d="M25 55L35 40L45 50L55 35L65 55H25Z" fill="#818CF8"/></svg>',
        };
        return icons[type?.toLowerCase()] || '<svg class="w-16 h-16" viewBox="0 0 80 80"><rect width="80" height="80" rx="8" fill="#F3F4F6"/><text x="40" y="50" text-anchor="middle" fill="#9CA3AF" font-size="14" font-weight="bold">FILE</text></svg>';
    }

    // ========== MANAGE ACCESS ==========
    function openAccessModal() {
        if (!selectedItem.id || selectedItem.type !== 'folder') return;
        document.getElementById('access-modal').classList.remove('hidden');
        loadFolderAccess(selectedItem.id);
    }

    function closeAccessModal() {
        document.getElementById('access-modal').classList.add('hidden');
        accessUsers = [];
        renderSelectedUsers();
        document.getElementById('user-search').value = '';
        document.getElementById('user-search-results').classList.add('hidden');
    }

    async function loadFolderAccess(folderId) {
        try {
            const response = await fetch(`/folders/${folderId}/access`);
            const data = await response.json();
            if (data.success) {
                accessUsers = data.access.map(a => ({
                    user_id: a.user_id,
                    name: a.name,
                    email: a.email,
                    avatar: a.avatar,
                    permission: a.permission
                }));
                renderSelectedUsers();
            }
        } catch (error) {
            console.error('Error loading access:', error);
        }
    }

    function renderSelectedUsers() {
        const container = document.getElementById('selected-users');
        container.innerHTML = `
            <button type="button" onclick="document.getElementById('user-search').focus()" class="flex items-center justify-center w-10 h-10 border-2 border-dashed border-gray-300 rounded-full hover:border-[#00838f] transition">
                <i class="fa-solid fa-plus text-gray-400"></i>
            </button>
        `;

        accessUsers.forEach(user => {
            const userEl = document.createElement('div');
            userEl.className = 'flex items-center gap-2 bg-gray-100 rounded-full px-3 py-1.5';
            userEl.innerHTML = `
                <img src="${user.avatar || '/images/default-avatar.png'}" class="w-8 h-8 rounded-full object-cover" alt="${user.name}">
                <div class="flex flex-col">
                    <span class="text-sm font-semibold text-gray-800">${user.name}</span>
                    <span class="text-xs text-gray-500">${user.email}</span>
                </div>
                <button type="button" onclick="removeAccessUser(${user.user_id})" class="text-gray-400 hover:text-red-500 {{ app()->getLocale() == 'ar' ? 'mr-2' : 'ml-2' }}">
                    <i class="fa-solid fa-times"></i>
                </button>
            `;
            container.appendChild(userEl);
        });
    }

    function removeAccessUser(userId) {
        accessUsers = accessUsers.filter(u => u.user_id !== userId);
        renderSelectedUsers();
    }

    function addAccessUser(user) {
        if (!accessUsers.find(u => u.user_id === user.id)) {
            accessUsers.push({
                user_id: user.id,
                name: user.name,
                email: user.email,
                avatar: user.avatar,
                permission: 'view'
            });
            renderSelectedUsers();
        }
        document.getElementById('user-search').value = '';
        document.getElementById('user-search-results').classList.add('hidden');
    }

    async function saveAccess() {
        if (!selectedItem.id || selectedItem.type !== 'folder') return;

        try {
            const response = await fetch(`/folders/${selectedItem.id}/access`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    users: accessUsers.map(u => ({
                        user_id: u.user_id,
                        permission: u.permission || 'full'
                    }))
                })
            });
            const data = await response.json();
            if (data.success) {
                closeAccessModal();
                alert('{{ __("documents.access_updated") }}');
            } else {
                alert(data.message);
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    // User search with debounce
    let searchTimeout;
    document.getElementById('user-search')?.addEventListener('input', function(e) {
        clearTimeout(searchTimeout);
        const query = e.target.value.trim();

        if (query.length < 2) {
            document.getElementById('user-search-results').classList.add('hidden');
            return;
        }

        searchTimeout = setTimeout(async () => {
            try {
                const response = await fetch(`/users/search?q=${encodeURIComponent(query)}`);
                const data = await response.json();

                const resultsContainer = document.getElementById('user-search-results');
                if (data.users.length > 0) {
                    resultsContainer.innerHTML = data.users.map(user => `
                        <button type="button" onclick='addAccessUser(${JSON.stringify(user)})' class="w-full flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}">
                            <img src="${user.avatar || '/images/default-avatar.png'}" class="w-10 h-10 rounded-full object-cover" alt="${user.name}">
                            <div>
                                <p class="font-semibold text-gray-800">${user.name}</p>
                                <p class="text-sm text-gray-500">${user.email}</p>
                            </div>
                        </button>
                    `).join('');
                    resultsContainer.classList.remove('hidden');
                } else {
                    resultsContainer.innerHTML = '<p class="px-4 py-3 text-gray-500 text-sm">{{ __("documents.no_users_found") }}</p>';
                    resultsContainer.classList.remove('hidden');
                }
            } catch (error) {
                console.error('Error searching users:', error);
            }
        }, 300);
    });

    // Close search results when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#user-search') && !e.target.closest('#user-search-results')) {
            document.getElementById('user-search-results')?.classList.add('hidden');
        }
    });

    // Edit folder - add manage access button
    function editSelectedFolder() {
        openAccessModal();
    }
</script>
@endpush
@endsection
