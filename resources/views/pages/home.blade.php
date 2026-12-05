@extends('layouts.app')

@section('title', ($siteSettings['site_name'] ?? 'Saigoner Bistro') . ' - Vietnamesisk Restaurant i København Ø')

@push('styles')
    <link href="{{ asset('css/home.css') }}" rel="stylesheet">
@endpush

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
                    @if ($hero?->eyebrow)
                        <span class="sb-eyebrow mb-3">{{ $hero->eyebrow }}</span>
                    @endif
                    <h1 class="sb-hero-title mb-4">{!! $escapedTitle !!}</h1>

                    @if ($hero?->subtitle)
                        <p class="lead sb-hero-subtitle mb-4">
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
    <section class="sb-section sb-section-soft">
        <div class="container">
            <div class="row g-4 g-xl-5 align-items-center">
                <div class="col-lg-5 reveal-up">
                    <div class="sb-menu-frame">
                        @if ($about?->eyebrow)
                            <span class="sb-eyebrow mb-3">{{ $about->eyebrow }}</span>
                        @endif
                        <h2 class="h2 mb-3">{{ $about?->title }}</h2>
                        <div class="sb-divider mb-4"></div>

                        @if ($about?->subtitle)
                            <p class="sb-about-subtitle mb-3">{{ $about->subtitle }}</p>
                        @endif

                        @foreach ($aboutParagraphs as $paragraph)
                            <p class="sb-about-paragraph {{ $loop->first ? 'sb-dropcap' : '' }}">
                                {{ $paragraph }}
                            </p>
                        @endforeach

                        <div class="pt-3 mt-4 sb-hairline-top d-flex align-items-center justify-content-between">
                            <span class="sb-about-signature">{{ $about?->extra_data['signature'] ?? 'Velbekomme – Xin chào' }}</span>
                            <span class="sb-about-location">{{ $about?->extra_data['location_tag'] ?? 'København Ø' }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 reveal-up">
                    <div class="row g-3">
                        @foreach ($aboutGallery as $photo)
                            <div class="col-6 col-md-4">
                                <div class="sb-photo-tile sb-tile-about"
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
    <section class="sb-section sb-pattern-tile">
        <div class="container">
            <div class="row g-4 g-xl-5 align-items-center">
                <div class="col-lg-5 reveal-up">
                    @if ($kitchenGallery->isNotEmpty())
                        @php($firstKitchen = $kitchenGallery->first())
                        <div class="sb-photo-tile sb-tile-kitchen-main"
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
                                        <div class="sb-photo-tile sb-tile-kitchen-sub"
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
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            @if ($kitchen?->eyebrow)
                                <span class="sb-eyebrow">{{ $kitchen->eyebrow }}</span>
                            @endif
                            @if ($kitchen?->subtitle)
                                <span class="sb-kitchen-subtitle">{{ $kitchen->subtitle }}</span>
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
                                                <span class="sb-dish-price">{{ $dish->price_text }}</span>
                                            @endif
                                        </div>
                                        @if ($dish->description)
                                            <div class="sb-dish-desc">
                                                {{ $dish->description }}
                                            </div>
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
                        <span class="sb-eyebrow sb-eyebrow--light mb-3">{{ $spirit->eyebrow }}</span>
                    @endif
                    <h2 class="sb-section-title mb-3">{{ $spirit?->title }}</h2>
                    @if ($spirit?->subtitle)
                        <p class="sb-text-dark-body sb-measure-md mb-4">{{ $spirit->subtitle }}</p>
                    @endif

                    <div class="row g-3">
                        @foreach ($traits as $trait)
                            <div class="col-sm-6">
                                <div class="sb-trait-card">
                                    <div class="sb-trait-head mb-2">
                                        <span class="sb-trait-num">{{ $trait->number_label }}</span>
                                        <span class="sb-trait-line" aria-hidden="true"></span>
                                    </div>
                                    <h6 class="sb-trait-title mb-1">{{ $trait->title }}</h6>
                                    <p class="sb-trait-desc mb-0">{{ $trait->description }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-5 reveal-up">
                    <div class="sb-chef-card">
                        <img src="{{ asset($spirit?->image_path ?? 'images/gallery/chef-son-pham.jpg') }}"
                            alt="Køkkenchef" class="sb-chef-img">
                        <div class="p-4">
                            <blockquote class="sb-chef-quote mb-3">
                                {{ $spirit?->body }}
                            </blockquote>
                            <div class="sb-chef-attribution">
                                {{ $spirit?->extra_data['chef_attribution'] ?? '' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Guest Reviews — Center-Focused 3-Card Carousel -->
    @if ($reviews->isNotEmpty())
        <section class="sb-section sb-section-soft sb-reviews-section">
            <div class="container">
                <div class="text-center mx-auto mb-4 sb-section-header reveal-up">
                    @if ($reviewsHeader?->eyebrow)
                        <span class="sb-eyebrow sb-eyebrow--center mb-2">{{ $reviewsHeader->eyebrow }}</span>
                    @endif
                    <h2 class="sb-section-title mb-0">{{ $reviewsHeader?->title ?? 'Hvad vores gæster siger' }}</h2>
                </div>

                <div class="sb-reviews-carousel reveal-up" id="sbReviewsSlider">
                    @if ($reviews->count() > 1)
                        <button class="sb-slider-arrow sb-slider-arrow--prev" type="button" id="sbReviewsPrev"
                            aria-label="Forrige anmeldelse">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                    @endif

                    <div class="sb-reviews-viewport" id="sbReviewsViewport">
                        <div class="sb-reviews-stage" id="sbReviewsTrack">
                            @foreach ($reviews as $index => $review)
                                <article class="sb-review-slide {{ $index === 0 ? 'is-active' : '' }}"
                                    data-review-index="{{ $index }}">
                                    <div class="sb-review-card">
                                        <div>
                                            <div class="sb-review-stars mb-4"
                                                aria-label="{{ $review->rating }} ud af 5 stjerner">
                                                @for ($s = 1; $s <= 5; $s++)
                                                    <i class="bi {{ $s <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                                @endfor
                                            </div>

                                            <p class="sb-review-quote mb-0">
                                                {{ $review->quote }}
                                            </p>
                                        </div>

                                        <div class="sb-review-card-footer">
                                            <div class="sb-review-avatar">
                                                {{ mb_strtoupper(mb_substr($review->author_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="sb-review-author">{{ $review->author_name }}</div>
                                                <div class="sb-review-date">{{ $review->review_date }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    @if ($reviews->count() > 1)
                        <button class="sb-slider-arrow sb-slider-arrow--next" type="button" id="sbReviewsNext"
                            aria-label="Næste anmeldelse">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    @endif
                </div>

                @if ($reviews->count() > 1)
                    <div class="sb-slider-dots" id="sbReviewsDots">
                        @foreach ($reviews as $index => $review)
                            <button type="button" data-slide-to="{{ $index }}"
                                class="{{ $index === 0 ? 'active' : '' }}"
                                aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                aria-label="Anmeldelse {{ $index + 1 }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    <!-- 6. Atmospheric Bistro Reservation Banner -->
    <section class="sb-cta-banner">
        <img src="{{ asset($cta?->image_path ?? 'images/gallery/bistro-wide.jpg') }}"
            alt="{{ $siteSettings['site_name'] ?? 'Saigoner Bistro' }}"
            class="sb-cta-banner-bg" loading="lazy">
        <div class="sb-cta-banner-overlay" aria-hidden="true"></div>
        <div class="container sb-cta-banner-content text-center">
            <div class="mx-auto sb-cta-banner-inner reveal-up">
                @if ($cta?->eyebrow)
                    <span class="sb-eyebrow sb-eyebrow--center sb-eyebrow--light mb-3">{{ $cta->eyebrow }}</span>
                @endif
                <h2 class="sb-cta-banner-title mb-3">{{ $cta?->title }}</h2>
                @if ($cta?->subtitle)
                    <p class="sb-cta-banner-subtitle mx-auto mb-4">{{ $cta->subtitle }}</p>
                @endif
                <div class="d-flex flex-wrap justify-content-center gap-3 pt-1">
                    <a href="{{ $siteSettings['booking_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                        class="btn btn-sb-coral btn-lg">
                        <i class="bi bi-calendar2-check me-2"></i>Book bord
                    </a>
                    <a href="{{ route('menu') }}" class="btn btn-sb-outline-light btn-lg">
                        Se menukort <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
