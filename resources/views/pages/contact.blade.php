@extends('layouts.app')

@section('title', 'Kontakt - ' . ($siteSettings['site_name'] ?? 'Saigoner Bistro'))

@push('styles')
    <link href="{{ asset('css/contact.css') }}" rel="stylesheet">
@endpush

@php
    $hero = $sections['hero'] ?? null;
    $portrait = $sections['portrait'] ?? null;
    $article = $sections['article'] ?? null;
    $articleParagraphs = $article?->body ? preg_split('/\R{2,}/', trim($article->body)) : [];
@endphp

@section('content')
    <!-- Cover Hero -->
    <section class="sb-page-hero">
        <img src="{{ asset($hero?->image_path ?? 'images/gallery/bistro-cover.jpg') }}"
            alt="{{ $hero?->title ?? 'Saigoner Bistro' }}" class="sb-page-hero-bg">
        <div class="sb-page-hero-overlay"></div>
        <div class="container sb-page-hero-content text-center">
            <div class="mx-auto sb-contact-hero-inner reveal-up">
                <h1 class="mb-3">{{ $hero?->title }}</h1>
                @if ($hero?->subtitle)
                    <p class="lead sb-page-hero-subtitle mx-auto mb-0">{{ $hero->subtitle }}</p>
                @endif
            </div>
        </div>
    </section>

    <!-- Contact Details, Portrait & Opening Hours -->
    <section class="sb-section sb-pattern-tile">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-4 reveal-up">
                    <div class="sb-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <h3 class="mb-3">Kontaktinformation</h3>
                            <ul class="list-unstyled d-grid gap-3 mb-4">
                                <li class="d-flex gap-3 align-items-start">
                                    <i class="bi bi-geo-alt-fill fs-5 sb-text-crimson"></i>
                                    <div>
                                        <div class="fw-semibold">{{ $siteSettings['address_street'] ?? '' }}</div>
                                        <div class="small sb-text-muted">
                                            {{ $siteSettings['address_city'] ?? '' }}
                                        </div>
                                    </div>
                                </li>
                                <li class="d-flex gap-3 align-items-center">
                                    <i class="bi bi-telephone-fill fs-5 sb-text-crimson"></i>
                                    <a href="tel:{{ preg_replace('/\s+/', '', $siteSettings['phone'] ?? '') }}"
                                        class="fw-semibold text-decoration-none">{{ $siteSettings['phone'] ?? '' }}</a>
                                </li>
                                <li class="d-flex gap-3 align-items-center">
                                    <i class="bi bi-envelope-fill fs-5 sb-text-crimson"></i>
                                    <a href="mailto:{{ $siteSettings['email'] ?? '' }}"
                                        class="fw-semibold text-decoration-none">{{ $siteSettings['email'] ?? '' }}</a>
                                </li>
                            </ul>
                        </div>

                        <a href="{{ $siteSettings['google_maps_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                            class="btn btn-sb-primary w-100">
                            <i class="bi bi-map me-2"></i>Åbn i Google Maps
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 reveal-up">
                    <div class="sb-photo-tile sb-contact-portrait h-100"
                        data-lightbox-src="{{ asset($portrait?->image_path ?? 'images/gallery/bao-portrait-1.jpg') }}"
                        data-lightbox-caption="{{ $portrait?->subtitle ?? 'Saigoner Bistro' }}">
                        <img src="{{ asset($portrait?->image_path ?? 'images/gallery/bao-portrait-1.jpg') }}"
                            alt="{{ $portrait?->subtitle ?? 'Saigoner Bistro' }}" loading="lazy">
                        <div class="sb-photo-tile-overlay">
                            <span class="small fw-medium">Se billede</span>
                            <i class="bi bi-arrows-fullscreen"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 reveal-up">
                    <div class="sb-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <h3 class="mb-3">Hvornår vi har åbent</h3>
                            <ul class="list-unstyled sb-hours-list mb-3">
                                @foreach ($openingHours as $hour)
                                    <li>
                                        <span class="fw-medium">{{ $hour->day_label }}</span>
                                        <span
                                            class="{{ $hour->is_closed ? 'sb-text-crimson fw-semibold' : '' }}">{{ $hour->hours_text }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        @if (!empty($siteSettings['kitchen_note']))
                            <div class="sb-kitchen-note">
                                <i class="bi bi-clock me-1 sb-text-crimson"></i>
                                {{ $siteSettings['kitchen_note'] }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Editorial Feature Article -->
    @if ($article)
        <section class="sb-section sb-section-soft">
            <div class="container">
                <div class="mb-4 reveal-up">
                    <h2 class="sb-section-title mb-0">{{ $article->title }}</h2>
                </div>

                <div class="row g-4 g-xl-5 align-items-start">
                    <div class="col-lg-5 reveal-up">
                        <div class="sb-photo-tile sb-article-photo mb-4"
                            data-lightbox-src="{{ asset($article->image_path ?? 'images/gallery/bao-portrait-2.jpg') }}"
                            data-lightbox-caption="{{ $article->extra_data['image_caption'] ?? 'Saigoner Bistro' }}">
                            <img src="{{ asset($article->image_path ?? 'images/gallery/bao-portrait-2.jpg') }}"
                                alt="{{ $article->extra_data['image_caption'] ?? 'Saigoner Bistro' }}" loading="lazy">
                            <div class="sb-photo-tile-overlay">
                                <span
                                    class="small fw-medium">{{ $article->extra_data['image_caption'] ?? 'Se billede' }}</span>
                                <i class="bi bi-arrows-fullscreen"></i>
                            </div>
                        </div>
                        @if (!empty($article->extra_data['lead_caption']))
                            <p class="sb-article-lead mb-0">{{ $article->extra_data['lead_caption'] }}</p>
                        @endif
                    </div>

                    <div class="col-lg-7 reveal-up">
                        <div class="sb-menu-frame">
                            @foreach ($articleParagraphs as $paragraph)
                                <p class="{{ $loop->first ? 'sb-dropcap' : ($loop->last ? 'mb-4' : '') }}">
                                    {{ $paragraph }}
                                </p>
                            @endforeach

                            <div
                                class="pt-4 sb-hairline-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                                <div class="small sb-text-muted">
                                    {{ $article->extra_data['smiley_label'] ?? 'Se vores officielle kontrolrapport hos Fødevarestyrelsen:' }}
                                </div>
                                <a href="{{ $siteSettings['findsmiley_url'] ?? '#' }}" target="_blank"
                                    rel="noopener noreferrer" title="FindSmiley Kontrolrapport">
                                    <img src="{{ asset($siteSettings['findsmiley_image'] ?? 'images/brand/smiley-kontrol.png') }}"
                                        alt="Fødevarestyrelsen Kontrolrapport" class="sb-smiley-img">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
