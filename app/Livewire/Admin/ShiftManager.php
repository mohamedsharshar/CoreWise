<?php

namespace App\Livewire\Admin;

use App\Models\Shift;
use Carbon\Carbon;
use Livewire\Component;

class ShiftManager extends Component
{
    public $shifts = [];
    public $isModalOpen = false;
    public $isDeleteModalOpen = false;
    public $shiftToDelete = null;
    public $isShowModalOpen = false;
    public $shiftToShow = null;

    // Form fields
    public $shiftId = null;
    public $name = '';
    public $name_en = '';
    public $shift_type = 'fixed';
    public $start_time = '09:00';
    public $end_time = '17:00';
    public $is_overnight = false;
    public $grace_before = 15;
    public $grace_after = 0;
    public $attendance_cutoff_minutes = 120;
    public $late_grace_time = 15;
    public $early_leave_grace_time = 15;
    public $break_duration = 0;
    public $working_days = [0, 1, 2, 3, 4]; // Default Sunday to Thursday
    public $is_overtime_allowed = false;
    public $is_active = true;

    protected $rules = [
        'name' => 'required|string|max:255',
        'name_en' => 'nullable|string|max:255',
        'shift_type' => 'required|in:fixed,flexible',
        'start_time' => 'required',
        'end_time' => 'required',
        'is_overnight' => 'boolean',
        'grace_before' => 'integer|min:0',
        'grace_after' => 'integer|min:0',
        'attendance_cutoff_minutes' => 'integer|min:0',
        'late_grace_time' => 'integer|min:0',
        'early_leave_grace_time' => 'integer|min:0',
        'break_duration' => 'integer|min:0',
        'working_days' => 'array',
        'is_overtime_allowed' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function mount()
    {
        $this->loadShifts();
    }

    public function loadShifts()
    {
        $this->shifts = Shift::orderBy('id', 'desc')->get();
    }

    public function openModal()
    {
        $this->resetInputFields();
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    public function resetInputFields()
    {
        $this->shiftId = null;
        $this->name = '';
        $this->name_en = '';
        $this->shift_type = 'fixed';
        $this->start_time = '09:00';
        $this->end_time = '17:00';
        $this->is_overnight = false;
        $this->grace_before = 15;
        $this->grace_after = 0;
        $this->attendance_cutoff_minutes = 120;
        $this->late_grace_time = 15;
        $this->early_leave_grace_time = 15;
        $this->break_duration = 0;
        $this->working_days = [0, 1, 2, 3, 4];
        $this->is_overtime_allowed = false;
        $this->is_active = true;
    }

    public function editShift($id)
    {
        $shift = Shift::findOrFail($id);
        $this->shiftId = $shift->id;
        $this->name = $shift->name;
        $this->name_en = $shift->name_en;
        $this->shift_type = $shift->shift_type;
        // Format times for HTML input (H:i)
        $this->start_time = Carbon::parse($shift->start_time)->format('H:i');
        $this->end_time = Carbon::parse($shift->end_time)->format('H:i');
        $this->is_overnight = $shift->is_overnight;
        $this->grace_before = $shift->grace_before;
        $this->grace_after = $shift->grace_after;
        $this->attendance_cutoff_minutes = $shift->attendance_cutoff_minutes;
        $this->late_grace_time = $shift->late_grace_time;
        $this->early_leave_grace_time = $shift->early_leave_grace_time;
        $this->break_duration = $shift->break_duration;
        $this->working_days = is_array($shift->working_days) ? $shift->working_days : json_decode((string) $shift->working_days, true) ?? [];
        $this->is_overtime_allowed = $shift->is_overtime_allowed;
        $this->is_active = $shift->is_active;

        $this->isModalOpen = true;
    }

    public function saveShift()
    {
        $this->validate();

        $start = Carbon::parse($this->start_time);
        $end = Carbon::parse($this->end_time);

        if ($this->is_overnight) {
            $end->addDay();
        }

        $expectedMinutes = $start->diffInMinutes($end) - $this->break_duration;

        Shift::updateOrCreate(['id' => $this->shiftId], [
            'name' => $this->name,
            'name_en' => $this->name_en,
            'shift_type' => $this->shift_type,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'is_overnight' => $this->is_overnight,
            'grace_before' => $this->grace_before,
            'grace_after' => $this->grace_after,
            'attendance_cutoff_minutes' => $this->attendance_cutoff_minutes,
            'late_grace_time' => $this->late_grace_time,
            'early_leave_grace_time' => $this->early_leave_grace_time,
            'break_duration' => $this->break_duration,
            'working_days' => $this->working_days,
            'is_overtime_allowed' => $this->is_overtime_allowed,
            'is_active' => $this->is_active,
            'expected_work_minutes' => $expectedMinutes,
            'company_id' => auth()->user()->company_id ?? null,
        ]);

        $this->closeModal();
        $this->loadShifts();
        session()->flash('message', 'تم حفظ الشيفت بنجاح!');
    }

    public function confirmDelete($id)
    {
        $this->shiftToDelete = $id;
        $this->isDeleteModalOpen = true;
    }

    public function cancelDelete()
    {
        $this->isDeleteModalOpen = false;
        $this->shiftToDelete = null;
    }

    public function deleteShift()
    {
        if ($this->shiftToDelete) {
            Shift::findOrFail($this->shiftToDelete)->delete();
            $this->loadShifts();
            session()->flash('message', __('shifts.deleted_successfully') ?? 'تم حذف الشيفت بنجاح!');
        }
        $this->cancelDelete();
    }

    public function showShift($id)
    {
        $this->shiftToShow = Shift::findOrFail($id);
        $this->isShowModalOpen = true;
    }

    public function closeShowModal()
    {
        $this->isShowModalOpen = false;
        $this->shiftToShow = null;
    }

    public function render()
    {
        return view('livewire.admin.shift-manager');
    }
}
