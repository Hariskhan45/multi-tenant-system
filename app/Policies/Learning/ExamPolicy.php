<?php

namespace App\Policies\Learning;

use App\Models\Registration\Admin;
use App\Traits\HasDirectorate;

class ExamPolicy
{
    use HasDirectorate;

    /**
     * Determine whether the user can view any exams.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasPermissionTo('exam.viewAny');
    }

    /**
     * Determine whether the user can view a specific exam.
     */
    public function view(Admin $admin): bool
    {
        return $admin->hasPermissionTo('exam.view');
    }
}
