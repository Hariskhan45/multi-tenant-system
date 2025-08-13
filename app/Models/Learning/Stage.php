<?php

namespace App\Models\Learning;

use App\Enums\StageLevel;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    use SoftDeletes;

    protected $connection = 'learning_pgsql';

    protected $fillable = [
        'id',
        'name',
        'level',
        'order',
    ];
    protected $casts = [
        'level' => StageLevel::class,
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
    // Relationships
    //------------------------------------------------------

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }
}
