<?php

namespace App\Models\Registration;

use App\Enums\SubmissionStatus;
use App\Models\Base\BaseUUIDModel;

class History extends BaseUUIDModel
{
    public $fillable = [
        'status',
        'comment',
        'changed_at',
        'submission_id',
        'admin_id',
    ];

    protected $casts = [
        'status' => SubmissionStatus::class,
        'changed_at' => 'datetime',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    //------------------------------------------------------
    // Relationships
    //------------------------------------------------------

    public function admin()
    {
        return $this->belongsTo(Admin::class)->withTrashed()->withDefault(function (Admin $admin, History $history) {
            if ($history->admin_id == null) {
                $admin->name = __('entity.history.student');
            } else {
                $admin->name = __('entity.history.unknown');
            }
        });
    }
}
