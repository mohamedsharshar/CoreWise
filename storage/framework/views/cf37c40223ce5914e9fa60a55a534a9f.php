

<?php $__env->startSection('title', 'HR Dashboard'); ?>
<?php $__env->startSection('page_title', 'لوحة تحكم الموارد البشرية'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Leave Badges */
    .badge-pink { background-color: #fce7f3; color: #db2777; font-weight: bold; padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; }
    .badge-orange { background-color: #ffedd5; color: #ea580c; font-weight: bold; padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; }
    .badge-purple { background-color: #f3e8ff; color: #9333ea; font-weight: bold; padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; }
    .badge-teal { background-color: #ccfbf1; color: #0f766e; font-weight: bold; padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; }

    /* Calendar */
    .calendar-day {
        width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;
        border-radius: 50%; font-size: 0.85rem; cursor: pointer; color: #64748b;
        position: relative;
    }
    .calendar-day.active { background-color: #0f766e; color: white; }
    .calendar-day.has-event::after {
        content: ''; display: block; width: 4px; height: 4px; background: #ef4444; border-radius: 50%; position: absolute; bottom: 2px;
    }

    /* Quick Action Button */
    .quick-action-btn {
        background: white; border: 1px solid #e2e8f0; border-radius: 20px;
        padding: 16px; display: flex; align-items: center; justify-content: space-between;
        transition: all 0.2s; cursor: pointer;
    }
    .quick-action-btn:hover { border-color: #00cba9; transform: translateY(-2px); }

    /* Toggle Button Group */
    .toggle-group {
        background: white; padding: 4px; border-radius: 50px; display: inline-flex;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }
    .toggle-btn {
        padding: 8px 24px; border-radius: 50px; font-size: 0.9rem; font-weight: bold; transition: all 0.2s;
    }
    .toggle-btn.active { background: #1e293b; color: white; }
    .toggle-btn.inactive { background: transparent; color: #64748b; }
    .toggle-btn.inactive:hover { background: #f1f5f9; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Toggle & Actions -->
    <div class="flex items-center gap-4 mb-8">
        <div class="toggle-group">
            <button class="toggle-btn active">لوحة التحكم</button>
            <button class="toggle-btn inactive">التقارير</button>
        </div>
        <button class="circle-btn"><i class="fa-solid fa-plus"></i></button>
        <button class="circle-btn"><i class="fa-solid fa-pen"></i></button>
    </div>

    <!-- DASHBOARD GRID LAYOUT -->
    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6 pb-8">

        <!-- COLUMN 1: Company Stats, Quick Actions, Pending Approvals -->
        <div class="xl:col-span-1 space-y-6 flex flex-col">

            <!-- Company Stats -->
            <div class="dash-card relative">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-gray-700">إحصائيات الشركة</h3>
                    <i class="fa-solid fa-building text-[#00838f]"></i>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Total Employees -->
                    <div class="text-center p-2">
                        <div class="text-2xl mb-1">👥</div>
                        <p class="text-xs text-gray-500 mb-1">إجمالي الموظفين</p>
                        <p class="font-bold text-gray-800 num-font text-sm"><?php echo e($totalEmployees); ?></p>
                        <p class="text-[10px] text-gray-400">موظف</p>
                    </div>
                    <!-- Active -->
                    <div class="text-center p-2">
                        <div class="text-2xl mb-1">✅</div>
                        <p class="text-xs text-gray-500 mb-1">نشط</p>
                        <p class="font-bold text-gray-800 num-font text-sm"><?php echo e($activeEmployees); ?></p>
                        <p class="text-[10px] text-gray-400">موظف</p>
                    </div>
                    <!-- Present Today -->
                    <div class="text-center p-2 border-t border-gray-50 pt-4">
                        <div class="text-2xl mb-1">📍</div>
                        <p class="text-xs text-gray-500 mb-1">حاضر اليوم</p>
                        <p class="font-bold text-gray-800 num-font text-sm"><?php echo e($presentToday); ?></p>
                        <p class="text-[10px] text-gray-400">موظف</p>
                    </div>
                    <!-- On Leave -->
                    <div class="text-center p-2 border-t border-gray-50 pt-4">
                        <div class="text-2xl mb-1">🏖️</div>
                        <p class="text-xs text-gray-500 mb-1">في إجازة</p>
                        <p class="font-bold text-teal-600 num-font text-sm"><?php echo e($onLeaveToday); ?></p>
                        <p class="text-[10px] text-gray-400">موظف</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-transparent">
                <h3 class="font-bold text-gray-700 mb-3 px-1">إجراءات سريعة</h3>
                <div class="grid grid-cols-2 gap-4">
                    <a href="<?php echo e(route('dashboard.candidates')); ?>" class="quick-action-btn">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 mb-1">المرشحين</span>
                            <span class="text-xs font-bold text-teal-600"><?php echo e($candidatesCount); ?> مرشح</span>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-gray-800 text-white flex items-center justify-center"><i class="fa-solid fa-user-plus"></i></div>
                    </a>
                    <a href="<?php echo e(route('hr.documents.index')); ?>" class="quick-action-btn">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 mb-1">المستندات</span>
                            <span class="text-xs font-bold text-green-600"><?php echo e($documentsCount); ?> مستند</span>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-white border border-gray-300 text-gray-800 flex items-center justify-center"><i class="fa-solid fa-file-contract"></i></div>
                    </a>
                </div>
            </div>

            <!-- Pending Approvals -->
            <div class="dash-card flex-1">
                <h3 class="font-bold text-gray-700 mb-4">طلبات معلقة</h3>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingLeaveRequests > 0): ?>
                <div class="space-y-4">
                    <!-- Leave Requests -->
                    <div class="bg-white border border-gray-100 rounded-xl p-4 flex items-center justify-between shadow-sm">
                        <div class="text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?>">
                            <p class="font-bold text-sm text-gray-800">طلبات إجازة</p>
                            <p class="text-[10px] text-orange-600 mt-1">
                                <span class="num-font"><?php echo e($pendingLeaveRequests); ?></span> طلب معلق
                            </p>
                        </div>
                        <a href="<?php echo e(route('dashboard.attendance')); ?>" class="bg-orange-500 text-white px-4 py-1.5 rounded-lg text-xs font-bold hover:bg-orange-600">مراجعة</a>
                    </div>
                    
                    <!-- Documents -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingDocuments > 0): ?>
                    <div class="bg-white border border-gray-100 rounded-xl p-4 flex items-center justify-between shadow-sm">
                        <div class="text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?>">
                            <p class="font-bold text-sm text-gray-800">مستندات للمراجعة</p>
                            <p class="text-[10px] text-blue-600 mt-1">
                                <span class="num-font"><?php echo e($pendingDocuments); ?></span> مستند
                            </p>
                        </div>
                        <a href="<?php echo e(route('hr.documents.index')); ?>" class="bg-blue-500 text-white px-4 py-1.5 rounded-lg text-xs font-bold hover:bg-blue-600">مراجعة</a>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-8">
                    <i class="fa-solid fa-check-circle text-4xl text-green-200 mb-3"></i>
                    <p class="text-sm text-gray-500 mb-2">لا توجد طلبات معلقة</p>
                    <p class="text-xs text-gray-400">جميع الطلبات تمت معالجتها</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

        </div>

        <!-- COLUMN 2: Recent Activities & Tasks -->
        <div class="xl:col-span-2 space-y-6">

            <div class="dash-card h-full">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-gray-700">النشاطات الأخيرة</h3>
                    <span class="text-xs text-gray-500"><?php echo e(\Carbon\Carbon::today()->format('d M Y')); ?></span>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recentActivities->count() > 0): ?>
                <div class="space-y-6 relative border-<?php echo e(app()->getLocale() == 'ar' ? 'r' : 'l'); ?>-2 border-gray-100 <?php echo e(app()->getLocale() == 'ar' ? 'mr-2 pr-4' : 'ml-2 pl-4'); ?>">
                    <?php
                        $colors = ['teal-600', 'green-400', 'purple-400', 'orange-400', 'blue-400', 'pink-400'];
                        $colorIndex = 0;
                    ?>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $recentActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="relative">
                        <div class="absolute top-1.5 <?php echo e(app()->getLocale() == 'ar' ? '-right-[21px]' : '-left-[21px]'); ?> w-3 h-3 bg-<?php echo e($colors[$colorIndex % count($colors)]); ?> rounded-full border-2 border-white ring-1 ring-gray-100"></div>
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <p class="font-bold text-sm text-gray-800"><?php echo e($activity->title); ?></p>
                                <p class="text-xs text-gray-500 mt-1"><?php echo e($activity->description); ?></p>
                                <p class="text-[10px] text-gray-400 num-font mt-1">
                                    <?php echo e($activity->created_at->diffForHumans()); ?>

                                </p>
                            </div>
                            <span class="px-2 py-1 text-[10px] font-bold rounded-lg
                                <?php echo e($activity->type == 'attendance' ? 'bg-green-100 text-green-600' : ''); ?>

                                <?php echo e($activity->type == 'leave' ? 'bg-orange-100 text-orange-600' : ''); ?>

                                <?php echo e($activity->type == 'document' ? 'bg-blue-100 text-blue-600' : ''); ?>

                                <?php echo e($activity->type == 'candidate' ? 'bg-purple-100 text-purple-600' : ''); ?>

                            ">
                                <?php echo e($activity->type); ?>

                            </span>
                        </div>
                    </div>
                    <?php $colorIndex++; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-12">
                    <i class="fa-solid fa-clock-rotate-left text-5xl text-gray-200 mb-4"></i>
                    <p class="text-sm text-gray-500">لا توجد نشاطات حديثة</p>
                    <p class="text-xs text-gray-400 mt-1">ستظهر النشاطات هنا</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- COLUMN 3: Calendar & Quick Stats -->
        <div class="xl:col-span-1 space-y-6">

            <!-- Calendar Card -->
            <div class="dash-card">
                <?php
                    $now = \Carbon\Carbon::now();
                    $currentMonth = $now->format('F Y');
                    $currentMonthAr = $now->locale('ar')->translatedFormat('F Y');
                    $startOfMonth = $now->copy()->startOfMonth();
                    $endOfMonth = $now->copy()->endOfMonth();
                    $startDay = $startOfMonth->dayOfWeek; // 0 = Sunday
                    $daysInMonth = $endOfMonth->day;
                    $today = $now->day;
                ?>
                
                <div class="flex justify-between items-center mb-4">
                    <button class="w-6 h-6 flex items-center justify-center text-gray-400 hover:bg-gray-100 rounded-full">
                        <i class="fa-solid fa-chevron-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px]"></i>
                    </button>
                    <h3 class="font-bold text-gray-800 text-sm num-font"><?php echo e(app()->getLocale() == 'ar' ? $currentMonthAr : $currentMonth); ?></h3>
                    <button class="w-6 h-6 flex items-center justify-center text-gray-400 hover:bg-gray-100 rounded-full">
                        <i class="fa-solid fa-chevron-<?php echo e(app()->getLocale() == 'ar' ? 'left' : 'right'); ?> text-[10px]"></i>
                    </button>
                </div>

                <div class="grid grid-cols-7 text-center mb-2">
                    <span class="text-[10px] text-gray-400 font-bold">الأحد</span>
                    <span class="text-[10px] text-gray-400 font-bold">السبت</span>
                    <span class="text-[10px] text-gray-400 font-bold">الجمعة</span>
                    <span class="text-[10px] text-gray-400 font-bold">الخميس</span>
                    <span class="text-[10px] text-gray-400 font-bold">الأربعاء</span>
                    <span class="text-[10px] text-gray-400 font-bold">الثلاثاء</span>
                    <span class="text-[10px] text-gray-400 font-bold">الإثنين</span>
                </div>

                <div class="grid grid-cols-7 gap-y-2 place-items-center num-font text-xs text-gray-600">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i < $startDay; $i++): ?>
                        <span class="text-gray-300"></span>
                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($day = 1; $day <= $daysInMonth; $day++): ?>
                        <span class="calendar-day <?php echo e($day == $today ? 'active' : ''); ?>"><?php echo e($day); ?></span>
                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="dash-card">
                <h3 class="font-bold text-gray-700 mb-4">إحصائيات سريعة</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-teal-50 rounded-lg">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-user-tie text-teal-600"></i>
                            <span class="text-sm text-gray-700">المرشحين النشطين</span>
                        </div>
                        <span class="font-bold text-teal-600 num-font"><?php echo e($candidatesCount); ?></span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-file-contract text-blue-600"></i>
                            <span class="text-sm text-gray-700">المستندات</span>
                        </div>
                        <span class="font-bold text-blue-600 num-font"><?php echo e($documentsCount); ?></span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-clock text-orange-600"></i>
                            <span class="text-sm text-gray-700">طلبات معلقة</span>
                        </div>
                        <span class="font-bold text-orange-600 num-font"><?php echo e($pendingLeaveRequests); ?></span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check-circle text-green-600"></i>
                            <span class="text-sm text-gray-700">حاضر اليوم</span>
                        </div>
                        <span class="font-bold text-green-600 num-font"><?php echo e($presentToday); ?></span>
                    </div>
                </div>
            </div>

        </div>

    </div>
<?php $__env->stopSection(); ?>
}
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/hr/dashboard.blade.php ENDPATH**/ ?>