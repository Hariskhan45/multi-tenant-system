<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Added this for soft delete capability

class AnnouncementLabel extends Model
{
    use HasFactory, SoftDeletes; // Added SoftDeletes trait here

    protected $connection = 'learning_pgsql';
    protected $table = 'announcement_labels';

    protected $fillable = [
        'title',
        'color',
        'admin_id'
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



    public function announcements()
    {
        return $this->hasMany(Announcement::class, 'label_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'id');
    }
}
