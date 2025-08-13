<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamStudentAnswer extends Model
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
    protected $table = 'exam_student_answers';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'exam_id',
        'student_id',
        'start_date',
        'complete_date',
        'score_date',
        'score',
        'correct',
        'wrong',
        'empty',
        'feedback'
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'start_date',
        'complete_date',
        'score_date',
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

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'user_id');
    }

    public function questionAnswers()
    {
        return $this->hasMany(ExamQuestionAnswer::class, 'exam_student_answers_id');
    }

    public function getTotalPointsAttribute()
    {
        return $this->questionAnswers->sum(function ($answer) {
            return $answer->question->point;
        });
    }

    public function getCorrectAnswersAttribute()
    {
        return $this->questionAnswers->filter(function ($answer) {
            return $answer->score == $answer->question->point;
        })->count();
    }

    public function getWrongAnswersAttribute()
    {
        return $this->questionAnswers->filter(function ($answer) {
            return $answer->score == 0;
        })->count();
    }

    public function getEmptyAnswersAttribute()
    {
        return $this->questionAnswers->count() - $this->correct_answers - $this->wrong_answers;
    }

    public function getCorrectAttribute()
    {
        return $this->score == $this->question->point;
    }
}
