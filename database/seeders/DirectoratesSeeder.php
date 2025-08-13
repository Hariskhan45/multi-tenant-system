<?php

namespace Database\Seeders;

use App\Models\Registration\Admin;
use App\Models\Registration\Directorate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DirectoratesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $directorates = config('directorates');

        $role = Role::updateOrCreate(
            [
                'name' => 'مسؤول مديرية'
            ],
            [
                'guard_name' => 'web',
            ]
        );

        foreach ($directorates as $directorate) {
            $directorateCreated = Directorate::updateOrCreate(
                [
                    'name' => $directorate['name']
                ]
            );

            $adminCreated = Admin::updateOrCreate(
                [
                    'directorate_id' => $directorateCreated->id,
                    'locked' => true
                ],
                [
                    'name' => ucwords(str_replace('-', ' ', $directorate['admin'])),
                    'username' => $directorate['admin'],
                    'email' => str_replace('-', '.', $directorate['admin']) . '@eschool.iq',
                    'password' => Hash::make($directorate['password'])
                ]
            );

            $adminCreated->assignRole($role);
        }
    }
}
