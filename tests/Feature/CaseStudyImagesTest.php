<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\CaseStudies\Pages\EditCaseStudy;
use App\Models\CaseStudy;
use App\Models\CaseStudyImage;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CaseStudyImagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_case_detail_page_renders_single_cms_image_as_plain_display(): void
    {
        $caseStudy = CaseStudy::factory()->create(['slug' => 'travel-booking-app']);
        $caseStudy->images()->create([
            'file' => 'case-studies/lead.jpg',
            'caption' => 'App preview',
            'is_primary' => true,
            'sort_order' => 0,
        ]);

        $response = $this->get('/cases/travel-booking-app');

        $response->assertOk();
        $response->assertDontSee('data-case-carousel');
        $response->assertSee('App preview', false);
    }

    public function test_case_detail_page_renders_carousel_when_multiple_images_exist(): void
    {
        $caseStudy = CaseStudy::factory()->create(['slug' => 'travel-booking-app']);
        foreach (['one.jpg', 'two.jpg'] as $index => $file) {
            $caseStudy->images()->create([
                'file' => "case-studies/{$file}",
                'caption' => null,
                'is_primary' => $index === 0,
                'sort_order' => $index,
            ]);
        }

        $response = $this->get('/cases/travel-booking-app');

        $response->assertOk();
        $response->assertSee('data-case-carousel', false);
        $response->assertSee('data-case-carousel-slide', false);
        $response->assertSee('data-case-carousel-prev', false);
        $response->assertSee('data-case-carousel-next', false);
        $response->assertSee('data-case-carousel-dot', false);
        $response->assertSee('Image 1 of 2', false);
        $response->assertSee('Image 2 of 2', false);
    }

    public function test_case_detail_page_renders_no_media_without_cms_rows(): void
    {
        CaseStudy::factory()->create(['slug' => 'travel-booking-app']);

        $response = $this->get('/cases/travel-booking-app');

        $response->assertOk();
        // No lead images and no cover: the page renders no carousel and no
        // template fallback artwork anywhere.
        $response->assertDontSee('data-case-carousel');
        $response->assertDontSee('RA6Ph3mIjGZTgKxZQA3kn1jXc.jpg', false);
        $response->assertDontSee('<img', false);
    }

    public function test_images_are_queried_in_display_order(): void
    {
        $caseStudy = CaseStudy::factory()->create();

        foreach ([2, 0, 1] as $index => $sortOrder) {
            $caseStudy->images()->create([
                'file' => "case-studies/shot-{$index}.jpg",
                'sort_order' => $sortOrder,
            ]);
        }

        $this->assertSame(
            ['case-studies/shot-1.jpg', 'case-studies/shot-2.jpg', 'case-studies/shot-0.jpg'],
            $caseStudy->images()->pluck('file')->all(),
        );
    }

    public function test_deleting_a_cms_upload_removes_the_file_from_storage(): void
    {
        Storage::fake('images');

        $image = CaseStudyImage::create([
            'case_study_id' => CaseStudy::factory()->create()->id,
            'file' => 'case-studies/removed.jpg',
        ]);

        Storage::disk('images')->put('case-studies/removed.jpg', 'data');
        Storage::disk('images')->assertExists('case-studies/removed.jpg');

        $image->delete();

        Storage::disk('images')->assertMissing('case-studies/removed.jpg');
        $this->assertDatabaseMissing('case_study_images', ['id' => $image->id]);
    }

    public function test_deleting_template_artwork_in_the_images_root_keeps_the_file(): void
    {
        Storage::fake('images');

        $image = CaseStudyImage::create([
            'case_study_id' => CaseStudy::factory()->create()->id,
            'file' => 'RA6Ph3mIjGZTgKxZQA3kn1jXc.jpg',
        ]);

        Storage::disk('images')->put('RA6Ph3mIjGZTgKxZQA3kn1jXc.jpg', 'data');
        Storage::disk('images')->assertExists('RA6Ph3mIjGZTgKxZQA3kn1jXc.jpg');

        $image->delete();

        Storage::disk('images')->assertExists('RA6Ph3mIjGZTgKxZQA3kn1jXc.jpg');
    }

    public function test_case_study_edit_page_hydrates_the_images_repeater(): void
    {
        $this->actingAs(User::factory()->create());
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $caseStudy = CaseStudy::factory()->create();
        $caseStudy->images()->create([
            'file' => 'RA6Ph3mIjGZTgKxZQA3kn1jXc.jpg',
            'caption' => 'Lead visual',
            'is_primary' => true,
            'sort_order' => 0,
        ]);

        // The edit page renders, and the repeater includes the existing image's caption.
        $this->get("/admin/case-studies/{$caseStudy->getRouteKey()}/edit")
            ->assertOk()
            ->assertSee('Lead images (hero gallery)')
            ->assertSee('Lead visual');

        // The Livewire form hydrates the existing image (file kept, caption + flag preserved).
        $component = Livewire::test(EditCaseStudy::class, ['record' => $caseStudy->getRouteKey()]);

        $imagesState = $component->get('data.images');
        $this->assertCount(1, $imagesState);
        $item = reset($imagesState);
        $this->assertSame(['RA6Ph3mIjGZTgKxZQA3kn1jXc.jpg'], array_values($item['file']));
        $this->assertSame('Lead visual', $item['caption']);
        $this->assertTrue($item['is_primary']);

        // Saving the unchanged form keeps the image linked to the case study.
        $component->call('save')->assertHasNoErrors();

        $image = $caseStudy->refresh()->images()->first();
        $this->assertSame('RA6Ph3mIjGZTgKxZQA3kn1jXc.jpg', $image->file);
        $this->assertSame('Lead visual', $image->caption);
        $this->assertTrue($image->is_primary);
    }

    public function test_case_study_edit_page_hydrates_and_saves_the_image_sections_repeater(): void
    {
        $this->actingAs(User::factory()->create());
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Storage::fake('images');

        $caseStudy = CaseStudy::factory()->create();
        $caseStudy->images()->create([
            'file' => 'case-studies/lead.jpg',
            'is_primary' => true,
            'sort_order' => 0,
        ]);
        Storage::disk('images')->put('case-studies/lead.jpg', 'data');

        $section = $caseStudy->imageSections()->create([
            'position' => 'left',
            'heading' => 'First impressions',
            'description' => 'Shown on the first screen.',
            'sort_order' => 0,
        ]);
        $section->images()->create([
            'file' => 'case-studies/section-one.jpg',
            'caption' => 'Section visual',
        ]);
        Storage::disk('images')->put('case-studies/section-one.jpg', 'data');

        // The edit page renders the nested repeater with the section and its image.
        $this->get("/admin/case-studies/{$caseStudy->getRouteKey()}/edit")
            ->assertOk()
            ->assertSee('Image sections — carousels inside the content')
            ->assertSee('First impressions')
            ->assertSee('Section visual');

        // The Livewire form hydrates both repeaters; the model hook filled
        // case_study_id on the section image (a NOT NULL column).
        $component = Livewire::test(EditCaseStudy::class, ['record' => $caseStudy->getRouteKey()]);

        $sections = $component->get('data.imageSections');
        $this->assertCount(1, $sections);
        $sectionState = reset($sections);
        $this->assertSame('left', $sectionState['position']);
        $this->assertSame('First impressions', $sectionState['heading']);
        $this->assertCount(1, $sectionState['images']);
        $nested = reset($sectionState['images']);
        $this->assertSame(['case-studies/section-one.jpg'], array_values($nested['file']));
        $this->assertSame('Section visual', $nested['caption']);

        $dbImage = $section->images()->first();
        $this->assertSame($caseStudy->id, $dbImage->case_study_id);
        $this->assertSame($section->id, $dbImage->image_section_id);

        // Saving the unchanged form keeps the lead gallery, the section and its image.
        $component->call('save')->assertHasNoErrors();

        $this->assertSame(1, $caseStudy->refresh()->images()->count());
        $this->assertSame(1, $caseStudy->imageSections()->count());

        $savedSection = $caseStudy->imageSections()->first();
        $this->assertSame('left', $savedSection->position);
        $this->assertSame(1, $savedSection->images()->count());
        $this->assertSame('Section visual', $savedSection->images()->first()->caption);
    }

    public function test_deleting_a_case_study_removes_its_uploaded_images_from_storage(): void
    {
        Storage::fake('images');

        $caseStudy = CaseStudy::factory()->create();
        $caseStudy->images()->create(['file' => 'case-studies/one.jpg']);
        $caseStudy->images()->create(['file' => 'case-studies/two.jpg']);

        Storage::disk('images')->put('case-studies/one.jpg', 'data');
        Storage::disk('images')->put('case-studies/two.jpg', 'data');

        $caseStudy->delete();

        Storage::disk('images')->assertMissing('case-studies/one.jpg');
        Storage::disk('images')->assertMissing('case-studies/two.jpg');
        $this->assertDatabaseMissing('case_study_images', ['case_study_id' => $caseStudy->id]);
    }
}
