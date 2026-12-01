<footer class="sb-footer sb-pattern-dark pt-5 pb-4 mt-auto">
    <div class="container">
        <div class="row g-4 align-items-start pb-4">
            <div class="col-lg-4 text-center text-lg-start">
                <div class="d-inline-flex flex-column align-items-center align-items-lg-start">
                    <div class="sb-footer-logo-plaque mb-3">
                        <img src="{{ asset($siteSettings['logo_footer'] ?? 'images/brand/logo-footer.png') }}" alt="{{ $siteSettings['site_name'] ?? 'Saigoner Bistro' }} Logo"
                             style="height: 70px; width: auto;">
                    </div>
                    <p class="small mb-0" style="max-width: 310px; color: rgba(255, 235, 204, 0.78);">
                        {{ $siteSettings['footer_tagline'] ?? '' }}
                    </p>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <h6 class="text-uppercase small fw-bold mb-3" style="color: var(--sb-gold); letter-spacing: 0.1em;">Sider</h6>
                <ul class="list-unstyled d-grid gap-2 small mb-0">
                    <li><a href="{{ route('home') }}">Forside</a></li>
                    <li><a href="{{ route('menu') }}">Menukort</a></li>
                    <li><a href="{{ route('takeaway') }}">Take Away</a></li>
                    <li><a href="{{ route('contact') }}">Kontakt &amp; Åbningstider</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <h6 class="text-uppercase small fw-bold mb-3" style="color: var(--sb-gold); letter-spacing: 0.1em;">Find os</h6>
                <ul class="list-unstyled d-grid gap-2 small mb-0">
                    <li><i class="bi bi-geo-alt me-2 sb-text-crimson"></i>{{ $siteSettings['address_street'] ?? '' }}, {{ $siteSettings['address_city'] ?? '' }}</li>
                    <li><i class="bi bi-telephone me-2 sb-text-crimson"></i><a href="tel:{{ preg_replace('/\s+/', '', $siteSettings['phone'] ?? '') }}">{{ $siteSettings['phone'] ?? '' }}</a></li>
                    <li><i class="bi bi-envelope me-2 sb-text-crimson"></i><a href="mailto:{{ $siteSettings['email'] ?? '' }}">{{ $siteSettings['email'] ?? '' }}</a></li>
                </ul>
            </div>

            <div class="col-md-4 col-lg-3">
                <h6 class="text-uppercase small fw-bold mb-3" style="color: var(--sb-gold); letter-spacing: 0.1em;">Åbningstider</h6>
                <div class="small d-grid gap-1" style="color: rgba(255, 235, 204, 0.8);">
                    @foreach($globalHours as $hour)
                        <div class="d-flex justify-content-between">
                            <span>{{ $hour->day_label }}</span>
                            <span class="{{ $hour->is_closed ? 'sb-text-crimson fw-semibold' : '' }}">{{ $hour->hours_text }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-3 border-top"
             style="border-color: rgba(184, 137, 64, 0.28) !important;">
            <p class="small mb-2 mb-sm-0" style="color: rgba(255, 235, 204, 0.68);">
                &copy; {{ date('Y') }} {{ $siteSettings['footer_copyright'] ?? 'Sàigòner Bistro' }}
            </p>
            <div class="d-flex align-items-center gap-3">
                @if(!empty($siteSettings['instagram_url']))
                    <a href="{{ $siteSettings['instagram_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="fs-5">
                        <i class="bi bi-instagram"></i>
                    </a>
                @endif
                @if(!empty($siteSettings['facebook_url']))
                    <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="fs-5">
                        <i class="bi bi-facebook"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>
</footer>
