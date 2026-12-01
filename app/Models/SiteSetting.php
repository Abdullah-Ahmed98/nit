<?php

namespace App\Models;

use Database\Factories\SiteSettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    /** @use HasFactory<SiteSettingFactory> */
    use HasFactory;

    /**
     * Human-readable labels for the settings the site reads, keyed by the
     * stored setting name. Used by the admin UI so keys are never typo'd.
     *
     * @var array<string, string>
     */
    public const LABELS = [
        'contact_email' => 'Contact email',
        'discovery_call_url' => 'Discovery call URL',
        'linkedin_url' => 'LinkedIn URL',
        'instagram_url' => 'Instagram URL',
        'twitter_url' => 'X / Twitter URL',
        'contra_url' => 'Contra URL',
        'portfolio_url' => 'Portfolio URL',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Read a setting with an optional default. The full set is memoized on the
     * container for the current request so repeated reads are cheap, and the
     * memo is dropped whenever a setting is written.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        if (! app()->bound(self::class)) {
            app()->instance(self::class, static::pluck('value', 'key')->all());
        }

        /** @var array<string, string> $settings */
        $settings = app(self::class);

        return $settings[$key] ?? $default;
    }

    public static function flushCache(): void
    {
        app()->forgetInstance(self::class);
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());
    }
}
