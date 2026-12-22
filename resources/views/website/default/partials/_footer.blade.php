<footer class="section-custom section-footer pt-5 pb-3 position-relative overflow-hidden" style="background: linear-gradient(180deg, #0f172a 0%, #020617 100%); border-top: 1px solid rgba(255, 255, 255, 0.08);">
    <!-- Top Ambient Accent Glow Line -->
    <div class="position-absolute top-0 start-50 translate-middle-x w-75" style="height: 1px; background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.6), rgba(168, 85, 247, 0.4), transparent);"></div>

    <div class="container position-relative" style="z-index: 2;">
        <div class="row g-4 justify-content-between">
            <!-- 1. Left Brand & Profile Column -->
            <div class="col-lg-4 col-xl-3">
                <div class="d-flex align-items-center gap-2 mb-3">
                    @php
                        $footerLogoUrl = $welcomeSettings?->footer_logo_light
                            ? $welcomeSettings->assetUrl('footer_logo_light', 'assets_default/images/logo.png')
                            : ($welcomeSettings?->footer_logo_dark
                                ? $welcomeSettings->assetUrl('footer_logo_dark', 'assets_default/images/logo.png')
                                : asset('assets_default/images/logo.png'));
                    @endphp
                    <img src="{{ $footerLogoUrl }}" alt="{{ $appProfil->app_name ?? config('app.name') }}" height="34" style="object-fit: contain;" />
                </div>

                <p class="fs-13 text-white text-opacity-70 leading-relaxed mb-4" style="max-width: 320px;">
                    {{ $appProfil->meta_description ?? 'Sistem Manajemen Dashboard Admin terintegrasi berbasis Laravel & Inspinia Theme yang modern, aman, dan fleksibel.' }}
                </p>

                @foreach (($welcomeFooterGroups ?? collect())->where('type', 'social') as $socialGroup)
                    <div class="d-flex gap-2 mb-2" aria-label="{{ $socialGroup->title }}">
                        @foreach ($socialGroup->links->where('is_active', true) as $socialLink)
                            <a href="{{ $socialLink->url }}" class="footer-social-btn" title="{{ $socialLink->label }}" aria-label="{{ $socialLink->label }}" @if (str_starts_with($socialLink->url, 'http')) target="_blank" rel="noopener noreferrer" @endif>
                                @if ($socialLink->icon)<i class="{{ $socialLink->icon }} fs-16"></i>@else<span class="fs-12">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($socialLink->label, 0, 1)) }}</span>@endif
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </div>
            <!-- end col-->

            <!-- 2. Right Navigation Links (Company & Community in 2 Sub-Columns Each) -->
            <div class="col-lg-8 col-xl-8">
                <div class="row g-4 g-lg-5">
                    @foreach (($welcomeFooterGroups ?? collect())->where('type', 'links') as $footerGroup)
                        <div class="col-12 col-md-6">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-1 border-bottom border-white border-opacity-10">
                                <span class="rounded-pill {{ $loop->first ? 'bg-primary' : 'bg-info' }}" style="width: 4px; height: 16px;"></span>
                                <h6 class="text-uppercase text-white fw-bold fs-12 letter-spacing-1 mb-0">{{ $footerGroup->title }}</h6>
                            </div>
                            <ul class="nav row">
                                @foreach ($footerGroup->links->where('is_active', true) as $footerLink)
                                    <li class="nav-item col-6 mb-1"><a class="footer-link" href="{{ $footerLink->url }}" @if (str_starts_with($footerLink->url, 'http')) target="_blank" rel="noopener noreferrer" @endif>@if ($footerLink->icon)<i class="{{ $footerLink->icon }} fs-12 me-1"></i>@else<i class="ti ti-chevron-right fs-12 opacity-50 me-1"></i>@endif{{ $footerLink->label }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
                <!-- end row-->
            </div>
            <!-- end col-->
        </div>
        <!-- end row-->

        @php
            $createdYear = $appProfil->created_year ?? '2024';
            $currentYear = date('Y');
            $yearDisplay = ($createdYear != $currentYear) ? "{$createdYear} - {$currentYear}" : $currentYear;
            $footerText = $appProfil->footer_text ?? 'Inspinia By';
            $devName = $appProfil->developer_name ?? 'WebAppLayers';
            $devUrl = $appProfil->developer_url ?? '#!';
            $appVersion = $appProfil->app_version ?? config('app.version', 'v2.1.3');
        @endphp

        <!-- Bottom Copyright Strip -->
        <div class="border-top border-white border-opacity-10 mt-4 pt-3">
            <div class="row align-items-center gy-2">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 text-white text-opacity-70 fs-13">
                        © {{ $yearDisplay }} <strong class="text-white">{{ $appProfil->app_name ?? 'REPALOGIC Dashboard' }}</strong>. Seluruh hak cipta dilindungi.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="d-flex align-items-center justify-content-center justify-content-md-end gap-2 flex-wrap">
                        <span class="text-white text-opacity-60 fs-12">
                            {{ $footerText }} <a href="{{ $devUrl }}" target="_blank" class="fw-semibold text-white text-decoration-none hover-underline">{{ $devName }}</a>
                        </span>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace fs-11 px-2 py-0.5 rounded-pill">
                            {{ $appVersion }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <!-- end bottom strip -->
    </div>
    <!-- end container-->
</footer>

<!-- Scoped Elegant Footer CSS -->
<style>
    .footer-link {
        color: rgba(255, 255, 255, 0.7) !important;
        text-decoration: none !important;
        font-size: 13px !important;
        padding: 3px 0 !important;
        transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1) !important;
        display: inline-flex !important;
        align-items: center !important;
    }
    .footer-link:hover {
        color: #ffffff !important;
        transform: translateX(4px) !important;
    }
    .footer-link:hover .ti-chevron-right {
        opacity: 1 !important;
        color: var(--bs-primary) !important;
    }
    .footer-social-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: rgba(255, 255, 255, 0.75);
        text-decoration: none;
        transition: all 0.25s ease;
    }
    .footer-social-btn:hover {
        background: var(--bs-primary);
        border-color: var(--bs-primary);
        color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(var(--bs-primary-rgb), 0.4);
    }
    .hover-underline:hover {
        text-decoration: underline !important;
    }
</style>
