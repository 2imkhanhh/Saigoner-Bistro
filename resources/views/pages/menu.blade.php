@extends('layouts.app')

@section('title', 'Menu - ' . ($siteSettings['site_name'] ?? 'Saigoner Bistro'))

@push('styles')
    <link href="{{ asset('css/menu.css') }}" rel="stylesheet">
@endpush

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
        <div class="container sb-page-hero-content text-center">
            <div class="mx-auto sb-measure-lg reveal-up">
                <h1 class="mb-3">{{ $hero?->title }}</h1>
                @if ($hero?->subtitle)
                    <p class="lead sb-page-hero-subtitle mx-auto mb-0">{{ $hero->subtitle }}</p>
                @endif
            </div>
        </div>
    </section>

    <!-- Menu Cards Showcase -->
    <section class="sb-section sb-pattern-tile">
        <div class="container">
            @if ($showcase?->eyebrow)
                <div class="mb-4 reveal-up">
                    <h2 class="sb-section-title mb-0">{{ $showcase->eyebrow }}</h2>
                </div>
            @endif

            <div class="row g-4 g-lg-5">
                @foreach ($menuPages as $page)
                    <div class="col-md-6 reveal-up">
                        <div class="sb-menu-sheet" data-lightbox-src="{{ asset($page->image_path) }}"
                            data-lightbox-caption="{{ $page->title }}">
                            <img src="{{ asset($page->image_path) }}" alt="{{ $page->title }}" loading="lazy">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Culinary Gallery -->
    @if ($menuGallery->isNotEmpty())
        <section class="sb-section sb-section-alt">
            <div class="container">
                <div class="text-center mb-5 reveal-up">
                    <h2 class="sb-section-title mb-0">{{ $galleryHeader?->title }}</h2>
                </div>

                <div class="row g-4">
                    @foreach ($menuGallery as $item)
                        <div class="col-sm-6 col-lg-4 reveal-up">
                            <div class="sb-photo-tile sb-tile-menu-gallery"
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
