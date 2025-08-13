<?php

namespace App\Models\Learning;

use App\Enums\Gender;
use App\Models\Base\BaseUUIDModel;
use App\Models\Registration\User;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends BaseUUIDModel
{
    protected $connection = 'learning_pgsql';
    protected $table = 'teachers';
    use SoftDeletes;

    protected $primaryKey = 'user_id';


    protected $fillable = [
        'user_id',
        'name',
        'directorate_id',
        'gender',
    ];

    protected $casts = [
        'gender' => Gender::class,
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

    // =================================================
    // relations
    // =================================================

    public function directorate()
    {
        return $this->belongsTo(Directorate::class)->withTrashed();
    }

    public function classTeachers()
    {
        return $this->hasMany(ClassTeacher::class, 'teacher_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
