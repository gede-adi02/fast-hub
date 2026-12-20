<?php

namespace App\Models;

use App\Enums\AnnouncementStatus;
use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    use HasFactory;

    protected $table = 'announcements';

    public const UPDATED_AT = null;

    protected $fillable = [
        'created_by',
        'orkemas_id',
        'category_id',
        'title',
        'content',
        'attachment_url',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => AnnouncementStatus::class,
            'created_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Announcement $announcement): void {
            if ($announcement->status !== AnnouncementStatus::DRAFT && $announcement->published_at === null) {
                $announcement->published_at = now();
            }
        });

        static::updating(function (Announcement $announcement): void {
            if ($announcement->isDirty('status')) {
                $original = $announcement->getOriginal('status');
                $oldStatus = $original instanceof AnnouncementStatus
                    ? $original
                    : AnnouncementStatus::from((string) $original);

                $newStatus = $announcement->status;

                $isValid = ($oldStatus === AnnouncementStatus::DRAFT && $newStatus === AnnouncementStatus::PUBLISHED)
                    || ($oldStatus === AnnouncementStatus::PUBLISHED && $newStatus === AnnouncementStatus::ARCHIVED);

                if (! $isValid) {
                    throw new DomainException('Transisi status pengumuman hanya boleh DRAFT -> PUBLISHED -> ARCHIVED.');
                }
            }
        });
    }

    // ---------- Scopes ----------

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', AnnouncementStatus::PUBLISHED->value);
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', AnnouncementStatus::DRAFT->value);
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('status', AnnouncementStatus::ARCHIVED->value);
    }

    public function scopeForCategory(Builder $query, int $categoryId): Builder
    {
        return $query->where('category_id', $categoryId);
    }

    // ---------- Domain Methods ----------

    public function publish(): bool
    {
        if ($this->status !== AnnouncementStatus::DRAFT) {
            throw new DomainException('Hanya pengumuman berstatus DRAFT yang dapat dipublikasikan.');
        }

        $this->status = AnnouncementStatus::PUBLISHED;
        $this->published_at ??= now();

        return $this->save();
    }

    public function archive(): bool
    {
        if ($this->status !== AnnouncementStatus::PUBLISHED) {
            throw new DomainException('Hanya pengumuman berstatus PUBLISHED yang dapat diarsipkan.');
        }

        $this->status = AnnouncementStatus::ARCHIVED;

        return $this->save();
    }

    // ---------- Relasi ----------

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function orkemas(): BelongsTo
    {
        return $this->belongsTo(Orkemas::class, 'orkemas_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}