@extends('layouts.dashboard')

@section('title', __('dashboard.file_manager'))
@section('page_title', __('dashboard.file_manager'))

@push('styles')
{{-- Monaco Editor Styles --}}
<style>
    /* Force Monaco Editor to be LTR always */
    #monaco-create-editor,
    #monaco-edit-editor,
    .monaco-editor,
    .monaco-editor .view-lines,
    .monaco-editor .view-line {
        direction: ltr !important;
        text-align: left !important;
    }

    /* Make cursor more visible */
    .monaco-editor .cursor {
        background-color: #00ff00 !important;
        width: 2px !important;
    }

    /* Improve selection color */
    .monaco-editor .selected-text {
        background-color: rgba(0, 255, 0, 0.2) !important;
    }

    /* Better line highlighting */
    .monaco-editor .current-line {
        background-color: rgba(255, 255, 255, 0.05) !important;
    }

    /* Drag and Drop Styles */
    .folder-card {
        transition: all 0.2s ease;
    }

    .folder-card:hover {
        transform: translateY(-2px);
    }

    .folder-card:active {
        transform: scale(0.98);
    }

    /* Selected state */
    .folder-card.selected>div {
        border-color: #00838f !important;
        background-color: rgba(0, 131, 143, 0.05) !important;
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.1);
    }

    .folder-card.dragging {
        opacity: 0.5;
        transform: scale(0.95);
    }

    .folder-card.drag-over {
        border-color: #00838f !important;
        background-color: rgba(0, 131, 143, 0.1);
        transform: scale(1.05);
    }

    .folder-card.drag-over>div {
        border-color: #00838f !important;
        border-width: 3px;
    }

    .folder-card[data-type="folder"].drag-over::after {
        content: "Drop here";
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #00838f;
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: bold;
        pointer-events: none;
        z-index: 10;
    }

    /* Breadcrumb Drop Zone */
    .drop-zone-breadcrumb {
        position: relative;
    }

    .drop-zone-breadcrumb.drag-over {
        background-color: rgba(0, 131, 143, 0.2);
        border: 2px dashed #00838f;
    }

    /* Grid Drop Zone */
    #items-grid.drag-over-grid {
        background-color: rgba(0, 131, 143, 0.05);
        border: 3px dashed #00838f;
        border-radius: 12px;
    }

    #items-grid.drag-over-grid::after {
        content: "Drop here to move to current folder";
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #00838f;
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: bold;
        pointer-events: none;
        z-index: 10;
        box-shadow: 0 4px 12px rgba(0, 131, 143, 0.3);
    }

    .folder-card:hover {
        transform: translateY(-2px);
    }

    .folder-card.selected>div {
        border-color: #00838f !important;
        background-color: rgba(0, 131, 143, 0.05);
    }

    /* Monaco Editor Container */
    .monaco-container {
        width: 100%;
        height: 400px;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        overflow: hidden;
    }

    .monaco-container-large {
        height: 500px;
    }

    /* Output Console */
    .output-console {
        background: #1e1e1e;
        color: #d4d4d4;
        font-family: 'Consolas', 'Monaco', monospace;
        font-size: 13px;
        padding: 12px;
        border-radius: 0.5rem;
        max-height: 200px;
        overflow-y: auto;
    }

    .output-console .error {
        color: #f48771;
    }

    .output-console .success {
        color: #89d185;
    }

    /* Language Selector */
    .lang-option {
        transition: all 0.2s ease;
    }

    .lang-option:hover {
        transform: scale(1.02);
    }

    .lang-option.selected {
        border-color: #8b5cf6 !important;
        background-color: rgba(139, 92, 246, 0.1);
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

    #md-preview ul,
    #md-preview ol {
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
    .file-manager-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1rem;
        width: 100%;
        max-width: 100%;
    }

    .file-manager-main {
        min-width: 0;
        width: 100%;
    }

    .file-manager-details-panel {
        width: 100%;
        min-width: 0;
    }

    .file-manager-hero {
        padding: 1rem;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 20px;
    }

    .file-manager-toolbar {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1rem;
    }

    .file-manager-breadcrumbs {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        min-width: 0;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        white-space: nowrap;
        padding-bottom: 0.25rem;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .file-manager-breadcrumbs::-webkit-scrollbar {
        display: none;
    }

    .file-manager-actions {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 0.75rem;
        width: 100%;
    }

    .file-manager-action {
        width: 100%;
        min-height: 44px;
        justify-content: center;
        line-height: 1.2;
        white-space: normal;
    }

    .file-manager-sort,
    .file-manager-sort-button {
        width: 100%;
        min-width: 0;
    }

    .file-manager-card-title {
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #items-grid {
        position: relative;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 0.875rem;
        min-width: 0;
    }

    #bulk-access-modal .grid.grid-cols-2 {
        grid-template-columns: minmax(0, 1fr);
    }

    .file-editor-modal {
        position: fixed;
        inset: 0;
        z-index: 120;
        isolation: isolate;
    }

    .file-editor-modal.hidden {
        display: none !important;
    }

    body.file-editor-open {
        overflow: hidden;
    }

    .file-editor-backdrop {
        position: absolute;
        inset: 0;
        z-index: 0;
        background: rgba(15, 23, 42, 0.78);
        backdrop-filter: blur(2px);
    }

    .file-editor-panel {
        position: absolute;
        inset: clamp(8px, 1.4vw, 18px);
        z-index: 1;
        display: flex;
        min-width: 0;
        min-height: 0;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        background: #1e1e1e;
        box-shadow: 0 24px 80px rgba(0, 0, 0, 0.42);
    }

    .file-editor-modal.is-fullscreen .file-editor-panel {
        inset: 0;
        border-radius: 0;
    }

    .file-editor-header {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 0.75rem;
        align-items: center;
        padding: 0.625rem 0.75rem;
        background: #252526;
        border-bottom: 1px solid #3c3c3c;
    }

    .file-editor-controls,
    .file-editor-actions {
        display: flex;
        min-width: 0;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
    }

    .file-editor-actions {
        justify-content: flex-end;
    }

    .file-editor-title {
        flex: 0 0 auto;
        min-height: 36px;
        margin: 0;
        white-space: nowrap;
    }

    #edit-file-name {
        display: block;
        min-width: 0;
        max-width: 260px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .file-editor-field,
    .file-editor-select {
        min-width: 0;
        height: 36px;
        border-radius: 8px;
    }

    .file-editor-field {
        flex: 1 1 180px;
        max-width: 260px;
    }

    .file-editor-select {
        flex: 0 1 150px;
    }

    .file-editor-font-size {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 0.5rem;
        min-height: 36px;
        padding: 0 0.25rem;
    }

    .file-editor-action-button,
    .file-editor-icon-button {
        min-height: 36px;
        border-radius: 8px;
    }

    .file-editor-icon-button {
        width: 36px;
        padding: 0;
    }

    .file-editor-body {
        display: flex;
        flex: 1 1 auto;
        min-height: 0;
        flex-direction: column;
        overflow: hidden;
    }

    .file-editor-canvas {
        position: relative;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }

    #monaco-create-editor,
    #monaco-edit-editor {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
    }

    .file-editor-fallback {
        position: absolute;
        inset: 0;
        display: block;
        width: 100%;
        height: 100%;
        padding: 1rem;
        resize: none;
        border: 0;
        outline: none;
        background: #1e1e1e;
        color: #d4d4d4;
        direction: ltr;
        text-align: left;
        font-family: Consolas, Monaco, 'Courier New', monospace;
        font-size: 14px;
        line-height: 1.6;
        box-sizing: border-box;
    }

    .file-editor-output {
        flex: 0 0 min(200px, 32vh);
        min-height: 120px;
    }

    .file-editor-preview {
        position: absolute;
        top: 4.25rem;
        bottom: 1rem;
        z-index: 30;
        width: min(50%, 720px);
        overflow: hidden;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 24px 70px rgba(0, 0, 0, 0.35);
    }

    [dir="ltr"] .file-editor-preview {
        right: 1rem;
    }

    [dir="rtl"] .file-editor-preview {
        left: 1rem;
    }

    @media (min-width: 520px) {
        .file-manager-actions {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 720px) {
        .file-manager-layout {
            gap: 1.5rem;
        }

        .file-manager-hero {
            padding: 1.5rem;
        }

        .file-manager-actions {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        #items-grid {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
        }
    }

    @media (min-width: 900px) {
        #bulk-access-modal .grid.grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 1024px) {
        .file-manager-layout.file-manager-layout-ltr {
            grid-template-columns: minmax(0, 1fr) minmax(17rem, 20rem);
            grid-template-areas: "main details";
            align-items: start;
        }

        .file-manager-layout.file-manager-layout-rtl {
            grid-template-columns: minmax(17rem, 20rem) minmax(0, 1fr);
            grid-template-areas: "details main";
            align-items: start;
        }

        .file-manager-main {
            grid-area: main;
        }

        .file-manager-details-panel {
            grid-area: details;
        }

        .file-manager-hero {
            padding: 2rem;
        }

        .file-manager-toolbar {
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
        }

        .file-manager-breadcrumbs {
            padding-bottom: 0;
        }

        .file-manager-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            width: auto;
            max-width: 100%;
        }

        .file-manager-action,
        .file-manager-sort-button {
            width: auto;
        }
    }

    @media (max-width: 640px) {
        .file-editor-panel {
            inset: 0;
            border-radius: 0;
        }

        .file-editor-header {
            grid-template-columns: minmax(0, 1fr);
            max-height: 44vh;
            overflow-y: auto;
            padding: 0.5rem;
        }

        .file-editor-controls,
        .file-editor-actions {
            width: 100%;
            justify-content: stretch;
        }

        .file-editor-title,
        .file-editor-field,
        #edit-file-name {
            flex-basis: 100%;
            max-width: none;
        }

        .file-editor-select {
            flex: 1 1 calc(50% - 0.5rem);
        }

        .file-editor-font-size {
            flex: 1 1 100%;
            justify-content: space-between;
        }

        .file-editor-font-size input {
            flex: 1 1 auto;
            min-width: 120px;
        }

        .file-editor-action-button {
            flex: 1 1 auto;
        }

        .file-editor-preview {
            top: auto;
            right: 0;
            bottom: 0;
            left: 0;
            width: 100%;
            height: min(48vh, 360px);
            border-radius: 12px 12px 0 0;
        }
    }

    @media (max-width: 420px) {
        #items-grid {
            grid-template-columns: repeat(auto-fill, minmax(118px, 1fr));
        }

        .file-editor-select {
            flex-basis: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="file-manager-layout {{ app()->getLocale() == 'ar' ? 'file-manager-layout-rtl' : 'file-manager-layout-ltr' }}">
    {{-- Main Content --}}
    <div class="file-manager-main">
        {{-- Header with gradient --}}
        <div class="file-manager-hero bg-gradient-to-r from-teal-50 via-purple-50 to-pink-50 mb-6">
            <h1 class="mb-6 text-2xl sm:text-3xl font-bold text-[#00838f]">{{ __('dashboard.file_manager') }}</h1>

            {{-- Actions Bar --}}
            <div class="file-manager-toolbar">
                {{-- Breadcrumb with Drop Zone --}}
                <div class="file-manager-breadcrumbs text-[#00838f] font-semibold">
                    <a href="{{ route('dashboard.file-manager') }}"
                        class="hover:underline px-3 py-2 rounded-lg transition drop-zone-breadcrumb"
                        data-folder-id=""
                        ondragover="handleBreadcrumbDragOver(event)"
                        ondrop="handleBreadcrumbDrop(event)"
                        ondragleave="handleBreadcrumbDragLeave(event)">
                        <i class="fa-solid fa-home mr-1"></i>
                        {{ __('documents.all_folders') }}
                    </a>
                    @foreach($breadcrumbs ?? [] as $crumb)
                    @if(isset($crumb['id']) && isset($crumb['name']))
                    <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-gray-400 text-xs mx-1"></i>
                    @if($loop->last)
                    <span class="px-3 py-2">{{ $crumb['name'] }}</span>
                    @else
                    <a href="{{ route('dashboard.file-manager', ['folder' => $crumb['id']]) }}"
                        class="hover:underline px-3 py-2 rounded-lg transition drop-zone-breadcrumb"
                        data-folder-id="{{ $crumb['id'] }}"
                        ondragover="handleBreadcrumbDragOver(event)"
                        ondrop="handleBreadcrumbDrop(event)"
                        ondragleave="handleBreadcrumbDragLeave(event)">
                        {{ $crumb['name'] }}
                    </a>
                    @endif
                    @endif
                    @endforeach
                </div>

                {{-- Right Actions --}}
                <div class="file-manager-actions">
                    <button onclick="openBulkAccessModal()" class="file-manager-action px-4 lg:px-5 py-2.5 bg-white border-2 border-indigo-500 text-gray-900 rounded-xl hover:bg-indigo-50 transition font-semibold text-sm inline-flex items-center justify-center">
                        <i class="fa-solid fa-users {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('documents.manage_access') }}
                    </button>
                    <button onclick="openCreateFileModal()" class="file-manager-action px-4 lg:px-5 py-2.5 bg-white border-2 border-purple-500 text-purple-500 rounded-xl hover:bg-purple-500 hover:text-white transition font-semibold text-sm inline-flex items-center justify-center">
                        <i class="fa-solid fa-file-circle-plus {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('documents.create_file') }}
                    </button>
                    <button onclick="openUploadModal()" class="file-manager-action px-4 lg:px-5 py-2.5 bg-white border-2 border-[#00838f] text-[#00838f] rounded-xl hover:bg-[#00838f] hover:text-white transition font-semibold text-sm inline-flex items-center justify-center">
                        <i class="fa-solid fa-upload {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('documents.upload_file') }}
                    </button>
                    <button onclick="openCreateFolderModal()" class="file-manager-action px-4 lg:px-5 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm shadow-sm inline-flex items-center justify-center">
                        <i class="fa-solid fa-folder-plus {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('documents.create_folder') }}
                    </button>
                    <div class="file-manager-sort relative" id="sort-dropdown-container">
                        <button onclick="toggleSortDropdown(event)" class="file-manager-sort-button flex items-center justify-between gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-600 hover:border-gray-300 transition">
                            <span id="current-sort-text">
                                @if(($sort ?? 'newest') == 'newest')
                                {{ __('documents.newest_first') }}
                                @elseif(($sort ?? 'newest') == 'oldest')
                                {{ __('documents.oldest_first') }}
                                @else
                                {{ __('documents.name_asc') }}
                                @endif
                            </span>
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </button>
                        <div id="sort-dropdown-menu" class="hidden absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-full mt-2 w-44 bg-white rounded-xl shadow-lg border z-20">
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}"
                                class="block px-4 py-2 text-sm hover:bg-gray-50 rounded-t-xl {{ ($sort ?? 'newest') == 'newest' ? 'text-[#00838f] font-semibold bg-teal-50' : 'text-gray-700' }}">
                                <i class="fa-solid fa-clock {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                                {{ __('documents.newest_first') }}
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'oldest']) }}"
                                class="block px-4 py-2 text-sm hover:bg-gray-50 {{ ($sort ?? 'newest') == 'oldest' ? 'text-[#00838f] font-semibold bg-teal-50' : 'text-gray-700' }}">
                                <i class="fa-solid fa-clock-rotate-left {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                                {{ __('documents.oldest_first') }}
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'name']) }}"
                                class="block px-4 py-2 text-sm hover:bg-gray-50 rounded-b-xl {{ ($sort ?? 'newest') == 'name' ? 'text-[#00838f] font-semibold bg-teal-50' : 'text-gray-700' }}">
                                <i class="fa-solid fa-arrow-down-a-z {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                                {{ __('documents.name_asc') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Folders Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 min-h-[180px] sm:min-h-[260px] lg:min-h-[400px]"
            id="items-grid"
            oncontextmenu="showGridContextMenu(event)"
            ondragover="handleGridDragOver(event)"
            ondrop="handleGridDrop(event)"
            ondragleave="handleGridDragLeave(event)">
            {{-- Folders --}}
            @foreach($folders as $folder)
            <div class="folder-card cursor-pointer group relative"
                draggable="true"
                data-type="folder"
                data-id="{{ $folder->id }}"
                data-name="{{ $folder->name }}"
                onclick="selectItem('folder', {{ $folder->id }})"
                oncontextmenu="showFolderMenu({{ $folder->id }}, event)"
                ondblclick="loadFolder({{ $folder->id }})"
                ondragstart="handleDragStart(event)"
                ondragend="handleDragEnd(event)"
                ondragover="handleDragOver(event)"
                ondrop="handleDrop(event)"
                ondragleave="handleDragLeave(event)"
                title="{{ __('documents.double_click_to_open') }}">
                <div class="bg-white rounded-2xl border-2 border-gray-100 p-5 hover:shadow-md transition-all min-h-[140px] flex flex-col items-center justify-center">
                    <div class="text-5xl mb-3" style="color: {{ $folder->color ?? '#00838f' }}">
                        <i class="fa-solid fa-folder"></i>
                    </div>
                    <h4 class="file-manager-card-title text-sm font-bold text-gray-800 text-center w-full">
                        {{ $folder->name }}
                        @if($folder->user_id !== Auth::id() && $folder->user)
                            <br><span class="text-xs text-gray-500 font-normal">({{ $folder->user->name }})</span>
                        @endif
                    </h4>
                </div>
                <div class="absolute top-3 {{ app()->getLocale() == 'ar' ? 'left-3' : 'right-3' }} opacity-0 group-hover:opacity-100 transition">
                    <button onclick="event.stopPropagation(); showFolderMenu({{ $folder->id }}, event)" class="w-7 h-7 rounded-full bg-white shadow-sm flex items-center justify-center text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-ellipsis"></i>
                    </button>
                </div>
            </div>
            @endforeach

            {{-- Documents --}}
            @foreach($documents as $document)
            <div class="folder-card cursor-pointer group relative"
                draggable="true"
                data-type="document"
                data-id="{{ $document->id }}"
                data-name="{{ $document->name }}"
                data-file-type="{{ strtolower($document->file_type ?? 'file') }}"
                onclick="selectItem('document', {{ $document->id }})"
                oncontextmenu="showDocumentMenu({{ $document->id }}, event)"
                ondragstart="handleDragStart(event)"
                ondragend="handleDragEnd(event)">
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-200 p-5 hover:shadow-md transition-all min-h-[140px] flex flex-col items-center justify-center">
                    <div class="mb-3">
                        @include('documents.partials.file-icon', ['type' => $document->file_type ?? 'file'])
                    </div>
                    <h4 class="file-manager-card-title text-xs font-semibold text-gray-700 text-center w-full" title="{{ $document->name }}">{{ $document->name }}</h4>
                </div>
                <div class="absolute top-3 {{ app()->getLocale() == 'ar' ? 'left-3' : 'right-3' }} opacity-0 group-hover:opacity-100 transition">
                    <button onclick="event.stopPropagation(); showDocumentMenu({{ $document->id }}, event)" class="w-7 h-7 rounded-full bg-white shadow-sm flex items-center justify-center text-gray-400 hover:text-gray-600">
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
    <div id="file-details-panel" class="file-manager-details-panel hidden shrink-0 lg:block">
        <div class="bg-white rounded-2xl border border-gray-100 p-5 lg:sticky lg:top-6">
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

                {{-- Shared With Section --}}
                <div class="mt-5" id="folder-shared-with-section" style="display: none;">
                    <h4 class="font-semibold text-gray-700 mb-3">{{ __('documents.shared_with') }}</h4>
                    <div class="flex flex-wrap gap-2" id="folder-shared-users">
                        {{-- Users will be added here dynamically --}}
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="mt-5 space-y-2">
                    <button onclick="downloadSelectedFolder()" class="w-full px-4 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm">
                        <i class="fa-solid fa-download {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>{{ __('documents.download_folder') }}
                    </button>
                    <button onclick="deleteSelectedFolder()" id="folder-delete-btn" class="w-full px-4 py-2.5 bg-red-50 text-red-500 border border-red-200 rounded-xl hover:bg-red-500 hover:text-white transition font-semibold text-sm">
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

                {{-- Description --}}
                <div class="mt-5">
                    <h4 class="font-semibold text-gray-700 mb-2">{{ __('documents.description') }}</h4>
                    <p class="text-sm text-gray-500 leading-relaxed" id="document-description">-</p>
                </div>

                {{-- Shared With Section --}}
                <div class="mt-5" id="document-shared-with-section" style="display: none;">
                    <h4 class="font-semibold text-gray-700 mb-3">{{ __('documents.shared_with') }}</h4>
                    <div class="flex flex-wrap gap-2" id="document-shared-users">
                        {{-- Users will be added here dynamically --}}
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
                    <button onclick="deleteSelectedDocument()" id="document-delete-btn" class="w-full px-4 py-2.5 bg-red-50 text-red-500 border border-red-200 rounded-xl hover:bg-red-500 hover:text-white transition font-semibold text-sm">
                        <i class="fa-solid fa-trash {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>{{ __('documents.delete') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="file-manager-context-menu"
    class="hidden fixed min-w-[220px] bg-white border border-gray-200 rounded-2xl shadow-2xl py-2 z-[120]"
    style="direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};">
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
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.folder_name') }} (العربية) <span class="text-red-500">*</span></label>
                    <input type="text" name="name[ar]" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f]" placeholder="{{ __('documents.folder_name_placeholder') }}" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.folder_name') }} (English) <span class="text-red-500">*</span></label>
                    <input type="text" name="name[en]" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f]" placeholder="{{ __('documents.folder_name_placeholder') }}" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.description') }} (العربية)</label>
                    <textarea name="description[ar]" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] resize-none" placeholder="{{ __('documents.folder_description_placeholder') }}"></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.description') }} (English)</label>
                    <textarea name="description[en]" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] resize-none" placeholder="{{ __('documents.folder_description_placeholder') }}"></textarea>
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
                <input type="hidden" name="folder_id" id="upload-folder-id" value="{{ $currentFolder?->id }}">
                <div class="mb-4">
                    <div id="drop-zone" class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-[#00838f] transition cursor-pointer">
                        <input type="file" id="file-input" name="file" class="hidden" multiple>
                        <i class="fa-solid fa-cloud-arrow-up text-5xl text-gray-300 mb-3"></i>
                        <p class="text-gray-500 text-sm mb-1" id="file-name">{{ __('documents.drag_drop') }}</p>
                        <p class="text-xs text-gray-400">{{ __('documents.max_size') }}</p>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.file_title') }} (العربية)</label>
                    <input type="text" name="title[ar]" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f]" placeholder="{{ __('documents.file_title_placeholder') }}">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.file_title') }} (English)</label>
                    <input type="text" name="title[en]" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f]" placeholder="{{ __('documents.file_title_placeholder') }}">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.description') }} (العربية)</label>
                    <textarea name="description[ar]" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] resize-none" placeholder="{{ __('documents.file_description_placeholder') }}"></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('documents.description') }} (English)</label>
                    <textarea name="description[en]" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] resize-none" placeholder="{{ __('documents.file_description_placeholder') }}"></textarea>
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
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity" onclick="closeAccessModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full p-6">
            {{-- Header --}}
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-gray-900">Manage access</h3>
                <button onclick="closeAccessModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            {{-- Description --}}
            <p class="text-sm text-gray-600 mb-6">The selected user is granted permission to modify this folder exclusively, including the ability to delete, rename, preview, and download all contained files.</p>

            {{-- Add User Section --}}
            <div class="mb-6">
                <div class="flex items-center gap-3">
                    {{-- Plus Button --}}
                    <button type="button" onclick="document.getElementById('user-search').focus()" class="flex-shrink-0 w-12 h-12 rounded-full border-2 border-dashed border-gray-300 hover:border-[#00838f] flex items-center justify-center text-gray-400 hover:text-[#00838f] transition">
                        <i class="fa-solid fa-plus text-xl"></i>
                    </button>

                    {{-- Search Input --}}
                    <div class="flex-1 relative">
                        <input type="email"
                            id="user-search"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-[#00838f] text-sm"
                            placeholder="EX: Eliza.Maguire@Cloudora.com">
                        <div id="user-search-results" class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg hidden max-h-48 overflow-y-auto"></div>
                    </div>
                </div>
            </div>

            {{-- Selected Users --}}
            <div class="mb-6" id="selected-users-container">
                <div class="flex flex-wrap gap-3" id="selected-users">
                    {{-- Users will be added here dynamically --}}
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-3">
                <button type="button" onclick="closeAccessModal()" class="flex-1 px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-semibold text-sm">
                    Cancel
                </button>
                <button type="button" onclick="saveAccess()" class="flex-1 px-6 py-3 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition font-semibold text-sm">
                    Update
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Bulk Access Management Modal --}}
<div id="bulk-access-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity" onclick="closeBulkAccessModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-4xl w-full p-6 max-h-[90vh] overflow-y-auto">
            {{-- Header --}}
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-gray-900">{{ __('documents.manage_access') }}</h3>
                <button onclick="closeBulkAccessModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            {{-- Description --}}
            <p class="text-sm text-gray-600 mb-6">{{ __('documents.bulk_access_description') }}</p>

            <div class="grid grid-cols-2 gap-6">
                {{-- Left: Select Items --}}
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">{{ __('documents.select_items') }}</h4>

                    {{-- Search Items --}}
                    <div class="mb-4">
                        <input type="text"
                            id="item-search"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#00838f] text-sm"
                            placeholder="{{ __('documents.search_files_folders') }}"
                            onkeyup="filterItems(this.value)">
                    </div>

                    {{-- Items List --}}
                    <div class="border border-gray-200 rounded-lg max-h-96 overflow-y-auto" id="bulk-items-list">
                        {{-- Folders --}}
                        @foreach($folders as $folder)
                        <label class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-0 item-row" data-name="{{ strtolower($folder->name) }}" data-type="folder">
                            <input type="checkbox"
                                class="w-4 h-4 text-[#00838f] border-gray-300 rounded focus:ring-[#00838f]"
                                value="{{ $folder->id }}"
                                data-type="folder"
                                onchange="toggleItemSelection(this)">
                            <i class="fa-solid fa-folder text-2xl" style="color: {{ $folder->color ?? '#00838f' }}"></i>
                            <span class="flex-1 text-sm font-medium text-gray-900">
                                {{ $folder->name }}
                                @if($folder->user_id !== Auth::id() && $folder->user)
                                    <span class="text-xs text-gray-500 font-normal">({{ $folder->user->name }})</span>
                                @endif
                            </span>
                        </label>
                        @endforeach

                        {{-- Documents --}}
                        @foreach($documents as $document)
                        <label class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-0 item-row" data-name="{{ strtolower($document->name) }}" data-type="document">
                            <input type="checkbox"
                                class="w-4 h-4 text-[#00838f] border-gray-300 rounded focus:ring-[#00838f]"
                                value="{{ $document->id }}"
                                data-type="document"
                                onchange="toggleItemSelection(this)">
                            <div class="text-2xl">
                                @include('documents.partials.file-icon', ['type' => $document->file_type ?? 'file'])
                            </div>
                            <span class="flex-1 text-sm font-medium text-gray-900 truncate">{{ $document->name }}</span>
                        </label>
                        @endforeach
                    </div>

                    {{-- Selected Count --}}
                    <div class="mt-3 text-sm text-gray-600">
                        <span id="selected-items-count">0</span> {{ __('documents.items_selected') }}
                    </div>
                </div>

                {{-- Right: Add Users --}}
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">{{ __('documents.add_users') }}</h4>

                    {{-- Add User Section --}}
                    <div class="mb-4" id="bulk-user-picker">
                        <div class="flex items-center gap-3">
                            <button type="button"
                                onclick="toggleBulkUserPicker()"
                                class="flex-shrink-0 w-12 h-12 rounded-full border-2 border-dashed border-gray-300 hover:border-[#00838f] flex items-center justify-center text-gray-400 hover:text-[#00838f] transition"
                                title="{{ __('documents.add_users') }}">
                                <i class="fa-solid fa-plus text-xl"></i>
                            </button>

                            <div class="flex-1 relative">
                                <input type="text"
                                    id="bulk-user-search"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-[#00838f] text-sm"
                                    placeholder="EX: Eliza.Maguire@Cloudora.com"
                                    autocomplete="off">
                                <div id="bulk-user-search-results" class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg hidden max-h-48 overflow-y-auto"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Selected Users --}}
                    <div class="border border-gray-200 rounded-lg p-4 max-h-96 overflow-y-auto">
                        <div class="space-y-3" id="bulk-selected-users">
                            <p class="text-sm text-gray-400 text-center py-8">{{ __('documents.no_users_selected') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeBulkAccessModal()" class="flex-1 px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-semibold text-sm">
                    {{ __('documents.cancel') }}
                </button>
                <button type="button" onclick="saveBulkAccess()" class="flex-1 px-6 py-3 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition font-semibold text-sm">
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

{{-- Create File Modal with Monaco Editor --}}
<div id="create-file-modal" class="file-editor-modal hidden" role="dialog" aria-modal="true" aria-labelledby="create-file-modal-title">
    <div class="file-editor-backdrop" onclick="closeCreateFileModal()"></div>
    <div class="file-editor-panel" id="create-file-modal-content">
        {{-- Header --}}
        <div class="file-editor-header">
            <div class="file-editor-controls">
                <h3 id="create-file-modal-title" class="file-editor-title text-white font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-code text-purple-400"></i>
                    {{ __('documents.create_file') }}
                </h3>
                {{-- File Name Input --}}
                <div class="flex gap-2">
                    <input type="text" name="name[ar]" form="create-file-form"
                        class="file-editor-field px-3 py-1.5 bg-[#3c3c3c] border border-[#555] text-white text-sm focus:outline-none focus:border-purple-500"
                        placeholder="اسم الملف (العربية)" required>
                    <input type="text" name="name[en]" form="create-file-form"
                        class="file-editor-field px-3 py-1.5 bg-[#3c3c3c] border border-[#555] text-white text-sm focus:outline-none focus:border-purple-500"
                        placeholder="File Name (English)" required>
                </div>
                {{-- Language Select --}}
                <select id="language-select" name="type" form="create-file-form"
                    class="file-editor-select px-3 py-1.5 bg-[#3c3c3c] border border-[#555] text-white text-sm focus:outline-none focus:border-purple-500"
                    onchange="changeEditorLanguage(this.value)">
                    <optgroup label="Web">
                        <option value="html">HTML</option>
                        <option value="css">CSS</option>
                        <option value="javascript">JavaScript</option>
                        <option value="typescript">TypeScript</option>
                    </optgroup>
                    <optgroup label="Programming">
                        <option value="python">Python</option>
                        <option value="cpp">C++</option>
                        <option value="csharp">C#</option>
                        <option value="java">Java</option>
                        <option value="php">PHP</option>
                    </optgroup>
                    <optgroup label="Data">
                        <option value="json">JSON</option>
                        <option value="xml">XML</option>
                        <option value="sql">SQL</option>
                        <option value="yaml">YAML</option>
                    </optgroup>
                    <optgroup label="Other">
                        <option value="shell">Shell Script</option>
                        <option value="markdown">Markdown</option>
                        <option value="plaintext" selected>Plain Text</option>
                    </optgroup>
                </select>
                {{-- Theme Select --}}
                <select id="theme-select" class="file-editor-select px-3 py-1.5 bg-[#3c3c3c] border border-[#555] text-white text-sm focus:outline-none" onchange="changeEditorTheme(this.value)">
                    <option value="custom-dark" selected>Dark</option>
                    <option value="custom-light">Light</option>
                    <option value="hc-black">High Contrast</option>
                </select>
                {{-- Font Size --}}
                <div class="file-editor-font-size">
                    <label class="text-white text-xs">Size:</label>
                    <input type="range" id="font-size-slider" min="12" max="28" value="18" step="2"
                        class="w-20" onchange="changeEditorFontSize(this.value)">
                    <span id="font-size-label" class="text-white text-xs w-8">18px</span>
                </div>
            </div>
            <div class="file-editor-actions">
                {{-- Run Code Button --}}
                <button type="button" id="run-code-btn" onclick="runCode()" class="file-editor-action-button hidden px-4 py-1.5 bg-green-600 text-white hover:bg-green-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-play mr-1"></i> Run
                </button>
                {{-- Preview HTML Button --}}
                <button type="button" id="preview-html-btn" onclick="toggleHTMLPreview()" class="file-editor-action-button hidden px-4 py-1.5 bg-blue-600 text-white hover:bg-blue-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-eye mr-1"></i> Preview
                </button>
                {{-- Save Button --}}
                <button type="submit" form="create-file-form" class="file-editor-action-button px-4 py-1.5 bg-purple-600 text-white hover:bg-purple-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-save mr-1"></i> {{ __('documents.create') }}
                </button>
                {{-- Fullscreen --}}
                <button type="button" onclick="toggleFullscreenModal()" class="file-editor-icon-button text-gray-400 hover:text-white hover:bg-[#3c3c3c] transition" title="Fullscreen">
                    <i class="fa-solid fa-expand" id="fullscreen-icon"></i>
                </button>
                {{-- Close --}}
                <button type="button" onclick="closeCreateFileModal()" class="file-editor-icon-button text-gray-400 hover:text-white hover:bg-[#3c3c3c] transition" title="{{ __('documents.cancel') }}">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
        </div>

        <form id="create-file-form" class="file-editor-body">
            @csrf
            <input type="hidden" name="folder_id" id="create-file-folder-id" value="{{ $currentFolder?->id }}">

            {{-- Monaco Editor Container - Takes Full Space --}}
            <div class="file-editor-canvas">
                <div id="monaco-create-editor" dir="ltr"></div>
            </div>

            {{-- Output Console (for code execution) - At Bottom --}}
            <div id="output-console-container" class="file-editor-output hidden border-t border-[#3c3c3c]">
                <div class="flex items-center justify-between px-4 py-2 bg-[#252526] text-white text-sm">
                    <span class="font-semibold">Output</span>
                    <button type="button" onclick="clearOutput()" class="text-gray-400 hover:text-white text-xs">
                        <i class="fa-solid fa-trash mr-1"></i> Clear
                    </button>
                </div>
                <div id="output-console" class="output-console" style="height: 150px;">
                    <span class="text-gray-500">// Output will appear here...</span>
                </div>
            </div>
        </form>

        {{-- HTML Preview Panel - Overlay --}}
        <div id="html-preview-panel" class="file-editor-preview hidden">
            <div class="flex items-center justify-between px-4 py-2 bg-gray-100 border-b">
                <span class="text-sm font-semibold text-gray-700">Live Preview</span>
                <div class="flex gap-2">
                    <button type="button" onclick="refreshHTMLPreview()" class="text-purple-600 hover:text-purple-700" title="Refresh">
                        <i class="fa-solid fa-rotate-right"></i>
                    </button>
                    <button type="button" onclick="toggleHTMLPreview()" class="text-gray-500 hover:text-gray-700" title="Close">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
            </div>
            <iframe id="html-preview-iframe" class="w-full bg-white" style="height: calc(100% - 40px);"></iframe>
        </div>
    </div>
</div>

{{-- Preview Modal --}}
<div id="preview-modal" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-90"></div>
    <div class="fixed inset-4 bg-[#1e1e1e] rounded-xl shadow-2xl z-10 flex flex-col overflow-hidden" id="preview-modal-content">
        {{-- Header --}}
        <div class="flex items-center justify-between px-4 py-2 bg-[#252526] border-b border-[#3c3c3c]">
            <div class="flex items-center gap-4">
                <h3 class="text-white font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-eye text-blue-400"></i>
                    <span id="preview-title">{{ __('documents.preview') }}</span>
                </h3>
                {{-- File Type Badge --}}
                <span id="preview-file-type" class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs rounded-md font-mono"></span>
            </div>
            <div class="flex items-center gap-2">
                {{-- Download Button --}}
                <a href="#" id="preview-download-btn" class="px-4 py-1.5 bg-teal-600 text-white rounded hover:bg-teal-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-download mr-1"></i> Download
                </a>
                {{-- Fullscreen --}}
                <button type="button" onclick="togglePreviewFullscreen()" class="text-gray-400 hover:text-white p-2 rounded hover:bg-[#3c3c3c] transition">
                    <i class="fa-solid fa-expand" id="preview-fullscreen-icon"></i>
                </button>
                {{-- Close --}}
                <button type="button" onclick="closePreviewModal()" class="text-gray-400 hover:text-white p-2 rounded hover:bg-[#3c3c3c] transition">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="flex items-center gap-1 px-4 py-2 bg-[#2d2d30] border-b border-[#3c3c3c]" id="preview-tabs">
            <button onclick="switchPreviewTab('rendered')" id="tab-rendered" class="preview-tab active px-4 py-2 text-sm font-semibold rounded-t transition">
                <i class="fa-solid fa-display mr-1"></i> Rendered
            </button>
            <button onclick="switchPreviewTab('code')" id="tab-code" class="preview-tab px-4 py-2 text-sm font-semibold rounded-t transition">
                <i class="fa-solid fa-code mr-1"></i> Source Code
            </button>
        </div>

        {{-- Content Area --}}
        <div class="flex-1 relative overflow-hidden">
            {{-- Rendered View --}}
            <div id="preview-rendered" class="absolute inset-0 overflow-auto bg-white">
                <div id="preview-rendered-content" class="w-full h-full">
                    {{-- Rendered content will be loaded here --}}
                </div>
            </div>

            {{-- Code View (Monaco Editor) --}}
            <div id="preview-code" class="absolute inset-0 hidden">
                <div id="monaco-preview-editor" dir="ltr" style="width: 100%; height: 100%;"></div>
            </div>
        </div>

        {{-- Footer Info --}}
        <div class="flex items-center justify-between px-4 py-2 bg-[#252526] border-t border-[#3c3c3c] text-xs text-gray-400">
            <div class="flex items-center gap-4">
                <span id="preview-file-size"></span>
                <span id="preview-file-date"></span>
            </div>
            <div id="preview-file-info"></div>
        </div>
    </div>
</div>

<style>
    .preview-tab {
        color: #858585;
        background: transparent;
    }

    .preview-tab:hover {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.05);
    }

    .preview-tab.active {
        color: #ffffff;
        background: #1e1e1e;
        border-bottom: 2px solid #00cba9;
    }

    /* Prose styles for markdown */
    .prose {
        color: #1f2937;
        max-width: 65ch;
    }

    .prose h1 {
        font-size: 2em;
        font-weight: 800;
        margin-top: 0;
        margin-bottom: 0.8em;
        line-height: 1.2;
        color: #111827;
    }

    .prose h2 {
        font-size: 1.5em;
        font-weight: 700;
        margin-top: 2em;
        margin-bottom: 1em;
        line-height: 1.3;
        color: #111827;
    }

    .prose h3 {
        font-size: 1.25em;
        font-weight: 600;
        margin-top: 1.6em;
        margin-bottom: 0.6em;
        line-height: 1.4;
        color: #111827;
    }

    .prose p {
        margin-top: 1.25em;
        margin-bottom: 1.25em;
        line-height: 1.75;
    }

    .prose a {
        color: #2563eb;
        text-decoration: underline;
        font-weight: 500;
    }

    .prose a:hover {
        color: #1d4ed8;
    }

    .prose strong {
        color: #111827;
        font-weight: 600;
    }

    .prose code {
        color: #dc2626;
        font-weight: 600;
        font-size: 0.875em;
        background-color: #f3f4f6;
        padding: 0.2em 0.4em;
        border-radius: 0.25rem;
        font-family: 'Courier New', Courier, monospace;
    }

    .prose pre {
        color: #e5e7eb;
        background-color: #1f2937;
        overflow-x: auto;
        font-size: 0.875em;
        line-height: 1.7;
        margin-top: 1.7em;
        margin-bottom: 1.7em;
        border-radius: 0.375rem;
        padding: 1em;
    }

    .prose pre code {
        background-color: transparent;
        border-width: 0;
        border-radius: 0;
        padding: 0;
        font-weight: 400;
        color: inherit;
        font-size: inherit;
        font-family: inherit;
        line-height: inherit;
    }

    .prose ul {
        list-style-type: disc;
        margin-top: 1.25em;
        margin-bottom: 1.25em;
        padding-left: 1.625em;
    }

    .prose ol {
        list-style-type: decimal;
        margin-top: 1.25em;
        margin-bottom: 1.25em;
        padding-left: 1.625em;
    }

    .prose li {
        margin-top: 0.5em;
        margin-bottom: 0.5em;
    }

    .prose blockquote {
        font-weight: 500;
        font-style: italic;
        color: #111827;
        border-left-width: 0.25rem;
        border-left-color: #e5e7eb;
        quotes: "\201C" "\201D" "\2018" "\2019";
        margin-top: 1.6em;
        margin-bottom: 1.6em;
        padding-left: 1em;
    }

    .prose img {
        margin-top: 2em;
        margin-bottom: 2em;
    }

    .prose hr {
        border-color: #e5e7eb;
        border-top-width: 1px;
        margin-top: 3em;
        margin-bottom: 3em;
    }
</style>

{{-- Edit File Modal with Monaco Editor --}}
<div id="edit-modal" class="file-editor-modal hidden" role="dialog" aria-modal="true" aria-labelledby="edit-modal-title">
    <div class="file-editor-backdrop" onclick="closeEditModal()"></div>
    <div class="file-editor-panel" id="edit-modal-content">
        {{-- Header --}}
        <div class="file-editor-header">
            <div class="file-editor-controls">
                <h3 id="edit-modal-title" class="file-editor-title text-white font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-edit text-teal-400"></i>
                    {{ __('documents.edit') }}
                </h3>
                {{-- File Name Display --}}
                <span id="edit-file-name" class="text-gray-400 text-sm"></span>
                {{-- Language Select --}}
                <select id="edit-language-select" class="file-editor-select px-3 py-1.5 bg-[#3c3c3c] border border-[#555] text-white text-sm focus:outline-none focus:border-teal-500" onchange="changeEditLanguage(this.value)">
                    <optgroup label="Web">
                        <option value="html">HTML</option>
                        <option value="css">CSS</option>
                        <option value="javascript">JavaScript</option>
                    </optgroup>
                    <optgroup label="Programming">
                        <option value="python">Python</option>
                        <option value="cpp">C++</option>
                        <option value="csharp">C#</option>
                        <option value="java">Java</option>
                        <option value="php">PHP</option>
                    </optgroup>
                    <optgroup label="Other">
                        <option value="markdown">Markdown</option>
                        <option value="plaintext">Plain Text</option>
                    </optgroup>
                </select>
                {{-- Theme Select --}}
                <select id="edit-theme-select" class="file-editor-select px-3 py-1.5 bg-[#3c3c3c] border border-[#555] text-white text-sm focus:outline-none" onchange="changeEditTheme(this.value)">
                    <option value="custom-dark" selected>Dark</option>
                    <option value="custom-light">Light</option>
                    <option value="hc-black">High Contrast</option>
                </select>
            </div>
            <div class="file-editor-actions">
                {{-- Run Code Button --}}
                <button type="button" id="edit-run-btn" onclick="runEditCode()" class="file-editor-action-button hidden px-4 py-1.5 bg-green-600 text-white hover:bg-green-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-play mr-1"></i> Run
                </button>
                {{-- Preview Button --}}
                <button type="button" id="toggle-edit-preview-btn" onclick="toggleEditPreview()" class="file-editor-action-button hidden px-4 py-1.5 bg-blue-600 text-white hover:bg-blue-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-eye mr-1"></i> Preview
                </button>
                {{-- Save Button --}}
                <button type="button" onclick="saveEditedDocument()" class="file-editor-action-button px-4 py-1.5 bg-teal-600 text-white hover:bg-teal-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-save mr-1"></i> {{ __('documents.save') }}
                </button>
                {{-- Fullscreen --}}
                <button type="button" onclick="toggleEditFullscreen()" class="file-editor-icon-button text-gray-400 hover:text-white hover:bg-[#3c3c3c] transition" title="Fullscreen">
                    <i class="fa-solid fa-expand" id="edit-fullscreen-icon"></i>
                </button>
                {{-- Close --}}
                <button type="button" onclick="closeEditModal()" class="file-editor-icon-button text-gray-400 hover:text-white hover:bg-[#3c3c3c] transition" title="{{ __('documents.cancel') }}">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
        </div>

        {{-- Monaco Editor Container - Takes Full Space --}}
        <div class="file-editor-canvas">
            <div id="monaco-edit-editor" dir="ltr"></div>
        </div>

        {{-- Output Console for Edit Mode - At Bottom --}}
        <div id="edit-output-container" class="file-editor-output hidden border-t border-[#3c3c3c]">
            <div class="flex items-center justify-between px-4 py-2 bg-[#252526] text-white text-sm">
                <span class="font-semibold">Output</span>
                <button type="button" onclick="clearEditOutput()" class="text-gray-400 hover:text-white text-xs">
                    <i class="fa-solid fa-trash mr-1"></i> Clear
                </button>
            </div>
            <div id="edit-output-console" class="output-console" style="height: 150px;">
                <span class="text-gray-500">// Output will appear here...</span>
            </div>
        </div>

        {{-- Edit Preview Panel - Overlay --}}
        <div id="edit-preview-panel" class="file-editor-preview hidden">
            <div class="bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 flex items-center justify-between">
                <span>Live Preview</span>
                <div class="flex gap-2">
                    <button type="button" onclick="refreshEditPreview()" class="text-teal-600 hover:text-teal-700">
                        <i class="fa-solid fa-rotate-right"></i>
                    </button>
                    <button type="button" onclick="toggleEditPreview()" class="text-gray-500 hover:text-gray-700">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
            </div>
            <div id="edit-preview-content" class="h-full">
                <iframe id="edit-preview-iframe" class="w-full h-full bg-white border-0"></iframe>
            </div>
        </div>
    </div>
</div>

@push('scripts')
{{-- Monaco Editor from CDN --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.45.0/min/vs/loader.min.js"></script>
<script>
    // Pass data to JavaScript
    window.currentFolderId = {{ $currentFolder?->id ?? 'null' }};
    window.uncategorizedCount = {{ $uncategorizedCount ?? 0 }};
    window.csrfToken = '{{ csrf_token() }}';
    window.routes = {
        documents: '{{ route("dashboard.file-manager") }}',
        fileManagerExecute: '{{ route("dashboard.file-manager.execute") }}',
        foldersStore: '{{ route("dashboard.folders.store") }}',
        documentsUpload: '{{ route("dashboard.file-manager.upload") }}',
        documentsCreate: '{{ route("dashboard.file-manager.create") }}'
    };
    window.translations = {
        drag_drop: '{{ __("documents.drag_drop") }}',
        uncategorized_files: '{{ __("documents.uncategorized_files") }}',
        uncategorized_description: '{{ __("documents.uncategorized_description") }}',
        confirm_delete_folder: '{{ __("documents.confirm_delete_folder") }}',
        folder_delete_warning: '{{ __("documents.folder_delete_warning") }}',
        confirm_delete_file: '{{ __("documents.confirm_delete_file") }}',
        file_delete_warning: '{{ __("documents.file_delete_warning") }}',
        folder_create_error: '{{ __("documents.folder_create_error") }}',
        upload: '{{ __("documents.upload") }}',
        save_success: '{{ __("documents.save_success") }}',
        error_saving: '{{ __("documents.file_save_error") }}',
        error_deleting: '{{ __("documents.file_delete_error") }}',
        error_moving: '{{ __("documents.file_move_error") }}',
        moving: '{{ __("documents.processing") }}',
        folder: '{{ __("documents.folder") }}',
        file: '{{ __("documents.file") }}',
        moved_to: '{{ __("documents.moved_to") }}',
        language_not_supported: '{{ __("documents.language_not_supported") }}',
        executing_code: '{{ __("documents.processing") }}',
        program_output: '{{ __("documents.content") }}',
        run_code: '{{ __("documents.preview") }}',
        no_output: '{{ __("documents.no_items") }}',
        preview_not_available: '{{ __("documents.preview_not_supported") }}',
        download_file: '{{ __("documents.download") }}',
        error_loading_preview: '{{ __("documents.preview_error") }}',
        no_users_found: '{{ __("documents.no_users_found") }}',
        no_users_selected: '{{ __("documents.no_users_selected") }}',
        loading: '{{ __("documents.loading") }}',
        select_items_first: '{{ __("documents.select_items_error") }}',
        select_users_first: '{{ __("documents.select_users_error") }}',
        context_open_folder: '{{ app()->getLocale() == 'ar' ? 'فتح المجلد' : 'Open Folder' }}',
        context_preview_file: '{{ app()->getLocale() == 'ar' ? 'معاينة الملف' : 'Preview File' }}',
        context_edit_file: '{{ __("documents.edit") }}',
        context_download_file: '{{ __("documents.download") }}',
        context_download_folder: '{{ __("documents.download_folder") }}',
        context_manage_access: '{{ __("documents.manage_access") }}',
        context_delete: '{{ __("documents.delete") }}',
        context_create_folder: '{{ __("documents.create_folder") }}',
        context_create_file: '{{ __("documents.create_file") }}',
        context_upload_file: '{{ __("documents.upload_file") }}',
        context_reload_page: '{{ app()->getLocale() == 'ar' ? 'تحديث الصفحة' : 'Reload Page' }}'
    };

    // Local code execution endpoint for the file manager IDE

    // Sort dropdown toggle
    function toggleSortDropdown(event) {
        // Only stop propagation, don't prevent default
        event.stopPropagation();
        const menu = document.getElementById('sort-dropdown-menu');
        menu?.classList.toggle('hidden');
    }

    // Close sort dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const container = document.getElementById('sort-dropdown-container');
        const menu = document.getElementById('sort-dropdown-menu');
        if (container && !container.contains(event.target)) {
            menu?.classList.add('hidden');
        }
    });
</script>
<script src="{{ asset('js/file-manager.js') }}"></script>
@endpush

@endsection



