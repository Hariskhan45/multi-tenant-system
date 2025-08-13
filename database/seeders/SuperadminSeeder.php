<?php

namespace Database\Seeders;

use App\Models\Registration\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SuperadminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Admin::firstOrCreate(
            [
                'username' => 'superadmin'
            ],
            [
                'name' => 'Superadmin',
                'email' => 'superadmin@eschool.iq',
                'password' => Hash::make('7#RnYT1A56vQ2zD8'),
                'locked' => true,
            ]
        );

        $role = Role::updateOrCreate(['name' => 'superadmin']);

        $admin->assignRole($role);
    }
}
