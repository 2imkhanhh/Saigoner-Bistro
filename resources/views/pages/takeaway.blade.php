@extends('layouts.app')

@section('title', 'Take Away - ' . ($siteSettings['site_name'] ?? 'Saigoner Bistro'))

@php
    $hero = $sections['hero'] ?? null;
    $stepsSection = $sections['steps'] ?? null;
    $cta = $sections['cta'] ?? null;
    $steps = $stepsSection?->extra_data['steps'] ?? [];
@endphp

@section('content')
    <!-- Cover Hero -->
    <section class="sb-page-hero" style="min-height: 48vh;">
        <img src="{{ asset($hero?->image_path ?? 'images/gallery/bistro-wide.jpg') }}"
            alt="{{ $hero?->title ?? 'Saigoner Bistro Take Away' }}" class="sb-page-hero-bg">
        <div class="sb-page-hero-overlay"></div>
        <div class="container sb-page-hero-content text-center">
            <div class="mx-auto reveal-up" style="max-width: 680px;">
                @if ($hero?->eyebrow)
                    <span class="sb-eyebrow mb-3"
                        style="background-color: rgba(181,32,37,0.32); border-color: rgba(184,137,64,0.45); color: #ffdda6;">
                        {{ $hero->eyebrow }}
                    </span>
                @endif
                <h1 class="mb-3">{{ $hero?->title }}</h1>
                @if ($hero?->subtitle)
                    <p class="lead mb-4" style="color: rgba(255, 235, 204, 0.9);">{{ $hero->subtitle }}</p>
                @endif
                <a href="{{ $siteSettings['takeaway_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                    class="btn btn-sb-coral btn-lg px-5">
                    <i class="bi bi-bag-check me-2"></i>{{ $hero?->cta_text ?? 'Bestil nu' }}
                </a>
            </div>
        </div>
    </section>

    <!-- 3 Easy Steps -->
    <section class="sb-section sb-pattern-tile">
        <div class="container">
            @if (count($steps) > 0)
                <div class="row g-4">
                    @foreach ($steps as $step)
                        <div class="col-md-4 reveal-up">
                            <div class="sb-card p-4 p-lg-5 h-100 text-center">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                    style="width: 60px; height: 60px; background-color: var(--sb-primary-soft); border: 1px solid var(--sb-border-crimson); color: var(--sb-primary);">
                                    <i class="bi {{ $step['icon'] ?? 'bi-check2-circle' }} fs-3"></i>
                                </div>
                                <h4 class="mb-2">{{ $step['title'] ?? '' }}</h4>
                                <p class="mb-0 small" style="color: var(--sb-ink-muted); line-height: 1.65;">{{ $step['desc'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="sb-menu-frame mt-5 reveal-up">
                <span class="sb-corner sb-corner--tl"></span>
                <span class="sb-corner sb-corner--tr"></span>
                <span class="sb-corner sb-corner--bl"></span>
                <span class="sb-corner sb-corner--br"></span>

                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h3 class="mb-2 font-display">{{ $cta?->title }}</h3>
                        @if ($cta?->subtitle)
                            <p class="mb-0" style="color: var(--sb-ink-muted);">{{ $cta->subtitle }}</p>
                        @endif
                    </div>
                    <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-3">
                        <a href="{{ route('menu') }}"
                            class="btn btn-sb-outline">{{ $cta?->extra_data['secondary_cta_text'] ?? 'Se menukort' }}</a>
                        <a href="{{ $siteSettings['takeaway_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                            class="btn btn-sb-coral">{{ $cta?->cta_text ?? 'Bestil nu' }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
