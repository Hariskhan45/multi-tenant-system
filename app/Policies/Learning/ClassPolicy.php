<?php

namespace App\Policies\Learning;

use App\Models\Learning\EClass;
use App\Models\Registration\Admin;
use App\Traits\HasDirectorate;
use Illuminate\Support\Facades\Log;

class ClassPolicy
{

    use HasDirectorate;
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasPermissionTo('class.viewAny');
    }


    /**
     * Determine whether the user can view the model.
     */
    public function view(Admin $admin, EClass $class): bool
    {
        return $this->canAccessDirectorate($admin, $class->directorate_id) && $admin->hasPermissionTo('class.viewAny');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Admin $admin, EClass $class): bool
    {
        return  $this->canAccessDirectorate($admin, $class->directorate_id) && $admin->hasPermissionTo('class.update');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Admin $admin): bool
    {
        return $admin->hasPermissionTo('class.create');
    }


     /**
     * Determine whether the user can create models.
     */
    public function store(Admin $admin, int $dir): bool
    {
        return $this->canAccessDirectorate($admin, $dir) && $admin->hasPermissionTo('class.create');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Admin $admin, EClass $class): bool
    {
        return $this->canAccessDirectorate($admin, $class->directorate_id) && $admin->hasPermissionTo('class.delete');
    }
}
