<?php

namespace App\Models\Registration;

use App\Enums\SubmissionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plan extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'stage_id',
        'price',
        'submission_type',
    ];

    protected $casts = [
        'submission_type' => SubmissionType::class,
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

    public function stage()
    {
        return $this->belongsTo(Stage::class)->withTrashed();
    }
}
