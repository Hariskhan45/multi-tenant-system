<?php

namespace App\Models\Registration;

use App\Actions\Learning\RegisterStudent;
use App\Enums\Gender;
use App\Enums\SubmissionStatus;
use App\Enums\SubmissionType;
use App\Models\Base\BaseUUIDModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;

class Submission extends BaseUUIDModel
{
    use SoftDeletes;
    protected $connection = 'pgsql';
    protected $table = 'submissions';

    public $fillable = [
        'status',
    ];

    protected $casts = [
        'type' => SubmissionType::class,
        'status' => SubmissionStatus::class,
        'gender' => Gender::class,
        'birth_date' => 'date',
        'unified_id_date' => 'date',
        'date_created' => 'datetime',
        'document_list' => 'array'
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
    // Mutators
    //------------------------------------------------------
    public function setStatusAttribute($value)
    {
        if ($value == SubmissionStatus::Approved->value) {
            RegisterStudent::execute($this->getSubmissionFull());

            // flag renew on all user sessions
            Session::where('user_id', $this->user_id)->update([
                'renew' => true
            ]);
        }

        $this->attributes['status'] = $value;
    }

    //------------------------------------------------------
    // Accessors
    //------------------------------------------------------

    protected function photo(): Attribute
    {
        return Attribute::make(
            get: fn ($path) => $path ? Storage::temporaryUrl($path, now()->addMinutes(5)) : null,
        );
    }

    protected function identityFront(): Attribute
    {
        return Attribute::make(
            get: fn ($path) => $path ? Storage::temporaryUrl($path, now()->addMinutes(5)) : null,
        );
    }

    protected function identityBack(): Attribute
    {
        return Attribute::make(
            get: fn ($path) => $path ? Storage::temporaryUrl($path, now()->addMinutes(5)) : null,
        );
    }

    protected function residenceFront(): Attribute
    {
        return Attribute::make(
            get: fn ($path) => $path ? Storage::temporaryUrl($path, now()->addMinutes(5)) : null,
        );
    }

    protected function residenceBack(): Attribute
    {
        return Attribute::make(
            get: fn ($path) => $path ? Storage::temporaryUrl($path, now()->addMinutes(5)) : null,
        );
    }

    public function getFullName()
    {
        return "{$this->first_name} {$this->second_name} {$this->third_name} {$this->fourth_name} {$this->last_name}";
    }

    public function getMotherFullName()
    {
        return "{$this->mother_first_name} {$this->mother_second_name} {$this->mother_third_name}";
    }

    public function getDateCreatedAttribute($value)
    {
        return Carbon::parse($value)->setTimezone('Asia/Baghdad');
    }

    public function getDateUpdatedAttribute($value)
    {
        return Carbon::parse($value)->setTimezone('Asia/Baghdad');
    }

    //------------------------------------------------------
    // Relationships
    //------------------------------------------------------

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function directorate()
    {
        return $this->belongsTo(Directorate::class)->withTrashed();
    }

    public function stage()
    {
        return $this->belongsTo(Stage::class)->withTrashed();
    }

    public function school()
    {
        return $this->belongsTo(School::class)->withTrashed();
    }

    public function profession()
    {
        return $this->belongsTo(Profession::class)->withTrashed();
    }

    public function histories()
    {
        return $this->hasMany(History::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class)->withTrashed();
    }

    public function versions()
    {
        return $this->hasMany(SubmissionVersion::class);
    }

    public function getSubmissionFull()
    {
        return $this->with(['user', 'directorate', 'stage'])->where('id', $this->id)->first();
    }

    public function scopeSearchFullName(Builder $query, $searchTerm): Builder
    {
        return $query->whereRaw('first_name || \' \' || second_name || \' \' || third_name || \' \' || last_name ILIKE ?', ["%{$searchTerm}%"]);
    }
}
