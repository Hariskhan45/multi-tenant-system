<?php

namespace App\Actions\Learning;

use App\Enums\UserRole;
use App\Models\Learning\AcademicYear;
use App\Models\Learning\ClassStudent;
use App\Models\Learning\Directorate;
use App\Models\Learning\EClass;
use App\Models\Learning\Stage;
use App\Models\Learning\Student;
use App\Models\Registration\Submission;


class RegisterStudent
{
    public static function execute(Submission $submission): Student | null
    {
        $studentCreated = null;
        $directorate = Directorate::findOrFail($submission->directorate_id);
        $stage = Stage::findOrFail($submission->stage_id);
        $year = AcademicYear::where('active', true)->firstOrFail();
        $class = EClass::firstOrCreate(
            [
                'directorate_id' => $directorate->id,
                'stage_id' => $stage->id,
                'academic_year_id' => $year->id,
            ],
            [
                'name' => $stage->name . '-أ'
            ]
        );
        $studentCreated = Student::updateOrCreate(
            [
                'user_id' => $submission->user_id,
            ],
            [
                'name' => $submission->getFullName(),
                'gender' => $submission->gender,
                'type' => $submission->type,
                'submission_id' => $submission->id,
                'directorate_id' => $directorate->id,
                'class_id' => $class->id
            ]
        );

        $user = $submission->user;
        $user->avatar = $submission->getRawOriginal('photo');
        $user->role = UserRole::Student;
        $user->save();

        ClassStudent::updateOrCreate([
            'student_id' => $studentCreated->user_id,
            'class_id' => $class->id,
        ]);

        return $studentCreated;
    }
}
