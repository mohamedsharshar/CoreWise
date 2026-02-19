

<?php $__env->startSection('title', 'نظام تتبع المتقدمين - ATS'); ?>
<?php $__env->startSection('page_title', 'نظام تتبع المتقدمين (ATS)'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        border: 1px solid #f1f5f9;
    }
    .stat-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transform: translateY(-2px);
    }
    .status-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .status-new { background: #dbeafe; color: #1e40af; }
    .status-reviewing { background: #fef3c7; color: #92400e; }
    .status-shortlisted { background: #d1fae5; color: #065f46; }
    .status-interview { background: #e0e7ff; color: #3730a3; }
    .status-rejected { background: #fee2e2; color: #991b1b; }
    .status-hired { background: #d1fae5; color: #065f46; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="w-full max-w-full mx-auto px-4 py-6">
    
    <!-- إحصائيات -->
    <div class="grid grid-cols-1 md:grid-cols-6 gap-4 mb-8">
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">إجمالي المتقدمين</p>
                    <h3 class="text-2xl font-bold text-gray-800 num-font"><?php echo e($stats['total']); ?></h3>
                </div>
                <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">جديد</p>
                    <h3 class="text-2xl font-bold text-blue-600 num-font"><?php echo e($stats['new']); ?></h3>
                </div>
                <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">قيد المراجعة</p>
                    <h3 class="text-2xl font-bold text-yellow-600 num-font"><?php echo e($stats['reviewing']); ?></h3>
                </div>
                <div class="w-12 h-12 rounded-full bg-yellow-50 text-yellow-600 flex items-center justify-center">
                    <i class="fa-solid fa-eye"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">القائمة المختصرة</p>
                    <h3 class="text-2xl font-bold text-green-600 num-font"><?php echo e($stats['shortlisted']); ?></h3>
                </div>
                <div class="w-12 h-12 rounded-full bg-green-50 text-green-600 flex items-center justify-center">
                    <i class="fa-solid fa-star"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">مرفوض</p>
                    <h3 class="text-2xl font-bold text-red-600 num-font"><?php echo e($stats['rejected']); ?></h3>
                </div>
                <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 flex items-center justify-center">
                    <i class="fa-solid fa-times"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">متوسط التقييم AI</p>
                    <h3 class="text-2xl font-bold text-purple-600 num-font"><?php echo e(number_format($stats['avg_score'], 1)); ?></h3>
                </div>
                <div class="w-12 h-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center">
                    <i class="fa-solid fa-robot"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- جدول المتقدمين -->
    <div class="stat-card">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">المتقدمين</h3>
            <div class="flex gap-2">
                <input type="text" id="searchInput" placeholder="بحث..." class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                <select id="statusFilter" class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                    <option value="">كل الحالات</option>
                    <option value="new">جديد</option>
                    <option value="reviewing">قيد المراجعة</option>
                    <option value="shortlisted">القائمة المختصرة</option>
                    <option value="interview">مقابلة</option>
                    <option value="rejected">مرفوض</option>
                    <option value="hired">تم التوظيف</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">إجراءات</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">الحالة</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">تقييم AI</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">التطابق %</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">تاريخ التقديم</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">الوظيفة</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">البريد الإلكتروني</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">الهاتف</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">الاسم</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $applicants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $applicant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="<?php echo e(route('hr.ats.show', $applicant->id)); ?>" class="text-teal-600 hover:text-teal-700" title="عرض التفاصيل">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicant->resume_path): ?>
                                <a href="<?php echo e(route('hr.ats.resume', $applicant->id)); ?>" class="text-blue-600 hover:text-blue-700" title="تحميل السيرة الذاتية">
                                    <i class="fa-solid fa-download"></i>
                                </a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <button onclick="updateStatus(<?php echo e($applicant->id); ?>)" class="text-yellow-600 hover:text-yellow-700" title="تحديث الحالة">
                                    <i class="fa-solid fa-edit"></i>
                                </button>
                                <button onclick="deleteApplicant(<?php echo e($applicant->id); ?>)" class="text-red-600 hover:text-red-700" title="حذف">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="status-badge status-<?php echo e($applicant->status); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch($applicant->status):
                                    case ('new'): ?>
                                        <i class="fa-solid fa-circle-dot"></i> جديد
                                        <?php break; ?>
                                    <?php case ('reviewing'): ?>
                                        <i class="fa-solid fa-eye"></i> قيد المراجعة
                                        <?php break; ?>
                                    <?php case ('shortlisted'): ?>
                                        <i class="fa-solid fa-star"></i> القائمة المختصرة
                                        <?php break; ?>
                                    <?php case ('interview'): ?>
                                        <i class="fa-solid fa-calendar"></i> مقابلة
                                        <?php break; ?>
                                    <?php case ('rejected'): ?>
                                        <i class="fa-solid fa-times"></i> مرفوض
                                        <?php break; ?>
                                    <?php case ('hired'): ?>
                                        <i class="fa-solid fa-check"></i> تم التوظيف
                                        <?php break; ?>
                                <?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-sm
                                    <?php echo e($applicant->ai_score >= 80 ? 'bg-green-100 text-green-700' : 
                                       ($applicant->ai_score >= 60 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')); ?>">
                                    <?php echo e($applicant->ai_score); ?>

                                </div>
                                <i class="fa-solid fa-robot text-purple-500" title="تقييم AI"></i>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <div class="w-16 bg-gray-200 rounded-full h-2">
                                    <div class="h-2 rounded-full <?php echo e($applicant->match_percentage >= 70 ? 'bg-green-500' : 
                                        ($applicant->match_percentage >= 50 ? 'bg-yellow-500' : 'bg-red-500')); ?>" 
                                        style="width: <?php echo e($applicant->match_percentage); ?>%"></div>
                                </div>
                                <span class="text-sm font-bold num-font"><?php echo e($applicant->match_percentage); ?>%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 num-font">
                            <?php echo e($applicant->applied_at ? $applicant->applied_at->format('d/m/Y') : '-'); ?>

                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800 font-medium">
                            <?php echo e($applicant->position); ?>

                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <?php echo e($applicant->email); ?>

                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 num-font">
                            <?php echo e($applicant->phone ?? '-'); ?>

                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-teal-400 to-teal-600 text-white flex items-center justify-center font-bold text-sm">
                                    <?php echo e(strtoupper(mb_substr($applicant->name, 0, 2))); ?>

                                </div>
                                <span class="font-bold text-gray-800"><?php echo e($applicant->name); ?></span>
                            </div>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fa-solid fa-users text-4xl text-gray-200 mb-3"></i>
                                <p class="text-sm text-gray-500">لا يوجد متقدمين</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicants->hasPages()): ?>
        <div class="mt-6">
            <?php echo e($applicants->links()); ?>

        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

</div>

<!-- Modal لتحديث الحالة -->
<div id="statusModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
        <h3 class="text-lg font-bold text-gray-800 mb-4">تحديث حالة المتقدم</h3>
        <form id="statusForm">
            <input type="hidden" id="applicantId">
            <div class="mb-4">
                <label class="block text-sm font-bold text-gray-700 mb-2">الحالة</label>
                <select id="newStatus" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                    <option value="new">جديد</option>
                    <option value="reviewing">قيد المراجعة</option>
                    <option value="shortlisted">القائمة المختصرة</option>
                    <option value="interview">مقابلة</option>
                    <option value="rejected">مرفوض</option>
                    <option value="hired">تم التوظيف</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold text-gray-700 mb-2">ملاحظات</label>
                <textarea id="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"></textarea>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition">
                    حفظ
                </button>
                <button type="button" onclick="closeModal()" class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                    إلغاء
                </button>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function updateStatus(applicantId) {
    document.getElementById('applicantId').value = applicantId;
    document.getElementById('statusModal').classList.remove('hidden');
    document.getElementById('statusModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('statusModal').classList.add('hidden');
    document.getElementById('statusModal').classList.remove('flex');
}

document.getElementById('statusForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const applicantId = document.getElementById('applicantId').value;
    const status = document.getElementById('newStatus').value;
    const notes = document.getElementById('notes').value;
    
    try {
        const response = await fetch(`/dashboard/hr/ats/${applicantId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status, notes })
        });
        
        const data = await response.json();
        
        if (data.success) {
            location.reload();
        } else {
            alert('حدث خطأ في تحديث الحالة');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('حدث خطأ في تحديث الحالة');
    }
});

async function deleteApplicant(applicantId) {
    if (!confirm('هل أنت متأكد من حذف هذا المتقدم؟')) return;
    
    try {
        const response = await fetch(`/dashboard/hr/ats/${applicantId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            location.reload();
        } else {
            alert('حدث خطأ في حذف المتقدم');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('حدث خطأ في حذف المتقدم');
    }
}

// Search and filter
document.getElementById('searchInput').addEventListener('input', filterTable);
document.getElementById('statusFilter').addEventListener('change', filterTable);

function filterTable() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const status = row.querySelector('.status-badge')?.classList[1]?.replace('status-', '') || '';
        
        const matchesSearch = text.includes(searchTerm);
        const matchesStatus = !statusFilter || status === statusFilter;
        
        row.style.display = matchesSearch && matchesStatus ? '' : 'none';
    });
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/hr/ats/index.blade.php ENDPATH**/ ?>