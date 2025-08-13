<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class HomeWork extends Model
{
    protected $connection = 'learning_pgsql';
    protected $table = 'homeworks';
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'attachment_path',
        'publish_date',
        'due_date',
        'class_id',
        'subject_id',
        'teacher_id'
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

    public function class()
    {
        return $this->belongsTo(EClass::class, 'class_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id', 'user_id');
    }
    public function homeWorkSubmissions()
    {
        return $this->hasMany(HomeworkSubmission::class, 'homework_id');
    }

    public function getAttachmentUrlAttribute()
    {
        return $this->attachment_path
            ? Storage::disk('learning')->temporaryUrl($this->attachment_path, now()->addMinutes(5))
            : null;
    }
}
