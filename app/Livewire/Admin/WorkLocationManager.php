<?php

namespace App\Livewire\Admin;

use App\Models\WorkLocation;
use Livewire\Component;
use Livewire\WithPagination;

class WorkLocationManager extends Component
{
    use WithPagination;

    public $locationId;
    public $name;
    public $address;
    public $latitude;
    public $longitude;
    public $radius_meters = 100;
    public $is_active = true;

    public $isModalOpen = false;
    public $isDeleteModalOpen = false;
    public $locationIdToDelete = null;

    protected $rules = [
        'name' => 'required|string|max:255',
        'address' => 'nullable|string|max:255',
        'latitude' => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
        'radius_meters' => 'required|integer|min:10',
        'is_active' => 'boolean',
    ];

    public function render()
    {
        $locations = WorkLocation::orderBy('name')->paginate(10);
        return view('livewire.admin.work-location-manager', compact('locations'));
    }

    public function openModal()
    {
        $this->resetValidation();
        $this->reset(['locationId', 'name', 'address', 'latitude', 'longitude', 'radius_meters', 'is_active']);
        $this->radius_meters = 100;
        $this->is_active = true;
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    public function editLocation($id)
    {
        $this->resetValidation();
        $location = WorkLocation::findOrFail($id);
        $this->locationId = $location->id;
        $this->name = $location->name;
        $this->address = $location->address;
        $this->latitude = $location->latitude;
        $this->longitude = $location->longitude;
        $this->radius_meters = $location->radius_meters;
        $this->is_active = $location->is_active;

        $this->isModalOpen = true;
    }

    public function saveLocation()
    {
        $validatedData = $this->validate();

        if ($this->locationId) {
            $location = WorkLocation::findOrFail($this->locationId);
            $location->update($validatedData);
            session()->flash('message', __('تم تعديل نطاق العمل بنجاح'));
        } else {
            WorkLocation::create($validatedData);
            session()->flash('message', __('تم إضافة نطاق العمل بنجاح'));
        }

        $this->closeModal();
    }

    public function confirmDelete($id)
    {
        $this->locationIdToDelete = $id;
        $this->isDeleteModalOpen = true;
    }

    public function deleteLocation()
    {
        if ($this->locationIdToDelete) {
            $location = WorkLocation::findOrFail($this->locationIdToDelete);
            $location->delete();
            session()->flash('message', __('تم حذف نطاق العمل بنجاح'));
        }
        $this->isDeleteModalOpen = false;
        $this->locationIdToDelete = null;
    }

    public function cancelDelete()
    {
        $this->isDeleteModalOpen = false;
        $this->locationIdToDelete = null;
    }
}
