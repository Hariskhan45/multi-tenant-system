<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;


class Directorate extends Model
{
    use SoftDeletes;

    protected $connection = 'learning_pgsql';

    protected $fillable = [
        'id',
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

    public function scopeCurrentUser(Builder $query): void
    {
        if (auth()->user()->directorate_id != null) {
            $query->where('id', auth()->user()->directorate_id);
        }
    }

}
