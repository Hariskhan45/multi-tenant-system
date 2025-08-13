<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class UnitAttachment extends Model
{
    use SoftDeletes;

    protected $connection = 'learning_pgsql';


    protected $fillable = [
        'title',
        'file_path',
        'unit_id',
        'extension'
    ];

    protected $casts = [
        'publish_date' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        $updateAttachmentExt = function ($model) {
            if ($model->isDirty('file_path')) {
                if (empty($model->file_path)) {
                    $model->forceDelete();
                }
                else {
                    $model->extension = pathinfo($model->file_path, PATHINFO_EXTENSION);
                    if(empty($model->extension)) {
                        $model->forceDelete();
                    }
                }
            }

        };

        static::creating(function ($model) {
            if (empty($model->file_path)) {
                return false;
            }
            else {
                $model->extension = pathinfo($model->file_path, PATHINFO_EXTENSION);
                if(empty($model->extension)) {
                    return false;
                }
            }
        });
        static::updating($updateAttachmentExt);
    }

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
    // Accessors
    //------------------------------------------------------

    public function getFile()
    {
        return $this->file_path ? Storage::disk('learning')->temporaryUrl($this->file_path, now()->addMinutes(5)) : null;
    }

    //------------------------------------------------------
    // Relationships
    //------------------------------------------------------

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
