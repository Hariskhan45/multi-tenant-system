<?php

namespace App\Models\Registration;

use App\Enums\UserRole;
use App\Models\Base\BaseUUIDModel;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;


class User extends BaseUUIDModel
{
    use Notifiable, SoftDeletes, TwoFactorAuthenticatable;


    protected $connection = 'pgsql';


    protected $fillable = [
        'role',
        'lms_id',
        'phone',
        'password_hash'
    ];

    protected $casts = [
        'role' => UserRole::class,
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

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function sessions()
    {
        return $this->hasMany(Session::class);
    }

    public function routeNotificationForOneSignal()
    {
        return ['include_external_user_ids' => $this->id];
    }
}
