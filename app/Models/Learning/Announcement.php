<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use App\Models\Registration\Admin;

class Announcement extends Model
{
    use SoftDeletes;

    protected $connection = 'learning_pgsql';
    protected $table = 'announcements';

    protected $fillable = [
        'title',
        'description',
        'cover_path',
        'attachment_path',
        'class_id',
        'stage_id',
        'directorate_id',
        'teacher_only',
        'admin_only',
        'teacher_id',
        'admin_id',
        'label_id',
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

    public function class()
    {
        return $this->belongsTo(EClass::class, 'class_id');
    }

    public function stage()
    {
        return $this->belongsTo(Stage::class, 'stage_id');
    }

    public function directorate()
    {
        return $this->belongsTo(Directorate::class, 'directorate_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id', 'user_id');
    }

    public function admin()
    {
        return $this->belongsTo(\App\Models\Registration\Admin::class, 'admin_id', 'id');
    }

    public function scopeAdminOnly($query)
    {
        return $query->where('admin_only', true);
    }

    public function label()
    {
        return $this->belongsTo(AnnouncementLabel::class, 'label_id');
    }


    // =================================================
    // accessor
    // =================================================

    public function getAttachmentUrlAttribute()
    {
        return $this->attachment_path
            ? Storage::disk('learning')->temporaryUrl($this->attachment_path, now()->addMinutes(5))
            : null;
    }

    public function getCoverUrlAttribute()
    {
        return $this->cover_path
            ? Storage::disk('learning')->temporaryUrl($this->cover_path, now()->addMinutes(5))
            : null;
    }
}
