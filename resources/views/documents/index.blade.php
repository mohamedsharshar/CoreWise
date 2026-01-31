@extends('layouts.dashboard')

@section('title', __('documents.title'))
@section('page_title', __('documents.resources_documents'))

@push('styles')
<style>
    .folder-card {
        transition: all 0.2s ease;
    }
    .folder-card:hover {
        transform: translateY(-2px);
    }
    .folder-card.selected > div {
        border-color: #00838f !important;
        background-color: rgba(0, 131, 143, 0.05);
    }
    
    /* Code Editor Styles */
    #html-content {
        font-family: 'Courier New', Courier, monospace;
        line-height: 1.5;
        tab-size: 4;
    }
    
    #html-content::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    #html-content::-webkit-scrollbar-track {
        background: #1a1a1a;
    }
    
    #html-content::-webkit-scrollbar-thumb {
        background: #4a4a4a;
        border-radius: 4px;
    }
    
    #html-content::-webkit-scrollbar-thumb:hover {
        background: #5a5a5a;
    }
    
    /* Markdown Preview Styles */
    #md-preview h1 {
        font-size: 2em;
        font-weight: bold;
        margin-bottom: 0.5em;
        border-bottom: 2px solid #e5e7eb;
        padding-bottom: 0.3em;
    }
    
    #md-preview h2 {
        font-size: 1.5em;
        font-weight: bold;
        margin-top: 1em;
        margin-bottom: 0.5em;
    }
    
    #md-preview h3 {
        font-size: 1.25em;
        font-weight: bold;
        margin-top: 0.8em;
        margin-bottom: 0.4em;
    }
    
    #md-preview ul, #md-preview ol {
        margin-left: 1.5em;
        margin-bottom: 1em;
    }
    
    #md-preview li {
        margin-bottom: 0.25em;
    }
    
    #md-preview pre {
        background: #f3f4f6;
        padding: 1em;
        border-radius: 0.5em;
        overflow-x: auto;
        margin: 1em 0;
    }
    
    #md-preview code {
        background: #f3f4f6;
        padding: 0.2em 0.4em;
        border-radius: 0.25em;
        font-family: 'Courier New', Courier, monospace;
        font-size: 0.9em;
    }
    
    #md-preview pre code {
        background: transparent;
        padding: 0;
    }
    
    #md-preview p {
        margin-bottom: 1em;
        line-height: 1.6;
    }
    
    #md-preview a {
        color: #2563eb;
        text-decoration: underline;
    }
    
    #md-preview a:hover {
        color: #1d4ed8;
    }
</style>
@endpush

@section('content')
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
                    <a href="{{ route('dashboard.documents') }}" class="hover:underline">{{ __('documents.all_folders') }}</a>
                    @foreach($breadcrumbs ?? [] as $crumb)
                        @if(isset($crumb['id']) && isset($crumb['name']))
                            <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-gray-400 text-xs mx-1"></i>
                            @if($loop->last)
                                <span>{{ $crumb['name'] }}</span>
                            @else
                                <a href="{{ route('dashboard.documents', ['folder' => $crumb['id']]) }}" class="hover:underline">{{ $crumb['name'] }}</a>
                            @endif
                        @endif
                    @endforeach
                </div>

                {{-- Right Actions --}}
                <div class="flex items-center gap-3">
                    <button onclick="openCreateFileModal()" class="px-5 py-2.5 bg-white border-2 border-purple-500 text-purple-500 rounded-xl hover:bg-purple-500 hover:text-white transition font-semibold text-sm">
                        <i class="fa-solid fa-file-circle-plus {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('documents.create_file') }}
                    </button>
                    <button onclick="openUploadModal()" class="px-5 py-2.5 bg-white border-2 border-[#00838f] text-[#00838f] rounded-xl hover:bg-[#00838f] hover:text-white transition font-semibold text-sm">
                        <i class="fa-solid fa-upload {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('documents.upload_file') }}
                    </button>
                    <button onclick="openCreateFolderModal()" class="px-5 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm shadow-sm">
                        <i class="fa-solid fa-folder-plus {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('documents.create_folder') }}
                    </button>
                    <div class="relative" x-data="{ open: false }" @click.away="open = false">
                        <button @click="open = !open" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-600 hover:border-gray-300 transition">
                            <span>{{ __('documents.newest_first') }}</span>
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </button>
                        <div x-show="open" @click.away="open = false" x-transition class="absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-full mt-2 w-44 bg-white rounded-xl shadow-lg border z-20" style="display: none;">
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-t-xl">{{ __('documents.newest_first') }}</a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ __('documents.oldest_first') }}</a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-b-xl">{{ __('documents.name_asc') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Folders Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4" id="items-grid">
            {{-- Folders --}}
            @foreach($folders as $folder)
                <div class="folder-card cursor-pointer group relative" onclick="selectItem('folder', {{ $folder->id }})" ondblclick="loadFolder({{ $folder->id }})" data-type="folder" data-id="{{ $folder->id }}">
                    <div class="bg-white rounded-2xl border-2 border-gray-100 p-5 hover:shadow-md transition-all min-h-[140px] flex flex-col items-center justify-center">
                        <div class="text-5xl mb-3" style="color: {{ $folder->color ?? '#00838f' }}">
                            <i class="fa-solid fa-folder"></i>
                        </div>
                        <h4 class="text-sm font-bold text-gray-800 text-center truncate w-full">{{ $folder->name }}</h4>
                    </div>
                    <div class="absolute top-3 {{ app()->getLocale() == 'ar' ? 'left-3' : 'right-3' }} opacity-0 group-hover:opacity-100 transition">
                        <button onclick="event.stopPropagation(); showFolderMenu({{ $folder->id }})" class="w-7 h-7 rounded-full bg-white shadow-sm flex items-center justify-center text-gray-400 hover:text-gray-600">
                            <i class="fa-solid fa-ellipsis"></i>
                        </button>
                    </div>
                </div>
            @endforeach

            {{-- Documents --}}
            @foreach($documents as $document)
                <div class="folder-card cursor-pointer group relative" onclick="selectItem('document', {{ $document->id }})" data-type="document" data-id="{{ $document->id }}">
                    <div class="bg-white rounded-2xl border-2 border-dashed border-gray-200 p-5 hover:shadow-md transition-all min-h-[140px] flex flex-col items-center justify-center">
                        <div class="mb-3">
                            @include('documents.partials.file-icon', ['type' => $document->file_type ?? 'file'])
                        </div>
                        <h4 class="text-xs font-semibold text-gray-700 text-center truncate w-full">{{ $document->file_name }}</h4>
                    </div>
                    <div class="absolute top-3 {{ app()->getLocale() == 'ar' ? 'left-3' : 'right-3' }} opacity-0 group-hover:opacity-100 transition">
                        <button onclick="event.stopPropagation(); showDocumentMenu({{ $document->id }})" class="w-7 h-7 rounded-full bg-white shadow-sm flex items-center justify-center text-gray-400 hover:text-gray-600">
                            <i class="fa-solid fa-ellipsis"></i>
                        </button>
                    </div>
                </div>
            @endforeach

            {{-- Empty State --}}
            @if($folders->isEmpty() && $documents->isEmpty() && !($uncategorizedCount ?? 0))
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

    {{-- Right Sidebar - Folder Details --}}
    <div class="w-72 shrink-0 hidden lg:block">
        <div class="bg-white rounded-2xl border border-gray-100 p-5 sticky top-6">
            {{-- Default State --}}
            <div id="sidebar-default">
                <h3 class="font-bold text-gray-800 mb-4">{{ __('documents.folder_details') }}</h3>
                <div class="text-center py-8">
                    <i class="fa-solid fa-hand-pointer text-4xl text-gray-200 mb-4"></i>
                    <p class="text-gray-400 text-sm">{{ __('documents.select_item_hint') }}</p>
                </div>
            </div>

            {{-- Folder Details --}}
            <div id="sidebar-folder" class="hidden">
                <h3 class="font-bold text-gray-800 mb-4">{{ __('documents.folder_details') }}</h3>

                {{-- Folder Preview --}}
                <div class="bg-gray-50 rounded-xl p-4 mb-5 flex flex-col items-center">
                    <div class="text-5xl mb-2" id="folder-icon-preview">
                        <i class="fa-solid fa-folder text-amber-400"></i>
                    </div>
                    <p class="font-bold text-gray-800 text-center" id="folder-name-preview">{{ __('documents.uncategorized_files') }}</p>
                </div>

                {{-- Folder Overview --}}
                <h4 class="font-semibold text-gray-700 mb-3">{{ __('documents.folder_overview') }}</h4>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-layer-group w-4"></i>
                            <span>{{ __('documents.total_files') }}</span>
                        </div>
                        <span class="font-semibold text-gray-800" id="folder-total-files">9</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-hard-drive w-4"></i>
                            <span>{{ __('documents.size') }}</span>
                        </div>
                        <span class="font-semibold text-gray-800" id="folder-size">128 MB</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-file-lines w-4"></i>
                            <span>{{ __('documents.file_types') }}</span>
                        </div>
                        <span class="font-semibold text-gray-800 text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}" id="folder-file-types">PDF, DOCX, PNG</span>
                    </div>
                </div>

                {{-- Description --}}
                <div class="mt-5">
                    <h4 class="font-semibold text-gray-700 mb-2">{{ __('documents.description') }}</h4>
                    <p class="text-sm text-gray-500 leading-relaxed" id="folder-description">{{ __('documents.uncategorized_description') }}</p>
                </div>

                {{-- Action Buttons --}}
                <div class="mt-5 space-y-2">
                    <button onclick="downloadSelectedFolder()" class="w-full px-4 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm">
                        <i class="fa-solid fa-download {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>{{ __('documents.download_folder') }}
                    </button>
                    <button onclick="openAccessModal()" class="w-full px-4 py-2.5 border border-[#00838f] text-[#00838f] rounded-xl hover:bg-[#00838f] hover:text-white transition font-semibold text-sm">
                        <i class="fa-solid fa-users {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>{{ __('documents.manage_access') }}
                    </button>
                    <button onclick="deleteSelectedFolder()" class="w-full px-4 py-2.5 bg-red-50 text-red-500 border border-red-200 rounded-xl hover:bg-red-500 hover:text-white transition font-semibold text-sm">
                        <i class="fa-solid fa-trash {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>{{ __('documents.delete') }}
                    </button>
                </div>
            </div>

            {{-- Document Details --}}
            <div id="sidebar-document" class="hidden">
                <h3 class="font-bold text-gray-800 mb-4">{{ __('documents.file_details') }}</h3>
                <div class="bg-gray-50 rounded-xl p-4 mb-5 flex flex-col items-center">
                    <div id="document-icon-preview" class="mb-2"></div>
                    <p class="font-bold text-gray-800 text-sm text-center" id="document-name-preview">File Name</p>
                </div>
                <h4 class="font-semibold text-gray-700 mb-3">{{ __('documents.file_overview') }}</h4>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-user w-4"></i>
                            <span>{{ __('documents.uploaded_by') }}</span>
                        </div>
                        <span class="font-semibold text-gray-800" id="document-uploaded-by">-</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-calendar w-4"></i>
                            <span>{{ __('documents.uploaded_on') }}</span>
                        </div>
                        <span class="font-semibold text-gray-800" id="document-uploaded-at">-</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-hard-drive w-4"></i>
                            <span>{{ __('documents.size') }}</span>
                        </div>
                        <span class="font-semibold text-gray-800" id="document-size">-</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-file w-4"></i>
                            <span>{{ __('documents.file_type') }}</span>
                        </div>
                        <span class="font-semibold text-gray-800" id="document-type">-</span>
                    </div>
                </div>
                <div class="mt-5 space-y-2">
                    <button onclick="previewSelectedDocument()" id="preview-btn" class="w-full px-4 py-2.5 bg-purple-500 text-white rounded-xl hover:bg-purple-600 transition font-semibold text-sm">
                        <i class="fa-solid fa-eye {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>{{ __('documents.preview') }}
                    </button>
                    <button onclick="editSelectedDocument()" id="edit-btn" class="hidden w-full px-4 py-2.5 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition font-semibold text-sm">
                        <i class="fa-solid fa-edit {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>{{ __('documents.edit') }}
                    </button>
                    <a href="#" id="document-preview-link" class="block w-full px-4 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm text-center">
                        <i class="fa-solid fa-download {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>{{ __('documents.download') }}
                    </a>
                    <button onclick="deleteSelectedDocument()" class="w-full px-4 py-2.5 bg-red-50 text-red-500 border border-red-200 rounded-xl hover:bg-red-500 hover:text-white transition font-semibold text-sm">
                        <i class="fa-solid fa-trash {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>{{ __('documents.delete') }}
                    </button>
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
        <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
            {{-- Header --}}
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-xl font-bold text-gray-900">{{ __('documents.manage_access') }}</h3>
                <button onclick="closeAccessModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>
            <p class="text-sm text-gray-500 mb-6">{{ __('documents.access_description') }}</p>

            {{-- Search Input --}}
            <div class="relative mb-4">
                <input type="email" id="user-search" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-[#00838f] text-sm" placeholder="EX: Eliza Maguire@Cloudora.com">
                <div id="user-search-results" class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-xl shadow-lg hidden max-h-48 overflow-y-auto"></div>
            </div>

            {{-- Selected Users --}}
            <div class="flex flex-wrap gap-2 mb-6" id="selected-users">
                {{-- Add button --}}
                <button type="button" onclick="document.getElementById('user-search').focus()" class="flex items-center justify-center w-10 h-10 border-2 border-dashed border-teal-400 rounded-full hover:border-[#00838f] transition">
                    <i class="fa-solid fa-plus text-teal-400"></i>
                </button>
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-3">
                <button type="button" onclick="closeAccessModal()" class="flex-1 px-6 py-3 border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-100 transition font-semibold text-sm">
                    {{ __('documents.cancel') }}
                </button>
                <button type="button" onclick="saveAccess()" class="flex-1 px-6 py-3 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm">
                    {{ __('documents.update') }}
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div id="delete-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeDeleteModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl max-w-sm w-full p-6 text-center">
            {{-- Icon --}}
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-red-100 flex items-center justify-center">
                <i class="fa-solid fa-trash text-2xl text-red-500"></i>
            </div>

            {{-- Title --}}
            <h3 class="text-xl font-bold text-gray-900 mb-2" id="delete-modal-title">{{ __('documents.confirm_delete') }}</h3>
            <p class="text-sm text-gray-500 mb-6" id="delete-modal-message">{{ __('documents.delete_warning') }}</p>

            {{-- Buttons --}}
            <div class="flex gap-3">
                <button type="button" onclick="closeDeleteModal()" class="flex-1 px-6 py-3 border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-100 transition font-semibold text-sm">
                    {{ __('documents.cancel') }}
                </button>
                <button type="button" onclick="confirmDelete()" class="flex-1 px-6 py-3 bg-red-500 text-white rounded-xl hover:bg-red-600 transition font-semibold text-sm">
                    {{ __('documents.delete') }}
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Create File Modal --}}
<div id="create-file-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-start justify-center min-h-screen pt-10 px-4 pb-10" id="create-file-modal-container">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeCreateFileModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-6xl max-h-[90vh] overflow-hidden transition-all duration-300" id="create-file-modal-content">
            <div class="flex items-center justify-between p-6 border-b">
                <h3 class="text-xl font-bold text-gray-900">
                    <i class="fa-solid fa-file-circle-plus text-purple-500 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('documents.create_file') }}
                </h3>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="toggleFullscreenModal()" class="text-gray-400 hover:text-gray-600 w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 transition" title="Fullscreen">
                        <i class="fa-solid fa-expand text-lg" id="fullscreen-icon"></i>
                    </button>
                    <button type="button" onclick="closeCreateFileModal()" class="text-gray-400 hover:text-gray-600 w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 transition">
                        <i class="fa-solid fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            <form id="create-file-form" class="flex flex-col" style="height: calc(90vh - 140px);">
                @csrf
                <input type="hidden" name="folder_id" value="{{ $currentFolder?->id }}">
                <div class="p-6 space-y-4 overflow-y-auto flex-1">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.file_name') }} <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="file-name-input" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-purple-500" placeholder="{{ __('documents.file_name_placeholder') }}" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.file_type') }} <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-3 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="txt" class="hidden peer" checked onchange="switchFileEditor('txt')">
                                    <div class="p-3 border-2 border-gray-200 rounded-xl text-center peer-checked:border-purple-500 peer-checked:bg-purple-50 transition">
                                        <i class="fa-solid fa-file-lines text-2xl text-gray-400 peer-checked:text-purple-500"></i>
                                        <p class="text-xs mt-1 font-semibold">TXT</p>
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="html" class="hidden peer" onchange="switchFileEditor('html')">
                                    <div class="p-3 border-2 border-gray-200 rounded-xl text-center peer-checked:border-purple-500 peer-checked:bg-purple-50 transition">
                                        <i class="fa-brands fa-html5 text-2xl text-gray-400 peer-checked:text-purple-500"></i>
                                        <p class="text-xs mt-1 font-semibold">HTML</p>
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="md" class="hidden peer" onchange="switchFileEditor('md')">
                                    <div class="p-3 border-2 border-gray-200 rounded-xl text-center peer-checked:border-purple-500 peer-checked:bg-purple-50 transition">
                                        <i class="fa-brands fa-markdown text-2xl text-gray-400 peer-checked:text-purple-500"></i>
                                        <p class="text-xs mt-1 font-semibold">Markdown</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- TXT Editor --}}
                    <div id="txt-editor" class="editor-container">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.content') }}</label>
                        <textarea name="content_txt" id="txt-content" class="w-full h-96 p-4 border border-gray-300 rounded-xl focus:outline-none focus:border-purple-500 font-mono text-sm resize-none" placeholder="Enter your text content here..."></textarea>
                    </div>

                    {{-- HTML Editor --}}
                    <div id="html-editor" class="editor-container hidden">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-sm font-semibold text-gray-700">{{ __('documents.code_editor') }}</label>
                            <div class="flex gap-2">
                                <button type="button" onclick="formatHTMLCode()" class="px-3 py-1 text-xs bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                                    <i class="fa-solid fa-wand-magic-sparkles mr-1"></i> Format
                                </button>
                                <button type="button" onclick="toggleHTMLPreview()" class="px-3 py-1 text-xs bg-purple-100 text-purple-700 rounded-lg hover:bg-purple-200 transition">
                                    <i class="fa-solid fa-eye mr-1"></i> Preview
                                </button>
                            </div>
                        </div>
                        <div class="grid grid-cols-1" id="html-editor-grid">
                            <div class="border border-gray-300 rounded-xl overflow-hidden">
                                <div class="bg-gray-800 text-white px-4 py-2 text-xs font-mono flex items-center justify-between">
                                    <span>HTML/CSS/JS Editor</span>
                                    <span class="text-gray-400">Ctrl+S to save</span>
                                </div>
                                <textarea name="content_html" id="html-content" class="w-full h-96 p-4 bg-gray-900 text-green-400 font-mono text-sm resize-none focus:outline-none" placeholder="<!DOCTYPE html>
<html>
<head>
    <title>My Page</title>
    <style>
        /* Your CSS here */
    </style>
</head>
<body>
    <!-- Your HTML here -->
    
    <script>
        // Your JavaScript here
    </script>
</body>
</html>" spellcheck="false"></textarea>
                            </div>
                            <div id="html-preview-panel" class="border border-gray-300 rounded-xl overflow-hidden hidden">
                                <div class="bg-gray-100 px-4 py-2 text-xs font-semibold text-gray-700 flex items-center justify-between">
                                    <span>Live Preview</span>
                                    <button type="button" onclick="refreshHTMLPreview()" class="text-purple-600 hover:text-purple-700">
                                        <i class="fa-solid fa-rotate-right"></i> Refresh
                                    </button>
                                </div>
                                <iframe id="html-preview-iframe" class="w-full h-96 bg-white"></iframe>
                            </div>
                        </div>
                    </div>

                    {{-- Markdown Editor --}}
                    <div id="md-editor" class="editor-container hidden">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-sm font-semibold text-gray-700">{{ __('documents.markdown_editor') }}</label>
                            <button type="button" onclick="toggleMDPreview()" class="px-3 py-1 text-xs bg-purple-100 text-purple-700 rounded-lg hover:bg-purple-200 transition">
                                <i class="fa-solid fa-eye mr-1"></i> Toggle Preview
                            </button>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="border border-gray-300 rounded-xl overflow-hidden">
                                <div class="bg-gray-100 px-4 py-2 text-xs font-semibold text-gray-700">Markdown</div>
                                <textarea name="content_md" id="md-content" class="w-full h-96 p-4 font-mono text-sm resize-none focus:outline-none focus:border-purple-500" placeholder="# Heading 1
## Heading 2

**Bold text** and *italic text*

- List item 1
- List item 2

[Link](https://example.com)

```code block```" oninput="updateMDPreview()"></textarea>
                            </div>
                            <div class="border border-gray-300 rounded-xl overflow-hidden">
                                <div class="bg-gray-100 px-4 py-2 text-xs font-semibold text-gray-700">Preview</div>
                                <div id="md-preview" class="h-96 p-4 overflow-y-auto prose prose-sm max-w-none bg-white"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex gap-3 justify-end p-6 border-t bg-gray-50">
                    <button type="button" onclick="closeCreateFileModal()" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition font-semibold">
                        {{ __('documents.cancel') }}
                    </button>
                    <button type="submit" class="px-6 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition font-semibold">
                        <i class="fa-solid fa-save mr-1"></i>
                        {{ __('documents.create') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Preview Modal --}}
<div id="preview-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-start justify-center min-h-screen pt-10 px-4 pb-10">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-90 transition-opacity" onclick="closePreviewModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-5xl max-h-[90vh] overflow-hidden">
            <div class="flex items-center justify-between p-4 border-b">
                <h3 class="text-lg font-bold text-gray-900" id="preview-title">{{ __('documents.preview') }}</h3>
                <button onclick="closePreviewModal()" class="text-gray-400 hover:text-gray-600 w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-4 overflow-auto" style="max-height: calc(90vh - 80px);" id="preview-content">
                {{-- Content will be loaded here --}}
            </div>
        </div>
    </div>
</div>

{{-- Edit File Modal --}}
<div id="edit-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-start justify-center min-h-screen pt-4 px-4 pb-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-90 transition-opacity" onclick="closeEditModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-7xl" style="height: 95vh;">
            <div class="flex items-center justify-between p-4 border-b bg-gray-50">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">{{ __('documents.edit') }}</h3>
                    <p class="text-xs text-gray-500 mt-1" id="edit-file-name"></p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="toggleEditPreview()" id="toggle-preview-btn" class="hidden px-3 py-2 text-sm bg-purple-100 text-purple-700 rounded-lg hover:bg-purple-200 transition">
                        <i class="fa-solid fa-eye mr-1"></i> <span id="preview-btn-text">Show Preview</span>
                    </button>
                    <button type="button" onclick="toggleEditFullscreen()" class="px-3 py-2 text-sm bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        <i class="fa-solid fa-expand mr-1" id="edit-fullscreen-icon"></i> Fullscreen
                    </button>
                    <button onclick="saveEditedDocument()" class="px-4 py-2 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition font-semibold text-sm">
                        <i class="fa-solid fa-save {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                        {{ __('documents.save') }}
                    </button>
                    <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100">
                        <i class="fa-solid fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            <div class="flex" style="height: calc(95vh - 80px);">
                <!-- Editor Panel -->
                <div id="edit-editor-panel" class="flex-1 p-4 border-r transition-all duration-300">
                    <div class="h-full flex flex-col">
                        <div class="bg-gray-800 text-white px-4 py-2 text-xs font-mono flex items-center justify-between rounded-t-lg">
                            <span id="edit-language-label">Code Editor</span>
                            <span class="text-gray-400">Ctrl+S to save</span>
                        </div>
                        <textarea id="edit-content" class="flex-1 p-4 bg-gray-900 text-green-400 font-mono text-sm resize-none focus:outline-none rounded-b-lg" spellcheck="false"></textarea>
                    </div>
                </div>
                
                <!-- Preview Panel -->
                <div id="edit-preview-panel" class="hidden flex-1 p-4 bg-gray-50 overflow-auto">
                    <div class="h-full">
                        <div class="bg-gray-100 px-4 py-2 text-xs font-semibold text-gray-700 rounded-t-lg flex items-center justify-between">
                            <span>Live Preview</span>
                            <button type="button" onclick="refreshEditPreview()" class="text-purple-600 hover:text-purple-700">
                                <i class="fa-solid fa-rotate-right mr-1"></i> Refresh
                            </button>
                        </div>
                        <div id="edit-preview-content" class="bg-white border rounded-b-lg p-4 overflow-auto" style="height: calc(100% - 40px);">
                            <!-- Preview content will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let selectedItem = { type: null, id: null };
    let currentEditDocId = null;
    let currentEditFileType = null;
    let isEditFullscreen = false;
    let isPreviewVisible = false;
    let accessUsers = [];
    let deleteTarget = { type: null, id: null };
    const currentFolderId = {{ $currentFolder?->id ?? 'null' }};
    const editableTypes = ['txt', 'html', 'md', 'css', 'js', 'json', 'xml'];
    const previewableTypes = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'txt', 'html', 'md'];

    // Folder Modal
    function openCreateFolderModal() {
        document.getElementById('create-folder-modal').classList.remove('hidden');
    }
    function closeCreateFolderModal() {
        document.getElementById('create-folder-modal').classList.add('hidden');
        document.getElementById('create-folder-form').reset();
    }
    
    // Create File Modal
    function openCreateFileModal() {
        document.getElementById('create-file-modal').classList.remove('hidden');
    }
    function closeCreateFileModal() {
        document.getElementById('create-file-modal').classList.add('hidden');
        document.getElementById('create-file-form').reset();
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

    // Create File Modal
    let isFullscreen = false;
    
    function openCreateFileModal() {
        document.getElementById('create-file-modal').classList.remove('hidden');
        switchFileEditor('txt'); // Default to TXT editor
    }
    function closeCreateFileModal() {
        document.getElementById('create-file-modal').classList.add('hidden');
        document.getElementById('create-file-form').reset();
        // Clear all editors
        document.getElementById('txt-content').value = '';
        document.getElementById('html-content').value = '';
        document.getElementById('md-content').value = '';
        // Reset fullscreen if active
        if (isFullscreen) {
            toggleFullscreenModal();
        }
    }

    function toggleFullscreenModal() {
        const modalContent = document.getElementById('create-file-modal-content');
        const modalContainer = document.getElementById('create-file-modal-container');
        const fullscreenIcon = document.getElementById('fullscreen-icon');
        
        isFullscreen = !isFullscreen;
        
        if (isFullscreen) {
            // Enter fullscreen
            modalContainer.classList.remove('pt-10', 'px-4', 'pb-10');
            modalContainer.classList.add('p-0');
            modalContent.classList.remove('max-w-6xl', 'max-h-[90vh]', 'rounded-2xl');
            modalContent.classList.add('w-full', 'h-screen', 'rounded-none');
            modalContent.querySelector('form').style.height = 'calc(100vh - 140px)';
            fullscreenIcon.classList.remove('fa-expand');
            fullscreenIcon.classList.add('fa-compress');
        } else {
            // Exit fullscreen
            modalContainer.classList.remove('p-0');
            modalContainer.classList.add('pt-10', 'px-4', 'pb-10');
            modalContent.classList.remove('w-full', 'h-screen', 'rounded-none');
            modalContent.classList.add('max-w-6xl', 'max-h-[90vh]', 'rounded-2xl');
            modalContent.querySelector('form').style.height = 'calc(90vh - 140px)';
            fullscreenIcon.classList.remove('fa-compress');
            fullscreenIcon.classList.add('fa-expand');
        }
    }

    // ESC key to exit fullscreen
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && isFullscreen) {
            toggleFullscreenModal();
        }
    });

    // Switch between different file editors
    function switchFileEditor(type) {
        // Hide all editors
        document.getElementById('txt-editor').classList.add('hidden');
        document.getElementById('html-editor').classList.add('hidden');
        document.getElementById('md-editor').classList.add('hidden');
        
        // Show selected editor
        if (type === 'txt') {
            document.getElementById('txt-editor').classList.remove('hidden');
        } else if (type === 'html') {
            document.getElementById('html-editor').classList.remove('hidden');
        } else if (type === 'md') {
            document.getElementById('md-editor').classList.remove('hidden');
            updateMDPreview(); // Initialize preview
        }
    }

    // HTML Editor Functions
    function toggleHTMLPreview() {
        const previewPanel = document.getElementById('html-preview-panel');
        const editorGrid = document.getElementById('html-editor-grid');
        
        if (previewPanel.classList.contains('hidden')) {
            previewPanel.classList.remove('hidden');
            editorGrid.classList.remove('grid-cols-1');
            editorGrid.classList.add('grid-cols-2', 'gap-4');
            refreshHTMLPreview();
        } else {
            previewPanel.classList.add('hidden');
            editorGrid.classList.remove('grid-cols-2', 'gap-4');
            editorGrid.classList.add('grid-cols-1');
        }
    }

    function refreshHTMLPreview() {
        const htmlContent = document.getElementById('html-content').value;
        const iframe = document.getElementById('html-preview-iframe');
        const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
        iframeDoc.open();
        iframeDoc.write(htmlContent);
        iframeDoc.close();
    }

    function formatHTMLCode() {
        const textarea = document.getElementById('html-content');
        let code = textarea.value;
        
        // Simple formatting (basic indentation)
        try {
            // Remove extra whitespace
            code = code.replace(/>\s+</g, '><');
            
            // Add line breaks and indentation
            let formatted = '';
            let indent = 0;
            const tab = '    ';
            
            code.split(/(<[^>]+>)/g).forEach(part => {
                if (part.trim()) {
                    if (part.match(/^<\/\w/)) {
                        indent--;
                    }
                    
                    if (part.match(/^<\w[^>]*[^\/]>$/)) {
                        formatted += tab.repeat(Math.max(0, indent)) + part + '\n';
                        indent++;
                    } else if (part.match(/^<\w[^>]*\/>$/)) {
                        formatted += tab.repeat(Math.max(0, indent)) + part + '\n';
                    } else if (part.match(/^<\/\w/)) {
                        formatted += tab.repeat(Math.max(0, indent)) + part + '\n';
                    } else {
                        formatted += part;
                    }
                }
            });
            
            textarea.value = formatted.trim();
        } catch (e) {
            console.error('Format error:', e);
        }
    }

    // Markdown Editor Functions
    function toggleMDPreview() {
        const mdEditor = document.getElementById('md-editor');
        const grid = mdEditor.querySelector('.grid');
        
        if (grid.classList.contains('grid-cols-2')) {
            grid.classList.remove('grid-cols-2', 'gap-4');
            grid.classList.add('grid-cols-1');
            grid.children[1].classList.add('hidden');
        } else {
            grid.classList.remove('grid-cols-1');
            grid.classList.add('grid-cols-2', 'gap-4');
            grid.children[1].classList.remove('hidden');
            updateMDPreview();
        }
    }

    function updateMDPreview() {
        const mdContent = document.getElementById('md-content').value;
        const preview = document.getElementById('md-preview');
        
        // Simple markdown to HTML conversion
        let html = mdContent
            // Headers
            .replace(/^### (.*$)/gim, '<h3>$1</h3>')
            .replace(/^## (.*$)/gim, '<h2>$1</h2>')
            .replace(/^# (.*$)/gim, '<h1>$1</h1>')
            // Bold
            .replace(/\*\*(.*?)\*\*/gim, '<strong>$1</strong>')
            // Italic
            .replace(/\*(.*?)\*/gim, '<em>$1</em>')
            // Links
            .replace(/\[(.*?)\]\((.*?)\)/gim, '<a href="$2" class="text-blue-600 hover:underline">$1</a>')
            // Lists
            .replace(/^\- (.*$)/gim, '<li>$1</li>')
            // Code blocks
            .replace(/```([\s\S]*?)```/gim, '<pre class="bg-gray-100 p-3 rounded-lg overflow-x-auto"><code>$1</code></pre>')
            // Inline code
            .replace(/`([^`]+)`/gim, '<code class="bg-gray-100 px-1 rounded">$1</code>')
            // Line breaks
            .replace(/\n\n/g, '</p><p>')
            .replace(/\n/g, '<br>');
        
        // Wrap in paragraph if not already wrapped
        if (!html.startsWith('<')) {
            html = '<p>' + html + '</p>';
        }
        
        preview.innerHTML = html;
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+S to save in HTML editor
        if (e.ctrlKey && e.key === 's') {
            const htmlEditor = document.getElementById('html-editor');
            if (!htmlEditor.classList.contains('hidden')) {
                e.preventDefault();
                // Focus on submit button or trigger form validation
                document.querySelector('#create-file-form button[type="submit"]')?.focus();
            }
        }
    });

    // Preview Modal
    function openPreviewModal() {
        document.getElementById('preview-modal').classList.remove('hidden');
    }
    function closePreviewModal() {
        document.getElementById('preview-modal').classList.add('hidden');
        document.getElementById('preview-content').innerHTML = '';
    }

    // Edit Modal Functions
    function openEditModal() {
        document.getElementById('edit-modal').classList.remove('hidden');
    }
    
    function closeEditModal() {
        document.getElementById('edit-modal').classList.add('hidden');
        document.getElementById('edit-content').value = '';
        currentEditDocId = null;
        currentEditFileType = null;
        isPreviewVisible = false;
        isEditFullscreen = false;
        autoPreviewSetup = false;
        document.getElementById('edit-preview-panel').classList.add('hidden');
        document.getElementById('edit-editor-panel').classList.remove('w-1/2');
        document.getElementById('edit-editor-panel').classList.add('flex-1');
    }
    
    function toggleEditFullscreen() {
        const modal = document.querySelector('#edit-modal > div:nth-child(2)');
        const icon = document.getElementById('edit-fullscreen-icon');
        
        isEditFullscreen = !isEditFullscreen;
        
        if (isEditFullscreen) {
            modal.style.height = '100vh';
            modal.style.maxWidth = '100%';
            modal.classList.remove('rounded-2xl');
            icon.classList.remove('fa-expand');
            icon.classList.add('fa-compress');
        } else {
            modal.style.height = '95vh';
            modal.style.maxWidth = '7xl';
            modal.classList.add('rounded-2xl');
            icon.classList.remove('fa-compress');
            icon.classList.add('fa-expand');
        }
    }
    
    function toggleEditPreview() {
        const previewPanel = document.getElementById('edit-preview-panel');
        const editorPanel = document.getElementById('edit-editor-panel');
        const btnText = document.getElementById('preview-btn-text');
        
        isPreviewVisible = !isPreviewVisible;
        
        if (isPreviewVisible) {
            previewPanel.classList.remove('hidden');
            editorPanel.classList.remove('flex-1');
            editorPanel.classList.add('w-1/2');
            btnText.textContent = 'Hide Preview';
            refreshEditPreview();
        } else {
            previewPanel.classList.add('hidden');
            editorPanel.classList.remove('w-1/2');
            editorPanel.classList.add('flex-1');
            btnText.textContent = 'Show Preview';
        }
    }
    
    function refreshEditPreview() {
        const content = document.getElementById('edit-content').value;
        const previewContent = document.getElementById('edit-preview-content');
        
        if (currentEditFileType === 'html') {
            // Render HTML in iframe
            previewContent.innerHTML = '<iframe id="edit-preview-iframe" class="w-full h-full border-0"></iframe>';
            setTimeout(() => {
                const iframe = document.getElementById('edit-preview-iframe');
                const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
                iframeDoc.open();
                iframeDoc.write(content);
                iframeDoc.close();
            }, 100);
        } else if (currentEditFileType === 'md') {
            // Convert Markdown to HTML
            const htmlContent = convertMarkdownToHTML(content);
            previewContent.innerHTML = `<div class="prose prose-sm max-w-none">${htmlContent}</div>`;
        }
    }
    
    // Auto-refresh preview on input (debounced)
    let previewTimeout;
    let autoPreviewSetup = false;
    
    function setupAutoPreview() {
        if (autoPreviewSetup) return; // Already setup
        
        const textarea = document.getElementById('edit-content');
        textarea.addEventListener('input', function() {
            if (isPreviewVisible) {
                clearTimeout(previewTimeout);
                previewTimeout = setTimeout(() => {
                    refreshEditPreview();
                }, 500); // Refresh after 500ms of no typing
            }
        });
        
        autoPreviewSetup = true;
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
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

        try {
            const response = await fetch('{{ route("dashboard.folders.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                const errorData = await response.json();
                throw new Error(errorData.message || 'Error creating folder');
            }

            const data = await response.json();
            if (data.success) {
                closeCreateFolderModal();
                // Navigate to the new folder
                if (data.folder && data.folder.id) {
                    window.location.href = '{{ route("dashboard.documents") }}?folder=' + data.folder.id;
                } else {
                    location.reload();
                }
            } else {
                alert(data.message || '{{ __("documents.folder_create_error") }}');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        } catch (error) {
            console.error('Error:', error);
            alert(error.message || '{{ __("documents.folder_create_error") }}');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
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
            const response = await fetch('{{ route("dashboard.documents.upload") }}', {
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
        const sidebarDefault = document.getElementById('sidebar-default');
        const sidebarFolder = document.getElementById('sidebar-folder');
        const sidebarDocument = document.getElementById('sidebar-document');

        if (sidebarDefault) sidebarDefault.classList.add('hidden');
        if (sidebarFolder) sidebarFolder.classList.add('hidden');
        if (sidebarDocument) sidebarDocument.classList.add('hidden');

        if (type === 'uncategorized') {
            // Show uncategorized folder details
            const folderNameEl = document.getElementById('folder-name-preview');
            const folderIconEl = document.getElementById('folder-icon-preview');
            const folderFilesEl = document.getElementById('folder-total-files');
            const folderSizeEl = document.getElementById('folder-size');
            const folderTypesEl = document.getElementById('folder-file-types');
            const folderDescEl = document.getElementById('folder-description');

            if (folderNameEl) folderNameEl.textContent = '{{ __('documents.uncategorized_files') }}';
            if (folderIconEl) folderIconEl.innerHTML = '<i class="fa-solid fa-folder text-amber-400"></i>';
            if (folderFilesEl) folderFilesEl.textContent = '{{ $uncategorizedCount ?? 0 }}';
            if (folderSizeEl) folderSizeEl.textContent = '-';
            if (folderTypesEl) folderTypesEl.textContent = '-';
            if (folderDescEl) folderDescEl.textContent = '{{ __('documents.uncategorized_description') }}';
            if (sidebarFolder) sidebarFolder.classList.remove('hidden');
            return;
        }

        if (type === 'folder') {
            try {
                const response = await fetch(`/dashboard/folders/${id}`);
                const data = await response.json();
                if (data.success) {
                    const f = data.folder;
                    const folderNameEl = document.getElementById('folder-name-preview');
                    const folderIconEl = document.getElementById('folder-icon-preview');
                    const folderFilesEl = document.getElementById('folder-total-files');
                    const folderSizeEl = document.getElementById('folder-size');
                    const folderTypesEl = document.getElementById('folder-file-types');
                    const folderDescEl = document.getElementById('folder-description');

                    if (folderNameEl) folderNameEl.textContent = f.name;
                    if (folderIconEl) folderIconEl.innerHTML = `<i class="fa-solid fa-folder" style="color: ${f.color || '#00838f'}"></i>`;
                    if (folderFilesEl) folderFilesEl.textContent = f.total_files || 0;
                    if (folderSizeEl) folderSizeEl.textContent = f.formatted_size || '-';
                    if (folderTypesEl) folderTypesEl.textContent = f.file_types || '-';
                    if (folderDescEl) folderDescEl.textContent = f.description || '-';
                    if (sidebarFolder) sidebarFolder.classList.remove('hidden');
                }
            } catch (error) {
                console.error('Error loading folder:', error);
                if (sidebarDefault) sidebarDefault.classList.remove('hidden');
            }
        } else if (type === 'document') {
            try {
                const response = await fetch(`/dashboard/documents/${id}/details`);
                const data = await response.json();
                if (data.success) {
                    const d = data.document;
                    const docNameEl = document.getElementById('document-name-preview');
                    const docIconEl = document.getElementById('document-icon-preview');
                    const docByEl = document.getElementById('document-uploaded-by');
                    const docAtEl = document.getElementById('document-uploaded-at');
                    const docSizeEl = document.getElementById('document-size');
                    const docTypeEl = document.getElementById('document-type');
                    const docLinkEl = document.getElementById('document-preview-link');
                    const editBtn = document.getElementById('edit-btn');

                    if (docNameEl) docNameEl.textContent = d.file_name;
                    if (docIconEl) docIconEl.innerHTML = getFileIconSvg(d.file_type);
                    if (docByEl) docByEl.textContent = d.uploaded_by || '-';
                    if (docAtEl) docAtEl.textContent = d.created_at || '-';
                    if (docSizeEl) docSizeEl.textContent = d.file_size || '-';
                    if (docTypeEl) docTypeEl.textContent = d.file_type ? d.file_type.toUpperCase() : '-';
                    if (docLinkEl) docLinkEl.href = `/dashboard/documents/${id}/download`;

                    // Show edit button for editable files
                    if (editBtn) {
                        if (editableTypes.includes(d.file_type?.toLowerCase())) {
                            editBtn.classList.remove('hidden');
                        } else {
                            editBtn.classList.add('hidden');
                        }
                    }

                    if (sidebarDocument) sidebarDocument.classList.remove('hidden');
                }
            } catch (error) {
                console.error('Error loading document:', error);
                if (sidebarDefault) sidebarDefault.classList.remove('hidden');
            }
        }
    }

    // Load Folder (navigate)
    function loadFolder(id, isUncategorized = false) {
        if (isUncategorized) {
            window.location.href = '{{ route("dashboard.documents") }}?uncategorized=1';
        } else if (id) {
            window.location.href = '{{ route("dashboard.documents") }}?folder=' + id;
        } else {
            window.location.href = '{{ route("dashboard.documents") }}';
        }
    }

    // Delete folder
    async function deleteSelectedFolder() {
        if (!selectedItem.id || (selectedItem.type !== 'folder' && selectedItem.type !== 'uncategorized')) return;

        deleteTarget = { ...selectedItem };
        document.getElementById('delete-modal-title').textContent = '{{ __("documents.confirm_delete_folder") }}';
        document.getElementById('delete-modal-message').textContent = '{{ __("documents.folder_delete_warning") }}';
        document.getElementById('delete-modal').classList.remove('hidden');
    }

    // Delete document
    function deleteSelectedDocument() {
        if (!selectedItem.id || selectedItem.type !== 'document') return;

        deleteTarget = { ...selectedItem };
        document.getElementById('delete-modal-title').textContent = '{{ __("documents.confirm_delete_file") }}';
        document.getElementById('delete-modal-message').textContent = '{{ __("documents.file_delete_warning") }}';
        document.getElementById('delete-modal').classList.remove('hidden');
    }

    // Close delete modal
    function closeDeleteModal() {
        document.getElementById('delete-modal').classList.add('hidden');
        deleteTarget = { type: null, id: null };
    }

    // Confirm delete
    async function confirmDelete() {
        if (!deleteTarget.type || !deleteTarget.id) {
            closeDeleteModal();
            return;
        }

        const btn = document.querySelector('#delete-modal button[onclick="confirmDelete()"]');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

        try {
            let url, method;
            if (deleteTarget.type === 'folder') {
                url = `/dashboard/folders/${deleteTarget.id}`;
            } else if (deleteTarget.type === 'document') {
                url = `/dashboard/documents/${deleteTarget.id}`;
            } else {
                closeDeleteModal();
                return;
            }

            const response = await fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            const data = await response.json();
            if (data.success) {
                closeDeleteModal();
                location.reload();
            } else {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        } catch (error) {
            console.error('Error:', error);
            btn.disabled = false;
            btn.innerHTML = originalText;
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
            const response = await fetch(`/dashboard/folders/${folderId}/access`);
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
            <button type="button" onclick="document.getElementById('user-search').focus()" class="flex items-center justify-center w-10 h-10 border-2 border-dashed border-teal-400 rounded-full hover:border-[#00838f] transition">
                <i class="fa-solid fa-plus text-teal-400"></i>
            </button>
        `;

        accessUsers.forEach(user => {
            const userEl = document.createElement('div');
            userEl.className = 'flex items-center gap-2 bg-gray-50 rounded-full px-2 py-1.5 border border-gray-100';
            userEl.innerHTML = `
                <img src="${user.avatar || '/images/default-avatar.png'}" class="w-8 h-8 rounded-full object-cover border-2 border-white shadow-sm" alt="${user.name}">
                <div class="flex flex-col">
                    <span class="text-sm font-semibold text-gray-800">${user.name}</span>
                    <span class="text-xs text-gray-400">${user.email}</span>
                </div>
                <button type="button" onclick="removeAccessUser(${user.user_id})" class="w-6 h-6 flex items-center justify-center text-gray-400 hover:text-red-500 {{ app()->getLocale() == 'ar' ? 'mr-1' : 'ml-1' }}">
                    <i class="fa-solid fa-times text-sm"></i>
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

        const btn = document.querySelector('#access-modal button[onclick="saveAccess()"]');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

        try {
            const response = await fetch(`/dashboard/folders/${selectedItem.id}/access`, {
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
            }
        } catch (error) {
            console.error('Error:', error);
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalText;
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
                const response = await fetch(`/dashboard/users/search?q=${encodeURIComponent(query)}`);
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

    // Download folder as ZIP
    function downloadSelectedFolder() {
        if (!selectedItem.id || selectedItem.type !== 'folder') return;
        window.location.href = `/dashboard/folders/${selectedItem.id}/download`;
    }

    // Preview document
    async function previewSelectedDocument() {
        if (!selectedItem.id || selectedItem.type !== 'document') return;

        const docType = document.getElementById('document-type')?.textContent?.toLowerCase();
        const previewContent = document.getElementById('preview-content');
        const previewTitle = document.getElementById('preview-title');
        const docName = document.getElementById('document-name-preview')?.textContent;

        previewTitle.textContent = docName || '{{ __("documents.preview") }}';
        previewContent.innerHTML = '<div class="flex items-center justify-center py-8"><i class="fa-solid fa-spinner fa-spin text-3xl text-gray-400"></i></div>';

        if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'].includes(docType)) {
            previewContent.innerHTML = `<img src="/dashboard/documents/${selectedItem.id}/preview" class="max-w-full max-h-full mx-auto rounded-lg" alt="${docName}">`;
        } else if (docType === 'pdf') {
            previewContent.innerHTML = `<iframe src="/dashboard/documents/${selectedItem.id}/preview" class="w-full h-[70vh] rounded-lg border"></iframe>`;
        } else if (['txt', 'html', 'md', 'css', 'js', 'json', 'xml', 'php', 'py', 'java', 'cpp', 'c', 'cs', 'sql', 'sh', 'yaml'].includes(docType)) {
            try {
                const response = await fetch(`/dashboard/documents/${selectedItem.id}/content`);
                const data = await response.json();
                if (data.success) {
                    if (docType === 'html') {
                        // Show HTML rendered + code tabs
                        previewContent.innerHTML = `
                            <div class="space-y-4">
                                <div class="flex gap-2 border-b">
                                    <button onclick="switchPreviewTab('rendered')" id="tab-rendered" class="px-4 py-2 font-semibold text-purple-600 border-b-2 border-purple-600">
                                        <i class="fa-solid fa-eye mr-1"></i> Rendered
                                    </button>
                                    <button onclick="switchPreviewTab('code')" id="tab-code" class="px-4 py-2 font-semibold text-gray-500 hover:text-gray-700">
                                        <i class="fa-solid fa-code mr-1"></i> Code
                                    </button>
                                </div>
                                <div id="preview-rendered" class="border rounded-lg overflow-hidden">
                                    <iframe id="html-preview-frame" class="w-full h-[60vh] bg-white"></iframe>
                                </div>
                                <div id="preview-code" class="hidden">
                                    <pre class="bg-gray-900 text-green-400 p-4 rounded-lg overflow-auto text-sm font-mono whitespace-pre-wrap max-h-[60vh]">${escapeHtml(data.content)}</pre>
                                </div>
                            </div>
                        `;
                        // Render HTML in iframe
                        setTimeout(() => {
                            const iframe = document.getElementById('html-preview-frame');
                            const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
                            iframeDoc.open();
                            iframeDoc.write(data.content);
                            iframeDoc.close();
                        }, 100);
                    } else if (docType === 'md') {
                        // Show Markdown rendered + source tabs
                        const htmlContent = convertMarkdownToHTML(data.content);
                        previewContent.innerHTML = `
                            <div class="space-y-4">
                                <div class="flex gap-2 border-b">
                                    <button onclick="switchPreviewTab('rendered')" id="tab-rendered" class="px-4 py-2 font-semibold text-purple-600 border-b-2 border-purple-600">
                                        <i class="fa-solid fa-eye mr-1"></i> Preview
                                    </button>
                                    <button onclick="switchPreviewTab('code')" id="tab-code" class="px-4 py-2 font-semibold text-gray-500 hover:text-gray-700">
                                        <i class="fa-solid fa-code mr-1"></i> Markdown
                                    </button>
                                </div>
                                <div id="preview-rendered" class="prose prose-sm max-w-none p-6 bg-white rounded-lg border max-h-[60vh] overflow-auto">
                                    ${htmlContent}
                                </div>
                                <div id="preview-code" class="hidden">
                                    <pre class="bg-gray-50 p-4 rounded-lg overflow-auto text-sm font-mono whitespace-pre-wrap max-h-[60vh]">${escapeHtml(data.content)}</pre>
                                </div>
                            </div>
                        `;
                    } else {
                        // Show code with syntax highlighting
                        const languageLabel = getLanguageLabel(docType);
                        previewContent.innerHTML = `
                            <div class="space-y-2">
                                <div class="flex items-center justify-between bg-gray-800 text-white px-4 py-2 rounded-t-lg">
                                    <span class="font-semibold">${languageLabel}</span>
                                    <button onclick="copyCodeToClipboard()" class="px-3 py-1 text-xs bg-gray-700 hover:bg-gray-600 rounded">
                                        <i class="fa-solid fa-copy mr-1"></i> Copy
                                    </button>
                                </div>
                                <pre class="bg-gray-900 text-green-400 p-4 rounded-b-lg overflow-auto text-sm font-mono whitespace-pre-wrap max-h-[70vh]" id="code-preview">${escapeHtml(data.content)}</pre>
                            </div>
                        `;
                    }
                }
            } catch (error) {
                previewContent.innerHTML = '<p class="text-center text-red-500 py-8">{{ __("documents.preview_error") }}</p>';
            }
        } else {
            previewContent.innerHTML = '<p class="text-center text-gray-500 py-8">{{ __("documents.preview_not_supported") }}</p>';
        }

        openPreviewModal();
    }
    
    function switchPreviewTab(tab) {
        const renderedTab = document.getElementById('tab-rendered');
        const codeTab = document.getElementById('tab-code');
        const renderedContent = document.getElementById('preview-rendered');
        const codeContent = document.getElementById('preview-code');
        
        if (tab === 'rendered') {
            renderedTab.classList.add('text-purple-600', 'border-b-2', 'border-purple-600');
            renderedTab.classList.remove('text-gray-500');
            codeTab.classList.remove('text-purple-600', 'border-b-2', 'border-purple-600');
            codeTab.classList.add('text-gray-500');
            renderedContent.classList.remove('hidden');
            codeContent.classList.add('hidden');
        } else {
            codeTab.classList.add('text-purple-600', 'border-b-2', 'border-purple-600');
            codeTab.classList.remove('text-gray-500');
            renderedTab.classList.remove('text-purple-600', 'border-b-2', 'border-purple-600');
            renderedTab.classList.add('text-gray-500');
            codeContent.classList.remove('hidden');
            renderedContent.classList.add('hidden');
        }
    }
    
    function copyCodeToClipboard() {
        const code = document.getElementById('code-preview')?.textContent;
        if (code) {
            navigator.clipboard.writeText(code).then(() => {
                alert('Code copied to clipboard!');
            });
        }
    }
    
    function convertMarkdownToHTML(md) {
        let html = md
            .replace(/^### (.*$)/gim, '<h3 class="text-xl font-bold mt-4 mb-2">$1</h3>')
            .replace(/^## (.*$)/gim, '<h2 class="text-2xl font-bold mt-6 mb-3">$1</h2>')
            .replace(/^# (.*$)/gim, '<h1 class="text-3xl font-bold mt-8 mb-4 border-b pb-2">$1</h1>')
            .replace(/\*\*(.*?)\*\*/gim, '<strong class="font-bold">$1</strong>')
            .replace(/\*(.*?)\*/gim, '<em class="italic">$1</em>')
            .replace(/\[(.*?)\]\((.*?)\)/gim, '<a href="$2" class="text-blue-600 hover:underline">$1</a>')
            .replace(/^\- (.*$)/gim, '<li class="ml-4">$1</li>')
            .replace(/```([\s\S]*?)```/gim, '<pre class="bg-gray-100 p-3 rounded-lg overflow-x-auto my-2"><code>$1</code></pre>')
            .replace(/`([^`]+)`/gim, '<code class="bg-gray-100 px-1 py-0.5 rounded text-sm">$1</code>')
            .replace(/\n\n/g, '</p><p class="mb-4">')
            .replace(/\n/g, '<br>');
        
        if (!html.startsWith('<')) {
            html = '<p class="mb-4">' + html + '</p>';
        }
        
        return html;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    function getLanguageLabel(fileType) {
        const labels = {
            'txt': 'Plain Text',
            'html': 'HTML',
            'css': 'CSS',
            'js': 'JavaScript',
            'json': 'JSON',
            'xml': 'XML',
            'md': 'Markdown',
            'php': 'PHP',
            'py': 'Python',
            'java': 'Java',
            'cpp': 'C++',
            'c': 'C',
            'cs': 'C#',
            'sql': 'SQL',
            'sh': 'Shell',
            'yaml': 'YAML'
        };
        return labels[fileType] || 'Code';
    }

    // Edit document
    async function editSelectedDocument() {
        if (!selectedItem.id || selectedItem.type !== 'document') return;

        try {
            const response = await fetch(`/dashboard/documents/${selectedItem.id}/content`);
            const data = await response.json();

            if (data.success && data.editable) {
                // Set basic info
                currentEditDocId = selectedItem.id;
                currentEditFileType = data.document.file_type;
                
                // Update UI elements
                document.getElementById('edit-file-name').textContent = data.document.file_name;
                document.getElementById('edit-language-label').textContent = getLanguageLabel(data.document.file_type);
                document.getElementById('edit-content').value = data.content;
                
                // Show/hide preview button based on file type
                const previewBtn = document.getElementById('toggle-preview-btn');
                if (['html', 'md'].includes(data.document.file_type)) {
                    previewBtn.classList.remove('hidden');
                } else {
                    previewBtn.classList.add('hidden');
                }
                
                // Reset preview state
                isPreviewVisible = false;
                document.getElementById('edit-preview-panel').classList.add('hidden');
                document.getElementById('edit-editor-panel').classList.remove('w-1/2');
                document.getElementById('edit-editor-panel').classList.add('flex-1');
                document.getElementById('preview-btn-text').textContent = 'Show Preview';
                
                // Open modal
                openEditModal();
                
                // Setup auto-preview after modal is visible
                setTimeout(setupAutoPreview, 100);
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    // Save edited document
    async function saveEditedDocument() {
        if (!currentEditDocId) return;

        const content = document.getElementById('edit-content').value;
        const btn = document.querySelector('#edit-modal button[onclick="saveEditedDocument()"]');
        const originalText = btn.innerHTML;

        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

        try {
            const response = await fetch(`/dashboard/documents/${currentEditDocId}/save`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ content })
            });
            const data = await response.json();
            if (data.success) {
                closeEditModal();
            }
        } catch (error) {
            console.error('Error:', error);
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    }

    // Create File Form
    document.getElementById('create-file-form')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        // Get content based on file type
        const fileType = formData.get('type');
        let content = '';
        
        if (fileType === 'txt') {
            content = document.getElementById('txt-content').value;
        } else if (fileType === 'html') {
            content = document.getElementById('html-content').value;
        } else if (fileType === 'md') {
            content = document.getElementById('md-content').value;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

        try {
            const response = await fetch('{{ route("dashboard.documents.create") }}', {
                method: 'POST',
                body: JSON.stringify({
                    name: formData.get('name'),
                    type: formData.get('type'),
                    folder_id: formData.get('folder_id') || null,
                    content: content
                }),
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            if (data.success) {
                alert('File created successfully!');
                closeCreateFileModal();
                location.reload();
            } else {
                alert(data.message || 'Error creating file');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error creating file');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
</script>
@endpush
@endsection
