<?php

namespace App\Actions\Learning;

use App\Models\Learning\Directorate as LearningDirectorate;
use App\Models\Registration\Directorate;

class UpdateOrCreateDirectorate
{
    public static function execute(Directorate $dir): LearningDirectorate | null
    {
        $stg = LearningDirectorate::updateOrCreate(
            [
                'id' => $dir->id
            ],
            [
                'id' => $dir->id,
                'name' => $dir->name,
            ]
        );
        return $stg;
    }
}
