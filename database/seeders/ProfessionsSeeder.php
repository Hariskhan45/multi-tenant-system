<?php

namespace Database\Seeders;

use App\Models\Registration\Profession;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class ProfessionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $professions = [
            'حداد',
            'خباز',
            'نجار',
            'ميكانيكي',
            'كهربائي',
            'سمكري',
            'خياط',
            'حلاق',
            'بائع',
            'عامل',
            'اعمال حره',
            'طاهي',
            'صباغ',
            'سباك',
            'موظف حكومي',
            'مزارع',
            'سائق',
            'فني',
            'حرفي',
            'اخرى',
            'بلا',
        ];

        foreach ($professions as $professionName) {
            Profession::updateOrCreate(['name' => $professionName], ['name' => $professionName]);
        }
    }
}
