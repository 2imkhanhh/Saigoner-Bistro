@extends('layouts.app')

@section('title', ($siteSettings['site_name'] ?? 'Saigoner Bistro') . ' - Vietnamesisk Restaurant i København Ø')

@php
    $hero = $sections['hero'] ?? null;
    $about = $sections['about'] ?? null;
    $kitchen = $sections['kitchen_highlight'] ?? null;
    $spirit = $sections['spirit_chef'] ?? null;
    $reviewsHeader = $sections['reviews_header'] ?? null;
    $cta = $sections['cta'] ?? null;

    $heroTitle = $hero?->title ?? 'Oplev Saigons farverige smage i hjertet af København';
    $highlightWord = $hero?->extra_data['highlight_word'] ?? 'Saigons';
    $escapedTitle = e($heroTitle);
    if ($highlightWord !== '' && str_contains($heroTitle, $highlightWord)) {
        $escapedWord = e($highlightWord);
        $escapedTitle = str_replace(
            $escapedWord,
            '<span class="sb-text-crimson fst-italic">' . $escapedWord . '</span>',
            $escapedTitle,
        );
    }

    $aboutParagraphs = $about?->body ? preg_split('/\R{2,}/', trim($about->body)) : [];
@endphp

@section('content')
    <!-- 1. Indochine Editorial Hero -->
    <section class="sb-hero sb-pattern-tile">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 reveal-up">
                    <h1 class="sb-hero-title mb-4">{!! $escapedTitle !!}</h1>

                    @if ($hero?->subtitle)
                        <p class="lead mb-4" style="color: var(--sb-ink-muted); max-width: 520px;">
                            {{ $hero->subtitle }}
                        </p>
                    @endif

                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ $siteSettings['booking_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                            class="btn btn-sb-coral btn-lg">
                            <i class="bi bi-calendar2-check me-2"></i>{{ $hero?->cta_text ?? 'Book bord' }}
                        </a>
                        <a href="{{ route('menu') }}" class="btn btn-sb-outline btn-lg">
                            {{ $hero?->extra_data['secondary_cta_text'] ?? 'Se menukort' }} <i
                                class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-6 reveal-up">
                    <div class="sb-hero-collage">
                        <div class="sb-heritage-stamp">
                            <span class="text-uppercase fw-semibold"
                                style="font-size: 0.6rem; letter-spacing: 0.16em; opacity: 0.92;">{{ $hero?->extra_data['stamp_top'] ?? 'Sàigòner' }}</span>
                            <span
                                class="font-display fst-italic lh-1 mt-1" style="font-size: 1.38rem; font-weight: 600;">{{ $hero?->extra_data['stamp_mid'] ?? 'Xin Chào' }}</span>
                        </div>

                        <div class="sb-hero-arch">
                            <div class="sb-hero-arch-inner">
                                <img src="{{ asset($hero?->image_path ?? 'images/gallery/hero-dish.jpg') }}"
                                    alt="{{ $siteSettings['site_name'] ?? 'Saigoner Bistro' }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Heritage Story + Staggered Saigon Gallery -->
    <section class="sb-section sb-section-soft border-top" style="border-color: var(--sb-gold-soft) !important;">
        <div class="container">
            <div class="row g-4 g-xl-5 align-items-center">
                <div class="col-lg-5 reveal-up">
                    <div class="sb-menu-frame">
                        <span class="sb-corner sb-corner--tl"></span>
                        <span class="sb-corner sb-corner--tr"></span>
                        <span class="sb-corner sb-corner--bl"></span>
                        <span class="sb-corner sb-corner--br"></span>

                        @if ($about?->eyebrow)
                            <span class="sb-eyebrow mb-3">{{ $about->eyebrow }}</span>
                        @endif
                        <h2 class="h2 mb-3">{{ $about?->title }}</h2>
                        <div class="sb-divider mb-4"></div>

                        @if ($about?->subtitle)
                            <p class="fw-semibold mb-3 sb-text-crimson" style="font-size: 0.96rem;">{{ $about->subtitle }}</p>
                        @endif

                        @foreach ($aboutParagraphs as $paragraph)
                            <p class="{{ $loop->first ? 'sb-dropcap' : '' }}" style="color: var(--sb-ink-muted); font-size: 0.95rem;">
                                {{ $paragraph }}</p>
                        @endforeach

                        <div class="pt-3 mt-4 border-top d-flex align-items-center justify-content-between"
                            style="border-color: var(--sb-gold-soft) !important;">
                            <span
                                class="font-display fst-italic sb-text-crimson" style="font-size: 1.38rem; font-weight: 600;">{{ $about?->extra_data['signature'] ?? 'Velbekomme – Xin chào' }}</span>
                            <span class="text-uppercase fw-semibold"
                                style="font-size: 0.72rem; letter-spacing: 0.14em; color: var(--sb-gold);">{{ $about?->extra_data['location_tag'] ?? 'København Ø' }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 reveal-up">
                    <div class="row g-3">
                        @foreach ($aboutGallery as $photo)
                            <div class="col-6 col-md-4">
                                <div class="sb-photo-tile" style="aspect-ratio: 4/4.6;"
                                    data-lightbox-src="{{ asset($photo->image_path) }}"
                                    data-lightbox-caption="{{ $photo->caption ?? 'Saigoner Bistro' }}">
                                    <img src="{{ asset($photo->image_path) }}"
                                        alt="{{ $photo->caption ?? 'Saigoner Bistro' }}" loading="lazy">
                                    <div class="sb-photo-tile-overlay">
                                        <span class="small fw-medium">Se billede</span>
                                        <i class="bi bi-arrows-fullscreen"></i>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Signature Tasting Menu Highlight -->
    <section class="sb-section sb-pattern-tile border-top border-bottom"
        style="border-color: var(--sb-gold-soft) !important;">
        <div class="container">
            <div class="row g-4 g-xl-5 align-items-center">
                <div class="col-lg-5 reveal-up">
                    @if ($kitchenGallery->isNotEmpty())
                        @php($firstKitchen = $kitchenGallery->first())
                        <div class="sb-photo-tile" style="aspect-ratio: 16/11;"
                            data-lightbox-src="{{ asset($firstKitchen->image_path) }}"
                            data-lightbox-caption="{{ $firstKitchen->caption ?? 'Saigoner Bistro' }}">
                            <img src="{{ asset($firstKitchen->image_path) }}"
                                alt="{{ $firstKitchen->caption ?? 'Saigoner Bistro' }}" loading="lazy">
                            <div class="sb-photo-tile-overlay">
                                <span
                                    class="small fw-medium">{{ $firstKitchen->caption ?? 'Stemningen i bistroen' }}</span>
                                <i class="bi bi-arrows-fullscreen"></i>
                            </div>
                        </div>

                        @if ($kitchenGallery->count() > 1)
                            <div class="row g-3 mt-1">
                                @foreach ($kitchenGallery->slice(1) as $item)
                                    <div class="col-6">
                                        <div class="sb-photo-tile" style="aspect-ratio: 4/3.4;"
                                            data-lightbox-src="{{ asset($item->image_path) }}"
                                            data-lightbox-caption="{{ $item->caption ?? 'Saigoner Bistro' }}">
                                            <img src="{{ asset($item->image_path) }}"
                                                alt="{{ $item->caption ?? 'Saigoner Bistro' }}" loading="lazy">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @endif
                </div>

                <div class="col-lg-7 reveal-up">
                    <div class="sb-menu-frame">
                        <span class="sb-corner sb-corner--tl"></span>
                        <span class="sb-corner sb-corner--tr"></span>
                        <span class="sb-corner sb-corner--bl"></span>
                        <span class="sb-corner sb-corner--br"></span>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            @if ($kitchen?->eyebrow)
                                <span class="sb-eyebrow">{{ $kitchen->eyebrow }}</span>
                            @endif
                            @if ($kitchen?->subtitle)
                                <span class="font-display fw-semibold sb-text-crimson" style="font-size: 1.25rem;">{{ $kitchen->subtitle }}</span>
                            @endif
                        </div>
                        <h2 class="h2 mb-3">{{ $kitchen?->title }}</h2>

                        <div class="mb-4">
                            @foreach ($dishes as $dish)
                                <div class="sb-dish-row">
                                    <div>
                                        <div class="sb-dish-title">
                                            {{ $dish->name }}
                                            @if ($dish->price_text)
                                                <span class="sb-text-crimson ms-2" style="font-size: 1.05rem;">{{ $dish->price_text }}</span>
                                            @endif
                                        </div>
                                        @if ($dish->description)
                                            <div class="small" style="color: var(--sb-ink-muted); line-height: 1.6;">
                                                {{ $dish->description }}</div>
                                        @endif
                                    </div>
                                    <span class="sb-dish-tag">{{ $dish->category_tag }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="d-flex flex-wrap gap-3 pt-1">
                            <a href="{{ route('menu') }}" class="btn btn-sb-coral">
                                {{ $kitchen?->cta_text ?? 'Se hele menukortet' }} <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                            <a href="{{ route('takeaway') }}" class="btn btn-sb-outline">
                                {{ $kitchen?->extra_data['secondary_cta_text'] ?? 'Bestil Take Away' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Saigoner Spirit & Chef Son Pham -->
    <section class="sb-section sb-section-dark sb-pattern-dark">
        <div class="container">
            <div class="row g-4 g-xl-5 align-items-center">
                <div class="col-lg-7 reveal-up">
                    @if ($spirit?->eyebrow)
                        <span class="sb-eyebrow mb-3"
                            style="background-color: rgba(181,32,37,0.28); border-color: rgba(184,137,64,0.45); color: #ffdda6;">
                            {{ $spirit->eyebrow }}
                        </span>
                    @endif
                    <h2 class="sb-section-title mb-3">{{ $spirit?->title }}</h2>
                    @if ($spirit?->subtitle)
                        <p class="mb-4" style="color: rgba(255, 235, 204, 0.8); max-width: 600px;">{{ $spirit->subtitle }}</p>
                    @endif

                    <div class="row g-3">
                        @foreach ($traits as $trait)
                            <div class="col-sm-6">
                                <div class="sb-trait-card">
                                    <div class="sb-trait-head mb-2">
                                        <span class="sb-trait-num">{{ $trait->number_label }}</span>
                                        <span class="sb-trait-line" aria-hidden="true"></span>
                                    </div>
                                    <h6 class="mb-1 fw-semibold" style="color: var(--sb-bg); font-size: 0.96rem;">{{ $trait->title }}</h6>
                                    <p class="small mb-0" style="color: rgba(255, 235, 204, 0.74); line-height: 1.62;">
                                        {{ $trait->description }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-5 reveal-up">
                    <div class="p-2 rounded-4 border"
                        style="border-color: var(--sb-gold) !important; background: rgba(255,235,204,0.04);">
                        <div class="rounded-3 overflow-hidden" style="background: rgba(255,235,204,0.06);">
                            <img src="{{ asset($spirit?->image_path ?? 'images/gallery/chef-son-pham.jpg') }}"
                                alt="Køkkenchef" class="w-100" style="aspect-ratio: 4/4.3; object-fit: cover;">
                            <div class="p-4">
                                <blockquote class="sb-chef-quote mb-3">
                                    {{ $spirit?->body }}
                                </blockquote>
                                <div class="small fw-semibold" style="color: var(--sb-gold); letter-spacing: 0.04em;">
                                    {{ $spirit?->extra_data['chef_attribution'] ?? '' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Guest Reviews Carousel -->
    @if ($reviews->isNotEmpty())
        <section class="sb-section sb-section-alt">
            <div class="container">
                <div class="text-center mx-auto mb-5 reveal-up" style="max-width: 600px;">
                    @if ($reviewsHeader?->eyebrow)
                        <span class="sb-eyebrow mb-3">{{ $reviewsHeader->eyebrow }}</span>
                    @endif
                    <h2 class="sb-section-title mb-2">{{ $reviewsHeader?->title ?? 'Hvad vores gæster siger' }}</h2>
                    @if ($reviewsHeader?->subtitle)
                        <p class="mb-0" style="color: var(--sb-ink-muted);">{{ $reviewsHeader->subtitle }}</p>
                    @endif
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-9 reveal-up">
                        <div id="sbReviewsCarousel" class="carousel slide" data-bs-ride="false">
                            <div class="carousel-inner">
                                @foreach ($reviews as $index => $review)
                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                        <div class="sb-quote-card p-4 p-md-5">
                                            <div
                                                class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-semibold flex-shrink-0 font-display"
                                                        style="width: 48px; height: 48px; background-color: var(--sb-primary); color: #fff; font-size: 1.35rem;">
                                                        {{ mb_strtoupper(mb_substr($review->author_name, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <h5 class="mb-0 font-serif" style="font-size: 1.3rem;">{{ $review->author_name }}</h5>
                                                        <div class="small" style="color: var(--sb-ink-muted);">
                                                            {{ $review->review_date }}</div>
                                                    </div>
                                                </div>
                                                <div class="fs-6 text-nowrap sb-text-crimson"
                                                    aria-label="{{ $review->rating }} ud af 5 stjerner">
                                                    @for ($s = 1; $s <= 5; $s++)
                                                        <i
                                                            class="bi {{ $s <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                                    @endfor
                                                </div>
                                            </div>
                                            <p class="sb-quote-text mb-0">
                                                {{ $review->quote }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="d-flex align-items-center justify-content-between mt-4 px-1">
                                @php($dotCount = min($reviews->count(), 4))
                                <div class="sb-carousel-dots d-flex align-items-center gap-2"
                                    data-total-slides="{{ $reviews->count() }}">
                                    @for ($i = 0; $i < $dotCount; $i++)
                                        <button type="button" data-dot-index="{{ $i }}"
                                            data-target-slide="{{ $i }}"
                                            class="{{ $i === 0 ? 'active' : '' }}"
                                            aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                                            aria-label="Anmeldelse {{ $i + 1 }}"></button>
                                    @endfor
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <button class="sb-carousel-arrow" type="button" data-bs-target="#sbReviewsCarousel"
                                        data-bs-slide="prev" aria-label="Forrige anmeldelse">
                                        <i class="bi bi-arrow-left"></i>
                                    </button>
                                    <button class="sb-carousel-arrow" type="button" data-bs-target="#sbReviewsCarousel"
                                        data-bs-slide="next" aria-label="Næste anmeldelse">
                                        <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- 6. Framed Indochine CTA -->
    <section class="sb-section sb-pattern-tile">
        <div class="container">
            <div class="sb-menu-frame text-center reveal-up">
                <span class="sb-corner sb-corner--tl"></span>
                <span class="sb-corner sb-corner--tr"></span>
                <span class="sb-corner sb-corner--bl"></span>
                <span class="sb-corner sb-corner--br"></span>

                <div class="mx-auto py-3" style="max-width: 700px;">
                    @if ($cta?->eyebrow)
                        <span class="sb-eyebrow mb-3">{{ $cta->eyebrow }}</span>
                    @endif
                    <div class="sb-ornament-divider justify-content-center mb-3">
                        <span class="text-uppercase fw-semibold"
                            style="font-size: 0.72rem; letter-spacing: 0.16em;">{{ $cta?->extra_data['brand_label'] ?? 'Sàigòner Bistro' }}</span>
                    </div>
                    <h2 class="sb-cta-title mb-3">{{ $cta?->title }}</h2>
                    @if ($cta?->subtitle)
                        <p class="mb-4 mx-auto" style="color: var(--sb-ink-muted); max-width: 600px;">{{ $cta->subtitle }}</p>
                    @endif
                    <div class="d-flex flex-wrap justify-content-center gap-3 pt-1">
                        <a href="{{ route('menu') }}" class="btn btn-sb-outline">Se menukort</a>
                        <a href="{{ $siteSettings['booking_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                            class="btn btn-sb-coral">
                            <i class="bi bi-calendar2-check me-1"></i> Book bord
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-sb-primary">Kontakt os</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
