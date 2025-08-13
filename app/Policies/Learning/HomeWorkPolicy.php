<?php

namespace App\Policies\Learning;

use App\Models\Learning\HomeWork;
use App\Models\Registration\Admin;
use App\Traits\HasDirectorate;

class HomeWorkPolicy
{
    use HasDirectorate;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasPermissionTo('homework.viewAny');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Admin $admin, HomeWork $homework): bool
        {
            $directorate_id = $homework->class->directorate_id;

            if (is_null($directorate_id)) {
                return false;
            }

            return $this->canAccessDirectorate($admin, $directorate_id) && $admin->hasPermissionTo('homework.view');
        }

}
