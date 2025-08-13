<?php

namespace App\Models\Registration;

use App\Enums\SchoolGender;
use App\Enums\SchoolLevel;
use App\Enums\SchoolType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class School extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'directorate_id',
        'level',
        'gender',
        'type',
        'district',
        'subdistrict'
    ];

    protected $casts = [
        'gender' => SchoolGender::class,
        'type' => SchoolType::class,
        'level' => SchoolLevel::class,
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

    public function directorate()
    {
        return $this->belongsTo(Directorate::class)->withTrashed();
    }
}
