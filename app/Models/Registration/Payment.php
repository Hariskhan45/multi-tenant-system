<?php

namespace App\Models\Registration;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Base\BaseUUIDModel;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends BaseUUIDModel
{
    use SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'method' => PaymentMethod::class,
        'status' => PaymentStatus::class,
        'date_created' => 'datetime',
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

    public function submission()
    {
        return $this->belongsTo(Submission::class)->withTrashed();
    }
}
