<?php

namespace App\Policies;

use App\Models\Registration\Subject;
use App\Models\Registration\Admin;

class SubjectPolicy
{
   /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasPermissionTo('subject.viewAny');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Admin $admin, Subject $subject): bool
    {
        return $admin->hasPermissionTo('subject.viewAny');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Admin $admin): bool
    {
        return $admin->hasPermissionTo('subject.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Admin $admin, Subject $subject): bool
    {
        return $admin->hasPermissionTo('subject.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Admin $admin, Subject $subject): bool
    {
        return $admin->hasPermissionTo('subject.delete');
    }
}
