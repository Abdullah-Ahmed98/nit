<?php

namespace Tests\Feature;

use App\Models\CaseCategory;
use App\Models\CaseStudy;
use App\Models\CaseStudyImage;
use App\Models\Experience;
use App\Models\Logo;
use App\Models\Profile;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SitePortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_cms_profile_identity_and_present_socials(): void
    {
        Profile::factory()->create([
            'name' => 'Muhammad Ali',
            'headline' => 'Framer Pro Expert & Product Designer',
            'description' => 'Designing polished digital products for ambitious founders.',
            'email' => 'hello@example.com',
            'linkedin_url' => 'https://www.linkedin.com/in/muhammadali',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Muhammad Ali')
            ->assertSee('Designing polished digital products for ambitious founders.')
            ->assertSee('mailto:hello@example.com', false)
            ->assertSee('https://www.linkedin.com/in/muhammadali', false);
    }

    public function test_home_page_hides_empty_socials(): void
    {
        Profile::factory()->create([
            'linkedin_url' => 'https://www.linkedin.com/in/muhammadali',
            'behance_url' => null,
            'dribbble_url' => null,
            'whatsapp_url' => null,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('LinkedIn')
            ->assertDontSee('Behance')
            ->assertDontSee('Dribbble')
            ->assertDontSee('WhatsApp')
            ->assertDontSee('images/behance.png', false)
            ->assertDontSee('images/Dribbble.png', false)
            ->assertDontSee('images/whatsapp.png', false);
    }

    public function test_home_page_renders_experience_and_skill_loops_from_cms(): void
    {
        Profile::factory()->create();
        Experience::factory()->create(['role' => 'Lead Product Designer', 'is_active' => true]);
        Skill::factory()->create(['name' => 'Framer', 'is_active' => true]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Lead Product Designer')
            ->assertSee('Framer')
            ->assertDontSee('Mentoring')
            ->assertDontSee('No-Code');
    }

    public function test_home_hides_the_skills_section_when_no_skills_exist(): void
    {
        Profile::factory()->create();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('id="stack"', false)
            ->assertDontSee('framer-1imoep4', false);
    }

    public function test_profile_page_renders_cms_record_experience_and_skills(): void
    {
        Profile::factory()->create([
            'name' => 'Muhammad Ali',
            'headline' => 'Framer Pro Expert & Product Designer',
            'description' => 'Designing polished digital products for ambitious founders.',
            'email' => 'hello@example.com',
            'linkedin_url' => 'https://www.linkedin.com/in/muhammadali',
        ]);
        Experience::factory()->create(['role' => 'Senior Product Designer', 'is_active' => true]);
        Skill::factory()->create(['name' => 'Design Systems', 'is_active' => true]);

        $this->get('/profile')
            ->assertOk()
            ->assertSee('Muhammad Ali')
            ->assertSee('Designing polished digital products for ambitious founders.')
            ->assertSee('Senior Product Designer')
            ->assertSee('Design Systems')
            ->assertSee('mailto:hello@example.com', false)
            ->assertDontSee('Download CV');
    }

    public function test_profile_page_links_cv_download_when_uploaded(): void
    {
        Profile::factory()->create([
            'cv' => 'cv.pdf',
            'email' => 'hello@example.com',
        ]);

        $this->get('/profile')
            ->assertOk()
            ->assertSee('Get my resume')
            ->assertSee(route('profile.cv'), false);
    }

    public function test_profile_cv_download_streams_the_uploaded_file(): void
    {
        Storage::fake('images');

        Profile::factory()->create([
            'cv' => 'cv/ali.pdf',
        ]);
        Storage::disk('images')->put('cv/ali.pdf', 'PDF-CONTENT');

        $this->get('/profile/cv')
            ->assertOk()
            ->assertDownload('Muhammad-Ali-CV.pdf');
    }

    public function test_profile_cv_returns_404_without_an_uploaded_cv(): void
    {
        Profile::factory()->create(['cv' => null]);

        $this->get('/profile/cv')->assertNotFound();
    }

    public function test_cases_page_builds_the_category_filter_and_cms_cards(): void
    {
        $websites = CaseCategory::factory()->create(['name' => 'Websites', 'slug' => 'websites', 'sort_order' => 0]);
        $mobileApps = CaseCategory::factory()->create(['name' => 'Mobile Apps', 'slug' => 'mobile-apps', 'sort_order' => 1]);
        CaseStudy::factory()->create([
            'slug' => 'ecommerce-website-redesign',
            'title' => 'Ecommerce Website Redesign',
            'category_id' => $websites->id,
        ]);
        CaseStudy::factory()->create([
            'slug' => 'enhancing-mobile-banking-app-usability',
            'title' => 'Enhancing Mobile Banking App Usability',
            'category_id' => $mobileApps->id,
        ]);
        Profile::factory()->create();

        $html = $this->get('/cases')
            ->assertOk()
            ->assertSee('data-athos-filters', false)
            ->assertSee('data-filter="all"', false)
            ->assertSee('data-filter="websites"', false)
            ->assertSee('data-filter="mobile-apps"', false)
            ->assertSee('>Websites</button>', false)
            ->assertSee('data-category="websites"', false)
            ->assertSee('data-category="mobile-apps"', false)
            ->assertSee('Ecommerce Website Redesign')
            ->assertSee('href="/cases/ecommerce-website-redesign"', false)
            ->assertSee('href="/cases/enhancing-mobile-banking-app-usability"', false)
            ->getContent();

        // Cards come from the CMS only: the old hard-coded template cards
        // (duplicated titles + dummy names) must not render when a case study
        // has no CMS record.
        $this->assertStringNotContainsString('Streamlining Ecommerce Navigation', $html);
        $this->assertStringNotContainsString('Budget Planner', $html);
        $this->assertStringNotContainsString('Get Athos Pro', $html);
        $this->assertStringNotContainsString('href="/cases/travel-booking-app"', $html);
    }

    public function test_proposal_and_calculator_routes_are_removed(): void
    {
        $this->get('/proposal')->assertNotFound();
        $this->get('/calculator')->assertNotFound();
    }

    public function test_case_detail_returns_404_without_a_published_cms_record(): void
    {
        Profile::factory()->create();
        CaseStudy::factory()->create([
            'slug' => 'streamlining-ecommerce-navigation',
            'title' => 'Streamlining Ecommerce Navigation',
            'is_published' => false,
        ]);

        $this->get('/cases/streamlining-ecommerce-navigation')->assertNotFound();
    }

    public function test_streamlining_case_page_renders_cms_content_and_carousel(): void
    {
        $category = CaseCategory::factory()->create(['name' => 'Websites', 'slug' => 'websites']);
        $caseStudy = CaseStudy::factory()->create([
            'slug' => 'streamlining-ecommerce-navigation',
            'title' => 'Streamlining Ecommerce Navigation',
            'subtitle' => 'Helping shoppers find products faster.',
            'body' => '<p>Clearer categories lift conversion.</p>',
            'category_id' => $category->id,
        ]);
        $caseStudy->images()->saveMany([
            new CaseStudyImage(['file' => 'case-studies/one.jpg', 'caption' => 'Preview one', 'is_primary' => true, 'sort_order' => 0]),
            new CaseStudyImage(['file' => 'case-studies/two.jpg', 'caption' => 'Preview two', 'is_primary' => false, 'sort_order' => 1]),
        ]);

        Profile::factory()->create();

        $this->get('/cases/streamlining-ecommerce-navigation')
            ->assertOk()
            ->assertSee('Streamlining Ecommerce Navigation')
            ->assertSee('Helping shoppers find products faster.')
            ->assertSee('Websites')
            ->assertSee('Clearer categories lift conversion.')
            ->assertSee('data-case-carousel', false)
            ->assertSee('data-case-carousel-slide', false);
    }

    public function test_home_hero_shows_get_in_touch_and_see_my_resume_buttons(): void
    {
        Profile::factory()->create([
            'email' => 'hello@example.com',
            'linkedin_url' => 'https://www.linkedin.com/in/muhammadali',
            'behance_url' => 'https://www.behance.net/muhammadali',
        ]);

        $home = $this->get('/');
        $home->assertOk()
            ->assertSee('Get in touch', false)
            ->assertSee('See My Resume', false)
            ->assertSee('class="al-hero-btn"', false)
            ->assertSee('href="'.route('profile').'"', false)
            ->assertSee('mailto:hello@example.com', false)
            ->assertDontSee('aria-label="Email"', false);

        // The hero icon row and the floating contact dock are both gone; no social icon rows remain.
        $html = $home->getContent();
        $this->assertSame(0, substr_count($html, 'class="al-hero-socials"'), 'social icon rows removed with the floating dock');
        $this->assertSame(1, substr_count($html, 'See My Resume'));

        $this->get('/profile')
            ->assertOk()
            ->assertSee('>LinkedIn</a>', false)
            ->assertSee('>Email</a>', false)
            ->assertSee('mailto:hello@example.com', false);
    }

    public function test_home_page_includes_the_no_js_reveal_fallback_styles(): void
    {
        Profile::factory()->create();

        $this->get('/')
            ->assertOk()
            ->assertSee('html:not(.fx-js) [style*="opacity:0;"]', false)
            ->assertSee('html:not(.fx-js) [style$="opacity:0"]', false)
            ->assertDontSee('.framer-xbiyj5-container', false);
    }

    public function test_home_page_sets_the_fx_js_marker_before_first_paint(): void
    {
        Profile::factory()->create();

        $this->get('/')
            ->assertOk()
            ->assertSee("classList.add('fx-js')", false);
    }

    public function test_public_app_js_reveals_sections_outside_the_framer_root(): void
    {
        $js = file_get_contents(public_path('js/app.js'));
        $this->assertNotFalse($js, 'app.js should exist in public/js');
        $this->assertStringContainsString("querySelectorAll('body *')", $js);
        $this->assertStringContainsString('function checkVisible', $js);
        $this->assertStringContainsString('function isFloatWidget', $js);
    }

    public function test_home_logo_slider_duplicates_items_for_a_seamless_loop(): void
    {
        Profile::factory()->create();

        Logo::factory()->create(['name' => 'Alpha', 'image' => 'logos/alpha.svg', 'sort_order' => 0]);
        Logo::factory()->create(['name' => 'Beta', 'image' => 'logos/beta.svg', 'sort_order' => 1]);
        Logo::factory()->create(['name' => 'Gamma', 'image' => 'logos/gamma.svg', 'sort_order' => 2]);

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertSame(6, substr_count($html, 'framer-iknkmc-container'));
        $this->assertSame(2, substr_count($html, 'src="/images/logos/alpha.svg"'));
        $this->assertSame(2, substr_count($html, 'src="/images/logos/beta.svg"'));
        $this->assertSame(2, substr_count($html, 'src="/images/logos/gamma.svg"'));
    }

    public function test_home_mobile_hero_profile_picture_comes_from_the_cms(): void
    {
        Profile::factory()->create([
            'image' => 'profile/ali.jpg',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('images/profile/ali.jpg', false)
            ->assertDontSee('Tfq2kT0nKE9nq193Uoo4UlFVfdM.png')
            ->assertDontSee('vq9vnuJruUyplvTmweJBT00k1I.jpg');
    }

    public function test_profile_without_an_image_never_falls_back_to_the_removed_picture(): void
    {
        Profile::factory()->create(); // image = null

        $this->get('/')
            ->assertOk()
            ->assertDontSee('vq9vnuJruUyplvTmweJBT00k1I.jpg');

        $this->get('/profile')
            ->assertOk()
            ->assertDontSee('vq9vnuJruUyplvTmweJBT00k1I.jpg')
            ->assertDontSee('property="og:image"', false);
    }

    public function test_home_case_cards_come_from_the_cms_and_the_section_hides_when_empty(): void
    {
        Profile::factory()->create();

        $empty = $this->get('/')
            ->assertOk()
            ->assertDontSee('id="case-study"', false)
            ->assertDontSee('<span class="al-card-chip">', false);

        $category = CaseCategory::factory()->create(['name' => 'Websites', 'slug' => 'websites']);
        CaseStudy::factory()->create([
            'slug' => 'travel-booking-app',
            'title' => 'Travel Booking App',
            'subtitle' => 'Trip planning, calmed down.',
            'cover_image' => 'VqTxhJXVio3kjREdQWycvgH8bE8.jpg',
            'category_id' => $category->id,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('id="case-study"', false)
            ->assertSee('Travel Booking App')
            ->assertSee('al-card-chip', false)
            ->assertSee('href="/cases/travel-booking-app"', false)
            ->assertSee('/images/VqTxhJXVio3kjREdQWycvgH8bE8.jpg', false);
    }

    public function test_unpublished_case_studies_are_hidden_everywhere(): void
    {
        Profile::factory()->create();
        $category = CaseCategory::factory()->create(['name' => 'Websites', 'slug' => 'websites']);
        CaseStudy::factory()->create([
            'slug' => 'secret-case',
            'title' => 'Secret Unpublished Case',
            'is_published' => false,
            'category_id' => $category->id,
        ]);

        $this->get('/')->assertDontSee('Secret Unpublished Case');
        $this->get('/cases')
            ->assertDontSee('Secret Unpublished Case')
            ->assertDontSee('id="card1"', false);
        $this->get('/cases/secret-case')->assertNotFound();
    }

    public function test_case_detail_renders_each_image_section_as_its_own_positioned_carousel(): void
    {
        $category = CaseCategory::factory()->create(['name' => 'Mobile Apps', 'slug' => 'mobile-apps']);
        $caseStudy = CaseStudy::factory()->create([
            'slug' => 'enhancing-mobile-banking-app-usability',
            'title' => 'Enhancing Mobile Banking App Usability',
            'subtitle' => 'A calmer banking experience.',
            'body' => '<p>Body copy.</p>',
            'category_id' => $category->id,
        ]);
        $caseStudy->images()->saveMany([
            new CaseStudyImage(['file' => 'case-studies/lead1.jpg', 'caption' => 'Lead one', 'is_primary' => true, 'sort_order' => 0]),
            new CaseStudyImage(['file' => 'case-studies/lead2.jpg', 'caption' => 'Lead two', 'sort_order' => 1]),
        ]);
        $section = $caseStudy->imageSections()->create([
            'position' => 'right',
            'heading' => 'Onboarding, redesigned',
            'description' => 'A guided first hour.',
            'sort_order' => 0,
        ]);
        $section->images()->create([
            'file' => 'case-studies/sec1.jpg',
            'caption' => 'Step one',
            'case_study_id' => $caseStudy->id,
            'sort_order' => 0,
        ]);
        $section->images()->create([
            'file' => 'case-studies/sec2.jpg',
            'caption' => 'Step two',
            'case_study_id' => $caseStudy->id,
            'sort_order' => 1,
        ]);

        Profile::factory()->create();

        $html = $this->get('/cases/enhancing-mobile-banking-app-usability')
            ->assertOk()
            ->assertSee('al-section--right', false)
            ->assertSee('Onboarding, redesigned')
            ->assertSee('A guided first hour.')
            ->assertSee('/images/case-studies/sec1.jpg', false)
            ->assertSee('id="case-lead"', false)
            ->assertSee('id="case-section-0"', false)
            ->assertSee('data-case-carousel-slide', false)
            ->getContent();

        // The lead gallery is its own carousel and the section a second one.
        $this->assertSame(2, substr_count($html, ' data-case-carousel '));
        $this->assertSame(1, substr_count($html, 'id="case-lead"'));
        $this->assertSame(1, substr_count($html, 'id="case-section-0"'));
    }

    public function test_single_image_section_renders_without_carousel_controls(): void
    {
        $caseStudy = CaseStudy::factory()->create([
            'slug' => 'travel-booking-app',
            'title' => 'Travel Booking App',
        ]);
        $section = $caseStudy->imageSections()->create([
            'position' => 'left',
            'heading' => 'Itinerary',
            'description' => 'One picture.',
            'sort_order' => 0,
        ]);
        $section->images()->create([
            'file' => 'case-studies/itinerary.jpg',
            'caption' => 'Itinerary view',
            'case_study_id' => $caseStudy->id,
            'sort_order' => 0,
        ]);

        Profile::factory()->create();

        $html = $this->get('/cases/travel-booking-app')
            ->assertOk()
            ->assertSee('al-section--left', false)
            ->assertSee('Itinerary')
            ->assertSee('/images/case-studies/itinerary.jpg', false)
            ->assertDontSee('data-case-carousel', false)
            ->getContent();

        $this->assertStringNotContainsString('data-case-carousel', $html);
    }

    public function test_case_detail_skips_image_sections_without_images(): void
    {
        $caseStudy = CaseStudy::factory()->create([
            'slug' => 'travel-booking-app',
            'title' => 'Travel Booking App',
        ]);
        $caseStudy->imageSections()->create([
            'position' => 'full',
            'heading' => 'No images here',
            'description' => 'Should not render.',
            'sort_order' => 0,
        ]);

        Profile::factory()->create();

        $this->get('/cases/travel-booking-app')
            ->assertOk()
            ->assertDontSee('No images here')
            ->assertDontSee('Should not render.')
            ->assertDontSee('<section class="al-section', false);
    }

    public function test_case_detail_without_media_renders_no_fallback_image(): void
    {
        CaseStudy::factory()->create([
            'slug' => 'minimal-case',
            'title' => 'Minimal Case',
            'cover_image' => null,
            'body' => '<p>Only text.</p>',
        ]);
        Profile::factory()->create();

        $html = $this->get('/cases/minimal-case')
            ->assertOk()
            ->assertSee('Only text.')
            ->getContent();

        // No cover, no lead images, no sections: no media element and no
        // hard-coded fallback artwork should render anywhere on the page.
        $this->assertStringNotContainsString('<img', $html);
        $this->assertStringNotContainsString('RA6Ph3mIjGZTgKxZQA3kn1jXc.jpg', $html);
        $this->assertStringNotContainsString('data-case-carousel', $html);
    }
}
