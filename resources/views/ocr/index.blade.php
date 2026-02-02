@extends('layouts.dashboard')

@section('title', __('ocr.title'))
@section('page_title', __('ocr.title'))

@push('styles')
<style>
    .upload-zone {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        transition: all 0.3s ease;
        background: #f8fafc;
    }
    
    .upload-zone.dragover {
        border-color: #00838f;
        background: rgba(0, 131, 143, 0.05);
        transform: scale(1.02);
    }
    
    .upload-zone:hover {
        border-color: #00838f;
    }
    
    .file-preview {
        background: white;
        border-radius: 12px;
        padding: 16px;
        border: 1px solid #e5e7eb;
        transition: all 0.2s;
    }
    
    .file-preview:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .tab-btn {
        transition: all 0.3s ease;
        position: relative;
    }
    
    .tab-btn.active {
        background: #00838f;
        color: white;
    }
    
    .result-box {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        font-family: 'Courier New', monospace;
        white-space: pre-wrap;
        word-wrap: break-word;
        max-height: 600px;
        overflow-y: auto;
        min-height: 400px;
    }
    
    .spinner {
        border: 3px solid #f3f4f6;
        border-top: 3px solid #00838f;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    /* Toast Notification */
    .toast {
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: #10b981;
        color: white;
        padding: 16px 24px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 9999;
        animation: slideIn 0.3s ease;
    }
    
    .toast.hide {
        animation: slideOut 0.3s ease;
    }
    
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
    
    /* History Sidebar Mobile */
    @media (max-width: 1024px) {
        #history-sidebar {
            position: fixed;
            top: 0;
            {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}: 0;
            height: 100vh;
            width: 90%;
            max-width: 400px;
            z-index: 9999;
            transform: translateX({{ app()->getLocale() == 'ar' ? '-' : '' }}100%);
            transition: transform 0.3s ease;
            border-radius: 0;
        }
        
        #history-sidebar.show {
            transform: translateX(0);
        }
        
        #history-overlay {
            display: block;
        }
    }
    
    /* Delete Modal Animation */
    #delete-modal {
        animation: fadeIn 0.2s ease;
    }
    
    #delete-modal > div {
        animation: slideUp 0.3s ease;
    }
    
    @keyframes slideUp {
        from {
            transform: translateY(50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Header Card --}}
    <div class="bg-gradient-to-r from-teal-50 via-blue-50 to-purple-50 rounded-3xl p-8 mb-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-[#00838f] mb-2">{{ __('ocr.title') }}</h1>
                <p class="text-gray-600">{{ __('ocr.subtitle') }}</p>
            </div>
            <button onclick="toggleHistory()" class="px-6 py-3 bg-white text-[#00838f] rounded-xl font-semibold hover:bg-gray-50 transition shadow-md flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>{{ __('ocr.history') }}</span>
            </button>
        </div>
    </div>

    {{-- Three Column Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Left Column: Upload Card --}}
        <div class="bg-white rounded-3xl shadow-lg p-8 lg:col-span-2">
            {{-- Tabs --}}
            <div class="flex gap-4 mb-6">
                <button onclick="switchTab('pdf')" id="tab-pdf" class="tab-btn active flex-1 px-6 py-3 rounded-xl font-semibold text-sm">
                    <i class="fa-solid fa-file-pdf {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('ocr.upload_pdf') }}
                </button>
                <button onclick="switchTab('image')" id="tab-image" class="tab-btn flex-1 px-6 py-3 rounded-xl font-semibold text-sm bg-gray-100 text-gray-700">
                    <i class="fa-solid fa-image {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('ocr.ocr_image') }}
                </button>
            </div>

            {{-- Upload Instructions --}}
            <div class="mb-6">
                <h3 class="font-bold text-gray-800 mb-2">{{ __('ocr.media_upload') }}</h3>
                <p class="text-sm text-gray-500">{{ __('ocr.upload_description') }}</p>
            </div>

            {{-- Upload Zone --}}
            <div id="upload-zone" class="upload-zone p-12 text-center cursor-pointer mb-4">
                <input type="file" id="file-input" class="hidden" accept=".pdf,.jpg,.jpeg,.png,.gif,.bmp,.tiff" multiple>
                
                <div class="flex flex-col items-center">
                    <div class="w-20 h-20 bg-[#00838f] bg-opacity-10 rounded-full flex items-center justify-center mb-4">
                        <i class="fa-solid fa-cloud-arrow-up text-4xl text-[#00838f]"></i>
                    </div>
                    <p class="text-gray-700 font-semibold mb-2">{{ __('ocr.drag_files') }}</p>
                    <p class="text-gray-400 text-sm mb-4">{{ __('ocr.or') }}</p>
                    <button type="button" id="browse-btn" class="px-6 py-2 border-2 border-[#00838f] text-[#00838f] rounded-lg hover:bg-[#00838f] hover:text-white transition font-semibold">
                        {{ __('ocr.browse') }}
                    </button>
                </div>
            </div>

            <p class="text-xs text-gray-400 mb-6">{{ __('ocr.supported_formats') }}</p>

            {{-- Selected Files Preview --}}
            <div id="files-preview" class="hidden mb-6">
                <h4 class="font-semibold text-gray-700 mb-3">{{ __('ocr.selected_files') }}</h4>
                <div id="files-list" class="space-y-2"></div>
            </div>

            {{-- Upload Button --}}
            <button id="upload-btn" onclick="processFiles()" class="w-full bg-[#00838f] text-white py-3 rounded-xl font-bold hover:bg-[#006064] transition disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                <i class="fa-solid fa-upload {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                {{ __('ocr.upload_process') }}
            </button>

            <p class="text-xs text-gray-500 mt-4 text-center">
                {{ __('ocr.processing_note') }}
            </p>
        </div>

        {{-- Right Column: Results Card --}}
        <div class="bg-white rounded-3xl shadow-lg p-8">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-gray-800">
                    <i class="fa-solid fa-file-lines text-[#00838f] {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('ocr.extracted_text') }}
                </h3>
                <button onclick="copyToClipboard()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-semibold">
                    <i class="fa-solid fa-copy {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('ocr.copy') }}
                </button>
            </div>
            
            <div id="extracted-text" class="result-box text-gray-400 flex items-center justify-center">
                <div class="text-center">
                    <i class="fa-solid fa-file-lines text-6xl mb-4 opacity-20"></i>
                    <p>{{ __('ocr.no_text_yet') }}</p>
                </div>
            </div>
            
            <div class="mt-4 flex gap-3">
                <button onclick="downloadText()" id="download-btn" class="flex-1 px-4 py-3 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                    <i class="fa-solid fa-download {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('ocr.download_txt') }}
                </button>
                <button onclick="resetUpload()" id="reset-btn" class="flex-1 px-4 py-3 border-2 border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-semibold disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                    <i class="fa-solid fa-rotate-right {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('ocr.upload_new') }}
                </button>
            </div>
        </div>

        {{-- Right Column: History Sidebar --}}
        <div id="history-sidebar" class="bg-white rounded-3xl shadow-lg p-6 lg:block">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-800">
                    <i class="fa-solid fa-clock-rotate-left text-[#00838f] {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('ocr.recent_extractions') }}
                </h3>
                <button onclick="toggleHistory()" class="lg:hidden text-gray-600 hover:text-gray-800">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>
            
            {{-- Auto-delete Notice --}}
            <div class="mb-4 p-3 bg-amber-50 border border-amber-200 rounded-lg">
                <div class="flex items-start gap-2">
                    <i class="fa-solid fa-info-circle text-amber-600 mt-0.5"></i>
                    <p class="text-xs text-amber-800">
                        {{ __('ocr.auto_delete_notice') }}
                    </p>
                </div>
            </div>
            
            <div id="history-list" class="space-y-3 max-h-[calc(100vh-400px)] overflow-y-auto">
                @forelse($history as $item)
                    <div class="history-item p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition cursor-pointer border border-gray-200" data-id="{{ $item->id }}">
                        <div class="flex items-start justify-between mb-2">
                            <div class="flex-1">
                                <p class="font-semibold text-sm text-gray-800 truncate">{{ $item->file_name }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    <i class="fa-solid fa-calendar {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                                    {{ $item->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <button onclick="deleteHistory({{ $item->id }}, event)" class="text-red-500 hover:text-red-700 text-sm">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                        <div class="flex items-center gap-2 text-xs text-gray-600">
                            <span class="px-2 py-1 bg-[#00838f] bg-opacity-10 text-[#00838f] rounded-full">
                                {{ $item->file_type === 'pdf' ? 'PDF' : __('ocr.ocr_image') }}
                            </span>
                            @if($item->file_size)
                                <span>{{ number_format($item->file_size) }} KB</span>
                            @endif
                        </div>
                        <button onclick="loadHistory({{ $item->id }})" class="w-full mt-3 px-3 py-2 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition text-xs font-semibold">
                            <i class="fa-solid fa-arrow-rotate-left {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                            {{ __('ocr.load_history') }}
                        </button>
                    </div>
                @empty
                    <div class="text-center py-12 text-gray-400">
                        <i class="fa-solid fa-clock-rotate-left text-5xl mb-3 opacity-20"></i>
                        <p class="text-sm">{{ __('ocr.no_history') }}</p>
                    </div>
                @endforelse
            </div>
            
            {{-- Pagination --}}
            @if($history->hasPages())
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <div class="flex items-center justify-between text-sm">
                        <button 
                            onclick="loadPage({{ $history->currentPage() - 1 }})" 
                            class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition disabled:opacity-50 disabled:cursor-not-allowed"
                            {{ $history->onFirstPage() ? 'disabled' : '' }}>
                            <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}"></i>
                        </button>
                        
                        <span class="text-gray-600">
                            {{ __('ocr.page') }} {{ $history->currentPage() }} {{ __('ocr.of') }} {{ $history->lastPage() }}
                        </span>
                        
                        <button 
                            onclick="loadPage({{ $history->currentPage() + 1 }})" 
                            class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition disabled:opacity-50 disabled:cursor-not-allowed"
                            {{ !$history->hasMorePages() ? 'disabled' : '' }}>
                            <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}"></i>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Loading Overlay --}}
    <div id="loading-overlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 text-center max-w-sm">
            <div class="spinner mx-auto mb-4"></div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('ocr.processing') }}</h3>
            <p class="text-gray-600">{{ __('ocr.extracting_text') }}</p>
        </div>
    </div>
    
    {{-- History Overlay (Mobile) --}}
    <div id="history-overlay" class="hidden lg:hidden fixed inset-0 bg-black bg-opacity-50 z-[9998]" onclick="toggleHistory()"></div>
    
    {{-- Delete Confirmation Modal --}}
    <div id="delete-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-[10000] flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl transform transition-all" onclick="event.stopPropagation()">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-trash text-3xl text-red-500"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('ocr.confirm_delete') }}</h3>
                <p class="text-gray-600">{{ __('ocr.confirm_delete_message') }}</p>
            </div>
            
            <div class="flex gap-3">
                <button onclick="closeDeleteModal()" class="flex-1 px-4 py-3 border-2 border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-semibold">
                    <i class="fa-solid fa-times {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('ocr.cancel') }}
                </button>
                <button onclick="confirmDelete()" class="flex-1 px-4 py-3 bg-red-500 text-white rounded-xl hover:bg-red-600 transition font-semibold">
                    <i class="fa-solid fa-trash {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('ocr.delete') }}
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let selectedFiles = [];
let currentTab = 'pdf';
let extractedTextContent = '';

// Toast Notification Function
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.innerHTML = `
        <i class="fa-solid ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} text-xl"></i>
        <span class="font-semibold">${message}</span>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Tab Switching
function switchTab(tab) {
    currentTab = tab;
    const pdfTab = document.getElementById('tab-pdf');
    const imageTab = document.getElementById('tab-image');
    
    if (tab === 'pdf') {
        pdfTab.classList.add('active', 'bg-[#00838f]', 'text-white');
        pdfTab.classList.remove('bg-gray-100', 'text-gray-700');
        imageTab.classList.remove('active', 'bg-[#00838f]', 'text-white');
        imageTab.classList.add('bg-gray-100', 'text-gray-700');
        document.getElementById('file-input').accept = '.pdf';
    } else {
        imageTab.classList.add('active', 'bg-[#00838f]', 'text-white');
        imageTab.classList.remove('bg-gray-100', 'text-gray-700');
        pdfTab.classList.remove('active', 'bg-[#00838f]', 'text-white');
        pdfTab.classList.add('bg-gray-100', 'text-gray-700');
        document.getElementById('file-input').accept = '.jpg,.jpeg,.png,.gif,.bmp,.tiff';
    }
    
    // Reset files
    selectedFiles = [];
    updateFilesPreview();
}

// Drag and Drop
const uploadZone = document.getElementById('upload-zone');
const fileInput = document.getElementById('file-input');
const browseBtn = document.getElementById('browse-btn');

// Only the browse button should open file picker
browseBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    fileInput.click();
});

// Upload zone click - only if not clicking on button
uploadZone.addEventListener('click', (e) => {
    // Don't open file picker if clicking on the button
    if (e.target.closest('#browse-btn')) {
        return;
    }
    fileInput.click();
});

uploadZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadZone.classList.add('dragover');
});

uploadZone.addEventListener('dragleave', () => {
    uploadZone.classList.remove('dragover');
});

uploadZone.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadZone.classList.remove('dragover');
    handleFiles(e.dataTransfer.files);
});

fileInput.addEventListener('change', (e) => {
    handleFiles(e.target.files);
});

function handleFiles(files) {
    selectedFiles = Array.from(files).slice(0, 5); // Max 5 files
    updateFilesPreview();
}

function updateFilesPreview() {
    const preview = document.getElementById('files-preview');
    const filesList = document.getElementById('files-list');
    const uploadBtn = document.getElementById('upload-btn');
    
    if (selectedFiles.length > 0) {
        preview.classList.remove('hidden');
        filesList.innerHTML = '';
        
        selectedFiles.forEach((file, index) => {
            const fileDiv = document.createElement('div');
            fileDiv.className = 'file-preview flex items-center justify-between';
            fileDiv.innerHTML = `
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-[#00838f] bg-opacity-10 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-file text-[#00838f]"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-sm text-gray-800">${file.name}</p>
                        <p class="text-xs text-gray-500">${(file.size / 1024).toFixed(2)} KB</p>
                    </div>
                </div>
                <button onclick="removeFile(${index})" class="text-red-500 hover:text-red-700">
                    <i class="fa-solid fa-times"></i>
                </button>
            `;
            filesList.appendChild(fileDiv);
        });
        
        uploadBtn.disabled = false;
    } else {
        preview.classList.add('hidden');
        uploadBtn.disabled = true;
    }
}

function removeFile(index) {
    selectedFiles.splice(index, 1);
    updateFilesPreview();
}

async function processFiles() {
    if (selectedFiles.length === 0) return;
    
    const loadingOverlay = document.getElementById('loading-overlay');
    loadingOverlay.classList.remove('hidden');
    
    try {
        const formData = new FormData();
        selectedFiles.forEach(file => {
            formData.append('file', file);
        });
        
        const apiUrl = currentTab === 'pdf' 
            ? 'https://sharshar1-ocr.hf.space/ocr-pdf'
            : 'https://sharshar1-ocr.hf.space/ocr';
        
        const response = await fetch(apiUrl, {
            method: 'POST',
            body: formData
        });
        
        if (!response.ok) {
            throw new Error('OCR processing failed');
        }
        
        const result = await response.json();
        displayResults(result);
        
    } catch (error) {
        console.error('Error:', error);
        showToast('{{ __("ocr.error_processing") }}', 'error');
    } finally {
        loadingOverlay.classList.add('hidden');
    }
}

function displayResults(result) {
    const extractedText = document.getElementById('extracted-text');
    const downloadBtn = document.getElementById('download-btn');
    const resetBtn = document.getElementById('reset-btn');
    
    // Extract text from result (adjust based on API response structure)
    extractedTextContent = result.text || result.extracted_text || JSON.stringify(result, null, 2);
    
    extractedText.textContent = extractedTextContent;
    extractedText.classList.remove('text-gray-400', 'flex', 'items-center', 'justify-center');
    extractedText.classList.add('text-gray-800');
    
    // Enable buttons
    downloadBtn.disabled = false;
    resetBtn.disabled = false;
    
    // Save to history
    if (selectedFiles.length > 0) {
        const file = selectedFiles[0];
        saveToHistory(
            file.name,
            currentTab,
            extractedTextContent,
            Math.round(file.size / 1024) // Convert to KB
        );
    }
    
    showToast('{{ __("ocr.text_extracted_success") }}', 'success');
}

function copyToClipboard() {
    if (!extractedTextContent) {
        showToast('{{ __("ocr.no_text_to_copy") }}', 'error');
        return;
    }
    
    navigator.clipboard.writeText(extractedTextContent).then(() => {
        showToast('{{ __("ocr.text_copied") }}', 'success');
    });
}

function downloadText() {
    if (!extractedTextContent) return;
    
    const blob = new Blob([extractedTextContent], { type: 'text/plain' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'extracted-text.txt';
    a.click();
    URL.revokeObjectURL(url);
    
    showToast('{{ __("ocr.download_started") }}', 'success');
}

function resetUpload() {
    selectedFiles = [];
    extractedTextContent = '';
    updateFilesPreview();
    
    const extractedText = document.getElementById('extracted-text');
    extractedText.innerHTML = `
        <div class="text-center">
            <i class="fa-solid fa-file-lines text-6xl mb-4 opacity-20"></i>
            <p>{{ __('ocr.no_text_yet') }}</p>
        </div>
    `;
    extractedText.classList.add('text-gray-400', 'flex', 'items-center', 'justify-center');
    extractedText.classList.remove('text-gray-800');
    
    document.getElementById('file-input').value = '';
    document.getElementById('download-btn').disabled = true;
    document.getElementById('reset-btn').disabled = true;
}

// History Functions
function toggleHistory() {
    const sidebar = document.getElementById('history-sidebar');
    const overlay = document.getElementById('history-overlay');
    
    // For mobile
    if (window.innerWidth < 1024) {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('hidden');
    } else {
        // For desktop
        sidebar.classList.toggle('hidden');
    }
}

async function loadHistory(id) {
    try {
        const response = await fetch(`/dashboard/ocr/history/${id}`);
        const data = await response.json();
        
        if (data.success) {
            const extractedText = document.getElementById('extracted-text');
            extractedTextContent = data.history.extracted_text;
            
            extractedText.textContent = extractedTextContent;
            extractedText.classList.remove('text-gray-400', 'flex', 'items-center', 'justify-center');
            extractedText.classList.add('text-gray-800');
            
            document.getElementById('download-btn').disabled = false;
            document.getElementById('reset-btn').disabled = false;
            
            showToast('{{ __("ocr.load_history") }}', 'success');
        }
    } catch (error) {
        console.error('Error loading history:', error);
        showToast('{{ __("ocr.error_processing") }}', 'error');
    }
}

async function deleteHistory(id, event) {
    event.stopPropagation();
    
    // Store the ID for later use
    window.deleteHistoryId = id;
    
    // Show modal
    document.getElementById('delete-modal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('delete-modal').classList.add('hidden');
    window.deleteHistoryId = null;
}

async function confirmDelete() {
    const id = window.deleteHistoryId;
    if (!id) return;
    
    try {
        const response = await fetch(`/dashboard/ocr/history/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            document.querySelector(`[data-id="${id}"]`).remove();
            showToast('{{ __("ocr.history_deleted") }}', 'success');
            
            // Check if history is empty
            const historyList = document.getElementById('history-list');
            if (historyList.children.length === 0) {
                historyList.innerHTML = `
                    <div class="text-center py-12 text-gray-400">
                        <i class="fa-solid fa-clock-rotate-left text-5xl mb-3 opacity-20"></i>
                        <p class="text-sm">{{ __('ocr.no_history') }}</p>
                    </div>
                `;
            }
        }
    } catch (error) {
        console.error('Error deleting history:', error);
        showToast('{{ __("ocr.error_processing") }}', 'error');
    } finally {
        closeDeleteModal();
    }
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modal = document.getElementById('delete-modal');
    if (event.target === modal) {
        closeDeleteModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeDeleteModal();
    }
});

async function saveToHistory(fileName, fileType, extractedText, fileSize) {
    try {
        const response = await fetch('/dashboard/ocr/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                file_name: fileName,
                file_type: fileType,
                extracted_text: extractedText,
                file_size: fileSize
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Reload first page to show new item
            loadPage(1);
        }
    } catch (error) {
        console.error('Error saving to history:', error);
    }
}

async function loadPage(page) {
    try {
        const response = await fetch(`/dashboard/ocr/history-paginate?page=${page}`);
        const data = await response.json();
        
        if (data.success) {
            const historyList = document.getElementById('history-list');
            historyList.innerHTML = '';
            
            if (data.history.length === 0) {
                historyList.innerHTML = `
                    <div class="text-center py-12 text-gray-400">
                        <i class="fa-solid fa-clock-rotate-left text-5xl mb-3 opacity-20"></i>
                        <p class="text-sm">{{ __('ocr.no_history') }}</p>
                    </div>
                `;
            } else {
                data.history.forEach(item => {
                    const historyItem = createHistoryItem(item);
                    historyList.appendChild(historyItem);
                });
            }
            
            // Update pagination buttons
            updatePaginationButtons(data.current_page, data.last_page);
        }
    } catch (error) {
        console.error('Error loading page:', error);
        showToast('{{ __("ocr.error_processing") }}', 'error');
    }
}

function createHistoryItem(item) {
    const div = document.createElement('div');
    div.className = 'history-item p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition cursor-pointer border border-gray-200';
    div.setAttribute('data-id', item.id);
    
    const createdAt = new Date(item.created_at);
    const now = new Date();
    const diffTime = Math.abs(now - createdAt);
    const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
    const diffHours = Math.floor(diffTime / (1000 * 60 * 60));
    const diffMinutes = Math.floor(diffTime / (1000 * 60));
    
    let timeAgo;
    if (diffDays > 0) {
        timeAgo = `${diffDays} {{ __('ocr.days_ago') }}`;
    } else if (diffHours > 0) {
        timeAgo = `${diffHours} {{ __('ocr.hours_ago') }}`;
    } else if (diffMinutes > 0) {
        timeAgo = `${diffMinutes} {{ __('ocr.minutes_ago') }}`;
    } else {
        timeAgo = '{{ __("ocr.just_now") }}';
    }
    
    div.innerHTML = `
        <div class="flex items-start justify-between mb-2">
            <div class="flex-1">
                <p class="font-semibold text-sm text-gray-800 truncate">${item.file_name}</p>
                <p class="text-xs text-gray-500 mt-1">
                    <i class="fa-solid fa-calendar {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                    ${timeAgo}
                </p>
            </div>
            <button onclick="deleteHistory(${item.id}, event)" class="text-red-500 hover:text-red-700 text-sm">
                <i class="fa-solid fa-trash"></i>
            </button>
        </div>
        <div class="flex items-center gap-2 text-xs text-gray-600">
            <span class="px-2 py-1 bg-[#00838f] bg-opacity-10 text-[#00838f] rounded-full">
                ${item.file_type === 'pdf' ? 'PDF' : '{{ __("ocr.ocr_image") }}'}
            </span>
            ${item.file_size ? `<span>${Math.round(item.file_size)} KB</span>` : ''}
        </div>
        <button onclick="loadHistory(${item.id})" class="w-full mt-3 px-3 py-2 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition text-xs font-semibold">
            <i class="fa-solid fa-arrow-rotate-left {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
            {{ __('ocr.load_history') }}
        </button>
    `;
    
    return div;
}

function updatePaginationButtons(currentPage, lastPage) {
    const paginationDiv = document.querySelector('.mt-4.pt-4.border-t');
    if (!paginationDiv) return;
    
    const prevBtn = paginationDiv.querySelector('button:first-child');
    const nextBtn = paginationDiv.querySelector('button:last-child');
    const pageText = paginationDiv.querySelector('span');
    
    if (prevBtn) {
        prevBtn.disabled = currentPage === 1;
        prevBtn.onclick = () => loadPage(currentPage - 1);
    }
    
    if (nextBtn) {
        nextBtn.disabled = currentPage === lastPage;
        nextBtn.onclick = () => loadPage(currentPage + 1);
    }
    
    if (pageText) {
        pageText.textContent = `{{ __('ocr.page') }} ${currentPage} {{ __('ocr.of') }} ${lastPage}`;
    }
}


</script>
@endpush
