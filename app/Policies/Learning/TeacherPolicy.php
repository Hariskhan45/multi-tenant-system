<?php

namespace App\Policies\Learning;

use App\Models\Learning\Teacher;
use App\Models\Registration\Admin;
use App\Traits\HasDirectorate;

class TeacherPolicy
{
    use HasDirectorate;
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasPermissionTo('teacher.viewAny');
    }



    /**
     * Determine whether the user can update the model.
     */
    public function update(Admin $admin, Teacher $teacher): bool
    {
        return $this->canAccessDirectorate($admin, $teacher->directorate_id) && $admin->hasPermissionTo('teacher.update');
    }


    /**
     * Determine whether the user can create models.
     */
    public function create(Admin $admin): bool
    {
        return $admin->hasPermissionTo('teacher.create');
    }


    /**
     * Determine whether the user can store models.
     */
    public function store(Admin $admin, int $dir): bool
    {
        return $this->canAccessDirectorate($admin, $dir) && $admin->hasPermissionTo('teacher.create');
    }


    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Admin $admin, Teacher $teacher): bool
    {
        return $this->canAccessDirectorate($admin, $teacher->directorate_id) && $admin->hasPermissionTo('teacher.delete');
    }

}
