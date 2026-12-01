{{--
    Case study image group / carousel.

    Renders a case study's CMS-managed images. A single image is shown exactly
    like the original static design; two or more images render as an animated,
    responsive carousel with previous/next controls, dots, keyboard support and
    swipe. An empty set renders nothing — the template never falls back to a
    hard-coded image.

    Variables:
    - $images: iterable of \App\Models\CaseStudyImage (optional, defaults to [])
    - $slotClass: CSS class for the media slot (optional)
    - $id: id for the carousel element when there is more than one on a page
--}}
@php
    $images = $images ?? collect();
    $count = is_countable($images) ? count($images) : $images->count();
    $slotClass = $slotClass ?? 'framer-1m9bngp';
    $id = $id ?? 'case-images';
@endphp
@if ($count === 1)
    @php($image = $images->first())
    <div class="{{ $slotClass }}" data-framer-name="Image">
        <div style="position:absolute;border-radius:inherit;corner-shape:inherit;top:0;right:0;bottom:0;left:0" data-framer-background-image-wrapper="true">
            <img decoding="async" src="{{ $image->url }}" alt="{{ $image->caption ?: 'Case study image' }}" style="display:block;width:100%;height:100%;border-radius:inherit;corner-shape:inherit;object-position:center;object-fit:cover">
        </div>
    </div>
@elseif ($count > 1)
    <div class="{{ $slotClass }} case-carousel" id="{{ $id }}" data-case-carousel data-case-carousel-current="0" tabindex="0" role="group" aria-roledescription="carousel" aria-label="Case study images">
        <div class="case-carousel__slides" data-case-carousel-slides aria-live="polite">
            @foreach ($images as $index => $image)
                <div class="case-carousel__slide{{ $index === 0 ? ' is-active' : '' }}" data-case-carousel-slide role="group" aria-roledescription="slide" aria-label="Image {{ $index + 1 }} of {{ $count }}"{{ $index === 0 ? '' : ' aria-hidden="true"' }} data-case-carousel-active="{{ $index === 0 ? 'true' : 'false' }}">
                    <div style="position:absolute;border-radius:inherit;corner-shape:inherit;top:0;right:0;bottom:0;left:0" data-framer-background-image-wrapper="true">
                        <img decoding="async" src="{{ $image->url }}" alt="{{ $image->caption ?: 'Case study image '.($index + 1) }}" style="display:block;width:100%;height:100%;border-radius:inherit;corner-shape:inherit;object-position:center;object-fit:cover">
                    </div>
                </div>
            @endforeach
        </div>
        <button type="button" class="case-carousel__arrow case-carousel__arrow--prev" data-case-carousel-prev aria-label="Previous image">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6" /></svg>
        </button>
        <button type="button" class="case-carousel__arrow case-carousel__arrow--next" data-case-carousel-next aria-label="Next image">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6" /></svg>
        </button>
        <div class="case-carousel__dots" data-case-carousel-dots>
            @foreach ($images as $index => $image)
                <button type="button" class="case-carousel__dot{{ $index === 0 ? ' is-active' : '' }}" data-case-carousel-dot="{{ $index }}" aria-label="Go to image {{ $index + 1 }}"{{ $index === 0 ? ' aria-current="true"' : '' }}></button>
            @endforeach
        </div>
    </div>
@endif