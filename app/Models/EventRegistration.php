<?php

namespace App\Models;

use App\Enums\RegistrationStatus;
use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventRegistration extends Model
{
    use HasFactory;

    protected $table = 'event_registrations';

    public const CREATED_AT = 'registered_at';
    public const UPDATED_AT = null;

    protected $fillable = [
        'event_id',
        'user_id',
        'status',
        'registered_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => RegistrationStatus::class,
            'registered_at' => 'datetime',
        ];
    }

    // ---------- Scopes ----------

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', RegistrationStatus::PENDING->value);
    }

    public function scopeConfirmed(Builder $query): Builder
    {
        return $query->where('status', RegistrationStatus::CONFIRMED->value);
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', RegistrationStatus::REJECTED->value);
    }

    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where('status', RegistrationStatus::CANCELLED->value);
    }

    // ---------- Domain Methods ----------

    public function canBeCancelled(): bool
    {
        return in_array($this->status, [RegistrationStatus::PENDING, RegistrationStatus::CONFIRMED], true)
            && $this->event !== null
            && $this->event->event_date->isFuture();
    }

    public function cancel(): bool
    {
        if (! $this->canBeCancelled()) {
            throw new DomainException('Pendaftaran tidak dapat dibatalkan.');
        }

        $this->status = RegistrationStatus::CANCELLED;

        return $this->save();
    }

    /**
     * Pendaftaran ulang (Opsi B): ubah record CANCELLED yang sama kembali menjadi PENDING.
     */
    public function reregister(): bool
    {
        if ($this->status !== RegistrationStatus::CANCELLED) {
            throw new DomainException('Hanya pendaftaran berstatus CANCELLED yang dapat diajukan ulang.');
        }

        $this->status = RegistrationStatus::PENDING;
        $this->registered_at = now();

        return $this->save();
    }

    public function updateStatus(RegistrationStatus $newStatus): bool
    {
        if ($this->status === RegistrationStatus::REJECTED && $newStatus !== RegistrationStatus::REJECTED) {
            throw new DomainException('Pendaftaran yang sudah REJECTED tidak dapat diubah atau diajukan ulang.');
        }

        if ($newStatus === RegistrationStatus::CONFIRMED && $this->status !== RegistrationStatus::CONFIRMED) {
            if ($this->event->getAvailableSeats() <= 0) {
                throw new DomainException('Kuota event sudah penuh; pendaftaran tidak dapat dikonfirmasi.');
            }
        }

        $this->status = $newStatus;

        return $this->save();
    }

    // ---------- Relasi ----------

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}