<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class HomeworkSubmission extends Model
{
    protected $connection = 'learning_pgsql';
    protected $table = 'homework_submissions';
    use SoftDeletes;

    protected $fillable = [
        'homework_id',
        'student_id',
        'description',
        'attachment_path',
        'submission_date',
        'score_date',
        'score'
    ];

    const CREATED_AT = 'date_created';
    const UPDATED_AT = 'date_updated';
    const DELETED_AT = 'date_deleted';

    // =================================================
    // relations
    // =================================================

    public function homework()
    {
        return $this->belongsTo(HomeWork::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'user_id');
    }

    // Inside HomeworkSubmission Model

    public function getAttachmentUrlAttribute()
    {
        return $this->attachment_path
            ? Storage::disk('learning')->temporaryUrl($this->attachment_path, now()->addMinutes(5))
            : null;
    }


}
