@extends('layouts.app')

@section('title', 'Take Away - ' . ($siteSettings['site_name'] ?? 'Saigoner Bistro'))

@push('styles')
    <link href="{{ asset('css/takeaway.css') }}" rel="stylesheet">
@endpush

@php
    $hero = $sections['hero'] ?? null;
    $stepsSection = $sections['steps'] ?? null;
    $cta = $sections['cta'] ?? null;
    $steps = $stepsSection?->extra_data['steps'] ?? [];
@endphp

@section('content')
    <!-- Cover Hero -->
    <section class="sb-page-hero">
        <img src="{{ asset($hero?->image_path ?? 'images/gallery/bistro-wide.jpg') }}"
            alt="{{ $hero?->title ?? 'Saigoner Bistro Take Away' }}" class="sb-page-hero-bg">
        <div class="sb-page-hero-overlay"></div>
        <div class="container sb-page-hero-content text-center">
            <div class="mx-auto sb-takeaway-hero-inner reveal-up">
                <h1 class="mb-0">{{ $hero?->title }}</h1>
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
                            <div class="sb-card p-4 h-100 text-center">
                                <div class="sb-step-icon mb-3">
                                    <i class="bi {{ $step['icon'] ?? 'bi-check2-circle' }} fs-3"></i>
                                </div>
                                <h4 class="mb-2">{{ $step['title'] ?? '' }}</h4>
                                <p class="sb-step-desc mb-0">{{ $step['desc'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="sb-menu-frame mt-5 reveal-up">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h3 class="mb-2 font-display">{{ $cta?->title }}</h3>
                        @if ($cta?->subtitle)
                            <p class="mb-0 sb-text-muted">{{ $cta->subtitle }}</p>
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
