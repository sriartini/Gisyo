<?php

namespace App\Livewire\Admin;

use App\Models\Notification;
use Livewire\Component;

class NotificationDropdown extends Component
{
    public $notifications;
    public $unreadCount;

    public function mount()
    {
        $this->loadNotifications();
    }

    public function loadNotifications()
    {
        $this->notifications = Notification::latest()->take(8)->get();
        $this->unreadCount = Notification::unread()->count();
    }

    public function markAsRead($notificationId)
    {
        $notification = Notification::find($notificationId);
        if ($notification) {
            $notification->markAsRead();
            $this->loadNotifications();
        }
    }

    public function markAllAsRead()
    {
        Notification::unread()->update(['read_at' => now()]);
        $this->loadNotifications();
    }

    public function render()
    {
        return view('livewire.admin.notification-dropdown');
    }
}

