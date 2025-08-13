<?php

namespace App\Actions\Learning;

use App\Models\Registration\Directorate;
use App\Models\Learning\Directorate as LearningDirectorate;


class DeleteDirectorate
{
    public static function execute(Directorate $dir)
    {
        LearningDirectorate::destroy($dir->id);
    }
}
