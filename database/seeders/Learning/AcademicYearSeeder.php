<?php

namespace Database\Seeders\Learning;

use App\Models\Learning\AcademicYear;
use Illuminate\Database\Seeder;

class AcademicYearSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AcademicYear::firstOrCreate(
            [
                'year' => '2023/2024'
            ],
            [
                'active' => true,
                'from_date' => '2023-10-01',
                'to_date' => '2024-10-01',
            ]
        );
    }
}
