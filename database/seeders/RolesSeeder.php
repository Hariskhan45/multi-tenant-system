<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Role::firstOrCreate(
            [
                'name' => 'مدير نظام'
            ],
            [
                'guard_name' => 'web',
            ]
        );

        $admin->givePermissionTo(Permission::all());

        $manager = Role::firstOrCreate(
            [
                'name' => 'مسؤول مديرية'
            ],
            [
                'guard_name' => 'web',
            ]
        );

        $manager->givePermissionTo([
            'submission.viewAny',
            'submission.update'
        ]);

        $reviewer = Role::firstOrCreate(
            [
                'name' => 'مدقق مديرية'
            ],
            [
                'guard_name' => 'web',
            ]
        );

        $reviewer->givePermissionTo([
            'submission.viewAny',
            'submission.update'
        ]);
    }
}
