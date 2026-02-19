<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>التقديم على وظيفة - {{ $company->name ?? 'HR Genie' }}</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap');
        
        * {
            font-family: 'Cairo', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #00838f 0%, #00acc1 100%);
        }
        
        .form-input {
            transition: all 0.3s ease;
        }
        
        .form-input:focus {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 131, 143, 0.2);
        }
        
        .upload-area {
            border: 2px dashed #cbd5e1;
            transition: all 0.3s ease;
        }
        
        .upload-area.dragover {
            border-color: #00838f;
            background: #f0fdfa;
        }
        
        .loading {
            display: none;
        }
        
        .loading.active {
            display: flex;
        }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Header -->
    <div class="gradient-bg text-white py-8">
        <div class="max-w-4xl mx-auto px-4">
            <div class="text-center">
                <h1 class="text-4xl font-bold mb-2">
                    <i class="fa-solid fa-briefcase ml-2"></i>
                    التقديم على وظيفة
                </h1>
                @if($company)
                <p class="text-xl opacity-90">{{ $company->name }}</p>
                @endif
                <p class="mt-4 text-sm opacity-80">
                    <i class="fa-solid fa-robot ml-1"></i>
                    سيتم تحليل سيرتك الذاتية تلقائياً باستخدام الذكاء الاصطناعي
                </p>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="max-w-4xl mx-auto px-4 py-12">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            
            <form id="applicationForm" enctype="multipart/form-data">
                @csrf
                
                <input type="hidden" name="company_id" value="{{ $company->id ?? 1 }}">
                
                <!-- الاسم -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fa-solid fa-user text-teal-600 ml-2"></i>
                        الاسم الكامل
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" required
                           class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                           placeholder="أدخل اسمك الكامل">
                </div>

                <!-- البريد الإلكتروني -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fa-solid fa-envelope text-teal-600 ml-2"></i>
                        البريد الإلكتروني
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" required
                           class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                           placeholder="example@email.com">
                </div>

                <!-- الهاتف -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fa-solid fa-phone text-teal-600 ml-2"></i>
                        رقم الهاتف
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" name="phone" required
                           class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                           placeholder="01234567890">
                </div>

                <!-- الوظيفة -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fa-solid fa-briefcase text-teal-600 ml-2"></i>
                        الوظيفة المتقدم لها
                        <span class="text-red-500">*</span>
                    </label>
                    <select name="position" required
                            class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                        <option value="">اختر الوظيفة</option>
                        @foreach($availablePositions as $position)
                        <option value="{{ $position }}">{{ $position }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- السيرة الذاتية -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fa-solid fa-file-pdf text-teal-600 ml-2"></i>
                        السيرة الذاتية (CV)
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="upload-area rounded-lg p-8 text-center cursor-pointer" id="uploadArea">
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

                <!-- رسالة التغطية -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fa-solid fa-message text-teal-600 ml-2"></i>
                        رسالة التغطية (اختياري)
                    </label>
                    <textarea name="cover_letter" rows="5"
                              class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                              placeholder="اكتب رسالة قصيرة عن نفسك ولماذا تريد العمل معنا..."></textarea>
                </div>

                <!-- زر الإرسال -->
                <div class="flex gap-4">
                    <button type="submit" id="submitBtn"
                            class="flex-1 gradient-bg text-white px-6 py-4 rounded-lg font-bold text-lg hover:opacity-90 transition">
                        <i class="fa-solid fa-paper-plane ml-2"></i>
                        إرسال الطلب
                    </button>
                </div>

                <!-- Loading -->
                <div class="loading fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50" id="loadingOverlay">
                    <div class="bg-white rounded-2xl p-8 text-center max-w-md mx-4">
                        <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-teal-600 mx-auto mb-4"></div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">جاري تحليل سيرتك الذاتية...</h3>
                        <p class="text-gray-600">يتم استخدام الذكاء الاصطناعي لتحليل مهاراتك وخبراتك</p>
                    </div>
                </div>

            </form>

        </div>
    </div>

    <script>
        // Upload Area
        const uploadArea = document.getElementById('uploadArea');
        const resumeInput = document.getElementById('resumeInput');
        const uploadPlaceholder = document.getElementById('uploadPlaceholder');
        const fileInfo = document.getElementById('fileInfo');
        const fileName = document.getElementById('fileName');
        const fileSize = document.getElementById('fileSize');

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
            fileName.textContent = file.name;
            fileSize.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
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
            const loadingOverlay = document.getElementById('loadingOverlay');
            
            submitBtn.disabled = true;
            loadingOverlay.classList.add('active');
            
            try {
                const response = await fetch('{{ route("public.apply.submit") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    window.location.href = '{{ route("public.apply.thanks") }}';
                } else {
                    alert(data.message || 'حدث خطأ في إرسال الطلب');
                    submitBtn.disabled = false;
                    loadingOverlay.classList.remove('active');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('حدث خطأ في إرسال الطلب. يرجى المحاولة مرة أخرى.');
                submitBtn.disabled = false;
                loadingOverlay.classList.remove('active');
            }
        });
    </script>

</body>
</html>
