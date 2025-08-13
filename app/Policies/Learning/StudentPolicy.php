<?php

namespace App\Policies\Learning;

use App\Traits\HasDirectorate;
use App\Models\Learning\Student;
use App\Models\Registration\Admin;

class StudentPolicy
{
    use HasDirectorate;
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasPermissionTo('student.viewAny');
    }


    /**
     * Determine whether the user can update the model.
     */
    public function update(Admin $admin, Student $student): bool
    {
        return $this->canAccessDirectorate($admin, $student->directorate_id) && $admin->hasPermissionTo('student.update');
    }
}
