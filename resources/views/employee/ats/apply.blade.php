@extends('layouts.dashboard')

@section('title', 'التقديم على وظيفة')
@section('page_title', 'التقديم على وظيفة')

@push('styles')
<style>
    .job-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        border: 2px solid #f1f5f9;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .job-card:hover {
        border-color: #00838f;
        box-shadow: 0 4px 12px rgba(0,131,143,0.1);
    }
    .job-card.selected {
        border-color: #00838f;
        background: #f0fdfa;
    }
    .upload-area {
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 40px;
        text-center;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .upload-area:hover {
        border-color: #00838f;
        background: #f0fdfa;
    }
    .upload-area.dragover {
        border-color: #00838f;
        background: #f0fdfa;
    }
</style>
@endpush

@section('content')
<div class="w-full max-w-4xl mx-auto px-4 py-6">
    
    <!-- معلومات -->
    <div class="bg-gradient-to-r from-teal-50 to-blue-50 rounded-2xl p-6 mb-8">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-full bg-teal-600 text-white flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-robot text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">
                    تحليل تلقائي بالذكاء الاصطناعي
                </h3>
                <p class="text-gray-600 text-sm">
                    سيتم تحليل سيرتك الذاتية تلقائياً باستخدام نظام n8n المتقدم وتقييمها بناءً على متطلبات الوظيفة.
                    ستحصل على نتيجة فورية مع توصيات مفصلة.
                </p>
            </div>
        </div>
    </div>

    <!-- النموذج -->
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <form id="applicationForm" enctype="multipart/form-data">
            @csrf
            
            <!-- اختيار الوظيفة -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-4">
                    <i class="fa-solid fa-briefcase text-teal-600 ml-2"></i>
                    اختر الوظيفة
                    <span class="text-red-500">*</span>
                </label>
                
                @if($jobs->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($jobs as $job)
                    <div class="job-card" onclick="selectJob({{ $job->id }}, this)">
                        <input type="radio" name="job_id" value="{{ $job->id }}" class="hidden" required>
                        <h4 class="font-bold text-gray-800 mb-2">{{ $job->title }}</h4>
                        <p class="text-sm text-gray-600 line-clamp-2">{{ $job->description }}</p>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8 bg-gray-50 rounded-lg">
                    <i class="fa-solid fa-briefcase text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500">لا توجد وظائف متاحة حالياً</p>
                </div>
                @endif
            </div>

            <!-- الاسم الكامل -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fa-solid fa-user text-teal-600 ml-2"></i>
                    الاسم الكامل
                    <span class="text-red-500">*</span>
                </label>
                <input type="text" name="full_name" required value="{{ auth()->user()->name }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
            </div>

            <!-- رقم الهاتف -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fa-solid fa-phone text-teal-600 ml-2"></i>
                    رقم الهاتف
                    <span class="text-red-500">*</span>
                </label>
                <input type="tel" name="phone" required value="{{ auth()->user()->phone }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
            </div>

            <!-- السيرة الذاتية -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fa-solid fa-file-pdf text-teal-600 ml-2"></i>
                    السيرة الذاتية (CV)
                    <span class="text-red-500">*</span>
                </label>
                <div class="upload-area" id="uploadArea">
                    <input type="file" name="resume" id="resumeInput" accept=".pdf,.doc,.docx" required class="hidden">
                    <div id="uploadPlaceholder">
                        <i class="fa-solid fa-cloud-arrow-up text-5xl text-gray-300 mb-4"></i>
                        <p class="text-gray-600 font-bold mb-2">اضغط لرفع السيرة الذاتية</p>
                        <p class="text-sm text-gray-400">أو اسحب الملف هنا</p>
                        <p class="text-xs text-gray-400 mt-2">PDF, DOC, DOCX (حد أقصى 5MB)</p>
                    </div>
                    <div id="fileInfo" class="hidden">
                        <i class="fa-solid fa-file-pdf text-5xl text-teal-600 mb-4"></i>
                        <p class="text-gray-700 font-bold" id="fileName"></p>
                        <p class="text-sm text-gray-500" id="fileSize"></p>
                        <button type="button" onclick="removeFile()" class="mt-3 text-red-500 hover:text-red-700">
                            <i class="fa-solid fa-trash ml-1"></i>
                            حذف الملف
                        </button>
                    </div>
                </div>
            </div>

            <!-- زر الإرسال -->
            <button type="submit" id="submitBtn"
                    class="w-full bg-gradient-to-r from-teal-600 to-teal-700 text-white px-6 py-4 rounded-lg font-bold text-lg hover:opacity-90 transition">
                <i class="fa-solid fa-paper-plane ml-2"></i>
                إرسال الطلب
            </button>

        </form>
    </div>

    <!-- طلباتي السابقة -->
    <div class="mt-8 text-center">
        <a href="{{ route('employee.ats.my-applications') }}" class="text-teal-600 hover:text-teal-700 font-bold">
            <i class="fa-solid fa-list ml-2"></i>
            عرض طلباتي السابقة
        </a>
    </div>

</div>

<!-- Loading Modal -->
<div id="loadingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 text-center max-w-md mx-4">
        <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-teal-600 mx-auto mb-4"></div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">جاري إرسال طلبك...</h3>
        <p class="text-gray-600">سيتم تحليل سيرتك الذاتية تلقائياً</p>
    </div>
</div>

@push('scripts')
<script>
// Job Selection
function selectJob(jobId, element) {
    document.querySelectorAll('.job-card').forEach(card => card.classList.remove('selected'));
    element.classList.add('selected');
    element.querySelector('input[type="radio"]').checked = true;
}

// Upload Area
const uploadArea = document.getElementById('uploadArea');
const resumeInput = document.getElementById('resumeInput');
const uploadPlaceholder = document.getElementById('uploadPlaceholder');
const fileInfo = document.getElementById('fileInfo');

uploadArea.addEventListener('click', () => resumeInput.click());

uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.classList.add('dragover');
});

uploadArea.addEventListener('dragleave', () => {
    uploadArea.classList.remove('dragover');
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.classList.remove('dragover');
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        resumeInput.files = files;
        displayFileInfo(files[0]);
    }
});

resumeInput.addEventListener('change', (e) => {
    if (e.target.files.length > 0) {
        displayFileInfo(e.target.files[0]);
    }
});

function displayFileInfo(file) {
    uploadPlaceholder.classList.add('hidden');
    fileInfo.classList.remove('hidden');
    document.getElementById('fileName').textContent = file.name;
    document.getElementById('fileSize').textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
}

function removeFile() {
    resumeInput.value = '';
    uploadPlaceholder.classList.remove('hidden');
    fileInfo.classList.add('hidden');
}

// Form Submission
document.getElementById('applicationForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const submitBtn = document.getElementById('submitBtn');
    const loadingModal = document.getElementById('loadingModal');
    
    submitBtn.disabled = true;
    loadingModal.classList.remove('hidden');
    loadingModal.classList.add('flex');
    
    try {
        const response = await fetch('{{ route("employee.ats.submit") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            window.location.href = '{{ route("employee.ats.my-applications") }}';
        } else {
            alert(data.message || 'حدث خطأ في إرسال الطلب');
            submitBtn.disabled = false;
            loadingModal.classList.add('hidden');
            loadingModal.classList.remove('flex');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('حدث خطأ في إرسال الطلب');
        submitBtn.disabled = false;
        loadingModal.classList.add('hidden');
        loadingModal.classList.remove('flex');
    }
});
</script>
@endpush
@endsection
