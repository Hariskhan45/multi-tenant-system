<?php

namespace App\Actions\Learning;

use App\Models\Learning\Subject as LearningSubject;
use App\Models\Registration\Subject;

class DeleteSubject
{
    public static function execute(Subject $subject)
    {
        LearningSubject::destroy($subject->id);
    }
}

