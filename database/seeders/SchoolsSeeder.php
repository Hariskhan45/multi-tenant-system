<?php

namespace Database\Seeders;

use App\Models\Registration\School;
use Illuminate\Database\Seeder;

class SchoolsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $school = School::updateOrCreate(
            [
                'name' => 'المدرسة افتراضية'
            ],
            [
                'code' => '00000',
                'directorate_id' => 4,
            ]
        );
    }
}
