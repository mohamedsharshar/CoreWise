

<?php $__env->startSection('title', __('attendance.title')); ?>
<?php $__env->startSection('page_title', __('attendance.title')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .clock-display {
        font-family: 'Courier New', monospace;
        font-size: 3rem;
        font-weight: bold;
        color: #00838f;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .status-present {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-late {
        background: #fed7aa;
        color: #92400e;
    }
    
    .status-absent {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .status-half_day {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .status-full_day {
        background: #d1fae5;
        color: #065f46;
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }
    
    .pulse-animation {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }
    
    #live-hours {
        transition: all 0.3s ease;
    }
    
    #live-hours span {
        display: inline-block;
        min-width: 30px;
        text-align: center;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto">
    
    
    <div class="bg-gradient-to-r from-teal-50 via-blue-50 to-purple-50 rounded-3xl p-8 mb-6 shadow-sm">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="text-center md:text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?>">
                <h1 class="text-3xl font-bold text-[#00838f] mb-2"><?php echo e(__('attendance.title')); ?></h1>
                <p class="text-gray-600"><?php echo e(__('attendance.subtitle')); ?></p>
            </div>
            
            <div class="text-center">
                <p class="text-sm text-gray-600 mb-2"><?php echo e(__('attendance.current_time')); ?></p>
                <div class="clock-display" id="current-time">--:--:--</div>
                <p class="text-sm text-gray-500 mt-2" id="current-date"></p>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-3xl shadow-lg p-8 mb-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fa-solid fa-umbrella-beach text-[#00838f] <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                <?php echo e(__('dashboard.leave_balance')); ?>

            </h2>
            <button onclick="openLeaveRequestModal()" class="px-6 py-3 bg-[#00838f] text-white rounded-xl font-semibold hover:bg-[#006064] transition shadow-lg hover:shadow-xl">
                <i class="fa-solid fa-plus <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                <?php echo e(__('dashboard.request_leave')); ?>

            </button>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <div class="relative overflow-hidden rounded-2xl p-6 bg-gradient-to-br from-green-50 to-emerald-50 border-2 border-green-200">
                <div class="absolute top-0 <?php echo e(app()->getLocale() == 'ar' ? 'left' : 'right'); ?>-0 w-32 h-32 bg-green-200 rounded-full -<?php echo e(app()->getLocale() == 'ar' ? 'translate-x' : 'translate-x'); ?>-16 -translate-y-16 opacity-20"></div>
                <div class="relative">
                    <div class="text-4xl mb-3">🏝️</div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-2"><?php echo e(__('dashboard.annual_leave')); ?></h3>
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-bold text-green-700"><?php echo e(number_format($leaveBalance->getRemaining('annual'), 1)); ?></span>
                        <span class="text-lg text-gray-500">/<?php echo e(number_format($leaveBalance->annual_leave, 1)); ?></span>
                    </div>
                    <p class="text-xs text-gray-500 mt-2"><?php echo e(__('dashboard.day')); ?></p>
                </div>
            </div>
            
            
            <div class="relative overflow-hidden rounded-2xl p-6 bg-gradient-to-br from-red-50 to-pink-50 border-2 border-red-200">
                <div class="absolute top-0 <?php echo e(app()->getLocale() == 'ar' ? 'left' : 'right'); ?>-0 w-32 h-32 bg-red-200 rounded-full -<?php echo e(app()->getLocale() == 'ar' ? 'translate-x' : 'translate-x'); ?>-16 -translate-y-16 opacity-20"></div>
                <div class="relative">
                    <div class="text-4xl mb-3">🤒</div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-2"><?php echo e(__('dashboard.sick_leave')); ?></h3>
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-bold text-red-700"><?php echo e(number_format($leaveBalance->getRemaining('sick'), 1)); ?></span>
                        <span class="text-lg text-gray-500">/<?php echo e(number_format($leaveBalance->sick_leave, 1)); ?></span>
                    </div>
                    <p class="text-xs text-gray-500 mt-2"><?php echo e(__('dashboard.day')); ?></p>
                </div>
            </div>
            
            
            <div class="relative overflow-hidden rounded-2xl p-6 bg-gradient-to-br from-blue-50 to-cyan-50 border-2 border-blue-200">
                <div class="absolute top-0 <?php echo e(app()->getLocale() == 'ar' ? 'left' : 'right'); ?>-0 w-32 h-32 bg-blue-200 rounded-full -<?php echo e(app()->getLocale() == 'ar' ? 'translate-x' : 'translate-x'); ?>-16 -translate-y-16 opacity-20"></div>
                <div class="relative">
                    <div class="text-4xl mb-3">🏠</div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-2"><?php echo e(__('dashboard.personal_leave')); ?></h3>
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-bold text-blue-700"><?php echo e(number_format($leaveBalance->getRemaining('personal'), 1)); ?></span>
                        <span class="text-lg text-gray-500">/<?php echo e(number_format($leaveBalance->personal_leave, 1)); ?></span>
                    </div>
                    <p class="text-xs text-gray-500 mt-2"><?php echo e(__('dashboard.day')); ?></p>
                </div>
            </div>
            
            
            <div class="relative overflow-hidden rounded-2xl p-6 bg-gradient-to-br from-purple-50 to-indigo-50 border-2 border-purple-200">
                <div class="absolute top-0 <?php echo e(app()->getLocale() == 'ar' ? 'left' : 'right'); ?>-0 w-32 h-32 bg-purple-200 rounded-full -<?php echo e(app()->getLocale() == 'ar' ? 'translate-x' : 'translate-x'); ?>-16 -translate-y-16 opacity-20"></div>
                <div class="relative">
                    <div class="text-4xl mb-3">✈️</div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-2"><?php echo e(__('dashboard.travel_hours')); ?></h3>
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-bold text-purple-700"><?php echo e(number_format($leaveBalance->getRemaining('travel'), 1)); ?></span>
                        <span class="text-lg text-gray-500">/<?php echo e(number_format($leaveBalance->travel_allowance, 1)); ?></span>
                    </div>
                    <p class="text-xs text-gray-500 mt-2"><?php echo e(__('dashboard.day')); ?></p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        
        
        <div class="lg:col-span-2 bg-white rounded-3xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6"><?php echo e(__('attendance.todays_status')); ?></h2>
            
            
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('attendance-manager');

$key = null;
$__componentSlots = [];

$key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-1818194058-0', $key);

$__html = app('livewire')->mount($__name, $__params, $key, $__componentSlots);

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
        </div>
        
        
        <div class="bg-white rounded-3xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4"><?php echo e(__('attendance.monthly_statistics')); ?></h3>
            
            <div class="space-y-4">
                <div class="stat-card border-<?php echo e(app()->getLocale() == 'ar' ? 'r' : 'l'); ?>-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600"><?php echo e(__('attendance.present_days')); ?></p>
                            <p class="text-3xl font-bold text-green-600"><?php echo e($monthStats['present_days']); ?></p>
                        </div>
                        <i class="fa-solid fa-check-circle text-4xl text-green-500 opacity-20"></i>
                    </div>
                </div>
                
                <div class="stat-card border-<?php echo e(app()->getLocale() == 'ar' ? 'r' : 'l'); ?>-4 border-emerald-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600"><?php echo e(__('attendance.full_days')); ?></p>
                            <p class="text-3xl font-bold text-emerald-600"><?php echo e($monthStats['full_days']); ?></p>
                        </div>
                        <i class="fa-solid fa-calendar-check text-4xl text-emerald-500 opacity-20"></i>
                    </div>
                </div>
                
                <div class="stat-card border-<?php echo e(app()->getLocale() == 'ar' ? 'r' : 'l'); ?>-4 border-sky-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600"><?php echo e(__('attendance.half_days')); ?></p>
                            <p class="text-3xl font-bold text-sky-600"><?php echo e($monthStats['half_days']); ?></p>
                        </div>
                        <i class="fa-solid fa-calendar-day text-4xl text-sky-500 opacity-20"></i>
                    </div>
                </div>
                
                <div class="stat-card border-<?php echo e(app()->getLocale() == 'ar' ? 'r' : 'l'); ?>-4 border-amber-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600"><?php echo e(__('attendance.late_days')); ?></p>
                            <p class="text-3xl font-bold text-amber-600"><?php echo e($monthStats['late_days']); ?></p>
                        </div>
                        <i class="fa-solid fa-clock text-4xl text-amber-500 opacity-20"></i>
                    </div>
                </div>
                
                <div class="stat-card border-<?php echo e(app()->getLocale() == 'ar' ? 'r' : 'l'); ?>-4 border-red-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600"><?php echo e(__('attendance.absent_days')); ?></p>
                            <p class="text-3xl font-bold text-red-600"><?php echo e($monthStats['absent_days']); ?></p>
                        </div>
                        <i class="fa-solid fa-times-circle text-4xl text-red-500 opacity-20"></i>
                    </div>
                </div>
                
                <div class="stat-card border-<?php echo e(app()->getLocale() == 'ar' ? 'r' : 'l'); ?>-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600"><?php echo e(__('attendance.total_hours')); ?></p>
                            <p class="text-2xl font-bold text-blue-600"><?php echo e(number_format($monthStats['total_hours'], 1)); ?>h</p>
                        </div>
                        <i class="fa-solid fa-business-time text-4xl text-blue-500 opacity-20"></i>
                    </div>
                </div>
                
                <div class="stat-card border-<?php echo e(app()->getLocale() == 'ar' ? 'r' : 'l'); ?>-4 border-purple-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600"><?php echo e(__('attendance.logged_time')); ?></p>
                            <p class="text-2xl font-bold text-purple-600"><?php echo e(number_format($monthStats['total_logged_hours'], 1)); ?>h</p>
                        </div>
                        <i class="fa-solid fa-clock-rotate-left text-4xl text-purple-500 opacity-20"></i>
                    </div>
                </div>
                
                <div class="stat-card border-<?php echo e(app()->getLocale() == 'ar' ? 'r' : 'l'); ?>-4 border-orange-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600"><?php echo e(__('attendance.bonus_hours')); ?></p>
                            <p class="text-2xl font-bold text-orange-600"><?php echo e(number_format($monthStats['bonus_hours'], 1)); ?>h</p>
                        </div>
                        <i class="fa-solid fa-star text-4xl text-orange-500 opacity-20"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-3xl shadow-lg p-8">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-800"><?php echo e(__('attendance.recent_attendance')); ?></h3>
            <a href="<?php echo e(route('dashboard.attendance.all')); ?>" class="px-4 py-2 text-[#00838f] hover:bg-[#00838f] hover:text-white rounded-lg transition font-semibold border-2 border-[#00838f]">
                <?php echo e(__('attendance.view_all')); ?>

            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2 border-gray-200">
                        <th class="text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> py-3 px-4 font-semibold text-gray-700"><?php echo e(__('attendance.date')); ?></th>
                        <th class="text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> py-3 px-4 font-semibold text-gray-700"><?php echo e(__('attendance.check_in_time')); ?></th>
                        <th class="text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> py-3 px-4 font-semibold text-gray-700"><?php echo e(__('attendance.check_out_time')); ?></th>
                        <th class="text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> py-3 px-4 font-semibold text-gray-700"><?php echo e(__('attendance.hours_worked')); ?></th>
                        <th class="text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> py-3 px-4 font-semibold text-gray-700"><?php echo e(__('attendance.logged_time')); ?></th>
                        <th class="text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> py-3 px-4 font-semibold text-gray-700"><?php echo e(__('attendance.status')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentAttendance->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                            <td class="py-4 px-4">
                                <span class="font-semibold"><?php echo e($record->date->format('d M Y')); ?></span>
                                <br>
                                <span class="text-sm text-gray-500"><?php echo e($record->date->format('l')); ?></span>
                            </td>
                            <td class="py-4 px-4">
                                <?php echo e($record->check_in_time ? $record->check_in_time->format('h:i A') : '--:--'); ?>

                            </td>
                            <td class="py-4 px-4">
                                <?php echo e($record->check_out_time ? $record->check_out_time->format('h:i A') : '--:--'); ?>

                            </td>
                            <td class="py-4 px-4">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($record->total_hours): ?>
                                    <span class="font-semibold text-blue-600">
                                        <?php echo e(floor($record->total_hours)); ?>h <?php echo e(round(($record->total_hours - floor($record->total_hours)) * 60)); ?>m
                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-400">--</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="py-4 px-4">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($record->logged_time_seconds) && $record->logged_time_seconds > 0): ?>
                                    <span class="font-semibold text-purple-600">
                                        <?php echo e(floor($record->logged_time_seconds / 3600)); ?>h <?php echo e(floor(($record->logged_time_seconds % 3600) / 60)); ?>m
                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-400">--</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="py-4 px-4">
                                <span class="status-badge status-<?php echo e($record->status); ?>">
                                    <?php echo e(__('attendance.' . $record->status)); ?>

                                </span>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400">
                                <i class="fa-solid fa-calendar-xmark text-5xl mb-3 opacity-20"></i>
                                <p><?php echo e(__('attendance.no_records')); ?></p>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <div id="loading-overlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 text-center max-w-sm">
            <div class="spinner mx-auto mb-4 w-12 h-12 border-4 border-gray-200 border-t-[#00838f] rounded-full animate-spin"></div>
            <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo e(__('attendance.processing')); ?></h3>
            <p class="text-gray-600" id="loading-message"></p>
        </div>
    </div>

    
    <div id="leave-request-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            
            <div class="bg-gradient-to-r from-[#00838f] to-[#006064] text-white p-6 rounded-t-3xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-calendar-days text-2xl" style="color: #0A6270;"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold"><?php echo e(__('dashboard.request_leave')); ?></h3>
                            <p class="text-sm text-white text-opacity-80"><?php echo e(__('attendance.fill_leave_details')); ?></p>
                        </div>
                    </div>
                    <button onclick="closeLeaveRequestModal()" class="w-10 h-10 bg-white bg-opacity-20 hover:bg-opacity-30 rounded-xl transition">
                        <i class="fa-solid fa-times text-xl" style="color: #0A6270;"></i>
                    </button>
                </div>
            </div>

            
            <form id="leave-request-form" class="p-6 space-y-6">
                <?php echo csrf_field(); ?>
                
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fa-solid fa-list <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>" style="color: #0A6270;"></i>
                        <?php echo e(__('attendance.leave_type')); ?>

                    </label>
                    <select name="leave_type" id="leave_type" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#00838f] focus:ring-2 focus:ring-[#00838f] focus:ring-opacity-20 transition">
                        <option value=""><?php echo e(__('attendance.select_leave_type')); ?></option>
                        <option value="annual">🏝️ <?php echo e(__('dashboard.annual_leave')); ?> (<?php echo e(number_format($leaveBalance->getRemaining('annual'), 1)); ?> <?php echo e(__('dashboard.day')); ?>)</option>
                        <option value="sick">🤒 <?php echo e(__('dashboard.sick_leave')); ?> (<?php echo e(number_format($leaveBalance->getRemaining('sick'), 1)); ?> <?php echo e(__('dashboard.day')); ?>)</option>
                        <option value="personal">🏠 <?php echo e(__('dashboard.personal_leave')); ?> (<?php echo e(number_format($leaveBalance->getRemaining('personal'), 1)); ?> <?php echo e(__('dashboard.day')); ?>)</option>
                        <option value="travel">✈️ <?php echo e(__('dashboard.travel_hours')); ?> (<?php echo e(number_format($leaveBalance->getRemaining('travel'), 1)); ?> <?php echo e(__('dashboard.day')); ?>)</option>
                    </select>
                </div>

                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fa-solid fa-calendar-day <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>" style="color: #0A6270;"></i>
                            <?php echo e(__('attendance.start_date')); ?>

                        </label>
                        <input type="date" name="start_date" id="start_date" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#00838f] focus:ring-2 focus:ring-[#00838f] focus:ring-opacity-20 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fa-solid fa-calendar-check <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>" style="color: #0A6270;"></i>
                            <?php echo e(__('attendance.end_date')); ?>

                        </label>
                        <input type="date" name="end_date" id="end_date" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#00838f] focus:ring-2 focus:ring-[#00838f] focus:ring-opacity-20 transition">
                    </div>
                </div>

                
                <div id="duration-display" class="hidden p-4 bg-blue-50 rounded-xl border-2 border-blue-200">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-clock text-2xl" style="color: #0A6270;"></i>
                        <div>
                            <p class="text-sm text-gray-600"><?php echo e(__('attendance.total_days')); ?></p>
                            <p class="text-2xl font-bold text-blue-600"><span id="total-days">0</span> <?php echo e(__('dashboard.day')); ?></p>
                        </div>
                    </div>
                </div>

                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fa-solid fa-message <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>" style="color: #0A6270;"></i>
                        <?php echo e(__('attendance.reason')); ?>

                    </label>
                    <textarea name="reason" id="reason" rows="4" required placeholder="<?php echo e(__('attendance.reason_placeholder')); ?>" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#00838f] focus:ring-2 focus:ring-[#00838f] focus:ring-opacity-20 transition resize-none"></textarea>
                </div>

                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fa-solid fa-paperclip <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>" style="color: #0A6270;"></i>
                        <?php echo e(__('attendance.attachment')); ?> <span class="text-gray-400 font-normal">(<?php echo e(__('attendance.optional')); ?>)</span>
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-[#00838f] transition cursor-pointer" onclick="document.getElementById('attachment').click()">
                        <i class="fa-solid fa-cloud-arrow-up text-4xl mb-2" style="color: #0A6270;"></i>
                        <p class="text-sm text-gray-600"><?php echo e(__('attendance.click_to_upload')); ?></p>
                        <p class="text-xs text-gray-400 mt-1">PDF, JPG, PNG (<?php echo e(__('attendance.max_5mb')); ?>)</p>
                        <input type="file" name="attachment" id="attachment" accept=".pdf,.jpg,.jpeg,.png" class="hidden">
                    </div>
                    <p id="file-name" class="text-sm text-gray-600 mt-2 hidden"></p>
                </div>

                
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeLeaveRequestModal()" class="flex-1 px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition">
                        <i class="fa-solid fa-times <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('attendance.cancel')); ?>

                    </button>
                    <button type="submit" class="flex-1 px-6 py-3 bg-[#00838f] text-white rounded-xl font-semibold hover:bg-[#006064] transition shadow-lg hover:shadow-xl">
                        <i class="fa-solid fa-paper-plane <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('attendance.submit_request')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Update clock every second
function updateClock() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('<?php echo e(app()->getLocale()); ?>', { 
        hour: '2-digit', 
        minute: '2-digit', 
        second: '2-digit',
        hour12: true 
    });
    const dateString = now.toLocaleDateString('<?php echo e(app()->getLocale()); ?>', { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
    
    document.getElementById('current-time').textContent = timeString;
    document.getElementById('current-date').textContent = dateString;
}

updateClock();
setInterval(updateClock, 1000);

// Leave Request Modal Functions
function openLeaveRequestModal() {
    document.getElementById('leave-request-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeLeaveRequestModal() {
    document.getElementById('leave-request-modal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    document.getElementById('leave-request-form').reset();
    document.getElementById('duration-display').classList.add('hidden');
    document.getElementById('file-name').classList.add('hidden');
}

// Calculate duration when dates change
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const attachmentInput = document.getElementById('attachment');
    
    if (startDateInput && endDateInput) {
        startDateInput.addEventListener('change', calculateDuration);
        endDateInput.addEventListener('change', calculateDuration);
    }
    
    if (attachmentInput) {
        attachmentInput.addEventListener('change', function() {
            const fileName = document.getElementById('file-name');
            if (this.files.length > 0) {
                fileName.textContent = '📎 ' + this.files[0].name;
                fileName.classList.remove('hidden');
            } else {
                fileName.classList.add('hidden');
            }
        });
    }
});

function calculateDuration() {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    
    if (startDate && endDate) {
        const start = new Date(startDate);
        const end = new Date(endDate);
        
        if (end >= start) {
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            
            document.getElementById('total-days').textContent = diffDays;
            document.getElementById('duration-display').classList.remove('hidden');
        } else {
            document.getElementById('duration-display').classList.add('hidden');
        }
    }
}

// Submit Leave Request
document.getElementById('leave-request-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const loadingOverlay = document.getElementById('loading-overlay');
    const loadingMessage = document.getElementById('loading-message');
    
    loadingMessage.textContent = '<?php echo e(__("attendance.submitting_request")); ?>...';
    loadingOverlay.classList.remove('hidden');
    
    try {
        const response = await fetch('<?php echo e(route("dashboard.attendance.leave.request")); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            closeLeaveRequestModal();
            setTimeout(() => window.location.reload(), 1000);
        }
        
    } catch (error) {
        console.error('Error:', error);
    } finally {
        loadingOverlay.classList.add('hidden');
    }
});

// Close modal on outside click
document.getElementById('leave-request-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeLeaveRequestModal();
    }
});

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLeaveRequestModal();
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/attendance/index.blade.php ENDPATH**/ ?>