<?php $__env->startSection('title', __('calendar.title')); ?>
<?php $__env->startSection('page_title', __('calendar.time_management')); ?>

<?php $__env->startPush('styles'); ?>
<style>
/* Sidebar Styles */
.calendar-sidebar{background:#0A6270;color:white;padding:0;height:calc(100vh - 80px);overflow-y:auto;display:flex;flex-direction:column}

/* Mini Calendar */
.mini-calendar{padding:1.25rem;margin-bottom:0}
.mini-calendar-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem}
.mini-calendar-header h3{font-size:1.5rem;font-weight:700;letter-spacing:-0.5px}
.mini-calendar-nav{display:flex;gap:0.25rem}
.mini-calendar-nav button{width:24px;height:24px;display:flex;align-items:center;justify-content:center;border-radius:4px;background:transparent;color:white;border:none;cursor:pointer;transition:background 0.2s}
.mini-calendar-nav button:hover{background:rgba(255,255,255,0.15)}
.mini-calendar-days{display:grid;grid-template-columns:repeat(7,1fr);gap:2px;text-align:center;margin-bottom:0.5rem}
.mini-calendar-days span{font-size:0.7rem;font-weight:600;color:rgba(255,255,255,0.6);padding:0.25rem 0}
.mini-calendar-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:2px}
.mini-calendar-day{width:100%;aspect-ratio:1;display:flex;align-items:center;justify-content:center;border-radius:50%;font-size:0.8rem;cursor:pointer;color:rgba(255,255,255,0.8);transition:all 0.2s}
.mini-calendar-day:hover{background:rgba(255,255,255,0.1)}
.mini-calendar-day.today{background:#fbbf24;color:#1e293b;font-weight:700}
.mini-calendar-day.selected{background:rgba(255,255,255,0.2);color:white}
.mini-calendar-day.has-event::after{content:'';position:absolute;bottom:2px;width:4px;height:4px;border-radius:50%;background:#fbbf24}
.mini-calendar-day.other-month{color:rgba(255,255,255,0.3)}

/* Event List Section */
.event-list-container{flex:1;overflow-y:auto;padding:0 1rem 1rem}
.event-list-section{margin-bottom:0.5rem}
.event-list-header{display:flex;align-items:baseline;gap:0.5rem;margin-bottom:0.5rem;padding-top:0.75rem}
.event-list-header .label{font-size:0.7rem;font-weight:700;text-transform:uppercase;color:#fbbf24}
.event-list-header .date{font-size:0.7rem;color:#fbbf24;font-weight:600}
.event-list-item{display:flex;align-items:flex-start;gap:0.5rem;padding:0.5rem 0;cursor:pointer;transition:all 0.2s;border-radius:4px}
.event-list-item:hover{background:rgba(255,255,255,0.05);padding-left:0.5rem;padding-right:0.5rem;margin-left:-0.5rem;margin-right:-0.5rem}
.event-list-item .event-dot{width:8px;height:8px;border-radius:50%;margin-top:0.35rem;flex-shrink:0}
.event-list-item .event-dot.green{background:#22c55e}
.event-list-item .event-dot.yellow{background:#fbbf24}
.event-list-item .event-dot.blue{background:#3b82f6}
.event-list-item .event-dot.teal{background:#14b8a6}
.event-list-item .event-dot.purple{background:#a855f7}
.event-list-item .event-dot.orange{background:#f97316}
.event-list-item .event-dot.pink{background:#ec4899}
.event-list-item .event-info{flex:1;min-width:0}
.event-list-item .event-time{font-size:0.7rem;color:rgba(255,255,255,0.7)}
.event-list-item .event-title{font-size:0.85rem;font-weight:600;color:white;line-height:1.3}
.event-list-item .event-type{font-size:0.65rem;font-weight:700;text-transform:uppercase;color:rgba(255,255,255,0.9);margin-top:1px}
.event-list-item .event-location{font-size:0.65rem;color:rgba(255,255,255,0.6);margin-top:2px}
.event-list-item .event-link{font-size:0.6rem;color:rgba(255,255,255,0.5);margin-top:2px;text-decoration:underline}

/* Week Grid */
.week-grid{display:grid;grid-template-columns:60px repeat(7,1fr) 50px;background:white;border:1px solid #e5e7eb;border-radius:0;overflow:hidden}
.day-header{padding:1rem 0.5rem;text-align:center;border-bottom:1px solid #e5e7eb;border-right:1px solid #e5e7eb;background:#f8fafc}
.day-header.today{background:#cce7eb}
.day-header .day-name{font-size:0.65rem;color:#6b7280;font-weight:600;text-transform:uppercase;letter-spacing:0.5px}
.day-header .day-num{font-size:1.5rem;color:#111827;font-weight:700;margin-top:0.125rem}
.timezone-header{padding:1rem 0.5rem;text-align:center;border-bottom:1px solid #e5e7eb;background:#f8fafc;display:flex;flex-direction:column;align-items:center;justify-content:center}
.timezone-header .tz-label{font-size:0.6rem;color:#6b7280;font-weight:600}
.timezone-header .tz-offset{font-size:0.55rem;color:#9ca3af}
.time-slot{padding:0.5rem 0.25rem;text-align:center;font-size:0.7rem;color:#9ca3af;border-bottom:1px solid #e5e7eb;border-right:1px solid #e5e7eb;height:80px;display:flex;align-items:flex-start;justify-content:center;font-weight:500;background:white}
.time-slot-end{border-bottom:1px solid #e5e7eb;height:80px;background:white}
.day-cell{border-bottom:1px solid #e5e7eb;border-right:1px solid #e5e7eb;min-height:80px;padding:0.25rem;position:relative;background:white}
.day-cell.today{background:#e8f4f5}

/* Event Cards */
.event-card{padding:0.5rem;border-radius:4px;font-size:0.75rem;margin-bottom:0.25rem;cursor:pointer;transition:all 0.2s;position:relative;border-left:3px solid}
.event-card:hover{transform:translateY(-1px);box-shadow:0 2px 4px rgba(0,0,0,0.1)}
.event-card.green{background:#d1fae5;border-left-color:#22c55e;color:#065f46}
.event-card.yellow{background:#fef3c7;border-left-color:#eab308;color:#92400e}
.event-card.blue{background:#dbeafe;border-left-color:#3b82f6;color:#1e40af}
.event-card.teal{background:#ccfbf1;border-left-color:#14b8a6;color:#0f766e}
.event-card.purple{background:#f3e8ff;border-left-color:#a855f7;color:#6b21a8}
.event-card.orange{background:#ffedd5;border-left-color:#f97316;color:#9a3412}
.event-card.pink{background:#fce7f3;border-left-color:#ec4899;color:#9f1239}
.event-card .evt-time{font-size:0.7rem;font-weight:600;display:flex;align-items:center;gap:0.25rem}
.event-card .evt-time i{font-size:0.5rem}
.event-card .evt-title{font-weight:600;margin-top:0.25rem;line-height:1.2;font-size:0.7rem}
.event-card .evt-type{font-size:0.6rem;font-weight:700;text-transform:uppercase;margin-top:0.25rem;opacity:0.9}

/* Navigation */
.calendar-nav{display:flex;align-items:center;gap:0.5rem}
.calendar-nav button{width:32px;height:32px;display:flex;align-items:center;justify-content:center;border:1px solid #e5e7eb;border-radius:6px;background:white;color:#374151;cursor:pointer;transition:all 0.2s}
.calendar-nav button:hover{background:#f3f4f6}
.today-btn{padding:0.5rem 1rem;border:1px solid #e5e7eb;border-radius:6px;background:white;color:#374151;font-size:0.875rem;font-weight:500;cursor:pointer;transition:all 0.2s}
.today-btn:hover{background:#f3f4f6}
.add-event-btn{padding:0.5rem 1.25rem;background:#0A6270;color:white;border:none;border-radius:6px;font-size:0.875rem;font-weight:600;cursor:pointer;transition:all 0.2s;display:flex;align-items:center;gap:0.5rem}
.add-event-btn:hover{background:#085a67}

/* Modal Styles */
.modal{display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center}
.modal.active{display:flex}
.modal-box{background:white;border-radius:12px;padding:2rem;max-width:600px;width:90%;max-height:90vh;overflow-y:auto}
.color-dot{width:32px;height:32px;border-radius:50%;cursor:pointer;border:3px solid transparent;transition:all 0.2s}
.color-dot.selected{border-color:#1e293b;transform:scale(1.15)}
.add-btn{display:flex;align-items:center;gap:0.5rem;padding:0.75rem 1rem;border:1px dashed #cbd5e1;border-radius:8px;color:#64748b;cursor:pointer;transition:all 0.2s;background:transparent;width:100%;font-size:0.875rem}
.add-btn:hover{border-color:#14b8a6;color:#14b8a6;background:#f0fdfa}
.chip{display:inline-flex;align-items:center;gap:0.5rem;padding:0.25rem 0.75rem;background:#f1f5f9;border-radius:20px;font-size:0.875rem;margin:0.25rem}
.confirm-popup{background:white;border-radius:12px;padding:2rem;max-width:400px;width:90%;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1)}

/* Scrollbar for sidebar */
.event-list-container::-webkit-scrollbar{width:4px}
.event-list-container::-webkit-scrollbar-track{background:rgba(255,255,255,0.1)}
.event-list-container::-webkit-scrollbar-thumb{background:rgba(255,255,255,0.3);border-radius:2px}

/* Animations */
@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.animate-fade-in {
    animation: fade-in 0.3s ease-out;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
    <div class="fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3 animate-fade-in" id="success-message">
        <i class="fa-solid fa-check-circle text-2xl"></i>
        <span class="font-semibold"><?php echo e(session('success')); ?></span>
        <button onclick="document.getElementById('success-message').remove()" class="ml-4 hover:bg-green-600 rounded p-1">
            <i class="fa-solid fa-times"></i>
        </button>
    </div>
    <script>setTimeout(() => document.getElementById('success-message')?.remove(), 5000);</script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
    <div class="fixed top-4 right-4 z-50 bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3 animate-fade-in" id="error-message">
        <i class="fa-solid fa-exclamation-circle text-2xl"></i>
        <span class="font-semibold"><?php echo e(session('error')); ?></span>
        <button onclick="document.getElementById('error-message').remove()" class="ml-4 hover:bg-red-600 rounded p-1">
            <i class="fa-solid fa-times"></i>
        </button>
    </div>
    <script>setTimeout(() => document.getElementById('error-message')?.remove(), 5000);</script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<div class="flex gap-0 -mx-6 -my-6">
    <div class="w-72 calendar-sidebar flex-shrink-0">
        <!-- Mini Calendar -->
        <div class="mini-calendar">
            <?php
                $miniDate = $date->copy();
                $miniStart = $miniDate->copy()->startOfMonth()->startOfWeek();
                $miniEnd = $miniDate->copy()->endOfMonth()->endOfWeek();
            ?>
            <div class="mini-calendar-header">
                <h3><?php echo e($date->format('F Y')); ?></h3>
                <div class="mini-calendar-nav">
                    <button onclick="changeMonth(-1)"><i class="fa-solid fa-chevron-left text-xs"></i></button>
                    <button onclick="changeMonth(1)"><i class="fa-solid fa-chevron-right text-xs"></i></button>
                </div>
            </div>
            <div class="mini-calendar-days">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['SUN','MON','TUE','WED','THU','FRI','SAT']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <span><?php echo e($d); ?></span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
            <div class="mini-calendar-grid">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($d = $miniStart->copy(); $d->lte($miniEnd); $d->addDay()): ?>
                    <?php
                        $isOtherMonth = $d->month != $miniDate->month;
                        $isToday = $d->isToday();
                        $hasEvent = isset($eventsByDate[$d->format('Y-m-d')]);
                        $isSelected = $d->format('Y-m-d') === $date->format('Y-m-d');
                    ?>
                    <span class="mini-calendar-day <?php echo e($isToday ? 'today' : ''); ?> <?php echo e($isOtherMonth ? 'other-month' : ''); ?> <?php echo e($isSelected && !$isToday ? 'selected' : ''); ?>"
                          onclick="goToDate('<?php echo e($d->format('Y-m-d')); ?>')">
                        <?php echo e($d->day); ?>

                    </span>
                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Event List -->
        <div class="event-list-container">
            <?php
                $groupedEvents = $events->sortBy('date')->groupBy(function($event) {
                    if($event->date->isToday()) return 'TODAY|' . $event->date->format('n/j/Y');
                    if($event->date->isTomorrow()) return 'TOMORROW|' . $event->date->format('n/j/Y');
                    return strtoupper($event->date->format('l')) . '|' . $event->date->format('n/j/Y');
                });
            ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $groupedEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $labelKey => $dayEvents): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <?php
                    $labelParts = explode('|', $labelKey);
                    $label = $labelParts[0];
                    $dateStr = $labelParts[1] ?? '';
                ?>
                <div class="event-list-section">
                    <div class="event-list-header">
                        <span class="label"><?php echo e($label); ?></span>
                        <span class="date"><?php echo e($dateStr); ?></span>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $dayEvents->sortBy('start_time'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="event-list-item" onclick="viewEvent(<?php echo e($event->id); ?>)">
                            <span class="event-dot <?php echo e($event->color); ?>"></span>
                            <div class="event-info">
                                <div class="event-time">
                                    <?php echo e(\Carbon\Carbon::parse($event->start_time)->format('g:i')); ?> - <?php echo e(\Carbon\Carbon::parse($event->end_time)->format('g:i A')); ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->is_online): ?><i class="fa-solid fa-video text-xs ml-1"></i><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <div class="event-title"><?php echo e($event->title); ?></div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->type): ?><div class="event-type"><?php echo e($event->type); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->location): ?><div class="event-location"><?php echo e($event->location); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->meeting_link): ?><div class="event-link"><?php echo e($event->meeting_link); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </div>

    <div class="flex-1 bg-gray-100 p-4">
        <!-- Navigation Header -->
        <div class="flex justify-between items-center mb-4">
            <div class="calendar-nav">
                <button onclick="changeWeek(-1)"><i class="fa-solid fa-chevron-left text-sm"></i></button>
                <button onclick="goToToday()" class="today-btn"><?php echo e(__('calendar.today')); ?></button>
                <button onclick="changeWeek(1)"><i class="fa-solid fa-chevron-right text-sm"></i></button>
            </div>
            <button onclick="openModal('add')" class="add-event-btn">
                <?php echo e(__('calendar.add')); ?>

            </button>
        </div>

        <div class="week-grid">
            <?php
                $startOfWeek=$date->copy()->startOfWeek();
                $endOfWeek=$date->copy()->endOfWeek();
                $hours = range(6, 20); // 6 AM to 8 PM (full work day + evening)
            ?>

            <!-- Header Row -->
            <div class="day-header"></div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($d=$startOfWeek->copy();$d->lte($endOfWeek);$d->addDay()): ?>
                <div class="day-header <?php echo e($d->isToday()?'today':''); ?>">
                    <div class="day-name"><?php echo e(strtoupper($d->format('D'))); ?></div>
                    <div class="day-num"><?php echo e($d->day); ?></div>
                    <?php
                        $dayKey=$d->format('Y-m-d');
                        $dayEventCount = isset($eventsByDate[$dayKey]) ? $eventsByDate[$dayKey]->count() : 0;
                    ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dayEventCount > 0): ?>
                        <div class="text-[10px] text-teal-600 font-semibold mt-1"><?php echo e($dayEventCount); ?> <?php echo e($dayEventCount == 1 ? __('calendar.event') : __('calendar.events')); ?></div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="timezone-header">
                <span class="tz-label">EST</span>
                <span class="tz-offset">GMT-5</span>
            </div>

            <!-- All Day / Out of Range Events Row -->
            <div class="time-slot" style="height: auto; min-height: 60px; align-items: center;">
                <span class="text-[10px]"><?php echo e(__('calendar.all_day')); ?></span>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($d=$startOfWeek->copy();$d->lte($endOfWeek);$d->addDay()): ?>
                <?php
                    $dayKey=$d->format('Y-m-d');
                    // Get events outside the displayed hour range or all-day events
                    $outOfRangeEvents = isset($eventsByDate[$dayKey]) ? $eventsByDate[$dayKey]->filter(function($e) use ($hours) {
                        $startHour = (int)\Carbon\Carbon::parse($e->start_time)->format('G');
                        return !in_array($startHour, $hours);
                    }) : collect();
                ?>
                <div class="day-cell <?php echo e($d->isToday()?'today':''); ?>" style="min-height: 60px;">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $outOfRangeEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="event-card <?php echo e($event->color); ?>" onclick="viewEvent(<?php echo e($event->id); ?>)" style="font-size: 0.65rem; padding: 0.35rem;">
                            <div class="evt-time" style="font-size: 0.6rem;">
                                <?php echo e(\Carbon\Carbon::parse($event->start_time)->format('g:i A')); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->is_online): ?><i class="fa-solid fa-video text-[8px] ml-1"></i><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="evt-title" style="font-size: 0.65rem;"><?php echo e($event->title); ?></div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="time-slot-end" style="height: auto; min-height: 60px;"></div>

            <!-- Time Rows -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $hours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <div class="time-slot">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hour == 0): ?>
                        12 AM
                    <?php elseif($hour < 12): ?>
                        <?php echo e($hour); ?> AM
                    <?php elseif($hour == 12): ?>
                        12 PM
                    <?php else: ?>
                        <?php echo e($hour - 12); ?> PM
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($d=$startOfWeek->copy();$d->lte($endOfWeek);$d->addDay()): ?>
                    <?php
                        $dayKey=$d->format('Y-m-d');
                        $dayEvents=isset($eventsByDate[$dayKey])?$eventsByDate[$dayKey]->filter(function($e) use ($hour) {
                            $startHour = (int)\Carbon\Carbon::parse($e->start_time)->format('G');
                            return $startHour == $hour;
                        }):collect();
                    ?>
                    <div class="day-cell <?php echo e($d->isToday()?'today':''); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $dayEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <div class="event-card <?php echo e($event->color); ?>" onclick="viewEvent(<?php echo e($event->id); ?>)">
                                <div class="evt-time">
                                    <?php echo e(\Carbon\Carbon::parse($event->start_time)->format('g:i A')); ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->is_online): ?><i class="fa-solid fa-video text-[10px] ml-1"></i><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <div class="evt-title"><?php echo e($event->title); ?></div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->type): ?><div class="evt-type"><?php echo e($event->type); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="time-slot-end"></div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </div>
</div>

<div id="addModal" class="modal">
    <div class="modal-box">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-teal-700" id="modalTitle"><?php echo e(__('calendar.add_new_event')); ?></h3>
            <button onclick="closeModal('add')" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-times text-xl"></i></button>
        </div>
        <form action="<?php echo e(route('calendar.store')); ?>" method="POST" id="eventForm">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" name="event_id" id="eventId">
            <div class="space-y-4">
                <input type="text" name="title" id="eventTitle" required placeholder="<?php echo e(__('calendar.event_name')); ?>*" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                <select name="type" id="eventType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                    <option value=""><?php echo e(__('calendar.select_type')); ?></option>
                    <option value="MEETING"><?php echo e(__('calendar.meeting')); ?></option>
                    <option value="TASK"><?php echo e(__('calendar.task')); ?></option>
                    <option value="REMINDER"><?php echo e(__('calendar.reminder')); ?></option>
                    <option value="EVENT"><?php echo e(__('calendar.event')); ?></option>
                </select>
                <textarea name="description" id="eventDesc" rows="3" placeholder="<?php echo e(__('calendar.type_note')); ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500"></textarea>
                <input type="date" name="date" id="eventDate" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                <div class="grid grid-cols-2 gap-4">
                    <input type="time" name="start_time" id="eventStart" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                    <input type="time" name="end_time" id="eventEnd" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                </div>
                <div id="attendees"></div>
                <button type="button" onclick="toggleSearch()" class="add-btn"><i class="fa-solid fa-user-plus"></i> <?php echo e(__('calendar.add_people')); ?></button>
                <div id="searchBox" style="display:none" class="border border-gray-300 rounded-lg p-2 max-h-40 overflow-y-auto"></div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_online" id="eventOnline" value="1" onchange="toggleOnline(this)" class="w-4 h-4 text-teal-600 border-gray-300 rounded">
                    <span class="text-sm text-gray-700"><?php echo e(__('calendar.online_meeting')); ?></span>
                </label>
                <div id="linkBox" style="display:none">
                    <input type="url" name="meeting_link" id="eventLink" placeholder="<?php echo e(__('calendar.meeting_link')); ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                </div>
                <div id="locBox">
                    <button type="button" onclick="toggleLoc()" class="add-btn"><i class="fa-solid fa-location-dot"></i> <?php echo e(__('calendar.add_location')); ?></button>
                    <input type="text" name="location" id="eventLoc" style="display:none" placeholder="<?php echo e(__('calendar.location')); ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 mt-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2"><?php echo e(__('calendar.select_color')); ?></label>
                    <div class="flex gap-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['green'=>'#10b981','yellow'=>'#eab308','blue'=>'#3b82f6','teal'=>'#14b8a6','purple'=>'#a855f7','orange'=>'#f97316','pink'=>'#ec4899']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c=>$hex): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <div class="color-dot <?php echo e($loop->first?'selected':''); ?>" style="background:<?php echo e($hex); ?>" data-color="<?php echo e($c); ?>" onclick="pickColor(this)"></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                    <input type="hidden" name="color" value="green" id="colorInput">
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeModal('add')" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50"><?php echo e(__('calendar.cancel')); ?></button>
                <button type="submit" class="flex-1 px-4 py-2 bg-teal-600 text-white rounded-lg font-medium hover:bg-teal-700"><?php echo e(__('calendar.save')); ?></button>
            </div>
        </form>
    </div>
</div>

<div id="viewModal" class="modal">
    <div class="modal-box">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-teal-700" id="viewTitle"></h3>
            <button onclick="closeModal('view')" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-times text-xl"></i></button>
        </div>
        <div id="viewContent"></div>
        <div class="flex gap-3 mt-6">
            <button onclick="editEvent()" class="flex-1 px-4 py-2 bg-teal-600 text-white rounded-lg font-medium hover:bg-teal-700"><?php echo e(__('calendar.edit')); ?></button>
            <button onclick="showDeleteConfirm()" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700"><?php echo e(__('calendar.delete')); ?></button>
        </div>
    </div>
</div>

<div id="deleteModal" class="modal">
    <div class="confirm-popup">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-trash text-red-600 text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo e(__('calendar.delete_event')); ?></h3>
            <p class="text-gray-600"><?php echo e(__('calendar.delete_confirm_msg')); ?></p>
        </div>
        <div class="flex gap-3">
            <button onclick="closeModal('delete')" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50"><?php echo e(__('calendar.cancel')); ?></button>
            <button onclick="confirmDelete()" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700"><?php echo e(__('calendar.delete')); ?></button>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
let selectedUsers=[];let currentEvent=null;const allEvents=<?php echo json_encode($events, 15, 512) ?>;
function openModal(t){document.getElementById(t+'Modal').classList.add('active')}
function closeModal(t){document.getElementById(t+'Modal').classList.remove('active');if(t=='add'){resetForm()}}
function resetForm(){document.getElementById('eventForm').reset();document.getElementById('formMethod').value='POST';document.getElementById('eventForm').action='<?php echo e(route("calendar.store")); ?>';document.getElementById('modalTitle').textContent='<?php echo e(__("calendar.add_new_event")); ?>';document.getElementById('eventId').value='';selectedUsers=[];updateAttendees();document.getElementById('eventLoc').style.display='none';document.getElementById('linkBox').style.display='none'}
function toggleOnline(cb){document.getElementById('linkBox').style.display=cb.checked?'block':'none';document.getElementById('locBox').style.display=cb.checked?'none':'block'}
function toggleLoc(){document.getElementById('eventLoc').style.display='block'}
function pickColor(el){document.querySelectorAll('.color-dot').forEach(e=>e.classList.remove('selected'));el.classList.add('selected');document.getElementById('colorInput').value=el.dataset.color}
function changeMonth(d){const url=new URL(window.location.href);const dt=new Date(url.searchParams.get('date')||'<?php echo e($date->format("Y-m-d")); ?>');dt.setMonth(dt.getMonth()+d);url.searchParams.set('date',dt.toISOString().split('T')[0]);window.location.href=url.toString()}
function changeWeek(d){const url=new URL(window.location.href);const dt=new Date(url.searchParams.get('date')||'<?php echo e($date->format("Y-m-d")); ?>');dt.setDate(dt.getDate()+(d*7));url.searchParams.set('date',dt.toISOString().split('T')[0]);window.location.href=url.toString()}
function goToToday(){const url=new URL(window.location.href);url.searchParams.delete('date');window.location.href=url.toString()}
function goToDate(dateStr){const url=new URL(window.location.href);url.searchParams.set('date',dateStr);window.location.href=url.toString()}
function viewEvent(id){currentEvent=allEvents.find(e=>e.id==id);if(!currentEvent)return;document.getElementById('viewTitle').textContent=currentEvent.title;let html='<div class="space-y-4">';if(currentEvent.description)html+=`<div><div class="text-sm text-gray-500 mb-1">Description</div><div class="text-gray-800">${currentEvent.description}</div></div>`;html+=`<div><div class="text-sm text-gray-500 mb-1">Date & Time</div><div class="text-gray-800">${currentEvent.date} ${currentEvent.start_time} - ${currentEvent.end_time}</div></div>`;if(currentEvent.type)html+=`<div><div class="text-sm text-gray-500 mb-1">Type</div><div class="text-gray-800">${currentEvent.type}</div></div>`;if(currentEvent.location)html+=`<div><div class="text-sm text-gray-500 mb-1">Location</div><div class="text-gray-800"><i class="fa-solid fa-location-dot"></i> ${currentEvent.location}</div></div>`;if(currentEvent.meeting_link)html+=`<div><div class="text-sm text-gray-500 mb-1">Meeting Link</div><div class="text-gray-800"><a href="${currentEvent.meeting_link}" target="_blank" class="text-teal-600 hover:underline"><i class="fa-solid fa-video"></i> ${currentEvent.meeting_link}</a></div></div>`;if(currentEvent.attendees && currentEvent.attendees.length>0){html+=`<div><div class="text-sm text-gray-500 mb-1">Attendees</div><div class="flex flex-wrap gap-2">`;currentEvent.attendees.forEach(a=>html+=`<span class="chip">${a.name}</span>`);html+=`</div></div>`}html+='</div>';document.getElementById('viewContent').innerHTML=html;openModal('view')}
function editEvent(){if(!currentEvent)return;closeModal('view');document.getElementById('modalTitle').textContent='<?php echo e(__("calendar.edit_event")); ?>';document.getElementById('formMethod').value='PATCH';document.getElementById('eventForm').action=`/dashboard/calendar/${currentEvent.id}`;document.getElementById('eventTitle').value=currentEvent.title;document.getElementById('eventType').value=currentEvent.type||'';document.getElementById('eventDesc').value=currentEvent.description||'';document.getElementById('eventDate').value=currentEvent.date;document.getElementById('eventStart').value=currentEvent.start_time;document.getElementById('eventEnd').value=currentEvent.end_time;document.getElementById('eventLoc').value=currentEvent.location||'';if(currentEvent.location){document.getElementById('eventLoc').style.display='block'}document.getElementById('eventLink').value=currentEvent.meeting_link||'';document.getElementById('eventOnline').checked=currentEvent.is_online;if(currentEvent.is_online){document.getElementById('linkBox').style.display='block';document.getElementById('locBox').style.display='none'}document.querySelectorAll('.color-dot').forEach(e=>{e.classList.remove('selected');if(e.dataset.color==currentEvent.color)e.classList.add('selected')});document.getElementById('colorInput').value=currentEvent.color;if(currentEvent.attendees){selectedUsers=currentEvent.attendees.map(a=>({id:a.id,name:a.name}));updateAttendees()}openModal('add')}
function showDeleteConfirm(){closeModal('view');openModal('delete')}
function confirmDelete(){if(!currentEvent)return;fetch(`/dashboard/calendar/${currentEvent.id}`,{method:'DELETE',headers:{'X-CSRF-TOKEN':'<?php echo e(csrf_token()); ?>','Accept':'application/json'}}).then(()=>window.location.reload())}
async function toggleSearch(){const box=document.getElementById('searchBox');if(box.style.display=='block'){box.style.display='none';return}
const res=await fetch('/dashboard/users/search?q=');const data=await res.json();const users=data.users||[];let html='';users.forEach(u=>{if(!selectedUsers.find(s=>s.id==u.id))html+=`<div class="p-2 hover:bg-gray-100 cursor-pointer rounded" onclick="addUser(${u.id},'${u.name.replace(/'/g,"\\'")}')"><i class="fa-solid fa-user text-gray-400 mr-2"></i>${u.name}</div>`});box.innerHTML=html||'<div class="p-2 text-gray-500 text-center"><?php echo e(__("calendar.no_users_found")); ?></div>';box.style.display='block'}
function addUser(id,name){selectedUsers.push({id,name});updateAttendees();document.getElementById('searchBox').style.display='none'}
function removeUser(id){selectedUsers=selectedUsers.filter(u=>u.id!=id);updateAttendees()}
function updateAttendees(){const box=document.getElementById('attendees');let html='';selectedUsers.forEach(u=>{html+=`<div class="chip"><i class="fa-solid fa-user text-xs"></i>${u.name}<button type="button" onclick="removeUser(${u.id})"><i class="fa-solid fa-times"></i></button><input type="hidden" name="attendees[]" value="${u.id}"></div>`});box.innerHTML=html}
document.getElementById('addModal').addEventListener('click',e=>{if(e.target===e.currentTarget)closeModal('add')});
document.getElementById('viewModal').addEventListener('click',e=>{if(e.target===e.currentTarget)closeModal('view')});
document.getElementById('deleteModal').addEventListener('click',e=>{if(e.target===e.currentTarget)closeModal('delete')});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/calendar/index.blade.php ENDPATH**/ ?>