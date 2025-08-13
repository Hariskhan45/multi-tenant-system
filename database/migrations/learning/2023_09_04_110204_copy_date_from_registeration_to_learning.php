<?php

use App\Actions\Learning\UpdateOrCreateDirectorate;
use App\Actions\Learning\UpdateOrCreateStage;
use App\Actions\Learning\UpdateOrCreateSubject;
use App\Models\Learning\Directorate as LearningDirectorate;
use App\Models\Learning\Stage as LearningStage;
use App\Models\Learning\Subject as LearningSubject;
use App\Models\Registration\Directorate;
use App\Models\Registration\Stage;
use App\Models\Registration\Subject;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $dirs = Directorate::all();
        // Loop through the dirs and insert into the destination table
        foreach ($dirs as $row) {
            UpdateOrCreateDirectorate::execute($row);
        }
        $subjects = Subject::all();
        // Loop through the subjects and insert into the destination table
        foreach ($subjects as $row) {
            UpdateOrCreateSubject::execute($row);
        }

        $stages = Stage::all();
        // Loop through the stages and insert into the destination table
        foreach ($stages as $row) {
            UpdateOrCreateStage::execute($row);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        LearningSubject::truncate();
        LearningDirectorate::truncate();
        LearningStage::truncate();
    }
};
