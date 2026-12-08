<?php

namespace App\Models;

use Database\Factories\PortalAppFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortalApp extends Model
{
    /** @use HasFactory<PortalAppFactory> */
    use HasFactory;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_COMING_SOON = 'coming_soon';

    public const STATUS_MAINTENANCE = 'maintenance';

    public const STATUS_HIDDEN = 'hidden';

    /**
     * @var list<string>
     */
    public const CATEGORIES = [
        'Proyek Tim KP',
        'Layanan UPT-IJK',
        'Portal UNSADA',
        'Lainnya',
    ];

    /**
     * @var array<string, string>
     */
    public const STATUS_LABELS = [
        self::STATUS_ACTIVE => 'Aktif',
        self::STATUS_COMING_SOON => 'Segera Hadir',
        self::STATUS_MAINTENANCE => 'Maintenance',
        self::STATUS_HIDDEN => 'Tersembunyi',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'url',
        'category',
        'owner_label',
        'icon_path',
        'banner_path',
        'accent_color',
        'status',
        'is_featured',
        'open_in_new_tab',
        'sort_order',
        'clicks_count',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'open_in_new_tab' => 'boolean',
            'sort_order' => 'integer',
            'clicks_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (PortalApp $app): void {
            if (blank($app->slug)) {
                $app->slug = static::generateUniqueSlug($app->name);
            }
        });
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        if ($base === '') {
            $base = 'aplikasi';
        }

        $slug = $base;
        $counter = 2;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn (Builder $query) => $query->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * @param  Builder<PortalApp>  $query
     * @return Builder<PortalApp>
     */
    public function scopeVisibleOnPortal(Builder $query): Builder
    {
        return $query
            ->where('status', '!=', self::STATUS_HIDDEN)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function isLaunchable(): bool
    {
        return $this->status === self::STATUS_ACTIVE && filled($this->url);
    }

    public function getIconUrlAttribute(): ?string
    {
        return $this->icon_path ? Storage::disk('public')->url($this->icon_path) : null;
    }

    public function getBannerUrlAttribute(): ?string
    {
        return $this->banner_path ? Storage::disk('public')->url($this->banner_path) : null;
    }

    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = collect($words)
            ->filter(fn (string $word): bool => $word !== '')
            ->take(2)
            ->map(fn (string $word): string => Str::upper(Str::substr($word, 0, 1)))
            ->implode('');

        return $initials !== '' ? $initials : 'AP';
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getHostDisplayAttribute(): string
    {
        if (blank($this->url)) {
            return 'Belum ditautkan';
        }

        $host = parse_url($this->url, PHP_URL_HOST);

        return is_string($host) && $host !== '' ? $host : $this->url;
    }
}
