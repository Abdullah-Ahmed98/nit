<?php

namespace App\Models;

use Database\Factories\CaseStudyImageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CaseStudyImage extends Model
{
    /** @use HasFactory<CaseStudyImageFactory> */
    use HasFactory;

    /**
     * Sub-folder (on the `images` disk) that CMS uploads live in. Only files
     * below this folder are removed from storage when an image is deleted, so
     * the template's shipped artwork in the images root is never touched.
     */
    public const UPLOAD_DIRECTORY = 'case-studies';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'case_study_id',
        'image_section_id',
        'file',
        'caption',
        'is_primary',
        'sort_order',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'is_primary' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function caseStudy(): BelongsTo
    {
        return $this->belongsTo(CaseStudy::class);
    }

    /**
     * The image section this image belongs to, if any.
     *
     * @return BelongsTo<CaseStudyImageSection, $this>
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(CaseStudyImageSection::class, 'image_section_id');
    }

    /**
     * Public URL for the image on the `images` disk (e.g. /images/example.jpg).
     */
    public function getUrlAttribute(): string
    {
        return Storage::disk('images')->url($this->file);
    }

    protected static function booted(): void
    {
        static::saving(function (self $image) {
            // Images created through a section's images() relationship (the
            // nested admin repeater, the seeder) only receive image_section_id;
            // keep the NOT NULL case_study_id in sync from the section.
            if (empty($image->case_study_id) && ! empty($image->image_section_id)) {
                $image->case_study_id = CaseStudyImageSection::query()
                    ->whereKey($image->image_section_id)
                    ->value('case_study_id');
            }
        });

        static::deleting(function (self $image) {
            if (Str::startsWith($image->file, self::UPLOAD_DIRECTORY.'/')) {
                Storage::disk('images')->delete($image->file);
            }
        });
    }
}
