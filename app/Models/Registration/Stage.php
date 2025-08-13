<?php

namespace App\Models\Registration;

use App\Actions\Learning\DeleteStage;
use App\Actions\Learning\UpdateOrCreateStage as LearningUpdateOrCreateStage;
use App\Enums\AllowedType;
use App\Enums\StageLevel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class Stage extends Model
{
    use SoftDeletes;

    protected $connection = 'pgsql';

    protected $fillable = [
        'name',
        'level',
        'order',
        'allowed_types',
    ];
    protected $casts = [
        'level' => StageLevel::class,
        'allowed_types' => AllowedType::class,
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

    // ====================================================

    protected static function boot()
    {
        parent::boot();

        // Created
        static::created(function ($model) {
            LearningUpdateOrCreateStage::execute($model);
        });

        //Updated
        static::updated(function ($model) {
            LearningUpdateOrCreateStage::execute($model);
        });

        //deleted
        static::deleted(function ($model) {
            DeleteStage::execute($model);
        });
        // Restored
        static::restored(function ($model) {
            LearningUpdateOrCreateStage::execute($model);
        });
    }

    //------------------------------------------------------
    // Relationships
    //------------------------------------------------------

    public function plans()
    {
        return $this->hasMany(Plan::class)->withTrashed();
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class)->withTrashed();
    }
}
