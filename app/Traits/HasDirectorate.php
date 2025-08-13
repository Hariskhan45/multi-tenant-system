<?php
namespace App\Traits;

use App\Models\Registration\Admin;

trait HasDirectorate
{
    public function canAccessDirectorate(Admin $admin, int $id)
    {
        return $admin->directorate_id == null || $admin->directorate_id == $id;
    }
}
