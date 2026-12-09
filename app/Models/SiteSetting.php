<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    public const CACHE_KEY = 'site_settings_map';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Return default website settings.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'seo_meta_title' => 'Pemerintah Kelurahan Palanro - Layanan Publik & Informasi Warga',
            'seo_meta_description' => 'Portal resmi pelayanan publik, layanan surat mandiri, pengaduan warga, dan informasi terkini Pemerintah Kelurahan Palanro, Kec. Mallusetasi, Kab. Barru.',
            'seo_meta_keywords' => 'Kelurahan Palanro, Mallusetasi, Barru, Layanan Surat, Pengaduan Warga, E-Government',
            'seo_robots' => 'index, follow',
            'seo_og_image' => '',

            'maintenance_enabled' => '0',
            'maintenance_start' => '',
            'maintenance_end' => '',
            'maintenance_title' => 'Situs Sedang Dalam Pemeliharaan',
            'maintenance_message' => 'Kami sedang melakukan pembaruan dan peningkatan kualitas layanan digital Kelurahan Palanro. Silakan kunjungi kembali beberapa saat lagi.',

            'site_name' => 'Pemerintah Kelurahan Palanro',
            'site_tagline' => 'Kec. Mallusetasi, Kab. Barru',
            'site_announcement' => 'Pelayanan Surat Mandiri & Pengaduan Warga Kelurahan Palanro kini dapat diakses secara daring.',
            'site_contact_email' => 'kelurahan.palanro@barrukab.go.id',
            'site_contact_phone' => '(0427) 123456',
            'site_footer_copyright' => 'Pemerintah Kelurahan Palanro. Hak Cipta Dilindungi.',
            'google_analytics_id' => '',
            'allow_registration' => '1',
        ];
    }

    /**
     * Get all site settings merged with defaults (cached).
     *
     * @return array<string, string>
     */
    public static function getAllCached(): array
    {
        $defaults = self::defaults();

        try {
            if (! Schema::hasTable('site_settings')) {
                return $defaults;
            }

            $stored = Cache::remember(self::CACHE_KEY, 3600, static function (): array {
                return self::query()->pluck('value', 'key')
                    ->map(static fn ($val) => (string) ($val ?? ''))
                    ->all();
            });

            return array_merge($defaults, $stored);
        } catch (\Throwable $e) {
            return $defaults;
        }
    }

    /**
     * Get a single setting value with optional fallback.
     */
    public static function getValue(string $key, ?string $default = null): string
    {
        $all = self::getAllCached();

        return $all[$key] ?? ($default ?? '');
    }

    /**
     * Persist multiple settings and bust cache.
     *
     * @param  array<string, string|null>  $pairs
     */
    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            self::updateOrCreate(
                ['key' => $key],
                ['value' => $value === null ? '' : (string) $value]
            );
        }

        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Determine whether website maintenance mode is currently active.
     */
    public static function isMaintenanceActive(): bool
    {
        $settings = self::getAllCached();
        if (($settings['maintenance_enabled'] ?? '0') !== '1') {
            return false;
        }

        $now = now();
        $startRaw = trim((string) ($settings['maintenance_start'] ?? ''));
        $endRaw = trim((string) ($settings['maintenance_end'] ?? ''));

        try {
            if ($startRaw !== '' && $now->lt(Carbon::parse($startRaw))) {
                return false;
            }
            if ($endRaw !== '' && $now->gt(Carbon::parse($endRaw))) {
                return false;
            }
        } catch (\Throwable $e) {
            return true;
        }

        return true;
    }
}
