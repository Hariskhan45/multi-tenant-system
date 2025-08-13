<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    use SoftDeletes;

    protected $connection = 'learning_pgsql';


    protected $fillable = [
        'title',
        'description',
        'cover_path',
        'file_path',
        'stage_id',
        'subject_id',
        'teacher_only',
        'publish_date',
    ];

    protected $casts = [
        'publish_date' => 'datetime'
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

    //------------------------------------------------------
    // Accessors
    //------------------------------------------------------

    public function getCover()
    {
        return $this->cover_path ? Storage::temporaryUrl($this->cover_path, now()->addMinutes(5)) : null;
    }

    public function getFile()
    {
        return $this->file_path ? Storage::temporaryUrl($this->file_path, now()->addMinutes(5)) : null;
    }

    //------------------------------------------------------
    // Relationships
    //------------------------------------------------------

    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
