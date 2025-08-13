<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class ExamQuestionAnswer extends Model
{
    use SoftDeletes;

    /**
     * The connection name for the model.
     *
     * @var string
     */
    protected $connection = 'learning_pgsql';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'exam_question_answers';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'answer',
        'attachment_path',
        'exam_question_id',
        'exam_student_answers_id',
        'score',
        'correct',
        'date_created',
        'date_updated',
        'date_deleted'
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'date_created',
        'date_updated',
        'date_deleted'
    ];

    /**
     * The name of the "created at" column.
     *
     * @var string|null
     */
    const CREATED_AT = 'date_created';

    /**
     * The name of the "updated at" column.
     *
     * @var string|null
     */
    const UPDATED_AT = 'date_updated';

    /**
     * The name of the "deleted at" column.
     *
     * @var string|null
     */
    const DELETED_AT = 'date_deleted';

    // =================================================
    // relationships
    // =================================================

    public function question()
    {
        return $this->belongsTo(ExamQuestion::class, 'exam_question_id');
    }

    public function studentAnswer()
    {
        return $this->belongsTo(ExamStudentAnswer::class, 'exam_student_answers_id');
    }

    public function getAttachmentUrlAttribute()
    {
        return $this->attachment_path
            ? Storage::disk('learning')->temporaryUrl($this->attachment_path, now()->addMinutes(5))
            : null;
    }

    public function getIsCorrectAttribute()
    {
        return $this->correct;
    }
}
