<div class="p-6 md:p-8 max-w-7xl mx-auto w-full">
    
    {{-- Tabs --}}
    <div class="mb-6 bg-white rounded-2xl shadow-sm border border-gray-100 p-2 inline-flex gap-2">
        <button 
            wire:click="switchTab('images')"
            class="px-6 py-2.5 rounded-xl font-bold transition {{ $activeTab === 'images' ? 'bg-[#00838f] text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
            <i class="fa-solid fa-image {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
            {{ __('ocr.images') }}
        </button>
        <button 
            wire:click="switchTab('pdf')"
            class="px-6 py-2.5 rounded-xl font-bold transition {{ $activeTab === 'pdf' ? 'bg-[#00838f] text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
            <i class="fa-solid fa-file-pdf {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
            {{ __('ocr.pdf') }}
        </button>
    </div>
    
    {{-- Top Grid: Upload & Result (Side by Side) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        
        {{-- 1. Upload Area --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex flex-col">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-cloud-arrow-up text-[#00838f]"></i>
                    {{ $activeTab === 'pdf' ? __('ocr.pdf_upload') : __('ocr.media_upload') }}
                </h3>
                <span class="text-xs bg-gray-100 text-gray-500 px-2 py-1 rounded-md">
                    {{ $activeTab === 'pdf' ? 'PDF' : 'PNG, JPG, GIF' }}
                </span>
            </div>
            
            {{-- Drag & Drop Zone --}}
            <div 
                x-data="{ 
                    isDragging: false,
                    handleDrop(e) {
                        this.isDragging = false;
                        @this.upload('files', e.dataTransfer.files);
                    }
                }"
                @dragover.prevent="isDragging = true"
                @dragleave.prevent="isDragging = false"
                @drop.prevent="handleDrop($event)"
                :class="{ 'border-[#00838f] bg-teal-50/30 scale-[1.01]': isDragging }"
                class="upload-area rounded-2xl flex flex-col items-center justify-center text-center p-8 cursor-pointer relative group bg-gray-50/50 min-h-[400px] transition-all duration-300">
                
                <input 
                    type="file" 
                    wire:model="files" 
                    id="file-input" 
                    class="hidden" 
                    accept="{{ $activeTab === 'pdf' ? '.pdf' : '.jpg,.jpeg,.png,.gif,.bmp,.tiff' }}" 
                    multiple>
                
                <div class="w-20 h-20 bg-white rounded-full shadow-md flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                    <i class="fa-solid fa-{{ $activeTab === 'pdf' ? 'file-pdf' : 'file-image' }} text-3xl text-[#00838f]"></i>
                </div>
                
                <h4 class="text-lg font-bold text-gray-700 mb-2">
                    {{ $activeTab === 'pdf' ? __('ocr.drag_pdf') : __('ocr.drag_files') }}
                </h4>
                <p class="text-sm text-gray-400 mb-6">{{ __('ocr.or') }}</p>
                
                <button 
                    type="button" 
                    onclick="document.getElementById('file-input').click()"
                    class="bg-[#00838f] text-white px-8 py-2.5 rounded-full font-bold shadow-lg shadow-teal-500/20 hover:bg-[#006064] transition">
                    {{ __('ocr.browse') }}
                </button>
            </div>
            
            {{-- Selected Files Preview --}}
            @if(!empty($files))
            <div class="mt-4 pt-4 border-t border-gray-100" wire:loading.remove wire:target="files">
                <h4 class="font-semibold text-gray-700 mb-3 text-sm">{{ __('ocr.selected_files') }}</h4>
                <div class="space-y-2 max-h-32 overflow-y-auto custom-scrollbar">
                    @foreach($files as $index => $file)
                    <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-file text-[#00838f] text-sm"></i>
                            <div>
                                <p class="font-semibold text-xs text-gray-800 truncate max-w-[200px]">{{ $file->getClientOriginalName() }}</p>
                                <p class="text-[10px] text-gray-500">{{ number_format($file->getSize() / 1024, 2) }} KB</p>
                            </div>
                        </div>
                        <button wire:click="$set('files.{{ $index }}', null)" class="text-red-500 hover:text-red-700 text-sm">
                            <i class="fa-solid fa-times"></i>
                        </button>
                    </div>
                    @endforeach
                </div>
                <button 
                    wire:click="processFiles" 
                    wire:loading.attr="disabled"
                    class="w-full mt-3 bg-[#00838f] text-white py-2.5 rounded-xl font-bold hover:bg-[#006064] transition disabled:opacity-50">
                    <i class="fa-solid fa-upload {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('ocr.upload_process') }}
                </button>
            </div>
            @endif

            {{-- Loading State --}}
            <div wire:loading wire:target="files" class="mt-4 pt-4 border-t border-gray-100">
                <div class="flex items-center justify-center gap-3 text-[#00838f]">
                    <div class="spinner"></div>
                    <span class="text-sm font-semibold">{{ __('ocr.uploading') }}...</span>
                </div>
            </div>
        </div>
        
        {{-- 2. Result Area --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex flex-col relative overflow-hidden">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-align-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-[#00838f]"></i>
                    {{ __('ocr.extracted_text') }}
                </h3>
                <div class="flex gap-2">
                    <button 
                        x-data
                        @click="
                            navigator.clipboard.writeText(@js($extractedText)).then(() => {
                                $dispatch('show-toast', { message: '{{ __('ocr.text_copied') }}', type: 'success' });
                            })
                        "
                        class="text-gray-400 hover:text-[#00838f] p-2 transition" 
                        title="{{ __('ocr.copy') }}"
                        @if(empty($extractedText)) disabled @endif>
                        <i class="fa-regular fa-copy"></i>
                    </button>
                    <button 
                        wire:click="downloadText"
                        class="text-gray-400 hover:text-[#00838f] p-2 transition disabled:opacity-30" 
                        title="{{ __('ocr.download_txt') }}"
                        @if(empty($extractedText)) disabled @endif>
                        <i class="fa-solid fa-download"></i>
                    </button>
                </div>
            </div>
            
            {{-- Loading State --}}
            @if($isProcessing)
            <div class="flex flex-col items-center justify-center text-center py-20">
                <div class="spinner mx-auto mb-4"></div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('ocr.processing') }}</h3>
                <p class="text-gray-600">{{ __('ocr.extracting_text') }}</p>
            </div>
            @endif
            
            {{-- Loading State (wire:loading fallback) --}}
            <div wire:loading wire:target="processFiles" class="flex flex-col items-center justify-center text-center py-20">
                <div class="spinner mx-auto mb-4"></div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('ocr.processing') }}</h3>
                <p class="text-gray-600">{{ __('ocr.extracting_text') }}</p>
            </div>
            
            {{-- Placeholder State (Empty) --}}
            @if(!$showResults && !$isProcessing)
            <div wire:loading.remove wire:target="processFiles" class="flex flex-col items-center justify-center text-center opacity-60 py-20">
                <i class="fa-regular fa-file-lines text-6xl text-gray-200 mb-4"></i>
                <p class="text-gray-400 font-medium">{{ __('ocr.no_text_yet') }}</p>
            </div>
            @endif
            
            @if($showResults && !$isProcessing)
            {{-- Result Textarea (Active) --}}
            <textarea 
                wire:model="extractedText"
                class="w-full bg-gray-50 border border-gray-200 rounded-xl p-4 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#00838f] resize-none leading-relaxed custom-scrollbar min-h-[300px]" 
                placeholder="{{ __('ocr.no_text_yet') }}"></textarea>
            
            {{-- Bottom Actions --}}
            <div class="mt-4 flex gap-3">
                <button 
                    wire:click="resetUpload"
                    class="flex-1 bg-white border border-gray-200 text-gray-700 py-2.5 rounded-xl font-bold hover:bg-gray-50 transition text-sm">
                    <i class="fa-solid fa-rotate-right {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('ocr.upload_new') }}
                </button>
                <button 
                    wire:click="saveToHistory"
                    class="flex-1 bg-[#00838f] text-white py-2.5 rounded-xl font-bold shadow-md hover:bg-[#006064] transition text-sm">
                    <i class="fa-solid fa-save {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('ocr.save_history') }}
                </button>
            </div>
            @endif
        </div>
    </div>
    
    {{-- 3. History Section (Full Width Bottom) --}}
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/30">
            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-[#00838f]"></i>
                {{ __('ocr.recent_extractions') }}
            </h3>
            <div class="flex items-center gap-2 text-xs bg-yellow-50 text-yellow-700 px-3 py-1.5 rounded-full border border-yellow-100">
                <i class="fa-solid fa-circle-info"></i>
                <span>{{ __('ocr.auto_delete_notice') }}</span>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold">
                    <tr>
                        <th class="px-6 py-4 rounded-t{{ app()->getLocale() == 'ar' ? 'r' : 'l' }}-2xl">{{ __('ocr.file_name') }}</th>
                        <th class="px-6 py-4">{{ __('ocr.date') }}</th>
                        <th class="px-6 py-4">{{ __('ocr.type') }}</th>
                        <th class="px-6 py-4 text-center rounded-t{{ app()->getLocale() == 'ar' ? 'l' : 'r' }}-2xl">{{ __('ocr.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($history as $item)
                        <tr class="hover:bg-[#f8fafc] transition group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-{{ $item->file_type === 'pdf' ? 'red' : 'blue' }}-50 flex items-center justify-center text-{{ $item->file_type === 'pdf' ? 'red' : 'blue' }}-500 text-lg">
                                        <i class="fa-solid fa-{{ $item->file_type === 'pdf' ? 'file-pdf' : 'image' }}"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-sm text-gray-800">{{ $item->file_name }}</p>
                                        @if($item->file_size)
                                            <p class="text-[10px] text-gray-400 num-font">{{ number_format($item->file_size) }} KB</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-gray-600">{{ $item->created_at->diffForHumans() }}</p>
                                <p class="text-[10px] text-gray-400 num-font">{{ $item->created_at->format('d M, h:i A') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-green-50 text-green-600 border border-green-100">
                                    <i class="fa-solid fa-check"></i>
                                    {{ __('ocr.completed') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button 
                                    wire:click="loadHistory({{ $item->id }})"
                                    class="text-[#00838f] bg-teal-50 hover:bg-[#00838f] hover:text-white w-8 h-8 rounded-full transition shadow-sm mx-1" 
                                    title="{{ __('ocr.load_history') }}">
                                    <i class="fa-solid fa-arrow-rotate-left text-xs"></i>
                                </button>
                                <button 
                                    wire:click="confirmDelete({{ $item->id }})"
                                    class="text-gray-400 hover:text-red-500 hover:bg-red-50 w-8 h-8 rounded-full transition mx-1" 
                                    title="{{ __('ocr.delete') }}">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <i class="fa-solid fa-clock-rotate-left text-5xl text-gray-200 mb-3 opacity-20"></i>
                                <p class="text-sm text-gray-400">{{ __('ocr.no_history') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination --}}
        @if($history->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $history->links() }}
            </div>
        @endif
    </div>
    
    {{-- Delete Confirmation Modal --}}
    @if($deleteModalId)
    <div class="fixed inset-0 bg-black bg-opacity-50 z-[10000] flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl transform transition-all">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-trash text-3xl text-red-500"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('ocr.confirm_delete') }}</h3>
                <p class="text-gray-600">{{ __('ocr.confirm_delete_message') }}</p>
            </div>
            
            <div class="flex gap-3">
                <button 
                    wire:click="cancelDelete"
                    class="flex-1 px-4 py-3 border-2 border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-semibold">
                    <i class="fa-solid fa-times {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('ocr.cancel') }}
                </button>
                <button 
                    wire:click="deleteHistory"
                    class="flex-1 px-4 py-3 bg-red-500 text-white rounded-xl hover:bg-red-600 transition font-semibold">
                    <i class="fa-solid fa-trash {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('ocr.delete') }}
                </button>
            </div>
        </div>
    </div>
    @endif
</div>

@push('styles')
<style>
    .upload-area {
        border: 2px dashed #cbd5e1;
        transition: all 0.3s ease;
    }
    
    .upload-area:hover {
        border-color: #00838f;
        background: rgba(0, 131, 143, 0.02);
    }
    
    .custom-scrollbar::-webkit-scrollbar {
        width: 8px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #00838f;
        border-radius: 10px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #006064;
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
    
    .num-font {
        font-family: 'Inter', sans-serif;
    }
</style>
@endpush

@script
<script>
    // Listen for Livewire dispatched events
    Livewire.on('showToast', (event) => {
        showToastMessage(event.message, event.type);
    });
    
    // Listen for Alpine dispatched events
    window.addEventListener('show-toast', (event) => {
        showToastMessage(event.detail.message, event.detail.type);
    });
    
    function showToastMessage(message, type) {
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-6 {{ app()->getLocale() == "ar" ? "left" : "right" }}-6 z-[9999] bg-' + (type === 'success' ? 'green' : 'red') + '-500 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3';
        toast.innerHTML = `
            <i class="fa-solid fa-${type === 'success' ? 'check' : 'exclamation'}-circle text-xl"></i>
            <span class="font-semibold">${message}</span>
        `;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX({{ app()->getLocale() == "ar" ? "-" : "" }}400px)';
            toast.style.transition = 'all 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
</script>
@endscript
