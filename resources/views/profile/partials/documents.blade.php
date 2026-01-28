{{-- Documents Tab Content --}}
<div class="glass-card p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-lg text-gray-800">{{ __('profile.documents_title') }}</h3>
        <button class="bg-[#00838f] hover:bg-[#006064] text-white font-bold py-2 px-4 rounded-lg shadow-md transition text-sm">
            <i class="fa-solid fa-upload {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
            {{ __('profile.upload_document') }}
        </button>
    </div>

    @if(isset($documents) && count($documents) > 0)
        <div class="space-y-3">
            @foreach($documents as $document)
                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <div class="w-12 h-12 rounded-lg bg-[#00838f]/10 flex items-center justify-center text-[#00838f]">
                        @if(in_array($document->type, ['pdf']))
                            <i class="fa-solid fa-file-pdf text-xl"></i>
                        @elseif(in_array($document->type, ['doc', 'docx']))
                            <i class="fa-solid fa-file-word text-xl"></i>
                        @elseif(in_array($document->type, ['xls', 'xlsx']))
                            <i class="fa-solid fa-file-excel text-xl"></i>
                        @elseif(in_array($document->type, ['jpg', 'jpeg', 'png', 'gif']))
                            <i class="fa-solid fa-file-image text-xl"></i>
                        @else
                            <i class="fa-solid fa-file text-xl"></i>
                        @endif
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">{{ $document->name }}</p>
                        <p class="text-xs text-gray-400 num-font">{{ $document->size }} • {{ $document->created_at->format('d/m/Y') }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="text-gray-400 hover:text-[#00838f] p-2" title="Download">
                            <i class="fa-solid fa-download"></i>
                        </button>
                        <button class="text-gray-400 hover:text-red-500 p-2" title="Delete">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                <i class="fa-solid fa-folder-open text-3xl text-gray-300"></i>
            </div>
            <p class="text-gray-400 mb-4">{{ __('profile.no_documents') }}</p>
            <button class="text-[#00838f] font-bold hover:underline">
                <i class="fa-solid fa-plus {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                {{ __('profile.upload_document') }}
            </button>
        </div>
    @endif
</div>
