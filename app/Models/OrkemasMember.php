<?php

namespace App\Models;

use App\Enums\MemberStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrkemasMember extends Model
{
    use HasFactory;

    protected $table = 'orkemas_members';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'orkemas_id',
        'position',
        'period_year',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => MemberStatus::class,
        ];
    }

    // ---------- Scopes ----------

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', MemberStatus::ACTIVE->value);
    }

    public function scopeForPeriod(Builder $query, string $periodYear): Builder
    {
        return $query->where('period_year', $periodYear);
    }

    // ---------- Domain Methods ----------

    public function assignPosition(string $position): bool
    {
        $this->position = $position;

        return $this->save();
    }

    public function deactivate(): bool
    {
        $this->status = MemberStatus::INACTIVE;

        return $this->save();
    }

    // ---------- Relasi ----------

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function orkemas(): BelongsTo
    {
        return $this->belongsTo(Orkemas::class, 'orkemas_id');
    }
}