<?php

namespace Database\Seeders;

use App\Models\Registration\Stage;
use App\Models\Registration\Subject;
use App\Enums\StageLevel;
use App\Enums\SubmissionType;
use App\Models\Registration\Plan;
use Illuminate\Database\Seeder;

class StagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $primary = config('stages.primary');

        $secondary = config('stages.secondary');

        foreach ($primary as $stage) {
            $stg = Stage::updateOrCreate(
                [
                    'name' => $stage['name']
                ],
                [
                    'level' => $stage['level'],
                    'order' => $stage['order'],
                    'allowed_types' => $stage['allowed_types'],
                ]
            );
            Plan::updateOrCreate([
                'submission_type' => SubmissionType::HomeSchooler,
                'stage_id' => $stg->id
            ],[
                'price' => 30000
            ]);
            Plan::updateOrCreate([
                'submission_type' => SubmissionType::Retrograduate,
                'stage_id' => $stg->id
            ],[
                'price' => 30000
            ]);

            collect($stage['subjects'])->map(function ($subject) use ($stg) {
                Subject::updateOrCreate([
                    'name' => $subject,
                    'stage_id' => $stg->id
                ]);
            });
        }

        foreach ($secondary as $stage) {
            $stg = Stage::updateOrCreate(
                [
                    'name' => $stage['name']
                ],
                [
                    'level' => $stage['level'],
                    'order' => $stage['order'],
                    'allowed_types' => $stage['allowed_types'],
                ]
            );


            Plan::updateOrCreate([
                'submission_type' => SubmissionType::HomeSchooler,
                'stage_id' => $stg->id
            ],[
                'price' => 30000
            ]);
            Plan::updateOrCreate([
                'submission_type' => SubmissionType::Retrograduate,
                'stage_id' => $stg->id
            ],[
                'price' => 30000
            ]);

            collect($stage['subjects'])->map(function ($subject) use ($stg){
                Subject::updateOrCreate([
                    'name' => $subject,
                    'stage_id' => $stg->id
                ]);
            });
        }
    }
}
