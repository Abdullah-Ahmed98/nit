@extends('layouts.app')

@section('title', 'Muhammad Ali — Framer Pro Expert & Product Designer')
@section('meta_description', 'Profile of Muhammad Ali, a Framer Pro Expert and Product Designer with over a decade of experience helping founders build exceptional websites and digital products.')
@section('og_title', 'Muhammad Ali — Framer Pro Expert & Product Designer')
@section('og_description', 'Profile and portfolio of Muhammad Ali, Product Designer and Framer Pro Expert.')
@section('og_image', $profile?->image ? '/images/'.$profile->image : '')
@section('canonical', 'https://muhammadali.dev/profile')

@section('styles')
<style>
    :root {
        --pf-bg: #F9F8F5;
        --pf-ink: rgb(30, 21, 21);
        --pf-muted: rgba(30, 21, 21, 0.55);
        --pf-line: rgba(30, 21, 21, 0.10);
        --pf-yellow: rgb(255, 209, 61);
        --pf-cream: #FAF9F6;
        --pf-pill: linear-gradient(99deg, rgb(31, 21, 21) 0%, rgb(30, 21, 21) 100%);
    }

    * { box-sizing: border-box; }

    .pf-page {
        background: var(--pf-bg);
        color: var(--pf-ink);
        font-family: 'Satoshi', 'Hanken Grotesk', sans-serif;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        margin: 0;
        overflow-x: clip;
        -webkit-font-smoothing: antialiased;
    }

    .pf-wrap {
        width: 100%;
        max-width: 1100px;
        margin-inline: auto;
        padding-inline: clamp(16px, 4vw, 32px);
    }

    /* ---------- nav ---------- */
    .pf-nav {
        position: sticky;
        top: 0;
        z-index: 50;
        background: rgba(249, 248, 245, 0.85);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border-bottom: 1px solid var(--pf-line);
    }

    .pf-nav__inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding-block: 16px;
    }

    .pf-brand {
        font-weight: 700;
        font-size: 17px;
        letter-spacing: -0.02em;
        text-decoration: none;
        color: var(--pf-ink);
        white-space: nowrap;
    }

    .pf-nav__links {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .pf-nav__link {
        text-decoration: none;
        color: var(--pf-muted);
        font-size: 14px;
        font-weight: 500;
        padding: 8px 14px;
        border-radius: 100px;
        transition: color 0.2s ease, background-color 0.2s ease;
        white-space: nowrap;
    }

    .pf-nav__link:hover { color: var(--pf-ink); background: rgba(30, 21, 21, 0.05); }

    .pf-nav__cta {
        text-decoration: none;
        background: var(--pf-pill);
        color: var(--pf-cream);
        font-size: 14px;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 100px;
        box-shadow: 0 2px 10px rgba(30, 21, 21, 0.18);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        white-space: nowrap;
    }

    .pf-nav__cta:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(30, 21, 21, 0.24); }

    /* ---------- hero ---------- */
    .pf-hero {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: clamp(32px, 6vw, 72px);
        align-items: center;
        padding-block: clamp(56px, 10vw, 120px) clamp(48px, 8vw, 88px);
    }

    .pf-portrait {
        position: relative;
        width: 100%;
        height: auto;
        aspect-ratio: 1 / 1;
    }

    .pf-portrait::before {
        content: '';
        position: absolute;
        inset: -20px;
        background: var(--pf-yellow);
        border-radius: 36px;
        transform: rotate(-4deg);
        z-index: 0;
    }

    .pf-portrait__img {
        position: relative;
        z-index: 1;
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 28px;
        box-shadow: 0 24px 60px -24px rgba(30, 21, 21, 0.4);
    }

    .pf-hero__name {
        font-size: clamp(2.2rem, 5.4vw, 3.8rem);
        font-weight: 700;
        letter-spacing: -0.03em;
        line-height: 1.02;
        margin: 0 0 12px;
    }

    .pf-hero__headline {
        color: var(--pf-muted);
        font-size: clamp(1.05rem, 2vw, 1.3rem);
        font-weight: 600;
        margin: 0 0 20px;
    }

    .pf-hero__desc {
        color: var(--pf-muted);
        font-size: 1.05rem;
        line-height: 1.7;
        max-width: 560px;
        margin: 0 0 28px;
    }

    .pf-hero__actions {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .pf-btn {
        display: inline-block;
        text-decoration: none;
        background: var(--pf-pill);
        color: var(--pf-cream);
        font-size: 15px;
        font-weight: 600;
        padding: 15px 30px;
        border-radius: 100px;
        box-shadow: 0 4px 18px rgba(30, 21, 21, 0.22);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .pf-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 24px rgba(30, 21, 21, 0.3); }

    .pf-btn--ghost {
        background: #fff;
        color: var(--pf-ink);
        border: 1px solid rgba(30, 21, 21, 0.22);
        box-shadow: none;
    }

    .pf-btn--ghost:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(30, 21, 21, 0.14); border-color: rgba(30, 21, 21, 0.45); }

    /* ---------- socials ---------- */
    .pf-socials { display: flex; gap: 10px; flex-wrap: wrap; }

    .pf-social {
        display: inline-flex;
        align-items: center;
        padding: 9px 18px;
        border: 1px solid var(--pf-line);
        border-radius: 100px;
        color: var(--pf-ink);
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        transition: border-color 0.2s ease, background-color 0.2s ease, transform 0.2s ease;
        white-space: nowrap;
    }

    .pf-social:hover { border-color: rgba(30, 21, 21, 0.4); background: rgba(30, 21, 21, 0.04); transform: translateY(-1px); }

    /* ---------- sections ---------- */
    .pf-section {
        padding-block: clamp(48px, 8vw, 80px);
        border-top: 1px solid var(--pf-line);
    }

    .pf-section__title {
        font-size: clamp(1.4rem, 3vw, 2rem);
        letter-spacing: -0.025em;
        margin: 0 0 clamp(24px, 4vw, 40px);
    }

    /* experience list */
    .pf-experience {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }

    .pf-exp {
        border: 1px solid var(--pf-line);
        border-radius: 24px;
        padding: 24px 26px;
        background: rgba(255, 255, 255, 0.5);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .pf-exp:hover { transform: translateY(-2px); box-shadow: 0 12px 34px -18px rgba(30, 21, 21, 0.3); }

    .pf-exp__role { font-size: 17px; font-weight: 700; letter-spacing: -0.01em; margin: 0 0 4px; }
    .pf-exp__company { font-size: 14px; font-weight: 500; margin: 0 0 10px; }
    .pf-exp__period {
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: var(--pf-muted);
        margin: 0;
    }

    /* skills chips */
    .pf-skills { display: flex; flex-wrap: wrap; gap: 12px; }

    .pf-skill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(30, 21, 21, 0.05);
        border: 1px solid var(--pf-line);
        border-radius: 100px;
        padding: 12px 22px;
        font-size: 15px;
        font-weight: 500;
        transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .pf-skill:hover { background: rgba(30, 21, 21, 0.09); transform: translateY(-1px); }

    .pf-skill::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--pf-yellow);
    }

    /* ---------- CTA ---------- */
    .pf-cta {
        text-align: center;
        padding-block: clamp(64px, 10vw, 110px);
        border-top: 1px solid var(--pf-line);
    }

    .pf-cta h2 {
        font-size: clamp(1.6rem, 3.4vw, 2.4rem);
        letter-spacing: -0.025em;
        margin: 0 0 12px;
    }

    .pf-cta p { color: var(--pf-muted); margin: 0 0 30px; font-size: 1.05rem; }

    /* ---------- footer ---------- */
    .pf-footer {
        background: rgb(30, 21, 21);
        color: rgba(250, 249, 246, 0.85);
        margin-top: auto;
        padding-block: clamp(40px, 7vw, 64px);
    }

    .pf-footer__inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .pf-footer__credit {
        font-size: 14px;
        color: rgba(250, 249, 246, 0.55);
        margin: 0;
    }

    .pf-footer__credit a { color: rgb(209, 234, 250); text-decoration: none; }
    .pf-footer__credit a:hover { text-decoration: underline; }

    .pf-footer .pf-social {
        border-color: rgba(255, 255, 255, 0.18);
        color: var(--pf-cream);
    }

    .pf-footer .pf-social:hover { background: rgba(255, 255, 255, 0.08); border-color: rgba(255, 255, 255, 0.4); }

    /* ---------- responsive ---------- */
    @media (max-width: 809.98px) {
        .pf-hero { grid-template-columns: 1fr; gap: 40px; }
        .pf-portrait { max-width: 320px; }
        .pf-portrait::before { inset: -10px; }
        .pf-experience { grid-template-columns: 1fr; }
        .pf-nav__link { padding: 6px 10px; font-size: 13px; }
        .pf-nav__cta { padding: 9px 16px; font-size: 13px; }
    }
</style>
@endsection

@section('content')
<div class="pf-page">
    <nav class="pf-nav">
        <div class="pf-wrap pf-nav__inner">
            <a class="pf-brand" href="/">Muhammad Ali</a>
            <div class="pf-nav__links">
                <a class="pf-nav__link" href="/cases">Case Studies</a>
                <a class="pf-nav__link" href="/#experience">Experience</a>
                <a class="pf-nav__link" href="/#faq">FAQ</a>
                <a class="pf-nav__cta" href="{{ route('profile') }}">Get in touch</a>
            </div>
        </div>
    </nav>

    <main class="pf-wrap">
        <section class="pf-hero">
            <div class="pf-portrait">
                <img class="pf-portrait__img"
                     src="{{ ($profile?->image ? asset('images/'.$profile->image) : 'data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==') }}"
                     alt="Portrait of {{ $profile?->name ?: 'Muhammad Ali' }}"
                     loading="eager">
            </div>
            <div class="pf-hero__info">
                <h1 class="pf-hero__name">{{ $profile?->name ?: 'Muhammad Ali' }}</h1>
                <p class="pf-hero__headline">{{ $profile?->headline ?: 'Framer Pro Expert & Product Designer' }}</p>
                <p class="pf-hero__desc">{{ $profile?->description ?: 'Product designer and Framer Pro Expert focused on turning ambitious ideas into polished, high-converting websites and digital products.' }}</p>
                <div class="pf-hero__actions">
                    <a class="pf-btn" href="mailto:{{ $profile?->email ?: 'contact@muhammadali.dev' }}">Get in touch</a>
                    @if($profile?->cv)
                        <a class="pf-btn pf-btn--ghost" href="{{ route('profile.cv') }}" target="_blank" rel="noopener">Get my resume</a>
                    @endif
                </div>
                <div class="pf-socials">
                    @if($profile?->linkedin_url)<a class="pf-social" href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener">LinkedIn</a>@endif
                    @if($profile?->behance_url)<a class="pf-social" href="{{ $profile->behance_url }}" target="_blank" rel="noopener">Behance</a>@endif
                    @if($profile?->dribbble_url)<a class="pf-social" href="{{ $profile->dribbble_url }}" target="_blank" rel="noopener">Dribbble</a>@endif
                    @if($profile?->whatsapp_url)<a class="pf-social" href="{{ $profile->whatsapp_url }}" target="_blank" rel="noopener">WhatsApp</a>@endif
                    @if($profile?->email)<a class="pf-social" href="mailto:{{ $profile->email }}">Email</a>@endif
                </div>
            </div>
        </section>

        @if (($experiences ?? collect())->count() > 0)
            <section class="pf-section" id="experience">
                <h2 class="pf-section__title">Experience</h2>
                <div class="pf-experience">
                    @foreach ($experiences as $experience)
                        <article class="pf-exp">
                            <h3 class="pf-exp__role">{{ $experience->role }}</h3>
                            <p class="pf-exp__company">{{ $experience->company }}</p>
                            <p class="pf-exp__period">{{ $experience->period }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        @if (($skills ?? collect())->count() > 0)
            <section class="pf-section" id="skills">
                <h2 class="pf-section__title">Skills</h2>
                <div class="pf-skills">
                    @foreach ($skills as $skill)
                        <span class="pf-skill">{{ $skill->name }}</span>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="pf-cta">
            <h2>Let's build something great together.</h2>
            <p>I'm currently available for select projects and collaborations.</p>
            <a class="pf-btn" href="mailto:{{ $profile?->email ?: 'contact@muhammadali.dev' }}">Start a project</a>
        </section>
    </main>

    <footer class="pf-footer">
        <div class="pf-wrap pf-footer__inner">
            <p class="pf-footer__credit">© 2025. Designed by Muhammad Ali</p>
            <div class="pf-socials">
                @if($profile?->linkedin_url)<a class="pf-social" href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener">LinkedIn</a>@endif
                @if($profile?->behance_url)<a class="pf-social" href="{{ $profile->behance_url }}" target="_blank" rel="noopener">Behance</a>@endif
                @if($profile?->dribbble_url)<a class="pf-social" href="{{ $profile->dribbble_url }}" target="_blank" rel="noopener">Dribbble</a>@endif
                @if($profile?->whatsapp_url)<a class="pf-social" href="{{ $profile->whatsapp_url }}" target="_blank" rel="noopener">WhatsApp</a>@endif
                @if($profile?->email)<a class="pf-social" href="mailto:{{ $profile->email }}">Email</a>@endif
            </div>
        </div>
    </footer>
</div>
@endsection