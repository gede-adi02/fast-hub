<?php

namespace App\Models;

use App\Enums\MemberStatus;
use App\Enums\OrkemasType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Orkemas extends Model
{
    use HasFactory;

    protected $table = 'orkemas';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'abbreviation',
        'type',
        'description',
        'logo_url',
        'contact_email',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'type' => OrkemasType::class,
            'is_active' => 'boolean',
        ];
    }

    // ---------- Accessor ----------

    /**
     * URL logo yang aman ditampilkan, atau null bila logo tidak tersedia.
     *
     * Logo lokal hanya dikembalikan bila berkas benar-benar dapat diakses lewat
     * public/storage. Jika `php artisan storage:link` belum dijalankan atau
     * berkasnya hilang, hasilnya null sehingga tampilan memakai placeholder
     * inisial dan tidak menampilkan gambar rusak.
     */
    protected function logoSrc(): Attribute
    {
        return Attribute::get(function (): ?string {
            $path = $this->logo_url;

            if (blank($path)) {
                return null;
            }

            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            $path = ltrim($path, '/');

            if (str_contains($path, '..') || ! file_exists(public_path('storage/'.$path))) {
                return null;
            }

            return asset('storage/'.$path);
        });
    }

    // ---------- Scopes ----------

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType(Builder $query, OrkemasType $type): Builder
    {
        return $query->where('type', $type->value);
    }

    // ---------- Relasi ----------

    public function members(): HasMany
    {
        return $this->hasMany(OrkemasMember::class, 'orkemas_id');
    }

    public function activeMembers(): HasMany
    {
        return $this->members()->where('status', MemberStatus::ACTIVE->value);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'orkemas_members', 'orkemas_id', 'user_id')
            ->withPivot(['id', 'position', 'period_year', 'status']);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'orkemas_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'orkemas_id');
    }

    public function aspirations(): HasMany
    {
        return $this->hasMany(Aspiration::class, 'orkemas_id');
    }
}