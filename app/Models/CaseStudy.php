<?php

namespace App\Models;

use Database\Factories\CaseStudyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class CaseStudy extends Model
{
    /** @use HasFactory<CaseStudyFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'title',
        'subtitle',
        'excerpt',
        'cover_image',
        'body',
        'is_published',
        'sort_order',
        'category_id',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * The category this case study belongs to.
     *
     * @return BelongsTo<CaseCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CaseCategory::class, 'category_id');
    }

    protected static function booted(): void
    {
        static::saving(function (self $caseStudy) {
            if (empty($caseStudy->slug)) {
                $caseStudy->slug = Str::slug($caseStudy->title);
            }
        });

        static::deleting(function (self $caseStudy) {
            // Delete each image through Eloquent so the CaseStudyImage::deleting
            // hook removes its file from storage before the FK cascade removes
            // the rows.
            $caseStudy->images()->get()->each->delete();
            // With the images gone the (now childless) sections can go too.
            $caseStudy->imageSections()->get()->each->delete();
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Lead/hero gallery images for this case study, in display order.
     *
     * Only images without an image section belong to the lead gallery;
     * section images render inside their own carousels via the section's
     * images() relationship. Scoping this keeps the two relationship-based
     * repeaters in the admin form from touching each other's rows.
     *
     * @return HasMany<CaseStudyImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(CaseStudyImage::class)
            ->whereNull('image_section_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * Image sections for this case study, in display order. Each section has
     * its own images() and renders as its own carousel on the detail page.
     *
     * @return HasMany<CaseStudyImageSection, $this>
     */
    public function imageSections(): HasMany
    {
        return $this->hasMany(CaseStudyImageSection::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * The featured/lead image: the flagged primary when one exists, otherwise
     * the first image in display order, otherwise null.
     */
    public function featuredImage(): ?CaseStudyImage
    {
        return $this->images->firstWhere('is_primary', true) ?? $this->images->first();
    }
}
