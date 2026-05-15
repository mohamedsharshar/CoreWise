<?php

namespace App\Livewire;

use Livewire\Component;

class HeaderDropdowns extends Component
{
    public $langMenuOpen = false;

    public $profileMenuOpen = false;

    public function toggleLangMenu()
    {
        $this->profileMenuOpen = false;
        $this->langMenuOpen = ! $this->langMenuOpen;
    }

    public function toggleProfileMenu()
    {
        $this->langMenuOpen = false;
        $this->profileMenuOpen = ! $this->profileMenuOpen;
    }

    public function closeMenus()
    {
        $this->langMenuOpen = false;
        $this->profileMenuOpen = false;
    }

    public function render()
    {
        return view('livewire.header-dropdowns');
    }
}
