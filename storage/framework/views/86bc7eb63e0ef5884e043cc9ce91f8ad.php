<?php $__env->startSection('title', __('calendar.title')); ?>
<?php $__env->startSection('page_title', __('calendar.time_management')); ?>

<?php $__env->startSection('content'); ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
<div class="cal-toast cal-toast--success" id="flashSuccess">
    <i class="fa-solid fa-check-circle"></i>
    <span><?php echo e(session('success')); ?></span>
    <button onclick="this.parentElement.remove()"><i class="fa-solid fa-times"></i></button>
</div>
<script>setTimeout(()=>document.getElementById('flashSuccess')?.remove(),4000);</script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
<div class="cal-toast cal-toast--error" id="flashError">
    <i class="fa-solid fa-exclamation-circle"></i>
    <span><?php echo e(session('error')); ?></span>
    <button onclick="this.parentElement.remove()"><i class="fa-solid fa-times"></i></button>
</div>
<script>setTimeout(()=>document.getElementById('flashError')?.remove(),4000);</script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<div class="cal-layout">
    
    <aside class="cal-sidebar">
        
        <div class="cal-mini">
            <?php
                $miniDate = $date->copy();
                $miniStart = $miniDate->copy()->startOfMonth()->startOfWeek();
                $miniEnd = $miniDate->copy()->endOfMonth()->endOfWeek();
            ?>
            <div class="cal-mini__head">
                <h3 class="cal-mini__title"><?php echo e($date->format('F Y')); ?></h3>
                <div class="cal-mini__nav">
                    <button onclick="changeMonth(-1)"><i class="fa-solid fa-chevron-right"></i></button>
                    <button onclick="changeMonth(1)"><i class="fa-solid fa-chevron-left"></i></button>
                </div>
            </div>
            <div class="cal-mini__weekdays">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['SUN','MON','TUE','WED','THU','FRI','SAT']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <span><?php echo e($d); ?></span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
            <div class="cal-mini__grid">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($d = $miniStart->copy(); $d->lte($miniEnd); $d->addDay()): ?>
                <?php
                    $isOtherMonth = $d->month != $miniDate->month;
                    $isToday = $d->isToday();
                    $hasEvent = isset($eventsByDate[$d->format('Y-m-d')]);
                    $isSelected = $d->format('Y-m-d') === $date->format('Y-m-d');
                ?>
                <span class="cal-mini__day <?php echo e($isToday ? 'cal-mini__day--today' : ''); ?> <?php echo e($isOtherMonth ? 'cal-mini__day--other' : ''); ?> <?php echo e($isSelected && !$isToday ? 'cal-mini__day--selected' : ''); ?> <?php echo e($hasEvent ? 'cal-mini__day--event' : ''); ?>"
                      onclick="goToDate('<?php echo e($d->format('Y-m-d')); ?>')">
                    <?php echo e($d->day); ?>

                </span>
                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <div class="cal-events">
            <?php
                $groupedEvents = $events->sortBy('date')->groupBy(function($event) {
                    if($event->date->isToday()) return 'TODAY|' . $event->date->format('n/j/Y');
                    if($event->date->isTomorrow()) return 'TOMORROW|' . $event->date->format('n/j/Y');
                    return strtoupper($event->date->format('l')) . '|' . $event->date->format('n/j/Y');
                });
            ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $groupedEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $labelKey => $dayEvents): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <?php
                $labelParts = explode('|', $labelKey);
                $label = $labelParts[0];
                $dateStr = $labelParts[1] ?? '';
            ?>
            <div class="cal-events__group">
                <div class="cal-events__group-head">
                    <span class="cal-events__label"><?php echo e($label); ?></span>
                    <span class="cal-events__date"><?php echo e($dateStr); ?></span>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $dayEvents->sortBy('start_time'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <div class="cal-events__item" onclick="viewEvent(<?php echo e($event->id); ?>)">
                    <span class="cal-events__dot cal-events__dot--<?php echo e($event->color); ?>"></span>
                    <div class="cal-events__info">
                        <div class="cal-events__time">
                            <?php echo e(\Carbon\Carbon::parse($event->start_time)->format('g:i A')); ?> - <?php echo e(\Carbon\Carbon::parse($event->end_time)->format('g:i A')); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->is_online): ?><i class="fa-solid fa-video"></i><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="cal-events__title"><?php echo e($event->title); ?></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->type): ?><div class="cal-events__type"><?php echo e($event->type); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->location): ?><div class="cal-events__loc"><i class="fa-solid fa-location-dot"></i> <?php echo e($event->location); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <div class="cal-events__empty">
                <i class="fa-regular fa-calendar"></i>
                <p><?php echo e(__('calendar.no_events_today')); ?></p>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </aside>

    
    <div class="cal-main">
        
        <div class="cal-topbar">
            <div class="cal-topbar__nav">
                <button onclick="changeWeek(-1)" class="cal-nav-btn"><i class="fa-solid fa-chevron-right"></i></button>
                <button onclick="goToToday()" class="cal-nav-btn cal-nav-btn--text"><?php echo e(__('calendar.today')); ?></button>
                <button onclick="changeWeek(1)" class="cal-nav-btn"><i class="fa-solid fa-chevron-left"></i></button>
                <button onclick="scrollToWorkHours()" class="cal-nav-btn" title="<?php echo e(__('calendar.scroll_to_work_hours')); ?>">
                    <i class="fa-solid fa-clock"></i>
                </button>
            </div>
            <button onclick="openModal('add')" class="cal-add-btn">
                <i class="fa-solid fa-plus"></i> <?php echo e(__('calendar.add')); ?>

            </button>
        </div>

        
        <div class="cal-grid-scroll">
            <div class="cal-grid" id="weekGrid">
                <?php
                    $startOfWeek = $date->copy()->startOfWeek();
                    $endOfWeek = $date->copy()->endOfWeek();
                    $hours = range(0, 23);
                ?>

                
                <div class="cal-grid__tz-head">
                    <span class="cal-grid__tz">EST</span>
                    <span class="cal-grid__tz-sub">GMT-5</span>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($d = $startOfWeek->copy(); $d->lte($endOfWeek); $d->addDay()): ?>
                <div class="cal-grid__day-head <?php echo e($d->isToday() ? 'cal-grid__day-head--today' : ''); ?>">
                    <span class="cal-grid__day-name"><?php echo e(strtoupper($d->format('D'))); ?></span>
                    <span class="cal-grid__day-num"><?php echo e($d->day); ?></span>
                    <?php $dayKey = $d->format('Y-m-d'); $cnt = isset($eventsByDate[$dayKey]) ? $eventsByDate[$dayKey]->count() : 0; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cnt > 0): ?>
                    <span class="cal-grid__day-count"><?php echo e($cnt); ?> <?php echo e($cnt == 1 ? __('calendar.event') : __('calendar.events')); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $hours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <?php $isWork = $hour >= 9 && $hour < 17; ?>
                <div class="cal-grid__time <?php echo e($isWork ? 'cal-grid__time--work' : ''); ?>">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hour == 0): ?> 12 AM <?php elseif($hour < 12): ?> <?php echo e($hour); ?> AM <?php elseif($hour == 12): ?> 12 PM <?php else: ?> <?php echo e($hour - 12); ?> PM <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($d = $startOfWeek->copy(); $d->lte($endOfWeek); $d->addDay()): ?>
                <?php
                    $dayKey = $d->format('Y-m-d');
                    $dayEvents = isset($eventsByDate[$dayKey]) ? $eventsByDate[$dayKey]->filter(function($e) use ($hour) {
                        return (int)\Carbon\Carbon::parse($e->start_time)->format('G') == $hour;
                    }) : collect();
                ?>
                <div class="cal-grid__cell <?php echo e($d->isToday() ? 'cal-grid__cell--today' : ''); ?> <?php echo e($isWork ? 'cal-grid__cell--work' : ''); ?>">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $dayEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="cal-evt cal-evt--<?php echo e($event->color); ?>" onclick="viewEvent(<?php echo e($event->id); ?>)">
                        <span class="cal-evt__time">
                            <?php echo e(\Carbon\Carbon::parse($event->start_time)->format('g:i A')); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->is_online): ?><i class="fa-solid fa-video"></i><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </span>
                        <span class="cal-evt__title"><?php echo e($event->title); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->type): ?><span class="cal-evt__type"><?php echo e($event->type); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </div>
</div>


<div id="addModal" class="cal-modal">
    <div class="cal-modal__panel" style="max-width: 580px;">
        <div class="cal-modal__head">
            <h3 id="modalTitle"><?php echo e(__('calendar.add_new_event')); ?></h3>
            <button onclick="closeModal('add')" class="cal-modal__close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form action="<?php echo e(route('calendar.store')); ?>" method="POST" id="eventForm" class="cal-modal__body">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" name="event_id" id="eventId">

            <div class="cal-field">
                <input type="text" name="title" id="eventTitle" required placeholder="<?php echo e(__('calendar.event_name')); ?> *" class="cal-field__input">
            </div>

            <div class="cal-field">
                <select name="type" id="eventType" class="cal-field__input">
                    <option value=""><?php echo e(__('calendar.select_type')); ?></option>
                    <option value="MEETING"><?php echo e(__('calendar.meeting')); ?></option>
                    <option value="TASK"><?php echo e(__('calendar.task')); ?></option>
                    <option value="REMINDER"><?php echo e(__('calendar.reminder')); ?></option>
                    <option value="EVENT"><?php echo e(__('calendar.event')); ?></option>
                </select>
            </div>

            <div class="cal-field">
                <textarea name="description" id="eventDesc" rows="3" placeholder="<?php echo e(__('calendar.type_note')); ?>" class="cal-field__input cal-field__textarea"></textarea>
            </div>

            <div class="cal-field">
                <input type="date" name="date" id="eventDate" required class="cal-field__input">
            </div>

            <div class="cal-field-row">
                <div class="cal-field">
                    <label class="cal-field__label"><?php echo e(__('calendar.start_time')); ?></label>
                    <input type="time" name="start_time" id="eventStart" required class="cal-field__input">
                </div>
                <div class="cal-field">
                    <label class="cal-field__label"><?php echo e(__('calendar.end_time')); ?></label>
                    <input type="time" name="end_time" id="eventEnd" required class="cal-field__input">
                </div>
            </div>

            <div id="attendees" class="cal-attendees"></div>
            <button type="button" onclick="toggleSearch()" class="cal-add-people-btn">
                <i class="fa-solid fa-user-plus"></i> <?php echo e(__('calendar.add_people')); ?>

            </button>
            <div id="searchBox" style="display:none" class="cal-search-box"></div>

            <label class="cal-check">
                <input type="checkbox" name="is_online" id="eventOnline" value="1" onchange="toggleOnline(this)">
                <span><?php echo e(__('calendar.online_meeting')); ?></span>
            </label>

            <div id="linkBox" style="display:none" class="cal-field">
                <input type="url" name="meeting_link" id="eventLink" placeholder="<?php echo e(__('calendar.meeting_link')); ?>" class="cal-field__input" dir="ltr">
            </div>

            <div id="locBox">
                <button type="button" onclick="toggleLoc()" class="cal-add-people-btn">
                    <i class="fa-solid fa-location-dot"></i> <?php echo e(__('calendar.add_location')); ?>

                </button>
                <div class="cal-field" style="margin-top: 8px;">
                    <input type="text" name="location" id="eventLoc" style="display:none" placeholder="<?php echo e(__('calendar.location')); ?>" class="cal-field__input">
                </div>
            </div>

            <div class="cal-field">
                <label class="cal-field__label"><?php echo e(__('calendar.select_color')); ?></label>
                <div class="cal-colors">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['green'=>'#10b981','yellow'=>'#eab308','blue'=>'#3b82f6','teal'=>'#14b8a6','purple'=>'#a855f7','orange'=>'#f97316','pink'=>'#ec4899']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c=>$hex): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="cal-colors__dot <?php echo e($loop->first ? 'cal-colors__dot--selected' : ''); ?>" style="background:<?php echo e($hex); ?>" data-color="<?php echo e($c); ?>" onclick="pickColor(this)"></div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <input type="hidden" name="color" value="green" id="colorInput">
            </div>

            <div class="cal-modal__foot">
                <button type="submit" class="cal-btn cal-btn--primary"><?php echo e(__('calendar.save')); ?></button>
                <button type="button" onclick="closeModal('add')" class="cal-btn cal-btn--ghost"><?php echo e(__('calendar.cancel')); ?></button>
            </div>
        </form>
    </div>
</div>


<div id="viewModal" class="cal-modal">
    <div class="cal-modal__panel" style="max-width: 520px;">
        <div class="cal-modal__head">
            <h3 id="viewTitle"></h3>
            <button onclick="closeModal('view')" class="cal-modal__close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="cal-modal__body">
            <div id="viewContent"></div>
            <div class="cal-modal__foot">
                <button onclick="editEvent()" class="cal-btn cal-btn--primary"><i class="fa-solid fa-pen"></i> <?php echo e(__('calendar.edit')); ?></button>
                <button onclick="showDeleteConfirm()" class="cal-btn cal-btn--danger"><i class="fa-solid fa-trash"></i> <?php echo e(__('calendar.delete')); ?></button>
            </div>
        </div>
    </div>
</div>


<div id="deleteModal" class="cal-modal">
    <div class="cal-modal__panel" style="max-width: 400px;">
        <div class="cal-modal__body" style="text-align: center;">
            <div class="cal-delete-icon"><i class="fa-solid fa-trash"></i></div>
            <h3 class="cal-delete-title"><?php echo e(__('calendar.delete_event')); ?></h3>
            <p class="cal-delete-msg"><?php echo e(__('calendar.delete_confirm_msg')); ?></p>
            <div class="cal-modal__foot">
                <button onclick="confirmDelete()" class="cal-btn cal-btn--danger"><?php echo e(__('calendar.delete')); ?></button>
                <button onclick="closeModal('delete')" class="cal-btn cal-btn--ghost"><?php echo e(__('calendar.cancel')); ?></button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* ╔══════════════════════════════════════════╗
       ║    CALENDAR / MEETINGS — CLEAN DESIGN   ║
       ╚══════════════════════════════════════════╝ */

    :root {
        --cal-primary: #00838f;
        --cal-primary-dark: #006570;
        --cal-primary-light: #e0f4f5;
        --cal-sidebar-bg: #0A6270;
        --cal-sidebar-dark: #074550;
        --cal-text: #1e293b;
        --cal-text-secondary: #64748b;
        --cal-text-muted: #94a3b8;
        --cal-bg: #f8fafc;
        --cal-card: #ffffff;
        --cal-border: #e2e8f0;
        --cal-border-light: #f1f5f9;
        --cal-amber: #fbbf24;
        --cal-radius: 14px;
        --cal-radius-sm: 10px;
        --cal-shadow: 0 1px 3px rgba(0,0,0,0.04);
        --cal-shadow-md: 0 4px 12px rgba(0,0,0,0.06);
    }

    /* ═══ LAYOUT ═══ */
    .cal-layout {
        display: flex;
        gap: 0;
        height: calc(100vh - 120px);
        margin: -1rem -0.75rem;
    }

    @media (min-width: 1024px) {
        .cal-layout { margin: -1.5rem; }
    }

    /* ═══ TOAST ═══ */
    .cal-toast {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        padding: 12px 20px;
        border-radius: 12px;
        color: #fff;
        font-size: 0.85rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        z-index: 10000;
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        animation: calToast 0.3s ease-out;
    }
    .cal-toast--success { background: #10b981; }
    .cal-toast--error { background: #ef4444; }
    .cal-toast button { background: none; border: none; color: #fff; cursor: pointer; opacity: 0.7; }
    @keyframes calToast { from { opacity: 0; transform: translate(-50%,-12px); } to { opacity: 1; transform: translate(-50%,0); } }

    /* ═══ SIDEBAR ═══ */
    .cal-sidebar {
        width: 280px;
        flex-shrink: 0;
        background: var(--cal-sidebar-bg);
        color: #fff;
        display: none;
        flex-direction: column;
        overflow: hidden;
    }

    @media (min-width: 1024px) {
        .cal-sidebar { display: flex; }
    }

    /* Mini Calendar */
    .cal-mini { padding: 1.25rem; }

    .cal-mini__head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
    .cal-mini__title { font-size: 1.2rem; font-weight: 800; margin: 0; }

    .cal-mini__nav { display: flex; gap: 4px; }
    .cal-mini__nav button {
        width: 26px; height: 26px; display: flex; align-items: center; justify-content: center;
        border-radius: 6px; background: transparent; color: rgba(255,255,255,0.7);
        border: none; cursor: pointer; transition: all 0.15s; font-size: 0.65rem;
    }
    .cal-mini__nav button:hover { background: rgba(255,255,255,0.12); color: #fff; }

    .cal-mini__weekdays { display: grid; grid-template-columns: repeat(7, 1fr); gap: 2px; margin-bottom: 6px; }
    .cal-mini__weekdays span { text-align: center; font-size: 0.62rem; font-weight: 700; color: rgba(255,255,255,0.5); padding: 3px 0; }

    .cal-mini__grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 2px; }

    .cal-mini__day {
        aspect-ratio: 1;
        display: flex; align-items: center; justify-content: center;
        border-radius: 50%; font-size: 0.78rem; cursor: pointer;
        color: rgba(255,255,255,0.75); transition: all 0.15s;
        font-family: 'Inter', sans-serif; position: relative;
    }
    .cal-mini__day:hover { background: rgba(255,255,255,0.1); }
    .cal-mini__day--today { background: var(--cal-amber); color: var(--cal-text); font-weight: 800; }
    .cal-mini__day--today:hover { background: var(--cal-amber); }
    .cal-mini__day--selected { background: rgba(255,255,255,0.18); color: #fff; }
    .cal-mini__day--other { color: rgba(255,255,255,0.25); }
    .cal-mini__day--event::after {
        content: ''; position: absolute; bottom: 2px;
        width: 4px; height: 4px; border-radius: 50%; background: var(--cal-amber);
    }

    /* Events List */
    .cal-events { flex: 1; overflow-y: auto; padding: 0 1rem 1rem; }

    .cal-events::-webkit-scrollbar { width: 4px; }
    .cal-events::-webkit-scrollbar-track { background: rgba(255,255,255,0.05); }
    .cal-events::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 2px; }

    .cal-events__group { margin-bottom: 8px; }

    .cal-events__group-head { display: flex; align-items: baseline; gap: 8px; padding-top: 10px; margin-bottom: 6px; }
    .cal-events__label { font-size: 0.65rem; font-weight: 800; text-transform: uppercase; color: var(--cal-amber); letter-spacing: 0.3px; }
    .cal-events__date { font-size: 0.65rem; color: var(--cal-amber); font-weight: 600; }

    .cal-events__item {
        display: flex; align-items: flex-start; gap: 8px;
        padding: 8px 10px; border-radius: 8px; cursor: pointer;
        transition: background 0.15s;
    }
    .cal-events__item:hover { background: rgba(255,255,255,0.06); }

    .cal-events__dot { width: 8px; height: 8px; border-radius: 50%; margin-top: 5px; flex-shrink: 0; }
    .cal-events__dot--green  { background: #22c55e; }
    .cal-events__dot--yellow { background: #eab308; }
    .cal-events__dot--blue   { background: #3b82f6; }
    .cal-events__dot--teal   { background: #14b8a6; }
    .cal-events__dot--purple { background: #a855f7; }
    .cal-events__dot--orange { background: #f97316; }
    .cal-events__dot--pink   { background: #ec4899; }

    .cal-events__info { flex: 1; min-width: 0; }
    .cal-events__time { font-size: 0.68rem; color: rgba(255,255,255,0.6); display: flex; align-items: center; gap: 4px; }
    .cal-events__time i { font-size: 0.55rem; }
    .cal-events__title { font-size: 0.82rem; font-weight: 700; color: #fff; line-height: 1.3; margin-top: 2px; }
    .cal-events__type { font-size: 0.6rem; font-weight: 800; text-transform: uppercase; color: rgba(255,255,255,0.8); margin-top: 2px; }
    .cal-events__loc { font-size: 0.62rem; color: rgba(255,255,255,0.5); margin-top: 2px; }

    .cal-events__empty {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        padding: 2rem 1rem; color: rgba(255,255,255,0.4); text-align: center;
    }
    .cal-events__empty i { font-size: 1.5rem; margin-bottom: 8px; }
    .cal-events__empty p { margin: 0; font-size: 0.82rem; }

    /* ═══ MAIN ═══ */
    .cal-main { flex: 1; min-width: 0; display: flex; flex-direction: column; background: var(--cal-bg); padding: 1rem; }

    /* Top Bar */
    .cal-topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-shrink: 0; flex-wrap: wrap; gap: 10px; }

    .cal-topbar__nav { display: flex; align-items: center; gap: 6px; }

    .cal-nav-btn {
        height: 34px; padding: 0 10px;
        display: flex; align-items: center; justify-content: center;
        border: 1px solid var(--cal-border); border-radius: 8px;
        background: var(--cal-card); color: var(--cal-text-secondary);
        cursor: pointer; font-size: 0.82
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\calendar\index.blade.php ENDPATH**/ ?>