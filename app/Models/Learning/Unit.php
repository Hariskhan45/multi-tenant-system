<?php

namespace App\Models\Learning;

use App\Enums\TranscodeStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use App\Events\VideoNeedsTranscoding;

class Unit extends Model
{
    use SoftDeletes;

    protected $connection = 'learning_pgsql';


    protected $fillable = [
        'title',
        'description',
        'video_path',
        'video_id',
        'section_id',
        'order',
        'publish_date',
        'transcode_status',
        'duration',
        'm3u8_url',
        'encoded_urls',
    ];

    protected $casts = [
        'transcode_status' => TranscodeStatus::class,
        'publish_date' => 'datetime'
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
    // Accessors
    //------------------------------------------------------

    public function getVideo()
    {
        return $this->video_path ? Storage::temporaryUrl($this->video_path, now()->addMinutes(5)) : null;
    }

    public function getEncodedUrlsAttribute($value)
    {
        return json_encode(json_decode($value), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    //------------------------------------------------------
    // Relationships
    //------------------------------------------------------

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function attachments()
    {
        return $this->hasMany(UnitAttachment::class);
    }

    public static function canRetryTranscoding()
    {
        return self::where('transcode_status', TranscodeStatus::Failed)
                   ->orWhere(function($query) {
                       $query->where('transcode_status', TranscodeStatus::Transcoding)
                             ->where('last_transcode_status_change', '<', now()->subDay());
                   })
                   ->get();
    }

    public function retryTranscoding()
    {
        $this->refresh();
        event(new VideoNeedsTranscoding($this));
        $this->last_transcode_status_change = now();
        $this->save();
    }

}
