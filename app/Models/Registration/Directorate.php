<?php

namespace App\Models\Registration;

use App\Actions\Learning\DeleteDirectorate;
use App\Actions\Learning\UpdateOrCreateDirectorate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class Directorate extends Model
{
    use SoftDeletes;

    protected $connection = 'pgsql';

    protected $fillable = [
        'name'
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
            UpdateOrCreateDirectorate::execute($model);
        });

        //Updated
        static::updated(function ($model) {
            UpdateOrCreateDirectorate::execute($model);
        });

        static::deleted(function ($model) {
            DeleteDirectorate::execute($model);
        });

    }

    //------------------------------------------------------
    // Relationships
    //------------------------------------------------------

    public function admins()
    {
        return $this->hasMany(Admin::class)->withTrashed();
    }

    public function schools()
    {
        return $this->hasMany(School::class)->withTrashed();
    }

    public function scopeCurrentUser(Builder $query): void
    {
        if (auth()->user()->directorate_id != null) {
            $query->where('id', auth()->user()->directorate_id);
        }
    }
}
