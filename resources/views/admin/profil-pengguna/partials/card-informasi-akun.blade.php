@php
    $hex = ltrim($user->cover_color ?: '#313a46', '#');
    if (strlen($hex) == 3) {
        $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
    }
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    $alpha = ($user->cover_opacity ?? 60) / 100;
    $rgbaCover = "rgba({$r}, {$g}, {$b}, {$alpha})";
    $rgbaTop = "rgba({$r}, {$g}, {$b}, " . max(0, $alpha - 0.25) . ")";
    $blurPx = (int) ($user->cover_blur ?? 0);
@endphp

<!-- Card Informasi Akun (Hardcode Style Template Seller Details) -->
<div class="card shadow-sm mb-4 overflow-hidden">
    <div class="card-body pt-0">
        <article class="card card-out-of-container border-top-0" style="margin-top: 0 !important;">
            <div class="position-relative card-side-img overflow-hidden rounded-top d-flex align-items-center justify-content-center text-center p-3" id="main-header-banner"
                data-cover-pos-x="{{ $user->cover_position_x }}" data-cover-pos-y="{{ $user->cover_position_y }}"
                style="height: 180px; background-image: url('{{ $user->cover_bg_url }}'); background-position: {{ $user->cover_position_x }}% {{ $user->cover_position_y }}%; background-size: cover;">
                <div class="position-absolute top-0 start-0 end-0 bottom-0 rounded-top hero-overlay-layer" id="main-header-overlay"
                    style="background: linear-gradient(135deg, {{ $rgbaCover }}, {{ $rgbaTop }}); backdrop-filter: {{ $blurPx > 0 ? 'blur('.$blurPx.'px)' : 'none' }}; -webkit-backdrop-filter: {{ $blurPx > 0 ? 'blur('.$blurPx.'px)' : 'none' }}; pointer-events: none;">
                </div>
                <div class="motto-placement motto-position-{{ str_replace('_', '-', $user->motto_position) }} fst-italic fw-medium px-2 main-motto-display-text" id="main-motto-display"
                    style="color: {{ $user->motto_color ?? '#ffffff' }}; font-size: {{ $user->motto_font_size }}px; text-shadow: {{ in_array(strtolower($user->motto_color ?? '#ffffff'), ['#000000', '#111827', '#1f2937', '#0f172a']) ? '0 1px 4px rgba(255, 255, 255, 0.8)' : '0 1px 4px rgba(0, 0, 0, 0.8)' }};">
                    "{{ $user->motto }}"
                </div>
            </div>

            <!-- Card Body -->
            <div class="card-body pt-0 position-relative profile-account-card-body" style="z-index: 10;">
                <div class="profile-account-summary rounded border-light p-3 bg-white border shadow-sm position-relative" style="z-index: 10;">
                    <div class="profile-account-identity">
                        <div class="avatar avatar-xxl profile-account-avatar">
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                                class="img-fluid img-thumbnail rounded-circle" style="object-fit: cover;" />
                        </div>
                        <div class="profile-account-details">
                            <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                            <p class="text-muted mb-0">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="profile-account-stats fs-13">
                        <div class="d-flex align-items-center gap-1 text-muted" title="Total Teman Terhubung">
                            <i class="ti ti-friends text-info fs-15"></i>
                            <span class="fw-semibold text-dark" id="header-profile-friends-count">{{ number_format($user->friends_count ?? 0) }}</span>
                            <span class="fs-12">Teman</span>
                        </div>
                        <div class="d-flex align-items-center gap-1 text-muted" id="header-profile-likes-wrapper" title="Total Suka Profil yang Diterima">
                            <i class="ti ti-heart-filled text-danger fs-15" id="header-profile-likes-icon"></i>
                            <span class="fw-semibold text-dark" id="header-profile-likes-count">{{ number_format($user->profile_likes_count ?? 0) }}</span>
                            <span class="fs-12">Suka</span>
                        </div>
                        <div class="d-flex align-items-center gap-1 text-muted" id="header-profile-login-points-wrapper" title="Total Poin Login">
                            <i class="ti ti-award text-warning fs-15"></i>
                            <span class="fw-semibold text-dark" id="header-profile-login-points">{{ number_format($user->login_count ?? 0) }}</span>
                            <span class="fs-12">Poin Login</span>
                        </div>
                    </div>
                </div>
            </div>
        </article>

        <!-- Nav Tabs Vertikal Pengaturan Mandiri Profil -->
        @include('admin.profil-pengguna.partials.nav-tabs')
    </div>
</div>
