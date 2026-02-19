

<?php $__env->startSection('title', 'HR Dashboard'); ?>
<?php $__env->startSection('page_title', 'لوحة تحكم الموارد البشرية'); ?>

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
    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .activity-timeline {
        position: relative;
        padding-right: 24px;
        border-right: 2px solid #f1f5f9;
    }
    .activity-dot {
        position: absolute;
        right: -7px;
        top: 8px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 0 0 1px #f1f5f9;
    }
    .calendar-day {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
        color: #64748b;
    }
    .calendar-day:hover {
        background: #f8fafc;
    }
    .calendar-day.active {
        background: linear-gradient(135deg, #00838f 0%, #00acc1 100%);
        color: white;
        font-weight: bold;
    }
    .quick-action-card {
        background: white;
        border: 2px solid #f1f5f9;
        border-radius: 14px;
        padding: 20px;
        transition: all 0.3s;
        cursor: pointer;
    }
    .quick-action-card:hover {
        border-color: #00838f;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,131,143,0.1);
    }
    .pending-badge {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="w-full max-w-full mx-auto px-4 py-6">
    
    <!-- إحصائيات رئيسية -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <!-- إجمالي الموظفين -->
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm text-gray-500 mb-1">إجمالي الموظفين</p>
                    <h3 class="text-3xl font-bold text-gray-800 num-font"><?php echo e($totalEmployees); ?></h3>
                    <p class="text-xs text-gray-400 mt-1">موظف في الشركة</p>
                </div>
                <div class="stat-icon bg-gradient-to-br from-blue-500 to-blue-600 text-white">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
        </div>

        <!-- الموظفين النشطين -->
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm text-gray-500 mb-1">الموظفين النشطين</p>
                    <h3 class="text-3xl font-bold text-green-600 num-font"><?php echo e($activeEmployees); ?></h3>
                    <p class="text-xs text-gray-400 mt-1">موظف نشط</p>
                </div>
                <div class="stat-icon bg-gradient-to-br from-green-500 to-green-600 text-white">
                    <i class="fa-solid fa-user-check"></i>
                </div>
            </div>
        </div>

        <!-- حاضر اليوم -->
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm text-gray-500 mb-1">حاضر اليوم</p>
                    <h3 class="text-3xl font-bold text-teal-600 num-font"><?php echo e($presentToday); ?></h3>
                    <p class="text-xs text-gray-400 mt-1">موظف حاضر</p>
                </div>
                <div class="stat-icon bg-gradient-to-br from-teal-500 to-teal-600 text-white">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>
            </div>
        </div>

        <!-- في إجازة -->
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm text-gray-500 mb-1">في إجازة اليوم</p>
                    <h3 class="text-3xl font-bold text-orange-600 num-font"><?php echo e($onLeaveToday); ?></h3>
                    <p class="text-xs text-gray-400 mt-1">موظف في إجازة</p>
                </div>
                <div class="stat-icon bg-gradient-to-br from-orange-500 to-orange-600 text-white">
                    <i class="fa-solid fa-umbrella-beach"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- الصف الثاني: إجراءات سريعة وطلبات معلقة -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        
        <!-- إجراءات سريعة -->
        <div class="lg:col-span-2">
            <h3 class="text-lg font-bold text-gray-800 mb-4">إجراءات سريعة</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                
                <a href="<?php echo e(route('dashboard.candidates')); ?>" class="quick-action-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-10 h-10 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center">
                                    <i class="fa-solid fa-user-plus text-lg"></i>
                                </div>
                                <h4 class="font-bold text-gray-800">المرشحين</h4>
                            </div>
                            <p class="text-2xl font-bold text-purple-600 num-font"><?php echo e($candidatesCount); ?></p>
                            <p class="text-xs text-gray-500 mt-1">مرشح نشط</p>
                        </div>
                        <i class="fa-solid fa-arrow-left text-gray-300"></i>
                    </div>
                </a>

                <a href="<?php echo e(route('hr.ats.index')); ?>" class="quick-action-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                                    <i class="fa-solid fa-user-check text-lg"></i>
                                </div>
                                <h4 class="font-bold text-gray-800">ATS</h4>
                            </div>
                            <p class="text-2xl font-bold text-indigo-600 num-font"><?php echo e(\App\Models\Applicant::where('company_id', auth()->user()->company_id)->count()); ?></p>
                            <p class="text-xs text-gray-500 mt-1">متقدم</p>
                        </div>
                        <i class="fa-solid fa-arrow-left text-gray-300"></i>
                    </div>
                </a>

                <a href="<?php echo e(route('hr.documents.index')); ?>" class="quick-action-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                                    <i class="fa-solid fa-file-contract text-lg"></i>
                                </div>
                                <h4 class="font-bold text-gray-800">المستندات</h4>
                            </div>
                            <p class="text-2xl font-bold text-blue-600 num-font"><?php echo e($documentsCount); ?></p>
                            <p class="text-xs text-gray-500 mt-1">مستند موظف</p>
                        </div>
                        <i class="fa-solid fa-arrow-left text-gray-300"></i>
                    </div>
                </a>

                <a href="<?php echo e(route('dashboard.attendance')); ?>" class="quick-action-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-10 h-10 rounded-lg bg-teal-100 text-teal-600 flex items-center justify-center">
                                    <i class="fa-solid fa-clock text-lg"></i>
                                </div>
                                <h4 class="font-bold text-gray-800">الحضور</h4>
                            </div>
                            <p class="text-2xl font-bold text-teal-600 num-font"><?php echo e($presentToday); ?></p>
                            <p class="text-xs text-gray-500 mt-1">حاضر اليوم</p>
                        </div>
                        <i class="fa-solid fa-arrow-left text-gray-300"></i>
                    </div>
                </a>

                <a href="<?php echo e(route('dashboard.calendar')); ?>" class="quick-action-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-10 h-10 rounded-lg bg-pink-100 text-pink-600 flex items-center justify-center">
                                    <i class="fa-solid fa-calendar text-lg"></i>
                                </div>
                                <h4 class="font-bold text-gray-800">التقويم</h4>
                            </div>
                            <p class="text-2xl font-bold text-pink-600 num-font"><?php echo e(\Carbon\Carbon::now()->format('d')); ?></p>
                            <p class="text-xs text-gray-500 mt-1"><?php echo e(\Carbon\Carbon::now()->locale('ar')->translatedFormat('F')); ?></p>
                        </div>
                        <i class="fa-solid fa-arrow-left text-gray-300"></i>
                    </div>
                </a>

            </div>
        </div>

        <!-- طلبات معلقة -->
        <div>
            <h3 class="text-lg font-bold text-gray-800 mb-4">طلبات معلقة</h3>
            <div class="stat-card">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingLeaveRequests > 0 || $pendingDocuments > 0): ?>
                <div class="space-y-4">
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingLeaveRequests > 0): ?>
                    <a href="<?php echo e(route('dashboard.attendance')); ?>" class="block p-4 bg-orange-50 border-2 border-orange-200 rounded-xl hover:border-orange-400 transition">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-calendar-xmark text-orange-600"></i>
                                <span class="font-bold text-gray-800">طلبات إجازة</span>
                            </div>
                            <span class="pending-badge"><?php echo e($pendingLeaveRequests); ?></span>
                        </div>
                        <p class="text-xs text-gray-600">تحتاج للمراجعة والموافقة</p>
                    </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingDocuments > 0): ?>
                    <a href="<?php echo e(route('hr.documents.index')); ?>" class="block p-4 bg-blue-50 border-2 border-blue-200 rounded-xl hover:border-blue-400 transition">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-file-circle-exclamation text-blue-600"></i>
                                <span class="font-bold text-gray-800">مستندات معلقة</span>
                            </div>
                            <span class="pending-badge" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);"><?php echo e($pendingDocuments); ?></span>
                        </div>
                        <p class="text-xs text-gray-600">مستندات تحتاج للمراجعة</p>
                    </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>
                <?php else: ?>
                <div class="text-center py-8">
                    <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-green-100 flex items-center justify-center">
                        <i class="fa-solid fa-check-circle text-3xl text-green-500"></i>
                    </div>
                    <p class="font-bold text-gray-700 mb-1">رائع!</p>
                    <p class="text-sm text-gray-500">لا توجد طلبات معلقة</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

    </div>

    <!-- الصف الثالث: النشاطات الأخيرة والتقويم -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- النشاطات الأخيرة -->
        <div class="lg:col-span-2">
            <div class="stat-card h-full">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-gray-800">النشاطات الأخيرة</h3>
                    <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">آخر 7 أيام</span>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recentActivities->count() > 0): ?>
                <div class="space-y-4 max-h-[500px] overflow-y-auto pr-2" style="scrollbar-width: thin; scrollbar-color: #cbd5e1 #f1f5f9;">
                    <?php
                        $activityColors = [
                            'attendance' => ['bg' => 'bg-green-500', 'icon' => 'fa-clock'],
                            'leave' => ['bg' => 'bg-orange-500', 'icon' => 'fa-calendar-xmark'],
                            'document' => ['bg' => 'bg-blue-500', 'icon' => 'fa-file'],
                            'candidate' => ['bg' => 'bg-purple-500', 'icon' => 'fa-user-plus'],
                        ];
                    ?>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $recentActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <?php
                        $color = $activityColors[$activity->type] ?? ['bg' => 'bg-gray-500', 'icon' => 'fa-circle'];
                    ?>
                    <div class="activity-timeline">
                        <div class="activity-dot <?php echo e($color['bg']); ?>"></div>
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <div class="w-8 h-8 rounded-lg <?php echo e($color['bg']); ?> bg-opacity-10 flex items-center justify-center">
                                        <i class="fa-solid <?php echo e($color['icon']); ?> text-sm" style="color: inherit;"></i>
                                    </div>
                                    <p class="font-bold text-sm text-gray-800"><?php echo e($activity->title); ?></p>
                                </div>
                                <p class="text-xs text-gray-600 mr-10"><?php echo e($activity->description); ?></p>
                                <p class="text-xs text-gray-400 num-font mr-10 mt-1">
                                    <i class="fa-regular fa-clock ml-1"></i>
                                    <?php echo e($activity->created_at->diffForHumans()); ?>

                                </p>
                            </div>
                        </div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-12">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                        <i class="fa-solid fa-clock-rotate-left text-4xl text-gray-300"></i>
                    </div>
                    <p class="font-bold text-gray-700 mb-1">لا توجد نشاطات</p>
                    <p class="text-sm text-gray-500">ستظهر النشاطات الحديثة هنا</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- التقويم -->
        <div>
            <div class="stat-card">
                <?php
                    $now = \Carbon\Carbon::now();
                    $currentMonthAr = $now->locale('ar')->translatedFormat('F Y');
                    $startOfMonth = $now->copy()->startOfMonth();
                    $startDay = $startOfMonth->dayOfWeek;
                    $daysInMonth = $now->daysInMonth;
                    $today = $now->day;
                ?>
                
                <div class="flex items-center justify-between mb-6">
                    <button class="w-8 h-8 flex items-center justify-center text-gray-400 hover:bg-gray-100 rounded-lg transition">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                    <h3 class="font-bold text-gray-800 num-font"><?php echo e($currentMonthAr); ?></h3>
                    <button class="w-8 h-8 flex items-center justify-center text-gray-400 hover:bg-gray-100 rounded-lg transition">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                </div>

                <div class="grid grid-cols-7 gap-2 text-center mb-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <span class="text-xs text-gray-500 font-bold"><?php echo e(mb_substr($day, 0, 1)); ?></span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                <div class="grid grid-cols-7 gap-2 num-font">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i < $startDay; $i++): ?>
                        <div></div>
                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($day = 1; $day <= $daysInMonth; $day++): ?>
                        <div class="calendar-day <?php echo e($day == $today ? 'active' : ''); ?>">
                            <?php echo e($day); ?>

                        </div>
                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- إحصائيات إضافية -->
            <div class="stat-card mt-6">
                <h3 class="font-bold text-gray-700 mb-4">ملخص سريع</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-gradient-to-r from-teal-50 to-teal-100 rounded-lg">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-percentage text-teal-600"></i>
                            <span class="text-sm text-gray-700">نسبة الحضور</span>
                        </div>
                        <span class="font-bold text-teal-600 num-font">
                            <?php echo e($totalEmployees > 0 ? round(($presentToday / $totalEmployees) * 100) : 0); ?>%
                        </span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-gradient-to-r from-orange-50 to-orange-100 rounded-lg">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-hourglass-half text-orange-600"></i>
                            <span class="text-sm text-gray-700">طلبات معلقة</span>
                        </div>
                        <span class="font-bold text-orange-600 num-font"><?php echo e($pendingLeaveRequests + $pendingDocuments); ?></span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- جدول الموظفين الأحدث -->
    <div class="mt-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">أحدث الموظفين</h3>
                    <p class="text-xs text-gray-500 mt-1">آخر الموظفين المضافين للنظام</p>
                </div>
                <a href="#" class="text-[#00838f] hover:text-[#006064] text-sm font-bold transition">
                    عرض الكل <i class="fa-solid fa-arrow-left mr-1"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-right">
                    <thead class="bg-gray-50/80 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">تعديل</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">الحالة</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">تاريخ الانضمام</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">القسم</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">الوظيفة</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">اسم الموظف</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php
                            $recentEmployees = \App\Models\User::where('company_id', auth()->user()->company_id)
                                ->orderBy('created_at', 'desc')
                                ->limit(5)
                                ->get();
                        ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentEmployees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <tr class="hover:bg-[#f0fdfa] transition-colors group">
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-3 opacity-60 group-hover:opacity-100 transition">
                                    <a href="#" class="text-teal-600 hover:bg-teal-50 p-1.5 rounded-md transition">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <button class="text-red-500 hover:bg-red-50 p-1.5 rounded-md transition">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employee->employment_status == 'active'): ?>
                                <span class="inline-flex px-3 py-1 rounded-full text-[10px] font-bold bg-green-100 text-green-700 border border-green-200">نشط</span>
                                <?php else: ?>
                                <span class="inline-flex px-3 py-1 rounded-full text-[10px] font-bold bg-gray-100 text-gray-700 border border-gray-200">غير نشط</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-500 num-font">
                                <?php echo e($employee->created_at->format('d M Y')); ?>

                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-600 font-medium">
                                <?php echo e($employee->department ?? 'غير محدد'); ?>

                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-bold text-blue-600 bg-blue-50">
                                    <i class="fa-solid fa-briefcase"></i>
                                    <?php echo e($employee->job_title ?? 'موظف'); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <div>
                                        <p class="text-sm font-bold text-gray-900"><?php echo e($employee->name); ?></p>
                                        <p class="text-[10px] text-gray-400 num-font"><?php echo e($employee->email); ?></p>
                                    </div>
                                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-teal-400 to-teal-600 text-white flex items-center justify-center font-bold text-xs">
                                        <?php echo e(strtoupper(mb_substr($employee->name, 0, 2))); ?>

                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fa-solid fa-users text-4xl text-gray-200 mb-3"></i>
                                    <p class="text-sm text-gray-500">لا يوجد موظفين</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between bg-gray-50/50">
                <span class="text-xs text-gray-500 font-bold">عرض 1 إلى <?php echo e($recentEmployees->count()); ?> من أصل <?php echo e($totalEmployees); ?> موظف</span>
                <div class="flex gap-1">
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 hover:border-[#00838f] hover:text-[#00838f] transition shadow-sm">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#00838f] text-white font-bold text-xs shadow-md">1</button>
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 hover:border-[#00838f] hover:text-[#00838f] transition text-xs shadow-sm">2</button>
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 hover:border-[#00838f] hover:text-[#00838f] transition shadow-sm">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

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

            <div class="dash-card h-full flex flex-col">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-gray-700">النشاطات الأخيرة</h3>
                    <span class="text-xs text-gray-500"><?php echo e(\Carbon\Carbon::today()->format('d M Y')); ?></span>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recentActivities->count() > 0): ?>
                <div class="space-y-6 relative border-<?php echo e(app()->getLocale() == 'ar' ? 'r' : 'l'); ?>-2 border-gray-100 <?php echo e(app()->getLocale() == 'ar' ? 'mr-2 pr-4' : 'ml-2 pl-4'); ?> overflow-y-auto" style="max-height: 600px; scrollbar-width: thin; scrollbar-color: #cbd5e1 #f1f5f9;">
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
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/hr/dashboard.blade.php ENDPATH**/ ?>