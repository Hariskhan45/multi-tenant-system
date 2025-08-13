<?php

namespace App\Actions\Learning;

use App\Models\Learning\Stage as LearningStage;
use App\Models\Registration\Stage;

class DeleteStage
{
    public static function execute(Stage $stage)
    {
        LearningStage::destroy($stage->id);
    }
}
