<?php

namespace App\Models\Registration;

use App\Models\Base\BaseUUIDModel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class SubmissionVersion extends BaseUUIDModel
{
    use SoftDeletes;
    public $fillable = [];

    protected $casts = [
        'date_created' => 'datetime'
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
    const UPDATED_AT = null;

    /**
     * The name of the "deleted at" column.
     *
     * @var string|null
     */
    const DELETED_AT = 'date_deleted';

    //------------------------------------------------------
    // Accessors
    //------------------------------------------------------

    protected function pdf(): Attribute
    {
        return Attribute::make(
            get: fn ($path) => $path ? Storage::temporaryUrl($path, now()->addMinutes(5)) : null,
        );
    }

    public function getDataAttribute($value)
    {
        $data = json_decode($value, true);
        $submission = new SubmissionObject();

        foreach ($data as $key => $val) {
            $submission->setAttribute($key, $val);
        }

        return $submission;
    }

    //------------------------------------------------------
    // Relationships
    //------------------------------------------------------

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }
}
