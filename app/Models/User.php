<?php

namespace App\Models;

use App\Enums\Role;
use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    public const UPDATED_AT = null;

    // Tabel users tidak memiliki kolom remember_token
    protected $rememberTokenName = '';

    protected $fillable = [
        'nim',
        'full_name',
        'email',
        'password_hash',
        'study_program',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',
            'role' => Role::class,
            'is_active' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (User $user): void {
            if ($user->isDirty('role')) {
                throw new DomainException('Role akun bersifat tetap dan tidak dapat diubah.');
            }
        });
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    // ---------- Helper Peran & Status ----------

    public function isUser(): bool
    {
        return $this->role === Role::USER;
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::ADMIN;
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    /**
     * Cek apakah akun memiliki riwayat yang dilindungi ON DELETE RESTRICT.
     */
    public function hasHistory(): bool
    {
        if ($this->isAdmin()) {
            return $this->announcementsCreated()->exists()
                || $this->eventsCreated()->exists()
                || $this->aspirationsResponded()->exists();
        }

        return $this->orkemasMemberships()->exists()
            || $this->eventRegistrations()->exists()
            || $this->aspirations()->exists();
    }

    // ---------- Scopes ----------

    public function scopeUsers(Builder $query): Builder
    {
        return $query->where('role', Role::USER->value);
    }

    public function scopeAdmins(Builder $query): Builder
    {
        return $query->where('role', Role::ADMIN->value);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    // ---------- Relasi (Role USER) ----------

    public function orkemasMemberships(): HasMany
    {
        return $this->hasMany(OrkemasMember::class, 'user_id');
    }

    public function orkemas(): BelongsToMany
    {
        return $this->belongsToMany(Orkemas::class, 'orkemas_members', 'user_id', 'orkemas_id')
            ->withPivot(['id', 'position', 'period_year', 'status']);
    }

    public function eventRegistrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class, 'user_id');
    }

    public function aspirations(): HasMany
    {
        return $this->hasMany(Aspiration::class, 'user_id');
    }

    // ---------- Relasi (Role ADMIN) ----------

    public function announcementsCreated(): HasMany
    {
        return $this->hasMany(Announcement::class, 'created_by');
    }

    public function eventsCreated(): HasMany
    {
        return $this->hasMany(Event::class, 'created_by');
    }

    public function aspirationsResponded(): HasMany
    {
        return $this->hasMany(Aspiration::class, 'responded_by');
    }
}