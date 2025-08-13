<?php

namespace App\Actions\Learning;

use App\Models\Learning\Subject as LearningSubject;
use App\Models\Registration\Subject;
use Illuminate\Support\Facades\Log;

class UpdateOrCreateSubject
{
    public static function execute(Subject $subject): ?LearningSubject
{
    try {
        $stage = $subject->stage;
        UpdateOrCreateStage::execute($stage);

        $learningSubject = LearningSubject::updateOrCreate(
            ['id' => $subject->id],
            [
                'name' => $subject->name,
                'stage_id' => $subject->stage_id,
            ]
        );
        return $learningSubject;
    } catch (\Exception $e) {
        Log::error("Exception in UpdateOrCreateSubject::execute: " . $e->getMessage());
        return null;
    }
}
}
