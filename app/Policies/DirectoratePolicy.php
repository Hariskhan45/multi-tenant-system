<?php

namespace App\Policies;

use App\Models\Registration\Admin;
use App\Models\Registration\Directorate;

class DirectoratePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasPermissionTo('directorate.viewAny');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Admin $admin, Directorate $directorate): bool
    {
        return $admin->hasPermissionTo('directorate.viewAny');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Admin $admin): bool
    {
        return $admin->hasPermissionTo('directorate.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Admin $admin, Directorate $directorate): bool
    {
        return $admin->hasPermissionTo('directorate.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Admin $admin, Directorate $directorate): bool
    {
        return $admin->hasPermissionTo('directorate.delete');
    }
}
