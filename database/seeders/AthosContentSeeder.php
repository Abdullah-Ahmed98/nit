<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\CaseCategory;
use App\Models\CaseStudy;
use App\Models\Experience;
use App\Models\Faq;
use App\Models\Logo;
use App\Models\Profile;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Support\SiteContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Seeds the editable site content with the values that ship with the
 * Athos replica. Safe to run repeatedly; existing rows are updated by
 * their natural key rather than duplicated.
 */
class AthosContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedFaqs();
        $this->purgeLegacySettings();
        $this->seedCategories();
        $this->seedCaseStudies();
        $this->seedProfile();
        $this->seedExperiences();
        $this->seedSkills();
        $this->seedLogos();
        $this->seedBlogPosts();
    }

    private function seedFaqs(): void
    {
        foreach (SiteContent::faqs() as $index => $faq) {
            Faq::updateOrCreate(
                ['question' => $faq['question']],
                ['answer' => $faq['answer'], 'sort_order' => $index],
            );
        }
    }

    /**
     * Removes the legacy key/value settings that used to power the old
     * "Site Settings" admin. Profile data now lives on the Profile record,
     * which is the single source of truth for identity and social links.
     */
    private function purgeLegacySettings(): void
    {
        $legacyKeys = [
            'contact_email',
            'discovery_call_url',
            'linkedin_url',
            'instagram_url',
            'twitter_url',
            'contra_url',
            'portfolio_url',
        ];

        SiteSetting::query()->whereIn('key', $legacyKeys)->delete();
    }

    private function seedCategories(): void
    {
        $categories = [
            'Mobile Apps',
            'Websites',
            'Dashboards',
            'Desktop App',
            'Graphic Design',
        ];

        foreach ($categories as $index => $name) {
            CaseCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'sort_order' => $index],
            );
        }
    }

    private function seedCaseStudies(): void
    {
        $cases = [
            [
                'slug' => 'ecommerce-website-redesign',
                'title' => 'Ecommerce Website Redesign',
                'subtitle' => 'A full redesign of a high-volume ecommerce storefront — sharpening product discovery, cutting checkout friction and lifting conversion for a 5,000+ team.',
                'cover_image' => 'KHgIfpCUTM3SEAMCBkivLyl9oE.jpg',
                'category' => 'Websites',
                'body' => <<<'HTML'
<p>A fast-growing ecommerce business was outgrowing its storefront. What started as a lean shopfront had become a patchwork of busy product pages, a checkout with too many steps, and a navigation that forced shoppers to guess. Conversion was flat, carts were being abandoned at the payment step, and the brand's polish was invisible behind a dated interface.</p>
<h2>Overview</h2>
<p>We redesigned the storefront end to end: a clearer information architecture, product pages built around the decision shoppers actually make, and a checkout reduced to the essentials. The result is a store that feels faster, calmer and easier to trust.</p>
<h2>The challenge</h2>
<ul>
<li>A cluttered interface that made it difficult to find essential features.</li>
<li>An onboarding flow that slowed down new user adoption.</li>
<li>No personalisation or customisation options, which left the experience feeling generic.</li>
</ul>
<h2>The approach</h2>
<p>We started with analytics and user interviews to map where shoppers dropped off, then rebuilt the flow around three priorities: fewer decisions per page, obvious next steps, and a checkout that asks for nothing it does not need.</p>
<h2>Results</h2>
<ul>
<li>35% lift in conversion after launch.</li>
<li>28% fewer abandoned carts at checkout.</li>
<li>42% increase in average order value.</li>
</ul>
<h2>Process</h2>
<p><strong>Research &amp; analysis.</strong> We audited the existing storefront, ran usability tests and studied competitor flows to find the real friction points. <strong>Information architecture.</strong> Categories and filters were restructured around shopper mental models. <strong>Wireframes &amp; prototyping.</strong> Low-fidelity wireframes were iterated against the team before a high-fidelity prototype was tested. <strong>Visual design.</strong> A cohesive visual language — type, colour and spacing — brought the product pages, cart and checkout in line.</p>
<blockquote>With our new visual branding and language in place, the store clearly captures the essence of our customers and our values.</blockquote>
<h2>Conclusion</h2>
<p>The redesign removed the guesswork from browsing and buying. With a calmer interface and a shorter checkout, a store that had plateaued found a new growth curve — and a design system the team can keep building on.</p>
HTML,
                'lead_images' => [
                    ['file' => 'KHgIfpCUTM3SEAMCBkivLyl9oE.jpg', 'caption' => 'Storefront hero', 'is_primary' => true],
                ],
                'sections' => [
                    [
                        'position' => 'right',
                        'heading' => 'Product page redesign',
                        'description' => 'Product pages rebuilt around the buying decision: a single clear call to action, honest information hierarchy and imagery that sells.',
                        'images' => [
                            ['file' => '4RFVcKnsTMWDfXPEDX1POAIWnE.jpg', 'caption' => 'Product page'],
                            ['file' => 'FijwIoy2KX3KTeZ9sLOsZ4L7FsE.jpg', 'caption' => 'Variant selection'],
                        ],
                    ],
                    [
                        'position' => 'left',
                        'heading' => 'Checkout, without the friction',
                        'description' => 'A checkout that asks for nothing it does not need. One glance shows progress, cost and the next step — no dead ends.',
                        'images' => [
                            ['file' => 'RA6Ph3mIjGZTgKxZQA3kn1jXc.jpg', 'caption' => 'Checkout flow'],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'streamlining-ecommerce-navigation',
                'title' => 'Streamlining Ecommerce Navigation',
                'subtitle' => 'Rethinking the information architecture of a growing storefront so shoppers find what they need in one less tap.',
                'cover_image' => '9MshtebESK53YKpeviqTTveaU0.jpg',
                'category' => 'Websites',
                'body' => <<<'HTML'
<p>With a catalogue that had tripled in two years, the store's menu was buckling under the weight. Shoppers used the search box as a crutch, category pages buried their best products, and every extra tap in the journey cost conversions. The navigation needed to stop being a map of the catalogue and start being a guide.</p>
<h2>Overview</h2>
<p>We restructured the menu and category system around shopper intent — grouping by how people shop rather than by internal product logic — and paired it with faceted filters that cut browsing time dramatically.</p>
<h2>The challenge</h2>
<ul>
<li>A menu with too many levels and inconsistent labels.</li>
<li>Category pages that prioritised the catalogue's structure over what shoppers wanted.</li>
<li>Filters that were too coarse to be useful, forcing endless scrolling.</li>
</ul>
<h2>The approach</h2>
<p>Card sorting sessions revealed that shoppers organised products very differently from the internal taxonomy. We rebuilt the tree around those mental models, tested it with treejack studies, then designed the filter system against the most common journeys.</p>
<h2>Results</h2>
<ul>
<li>30% faster time-to-product on category pages.</li>
<li>24% increase in add-to-cart rate.</li>
<li>Two fewer taps to reach the product from the homepage.</li>
</ul>
<h2>Process</h2>
<p><strong>Research.</strong> We ran card sorting and tree tests to ground the new structure in real shopper behaviour. <strong>Architecture.</strong> Labels, hierarchy and filter logic were rationalised and documented. <strong>Prototyping.</strong> An interactive prototype let the team walk the exact journeys before build. <strong>Validation.</strong> Usability tests confirmed the new flows felt simpler, and follow-up analytics showed the drop in navigation time.</p>
<blockquote>Good navigation is invisible. Shoppers should never have to think about where something lives.</blockquote>
<h2>Conclusion</h2>
<p>By making the catalogue easier to move through, the store reduced browsing time, lifted add-to-cart, and gave customers back the confidence to buy — an outcome that compounds with every new product the team ships.</p>
HTML,
                'lead_images' => [
                    ['file' => '9MshtebESK53YKpeviqTTveaU0.jpg', 'caption' => 'Navigation overview', 'is_primary' => true],
                ],
                'sections' => [
                    [
                        'position' => 'left',
                        'heading' => 'Menu & information architecture',
                        'description' => 'A flatter menu built around shopper intent: consistent labels, obvious levels and room for the catalogue to keep growing.',
                        'images' => [
                            ['file' => 'rBYv4R2TbYh9J3MwS5SbSYaLus.jpg', 'caption' => 'Menu structure'],
                        ],
                    ],
                    [
                        'position' => 'full',
                        'heading' => 'Faceted filtering',
                        'description' => 'Filters that actually narrow the search — combinable facets, applied instantly, with the count always visible.',
                        'images' => [
                            ['file' => 'tc9P9KAFo7voGrYiLd6p1jcrE8.jpg', 'caption' => 'Filter system'],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'enhancing-mobile-banking-app-usability',
                'title' => 'Enhancing Mobile Banking App Usability',
                'subtitle' => 'A usability overhaul of a mobile banking app — simplifying onboarding and account management to rebuild trust and engagement.',
                'cover_image' => 'yCjlpydFcllzpNAPxj3kEFHcGZA.jpg',
                'category' => 'Mobile Apps',
                'body' => <<<'HTML'
<p>StreamLine is a popular mobile banking app that lets customers manage accounts, track spending and move money. The core banking was solid, but usability issues were quietly eroding trust: a cluttered interface, a slow onboarding flow and little sense of personalisation were dragging down adoption, engagement and retention.</p>
<h2>The challenge</h2>
<ul>
<li>A cluttered interface that made navigation and feature discovery difficult.</li>
<li>An onboarding flow that hurt new-user adoption rates.</li>
<li>No personalisation or customisation options, making the app feel generic.</li>
</ul>
<h2>The approach</h2>
<p>Our goal was a seamless, intuitive experience that rebuilds confidence at every step — from a first launch that guides rather than overwhelms, to an account view where the essentials are always one tap away.</p>
<h2>Results</h2>
<ul>
<li>35% increase in new-user adoption from the improved onboarding.</li>
<li>25% increase in user retention.</li>
<li>84% more time spent in the app each session.</li>
</ul>
<h2>Process</h2>
<p><strong>Research &amp; analysis.</strong> User interviews, surveys and in-app analytics surfaced the pain points; competitor apps and industry trends provided the benchmark. <strong>Information architecture.</strong> Navigation and content were restructured around customer needs. <strong>Wireframing &amp; prototyping.</strong> Low-fidelity wireframes were refined with user feedback into a high-fidelity interactive prototype. <strong>Usability testing.</strong> A diverse group tested the design, and the findings shaped the final adjustments. <strong>Visual design &amp; style guide.</strong> A cohesive visual language — colour, typography and iconography — plus a style guide to keep future updates consistent.</p>
<blockquote>Banking apps live or die on trust. Every screen either adds confidence or quietly takes it away.</blockquote>
<h2>Conclusion</h2>
<p>The redesign turned a functional but forgettable app into one customers relied on. Onboarding became a guided first hour, the account view became glanceable, and engagement and retention both climbed — proof that usability is a growth feature, not a nice-to-have.</p>
HTML,
                'lead_images' => [
                    ['file' => 'yCjlpydFcllzpNAPxj3kEFHcGZA.jpg', 'caption' => 'App hero', 'is_primary' => true],
                    ['file' => 'kdUhmUbML76S5EA2G0BsnDP20.jpg', 'caption' => 'Home screen'],
                ],
                'sections' => [
                    [
                        'position' => 'right',
                        'heading' => 'Onboarding, redesigned',
                        'description' => 'A guided first hour instead of a wall of forms: progressive disclosure, clear reassurance and a finishing line that feels rewarding.',
                        'images' => [
                            ['file' => 'nMnWoT6CRXWEDIQ0J9raCIcdoRw.jpg', 'caption' => 'Onboarding step'],
                            ['file' => 'MrOmfC7ZJuhJ4CbfMCOXXE9TcIw.jpg', 'caption' => 'Verification'],
                        ],
                    ],
                    [
                        'position' => 'left',
                        'heading' => 'Accounts, simplified',
                        'description' => 'A glanceable account view with always-visible essentials, quick actions and a balance that finally feels trustworthy.',
                        'images' => [
                            ['file' => '2D2Eq1zgnc5pDzEi95NENlTy6oQ.jpg', 'caption' => 'Account overview'],
                            ['file' => '9SopRwL5RxVNHQDvHy2w8akmM.jpg', 'caption' => 'Transactions'],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'travel-booking-app',
                'title' => 'Travel Booking App',
                'subtitle' => 'Designing a calm, confident trip-planning experience — from the first search to a booked itinerary, without the stress.',
                'cover_image' => 'VqTxhJXVio3kjREdQWycvgH8bE8.jpg',
                'category' => 'Mobile Apps',
                'body' => <<<'HTML'
<p>Planning a trip across multiple apps is exhausting: a flight here, a hotel there, a dozen open tabs and a gnawing feeling that you might have missed a better price. Our client wanted the opposite — one quiet, confident app that turns a stressful search into a satisfying plan.</p>
<h2>The challenge</h2>
<ul>
<li>Search results that overwhelmed travellers with options but no signal.</li>
<li>A booking flow with hidden costs discovered too late.</li>
<li>Itineraries that lived nowhere, forcing travellers to juggle emails and screenshots.</li>
</ul>
<h2>The approach</h2>
<p>We designed around the arc of a real trip: search that learns what matters to you, booking with total cost disclosure, and an itinerary that becomes the single source of truth for the whole journey.</p>
<h2>Results</h2>
<ul>
<li>38% more completed bookings within the first three months.</li>
<li>26% fewer support tickets about hidden charges.</li>
<li>4.8/5 average satisfaction rating on the booking flow.</li>
</ul>
<h2>Process</h2>
<p><strong>Research.</strong> Diary studies and interviews with frequent travellers mapped the current pain of trip planning. <strong>Architecture.</strong> Search, compare, book and itinerary were structured as one continuous flow. <strong>Prototyping.</strong> Rapid wireframes became a high-fidelity prototype tested in context. <strong>Design.</strong> A warm, map-inspired visual language made planning feel like progress, not paperwork.</p>
<blockquote>The best travel app is the one you stop noticing — because everything just works.</blockquote>
<h2>Conclusion</h2>
<p>By removing the friction from search and booking and anchoring the journey in a single itinerary, the app turned planning into the best part of the trip — and travellers into repeat customers.</p>
HTML,
                'lead_images' => [
                    ['file' => 'VqTxhJXVio3kjREdQWycvgH8bE8.jpg', 'caption' => 'Discovery hero', 'is_primary' => true],
                    ['file' => 'ovbOvxTe7o4FDCaxu51bTPIsLvU.jpg', 'caption' => 'Trip search'],
                ],
                'sections' => [
                    [
                        'position' => 'right',
                        'heading' => 'Search & discovery',
                        'description' => 'Results that sort themselves around what matters to you — price, duration or stops — with smart filters that never overwhelm.',
                        'images' => [
                            ['file' => 'rO0dT428ygBSowF3XfHVWe8VPog.jpg', 'caption' => 'Search results'],
                            ['file' => 'RVjolG9yEts4HWOx938nqfHkw.jpg', 'caption' => 'Trip comparison'],
                        ],
                    ],
                    [
                        'position' => 'full',
                        'heading' => 'Booking & itinerary',
                        'description' => 'Total cost disclosed upfront and a living itinerary that keeps flights, stays and activities in one place for the whole trip.',
                        'images' => [
                            ['file' => 'TiBpigjAAj3kPmVwWnGrOwYUwo.jpg', 'caption' => 'Itinerary'],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($cases as $index => $case) {
            $payload = $case;
            unset($payload['category'], $payload['lead_images'], $payload['sections']);

            $caseStudy = CaseStudy::updateOrCreate(
                ['slug' => $case['slug']],
                $payload + ['sort_order' => $index, 'is_published' => true],
            );

            $category = CaseCategory::where('slug', Str::slug($case['category']))->first();
            $caseStudy->category_id = $category?->id;
            $caseStudy->save();

            // Refresh the lead gallery deterministically (files outside the
            // uploads folder are safe from the delete hook).
            $caseStudy->images()->get()->each->delete();
            foreach ($case['lead_images'] ?? [] as $sort => $image) {
                $caseStudy->images()->create($image + ['sort_order' => $sort]);
            }

            // Refresh the positioned image sections (and their carousels).
            $caseStudy->imageSections()->get()->each->delete();
            foreach ($case['sections'] ?? [] as $sort => $section) {
                $images = $section['images'] ?? [];
                unset($section['images']);
                $savedSection = $caseStudy->imageSections()->create($section + ['sort_order' => $sort]);
                foreach ($images as $imageSort => $image) {
                    $savedSection->images()->create($image + ['sort_order' => $imageSort]);
                }
            }
        }
    }

    private function seedProfile(): void
    {
        Profile::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Muhammad Ali',
                'headline' => 'Framer Pro Expert & Product Designer',
                'description' => 'Over a decade of experience in building exceptional websites and digital products.',
                'email' => 'contact@muhammadali.dev',
                'image' => null,
                'cv' => null,
                'linkedin_url' => 'https://www.linkedin.com/in/muhammadali-dev',
                'behance_url' => null,
                'dribbble_url' => null,
                'whatsapp_url' => null,
            ],
        );
    }

    private function seedExperiences(): void
    {
        $experiences = [
            ['role' => 'Product Designer', 'company' => 'Company', 'period' => 'Jan 2020 - Jan 2023'],
            ['role' => 'Lead UX/UI Designer', 'company' => 'Company', 'period' => 'Jan 2018 - Jan 2020'],
            ['role' => 'Senior Product Designer', 'company' => 'Company', 'period' => 'Jun 2016 - Present'],
            ['role' => 'Co-Founder', 'company' => 'Company', 'period' => 'Jan 2011 - Jun 2015'],
        ];

        foreach ($experiences as $index => $experience) {
            Experience::updateOrCreate(
                ['role' => $experience['role'], 'company' => $experience['company']],
                $experience + ['sort_order' => $index, 'is_active' => true],
            );
        }
    }

    private function seedSkills(): void
    {
        $skills = [
            'UX Design',
            'UI Design',
            'Product Design',
            'Design Systems',
            'Front-End Development',
            'Workshops',
            'Design Sprint',
            'Interaction Design',
            'User Testing',
            'Usability Testing',
            'UX Research',
            'Leadership',
        ];

        foreach ($skills as $index => $name) {
            Skill::updateOrCreate(
                ['name' => $name],
                ['sort_order' => $index, 'is_active' => true],
            );
        }
    }

    private function seedLogos(): void
    {
        $logos = [
            ['name' => 'VWO', 'image' => 'd8F2mKwloCaOe9ppv1eCSnDUo.png'],
            ['name' => 'Webflow', 'image' => 'HmBMlHkeEZXQBLyDiqXgKUV3Oo.png'],
            ['name' => 'Framer', 'image' => 'TPaNAECLGszNKIgydxoQyi8w8nw.png'],
            ['name' => 'Figma', 'image' => 'Pxfjp142gBOSoN5QAIirhUygA.png'],
            ['name' => 'Lovable', 'image' => '5GAHfuLF3hLl6xiFJ5g7XfUlDDg.png'],
            ['name' => 'Notion', 'image' => 'logos/notion.svg'],
            ['name' => 'Fathom', 'image' => 'logos/fathom.svg'],
            ['name' => 'Relume', 'image' => 'logos/relume.svg'],
        ];

        foreach ($logos as $index => $logo) {
            Logo::updateOrCreate(
                ['name' => $logo['name']],
                [
                    'image' => $logo['image'],
                    'url' => null,
                    'sort_order' => $index,
                    'is_active' => true,
                ],
            );
        }

        $this->ensureLogoMarkFiles();
    }

    /**
     * Generate the monochrome text marks used for brands that ship as inline
     * SVG in the template rather than as an image file.
     */
    private function ensureLogoMarkFiles(): void
    {
        $marks = [
            'notion.svg' => ['label' => 'Notion', 'weight' => 700],
            'fathom.svg' => ['label' => 'Fathom', 'weight' => 600],
            'relume.svg' => ['label' => 'Relume', 'weight' => 600],
        ];

        foreach ($marks as $file => $mark) {
            if (Storage::disk('images')->exists("logos/{$file}")) {
                continue;
            }

            Storage::disk('images')->put(
                "logos/{$file}",
                '<svg xmlns="http://www.w3.org/2000/svg" width="240" height="64" viewBox="0 0 240 64">'
                .'<text x="120" y="44" font-family="Arial, Helvetica, sans-serif" font-weight="'.$mark['weight'].'" '
                .'font-size="34" fill="#1e1515" text-anchor="middle">'.$mark['label'].'</text></svg>',
            );
        }
    }

    private function seedBlogPosts(): void
    {
        $posts = [
            [
                'slug' => 'the-importance-of-user-testing-in-product-development',
                'title' => 'The Importance of User Testing in Product Development',
                'cover_image' => 'Muvrwo0iPNQVc9oCSgA0HP3pkro.jpg',
            ],
            [
                'slug' => 'ux-ui-trends-to-watch-for-in-2023',
                'title' => 'UX/UI Trends to Watch for in 2023',
                'cover_image' => '4RFVcKnsTMWDfXPEDX1POAIWnE.jpg',
            ],
            [
                'slug' => 'creating-accessible-websites-a-guide-for-designers',
                'title' => 'Creating Accessible Websites: A Guide for Designers',
                'cover_image' => 'TiBpigjAAj3kPmVwWnGrOwYUwo.jpg',
            ],
            [
                'slug' => 'mobile-first-approach-why-it-matters-in-ux-design',
                'title' => 'Mobile-First Approach: Why It Matters in UX Design',
                'cover_image' => 'ovbOvxTe7o4FDCaxu51bTPIsLvU.jpg',
            ],
            [
                'slug' => 'the-art-of-color-psychology-in-web-design',
                'title' => 'The Art of Color Psychology in Web Design',
                'cover_image' => 'tc9P9KAFo7voGrYiLd6p1jcrE8.jpg',
            ],
        ];

        foreach ($posts as $index => $post) {
            BlogPost::updateOrCreate(
                ['slug' => $post['slug']],
                $post + ['is_published' => true, 'published_at' => now()->subDays($index * 7)],
            );
        }
    }
}
