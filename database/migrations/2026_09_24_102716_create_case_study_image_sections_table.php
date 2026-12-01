<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * An "image section" is a positioned group of images inside a case study's
     * content. Each section renders as its own carousel at a spot the admin
     * controls (full width, or beside the text on the left/right), so a case
     * study can interleave several text blocks and image carousels.
     */
    public function up(): void
    {
        Schema::create('case_study_image_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_study_id')->constrained()->cascadeOnDelete();
            // Alignment of the carousel within the content flow.
            $table->string('position')->default('full');
            $table->string('heading')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['case_study_id', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_study_image_sections');
    }
};