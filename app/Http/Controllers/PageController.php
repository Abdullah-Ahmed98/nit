<?php

namespace App\Http\Controllers;

use App\Models\CaseCategory;
use App\Models\CaseStudy;
use App\Models\Experience;
use App\Models\Faq;
use App\Models\Logo;
use App\Models\Profile;
use App\Models\Skill;
use App\Support\SiteContent;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PageController extends Controller
{
    /**
     * Blog post slugs mapped to their Blade view names.
     */
    private const POST_VIEWS = [
        'the-importance-of-user-testing-in-product-development' => 'post-user-testing',
        'ux-ui-trends-to-watch-for-in-2023' => 'post-trends',
        'creating-accessible-websites-a-guide-for-designers' => 'post-accessible',
        'mobile-first-approach-why-it-matters-in-ux-design' => 'post-mobile-first',
        'the-art-of-color-psychology-in-web-design' => 'post-color-psychology',
    ];

    public function index(): View
    {
        return view('pages.home', [
            'faqs' => $this->faqs(),
            'profile' => Profile::active(),
            'experiences' => Experience::query()->active()->orderBy('sort_order')->orderBy('id')->get(),
            'skills' => Skill::query()->active()->orderBy('sort_order')->orderBy('id')->get(),
            'logos' => Logo::query()->active()->orderBy('sort_order')->orderBy('id')->get(),
            'caseStudies' => CaseStudy::query()
                ->published()
                ->with(['category', 'images'])
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function profile(): View
    {
        return view('pages.profile', [
            'profile' => Profile::active(),
            'experiences' => Experience::query()->active()->orderBy('sort_order')->orderBy('id')->get(),
            'skills' => Skill::query()->active()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    /**
     * The active profile record, or null when none exists yet.
     */
    private function activeProfile(): ?Profile
    {
        return Profile::active();
    }

    public function downloadCv(): StreamedResponse
    {
        $profile = Profile::active();

        abort_unless($profile->cv, 404);

        $path = $profile->cv;
        $name = 'Muhammad-Ali-CV'.'.'.pathinfo($path, PATHINFO_EXTENSION);

        return Storage::disk('images')
            ->download($path, $name);
    }

    /**
     * FAQ entries for the home accordion, ordered for display. Falls back to
     * the shipped content when the CMS table is empty.
     *
     * @return array<int, array{question: string, answer: string}>
     */
    private function faqs(): array
    {
        $faqs = Faq::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['question', 'answer'])
            ->map(fn (Faq $faq): array => [
                'question' => $faq->question,
                'answer' => $this->normalizeFaqAnswer($faq->answer),
            ])
            ->all();

        return $faqs ?: SiteContent::faqs();
    }

    /**
     * The reference FAQ answer markup sits inside a template-provided
     * paragraph, so strip the wrapper paragraph a rich-text editor adds
     * around single-paragraph answers to avoid nesting <p> tags.
     */
    private function normalizeFaqAnswer(string $answer): string
    {
        $answer = trim($answer);

        if (preg_match('/^<p(?:\s[^>]*)?>(.*)<\/p>$/s', $answer, $matches) === 1) {
            return $matches[1];
        }

        return $answer;
    }

    public function cases(): View
    {
        $categories = CaseCategory::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $caseStudies = CaseStudy::query()
            ->published()
            ->with('category')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.cases', [
            'categories' => $categories,
            'caseStudies' => $caseStudies,
            'profile' => $this->activeProfile(),
        ]);
    }

    public function caseStudy(string $slug): View
    {
        $caseStudy = CaseStudy::query()
            ->published()
            ->where('slug', $slug)
            ->with(['category', 'images', 'imageSections.images'])
            ->first();

        abort_unless($caseStudy, 404);

        return view('pages.case', [
            'caseStudy' => $caseStudy,
            'profile' => $this->activeProfile(),
        ]);
    }

    public function blog(): View
    {
        return view('pages.blog', [
            'profile' => $this->activeProfile(),
        ]);
    }

    public function post(string $slug): View
    {
        return view('pages.'.(self::POST_VIEWS[$slug] ?? abort(404)), [
            'profile' => $this->activeProfile(),
        ]);
    }
}
