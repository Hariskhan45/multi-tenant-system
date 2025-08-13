<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class ExamQuestion extends Model
{
    use SoftDeletes;

    protected $connection = 'learning_pgsql';
    protected $table = 'exam_questions';

    protected $fillable = [
        'type',
        'question',
        'options',
        'image_path',
        'attachment_path',
        'correct_answer',
        'require_solution',
        'point',
        'exam_id'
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
    // relations
    // =================================================

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function getImageUrlAttribute()
    {
        return $this->image_path
            ? Storage::disk('learning')->temporaryUrl($this->image_path, now()->addMinutes(5))
            : null;
    }

    public function getAttachmentUrlAttribute()
    {
        return $this->attachment_path
            ? Storage::disk('learning')->temporaryUrl($this->attachment_path, now()->addMinutes(5))
            : null;
    }

    public function questionAnswer()
    {
        return $this->hasOne(ExamQuestionAnswer::class, 'exam_question_id');
    }
}
