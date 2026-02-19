

<?php $__env->startSection('content'); ?>

    <!-- Header -->
    <div class="gradient-bg text-white py-8">
        <div class="max-w-4xl mx-auto px-4">
            <div class="mb-4">
                <a href="<?php echo e(route('careers.job', $job->id)); ?>" class="text-white hover:underline inline-flex items-center">
                    <i class="fa-solid fa-arrow-right ml-2"></i>
                    العودة إلى تفاصيل الوظيفة
                </a>
            </div>
            <div class="text-center">
                <h1 class="text-4xl font-bold mb-2">
                    <i class="fa-solid fa-briefcase ml-2"></i>
                    التقديم على: <?php echo e($job->title); ?>

                </h1>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($company): ?>
                <p class="text-xl opacity-90"><?php echo e($company->name); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <p class="mt-4 text-sm opacity-80">
                    <i class="fa-solid fa-robot ml-1"></i>
                    سيتم تحليل سيرتك الذاتية تلقائياً باستخدام الذكاء الاصطناعي
                </p>
            </div>
        </div>
    </div>
    
    <!-- Progress Steps -->
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-8">
            <div class="flex-1 flex items-center">
                <div class="step-circle active" id="step-circle-1">
                    <i class="fa-solid fa-user"></i>
                </div>
                <div class="step-line" id="step-line-1"></div>
            </div>
            <div class="flex-1 flex items-center">
                <div class="step-circle" id="step-circle-2">
                    <i class="fa-solid fa-file-pdf"></i>
                </div>
                <div class="step-line" id="step-line-2"></div>
            </div>
            <div class="flex-1 flex items-center">
                <div class="step-circle" id="step-circle-3">
                    <i class="fa-solid fa-check"></i>
                </div>
            </div>
        </div>
        
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800" id="step-title">الخطوة 1: المعلومات الشخصية</h2>
            <p class="text-gray-600 mt-2" id="step-description">أدخل معلوماتك الأساسية</p>
        </div>
    </div>

    <!-- Form -->
    <div class="max-w-4xl mx-auto px-4 pb-12">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            
            <form id="applicationForm" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                
                <input type="hidden" name="company_id" value="<?php echo e($company->id ?? 1); ?>">
                <input type="hidden" name="position" value="<?php echo e($job->title); ?>">
                <input type="hidden" name="job_id" value="<?php echo e($job->id); ?>">
                
                <!-- Step 1: Personal Information -->
                <div class="form-step active" id="step-1">
                    <!-- الاسم -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">
                            <i class="fa-solid fa-user text-teal-600 ml-2"></i>
                            الاسم الكامل
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" required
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
                        <input type="email" name="email" id="email" required
                               class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                               placeholder="example@email.com">
                        <div id="existingApplicationAlert" class="hidden mt-3 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-info-circle text-blue-600 mt-1"></i>
                                <div class="flex-1">
                                    <p class="text-sm font-bold text-blue-800 mb-1">لقد قدمت على هذه الوظيفة مسبقاً</p>
                                    <p class="text-xs text-blue-700" id="existingApplicationMessage"></p>
                                    <button type="button" onclick="loadExistingData()" class="mt-2 text-xs font-bold text-blue-600 hover:text-blue-800 underline">
                                        تحميل بياناتي السابقة
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- الهاتف -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">
                            <i class="fa-solid fa-phone text-teal-600 ml-2"></i>
                            رقم الهاتف
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" name="phone" id="phone" required
                               class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                               placeholder="01234567890">
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="button" onclick="nextStep(2)" class="gradient-bg text-white px-8 py-3 rounded-lg font-bold hover:opacity-90 transition">
                            التالي
                            <i class="fa-solid fa-arrow-left mr-2"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Step 2: Resume & Cover Letter -->
                <div class="form-step" id="step-2">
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
                        <textarea name="cover_letter" id="cover_letter" rows="5"
                                  class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                                  placeholder="اكتب رسالة قصيرة عن نفسك ولماذا تريد العمل معنا..."></textarea>
                    </div>
                    
                    <div class="flex justify-between">
                        <button type="button" onclick="prevStep(1)" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-bold hover:bg-gray-300 transition">
                            <i class="fa-solid fa-arrow-right mr-2"></i>
                            السابق
                        </button>
                        <button type="button" onclick="nextStep(3)" class="gradient-bg text-white px-8 py-3 rounded-lg font-bold hover:opacity-90 transition">
                            التالي
                            <i class="fa-solid fa-arrow-left mr-2"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Step 3: Review & Submit -->
                <div class="form-step" id="step-3">
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-4">مراجعة البيانات</h3>
                        
                        <div class="space-y-3">
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-briefcase text-teal-600 mt-1"></i>
                                <div>
                                    <p class="text-sm text-gray-500">الوظيفة</p>
                                    <p class="font-bold text-gray-800"><?php echo e($job->title); ?></p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-user text-teal-600 mt-1"></i>
                                <div>
                                    <p class="text-sm text-gray-500">الاسم</p>
                                    <p class="font-bold text-gray-800" id="review-name">-</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-envelope text-teal-600 mt-1"></i>
                                <div>
                                    <p class="text-sm text-gray-500">البريد الإلكتروني</p>
                                    <p class="font-bold text-gray-800" id="review-email">-</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-phone text-teal-600 mt-1"></i>
                                <div>
                                    <p class="text-sm text-gray-500">رقم الهاتف</p>
                                    <p class="font-bold text-gray-800" id="review-phone">-</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-file-pdf text-teal-600 mt-1"></i>
                                <div>
                                    <p class="text-sm text-gray-500">السيرة الذاتية</p>
                                    <p class="font-bold text-gray-800" id="review-resume">-</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                        <p class="text-sm text-blue-800">
                            <i class="fa-solid fa-info-circle ml-2"></i>
                            بالضغط على "إرسال الطلب"، سيتم تحليل سيرتك الذاتية تلقائياً باستخدام الذكاء الاصطناعي وسيتم التواصل معك قريباً.
                        </p>
                        <p class="text-xs text-blue-700 mt-2">
                            <i class="fa-solid fa-edit ml-1"></i>
                            يمكنك تعديل طلبك في أي وقت قبل أن يتم مراجعته من قبل فريق الموارد البشرية.
                        </p>
                    </div>
                    
                    <div class="flex justify-between gap-4">
                        <button type="button" onclick="prevStep(2)" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-bold hover:bg-gray-300 transition">
                            <i class="fa-solid fa-arrow-right mr-2"></i>
                            السابق
                        </button>
                        
                        <div class="flex gap-3 flex-1">
                            <button type="submit" id="submitBtn"
                                    class="flex-1 gradient-bg text-white px-6 py-3 rounded-lg font-bold hover:opacity-90 transition">
                                <i class="fa-solid fa-paper-plane ml-2"></i>
                                إرسال الطلب
                            </button>
                            
                            <button type="button" onclick="uploadToN8n()" id="uploadN8nBtn"
                                    class="flex-1 bg-purple-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-purple-700 transition">
                                <i class="fa-solid fa-robot ml-2"></i>
                                رفع للتحليل (n8n)
                            </button>
                        </div>
                    </div>
                </div>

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
        let currentStep = 1;
        let existingApplicationData = null;
        
        // التحقق من التقديم السابق عند إدخال البريد
        document.getElementById('email').addEventListener('blur', async function() {
            const email = this.value;
            const position = document.querySelector('input[name="position"]').value;
            
            if (!email || !position) return;
            
            try {
                const response = await fetch('<?php echo e(route("public.apply.check")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ email, position })
                });
                
                const data = await response.json();
                
                if (data.exists) {
                    existingApplicationData = data.application;
                    const alert = document.getElementById('existingApplicationAlert');
                    const message = document.getElementById('existingApplicationMessage');
                    
                    if (data.can_edit) {
                        message.textContent = 'يمكنك تعديل طلبك السابق. اضغط على "تحميل بياناتي السابقة" لملء النموذج تلقائياً.';
                        alert.classList.remove('hidden');
                    } else {
                        message.textContent = `طلبك في مرحلة: ${getStatusText(data.status)}. لا يمكن التعديل في هذه المرحلة.`;
                        alert.classList.remove('hidden');
                        alert.classList.remove('bg-blue-50', 'border-blue-200');
                        alert.classList.add('bg-yellow-50', 'border-yellow-200');
                        alert.querySelector('i').classList.remove('text-blue-600');
                        alert.querySelector('i').classList.add('text-yellow-600');
                        alert.querySelector('p').classList.remove('text-blue-800');
                        alert.querySelector('p').classList.add('text-yellow-800');
                        alert.querySelector('button').classList.add('hidden');
                    }
                } else {
                    document.getElementById('existingApplicationAlert').classList.add('hidden');
                }
            } catch (error) {
                console.error('Error checking application:', error);
            }
        });
        
        // تحميل البيانات السابقة
        function loadExistingData() {
            if (!existingApplicationData) return;
            
            document.getElementById('name').value = existingApplicationData.name;
            document.getElementById('email').value = existingApplicationData.email;
            document.getElementById('phone').value = existingApplicationData.phone;
            document.getElementById('cover_letter').value = existingApplicationData.cover_letter || '';
            
            showToast('success', 'تم التحميل', 'تم تحميل بياناتك السابقة بنجاح. يمكنك تعديلها الآن.');
            
            // إخفاء التنبيه
            document.getElementById('existingApplicationAlert').classList.add('hidden');
        }
        
        // الحصول على نص الحالة بالعربي
        function getStatusText(status) {
            const statuses = {
                'new': 'جديد',
                'reviewing': 'قيد المراجعة',
                'shortlisted': 'القائمة المختصرة',
                'interview': 'مقابلة',
                'rejected': 'مرفوض',
                'hired': 'تم التوظيف'
            };
            return statuses[status] || status;
        }
        
        // Step Navigation
        function nextStep(step) {
            // Validate current step
            if (currentStep === 1) {
                const name = document.getElementById('name').value;
                const email = document.getElementById('email').value;
                const phone = document.getElementById('phone').value;
                
                if (!name || !email || !phone) {
                    showToast('warning', 'تنبيه', 'يرجى ملء جميع الحقول المطلوبة');
                    return;
                }
            }
            
            if (currentStep === 2) {
                const resume = document.getElementById('resumeInput').files[0];
                if (!resume) {
                    showToast('warning', 'تنبيه', 'يرجى رفع السيرة الذاتية');
                    return;
                }
            }
            
            // Update review data
            if (step === 3) {
                document.getElementById('review-name').textContent = document.getElementById('name').value;
                document.getElementById('review-email').textContent = document.getElementById('email').value;
                document.getElementById('review-phone').textContent = document.getElementById('phone').value;
                const resumeFile = document.getElementById('resumeInput').files[0];
                document.getElementById('review-resume').textContent = resumeFile ? resumeFile.name : '-';
            }
            
            // Hide current step
            document.getElementById('step-' + currentStep).classList.remove('active');
            document.getElementById('step-circle-' + currentStep).classList.remove('active');
            document.getElementById('step-circle-' + currentStep).classList.add('completed');
            
            // Show next step
            currentStep = step;
            document.getElementById('step-' + currentStep).classList.add('active');
            document.getElementById('step-circle-' + currentStep).classList.add('active');
            
            // Update step line
            if (currentStep > 1) {
                document.getElementById('step-line-' + (currentStep - 1)).classList.add('active');
            }
            
            // Update titles
            const titles = {
                1: { title: 'الخطوة 1: المعلومات الشخصية', desc: 'أدخل معلوماتك الأساسية' },
                2: { title: 'الخطوة 2: السيرة الذاتية', desc: 'ارفع سيرتك الذاتية ورسالة التغطية' },
                3: { title: 'الخطوة 3: المراجعة والإرسال', desc: 'راجع بياناتك قبل الإرسال' }
            };
            
            document.getElementById('step-title').textContent = titles[currentStep].title;
            document.getElementById('step-description').textContent = titles[currentStep].desc;
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        function prevStep(step) {
            // Remove completed from current
            document.getElementById('step-circle-' + currentStep).classList.remove('active');
            
            // Hide current step
            document.getElementById('step-' + currentStep).classList.remove('active');
            
            // Show previous step
            currentStep = step;
            document.getElementById('step-' + currentStep).classList.add('active');
            document.getElementById('step-circle-' + currentStep).classList.add('active');
            document.getElementById('step-circle-' + currentStep).classList.remove('completed');
            
            // Update step line
            if (currentStep < 3) {
                document.getElementById('step-line-' + currentStep).classList.remove('active');
            }
            
            // Update titles
            const titles = {
                1: { title: 'الخطوة 1: المعلومات الشخصية', desc: 'أدخل معلوماتك الأساسية' },
                2: { title: 'الخطوة 2: السيرة الذاتية', desc: 'ارفع سيرتك الذاتية ورسالة التغطية' },
                3: { title: 'الخطوة 3: المراجعة والإرسال', desc: 'راجع بياناتك قبل الإرسال' }
            };
            
            document.getElementById('step-title').textContent = titles[currentStep].title;
            document.getElementById('step-description').textContent = titles[currentStep].desc;
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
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

        // Upload to n8n
        async function uploadToN8n() {
            const form = document.getElementById('applicationForm');
            const formData = new FormData(form);
            
            if (!form.checkValidity()) {
                showToast('warning', 'تنبيه', 'يرجى ملء جميع الحقول المطلوبة');
                return;
            }
            
            const uploadN8nBtn = document.getElementById('uploadN8nBtn');
            const loadingOverlay = document.getElementById('loadingOverlay');
            
            uploadN8nBtn.disabled = true;
            uploadN8nBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin ml-2"></i> جاري الرفع...';
            loadingOverlay.classList.add('active');
            
            try {
                // رفع للـ n8n webhook
                const response = await fetch('<?php echo e(route("ats.webhook.apply")); ?>', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showModal('success', 'تم بنجاح!', 'تم رفع البيانات بنجاح للتحليل! سيتم التواصل معك قريباً.', [
                        {
                            text: 'حسناً',
                            class: 'w-full bg-gradient-to-r from-teal-600 to-teal-700 text-white',
                            action: 'window.location.href = "<?php echo e(route("public.apply.thanks")); ?>"'
                        }
                    ]);
                } else {
                    showToast('error', 'خطأ', data.message || 'حدث خطأ في رفع البيانات');
                    uploadN8nBtn.disabled = false;
                    uploadN8nBtn.innerHTML = '<i class="fa-solid fa-robot ml-2"></i> رفع للتحليل (n8n)';
                    loadingOverlay.classList.remove('active');
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('error', 'خطأ', 'حدث خطأ في رفع البيانات');
                uploadN8nBtn.disabled = false;
                uploadN8nBtn.innerHTML = '<i class="fa-solid fa-robot ml-2"></i> رفع للتحليل (n8n)';
                loadingOverlay.classList.remove('active');
            }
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
                const response = await fetch('<?php echo e(route("public.apply.submit")); ?>', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    if (data.updated) {
                        // تم التحديث
                        showModal('success', 'تم التحديث بنجاح!', 'تم تحديث طلبك بنجاح. سيتم التواصل معك قريباً.', [
                            {
                                text: 'عرض الوظائف الأخرى',
                                class: 'flex-1 bg-gray-200 text-gray-700',
                                action: 'window.location.href = "<?php echo e(route("careers.index")); ?>"'
                            },
                            {
                                text: 'حسناً',
                                class: 'flex-1 bg-gradient-to-r from-teal-600 to-teal-700 text-white',
                                action: 'closeModal()'
                            }
                        ]);
                        submitBtn.disabled = false;
                        loadingOverlay.classList.remove('active');
                    } else {
                        // تقديم جديد
                        showModal('success', 'تم التقديم بنجاح!', data.message, [
                            {
                                text: 'عرض الوظائف الأخرى',
                                class: 'flex-1 bg-gray-200 text-gray-700',
                                action: 'window.location.href = "<?php echo e(route("careers.index")); ?>"'
                            },
                            {
                                text: 'حسناً',
                                class: 'flex-1 bg-gradient-to-r from-teal-600 to-teal-700 text-white',
                                action: 'window.location.href = "<?php echo e(route("public.apply.thanks")); ?>"'
                            }
                        ]);
                    }
                } else {
                    if (data.already_applied) {
                        if (data.cannot_edit) {
                            // لا يمكن التعديل - الطلب في مرحلة متقدمة
                            showModal('info', 'لا يمكن التعديل', data.message, [
                                {
                                    text: 'تصفح الوظائف الأخرى',
                                    class: 'w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white',
                                    action: 'window.location.href = "<?php echo e(route("careers.index")); ?>"'
                                }
                            ]);
                        } else {
                            // تم التقديم مسبقاً
                            showModal('warning', 'تم التقديم مسبقاً', data.message, [
                                {
                                    text: 'تصفح الوظائف الأخرى',
                                    class: 'w-full bg-gradient-to-r from-yellow-600 to-yellow-700 text-white',
                                    action: 'window.location.href = "<?php echo e(route("careers.index")); ?>"'
                                }
                            ]);
                        }
                    } else {
                        showToast('error', 'خطأ', data.message || 'حدث خطأ في إرسال الطلب');
                    }
                    submitBtn.disabled = false;
                    loadingOverlay.classList.remove('active');
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('error', 'خطأ', 'حدث خطأ في إرسال الطلب. يرجى المحاولة مرة أخرى.');
                submitBtn.disabled = false;
                loadingOverlay.classList.remove('active');
            }
        });
    </script>

    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #00838f 0%, #006064 100%);
        }
        
        .form-step {
            display: none;
        }
        
        .form-step.active {
            display: block;
        }
        
        .step-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #9ca3af;
            transition: all 0.3s;
        }
        
        .step-circle.active {
            background: linear-gradient(135deg, #00838f 0%, #006064 100%);
            color: white;
            transform: scale(1.1);
        }
        
        .step-circle.completed {
            background: #10b981;
            color: white;
        }
        
        .step-line {
            height: 4px;
            background: #e5e7eb;
            flex: 1;
            transition: all 0.3s;
        }
        
        .step-line.active {
            background: linear-gradient(135deg, #00838f 0%, #006064 100%);
        }
        
        .upload-area {
            border: 2px dashed #d1d5db;
            background: #f9fafb;
            transition: all 0.3s;
        }
        
        .upload-area:hover {
            border-color: #00838f;
            background: #f0fdfa;
        }
        
        .upload-area.dragover {
            border-color: #00838f;
            background: #ccfbf1;
        }
        
        .loading {
            display: none;
        }
        
        .loading.active {
            display: flex;
        }
    </style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/public/apply.blade.php ENDPATH**/ ?>