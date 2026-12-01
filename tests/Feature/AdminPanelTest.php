<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_panel_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_authenticated_users_can_open_each_admin_page(): void
    {
        $this->actingAs(User::factory()->create());

        $faq = Faq::factory()->create();
        $caseStudy = CaseStudy::factory()->create(['cover_image' => 'example.jpg']);
        $post = BlogPost::factory()->create(['cover_image' => 'example.jpg']);

        $faqKey = $faq->getRouteKey();
        $caseKey = $caseStudy->getRouteKey();
        $postKey = $post->getRouteKey();

        foreach ([
            '/admin',
            '/admin/profile',
            '/admin/faqs',
            '/admin/faqs/create',
            "/admin/faqs/{$faqKey}",
            "/admin/faqs/{$faqKey}/edit",
            '/admin/case-studies',
            '/admin/case-studies/create',
            "/admin/case-studies/{$caseKey}",
            "/admin/case-studies/{$caseKey}/edit",
            '/admin/blog-posts',
            '/admin/blog-posts/create',
            "/admin/blog-posts/{$postKey}",
            "/admin/blog-posts/{$postKey}/edit",
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_home_page_renders_faqs_from_the_database(): void
    {
        Faq::factory()->create([
            'question' => 'Is this editable?',
            'answer' => 'Yes, from the admin panel.',
            'sort_order' => 0,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Is this editable?');
    }

    public function test_home_page_renders_footer_email_from_the_cms_profile(): void
    {
        Profile::factory()->create([
            'email' => 'hello@example.com',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('mailto:hello@example.com', false);
    }

    public function test_panel_brand_uses_muhammad_ali_instead_of_athos_cms(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Muhammad Ali')
            ->assertDontSee('Athos CMS');
    }

    public function test_admin_sidebar_labels_the_profile_editor_and_hides_site_settings(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Profile Edit')
            ->assertDontSee('Site Settings');
    }

    public function test_profile_edit_page_renders_all_profile_form_sections(): void
    {
        $profile = Profile::factory()->create([
            'name' => 'Muhammad Ali',
            'linkedin_url' => 'https://www.linkedin.com/in/muhammadali-dev',
        ]);

        $this->actingAs(User::factory()->create());

        // The index page is a redirect into the single edit form.
        $this->get('/admin/profiles')
            ->assertRedirect("/admin/profiles/{$profile->getKey()}/edit");

        $this->get("/admin/profiles/{$profile->getKey()}/edit")
            ->assertOk()
            ->assertSee('Profile image & CV')
            ->assertSee('Social links')
            ->assertSee('wire:model="data.linkedin_url"', false)
            ->assertSee('Save changes');
    }
}
