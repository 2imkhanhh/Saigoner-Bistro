@php
    $groupedHours = [];
    foreach ($globalHours as $hour) {
        $lastIdx = count($groupedHours) - 1;
        if (
            $lastIdx >= 0 &&
            $groupedHours[$lastIdx]['hours_text'] === $hour->hours_text &&
            $groupedHours[$lastIdx]['is_closed'] === (bool) $hour->is_closed
        ) {
            $groupedHours[$lastIdx]['end_day'] = $hour->day_label;
        } else {
            $groupedHours[] = [
                'start_day' => $hour->day_label,
                'end_day' => null,
                'hours_text' => $hour->hours_text,
                'is_closed' => (bool) $hour->is_closed,
            ];
        }
    }
@endphp

<footer class="sb-footer mt-auto">
    <div class="container">
        <div class="sb-footer-main">
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-12 col-lg-2 align-self-lg-center">
                    <div class="sb-footer-brand">
                        <a href="{{ route('home') }}" class="d-inline-block"
                            aria-label="{{ $siteSettings['site_name'] ?? 'Saigoner Bistro' }}">
                            <img src="{{ asset($siteSettings['logo_footer'] ?? 'images/brand/logo-footer.png') }}"
                                alt="{{ $siteSettings['site_name'] ?? 'Saigoner Bistro' }} Logo"
                                class="sb-footer-logo-img">
                        </a>
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <h6 class="sb-footer-heading mb-3">Sider</h6>
                    <ul class="list-unstyled sb-footer-nav mb-0">
                        <li><a href="{{ route('home') }}">Forside</a></li>
                        <li><a href="{{ route('menu') }}">Menukort</a></li>
                        <li><a href="{{ route('takeaway') }}">Take Away</a></li>
                        <li><a href="{{ route('contact') }}">Kontakt</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-8 col-lg-4">
                    <h6 class="sb-footer-heading mb-3">Find os</h6>
                    <ul class="list-unstyled sb-footer-contact mb-0">
                        <li>
                            <i class="bi bi-geo-alt sb-footer-icon"></i>
                            <span class="sb-footer-address-line">{{ $siteSettings['address_street'] ?? '' }}, {{ $siteSettings['address_city'] ?? '' }}</span>
                        </li>
                        <li>
                            <i class="bi bi-telephone sb-footer-icon"></i>
                            <a href="tel:{{ preg_replace('/\s+/', '', $siteSettings['phone'] ?? '') }}">{{ $siteSettings['phone'] ?? '' }}</a>
                        </li>
                        <li>
                            <i class="bi bi-envelope sb-footer-icon"></i>
                            <a href="mailto:{{ $siteSettings['email'] ?? '' }}">{{ $siteSettings['email'] ?? '' }}</a>
                        </li>
                    </ul>
                </div>

                <div class="col-12 col-lg-4">
                    <h6 class="sb-footer-heading mb-3">Åbningstider</h6>
                    <ul class="list-unstyled sb-footer-hours mb-0">
                        @foreach ($groupedHours as $group)
                            <li>
                                <span class="sb-footer-day">
                                    {{ $group['end_day'] ? $group['start_day'] . ' – ' . $group['end_day'] : $group['start_day'] }}
                                </span>
                                <span class="{{ $group['is_closed'] ? 'sb-text-crimson fw-semibold' : 'sb-footer-time' }}">
                                    {{ $group['hours_text'] }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="sb-footer-bottom sb-hairline-top">
            <p class="sb-footer-copyright mb-0">
                &copy; {{ date('Y') }} {{ $siteSettings['footer_copyright'] ?? 'Sàigòner Bistro' }}
            </p>
            <div class="d-flex align-items-center gap-2">
                @if (!empty($siteSettings['instagram_url']))
                    <a href="{{ $siteSettings['instagram_url'] }}" target="_blank" rel="noopener noreferrer"
                        aria-label="Instagram" class="sb-social-btn">
                        <i class="bi bi-instagram"></i>
                    </a>
                @endif
                @if (!empty($siteSettings['facebook_url']))
                    <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" rel="noopener noreferrer"
                        aria-label="Facebook" class="sb-social-btn">
                        <i class="bi bi-facebook"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>
</footer>
