<?php

namespace App\Policies;

use App\Models\Registration\Admin;
use App\Models\Registration\Submission;

class SubmissionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasPermissionTo('submission.viewAny');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Admin $admin, Submission $submission): bool
    {
        return $admin->hasPermissionTo('submission.viewAny');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Admin $admin, Submission $submission): bool
    {
        return $admin->hasPermissionTo('submission.update');
    }
}
