{{--
    One case study card for the homepage / Case Studies grids.

    Reproduces the template's card markup (desktop + mobile variants) with
    content coming from the CMS: title, description, category chip, featured
    image and the link to the case study. Card colour themes cycle through the
    template's five palettes so any number of case studies keeps the design.

    Variables:
    - $case: \App\Models\CaseStudy (published)
    - $index: position in the loop (drives the colour palette + card id)
    - $containerClass: grid-item class (homepage cycles the sticky classes)
    - $wrapDesktop / $wrapMobile: breakpoint wrapper classes
    - $reveal: keep the homepage's reveal styles on the container
    - $dataCategory: category slug for the Case Studies client-side filter
--}}
@props([
    'case',
    'index' => 0,
    'containerClass' => 'framer-onultu-container',
    'wrapDesktop' => 'ssr-variant hidden-17te27d',
    'wrapMobile' => 'ssr-variant hidden-wssl1t hidden-itwtvr',
    'reveal' => false,
    'dataCategory' => '',
])
@php
    $palette = [
        ['bg' => 'rgb(223, 239, 215)', 'blur' => 'rgb(130, 201, 94)'],
        ['bg' => 'rgb(250, 229, 209)', 'blur' => 'rgb(135, 104, 74)'],
        ['bg' => 'rgb(231, 224, 235)', 'blur' => 'rgb(117, 83, 136)'],
        ['bg' => 'rgb(209, 234, 250)', 'blur' => 'rgb(63, 108, 136)'],
        ['bg' => 'rgb(250, 209, 209)', 'blur' => 'rgb(121, 62, 62)'],
    ];
    $colors = $palette[$index % count($palette)];
    $bg = $colors['bg'];
    $blur = $colors['blur'];
    $cardId = 'card'.($index + 1);
    $revealStyle = $reveal ? 'will-change:transform;opacity:1;transform:perspective(1200px)' : '';
    $categorySlug = trim((string) ($dataCategory ?? ''));
    $categoryAttr = $categorySlug !== '' ? ' data-category="'.e($categorySlug).'"' : '';
    $cover = $case->cover_image ?: ($case->images->first()?->file ?? '');
    $description = $case->subtitle ?: $case->excerpt;
@endphp
{{-- desktop variant --}}
<div class="{{ $wrapDesktop }}">
    <div class="{{ $containerClass }}" id="{{ $cardId }}"{!! $categoryAttr !!} style="{{ $revealStyle }}">
        <div class="framer-s0rTD framer-KElmw framer-RRxft framer-IYeHW framer-K5Gj4 framer-1laogdi framer-v-1laogdi" data-framer-name="Case #{{ $index + 1 }}" style="background-color:{{ $bg }};max-width:100%;width:100%;border-bottom-left-radius:32px;border-bottom-right-radius:32px;border-top-left-radius:32px;border-top-right-radius:32px">
            <div class="framer-pjdnys" style="background-color:{{ $blur }};filter:blur(75px);-webkit-filter:blur(75px);border-bottom-left-radius:1000px;border-bottom-right-radius:1000px;border-top-left-radius:1000px;border-top-right-radius:1000px;opacity:0.2"></div>
            <div class="framer-125r83h" data-framer-name="Card Content" style="border-bottom-left-radius:0px;border-bottom-right-radius:0px;border-top-left-radius:0px;border-top-right-radius:0px">
                <div class="framer-ve93da" data-framer-name="Card Headings" style="border-bottom-left-radius:0px;border-bottom-right-radius:0px;border-top-left-radius:0px;border-top-right-radius:0px">
                    @if ($case->category)
                        <span class="al-card-chip">{{ $case->category->name }}</span>
                    @endif
                    <div class="framer-8vf3ca" data-framer-component-type="RichTextContainer" style="--framer-link-text-color:rgb(0, 153, 255);--framer-link-text-decoration:underline;transform:none">
                        <h3 class="framer-text framer-styles-preset-12lj5ox" data-styles-preset="YckFIlg3V" dir="auto">{{ $case->title }}</h3>
                    </div>
                    @if ($description)
                        <div class="framer-7zf033" data-framer-component-type="RichTextContainer" style="--extracted-r6o4lv:var(--token-4ca7d748-6404-4dbd-82d7-1148c1e14e26, rgba(0, 0, 0, 0.5));--framer-link-text-color:rgb(0, 153, 255);--framer-link-text-decoration:underline;transform:none">
                            <p class="framer-text framer-styles-preset-6nfpdv" data-styles-preset="f3Dc0O4kS" dir="auto" style="--framer-text-color:var(--extracted-r6o4lv, var(--token-4ca7d748-6404-4dbd-82d7-1148c1e14e26, rgba(0, 0, 0, 0.5)))">{{ $description }}</p>
                        </div>
                    @endif
                </div>
                <div class="framer-1jz76g9-container">
                    <a class="framer-rWT0D framer-1kdqow9 framer-v-kstqyb framer-v8m4um" data-border="true" data-highlight="true" href="/cases/{{ $case->slug }}" tabindex="0" style="--border-bottom-width:1px;--border-color:rgba(255, 255, 255, 0.05);--border-left-width:1px;--border-right-width:1px;--border-style:solid;--border-top-width:1px;background:linear-gradient(180deg, rgb(39, 27, 27) 0%, rgb(30, 21, 21) 100%);background-color:rgba(0, 0, 0, 0);border-bottom-left-radius:37px;border-bottom-right-radius:37px;border-top-left-radius:37px;border-top-right-radius:37px;box-shadow:inset 0px -1px 0px 0px rgba(47, 43, 67, 0.1), 0px 1px 3px 0px rgba(47, 43, 67, 0.1);opacity:1">
                        <div class="framer-s2gq36" data-framer-name="Container">
                            <div class="framer-1t6fokv" data-framer-name="Label" data-framer-component-type="RichTextContainer" style="justify-content:center;--extracted-r6o4lv:rgb(255, 255, 255);transform:none">
                                <p dir="auto" class="framer-text" style="--font-selector:RlM7U2F0b3NoaS1tZWRpdW0=;--framer-font-family:&quot;Satoshi&quot;, &quot;Satoshi Placeholder&quot;, sans-serif;--framer-font-weight:500;--framer-letter-spacing:-0.16px;--framer-line-height:24px;--framer-text-alignment:center;--framer-text-color:var(--extracted-r6o4lv, rgb(255, 255, 255));--framer-text-transform:capitalize">View case study</p>
                            </div>
                        </div>
                        <div class="framer-5q7fgh" style="background:radial-gradient(3.7744% 5.6000000000000005% at 50% 100%, rgba(77, 96, 67, 0) 0%, rgba(171, 171, 171, 0) 100%)"></div>
                    </a>
                </div>
            </div>
            @if ($cover)
                <div class="framer-1a7vln5" data-framer-name="Column" style="border-bottom-left-radius:0px;border-bottom-right-radius:0px;border-top-left-radius:0px;border-top-right-radius:0px">
                    <div class="framer-13iy0k6" data-framer-name="Image" style="border-bottom-left-radius:8px;border-bottom-right-radius:8px;border-top-left-radius:8px;border-top-right-radius:8px">
                        <div style="position:absolute;border-radius:inherit;corner-shape:inherit;top:0;right:0;bottom:0;left:0" data-framer-background-image-wrapper="true">
                            <img decoding="async" width="3840" height="2160" src="/images/{{ $cover }}" alt="{{ $case->title }}" style="display:block;width:100%;height:100%;border-radius:inherit;corner-shape:inherit;object-position:center;object-fit:cover">
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
{{-- mobile variant --}}
<div class="{{ $wrapMobile }}">
    <div class="{{ $containerClass }}" id="{{ $cardId }}-m"{!! $categoryAttr !!} style="{{ $revealStyle }}">
        <div class="framer-s0rTD framer-KElmw framer-RRxft framer-IYeHW framer-K5Gj4 framer-1laogdi framer-v-numzhv" data-framer-name="Case #{{ $index + 1 }} Mobile" style="background-color:{{ $bg }};max-width:100%;width:100%;border-bottom-left-radius:24px;border-bottom-right-radius:24px;border-top-left-radius:24px;border-top-right-radius:24px">
            <div class="framer-125r83h" data-framer-name="Card Content" style="border-bottom-left-radius:24px;border-bottom-right-radius:24px;border-top-left-radius:24px;border-top-right-radius:24px">
                <div class="framer-ve93da" data-framer-name="Card Headings" style="border-bottom-left-radius:24px;border-bottom-right-radius:24px;border-top-left-radius:24px;border-top-right-radius:24px">
                    @if ($case->category)
                        <span class="al-card-chip">{{ $case->category->name }}</span>
                    @endif
                    <div class="framer-8vf3ca" data-framer-component-type="RichTextContainer" style="--framer-link-text-color:rgb(0, 153, 255);--framer-link-text-decoration:underline;transform:none">
                        <h3 class="framer-text framer-styles-preset-12lj5ox" data-styles-preset="YckFIlg3V" dir="auto">{{ $case->title }}</h3>
                    </div>
                    @if ($description)
                        <div class="framer-7zf033" data-framer-component-type="RichTextContainer" style="--extracted-r6o4lv:var(--token-4ca7d748-6404-4dbd-82d7-1148c1e14e26, rgba(0, 0, 0, 0.5));--framer-link-text-color:rgb(0, 153, 255);--framer-link-text-decoration:underline;transform:none">
                            <p class="framer-text framer-styles-preset-6nfpdv" data-styles-preset="f3Dc0O4kS" dir="auto" style="--framer-text-color:var(--extracted-r6o4lv, var(--token-4ca7d748-6404-4dbd-82d7-1148c1e14e26, rgba(0, 0, 0, 0.5)))">{{ $description }}</p>
                        </div>
                    @endif
                </div>
                <div class="framer-1jz76g9-container">
                    <a class="framer-rWT0D framer-1kdqow9 framer-v-kstqyb framer-v8m4um" data-border="true" data-highlight="true" href="/cases/{{ $case->slug }}" tabindex="0" style="--border-bottom-width:1px;--border-color:rgba(255, 255, 255, 0.05);--border-left-width:1px;--border-right-width:1px;--border-style:solid;--border-top-width:1px;background:linear-gradient(180deg, rgb(39, 27, 27) 0%, rgb(30, 21, 21) 100%);background-color:rgba(0, 0, 0, 0);border-bottom-left-radius:37px;border-bottom-right-radius:37px;border-top-left-radius:37px;border-top-right-radius:37px;box-shadow:inset 0px -1px 0px 0px rgba(47, 43, 67, 0.1), 0px 1px 3px 0px rgba(47, 43, 67, 0.1);opacity:1">
                    <div class="framer-s2gq36" data-framer-name="Container">
                            <div class="framer-1t6fokv" data-framer-name="Label" data-framer-component-type="RichTextContainer" style="justify-content:center;--extracted-r6o4lv:rgb(255, 255, 255);transform:none">
                                <p dir="auto" class="framer-text" style="--font-selector:RlM7U2F0b3NoaS1tZWRpdW0=;--framer-font-family:&quot;Satoshi&quot;, &quot;Satoshi Placeholder&quot;, sans-serif;--framer-font-weight:500;--framer-letter-spacing:-0.16px;--framer-line-height:24px;--framer-text-alignment:center;--framer-text-color:var(--extracted-r6o4lv, rgb(255, 255, 255));--framer-text-transform:capitalize">View case study</p>
                            </div>
                        </div>
                        <div class="framer-5q7fgh" style="background:radial-gradient(3.7744% 5.6000000000000005% at 50% 100%, rgba(77, 96, 67, 0) 0%, rgba(171, 171, 171, 0) 100%)"></div>
                    </a>
                </div>
            </div>
            @if ($cover)
                <div class="framer-1a7vln5" data-framer-name="Column" style="border-bottom-left-radius:24px;border-bottom-right-radius:24px;border-top-left-radius:24px;border-top-right-radius:24px">
                    <div class="framer-13iy0k6" data-framer-name="Image" style="border-bottom-left-radius:8px;border-bottom-right-radius:8px;border-top-left-radius:8px;border-top-right-radius:8px">
                        <div style="position:absolute;border-radius:inherit;corner-shape:inherit;top:0;right:0;bottom:0;left:0" data-framer-background-image-wrapper="true">
                            <img decoding="async" width="3840" height="2160" src="/images/{{ $cover }}" alt="{{ $case->title }}" style="display:block;width:100%;height:100%;border-radius:inherit;corner-shape:inherit;object-position:center;object-fit:cover">
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>