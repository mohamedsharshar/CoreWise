<?php $__env->startSection('title', __('dashboard.title')); ?>
<?php $__env->startSection('page_title', __('dashboard.welcome') . '، ' . Auth::user()->name); ?>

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
    <!-- DASHBOARD GRID LAYOUT -->
    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6 pb-8">

        <!-- COLUMN 1: Leave Balance, Quick Actions, Attendance -->
        <div class="xl:col-span-1 space-y-6 flex flex-col">

            <!-- Leave Balance -->
            <div class="dash-card relative">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-gray-700"><?php echo e(__('dashboard.leave_balance')); ?></h3>
                    <a href="<?php echo e(route('dashboard.attendance')); ?>" class="text-xs font-bold text-teal-600 hover:underline"><?php echo e(__('dashboard.request_leave')); ?></a>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($leaveBalances): ?>
                <div class="grid grid-cols-2 gap-4">
                    <!-- Sick -->
                    <div class="text-center p-2">
                        <div class="text-2xl mb-1">🤒</div>
                        <p class="text-xs text-gray-500 mb-1"><?php echo e(__('dashboard.sick_leave')); ?></p>
                        <p class="font-bold text-gray-800 num-font text-sm"><?php echo e(number_format($leaveBalances->sick_leave_balance, 1)); ?><span class="text-gray-400 text-[10px]">/<?php echo e(number_format($leaveBalances->sick_leave_total, 1)); ?></span></p>
                        <p class="text-[10px] text-gray-400"><?php echo e(__('dashboard.days')); ?></p>
                    </div>
                    <!-- Annual -->
                    <div class="text-center p-2">
                        <div class="text-2xl mb-1">🏖️</div>
                        <p class="text-xs text-gray-500 mb-1"><?php echo e(__('dashboard.annual_leave')); ?></p>
                        <p class="font-bold text-gray-800 num-font text-sm"><?php echo e(number_format($leaveBalances->annual_leave_balance, 1)); ?><span class="text-gray-400 text-[10px]">/<?php echo e(number_format($leaveBalances->annual_leave_total, 1)); ?></span></p>
                        <p class="text-[10px] text-gray-400"><?php echo e(__('dashboard.days')); ?></p>
                    </div>
                    <!-- Personal -->
                    <div class="text-center p-2 border-t border-gray-50 pt-4">
                        <div class="text-2xl mb-1">👤</div>
                        <p class="text-xs text-gray-500 mb-1"><?php echo e(__('dashboard.personal_leave')); ?></p>
                        <p class="font-bold text-gray-800 num-font text-sm"><?php echo e(number_format($leaveBalances->personal_leave_balance ?? 0, 1)); ?><span class="text-gray-400 text-[10px]">/<?php echo e(number_format($leaveBalances->personal_leave_total ?? 0, 1)); ?></span></p>
                        <p class="text-[10px] text-gray-400"><?php echo e(__('dashboard.days')); ?></p>
                    </div>
                    <!-- Remaining -->
                    <div class="text-center p-2 border-t border-gray-50 pt-4">
                        <div class="text-2xl mb-1">📊</div>
                        <p class="text-xs text-gray-500 mb-1"><?php echo e(__('dashboard.total')); ?></p>
                        <p class="font-bold text-teal-600 num-font text-sm"><?php echo e(number_format($leaveBalances->annual_leave_balance + $leaveBalances->sick_leave_balance, 1)); ?></p>
                        <p class="text-[10px] text-gray-400"><?php echo e(__('dashboard.days')); ?></p>
                    </div>
                </div>
                <?php else: ?>
                <div class="text-center py-8 text-gray-400">
                    <i class="fa-solid fa-calendar-xmark text-3xl mb-2"></i>
                    <p class="text-sm"><?php echo e(__('dashboard.no_leave_balance')); ?></p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Quick Actions -->
            <div class="bg-transparent">
                <h3 class="font-bold text-gray-700 mb-3 px-1"><?php echo e(__('dashboard.quick_actions')); ?></h3>
                <div class="grid grid-cols-2 gap-4">
                    <a href="<?php echo e(route('dashboard.jobs')); ?>" class="quick-action-btn">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 mb-1"><?php echo e(__('dashboard.nav.jobs')); ?></span>
                            <span class="text-xs font-bold text-teal-600"><?php echo e($tasks->count()); ?> <?php echo e(__('dashboard.tasks')); ?></span>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-gray-800 text-white flex items-center justify-center"><i class="fa-solid fa-list-check"></i></div>
                    </a>
                    <a href="<?php echo e(route('dashboard.chat')); ?>" class="quick-action-btn">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 mb-1"><?php echo e(__('dashboard.chat')); ?></span>
                            <span class="text-xs font-bold text-green-600"><?php echo e($unreadMessages); ?> <?php echo e(__('dashboard.unread')); ?></span>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-white border border-gray-300 text-gray-800 flex items-center justify-center"><i class="fa-solid fa-comments"></i></div>
                    </a>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('manage-candidates')): ?>
                    <a href="<?php echo e(route('employee.ats.apply')); ?>" class="quick-action-btn col-span-2">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 mb-1">التقديم على وظيفة</span>
                            <span class="text-xs font-bold text-purple-600">تقدم الآن بسيرتك الذاتية</span>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-purple-600 text-white flex items-center justify-center"><i class="fa-solid fa-briefcase"></i></div>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Attendance -->
            <div class="dash-card flex-1">
                <h3 class="font-bold text-gray-700 mb-4"><?php echo e(__('dashboard.todays_movements')); ?></h3>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayAttendance): ?>
                <div class="space-y-4">
                    <!-- Check In -->
                    <div class="bg-white border border-gray-100 rounded-xl p-4 flex items-center justify-between shadow-sm">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayAttendance->check_out_time): ?>
                            <span class="bg-green-100 text-green-700 px-4 py-1.5 rounded-lg text-xs font-bold"><?php echo e(__('dashboard.completed')); ?></span>
                        <?php else: ?>
                            <a href="<?php echo e(route('dashboard.attendance')); ?>" class="bg-teal-500 text-white px-4 py-1.5 rounded-lg text-xs font-bold hover:bg-teal-600"><?php echo e(__('dashboard.check_out')); ?></a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <div class="text-<?php echo e(app()->getLocale() == 'ar' ? 'left' : 'right'); ?>">
                            <p class="font-bold text-sm text-gray-800"><?php echo e(__('dashboard.check_in')); ?></p>
                            <p class="text-[10px] text-teal-600 mt-1">
                                <span class="num-font"><?php echo e($todayAttendance->check_in_time ? \Carbon\Carbon::parse($todayAttendance->check_in_time)->format('h:i A') : '--:--'); ?></span>
                            </p>
                        </div>
                    </div>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayAttendance->check_out_time): ?>
                    <!-- Check Out -->
                    <div class="bg-white border border-gray-100 rounded-xl p-4 flex items-center justify-between shadow-sm">
                        <span class="bg-gray-100 text-gray-700 px-4 py-1.5 rounded-lg text-xs font-bold"><?php echo e(__('dashboard.completed')); ?></span>
                        <div class="text-<?php echo e(app()->getLocale() == 'ar' ? 'left' : 'right'); ?>">
                            <p class="font-bold text-sm text-gray-800"><?php echo e(__('dashboard.check_out')); ?></p>
                            <p class="text-[10px] text-gray-600 mt-1">
                                <span class="num-font"><?php echo e(\Carbon\Carbon::parse($todayAttendance->check_out_time)->format('h:i A')); ?></span>
                            </p>
                        </div>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-8">
                    <i class="fa-solid fa-clock text-4xl text-gray-200 mb-3"></i>
                    <p class="text-sm text-gray-500 mb-4"><?php echo e(__('dashboard.not_checked_in')); ?></p>
                    <a href="<?php echo e(route('dashboard.attendance')); ?>" class="inline-block bg-teal-500 text-white px-6 py-2 rounded-lg text-sm font-bold hover:bg-teal-600">
                        <?php echo e(__('dashboard.check_in')); ?>

                    </a>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

        </div>

        <!-- COLUMN 2: Today's Tasks -->
        <div class="xl:col-span-2 space-y-6">

            <div class="dash-card h-full">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-gray-700"><?php echo e(__('dashboard.today_tasks')); ?></h3>
                    <span class="text-xs text-gray-500"><?php echo e(\Carbon\Carbon::today()->format('d M Y')); ?></span>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayTasks->count() > 0): ?>
                <div class="space-y-6 relative border-<?php echo e(app()->getLocale() == 'ar' ? 'r' : 'l'); ?>-2 border-gray-100 <?php echo e(app()->getLocale() == 'ar' ? 'mr-2 pr-4' : 'ml-2 pl-4'); ?>">
                    <?php
                        $colors = ['teal-600', 'green-400', 'purple-400', 'orange-400', 'blue-400', 'pink-400'];
                        $colorIndex = 0;
                    ?>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $todayTasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="relative">
                        <div class="absolute top-1.5 <?php echo e(app()->getLocale() == 'ar' ? '-right-[21px]' : '-left-[21px]'); ?> w-3 h-3 bg-<?php echo e($colors[$colorIndex % count($colors)]); ?> rounded-full border-2 border-white ring-1 ring-gray-100"></div>
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <p class="font-bold text-sm text-gray-800"><?php echo e($task->title); ?></p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($task->description): ?>
                                <p class="text-xs text-gray-500 mt-1"><?php echo e(Str::limit($task->description, 50)); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <p class="text-[10px] text-gray-400 num-font mt-1">
                                    <?php echo e(__('dashboard.due')); ?>: <?php echo e(\Carbon\Carbon::parse($task->due_date)->format('h:i A')); ?>

                                </p>
                            </div>
                            <span class="px-2 py-1 text-[10px] font-bold rounded-lg
                                <?php echo e($task->status == 'todo' ? 'bg-gray-100 text-gray-600' : ''); ?>

                                <?php echo e($task->status == 'in_progress' ? 'bg-blue-100 text-blue-600' : ''); ?>

                            ">
                                <?php echo e($task->status == 'todo' ? __('dashboard.todo') : __('dashboard.in_progress')); ?>

                            </span>
                        </div>
                    </div>
                    <?php $colorIndex++; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-12">
                    <i class="fa-solid fa-calendar-check text-5xl text-gray-200 mb-4"></i>
                    <p class="text-sm text-gray-500"><?php echo e(__('dashboard.no_tasks_today')); ?></p>
                    <p class="text-xs text-gray-400 mt-1"><?php echo e(__('dashboard.enjoy_your_day')); ?></p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- COLUMN 3: Calendar & Events -->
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
                    <span class="text-[10px] text-gray-400 font-bold"><?php echo e(__('dashboard.sun')); ?></span>
                    <span class="text-[10px] text-gray-400 font-bold"><?php echo e(__('dashboard.sat')); ?></span>
                    <span class="text-[10px] text-gray-400 font-bold"><?php echo e(__('dashboard.fri')); ?></span>
                    <span class="text-[10px] text-gray-400 font-bold"><?php echo e(__('dashboard.thu')); ?></span>
                    <span class="text-[10px] text-gray-400 font-bold"><?php echo e(__('dashboard.wed')); ?></span>
                    <span class="text-[10px] text-gray-400 font-bold"><?php echo e(__('dashboard.tue')); ?></span>
                    <span class="text-[10px] text-gray-400 font-bold"><?php echo e(__('dashboard.mon')); ?></span>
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
                <h3 class="font-bold text-gray-700 mb-4"><?php echo e(__('dashboard.quick_stats')); ?></h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-teal-50 rounded-lg">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-list-check text-teal-600"></i>
                            <span class="text-sm text-gray-700"><?php echo e(__('dashboard.active_tasks')); ?></span>
                        </div>
                        <span class="font-bold text-teal-600 num-font"><?php echo e($tasks->count()); ?></span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-bell text-blue-600"></i>
                            <span class="text-sm text-gray-700"><?php echo e(__('dashboard.notifications')); ?></span>
                        </div>
                        <span class="font-bold text-blue-600 num-font"><?php echo e($unreadNotifications); ?></span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-comments text-green-600"></i>
                            <span class="text-sm text-gray-700"><?php echo e(__('dashboard.messages')); ?></span>
                        </div>
                        <span class="font-bold text-green-600 num-font"><?php echo e($unreadMessages); ?></span>
                    </div>
                </div>
            </div>

        </div>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/dashboard/index.blade.php ENDPATH**/ ?>