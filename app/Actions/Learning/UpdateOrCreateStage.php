<?php

namespace App\Actions\Learning;

use App\Models\Learning\Stage as LearningStage;
use App\Models\Registration\Stage;

class UpdateOrCreateStage
{
    public static function execute(Stage $stage): LearningStage | null
    {
        $stg = LearningStage::updateOrCreate(
            [
                'id' => $stage->id
            ],
            [
                'id' => $stage->id,
                'name' => $stage->name,
                'level' => $stage->level,
                'order' => $stage->order
            ]
        );
        return $stg;
    }
}
