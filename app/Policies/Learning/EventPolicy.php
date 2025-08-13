<?php

namespace App\Policies\Learning;

use App\Models\Learning\Event;
use App\Models\Registration\Admin;
use App\Traits\HasDirectorate;

class EventPolicy
{
    use HasDirectorate;

    /**
     * Determine whether the user can view any events.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasPermissionTo('event.viewAny');
    }

    /**
     * Determine whether the user can create events.
     */
    public function create(Admin $admin): bool
    {
        return $admin->directorate_id && $admin->hasPermissionTo('event.create');
    }

    /**
     * Determine whether the user can update the event.
     */
    public function update(Admin $admin, Event $event): bool
    {
        if (!$admin->directorate_id) {
            return false;
        }

        return (is_null($event->directorate_id) || $event->directorate_id == $admin->directorate_id) && $admin->hasPermissionTo('event.update');
    }

    /**
     * Determine whether the user can delete the event.
     */
    public function delete(Admin $admin, Event $event): bool
    {
        if (!$admin->directorate_id) {
            return false;
        }

        return (is_null($event->directorate_id) || $event->directorate_id == $admin->directorate_id) && $admin->hasPermissionTo('event.delete');
    }
}
