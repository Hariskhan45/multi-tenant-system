<?php

namespace App\Policies\Learning;

use App\Models\Learning\Course;
use App\Models\Registration\Admin;

class CoursePolicy
{
   /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasPermissionTo('course.viewAny');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Admin $admin): bool
    {
        return $admin->hasPermissionTo('course.viewAny');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Admin $admin): bool
    {
        return $admin->hasPermissionTo('course.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Admin $admin, Course $course): bool
    {
        return $admin->hasPermissionTo('course.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Admin $admin, Course $course): bool
    {
        return $admin->hasPermissionTo('course.delete');
    }
}
