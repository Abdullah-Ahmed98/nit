<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Backfills the gallery of every existing case study with the lead image that
 * ships with the template, so already-served databases get the same gallery as
 * fresh installs without requiring a re-seed. Idempotent: rows that already
 * exist for a case study are left untouched.
 */
return new class extends Migration
{
    /**
     * Map of case study slug => template lead image.
     *
     * @var array<string, array{file: string, caption: string}>
     */
    private const TEMPLATE_IMAGES = [
        'ecommerce-website-redesign' => [
            'file' => 'RA6Ph3mIjGZTgKxZQA3kn1jXc.jpg',
            'caption' => '3D Render',
        ],
        'streamlining-ecommerce-navigation' => [
            'file' => 'RA6Ph3mIjGZTgKxZQA3kn1jXc.jpg',
            'caption' => '3D Render',
        ],
        'enhancing-mobile-banking-app-usability' => [
            'file' => 'RA6Ph3mIjGZTgKxZQA3kn1jXc.jpg',
            'caption' => '3D Render',
        ],
        'travel-booking-app' => [
            'file' => 'RA6Ph3mIjGZTgKxZQA3kn1jXc.jpg',
            'caption' => '3D Render',
        ],
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (self::TEMPLATE_IMAGES as $slug => $image) {
            $caseStudy = DB::table('case_studies')->where('slug', $slug)->first();

            if (! $caseStudy) {
                continue;
            }

            $exists = DB::table('case_study_images')
                ->where('case_study_id', $caseStudy->id)
                ->where('file', $image['file'])
                ->exists();

            if ($exists) {
                continue;
            }

            DB::table('case_study_images')->insert([
                'case_study_id' => $caseStudy->id,
                'file' => $image['file'],
                'caption' => $image['caption'],
                'is_primary' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $files = array_column(self::TEMPLATE_IMAGES, 'file');

        DB::table('case_study_images')
            ->whereIn('file', $files)
            ->where('is_primary', true)
            ->delete();
    }
};
