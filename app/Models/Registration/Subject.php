<?php

namespace App\Models\Registration;

use App\Actions\Learning\DeleteSubject;
use App\Actions\Learning\UpdateOrCreateSubject as LearningUpdateOrCreateSubject;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;
use App\Models\Learning\Subject as LearningSubject;

class Subject extends Model
{
    use SoftDeletes;

    protected $connection = 'pgsql';

    protected $fillable = [
        'name',
        'stage_id',
    ];
    protected $casts = [];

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

    // ====================================================

    protected static function boot()
    {
        parent::boot();

        // Created
        static::created(function ($model) {
            LearningUpdateOrCreateSubject::execute($model);
        });

        //Updated
        static::updated(function ($model) {
            LearningUpdateOrCreateSubject::execute($model);
        });

        // Deleted
        static::deleted(function ($model) {
            DeleteSubject::execute($model);
        });

        // Restored
        static::restored(function ($model) {
            $learningSubject = LearningSubject::withTrashed()->find($model->id);
            if ($learningSubject && $learningSubject->trashed()) {
                $learningSubject->restore();
            } else {
                LearningUpdateOrCreateSubject::execute($model);
            }
        });
    }

    //------------------------------------------------------
    // Relationships
    //------------------------------------------------------

    public function stage()
    {
        return $this->belongsTo(Stage::class)->withTrashed();
    }
}
