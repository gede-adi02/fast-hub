<?php

namespace App\Models;

use App\Enums\AspirationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use InvalidArgumentException;

class Aspiration extends Model
{
    use HasFactory;

    protected $table = 'aspirations';

    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'responded_by',
        'orkemas_id',
        'subject',
        'message',
        'status',
        'admin_response',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => AspirationStatus::class,
            'created_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    // ---------- Scopes ----------

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', AspirationStatus::PENDING->value);
    }

    public function scopeInReview(Builder $query): Builder
    {
        return $query->where('status', AspirationStatus::IN_REVIEW->value);
    }

    public function scopeResolved(Builder $query): Builder
    {
        return $query->where('status', AspirationStatus::RESOLVED->value);
    }

    // ---------- Domain Methods ----------

    public function respond(User $admin, AspirationStatus $newStatus, ?string $responseText = null): bool
    {
        if (! $admin->isAdmin()) {
            throw new InvalidArgumentException('Hanya akun ber-role ADMIN yang dapat menanggapi aspirasi.');
        }

        if (! in_array($newStatus, [AspirationStatus::IN_REVIEW, AspirationStatus::RESOLVED], true)) {
            throw new InvalidArgumentException('Status tanggapan hanya boleh IN_REVIEW atau RESOLVED.');
        }

        $trimmed = $responseText !== null ? trim($responseText) : null;

        if ($newStatus === AspirationStatus::RESOLVED && ($trimmed === null || $trimmed === '')) {
            throw new InvalidArgumentException('Tanggapan wajib diisi ketika status aspirasi RESOLVED.');
        }

        $this->fill([
            'responded_by' => $admin->id,
            'status' => $newStatus,
            'admin_response' => $trimmed === '' ? null : $trimmed,
            'responded_at' => now(),
        ]);

        return $this->save();
    }

    // ---------- Relasi ----------

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by');
    }

    public function orkemas(): BelongsTo
    {
        return $this->belongsTo(Orkemas::class, 'orkemas_id');
    }
}