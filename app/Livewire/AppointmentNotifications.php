<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use App\Models\Notification;

class AppointmentNotifications extends Component
{
    public $notifications = [];
    public $unreadCount = 0;
    public $limit = 10;

    public function mount()
    {
        $this->loadNotifications();
    }

    public function loadNotifications()
    {
        $user = auth()->user();

        if (auth()->user()->isImpersonating()) {
            $user = User::find(session()->get('impersonate'));
        }

        $this->notifications = Notification::where('user_id', $user->id)
            ->latest()
            ->take($this->limit)
            ->get();

        $this->unreadCount = Notification::where('user_id', $user->id)
            ->where('read', false)
            ->count();
    }

    public function loadMore()
    {
        $this->limit += 10;
        $this->loadNotifications();
    }

    public function markAsRead($id)
    {
        Notification::where('id', $id)->update(['read' => true]);
        $this->loadNotifications();
        return redirect()->to('kanban/1/lists');
    }

    public function markAllAsRead()
    {
        $user = auth()->user();

        if (auth()->user()->isImpersonating()) {
            $user = User::find(session()->get('impersonate'));
        }

        Notification::where('user_id', $user->id)->update(['read' => true]);
        $this->loadNotifications();
    }

    public function render()
    {
        return view('livewire.appointment-notifications');
    }
}