<?php

namespace App\Livewire;

use Livewire\Component;

class Dropdown extends Component
{
    public $isOpen = false;

    public $align = 'right';

    public $width = '48';

    public $contentClasses = 'py-1 bg-white';

    public function toggle()
    {
        $this->isOpen = ! $this->isOpen;
    }

    public function close()
    {
        $this->isOpen = false;
    }

    public function render()
    {
        return view('livewire.dropdown');
    }
}
