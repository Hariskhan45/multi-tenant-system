<?php

namespace App\Policies\Learning;

use App\Models\Learning\Announcement;
use App\Models\Registration\Admin;
use App\Traits\HasDirectorate;

class AnnouncementPolicy
{
    use HasDirectorate;
    /**
     * Determine whether the user can view any announcements.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasPermissionTo('announcement.viewAny');
    }

    /**
     * Determine whether the user can create announcements.
     */
    public function create(Admin $admin): bool
    {
        return $admin->directorate_id && $admin->hasPermissionTo('announcement.create');
    }

    /**
     * Determine whether the user can update the announcement.
     */
    public function update(Admin $admin, Announcement $announcement): bool
    {
        if (!$admin->directorate_id) {
            return false;
        }

        return (is_null($announcement->directorate_id) || $announcement->directorate_id == $admin->directorate_id) && $admin->hasPermissionTo('announcement.update');


    }

    /**
     * Determine whether the user can delete the announcement.
     */
    public function delete(Admin $admin, Announcement $announcement): bool
    {
        if (!$admin->directorate_id) {
            return false;
        }

        return (is_null($announcement->directorate_id) || $announcement->directorate_id == $admin->directorate_id) && $admin->hasPermissionTo('announcement.delete');
    }
}
