<?php

namespace App\Models\Learning;

use App\Enums\Gender;
use App\Enums\SubmissionType;
use App\Models\Base\BaseUUIDModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends BaseUUIDModel
{
    use SoftDeletes;

    protected $connection = 'learning_pgsql';

    protected $primaryKey = 'user_id';


    protected $fillable = [
        'user_id',
        'name',
        'gender',
        'submission_id',
        'directorate_id',
        'type',
        'class_id'
    ];

    protected $casts = [
        'type' => SubmissionType::class,
        'gender' => Gender::class,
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


    public function class()
    {
        return $this->belongsTo(EClass::class, 'class_id');
    }

    public function classes()
    {
        return $this->belongsToMany(EClass::class, ClassStudent::class, 'student_id', 'class_id')->withTimestamps('date_created', 'date_updated');
    }

    public function updateModel($attributes)
    {
        return DB::transaction(function () use ($attributes) {

            // Update the model
            $this->update($attributes);

            // Record the audit
            ClassStudent::create([
                'student_id' => $this->user_id,
                'class_id' => $this->class_id,
            ]);

            return true;
        });
    }

    public function submission()
    {
        return $this->belongsTo(\App\Models\Registration\Submission::class, 'submission_id');
    }

}
