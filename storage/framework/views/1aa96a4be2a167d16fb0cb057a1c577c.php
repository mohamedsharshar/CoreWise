

<?php $__env->startSection('content'); ?>

<!-- Header -->
<div class="custom-gradient-bg text-white py-12">
    <div class="max-w-4xl mx-auto px-4">
        <div class="mb-4">
            <a href="<?php echo e(route('careers.index')); ?>" class="text-white hover:underline inline-flex items-center">
                <i class="fa-solid fa-arrow-right ml-2"></i>
                العودة إلى الوظائف
            </a>
        </div>
        <h1 class="text-4xl font-bold mb-2"><?php echo e($job->title); ?></h1>
        <p class="text-lg opacity-90">
            <i class="fa-solid fa-calendar ml-2"></i>
            نُشرت <?php echo e($job->created_at ? $job->created_at->diffForHumans() : 'منذ فترة'); ?>

        </p>
    </div>
</div>

<!-- Job Details -->
<div class="max-w-4xl mx-auto px-4 py-12">
    
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        
        <!-- Job Description -->
        <div class="p-8 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">
                <i class="fa-solid fa-file-lines text-teal-600 ml-2"></i>
                وصف الوظيفة
            </h2>
            <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                <?php echo e($job->description); ?>

            </div>
        </div>
        
        <!-- Job Requirements -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($job->requirements): ?>
        <div class="p-8 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">
                <i class="fa-solid fa-list-check text-teal-600 ml-2"></i>
                المتطلبات
            </h2>
            <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                <?php echo e($job->requirements); ?>

            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        
        <!-- Apply Section -->
        <div class="p-8 custom-gradient-bg">
            <div class="text-center">
                <h3 class="text-2xl font-bold text-white mb-3">هل أنت مهتم بهذه الوظيفة؟</h3>
                <p class="text-white opacity-90 mb-6">قدم طلبك الآن وسيتم تحليل سيرتك الذاتية تلقائياً باستخدام الذكاء الاصطناعي</p>
                
                <!-- Check Application Form -->
                <div id="checkApplicationForm" class="max-w-md mx-auto mb-6">
                    <label class="block text-sm font-bold text-white mb-2 text-right">أدخل بريدك الإلكتروني للتحقق من التقديم السابق</label>
                    <div class="flex gap-2">
                        <input type="email" id="checkEmail" placeholder="example@email.com"
                               class="flex-1 px-4 py-3 border border-white/30 bg-white text-white placeholder-white rounded-lg focus:ring-2 focus:ring-white/50 focus:border-transparent">
                        <button onclick="checkApplication()" class="bg-white text-[#0a6270] px-6 py-3 rounded-lg font-bold hover:bg-gray-100 transition">
                            <i class="fa-solid fa-search"></i>
                        </button>
                    </div>
                    <p class="text-xs text-white/80 mt-2 text-right">سنتحقق إذا كنت قدمت على هذه الوظيفة مسبقاً</p>
                </div>
                
                <!-- Apply Button (Default) -->
                <div id="applyButtonContainer">
                    <a href="<?php echo e(route('public.apply', $job->id)); ?>" id="applyButton"
                       class="inline-block bg-white text-[#0a6270] px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition">
                        <i class="fa-solid fa-paper-plane ml-2"></i>
                        تقدم للوظيفة الآن
                    </a>
                </div>
                
                <!-- Edit Button (Hidden by default) -->
                <div id="editButtonContainer" class="hidden">
                    <button onclick="openEditModal()" 
                       class="inline-block bg-gradient-to-r from-orange-500 to-orange-600 text-white px-8 py-4 rounded-lg font-bold text-lg hover:opacity-90 transition">
                        <i class="fa-solid fa-pen-to-square ml-2"></i>
                        تعديل طلبك السابق
                    </button>
                    <p class="text-sm text-white mt-3">لقد قدمت على هذه الوظيفة مسبقاً. يمكنك تعديل طلبك.</p>
                </div>
                
                <!-- Cannot Edit Message (Hidden by default) -->
                <div id="cannotEditContainer" class="hidden">
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 max-w-md mx-auto">
                        <i class="fa-solid fa-info-circle text-yellow-600 text-2xl mb-2"></i>
                        <p class="text-sm font-bold text-yellow-800 mb-1">لقد قدمت على هذه الوظيفة مسبقاً</p>
                        <p class="text-xs text-yellow-700" id="statusMessage"></p>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
    
</div>

<!-- Toast Notification Container -->
<div id="toastContainer" class="fixed top-4 left-1/2 transform -translate-x-1/2 z-[9999] flex flex-col gap-2" style="direction: rtl;"></div>

<!-- Edit Application Modal -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50 hidden" style="display: none;">
    <div class="bg-white rounded-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h3 class="text-xl font-bold text-gray-800">تعديل طلبك</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-2xl"></i>
            </button>
        </div>
        
        <form id="editApplicationForm" class="p-6" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="company_id" value="<?php echo e(\App\Models\Company::first()->id ?? 1); ?>">
            <input type="hidden" name="position" value="<?php echo e($job->title); ?>">
            <input type="hidden" name="job_id" value="<?php echo e($job->id); ?>">
            <input type="hidden" id="editEmail" name="email">
            
            <!-- الاسم -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fa-solid fa-user text-teal-600 ml-2"></i>
                    الاسم الكامل
                    <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" id="editName" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
            </div>

            <!-- الهاتف -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fa-solid fa-phone text-teal-600 ml-2"></i>
                    رقم الهاتف
                    <span class="text-red-500">*</span>
                </label>
                <input type="tel" name="phone" id="editPhone" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
            </div>
            
            <!-- السيرة الذاتية -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fa-solid fa-file-pdf text-teal-600 ml-2"></i>
                    السيرة الذاتية (اختياري - فقط إذا أردت تحديثها)
                </label>
                <input type="file" name="resume" id="editResume" accept=".pdf,.doc,.docx"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1" id="currentResume"></p>
            </div>

            <!-- رسالة التغطية -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fa-solid fa-message text-teal-600 ml-2"></i>
                    رسالة التغطية (اختياري)
                </label>
                <textarea name="cover_letter" id="editCoverLetter" rows="4"
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"></textarea>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="flex-1 gradient-bg text-white px-6 py-3 rounded-lg font-bold hover:opacity-90 transition">
                    <i class="fa-solid fa-save ml-2"></i>
                    حفظ التعديلات
                </button>
                <button type="button" onclick="closeEditModal()" class="flex-1 bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-bold hover:bg-gray-300 transition">
                    إلغاء
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let applicationData = null;

async function checkApplication() {
    const email = document.getElementById('checkEmail').value;
    if (!email) {
        showMessage('يرجى إدخال البريد الإلكتروني', 'warning');
        return;
    }
    
    try {
        const response = await fetch('<?php echo e(route("public.apply.check")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ 
                email: email, 
                position: '<?php echo e($job->title); ?>' 
            })
        });
        
        const data = await response.json();
        
        if (data.exists) {
            applicationData = data.application;
            document.getElementById('applyButtonContainer').classList.add('hidden');
            
            if (data.can_edit) {
                document.getElementById('editButtonContainer').classList.remove('hidden');
                document.getElementById('cannotEditContainer').classList.add('hidden');
            } else {
                document.getElementById('editButtonContainer').classList.add('hidden');
                document.getElementById('cannotEditContainer').classList.remove('hidden');
                document.getElementById('statusMessage').textContent = `طلبك في مرحلة: ${getStatusText(data.status)}. لا يمكن التعديل في هذه المرحلة.`;
            }
        } else {
            document.getElementById('applyButtonContainer').classList.remove('hidden');
            document.getElementById('editButtonContainer').classList.add('hidden');
            document.getElementById('cannotEditContainer').classList.add('hidden');
            showMessage('لم تقدم على هذه الوظيفة مسبقاً. يمكنك التقديم الآن.', 'info');
        }
    } catch (error) {
        console.error('Error:', error);
        showMessage('حدث خطأ في التحقق من التقديم', 'error');
    }
}

function openEditModal() {
    if (!applicationData) return;
    
    document.getElementById('editName').value = applicationData.name;
    document.getElementById('editEmail').value = applicationData.email;
    document.getElementById('editPhone').value = applicationData.phone;
    document.getElementById('editCoverLetter').value = applicationData.cover_letter || '';
    
    if (applicationData.resume_name) {
        document.getElementById('currentResume').textContent = `السيرة الحالية: ${applicationData.resume_name}`;
    }
    
    document.getElementById('editModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

document.getElementById('editApplicationForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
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
            showMessage('تم تحديث طلبك بنجاح!', 'success');
            setTimeout(() => {
                closeEditModal();
                location.reload();
            }, 1500);
        } else {
            showMessage(data.message || 'حدث خطأ في تحديث الطلب', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showMessage('حدث خطأ في تحديث الطلب', 'error');
    }
});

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

// دالة عرض الرسائل
function showMessage(message, type = 'info') {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    
    const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        warning: 'bg-yellow-500',
        info: 'bg-blue-500'
    };
    
    const icons = {
        success: 'fa-check-circle',
        error: 'fa-times-circle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
    };
    
    toast.className = `${colors[type]} text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3 min-w-[300px] animate-slide-down`;
    toast.innerHTML = `
        <i class="fa-solid ${icons[type]} text-xl"></i>
        <span class="flex-1">${message}</span>
        <button onclick="this.parentElement.remove()" class="text-white/80 hover:text-white">
            <i class="fa-solid fa-times"></i>
        </button>
    `;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slide-up 0.3s ease-out';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}
</script>

<style>
    .custom-gradient-bg {
        background: #0a6270;
    }
    
    .gradient-bg {
        background: #0a6270;
    }
    
    @keyframes slide-down {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slide-up {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-20px);
        }
    }
    
    .animate-slide-down {
        animation: slide-down 0.3s ease-out;
    }
</style>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/public/careers/job.blade.php ENDPATH**/ ?>