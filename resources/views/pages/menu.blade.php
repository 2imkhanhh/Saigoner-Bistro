@extends('layouts.app')

@section('title', 'Menu - ' . ($siteSettings['site_name'] ?? 'Saigoner Bistro'))

@php
    $hero = $sections['hero'] ?? null;
    $showcase = $sections['showcase_header'] ?? null;
    $galleryHeader = $sections['gallery_header'] ?? null;
@endphp

@section('content')
    <!-- Cover Hero -->
    <section class="sb-page-hero">
        <img src="{{ asset($hero?->image_path ?? 'images/gallery/bistro-cover.jpg') }}"
            alt="{{ $hero?->title ?? 'Saigoner Bistro Menu' }}" class="sb-page-hero-bg">
        <div class="sb-page-hero-overlay"></div>
        <div class="container sb-page-hero-content">
            <div class="row align-items-center g-4">
                <div class="col-lg-7 reveal-up">
                    @if ($hero?->eyebrow)
                        <span class="sb-eyebrow mb-3"
                            style="background-color: rgba(181,32,37,0.32); border-color: rgba(184,137,64,0.45); color: #ffdda6;">
                            {{ $hero->eyebrow }}
                        </span>
                    @endif
                    <h1 class="mb-3">{{ $hero?->title }}</h1>
                    @if ($hero?->subtitle)
                        <p class="lead mb-0" style="color: rgba(255, 235, 204, 0.9);">{{ $hero->subtitle }}</p>
                    @endif
                </div>
                <div class="col-lg-5 text-lg-end reveal-up">
                    <div class="d-inline-flex flex-wrap gap-3">
                        <a href="{{ $siteSettings['menu_booking_url'] ?? ($siteSettings['booking_url'] ?? '#') }}"
                            target="_blank" rel="noopener noreferrer" class="btn btn-sb-coral btn-lg">
                            <i class="bi bi-calendar2-check me-2"></i>{{ $hero?->cta_text ?? 'Book Bord' }}
                        </a>
                        <a href="{{ route('takeaway') }}" class="btn btn-sb-outline-light btn-lg">
                            {{ $hero?->extra_data['secondary_cta_text'] ?? 'Bestil Take Away' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Cards Showcase -->
    <section class="sb-section sb-pattern-tile">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3 reveal-up">
                <div>
                    @if ($showcase?->eyebrow)
                        <span class="sb-eyebrow mb-2">{{ $showcase->eyebrow }}</span>
                    @endif
                    <h2 class="display-6 mb-1 font-display">{{ $showcase?->title }}</h2>
                    @if ($showcase?->subtitle)
                        <p class="mb-0 small" style="color: var(--sb-ink-muted);">{{ $showcase->subtitle }}</p>
                    @endif
                </div>
                <a href="{{ $siteSettings['menu_booking_url'] ?? ($siteSettings['booking_url'] ?? '#') }}" target="_blank"
                    rel="noopener noreferrer" class="btn btn-sb-primary align-self-start align-self-md-auto">
                    {{ $showcase?->cta_text ?? 'Book Bord nu' }}
                </a>
            </div>

            <div class="row g-4">
                @foreach ($menuPages as $page)
                    <div class="col-md-6 reveal-up">
                        <div class="sb-menu-sheet" data-lightbox-src="{{ asset($page->image_path) }}"
                            data-lightbox-caption="{{ $page->title }}">
                            <span class="sb-menu-sheet-tag">
                                <i class="bi bi-zoom-in me-1"></i> Side {{ $loop->iteration }} / {{ $menuPages->count() }}
                            </span>
                            <img src="{{ asset($page->image_path) }}" alt="{{ $page->title }}" loading="lazy">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Culinary Gallery -->
    @if ($menuGallery->isNotEmpty())
        <section class="sb-section sb-section-alt border-top" style="border-color: var(--sb-gold-soft) !important;">
            <div class="container">
                <div class="text-center mx-auto mb-5 reveal-up" style="max-width: 640px;">
                    @if ($galleryHeader?->eyebrow)
                        <span class="sb-eyebrow mb-2">{{ $galleryHeader->eyebrow }}</span>
                    @endif
                    <h2 class="display-6 mb-2 font-display">{{ $galleryHeader?->title }}</h2>
                    @if ($galleryHeader?->subtitle)
                        <p class="mb-0" style="color: var(--sb-ink-muted);">{{ $galleryHeader->subtitle }}</p>
                    @endif
                </div>

                <div class="row g-4">
                    @foreach ($menuGallery as $item)
                        <div class="col-sm-6 col-lg-4 reveal-up">
                            <div class="sb-photo-tile" style="aspect-ratio: 4/4;"
                                data-lightbox-src="{{ asset($item->image_path) }}"
                                data-lightbox-caption="{{ $item->caption ?? 'Saigoner Bistro' }}">
                                <img src="{{ asset($item->image_path) }}" alt="{{ $item->caption ?? 'Saigoner Bistro' }}"
                                    loading="lazy">
                                <div class="sb-photo-tile-overlay">
                                    <span class="small fw-medium">{{ $item->caption ?? 'Se billede' }}</span>
                                    <i class="bi bi-arrows-fullscreen"></i>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
