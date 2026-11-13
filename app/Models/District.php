<?php

namespace App\Models;

use App\Observers\DistrictObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * @property int $id
 * @property string $name
 * @property bool $is_show
 * @property bool $is_active
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon|null $deleted_at
 * @property-read Collection<int, Activity> $activities
 * @property-read int|null $activities_count
 * @property-read Collection<int, Area> $areas
 * @property-read int|null $areas_count
 * @property-read User|null $createdBy
 * @property-read User|null $deletedBy
 * @property-read Collection<int, Property> $properties
 * @property-read int|null $properties_count
 * @property-read User|null $updatedBy
 * @property-read User|null $user
 *
 * @method static Builder<static>|District active()
 * @method static \Database\Factories\DistrictFactory factory($count = null, $state = [])
 * @method static Builder<static>|District inactive()
 * @method static Builder<static>|District newModelQuery()
 * @method static Builder<static>|District newQuery()
 * @method static Builder<static>|District notShown()
 * @method static Builder<static>|District onlyTrashed()
 * @method static Builder<static>|District query()
 * @method static Builder<static>|District show()
 * @method static Builder<static>|District whereCreatedAt($value)
 * @method static Builder<static>|District whereCreatedBy($value)
 * @method static Builder<static>|District whereDeletedAt($value)
 * @method static Builder<static>|District whereDeletedBy($value)
 * @method static Builder<static>|District whereId($value)
 * @method static Builder<static>|District whereIsActive($value)
 * @method static Builder<static>|District whereIsShow($value)
 * @method static Builder<static>|District whereName($value)
 * @method static Builder<static>|District whereUpdatedAt($value)
 * @method static Builder<static>|District whereUpdatedBy($value)
 * @method static Builder<static>|District withTrashed(bool $withTrashed = true)
 * @method static Builder<static>|District withoutTrashed()
 *
 * @property-read Collection<int, Contact> $contacts
 * @property-read int|null $contacts_count
 * @property string|null $description
 * @property string|null $description_id
 * @property string|null $description_fr
 * @property-read string|null $translate_description
 *
 * @method static Builder<static>|District whereDescription($value)
 * @method static Builder<static>|District whereDescriptionFr($value)
 * @method static Builder<static>|District whereDescriptionId($value)
 *
 * @mixin \Eloquent
 */
#[ObservedBy([DistrictObserver::class])]
class District extends Model
{
    use HasFactory;
    use LogsActivity;
    use SoftDeletes;

    protected $table = 'districts';

    protected $fillable = [
        'name',
        'description',
        'description_id',
        'description_fr',
        'is_show',
        'is_active',
    ];

    protected $hidden = [];

    protected function casts(): array
    {
        return [
            'name' => 'string',
            'description' => 'string',
            'description_id' => 'string',
            'description_fr' => 'string',
            'is_show' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public array $translatable = [
        'description',
    ];

    public function getTranslateDescriptionAttribute(): ?string
    {
        $locale = App::getLocale();
        $language = [
            'en' => $this->description,
            'id' => $this->description_id,
            'fr' => $this->description_fr,
        ];

        return $language[$locale] ?? $this->description;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName($this->table)
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName) => ":subject.name has been {$eventName} by :causer.name");
    }

    public function getCreatedAtAttribute(string $value): Carbon
    {
        return Carbon::parse($value)->setTimezone(config('app.timezone'));
    }

    public function getUpdatedAtAttribute(string $value): Carbon
    {
        return Carbon::parse($value)->setTimezone(config('app.timezone'));
    }

    public function scopeShow(Builder $query): void
    {
        $query->where('is_show', true);
    }

    public function scopeNotShown(Builder $query): void
    {
        $query->where('is_show', false);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function scopeInactive(Builder $query): void
    {
        $query->where('is_active', false);
    }

    public function areas(): HasMany
    {
        return $this->hasMany(Area::class);
    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }

    public function contacts(): HasManyThrough
    {
        return $this->hasManyThrough(Contact::class, Area::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
