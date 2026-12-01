<?php

namespace App\Models;

use Database\Factories\ProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * The single profile record that drives the homepage hero and the public
 * profile page. The rest of the site reads this record so there is one
 * source of truth for the profile information.
 */
class Profile extends Model
{
    /** @use HasFactory<ProfileFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'headline',
        'description',
        'email',
        'image',
        'cv',
        'linkedin_url',
        'behance_url',
        'dribbble_url',
        'whatsapp_url',
    ];

    /**
     * When a new profile photo or CV replaces an existing one, remove the
     * superseded file from storage so it does not linger on disk.
     */
    protected static function booted(): void
    {
        static::updating(function (self $profile) {
            foreach (['image', 'cv'] as $field) {
                $previous = $profile->getOriginal($field);

                if ($previous && $previous !== $profile->{$field}) {
                    Storage::disk('images')->delete($previous);
                }
            }
        });

        static::deleted(function (self $profile) {
            foreach (['image', 'cv'] as $field) {
                if ($profile->{$field}) {
                    Storage::disk('images')->delete($profile->{$field});
                }
            }
        });
    }

    /**
     * The profile record used across the site. When no record exists yet,
     * an empty in-memory instance is returned so views degrade gracefully.
     */
    public static function active(): self
    {
        return static::query()->orderBy('id')->first() ?? new self;
    }
}
