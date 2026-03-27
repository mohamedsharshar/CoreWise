<?php

namespace App\Livewire;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Sidebar extends Component
{
    public function render()
    {
        return view('livewire.sidebar', [
            'mobileUnreadNotifications' => Auth::check()
                ? Notification::forUser(Auth::id())->unread()->count()
                : 0,
        ]);
    }
}
