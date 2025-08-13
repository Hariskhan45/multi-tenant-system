<?php

namespace App\Policies;

use App\Models\Registration\Admin;
use App\Models\Registration\Stage;

class StagePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasPermissionTo('stage.viewAny');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Admin $admin, Stage $stage): bool
    {
        return $admin->hasPermissionTo('stage.viewAny');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Admin $admin): bool
    {
        return $admin->hasPermissionTo('stage.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Admin $admin, Stage $stage): bool
    {
        return $admin->hasPermissionTo('stage.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Admin $admin, Stage $stage): bool
    {
        return $admin->hasPermissionTo('stage.delete');
    }
}
