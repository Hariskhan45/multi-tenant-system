<?php

namespace App\Policies;

use App\Models\Registration\Admin;
use App\Models\Registration\School;

class SchoolPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasPermissionTo('school.viewAny');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Admin $admin, School $school): bool
    {
        return $admin->hasPermissionTo('school.viewAny');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Admin $admin): bool
    {
        return $admin->hasPermissionTo('school.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Admin $admin, School $school): bool
    {
        return $admin->hasPermissionTo('school.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Admin $admin, School $school): bool
    {
        return $admin->hasPermissionTo('school.delete');
    }
}
