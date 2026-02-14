

<?php $__env->startSection('title', 'HR Dashboard'); ?>
<?php $__env->startSection('page_title', 'لوحة تحكم الموارد البشرية'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .stat-card {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .stat-icon {
        width: 3.5rem;
        height: 3.5rem;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-black text-gray-800 mb-2">لوحة تحكم الموارد البشرية</h1>
        <p class="text-gray-600">إدارة شاملة للموظفين والمرشحين والرواتب</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Employees -->
        <div class="stat-card">
            <div class="flex items-center justify-between mb-4">
                <div class="stat-icon bg-blue-100 text-blue-600">
                    <i class="fa-solid fa-users"></i>
                </div>
                <span class="text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full">+12%</span>
            </div>
            <h3 class="text-2xl font-black text-gray-800 mb-1">245</h3>
            <p class="text-sm text-gray-600">إجمالي الموظفين</p>
        </div>

        <!-- Active Candidates -->
        <div class="stat-card">
            <div class="flex items-center justify-between mb-4">
                <div class="stat-icon bg-green-100 text-green-600">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <span class="text-xs font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full">+8</span>
            </div>
            <h3 class="text-2xl font-black text-gray-800 mb-1">32</h3>
            <p class="text-sm text-gray-600">مرشحين نشطين</p>
        </div>

        <!-- Pending Approvals -->
        <div class="stat-card">
            <div class="flex items-center justify-between mb-4">
                <div class="stat-icon bg-orange-100 text-orange-600">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <span class="text-xs font-bold text-orange-600 bg-orange-50 px-3 py-1 rounded-full">عاجل</span>
            </div>
            <h3 class="text-2xl font-black text-gray-800 mb-1">18</h3>
            <p class="text-sm text-gray-600">طلبات معلقة</p>
        </div>

        <!-- Monthly Payroll -->
        <div class="stat-card">
            <div class="flex items-center justify-between mb-4">
                <div class="stat-icon bg-purple-100 text-purple-600">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <span class="text-xs font-bold text-purple-600 bg-purple-50 px-3 py-1 rounded-full">هذا الشهر</span>
            </div>
            <h3 class="text-2xl font-black text-gray-800 mb-1">2.4M</h3>
            <p class="text-sm text-gray-600">إجمالي الرواتب</p>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Candidates & Recruitment -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Recent Candidates -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-[#00838f] to-[#006064] px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-user-tie text-white text-lg"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-white text-lg">المرشحين الجدد</h3>
                            <p class="text-white/80 text-sm">آخر التقديمات</p>
                        </div>
                    </div>
                    <a href="<?php echo e(route('dashboard.candidates')); ?>" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg text-sm font-bold transition">
                        عرض الكل <i class="fa-solid fa-arrow-left mr-2"></i>
                    </a>
                </div>

                <div class="p-6">
                    <div class="space-y-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= 5; $i++): ?>
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition cursor-pointer">
                            <div class="flex items-center gap-4">
                                <img src="https://i.pravatar.cc/150?img=<?php echo e($i); ?>" class="w-12 h-12 rounded-full object-cover">
                                <div>
                                    <h4 class="font-bold text-gray-800">مرشح <?php echo e($i); ?></h4>
                                    <p class="text-sm text-gray-600">مطور برمجيات</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full">
                                    جديد
                                </span>
                                <button class="w-8 h-8 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition">
                                    <i class="fa-solid fa-eye text-sm"></i>
                                </button>
                            </div>
                        </div>
                        <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Payroll Overview -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-money-bill-wave text-white text-lg"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-white text-lg">نظرة عامة على الرواتب</h3>
                            <p class="text-white/80 text-sm">فبراير 2026</p>
                        </div>
                    </div>
                    <button class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg text-sm font-bold transition">
                        تفاصيل <i class="fa-solid fa-arrow-left mr-2"></i>
                    </button>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-3 gap-4 mb-6">
                        <div class="text-center p-4 bg-purple-50 rounded-xl">
                            <p class="text-sm text-gray-600 mb-1">الرواتب الأساسية</p>
                            <h4 class="text-xl font-black text-gray-800">1.8M</h4>
                        </div>
                        <div class="text-center p-4 bg-blue-50 rounded-xl">
                            <p class="text-sm text-gray-600 mb-1">البدلات</p>
                            <h4 class="text-xl font-black text-gray-800">400K</h4>
                        </div>
                        <div class="text-center p-4 bg-green-50 rounded-xl">
                            <p class="text-sm text-gray-600 mb-1">المكافآت</p>
                            <h4 class="text-xl font-black text-gray-800">200K</h4>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-bold text-gray-700">تم الدفع</span>
                            <span class="text-sm font-bold text-green-600">180 موظف</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-bold text-gray-700">قيد المعالجة</span>
                            <span class="text-sm font-bold text-orange-600">45 موظف</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-bold text-gray-700">معلق</span>
                            <span class="text-sm font-bold text-red-600">20 موظف</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Employee Documents Overview -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-file-contract text-white text-lg"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-white text-lg">مستندات الموظفين</h3>
                            <p class="text-white/80 text-sm">حالة المستندات</p>
                        </div>
                    </div>
                    <a href="<?php echo e(route('hr.documents.index')); ?>" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg text-sm font-bold transition">
                        عرض الكل <i class="fa-solid fa-arrow-left mr-2"></i>
                    </a>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="text-center p-4 bg-green-50 rounded-xl">
                            <div class="w-12 h-12 bg-green-500 text-white rounded-full flex items-center justify-center mx-auto mb-2">
                                <i class="fa-solid fa-check text-xl"></i>
                            </div>
                            <h4 class="text-2xl font-black text-gray-800">156</h4>
                            <p class="text-sm text-gray-600">مستند مقبول</p>
                        </div>
                        <div class="text-center p-4 bg-orange-50 rounded-xl">
                            <div class="w-12 h-12 bg-orange-500 text-white rounded-full flex items-center justify-center mx-auto mb-2">
                                <i class="fa-solid fa-clock text-xl"></i>
                            </div>
                            <h4 class="text-2xl font-black text-gray-800">23</h4>
                            <p class="text-sm text-gray-600">قيد المراجعة</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg border border-red-200">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-exclamation-triangle text-red-500"></i>
                                <span class="text-sm font-bold text-gray-700">مستندات منتهية</span>
                            </div>
                            <span class="text-sm font-bold text-red-600">8 مستندات</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg border border-yellow-200">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-bell text-yellow-500"></i>
                                <span class="text-sm font-bold text-gray-700">تنتهي قريباً</span>
                            </div>
                            <span class="text-sm font-bold text-yellow-600">12 مستند</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-times-circle text-gray-400"></i>
                                <span class="text-sm font-bold text-gray-700">مرفوضة</span>
                            </div>
                            <span class="text-sm font-bold text-gray-600">5 مستندات</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Quick Actions & Stats -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-bolt text-[#00838f]"></i>
                    إجراءات سريعة
                </h3>
                <div class="space-y-3">
                    <a href="<?php echo e(route('dashboard.candidates')); ?>" class="flex items-center gap-3 p-3 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl hover:shadow-md transition">
                        <div class="w-10 h-10 bg-blue-500 text-white rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-user-plus"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-gray-800 text-sm">إضافة مرشح</p>
                            <p class="text-xs text-gray-600">تسجيل مرشح جديد</p>
                        </div>
                        <i class="fa-solid fa-chevron-left text-gray-400"></i>
                    </a>

                    <button class="w-full flex items-center gap-3 p-3 bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl hover:shadow-md transition">
                        <div class="w-10 h-10 bg-purple-500 text-white rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </div>
                        <div class="flex-1 text-right">
                            <p class="font-bold text-gray-800 text-sm">معالجة الرواتب</p>
                            <p class="text-xs text-gray-600">إدارة رواتب الشهر</p>
                        </div>
                        <i class="fa-solid fa-chevron-left text-gray-400"></i>
                    </button>

                    <button class="w-full flex items-center gap-3 p-3 bg-gradient-to-r from-green-50 to-green-100 rounded-xl hover:shadow-md transition">
                        <div class="w-10 h-10 bg-green-500 text-white rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-check-circle"></i>
                        </div>
                        <div class="flex-1 text-right">
                            <p class="font-bold text-gray-800 text-sm">الموافقات</p>
                            <p class="text-xs text-gray-600">مراجعة الطلبات</p>
                        </div>
                        <i class="fa-solid fa-chevron-left text-gray-400"></i>
                    </button>

                    <button class="w-full flex items-center gap-3 p-3 bg-gradient-to-r from-orange-50 to-orange-100 rounded-xl hover:shadow-md transition">
                        <div class="w-10 h-10 bg-orange-500 text-white rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <div class="flex-1 text-right">
                            <p class="font-bold text-gray-800 text-sm">التقارير</p>
                            <p class="text-xs text-gray-600">عرض التحليلات</p>
                        </div>
                        <i class="fa-solid fa-chevron-left text-gray-400"></i>
                    </button>

                    <a href="<?php echo e(route('hr.document-logs')); ?>" class="flex items-center gap-3 p-3 bg-gradient-to-r from-indigo-50 to-indigo-100 rounded-xl hover:shadow-md transition">
                        <div class="w-10 h-10 bg-indigo-500 text-white rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-history"></i>
                        </div>
                        <div class="flex-1 text-right">
                            <p class="font-bold text-gray-800 text-sm">سجل المستندات</p>
                            <p class="text-xs text-gray-600">تتبع التعديلات</p>
                        </div>
                        <i class="fa-solid fa-chevron-left text-gray-400"></i>
                    </a>
                </div>
            </div>

            <!-- Department Stats -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-building text-[#00838f]"></i>
                    الأقسام
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <span class="text-sm font-bold text-gray-700">التطوير</span>
                        </div>
                        <span class="text-sm font-bold text-gray-800">85</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <span class="text-sm font-bold text-gray-700">المبيعات</span>
                        </div>
                        <span class="text-sm font-bold text-gray-800">62</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <span class="text-sm font-bold text-gray-700">التسويق</span>
                        </div>
                        <span class="text-sm font-bold text-gray-800">48</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <span class="text-sm font-bold text-gray-700">الموارد البشرية</span>
                        </div>
                        <span class="text-sm font-bold text-gray-800">25</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                            <span class="text-sm font-bold text-gray-700">المالية</span>
                        </div>
                        <span class="text-sm font-bold text-gray-800">25</span>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-[#00838f]"></i>
                    النشاطات الأخيرة
                </h3>
                <div class="space-y-4">
                    <div class="flex gap-3">
                        <div class="w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-check text-xs"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-800">تمت الموافقة على إجازة</p>
                            <p class="text-xs text-gray-500">منذ 5 دقائق</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-user-plus text-xs"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-800">مرشح جديد</p>
                            <p class="text-xs text-gray-500">منذ 15 دقيقة</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="w-8 h-8 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-money-bill text-xs"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-800">تم معالجة الراتب</p>
                            <p class="text-xs text-gray-500">منذ ساعة</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/hr/dashboard.blade.php ENDPATH**/ ?>