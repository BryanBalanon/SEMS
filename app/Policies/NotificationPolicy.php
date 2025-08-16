<?php

namespace App\Policies;

use App\Models\Notification;
use App\Models\User;

class NotificationPolicy
{
    public function viewAny(User $user)
    {
        return true; // Users can view their own notifications
    }

    public function view(User $user, Notification $notification)
    {
        return $user->id === $notification->user_id;
    }

    public function create(User $user)
    {
        return false; // Notifications are created by the system, not users
    }

    public function update(User $user, Notification $notification)
    {
        return $user->id === $notification->user_id;
    }

    public function delete(User $user, Notification $notification)
    {
        return $user->id === $notification->user_id;
    }
}
