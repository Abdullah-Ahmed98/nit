<?php

namespace App\Models;

use Database\Factories\CaseStudyImageSectionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A positioned group of images inside a case study's content. Each section is
 * rendered as its own carousel (or plain image when it holds a single image)
 * at an admin-controlled position: full width, or beside the text on the left
 * or right of the content flow.
 */
class CaseStudyImageSection extends Model
{
    /** @use HasFactory<CaseStudyImageSectionFactory> */
    use HasFactory;

    /**
     * Position values the admin form offers.
     */
    public const POSITIONS = ['full', 'left', 'right'];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'case_study_id',
        'position',
        'heading',
        'description',
        'sort_order',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function caseStudy(): BelongsTo
    {
        return $this->belongsTo(CaseStudy::class);
    }

    /**
     * Images in this section, in display order.
     *
     * @return HasMany<CaseStudyImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(CaseStudyImage::class, 'image_section_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    protected static function booted(): void
    {
        static::deleting(function (self $section) {
            // Delete the section's images through Eloquent so the image's
            // deleting hook removes its file from storage before the FK
            // cascade removes the rows.
            $section->images()->get()->each->delete();
        });
    }
}
