<?php

namespace App\Livewire;

use Livewire\Component;

class Modal extends Component
{
    public $show = false;

    public $name;

    public $maxWidth = '2xl';

    protected $listeners = ['openModal', 'closeModal'];

    public function mount($name, $show = false, $maxWidth = '2xl')
    {
        $this->name = $name;
        $this->show = $show;
        $this->maxWidth = $maxWidth;
    }

    public function openModal($modalName)
    {
        if ($modalName === $this->name) {
            $this->show = true;
        }
    }

    public function closeModal($modalName = null)
    {
        if ($modalName === null || $modalName === $this->name) {
            $this->show = false;
        }
    }

    public function render()
    {
        return view('livewire.modal');
    }
}
