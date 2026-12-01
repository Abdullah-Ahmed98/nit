<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Attaches every image to an optional image section.
 *
 * Images that belong to a section (`image_section_id` set) render inside that
 * section's carousel; images with no section are the case study's lead/hero
 * gallery (the existing flat behaviour).
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('case_study_images', function (Blueprint $table) {
            $table->foreignId('image_section_id')
                ->nullable()
                ->after('case_study_id')
                ->constrained('case_study_image_sections')
                ->cascadeOnDelete();

            $table->index(['image_section_id', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('case_study_images', function (Blueprint $table) {
            $table->dropIndex(['image_section_id', 'sort_order']);
            $table->dropConstrainedForeignId('image_section_id');
        });
    }
};