<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PortalSetting extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'site_title',
        'site_subtitle',
        'institution_label',
        'logo_path',
        'background_path',
        'default_theme',
        'search_placeholder',
        'footer_text',
    ];

    public static function current(): self
    {
        $setting = static::query()->first();

        if ($setting !== null) {
            return $setting;
        }

        return static::query()->create([
            'site_title' => 'Portal Aplikasi UPT-IJK',
            'site_subtitle' => 'Universitas Darma Persada · Pusat Akses Layanan & Proyek Tim KP',
            'institution_label' => 'UPT Infrastruktur & Jaringan Komputer · UNSADA',
            'default_theme' => 'dark',
            'search_placeholder' => 'Cari aplikasi, proyek tim KP, atau layanan kampus...',
            'footer_text' => '© '.date('Y').' UPT Infrastruktur dan Jaringan Komputer — Universitas Darma Persada',
        ]);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo_path ? Storage::disk('public')->url($this->logo_path) : null;
    }

    public function getBackgroundUrlAttribute(): ?string
    {
        return $this->background_path ? Storage::disk('public')->url($this->background_path) : null;
    }

    public function getDisplayLogoUrlAttribute(): string
    {
        return $this->logo_url ?? asset('images/logo-unsada.png');
    }

    public function getDisplayBackgroundUrlAttribute(): string
    {
        return $this->background_url ?? asset('images/kampus-unsada.jpg');
    }
}
