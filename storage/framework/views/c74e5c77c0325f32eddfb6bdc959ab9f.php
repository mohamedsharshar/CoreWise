

<?php $__env->startSection('title', __('attendance.title')); ?>
<?php $__env->startSection('page_title', __('attendance.title')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .attendance-page {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
        width: 100%;
    }

    .attendance-hero-grid {
        display: grid;
        gap: 1.25rem;
        align-items: start;
    }

    @media (min-width: 1280px) {
        .attendance-hero-grid {
            grid-template-columns: minmax(0, 1.45fr) minmax(340px, 0.95fr);
            direction: ltr;
        }

        .attendance-hero-grid > * {
            min-width: 0;
            direction: rtl;
        }
    }

    .clock-display {
        font-family: 'Courier New', monospace;
        font-size: clamp(2.25rem, 3vw, 3.5rem);
        font-weight: bold;
        color: #00838f;
        letter-spacing: 0.08em;
        line-height: 1;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .status-present { background: #d1fae5; color: #065f46; }
    .status-late { background: #fed7aa; color: #92400e; }
    .status-absent { background: #fee2e2; color: #991b1b; }
    .status-partial { background: #ede9fe; color: #6d28d9; }
    .status-half_day { background: #dbeafe; color: #1e40af; }
    .status-full_day { background: #d1fae5; color: #065f46; }
    
    .stat-card {
        background: linear-gradient(180deg, #ffffff 0%, #f8fbfd 100%);
        border-radius: 18px;
        padding: 16px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06);
        transition: all 0.2s ease;
        height: 100%;
        border: 1px solid rgba(226, 232, 240, 0.9);
    }
    
    .stat-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    }
    
    .compact-card {
        background: white;
        border-radius: 24px;
        padding: clamp(1rem, 1.6vw, 1.5rem);
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.07);
        border: 1px solid rgba(226, 232, 240, 0.7);
    }

    .compact-card--dense {
        padding: 1.25rem;
    }

    .leave-mini-card {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        padding: 0.95rem 1rem;
        border-radius: 18px;
        border: 1px solid transparent;
    }

    .attendance-details summary {
        list-style: none;
    }

    .attendance-details summary::-webkit-details-marker {
        display: none;
    }

    .attendance-details[open] .details-chevron {
        transform: rotate(180deg);
    }

    .details-chevron {
        transition: transform 0.2s ease;
    }

    .attendance-table-wrap {
        max-height: 360px;
        overflow: auto;
    }

    @media (max-width: 1280px) {
        .attendance-table-wrap {
            max-height: none;
        }
    }

    @media (max-width: 768px) {
        .compact-card--dense {
            padding: 1rem;
        }

        .leave-mini-card {
            align-items: flex-start;
        }
    }

    .animate-slideIn {
        animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(<?php echo e(app()->getLocale() == 'ar' ? '-' : ''); ?>100px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="attendance-page max-w-[1500px] mx-auto">

    <div class="attendance-hero-grid">

        <div class="compact-card compact-card--dense min-w-0">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between mb-5">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800"><?php echo e(__('attendance.todays_status')); ?></h2>
                    <p class="text-sm text-gray-500 mt-1">
                        <?php echo e(__('attendance.work_schedule')); ?>:
                        <span class="num-font font-semibold text-gray-700"><?php echo e($workStartTime); ?> - <?php echo e($workEndTime); ?></span>
                    </p>
                </div>
                <button onclick="openLeaveRequestModal()" class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#00838f] text-white rounded-2xl font-semibold hover:bg-[#006064] transition shadow-md whitespace-nowrap">
                    <i class="fa-solid fa-plus"></i>
                    <?php echo e(__('dashboard.request_leave')); ?>

                </button>
            </div>

            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('attendance-manager');

$key = null;
$__componentSlots = [];

$key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-1767574600-0', $key);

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

        <div class="grid grid-cols-1 gap-5 min-w-0">
            <div class="compact-card compact-card--dense bg-gradient-to-br from-white to-slate-50">
                <div class="h-full grid grid-cols-1 gap-4 content-start">
                    <div class="min-w-0">
                        <p class="text-sm text-gray-500 mb-3"><?php echo e(__('attendance.current_time')); ?></p>
                        <div class="clock-display num-font" id="current-time">--:--:--</div>
                        <p class="text-xs text-gray-400 mt-2" id="current-date"></p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 min-w-0">
                        <div class="rounded-2xl border border-slate-200 bg-white/90 px-4 py-3">
                            <p class="text-xs text-gray-500 mb-1"><?php echo e(__('attendance.start_time')); ?></p>
                            <p class="text-lg font-bold text-slate-800 num-font"><?php echo e($workStartTime); ?></p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-white/90 px-4 py-3">
                            <p class="text-xs text-gray-500 mb-1"><?php echo e(__('attendance.end_time')); ?></p>
                            <p class="text-lg font-bold text-slate-800 num-font"><?php echo e($workEndTime); ?></p>
                        </div>
                        <div class="col-span-2 rounded-2xl border border-teal-100 bg-teal-50 px-4 py-3 text-sm text-teal-800">
                            <div class="flex items-center gap-2 font-semibold">
                                <i class="fa-solid fa-calendar-day"></i>
                                <?php echo e(__('attendance.today')); ?>

                            </div>
                            <p class="mt-1 text-xs text-teal-700"><?php echo e(now()->translatedFormat('l d F Y')); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="compact-card compact-card--dense">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h3 class="text-lg font-bold text-gray-800">
                        <i class="fa-solid fa-umbrella-beach text-[#00838f] <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('dashboard.leave_balance')); ?>

                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="leave-mini-card bg-green-50 border-green-200">
                        <div class="w-11 h-11 rounded-2xl bg-white text-green-600 flex items-center justify-center text-lg shadow-sm">
                            <i class="fa-solid fa-umbrella-beach"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-gray-600 font-semibold"><?php echo e(__('dashboard.annual_leave')); ?></p>
                            <div class="flex items-end justify-between gap-3 mt-1">
                                <p class="text-2xl font-bold text-green-700 num-font"><?php echo e(number_format($leaveBalance->getRemaining('annual'), 1)); ?></p>
                                <p class="text-xs text-gray-500">/<?php echo e(number_format($leaveBalance->annual_leave, 1)); ?> <?php echo e(__('dashboard.day')); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="leave-mini-card bg-red-50 border-red-200">
                        <div class="w-11 h-11 rounded-2xl bg-white text-red-600 flex items-center justify-center text-lg shadow-sm">
                            <i class="fa-solid fa-notes-medical"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-gray-600 font-semibold"><?php echo e(__('dashboard.sick_leave')); ?></p>
                            <div class="flex items-end justify-between gap-3 mt-1">
                                <p class="text-2xl font-bold text-red-700 num-font"><?php echo e(number_format($leaveBalance->getRemaining('sick'), 1)); ?></p>
                                <p class="text-xs text-gray-500">/<?php echo e(number_format($leaveBalance->sick_leave, 1)); ?> <?php echo e(__('dashboard.day')); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="leave-mini-card bg-blue-50 border-blue-200">
                        <div class="w-11 h-11 rounded-2xl bg-white text-blue-600 flex items-center justify-center text-lg shadow-sm">
                            <i class="fa-solid fa-house"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-gray-600 font-semibold"><?php echo e(__('dashboard.personal_leave')); ?></p>
                            <div class="flex items-end justify-between gap-3 mt-1">
                                <p class="text-2xl font-bold text-blue-700 num-font"><?php echo e(number_format($leaveBalance->getRemaining('personal'), 1)); ?></p>
                                <p class="text-xs text-gray-500">/<?php echo e(number_format($leaveBalance->personal_leave, 1)); ?> <?php echo e(__('dashboard.day')); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="leave-mini-card bg-purple-50 border-purple-200">
                        <div class="w-11 h-11 rounded-2xl bg-white text-purple-600 flex items-center justify-center text-lg shadow-sm">
                            <i class="fa-solid fa-plane-departure"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-gray-600 font-semibold"><?php echo e(__('dashboard.travel_hours')); ?></p>
                            <div class="flex items-end justify-between gap-3 mt-1">
                                <p class="text-2xl font-bold text-purple-700 num-font"><?php echo e(number_format($leaveBalance->getRemaining('travel'), 1)); ?></p>
                                <p class="text-xs text-gray-500">/<?php echo e(number_format($leaveBalance->travel_allowance, 1)); ?> <?php echo e(__('dashboard.day')); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="attendance-cancel-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4 animate-fadeIn" onclick="if (event.target === this) closeAttendanceCancelModal()">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full transform transition-all animate-scaleIn" onclick="event.stopPropagation()">
            <div class="bg-gradient-to-r from-amber-500 to-orange-500 text-black p-6 rounded-t-3xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-exclamation-triangle text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold"><?php echo e(__('attendance.cancel_checkout')); ?></h3>
                            <p class="text-sm text-black text-opacity-80"><?php echo e(__('attendance.cancel_checkout_confirm')); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="bg-amber-50 border-2 border-amber-200 rounded-xl p-4 mb-6">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-info-circle text-2xl text-amber-600 mt-1"></i>
                        <div class="flex-1">
                            <p class="text-amber-800 font-semibold mb-2"><?php echo e(__('attendance.cancel_checkout_info_title')); ?></p>
                            <ul class="text-sm text-amber-700 space-y-1">
                                <li><i class="fa-solid fa-circle text-[6px] me-2"></i><?php echo e(__('attendance.cancel_checkout_info_1')); ?></li>
                                <li><i class="fa-solid fa-circle text-[6px] me-2"></i><?php echo e(__('attendance.cancel_checkout_info_2')); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="closeAttendanceCancelModal()" class="flex-1 px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition">
                        <i class="fa-solid fa-times <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('attendance.cancel')); ?>

                    </button>
                    <button type="button" id="attendance-cancel-confirm-btn" onclick="submitAttendanceCancelCheckout()" class="flex-1 px-6 py-3 bg-amber-500 text-black rounded-xl font-semibold hover:bg-amber-600 transition shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                        <span id="attendance-cancel-confirm-text">
                            <i class="fa-solid fa-check <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                            <?php echo e(__('attendance.confirm')); ?>

                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="compact-card compact-card--dense">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between mb-4">
            <div>
                <h3 class="text-xl font-bold text-gray-800"><?php echo e(__('attendance.monthly_statistics')); ?></h3>
                <p class="text-sm text-gray-500"><?php echo e(now()->translatedFormat('F Y')); ?></p>
            </div>
            <span class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-slate-100 text-slate-700 text-sm font-semibold">
                <i class="fa-solid fa-chart-line text-[#00838f]"></i>
                <?php echo e(__('attendance.metrics')); ?>

            </span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3">
            <div class="stat-card">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs text-gray-600 mb-1"><?php echo e(__('attendance.present_days')); ?></p>
                        <p class="text-2xl font-bold text-green-600 num-font"><?php echo e($monthStats['present_days']); ?></p>
                    </div>
                    <i class="fa-solid fa-check-circle text-3xl text-green-500 opacity-20"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs text-gray-600 mb-1"><?php echo e(__('attendance.full_days')); ?></p>
                        <p class="text-2xl font-bold text-emerald-600 num-font"><?php echo e($monthStats['full_days']); ?></p>
                    </div>
                    <i class="fa-solid fa-calendar-check text-3xl text-emerald-500 opacity-20"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs text-gray-600 mb-1"><?php echo e(__('attendance.half_days')); ?></p>
                        <p class="text-2xl font-bold text-sky-600 num-font"><?php echo e($monthStats['half_days']); ?></p>
                    </div>
                    <i class="fa-solid fa-calendar-day text-3xl text-sky-500 opacity-20"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs text-gray-600 mb-1"><?php echo e(__('attendance.late_days')); ?></p>
                        <p class="text-2xl font-bold text-amber-600 num-font"><?php echo e($monthStats['late_days']); ?></p>
                    </div>
                    <i class="fa-solid fa-clock text-3xl text-amber-500 opacity-20"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs text-gray-600 mb-1"><?php echo e(__('attendance.absent_days')); ?></p>
                        <p class="text-2xl font-bold text-red-600 num-font"><?php echo e($monthStats['absent_days']); ?></p>
                    </div>
                    <i class="fa-solid fa-times-circle text-3xl text-red-500 opacity-20"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs text-gray-600 mb-1"><?php echo e(__('attendance.total_hours')); ?></p>
                        <p class="text-2xl font-bold text-blue-600 num-font"><?php echo e(number_format($monthStats['total_hours'], 1)); ?>h</p>
                    </div>
                    <i class="fa-solid fa-business-time text-3xl text-blue-500 opacity-20"></i>
                </div>
            </div>
        </div>

        <details class="attendance-details mt-4 rounded-2xl border border-slate-200 bg-slate-50/80">
            <summary class="flex cursor-pointer items-center justify-between gap-3 px-4 py-3 text-sm font-semibold text-slate-700">
                <span class="inline-flex items-center gap-2">
                    <i class="fa-solid fa-sliders text-[#00838f]"></i>
                    <?php echo e(__('attendance.metrics')); ?>

                </span>
                <i class="fa-solid fa-chevron-down details-chevron"></i>
            </summary>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-3 px-4 pb-4">
                <div class="stat-card">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs text-gray-600 mb-1"><?php echo e(__('attendance.bonus_hours')); ?></p>
                            <p class="text-xl font-bold text-orange-600 num-font"><?php echo e(number_format($monthStats['bonus_hours'], 1)); ?>h</p>
                        </div>
                        <i class="fa-solid fa-star text-3xl text-orange-500 opacity-20"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs text-gray-600 mb-1"><?php echo e(__('attendance.total_late_time')); ?></p>
                            <p class="text-xl font-bold text-red-600 num-font"><?php echo e(floor($monthStats['total_late_minutes'] / 60)); ?>h <?php echo e($monthStats['total_late_minutes'] % 60); ?>m</p>
                            <p class="text-[10px] text-gray-500 mt-1"><?php echo e($monthStats['late_days_count']); ?> <?php echo e(__('attendance.days')); ?></p>
                        </div>
                        <i class="fa-solid fa-hourglass-half text-3xl text-red-500 opacity-20"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs text-gray-600 mb-1"><?php echo e(__('attendance.total_early_leave')); ?></p>
                            <p class="text-xl font-bold text-yellow-600 num-font"><?php echo e(floor($monthStats['total_early_leave_minutes'] / 60)); ?>h <?php echo e($monthStats['total_early_leave_minutes'] % 60); ?>m</p>
                            <p class="text-[10px] text-gray-500 mt-1"><?php echo e($monthStats['early_leave_days_count']); ?> <?php echo e(__('attendance.days')); ?></p>
                        </div>
                        <i class="fa-solid fa-door-open text-3xl text-yellow-500 opacity-20"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs text-gray-600 mb-1"><?php echo e(__('attendance.partial_days')); ?></p>
                            <p class="text-xl font-bold text-violet-600 num-font"><?php echo e($monthStats['partial_days']); ?></p>
                            <p class="text-[10px] text-gray-500 mt-1"><?php echo e(__('attendance.days')); ?></p>
                        </div>
                        <i class="fa-solid fa-stopwatch-20 text-3xl text-violet-500 opacity-20"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs text-gray-600 mb-1"><?php echo e(__('attendance.total_overtime')); ?></p>
                            <p class="text-xl font-bold text-teal-600 num-font"><?php echo e(number_format($monthStats['total_overtime_hours'], 1)); ?>h</p>
                            <p class="text-[10px] text-gray-500 mt-1"><?php echo e($monthStats['overtime_days_count']); ?> <?php echo e(__('attendance.days')); ?></p>
                        </div>
                        <i class="fa-solid fa-clock-rotate-left text-3xl text-teal-500 opacity-20"></i>
                    </div>
                </div>
            </div>
        </details>
    </div>

    
    <details id="recent-attendance" class="attendance-details compact-card compact-card--dense" <?php if($recentAttendance->currentPage() > 1): ?> open <?php endif; ?>>
        <summary class="flex cursor-pointer flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-xl font-bold text-gray-800"><?php echo e(__('attendance.recent_attendance')); ?></h3>
                <p class="text-sm text-gray-500"><?php echo e(__('attendance.view_all_records')); ?></p>
            </div>
            <div class="inline-flex items-center gap-2 text-sm font-semibold text-[#00838f]">
                <span><?php echo e(__('attendance.view_all')); ?></span>
                <i class="fa-solid fa-chevron-down details-chevron"></i>
            </div>
        </summary>
        
        <div class="mt-4">
            <div class="flex justify-end mb-3">
                <a href="<?php echo e(route('dashboard.attendance.all')); ?>" class="px-4 py-2 text-[#00838f] hover:bg-[#00838f] hover:text-white rounded-xl transition font-semibold border border-[#00838f] text-sm">
                    <?php echo e(__('attendance.view_all')); ?>

                </a>
            </div>

            <div class="attendance-table-wrap overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2 border-gray-200">
                        <th class="text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> py-3 px-4 font-semibold text-gray-700 text-sm"><?php echo e(__('attendance.date')); ?></th>
                        <th class="text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> py-3 px-4 font-semibold text-gray-700 text-sm"><?php echo e(__('attendance.check_in_time')); ?></th>
                        <th class="text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> py-3 px-4 font-semibold text-gray-700 text-sm"><?php echo e(__('attendance.check_out_time')); ?></th>
                        <th class="text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> py-3 px-4 font-semibold text-gray-700 text-sm"><?php echo e(__('attendance.hours_worked')); ?></th>
                        <th class="text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> py-3 px-4 font-semibold text-gray-700 text-sm"><?php echo e(__('attendance.metrics')); ?></th>
                        <th class="text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> py-3 px-4 font-semibold text-gray-700 text-sm"><?php echo e(__('attendance.status')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentAttendance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                            <td class="py-3 px-4">
                                <span class="font-semibold text-sm"><?php echo e($record->date->format('d M Y')); ?></span>
                                <br>
                                <span class="text-xs text-gray-500"><?php echo e($record->date->format('l')); ?></span>
                            </td>
                            <td class="py-3 px-4 text-sm">
                                <?php echo e($record->check_in_time ? $record->check_in_time->format('h:i A') : '--:--'); ?>

                            </td>
                            <td class="py-3 px-4 text-sm">
                                <?php echo e($record->check_out_time ? $record->check_out_time->format('h:i A') : '--:--'); ?>

                            </td>
                            <td class="py-3 px-4">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($record->total_hours): ?>
                                    <span class="font-semibold text-blue-600 text-sm">
                                        <?php echo e(floor($record->total_hours)); ?>h <?php echo e(round(($record->total_hours - floor($record->total_hours)) * 60)); ?>m
                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-400 text-sm">--</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex flex-wrap gap-1">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($record->is_absent): ?>
                                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">
                                            <i class="fa-solid fa-user-slash"></i>
                                            <?php echo e(__('attendance.absent')); ?>

                                        </span>
                                    <?php else: ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($record->is_late): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-semibold" title="<?php echo e(__('attendance.late_by')); ?> <?php echo e($record->late_minutes); ?> <?php echo e(__('attendance.minutes')); ?>">
                                                <i class="fa-solid fa-clock"></i>
                                                <?php echo e(__('attendance.late')); ?> (<?php echo e($record->late_minutes); ?><?php echo e(__('attendance.min')); ?>)
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($record->is_early_leave): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold" title="<?php echo e(__('attendance.early_leave_by')); ?> <?php echo e($record->early_leave_minutes); ?> <?php echo e(__('attendance.minutes')); ?>">
                                                <i class="fa-solid fa-door-open"></i>
                                                <?php echo e(__('attendance.early')); ?> (<?php echo e($record->early_leave_minutes); ?><?php echo e(__('attendance.min')); ?>)
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($record->has_overtime): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold" title="<?php echo e(__('attendance.overtime_hours')); ?>: <?php echo e(number_format($record->overtime_hours, 2)); ?>">
                                                <i class="fa-solid fa-clock-rotate-left"></i>
                                                <?php echo e(__('attendance.overtime')); ?> (<?php echo e(number_format($record->overtime_hours, 1)); ?>h)
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($record->status === 'partial'): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-violet-100 text-violet-700 rounded-full text-xs font-semibold">
                                                <i class="fa-solid fa-stopwatch-20"></i>
                                                <?php echo e(__('attendance.partial')); ?>

                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$record->is_late && !$record->is_early_leave && !$record->has_overtime && !$record->is_absent && $record->status !== 'partial'): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                                                <i class="fa-solid fa-check"></i>
                                                <?php echo e(__('attendance.on_time')); ?>

                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="status-badge status-<?php echo e($record->status); ?>">
                                    <?php echo e(__('attendance.' . $record->status)); ?>

                                </span>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400">
                                <i class="fa-solid fa-calendar-xmark text-4xl mb-3 opacity-20"></i>
                                <p><?php echo e(__('attendance.no_records')); ?></p>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recentAttendance->hasPages()): ?>
                <div class="mt-4 border-t border-slate-200 pt-4">
                    <?php echo e($recentAttendance->fragment('recent-attendance')->links()); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </details>
</div>

    
    
    <div id="toast-notification" class="hidden fixed top-4 <?php echo e(app()->getLocale() == 'ar' ? 'left-4' : 'right-4'); ?> z-[60] animate-slideIn">
        <div id="toast-content" class="bg-white rounded-2xl shadow-2xl p-6 max-w-md border-l-4 flex items-start gap-4">
            <div id="toast-icon" class="flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center">
                <i class="text-2xl"></i>
            </div>
            <div class="flex-1">
                <h4 id="toast-title" class="font-bold text-lg mb-1"></h4>
                <p id="toast-message" class="text-sm text-gray-600"></p>
            </div>
            <button onclick="closeToast()" class="flex-shrink-0 text-gray-400 hover:text-gray-600 transition">
                <i class="fa-solid fa-times text-xl"></i>
            </button>
        </div>
    </div>

    <div id="leave-request-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            
            <div class="bg-gradient-to-r from-[#00838f] to-[#006064] text-white p-6 rounded-t-3xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-calendar-days text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold"><?php echo e(__('dashboard.request_leave')); ?></h3>
                            <p class="text-sm text-white text-opacity-80"><?php echo e(__('attendance.fill_leave_details')); ?></p>
                        </div>
                    </div>
                    <button onclick="closeLeaveRequestModal()" class="w-10 h-10 bg-white bg-opacity-20 hover:bg-opacity-30 rounded-xl transition">
                        <i class="fa-solid fa-times text-xl"></i>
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
                        <option value="annual"><?php echo e(__('dashboard.annual_leave')); ?> (<?php echo e(number_format($leaveBalance->getRemaining('annual'), 1)); ?> <?php echo e(__('dashboard.day')); ?>)</option>
                        <option value="sick"><?php echo e(__('dashboard.sick_leave')); ?> (<?php echo e(number_format($leaveBalance->getRemaining('sick'), 1)); ?> <?php echo e(__('dashboard.day')); ?>)</option>
                        <option value="personal"><?php echo e(__('dashboard.personal_leave')); ?> (<?php echo e(number_format($leaveBalance->getRemaining('personal'), 1)); ?> <?php echo e(__('dashboard.day')); ?>)</option>
                        <option value="travel"><?php echo e(__('dashboard.travel_hours')); ?> (<?php echo e(number_format($leaveBalance->getRemaining('travel'), 1)); ?> <?php echo e(__('dashboard.day')); ?>)</option>
                    </select>
                </div>

                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fa-solid fa-calendar-day <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>" style="color: #0A6270;"></i>
                            <?php echo e(__('attendance.start_date')); ?>

                        </label>
                        <input type="date" name="start_date" id="start_date" required min="<?php echo e(date('Y-m-d')); ?>" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#00838f] focus:ring-2 focus:ring-[#00838f] focus:ring-opacity-20 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fa-solid fa-calendar-check <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>" style="color: #0A6270;"></i>
                            <?php echo e(__('attendance.end_date')); ?>

                        </label>
                        <input type="date" name="end_date" id="end_date" required min="<?php echo e(date('Y-m-d')); ?>" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#00838f] focus:ring-2 focus:ring-[#00838f] focus:ring-opacity-20 transition">
                    </div>
                </div>

                
                <div id="duration-display" class="hidden p-5 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-xl border-2 border-blue-300 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-blue-500 rounded-xl flex items-center justify-center shadow-md">
                            <i class="fa-solid fa-calendar-days text-2xl text-white"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 font-medium mb-1"><?php echo e(__('attendance.total_days')); ?></p>
                            <p class="text-3xl font-bold text-blue-600">
                                <span id="total-days">0</span> 
                                <span class="text-lg"><?php echo e(__('dashboard.day')); ?></span>
                            </p>
                        </div>
                    </div>
                </div>

                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fa-solid fa-message <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>" style="color: #0A6270;"></i>
                        <?php echo e(__('attendance.reason')); ?>

                    </label>
                    <textarea name="reason" id="reason" rows="4" required minlength="10" maxlength="500" placeholder="<?php echo e(__('attendance.reason_placeholder')); ?>" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#00838f] focus:ring-2 focus:ring-[#00838f] focus:ring-opacity-20 transition resize-none"></textarea>
                    <p class="text-xs text-gray-500 mt-1"><?php echo e(__('attendance.min_10_chars')); ?></p>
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
// Toast Notification Functions
function showToast(type, title, message) {
    const toast = document.getElementById('toast-notification');
    const toastContent = document.getElementById('toast-content');
    const toastIcon = document.getElementById('toast-icon');
    const toastIconElement = toastIcon.querySelector('i');
    const toastTitle = document.getElementById('toast-title');
    const toastMessage = document.getElementById('toast-message');
    
    // Reset classes
    toastContent.className = 'bg-white rounded-2xl shadow-2xl p-6 max-w-md border-l-4 flex items-start gap-4';
    toastIcon.className = 'flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center';
    toastIconElement.className = 'text-2xl';
    
    if (type === 'success') {
        toastContent.classList.add('border-green-500');
        toastIcon.classList.add('bg-green-100');
        toastIconElement.classList.add('fa-solid', 'fa-check-circle', 'text-green-600');
        toastTitle.className = 'font-bold text-lg mb-1 text-green-800';
    } else if (type === 'error') {
        toastContent.classList.add('border-red-500');
        toastIcon.classList.add('bg-red-100');
        toastIconElement.classList.add('fa-solid', 'fa-exclamation-circle', 'text-red-600');
        toastTitle.className = 'font-bold text-lg mb-1 text-red-800';
    } else if (type === 'warning') {
        toastContent.classList.add('border-amber-500');
        toastIcon.classList.add('bg-amber-100');
        toastIconElement.classList.add('fa-solid', 'fa-triangle-exclamation', 'text-amber-600');
        toastTitle.className = 'font-bold text-lg mb-1 text-amber-800';
    }
    
    toastTitle.textContent = title;
    toastMessage.textContent = message;
    
    toast.classList.remove('hidden');
    
    // Auto close after 5 seconds
    setTimeout(() => {
        closeToast();
    }, 5000);
}

function closeToast() {
    const toast = document.getElementById('toast-notification');
    toast.classList.add('hidden');
}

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

function openAttendanceCancelModal() {
    const modal = document.getElementById('attendance-cancel-modal');
    if (!modal) {
        return;
    }

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeAttendanceCancelModal() {
    const modal = document.getElementById('attendance-cancel-modal');
    const confirmButton = document.getElementById('attendance-cancel-confirm-btn');
    const confirmText = document.getElementById('attendance-cancel-confirm-text');

    if (modal) {
        modal.classList.add('hidden');
    }

    if (confirmButton) {
        confirmButton.disabled = false;
    }

    if (confirmText) {
        confirmText.innerHTML = '<i class="fa-solid fa-check <?php echo e(app()->getLocale() == "ar" ? "ml-2" : "mr-2"); ?>"></i> <?php echo e(__("attendance.confirm")); ?>';
    }

    document.body.style.overflow = 'auto';
}

async function submitAttendanceCancelCheckout() {
    const confirmButton = document.getElementById('attendance-cancel-confirm-btn');
    const confirmText = document.getElementById('attendance-cancel-confirm-text');

    if (!confirmButton || !confirmText || confirmButton.disabled) {
        return;
    }

    confirmButton.disabled = true;
    confirmText.innerHTML = '<i class="fa-solid fa-spinner fa-spin <?php echo e(app()->getLocale() == "ar" ? "ml-2" : "mr-2"); ?>"></i> <?php echo e(__("attendance.processing")); ?>...';

    try {
        const response = await fetch('<?php echo e(route("dashboard.attendance.cancel.checkout")); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
        });

        const data = await response.json();

        if (response.ok && data.success) {
            closeAttendanceCancelModal();
            showToast('success', '<?php echo e(__("attendance.cancel_checkout")); ?>', data.message);
            setTimeout(() => window.location.reload(), 700);
            return;
        }

        closeAttendanceCancelModal();
        showToast('error', '<?php echo e(__("attendance.error_occurred")); ?>', data.message || '<?php echo e(__("attendance.error_occurred")); ?>');
    } catch (error) {
        console.error('Error cancelling check-out:', error);
        closeAttendanceCancelModal();
        showToast('error', '<?php echo e(__("attendance.error_occurred")); ?>', '<?php echo e(__("attendance.error_occurred")); ?>');
    }
}

// Calculate duration when dates change
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const attachmentInput = document.getElementById('attachment');
    
    if (startDateInput && endDateInput) {
        startDateInput.addEventListener('change', calculateDuration);
        endDateInput.addEventListener('change', calculateDuration);
        
        // Also trigger on input to show immediately
        startDateInput.addEventListener('input', calculateDuration);
        endDateInput.addEventListener('input', calculateDuration);
    }
    
    if (attachmentInput) {
        attachmentInput.addEventListener('change', function() {
            const fileName = document.getElementById('file-name');
            if (this.files.length > 0) {
                fileName.textContent = 'Attachment: ' + this.files[0].name;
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
    const durationDisplay = document.getElementById('duration-display');
    
    if (startDate && endDate) {
        const start = new Date(startDate);
        const end = new Date(endDate);
        
        if (end >= start) {
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            
            document.getElementById('total-days').textContent = diffDays;
            durationDisplay.classList.remove('hidden');
            
            // Store the calculated days in a hidden input
            let hiddenInput = document.getElementById('total_days_input');
            if (!hiddenInput) {
                hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.id = 'total_days_input';
                hiddenInput.name = 'total_days';
                document.getElementById('leave-request-form').appendChild(hiddenInput);
            }
            hiddenInput.value = diffDays;
        } else {
            durationDisplay.classList.add('hidden');
            const hiddenInput = document.getElementById('total_days_input');
            if (hiddenInput) {
                hiddenInput.remove();
            }
        }
    } else {
        durationDisplay.classList.add('hidden');
    }
}

// Submit Leave Request
document.getElementById('leave-request-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin <?php echo e(app()->getLocale() == "ar" ? "ml-2" : "mr-2"); ?>"></i> <?php echo e(__("attendance.processing")); ?>...';
    
    const formData = new FormData(this);
    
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
        
        if (response.ok && data.success) {
            // Success
            closeLeaveRequestModal();
            showToast('success', '<?php echo e(__("attendance.submit_request")); ?>', data.message);
            setTimeout(() => window.location.reload(), 2000);
        } else {
            // Error
            let errorMessage = data.message || '<?php echo e(__("attendance.error_occurred")); ?>';
            
            // Handle validation errors
            if (data.errors) {
                const errors = Object.values(data.errors).flat();
                errorMessage = errors.join('\n');
            }
            
            console.error('Leave request error:', data);
            showToast('error', '<?php echo e(__("attendance.error_occurred")); ?>', errorMessage);
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
        }
        
    } catch (error) {
        console.error('Error submitting leave request:', error);
        showToast('error', '<?php echo e(__("attendance.error_occurred")); ?>', '<?php echo e(__("attendance.error_occurred")); ?>');
        submitButton.disabled = false;
        submitButton.innerHTML = originalText;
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
        closeAttendanceCancelModal();
        closeLeaveRequestModal();
    }
});

(function() {
    if (window.__attendanceManagerScriptsInitialized) {
        return;
    }

    window.__attendanceManagerScriptsInitialized = true;

    let liveHoursInterval = null;
    let loggedTimeSyncInterval = null;
    let userLocation = null;
    let gpsRetryCount = 0;
    const GPS_MAX_RETRIES = 2;
    const ATTENDANCE_DEBUG = window.ATTENDANCE_DEBUG === true;

    window.attendanceDebug = function(...args) {
        if (ATTENDANCE_DEBUG) {
            console.debug(...args);
        }
    };

    function getAttendanceRoot(element = null) {
        if (element) {
            return element.closest('[wire\\:id]');
        }

        const selectors = [
            '[data-check-in-time]',
            '#live-hours',
            '#logged-time-display',
            '#cancel-modal-overlay',
            'button[onclick*="handleAttendanceAction"]'
        ];

        for (const selector of selectors) {
            const candidate = document.querySelector(selector);
            const root = candidate?.closest('[wire\\:id]');

            if (root) {
                return root;
            }
        }

        return null;
    }

    function getAttendanceComponent(element = null) {
        const root = getAttendanceRoot(element);

        if (!root || !window.Livewire) {
            return null;
        }

        const componentId = root.getAttribute('wire:id');

        return componentId ? window.Livewire.find(componentId) : null;
    }

    function initializeLiveCounter() {
        if (liveHoursInterval) {
            clearInterval(liveHoursInterval);
            liveHoursInterval = null;
        }

        if (loggedTimeSyncInterval) {
            clearInterval(loggedTimeSyncInterval);
            loggedTimeSyncInterval = null;
        }

        const root = getAttendanceRoot();
        const checkInTimeElement = root?.querySelector('[data-check-in-time]');

        if (!checkInTimeElement) {
            return;
        }

        const checkInTime = checkInTimeElement.dataset.checkInTime;

        if (!checkInTime) {
            return;
        }

        const loggedTimeElement = root.querySelector('[data-logged-time]');
        const initialLoggedTime = loggedTimeElement ? parseInt(loggedTimeElement.dataset.loggedTime, 10) : 0;

        function updateLiveHours() {
            const liveRoot = getAttendanceRoot();

            if (!liveRoot) {
                return;
            }

            const checkIn = new Date(checkInTime);
            const now = new Date();
            const diffInMs = now.getTime() - checkIn.getTime();
            const totalSeconds = Math.floor(diffInMs / 1000);

            const hoursDisplay = liveRoot.querySelector('#hours-display');
            const minutesDisplay = liveRoot.querySelector('#minutes-display');
            const secondsDisplay = liveRoot.querySelector('#seconds-display');

            if (hoursDisplay) hoursDisplay.textContent = Math.floor(totalSeconds / 3600);
            if (minutesDisplay) minutesDisplay.textContent = Math.floor((totalSeconds % 3600) / 60);
            if (secondsDisplay) secondsDisplay.textContent = totalSeconds % 60;
        }

        function updateLoggedTimeDisplay() {
            const liveRoot = getAttendanceRoot();
            const loggedTimeDisplay = liveRoot?.querySelector('#logged-time-display');

            if (!loggedTimeDisplay || Number.isNaN(initialLoggedTime)) {
                return;
            }

            const loggedHours = Math.floor(initialLoggedTime / 3600);
            const loggedMinutes = Math.floor((initialLoggedTime % 3600) / 60);
            loggedTimeDisplay.textContent = loggedHours + 'h ' + loggedMinutes + 'm';
        }

        updateLiveHours();
        updateLoggedTimeDisplay();

        liveHoursInterval = setInterval(updateLiveHours, 1000);

        loggedTimeSyncInterval = setInterval(function() {
            fetch(window.location.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(response => response.text()).then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newLoggedTimeElement = doc.getElementById('logged-time-display');
                const liveRoot = getAttendanceRoot();
                const loggedTimeDisplay = liveRoot?.querySelector('#logged-time-display');

                if (newLoggedTimeElement && loggedTimeDisplay) {
                    loggedTimeDisplay.textContent = newLoggedTimeElement.textContent;
                }
            }).catch(() => {
                window.attendanceDebug('Could not update logged time');
            });
        }, 30000);
    }

    function requestLocation(highAccuracy = false) {
        if (!navigator.geolocation) {
            window.attendanceDebug('Geolocation API not supported');
            return Promise.resolve(null);
        }

        return new Promise((resolve) => {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    userLocation = {
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude,
                        accuracy: position.coords.accuracy
                    };
                    gpsRetryCount = 0;
                    window.attendanceDebug('GPS location obtained (accuracy: ' + Math.round(position.coords.accuracy) + 'm):', userLocation);
                    resolve(userLocation);
                },
                function(error) {
                    window.attendanceDebug('GPS attempt failed:', error.message, '(code: ' + error.code + ')');

                    if (gpsRetryCount < GPS_MAX_RETRIES) {
                        gpsRetryCount++;
                        requestLocation(!highAccuracy).then(resolve);
                        return;
                    }

                    resolve(null);
                },
                {
                    enableHighAccuracy: highAccuracy,
                    timeout: highAccuracy ? 30000 : 15000,
                    maximumAge: highAccuracy ? 0 : 60000
                }
            );
        });
    }

    window.callAttendanceComponentAction = async function(button, action, options = {}) {
        const component = getAttendanceComponent(button);
        const needsLocation = options.needsLocation === true;

        if (!component) {
            console.error('Attendance component not found for action:', action);
            return;
        }

        if (needsLocation && !userLocation) {
            await requestLocation(true);
        }

        try {
            if (needsLocation) {
                await component.call(action, userLocation ?? null);
            } else {
                await component.call(action);
            }
        } catch (error) {
            console.error('Attendance action failed:', action, error);
        }
    };

    window.handleAttendanceAction = function(button, action) {
        return window.callAttendanceComponentAction(button, action, { needsLocation: true });
    };

    function registerAttendanceMorphHook() {
        if (window.__attendanceMorphHookRegistered || !window.Livewire) {
            return;
        }

        window.__attendanceMorphHookRegistered = true;

        Livewire.hook('morph.updated', () => {
            setTimeout(initializeLiveCounter, 100);
        });
    }

    requestLocation(false);
    initializeLiveCounter();

    if (window.Livewire) {
        registerAttendanceMorphHook();
    } else {
        document.addEventListener('livewire:init', registerAttendanceMorphHook, { once: true });
    }
})();
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\attendance\index.blade.php ENDPATH**/ ?>