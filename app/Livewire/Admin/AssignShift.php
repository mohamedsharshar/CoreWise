<?php

namespace App\Livewire\Admin;

use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class AssignShift extends Component
{
    use WithPagination;

    public $employeeId = null;
    public ?User $employee = null;
    public $selectedShiftId = null;
    public $startDate;
    public $shifts = [];
    
    public $isAssignModalOpen = false;
    
    public $isHistoryModalOpen = false;
    public $shiftHistory = [];
    
    public $isEditModalOpen = false;
    public $editStartDate;
    
    public $isUnassignModalOpen = false;

    protected function rules()
    {
        return [
            'employeeId' => 'required|exists:users,id',
            'selectedShiftId' => 'required|exists:shifts,id',
            'startDate' => 'required|date',
        ];
    }

    public function mount($employeeId = null)
    {
        $this->startDate = date('Y-m-d');
        $this->shifts = Shift::where('is_active', true)->get();
        
        if ($employeeId) {
            $this->openAssignModal($employeeId);
        }
    }

    public function openAssignModal($employeeId)
    {
        $this->resetValidation();
        $this->employeeId = $employeeId;
        $this->employee = User::findOrFail($employeeId);
        $this->loadEmployeeData();
        $this->isAssignModalOpen = true;
    }

    public function closeAssignModal()
    {
        $this->isAssignModalOpen = false;
        $this->employeeId = null;
        $this->employee = null;
        $this->selectedShiftId = null;
        $this->resetValidation();
    }

    public function openHistoryModal($employeeId)
    {
        $this->employee = User::findOrFail($employeeId);
        $this->shiftHistory = $this->employee->shifts()->orderByPivot('start_date', 'desc')->get();
        $this->isHistoryModalOpen = true;
    }

    public function closeHistoryModal()
    {
        $this->isHistoryModalOpen = false;
        $this->shiftHistory = [];
        $this->employee = null;
    }

    public function openEditModal($employeeId)
    {
        $this->resetValidation();
        $this->employee = User::findOrFail($employeeId);
        $currentShift = $this->employee->currentShift()->first();
        if ($currentShift) {
            $this->editStartDate = $currentShift->pivot->start_date;
            $this->isEditModalOpen = true;
        }
    }

    public function updateAssignment()
    {
        $this->validate(['editStartDate' => 'required|date']);
        $currentShift = $this->employee->currentShift()->first();
        if ($currentShift) {
            $this->employee->shifts()->updateExistingPivot($currentShift->id, [
                'start_date' => $this->editStartDate
            ]);
            session()->flash('success', 'تم تعديل تاريخ البدء بنجاح.');
            $this->closeEditModal();
        }
    }

    public function closeEditModal()
    {
        $this->isEditModalOpen = false;
        $this->employee = null;
        $this->editStartDate = null;
        $this->resetValidation();
    }

    public function confirmUnassign($employeeId)
    {
        $this->employee = User::findOrFail($employeeId);
        $this->isUnassignModalOpen = true;
    }

    public function unassignShift()
    {
        $currentShift = $this->employee->currentShift()->first();
        if ($currentShift) {
            $this->employee->shifts()->updateExistingPivot($currentShift->id, [
                'end_date' => Carbon::now()->toDateString(),
                'is_active' => false,
            ]);
            session()->flash('success', 'تم إلغاء تعيين الشيفت بنجاح.');
            $this->closeUnassignModal();
        }
    }

    public function closeUnassignModal()
    {
        $this->isUnassignModalOpen = false;
        $this->employee = null;
    }



    public function loadEmployeeData()
    {
        if ($this->employee) {
            $currentShift = $this->employee->currentShift()->first();
            if ($currentShift) {
                $this->selectedShiftId = $currentShift->id;
            } else {
                $this->selectedShiftId = null;
            }
        }
    }

    public function assign()
    {
        $this->validate();

        $newShiftId = $this->selectedShiftId;
        $startDate = Carbon::parse($this->startDate);

        $currentShift = $this->employee->currentShift()->first();

        if ($currentShift) {
            if ($currentShift->id == $newShiftId) {
                session()->flash('warning', 'الموظف موجود بالفعل في هذا الشيفت.');
                $this->closeAssignModal();
                return;
            }

            // إغلاق الشيفت القديم
            $this->employee->shifts()->updateExistingPivot($currentShift->id, [
                'end_date' => $startDate->copy()->subDay()->toDateString(),
                'is_active' => false,
            ]);
        }

        // إضافة الشيفت الجديد
        $this->employee->shifts()->attach($newShiftId, [
            'start_date' => $startDate->toDateString(),
            'end_date' => null,
            'is_active' => true,
        ]);

        session()->flash('success', 'تم تعيين الشيفت للموظف بنجاح.');
        $this->employee->refresh();
        $this->closeAssignModal();
    }

    public function render()
    {
        $currentShift = $this->employee ? $this->employee->currentShift()->first() : null;
        $employees = User::where('employment_status', 'active')->paginate(10);
        return view('livewire.admin.assign-shift', compact('currentShift', 'employees'));
    }
}
