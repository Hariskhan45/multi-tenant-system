<?php

namespace Database\Seeders;

use Database\Seeders\Learning\AcademicYearSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PermissionsTableSeeder::class,
            // SuperadminSeeder::class,
            // RolesSeeder::class,
            // DirectoratesSeeder::class,
            // StagesSeeder::class,
            // SchoolsSeeder::class,
            ProfessionsSeeder::class,
            AcademicYearSeeder::class,
        ]);
    }
}
