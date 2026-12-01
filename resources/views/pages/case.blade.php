@extends('layouts.app')

@section('title', $caseStudy->title.' — Muhammad Ali, Product Designer')
@section('meta_description', trim($caseStudy->subtitle ?: ($caseStudy->excerpt ?: 'A UX/UI case study by Muhammad Ali.')))
@section('og_title', $caseStudy->title.' — Muhammad Ali')
@section('og_description', trim($caseStudy->subtitle ?: ($caseStudy->excerpt ?: 'A UX/UI case study by Muhammad Ali.')))
@section('og_image', $caseStudy->cover_image ? '/images/'.$caseStudy->cover_image : '')
@section('canonical', 'https://muhammadali.dev/cases/'.$caseStudy->slug)

@section('styles')
<link rel="stylesheet" href="{{ asset('css/athos-case-carousel.css') }}">
<style>
    :root {
        --al-bg: #F9F8F5;
        --al-ink: rgb(30, 21, 21);
        --al-muted: rgba(30, 21, 21, 0.55);
        --al-line: rgba(30, 21, 21, 0.10);
        --al-yellow: rgb(255, 209, 61);
        --al-cream: #FAF9F6;
        --al-pill: linear-gradient(99deg, rgb(31, 21, 21) 0%, rgb(30, 21, 21) 100%);
    }

    * { box-sizing: border-box; }

    .cs-page {
        background: var(--al-bg);
        color: var(--al-ink);
        font-family: 'Satoshi', 'Hanken Grotesk', sans-serif;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        margin: 0;
        overflow-x: clip;
        -webkit-font-smoothing: antialiased;
    }

    .cs-wrap {
        width: 100%;
        max-width: 1100px;
        margin-inline: auto;
        padding-inline: clamp(16px, 4vw, 32px);
    }

    /* ---------- nav ---------- */
    .cs-nav {
        position: sticky;
        top: 0;
        z-index: 50;
        background: rgba(249, 248, 245, 0.85);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border-bottom: 1px solid var(--al-line);
    }

    .cs-nav__inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding-block: 16px;
    }

    .cs-brand {
        font-weight: 700;
        font-size: 17px;
        letter-spacing: -0.02em;
        text-decoration: none;
        color: var(--al-ink);
        white-space: nowrap;
    }

    .cs-nav__links {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .cs-nav__link {
        text-decoration: none;
        color: var(--al-muted);
        font-size: 14px;
        font-weight: 500;
        padding: 8px 14px;
        border-radius: 100px;
        transition: color 0.2s ease, background-color 0.2s ease;
        white-space: nowrap;
    }

    .cs-nav__link:hover { color: var(--al-ink); background: rgba(30, 21, 21, 0.05); }

    .cs-nav__cta {
        text-decoration: none;
        background: var(--al-pill);
        color: var(--al-cream);
        font-size: 14px;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 100px;
        box-shadow: 0 2px 10px rgba(30, 21, 21, 0.18);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        white-space: nowrap;
    }

    .cs-nav__cta:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(30, 21, 21, 0.24); }

    /* ---------- hero ---------- */
    .cs-hero {
        padding-block: clamp(48px, 9vw, 96px) clamp(40px, 7vw, 72px);
        text-align: center;
    }

    .cs-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: var(--al-muted);
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 28px;
        transition: color 0.2s ease;
    }

    .cs-back:hover { color: var(--al-ink); }

    .cs-category {
        display: inline-block;
        background: var(--al-yellow);
        color: var(--al-ink);
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        padding: 8px 16px;
        border-radius: 100px;
        margin-bottom: 24px;
    }

    .cs-title {
        font-size: clamp(2rem, 5vw, 3.4rem);
        font-weight: 700;
        letter-spacing: -0.025em;
        line-height: 1.05;
        margin: 0 auto 20px;
        max-width: 900px;
    }

    .cs-subtitle {
        color: var(--al-muted);
        font-size: clamp(1rem, 2vw, 1.15rem);
        line-height: 1.6;
        max-width: 640px;
        margin: 0 auto;
    }

    /* ---------- media ---------- */
    .cs-media {
        border-radius: 32px;
        overflow: hidden;
        box-shadow: 0 24px 60px -24px rgba(30, 21, 21, 0.35);
        background: #EDEAE2;
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 10;
    }

    .cs-media img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: inherit;
    }

    /* ---------- body / facts ---------- */
    .cs-body {
        padding-block: clamp(48px, 8vw, 80px) 16px;
        font-size: clamp(1rem, 1.4vw, 1.1rem);
        line-height: 1.7;
        color: var(--al-ink);
    }

    .cs-body > p { margin: 0 0 20px; max-width: 720px; }
    .cs-body > h2, .cs-body > h3 { letter-spacing: -0.02em; margin: 40px 0 14px; }
    .cs-body ul { max-width: 720px; padding-left: 22px; }
    .cs-body li { margin-bottom: 10px; }

    /* ---------- image sections (own carousel per group) ---------- */
    .al-section {
        padding-block: 8px 40px;
    }

    .al-section--left,
    .al-section--right {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: clamp(20px, 4vw, 56px);
        align-items: center;
    }

    .al-section--left .al-section__media { order: 1; }
    .al-section--left .al-section__text { order: 2; }
    .al-section--right .al-section__media { order: 2; }
    .al-section--right .al-section__text { order: 1; }

    .al-section__heading {
        font-size: clamp(1.3rem, 2.4vw, 1.7rem);
        letter-spacing: -0.02em;
        margin: 0 0 12px;
    }

    .al-section__desc {
        color: var(--al-muted);
        font-size: clamp(0.98rem, 1.3vw, 1.05rem);
        line-height: 1.65;
        margin: 0;
    }

    .al-section--full .al-section__heading {
        margin: 0 0 16px;
        max-width: 720px;
    }

    .al-section--full .al-section__desc {
        margin-top: 14px;
        max-width: 720px;
    }

    /* ---------- CTA ---------- */
    .cs-cta {
        text-align: center;
        padding-block: clamp(64px, 10vw, 110px);
    }

    .cs-cta h2 {
        font-size: clamp(1.6rem, 3.4vw, 2.4rem);
        letter-spacing: -0.025em;
        margin: 0 0 12px;
    }

    .cs-cta p { color: var(--al-muted); margin: 0 0 30px; font-size: 1.05rem; }

    .cs-cta__actions { display: flex; justify-content: center; gap: 14px; flex-wrap: wrap; }

    .cs-btn {
        display: inline-block;
        text-decoration: none;
        background: var(--al-pill);
        color: var(--al-cream);
        font-size: 15px;
        font-weight: 600;
        padding: 15px 30px;
        border-radius: 100px;
        box-shadow: 0 4px 18px rgba(30, 21, 21, 0.22);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .cs-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 24px rgba(30, 21, 21, 0.3); }

    .cs-btn--ghost {
        background: transparent;
        color: var(--al-ink);
        border: 1px solid rgba(30, 21, 21, 0.22);
        box-shadow: none;
    }

    .cs-btn--ghost:hover { box-shadow: none; border-color: var(--al-ink); }

    /* ---------- footer ---------- */
    .cs-footer {
        background: rgb(30, 21, 21);
        color: rgba(250, 249, 246, 0.85);
        margin-top: auto;
        padding-block: clamp(40px, 7vw, 64px);
    }

    .cs-footer__inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .cs-footer__credit {
        font-size: 14px;
        color: rgba(250, 249, 246, 0.55);
        margin: 0;
    }

    .cs-footer__credit a {
        color: rgb(209, 234, 250);
        text-decoration: none;
    }

    .cs-footer__credit a:hover { text-decoration: underline; }

    .cs-socials { display: flex; gap: 10px; flex-wrap: wrap; }

    .cs-social {
        display: inline-flex;
        align-items: center;
        padding: 8px 16px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 100px;
        color: var(--al-cream);
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        transition: background-color 0.2s ease, border-color 0.2s ease;
        white-space: nowrap;
    }

    .cs-social:hover { background: rgba(255, 255, 255, 0.08); border-color: rgba(255, 255, 255, 0.4); }

    /* ---------- responsive ---------- */
    @media (max-width: 809.98px) {
        .cs-media { aspect-ratio: 4 / 3; border-radius: 24px; }
        .cs-nav__link { padding: 6px 10px; font-size: 13px; }
        .cs-nav__cta { padding: 9px 16px; font-size: 13px; }
        .al-section--left,
        .al-section--right {
            grid-template-columns: 1fr;
            gap: 18px;
        }
        .al-section--left .al-section__media,
        .al-section--right .al-section__media { order: 1; }
        .al-section--left .al-section__text,
        .al-section--right .al-section__text { order: 2; }
    }
</style>
@endsection

@section('content')
<div class="cs-page">
    <nav class="cs-nav">
        <div class="cs-wrap cs-nav__inner">
            <a class="cs-brand" href="{{ route('home') }}">Muhammad Ali</a>
            <div class="cs-nav__links">
                <a class="cs-nav__link" href="{{ route('cases.index') }}">Case Studies</a>
                <a class="cs-nav__link" href="{{ route('home').'#experience' }}">Experience</a>
                <a class="cs-nav__link" href="{{ route('home').'#faq' }}">FAQ</a>
                <a class="cs-nav__cta" href="{{ route('profile') }}">Get in touch</a>
            </div>
        </div>
    </nav>

    <main class="cs-wrap">
        <section class="cs-hero">
            <a class="cs-back" href="{{ route('cases.index') }}" aria-label="Back to all case studies">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6" /></svg>
                All case studies
            </a>
            @if ($caseStudy->category)
                <span class="cs-category">{{ $caseStudy->category->name }}</span>
            @endif
            <h1 class="cs-title">{{ $caseStudy->title }}</h1>
            @if ($caseStudy->subtitle)
                <p class="cs-subtitle">{{ $caseStudy->subtitle }}</p>
            @endif
        </section>

        @php($leadImages = $caseStudy->images)
        @if ($leadImages->count() > 0)
            <section class="cs-wrap" style="padding-inline:0">
                @include('components.case-study-images', ['images' => $leadImages, 'slotClass' => 'cs-media', 'id' => 'case-lead'])
            </section>
        @elseif ($caseStudy->cover_image)
            <section class="cs-wrap" style="padding-inline:0">
                <div class="cs-media">
                    <img src="/images/{{ $caseStudy->cover_image }}" alt="{{ $caseStudy->title }} — project preview" loading="eager">
                </div>
            </section>
        @endif

        @if ($caseStudy->body)
            <section class="cs-body">
                {!! $caseStudy->body !!}
            </section>
        @endif

        {{-- Each image section renders as its own carousel at its position. --}}
        @foreach ($caseStudy->imageSections as $index => $section)
            @php($images = $section->images)
            @continue($images->isEmpty())
            <section class="al-section al-section--{{ $section->position ?: 'full' }}" aria-label="{{ $section->heading ?: 'Image section' }}">
                @if (($section->position ?: 'full') !== 'full')
                    <div class="al-section__media">
                        @include('components.case-study-images', ['images' => $images, 'slotClass' => 'cs-media', 'id' => 'case-section-'.$loop->index])
                    </div>
                    <div class="al-section__text">
                        @if ($section->heading)
                            <h2 class="al-section__heading">{{ $section->heading }}</h2>
                        @endif
                        @if ($section->description)
                            <p class="al-section__desc">{{ $section->description }}</p>
                        @endif
                    </div>
                @else
                    <div class="al-section__media al-section__media--full">
                        @if ($section->heading)
                            <h2 class="al-section__heading">{{ $section->heading }}</h2>
                        @endif
                        @include('components.case-study-images', ['images' => $images, 'slotClass' => 'cs-media', 'id' => 'case-section-'.$loop->index])
                        @if ($section->description)
                            <p class="al-section__desc">{{ $section->description }}</p>
                        @endif
                    </div>
                @endif
            </section>
        @endforeach

        <section class="cs-cta">
            <h2>Have a similar project?</h2>
            <p>Let's talk about how a clearer experience can lift your product.</p>
            <div class="cs-cta__actions">
                <a class="cs-btn" href="{{ route('profile') }}">Start a project</a>
                @if ($profile?->email)
                    <a class="cs-btn cs-btn--ghost" href="mailto:{{ $profile->email }}">Email me</a>
                @endif
            </div>
        </section>
    </main>

    <footer class="cs-footer">
        <div class="cs-wrap cs-footer__inner">
            <p class="cs-footer__credit">© 2025. Designed by Muhammad Ali</p>
            <div class="cs-socials">
                @if($profile?->linkedin_url)<a class="cs-social" href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener">LinkedIn</a>@endif
                @if($profile?->behance_url)<a class="cs-social" href="{{ $profile->behance_url }}" target="_blank" rel="noopener">Behance</a>@endif
                @if($profile?->dribbble_url)<a class="cs-social" href="{{ $profile->dribbble_url }}" target="_blank" rel="noopener">Dribbble</a>@endif
                @if($profile?->whatsapp_url)<a class="cs-social" href="{{ $profile->whatsapp_url }}" target="_blank" rel="noopener">WhatsApp</a>@endif
                @if($profile?->email)<a class="cs-social" href="mailto:{{ $profile->email }}">Email</a>@endif
            </div>
        </div>
    </footer>
</div>
@endsection