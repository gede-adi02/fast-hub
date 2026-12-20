<?php

namespace App\Models;

use App\Enums\EventStatus;
use App\Enums\RegistrationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    public const UPDATED_AT = null;

    protected $fillable = [
        'orkemas_id',
        'created_by',
        'title',
        'description',
        'event_date',
        'location',
        'quota',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'quota' => 'integer',
            'status' => EventStatus::class,
            'created_at' => 'datetime',
        ];
    }

    // ---------- Scopes ----------

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', EventStatus::PUBLISHED->value);
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $query->where('status', EventStatus::CLOSED->value);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('event_date', '>', now());
    }

    // ---------- Domain Methods & Accessor ----------

    /**
     * Menghitung sisa kuota event (quota - jumlah CONFIRMED).
     * Gunakan Event::withCount('confirmedRegistrations') pada halaman katalog
     * untuk menghindari N+1 query.
     */
    public function getAvailableSeats(): int
    {
        $confirmedCount = array_key_exists('confirmed_registrations_count', $this->attributes)
            ? (int) $this->attributes['confirmed_registrations_count']
            : $this->confirmedRegistrations()->count();

        return max(0, $this->quota - $confirmedCount);
    }

    protected function availableSeats(): Attribute
    {
        return Attribute::get(fn (): int => $this->getAvailableSeats());
    }

    public function isOpenForRegistration(): bool
    {
        return $this->status === EventStatus::PUBLISHED
            && $this->event_date->isFuture()
            && $this->getAvailableSeats() > 0;
    }

    public function close(): bool
    {
        $this->status = EventStatus::CLOSED;

        return $this->save();
    }

    public function reopen(): bool
    {
        $this->status = EventStatus::PUBLISHED;

        return $this->save();
    }

    // ---------- Relasi ----------

    public function orkemas(): BelongsTo
    {
        return $this->belongsTo(Orkemas::class, 'orkemas_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class, 'event_id');
    }

    public function confirmedRegistrations(): HasMany
    {
        return $this->registrations()->where('status', RegistrationStatus::CONFIRMED->value);
    }
}