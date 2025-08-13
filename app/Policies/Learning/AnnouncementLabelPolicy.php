<?php

namespace App\Policies\Learning;

use App\Models\Learning\AnnouncementLabel;
use App\Models\Registration\Admin;
use App\Traits\HasDirectorate;

class AnnouncementLabelPolicy
{
    use HasDirectorate;

    /**
     * Determine whether the user can view any announcement labels.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasPermissionTo('announcementLabel.viewAny');
    }

    /**
     * Determine whether the user can view the announcement label.
     */
    public function view(Admin $admin): bool
    {
        return $admin->hasPermissionTo('announcementLabel.view');
    }

    /**
     * Determine whether the user can create announcement labels.
     */
    public function create(Admin $admin): bool
    {
        return $admin->hasPermissionTo('announcementLabel.create');
    }

    /**
     * Determine whether the user can update the announcement label.
     */
    public function update(Admin $admin, AnnouncementLabel $announcementLabel): bool
    {
        return $admin->hasPermissionTo('announcementLabel.update');
    }

    /**
     * Determine whether the user can delete the announcement label.
     */
    public function delete(Admin $admin, AnnouncementLabel $announcementLabel): bool
    {
        return $admin->hasPermissionTo('announcementLabel.delete');
    }
}
