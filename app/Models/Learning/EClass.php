<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EClass extends Model
{
    use SoftDeletes;

    protected $connection = 'learning_pgsql';
    protected $table = 'classes';


    protected $fillable = [
        'name',
        'stage_id',
        'directorate_id',
        'academic_year_id'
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

    public function stage()
    {
        return $this->belongsTo(Stage::class)->withTrashed();
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'class_students', 'class_id','student_id');
    }
}
