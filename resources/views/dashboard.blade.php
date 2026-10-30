@extends('layouts.vertical')

@section('content')
    <link href="{{ asset('assets/css/admin/dashboard.css') }}?v={{ time() }}" rel="stylesheet" type="text/css" />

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

    <!-- 1. HERO GREETING & PROFILE OVERVIEW CARD WITH USER CUSTOM COVER PHOTO -->
    <div class="row mt-3 mb-4">
        <div class="col-12">
            <div class="card dashboard-hero-card border-0 shadow-sm position-relative overflow-hidden" id="dashboard-hero-banner"
                style="min-height: {{ $user->cover_height }}px; background-image: url('{{ $user->cover_bg_url }}'); background-position: {{ $user->cover_position_x }}% {{ $user->cover_position_y }}%; background-size: cover;">
                <!-- Dynamic Overlay Layer (Color, Opacity & Blur Synchronization) -->
                <div class="position-absolute top-0 start-0 end-0 bottom-0 hero-overlay-layer" id="dashboard-hero-overlay"
                    style="background: linear-gradient(135deg, {{ $rgbaCover }}, {{ $rgbaTop }}); backdrop-filter: {{ $blurPx > 0 ? 'blur('.$blurPx.'px)' : 'none' }}; -webkit-backdrop-filter: {{ $blurPx > 0 ? 'blur('.$blurPx.'px)' : 'none' }}; pointer-events: none; z-index: 1;"></div>
                <div class="card-body p-3.5 p-sm-4 p-lg-4.5 d-flex align-items-center position-relative" style="z-index: 2;">
                    <div class="row align-items-center g-3 w-100 mx-0">
                        <div class="col-md-8 px-0">
                            <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-3">
                                <!-- 1. Avatar Pengguna -->
                                <div class="hero-avatar-wrapper flex-shrink-0 text-center">
                                    <img src="{{ $user->avatar_url }}"
                                        alt="{{ $user->name }}" class="rounded-3 hero-avatar-img shadow">
                                </div>

                                @php
                                    $rolePriority = ['superadmin' => 'Superadmin', 'admin' => 'Admin', 'operator' => 'Operator', 'user' => 'User'];
                                    $primaryRoleName = 'User';
                                    foreach ($rolePriority as $roleKey => $roleLabel) {
                                        if ($user->hasRole($roleKey)) {
                                            $primaryRoleName = $roleLabel;
                                            break;
                                        }
                                    }
                                    if ($primaryRoleName === 'User' && $user->roles->isNotEmpty()) {
                                        $primaryRoleName = ucfirst($user->roles->first()->name);
                                    }
                                @endphp

                                <div class="text-center text-md-start w-100">
                                    <!-- 2 & 3. Selamat Sore, Nama Pengguna -->
                                    <h3 class="fw-bold text-white mb-1.5 fs-20 fs-md-22">
                                        {{ $greeting }}, {{ $user->name }}!
                                    </h3>

                                    <!-- 4. Login Terakhir -->
                                    @if ($lastLoginRecord)
                                        <p class="text-white-50 fs-13 mb-2.5">
                                            Login terakhir Anda tercatat pada <span class="text-white fw-semibold">{{ \Carbon\Carbon::parse($lastLoginRecord->login_at)->translatedFormat('d M Y, H:i') }} WIB</span>
                                            dari IP <span class="badge bg-white bg-opacity-20 text-white font-monospace">{{ $lastLoginRecord->ip_address }}</span>.
                                        </p>
                                    @endif

                                    <!-- 5, 6, 7, 8. Email, Role, Teman & Suka, Poin Login -->
                                    <div class="d-flex flex-column flex-md-row flex-md-wrap align-items-center justify-content-center justify-content-md-start gap-2 gap-md-2.5 text-white-50 fs-13 mb-2">
                                        <!-- 5. Email -->
                                        <div class="d-flex align-items-center">
                                            <i class="ti ti-mail text-white-50 me-1.5"></i>
                                            <span class="text-white fw-medium">{{ $user->email }}</span>
                                        </div>

                                        <span class="text-white-50 opacity-25 d-none d-md-inline">•</span>

                                        <!-- 6. Role -->
                                        <div class="d-flex align-items-center">
                                            <i class="ti ti-shield-check text-white-50 me-1.5"></i>
                                            <span class="text-white fw-medium">{{ $primaryRoleName }}</span>
                                        </div>

                                        <span class="text-white-50 opacity-25 d-none d-md-inline">•</span>

                                        <!-- 7. Teman & Suka -->
                                        <div class="d-flex align-items-center gap-2.5">
                                            <div class="d-flex align-items-center" title="Total Teman Terhubung">
                                                <i class="ti ti-friends text-info me-1.5"></i>
                                                <span class="text-white fw-medium" id="hero-friends-count">{{ number_format($totalFriendsCount) }} Teman</span>
                                            </div>
                                            <span class="text-white-50 opacity-25">•</span>
                                            <div class="d-flex align-items-center" title="Total Suka Profil yang Diterima">
                                                <i class="ti ti-heart-filled text-danger me-1.5" id="hero-likes-icon"></i>
                                                <span class="text-white fw-medium" id="hero-likes-count">{{ number_format($totalProfileLikesCount) }} Suka</span>
                                            </div>
                                        </div>

                                        <span class="text-white-50 opacity-25 d-none d-md-inline">•</span>

                                        <!-- 8. Point Login -->
                                        <div class="d-flex align-items-center" title="Total Poin Login yang Dikumpulkan">
                                            <i class="ti ti-award text-warning me-1.5"></i>
                                            <span class="text-white fw-medium">{{ number_format($user->login_count ?? 0) }} Poin Login</span>
                                        </div>
                                    </div>

                                    <!-- 9. Moto Hidup -->
                                    @if (!empty($user->motto))
                                        @php
                                            $heroMottoColor = $user->motto_color ?: '#ffffff';
                                            $isDarkHeroMotto = in_array(strtolower($heroMottoColor), ['#000000', '#111827', '#1f2937', '#0f172a', 'black']);
                                            $heroMottoShadow = $isDarkHeroMotto ? '0 1px 6px rgba(255, 255, 255, 0.85)' : '0 1px 6px rgba(0, 0, 0, 0.85)';
                                        @endphp
                                        <div class="pt-2 d-flex align-items-center justify-content-center justify-content-md-start gap-1.5 fs-12 fst-italic hero-user-motto"
                                            id="dashboard-hero-motto"
                                            style="color: {{ $heroMottoColor }}; text-shadow: {{ $heroMottoShadow }};"
                                            title="Motto Hidup: {{ $user->motto }}">
                                            <i class="ti ti-quote me-1"></i><span id="dashboard-hero-motto-text">"{{ $user->motto }}"</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- 10. Tombol Profil Saya & Buka Chat -->
                        <div class="col-md-4 text-center text-md-end px-0 mt-3 mt-md-0">
                            <div class="d-inline-flex flex-wrap justify-content-center justify-content-md-end gap-2">
                                <a href="{{ route('admin.profil-pengguna.index', ['tab' => 'ktp']) }}" class="btn btn-sm btn-light text-dark fw-semibold px-3.5 py-1.5 rounded-pill shadow-sm btn-profile-my-link">
                                    <i class="ti ti-user me-1.5"></i>Profil Saya
                                </a>
                                <a href="{{ route('admin.profil-pengguna.messages.index') }}" class="btn btn-sm btn-primary bg-primary text-white fw-semibold px-3.5 py-1.5 rounded-pill shadow-sm">
                                    <i class="ti ti-messages me-1.5"></i>Buka Chat
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. KPI METRIC STATS CARDS (ADMIN / USER) -->
    @if (auth()->user()->hasAnyRole(['superadmin', 'admin']))
        <!-- KPI CARDS UNTUK ADMINISTRATOR (SUPERADMIN & ADMIN) -->
        <div class="row g-3 mb-4">
            <!-- Card 1: Total Pengguna -->
            <div class="col-sm-6 col-xl-3">
                <div class="card kpi-card shadow-sm h-100 mb-0">
                    <div class="card-body p-3.5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fs-13 fw-semibold text-uppercase">Total Pengguna</span>
                            <div class="kpi-icon-box bg-primary-subtle text-primary">
                                <i class="ti ti-users"></i>
                            </div>
                        </div>
                        <h2 class="fw-bold mb-1.5 text-dark">{{ number_format($userStats['total']) }}</h2>
                        <div class="d-flex align-items-center gap-2 fs-12 text-muted">
                            <span class="badge bg-success-subtle text-success"><i class="ti ti-check me-1"></i>{{ $userStats['active'] }} Aktif</span>
                            @if ($userStats['pending'] > 0)
                                <span class="badge bg-warning-subtle text-warning"><i class="ti ti-clock me-1"></i>{{ $userStats['pending'] }} Menunggu</span>
                            @endif
                            @if ($userStats['inactive'] > 0)
                                <span class="badge bg-secondary-subtle text-secondary">{{ $userStats['inactive'] }} Nonaktif</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Spatie Role & Hak Akses -->
            <div class="col-sm-6 col-xl-3">
                <div class="card kpi-card shadow-sm h-100 mb-0">
                    <div class="card-body p-3.5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fs-13 fw-semibold text-uppercase">Role &amp; Hak Akses</span>
                            <div class="kpi-icon-box bg-info-subtle text-info">
                                <i class="ti ti-shield-lock"></i>
                            </div>
                        </div>
                        <h2 class="fw-bold mb-1.5 text-dark">{{ $totalRoles }} <span class="fs-14 fw-normal text-muted">Peran</span></h2>
                        <div class="d-flex align-items-center gap-1.5 fs-12 text-muted">
                            <i class="ti ti-key text-info"></i>
                            <span>Terdaftar <strong>{{ $totalPermissions }}</strong> Spatie Permissions</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Aktivitas Login Hari Ini -->
            <div class="col-sm-6 col-xl-3">
                <div class="card kpi-card shadow-sm h-100 mb-0">
                    <div class="card-body p-3.5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fs-13 fw-semibold text-uppercase">Aktivitas Login</span>
                            <div class="kpi-icon-box bg-success-subtle text-success">
                                <i class="ti ti-activity"></i>
                            </div>
                        </div>
                        <h2 class="fw-bold mb-1.5 text-dark">{{ number_format($todayLogins) }} <span class="fs-14 fw-normal text-muted">Hari Ini</span></h2>
                        <div class="d-flex align-items-center gap-1.5 fs-12 text-muted">
                            <span class="badge bg-success text-white rounded-pill px-2 py-0.5"><i class="ti ti-circle-filled fs-xxs me-1"></i>{{ $activeOnlineCount }} Online</span>
                            <span>Sesi saat ini</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Backup DB & Sistem -->
            <div class="col-sm-6 col-xl-3">
                <div class="card kpi-card shadow-sm h-100 mb-0">
                    <div class="card-body p-3.5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fs-13 fw-semibold text-uppercase">Backup DB &amp; Sistem</span>
                            <div class="kpi-icon-box bg-warning-subtle text-warning">
                                <i class="ti ti-database"></i>
                            </div>
                        </div>
                        <h2 class="fw-bold mb-1.5 text-dark">{{ count($backupFiles) }} <span class="fs-14 fw-normal text-muted">Arsip</span></h2>
                        <div class="d-flex align-items-center gap-1.5 fs-12 text-muted">
                            @if ($isMaintenance)
                                <span class="badge bg-danger-subtle text-danger"><i class="ti ti-tool me-1"></i>Maintenance On</span>
                            @else
                                <span class="badge bg-success-subtle text-success"><i class="ti ti-shield-check me-1"></i>Sistem Normal</span>
                            @endif
                            <span>{{ round($totalBackupSize / 1024 / 1024, 2) }} MB</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- KPI CARDS UNTUK PENGGUNA UMUM (ROLE: USER) -->
        <div class="row g-3 mb-4">
            <!-- Card 1: Pesan Masuk -->
            <div class="col-sm-6 col-xl-3">
                <div class="card kpi-card shadow-sm h-100 mb-0">
                    <div class="card-body p-3.5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fs-13 fw-semibold text-uppercase">Pesan &amp; Obrolan</span>
                            <div class="kpi-icon-box bg-primary-subtle text-primary">
                                <i class="ti ti-messages"></i>
                            </div>
                        </div>
                        <h2 class="fw-bold mb-1.5 text-dark">{{ $myRecentMessages->count() }} <span class="fs-14 fw-normal text-muted">Obrolan</span></h2>
                        <div class="d-flex align-items-center gap-1.5 fs-12 text-muted">
                            @if ($unreadMessagesCount > 0)
                                <span class="badge bg-danger text-white">{{ $unreadMessagesCount }} Belum Dibaca</span>
                            @else
                                <span class="badge bg-success-subtle text-success"><i class="ti ti-check me-1"></i>Semua Terbaca</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Notifikasi Sistem -->
            <div class="col-sm-6 col-xl-3">
                <div class="card kpi-card shadow-sm h-100 mb-0">
                    <div class="card-body p-3.5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fs-13 fw-semibold text-uppercase">Notifikasi Saya</span>
                            <div class="kpi-icon-box bg-info-subtle text-info">
                                <i class="ti ti-bell"></i>
                            </div>
                        </div>
                        <h2 class="fw-bold mb-1.5 text-dark">{{ $myNotifications->count() }} <span class="fs-14 fw-normal text-muted">Pemberitahuan</span></h2>
                        <div class="d-flex align-items-center gap-1.5 fs-12 text-muted">
                            @if ($unreadNotificationsCount > 0)
                                <span class="badge bg-warning text-dark">{{ $unreadNotificationsCount }} Baru</span>
                            @else
                                <span class="badge bg-success-subtle text-success"><i class="ti ti-check me-1"></i>Terpantau</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Poin Aktivitas Login -->
            <div class="col-sm-6 col-xl-3">
                <div class="card kpi-card shadow-sm h-100 mb-0">
                    <div class="card-body p-3.5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fs-13 fw-semibold text-uppercase">Poin Login Saya</span>
                            <div class="kpi-icon-box bg-warning-subtle text-warning">
                                <i class="ti ti-award"></i>
                            </div>
                        </div>
                        <h2 class="fw-bold mb-1.5 text-dark">{{ number_format($myPoints) }} <span class="fs-14 fw-normal text-muted">Poin</span></h2>
                        <div class="d-flex align-items-center gap-1.5 fs-12 text-muted">
                            <i class="ti ti-chart-line text-success"></i>
                            <span>Total <strong>{{ $totalMyLogins }}x</strong> sesi masuk aktif</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Kelengkapan Profil -->
            <div class="col-sm-6 col-xl-3">
                <div class="card kpi-card shadow-sm h-100 mb-0">
                    <div class="card-body p-3.5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fs-13 fw-semibold text-uppercase">Kelengkapan Profil</span>
                            <div class="kpi-icon-box bg-success-subtle text-success">
                                <i class="ti ti-user-check"></i>
                            </div>
                        </div>
                        <h2 class="fw-bold mb-1.5 text-dark">{{ $completenessPercent }}%</h2>
                        <div class="completeness-progress-container mb-1">
                            <div class="completeness-progress-bar bg-success" style="width: {{ $completenessPercent }}%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- 3. TATA LETAK UTAMA DASHBOARD (KIRI: DIREKTORI PENGGUNA, KANAN: WIDGET ROLE) -->
    <div class="row g-3 mb-4">
        <!-- ========================================================================= -->
        <!-- 👈 KOLOM KIRI: DIREKTORI PENGGUNA & JARINGAN PERTEMANAN                   -->
        <!-- ========================================================================= -->
        <div class="col-12 col-lg-7 col-xl-7 col-xxl-8">
            <div class="card shadow-sm border-0 mb-0 h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start gap-3">
                    <div class="d-flex flex-column align-items-center align-items-md-start">
                        <h5 class="card-title mb-0 fw-bold text-dark d-flex flex-column flex-md-row align-items-center">
                            <i class="ti ti-users text-primary me-0 me-md-2 fs-22 fs-md-18 mb-1 mb-md-0"></i>
                            <span>Direktori Pengguna &amp; Jaringan Pertemanan</span>
                        </h5>
                        <p class="text-muted fs-12 mb-0 mt-1 mt-md-0.5 text-center text-md-start">Temukan rekan kerja, kirim ajakan berteman, berikan apresiasi suka pada profil, dan mulai berkomunikasi.</p>
                    </div>

                    <!-- Search Input -->
                    <div class="app-search w-100 w-md-auto" style="min-width: 220px;">
                        <input type="text" id="dashboard-contact-search" class="form-control" style="padding-left: 40px !important;" placeholder="Cari nama, email, no. telp/WA...">
                        <i class="ti ti-search app-search-icon text-muted"></i>
                    </div>
                </div>

                <div class="card-body p-3.5">
                    <!-- Filter Kategori Pertemanan & Tombol Semua Riwayat Terpadu -->
                    <div class="d-flex flex-wrap align-items-center justify-content-start gap-2 mb-3.5 pb-3 border-bottom">
                        <div class="btn-group btn-group-sm friendship-filter-group w-100" role="group" aria-label="Filter Pertemanan">
                            <button type="button" class="btn btn-outline-primary active btn-friend-filter d-inline-flex align-items-center justify-content-center gap-1 text-nowrap" data-filter="all" title="Semua Pengguna ({{ $contactUsers->count() }})">
                                <i class="ti ti-users"></i>
                                <span class="d-none d-md-inline text-nowrap">Semua</span>
                                <span class="badge bg-primary text-white rounded-pill friendship-filter-badge" id="filter-badge-all">{{ $contactUsers->count() }}</span>
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-friend-filter d-inline-flex align-items-center justify-content-center gap-1 text-nowrap" data-filter="friends" title="Teman Saya ({{ $totalFriendsCount }})">
                                <i class="ti ti-user-check"></i>
                                <span class="d-none d-md-inline text-nowrap">Teman Saya</span>
                                <span class="badge bg-success text-white rounded-pill friendship-filter-badge" id="filter-badge-friends">{{ $totalFriendsCount }}</span>
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-friend-filter d-inline-flex align-items-center justify-content-center gap-1 text-nowrap" data-filter="incoming" title="Ajakan Masuk ({{ $incomingFriendRequestsCount }})">
                                <i class="ti ti-user-plus"></i>
                                <span class="d-none d-md-inline text-nowrap">Ajakan Masuk</span>
                                <span class="badge {{ $incomingFriendRequestsCount > 0 ? 'bg-danger text-white' : 'bg-secondary-subtle text-secondary' }} rounded-pill friendship-filter-badge" id="filter-badge-incoming">{{ $incomingFriendRequestsCount }}</span>
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-friend-filter d-inline-flex align-items-center justify-content-center gap-1 text-nowrap" data-filter="outgoing" title="Ajakan Terkirim ({{ $outgoingFriendRequestsCount }})">
                                <i class="ti ti-clock-pause"></i>
                                <span class="d-none d-md-inline text-nowrap">Ajakan Terkirim</span>
                                <span class="badge {{ $outgoingFriendRequestsCount > 0 ? 'bg-warning text-dark' : 'bg-secondary-subtle text-secondary' }} rounded-pill friendship-filter-badge" id="filter-badge-outgoing">{{ $outgoingFriendRequestsCount }}</span>
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-friend-filter d-inline-flex align-items-center justify-content-center gap-1 text-nowrap" data-filter="history" id="btn-filter-all-history" title="Riwayat Aktivitas &amp; Interaksi ({{ $allActivityHistories->count() }})">
                                <i class="ti ti-history"></i>
                                <span class="d-none d-md-inline text-nowrap">Riwayat</span>
                                <span class="badge bg-primary text-white rounded-pill friendship-filter-badge" id="filter-badge-history">{{ $allActivityHistories->count() }}</span>
                            </button>
                        </div>
                    </div>

                    <!-- 1. GRID KONTAK PENGGUNA -->
                    <div class="row g-3" id="dashboard-contacts-grid">
                        @forelse ($contactUsers as $cUser)
                            @php
                                $isMe = $cUser->id === auth()->id();
                                $fStatus = $cUser->friendship_status ?? 'none';
                                $fModel = $cUser->friendship_model;
                                $isLiked = $cUser->is_liked_by_me ?? false;
                                $likesTotal = $cUser->profile_likes_count ?? 0;

                                // Privacy & Public Controls
                                $cAllowLikes = $cUser->getSetting('privacy.allow_likes', true);
                                $cShowPoints = $isMe || ($cUser->getSetting('privacy.show_points', true));
                                $cOnlineVisibility = $cUser->getSetting('chat.online_status_visibility', 'everyone');
                                $cIsOnlineVisible = $isMe || ($cOnlineVisibility === 'everyone') || ($cOnlineVisibility === 'friends' && $fStatus === 'friends');
                                $cEffectiveOnline = $cIsOnlineVisible ? $cUser->is_online : false;

                                $cHex = ltrim($cUser->cover_color ?: '#313a46', '#');
                                if (strlen($cHex) == 3) {
                                    $cHex = $cHex[0].$cHex[0].$cHex[1].$cHex[1].$cHex[2].$cHex[2];
                                }
                                $cR = hexdec(substr($cHex, 0, 2));
                                $cG = hexdec(substr($cHex, 2, 2));
                                $cB = hexdec(substr($cHex, 4, 2));
                                $cAlpha = ($cUser->cover_opacity ?? 60) / 100;
                                $cRgbaCover = "rgba({$cR}, {$cG}, {$cB}, {$cAlpha})";
                                $cRgbaTop = "rgba({$cR}, {$cG}, {$cB}, " . max(0, $cAlpha - 0.25) . ")";
                                $cBlurPx = (int) ($cUser->cover_blur ?? 0);
                            @endphp
                            <div class="col-12 col-sm-6 col-xl-6 col-xxl-4 dashboard-contact-col"
                                data-search-name="{{ strtolower($cUser->name) }}"
                                data-search-email="{{ strtolower($cUser->email) }}"
                                data-search-phone="{{ strtolower($cUser->detail->telepon ?? '') }}"
                                data-search-city="{{ strtolower($cUser->detail->kabupaten_kota ?? '') }}"
                                data-search-job="{{ strtolower($cUser->detail->pekerjaan ?? '') }}"
                                data-friendship-status="{{ $fStatus }}"
                                data-is-online="{{ $cEffectiveOnline ? '1' : '0' }}"
                                data-is-me="{{ $isMe ? '1' : '0' }}"
                                data-user-id="{{ $cUser->id }}">
                                <div class="card card-h-100 border shadow-sm rounded-3 overflow-hidden mb-0 contact-grid-card">
                                    <!-- Cover Banner Background -->
                                    <div class="position-relative contact-grid-cover overflow-hidden"
                                        style="height: 115px; background-image: url('{{ $cUser->cover_bg_url }}'); background-position: {{ $cUser->cover_position_x }}% {{ $cUser->cover_position_y }}%; background-size: cover;">
                                        <!-- Dynamic User-Configured Overlay Layer (Color, Opacity & Blur) -->
                                        <div class="position-absolute top-0 start-0 end-0 bottom-0 contact-grid-overlay-layer"
                                            style="background: linear-gradient(180deg, {{ $cRgbaCover }} 0%, {{ $cRgbaTop }} 100%); backdrop-filter: {{ $cBlurPx > 0 ? 'blur('.$cBlurPx.'px)' : 'none' }}; -webkit-backdrop-filter: {{ $cBlurPx > 0 ? 'blur('.$cBlurPx.'px)' : 'none' }}; pointer-events: none; z-index: 1;"></div>
                                        
                                        <div class="position-absolute top-0 start-0 end-0 bottom-0 p-2 d-flex flex-column justify-content-between contact-grid-cover-overlay position-relative" style="z-index: 2; background: transparent;">
                                            <!-- Top Badges (Online + Like Action) -->
                                            <div class="d-flex justify-content-between align-items-start">
                                                <span class="badge {{ $cEffectiveOnline ? 'bg-success text-white' : 'bg-dark bg-opacity-75 text-white-50' }} fs-xxs py-0.5 px-1.5 rounded-pill shadow-sm"
                                                    title="{{ $cEffectiveOnline ? 'Online Sekarang' : ($cIsOnlineVisible ? $cUser->last_seen_human : 'Status privat') }}">
                                                    <i class="ti {{ $cEffectiveOnline ? 'ti-circle-filled text-white' : 'ti-clock' }} me-0.5"></i>
                                                    {{ $cEffectiveOnline ? 'Online' : 'Offline' }}
                                                </span>

                                                <!-- Like Button / Counter Float Badge -->
                                                @if ($isMe)
                                                    <span class="badge bg-dark bg-opacity-75 text-white fs-xxs py-1 px-2 rounded-pill shadow-sm" title="Total like profil Anda">
                                                        <i class="ti ti-heart-filled text-danger me-1"></i><span class="like-count">{{ $likesTotal }}</span> Suka
                                                    </span>
                                                @elseif ($cAllowLikes)
                                                    <button type="button"
                                                        class="btn btn-xs rounded-pill contact-like-btn {{ $isLiked ? 'liked active' : '' }}"
                                                        data-user-id="{{ $cUser->id }}"
                                                        data-user-name="{{ $cUser->name }}"
                                                        title="{{ $isLiked ? 'Batal Suka Profil' : 'Sukai Profil Pengguna Ini' }}">
                                                        <i class="ti {{ $isLiked ? 'ti-heart-filled text-danger' : 'ti-heart text-white' }} fs-12 me-1"></i>
                                                        <span class="like-count fw-bold">{{ $likesTotal }}</span>
                                                    </button>
                                                @else
                                                    <span class="badge bg-dark bg-opacity-50 text-white-50 fs-xxs py-1 px-2 rounded-pill shadow-sm" title="Pengguna ini menonaktifkan fitur suka">
                                                        <i class="ti ti-heart-off text-muted me-1"></i><span class="like-count">{{ $likesTotal }}</span>
                                                    </span>
                                                @endif
                                            </div>

                                            @if (!empty($cUser->motto))
                                                @php
                                                    $cMottoColor = $cUser->motto_color ?: '#ffffff';
                                                    $isDarkCMotto = in_array(strtolower($cMottoColor), ['#000000', '#111827', '#1f2937', '#0f172a', 'black']);
                                                    $cMottoShadow = $isDarkCMotto ? '0 1px 5px rgba(255, 255, 255, 0.85)' : '0 1px 5px rgba(0, 0, 0, 0.85)';
                                                @endphp
                                                <div class="text-center px-1 pb-3 mb-1">
                                                    <p class="mb-0 fst-italic contact-cover-motto"
                                                        style="color: {{ $cMottoColor }}; text-shadow: {{ $cMottoShadow }}; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"
                                                        title="{{ $cUser->motto }}">
                                                        "{{ $cUser->motto }}"
                                                    </p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Card Body -->
                                    <div class="card-body p-3 text-center d-flex flex-column position-relative" style="z-index: 3;">
                                        <!-- Overlapping Avatar -->
                                        <div class="position-relative d-inline-block mx-auto mb-2 contact-grid-avatar-wrapper" style="margin-top: -42px; z-index: 4;">
                                            <img src="{{ $cUser->avatar_url }}" alt="{{ $cUser->name }}"
                                                class="rounded-circle border border-3 border-white shadow-sm contact-grid-avatar position-relative" style="z-index: 4;">
                                            <span class="position-absolute bottom-0 end-0 border border-2 border-white rounded-circle {{ $cUser->is_online ? 'bg-success' : 'bg-secondary opacity-50' }}"
                                                style="width: 12px; height: 12px; transform: translate(10%, 10%); z-index: 5;"></span>
                                        </div>

                                        <h5 class="fw-bold text-dark fs-14 mb-0.5 text-truncate" title="{{ $cUser->name }}">
                                            {{ $cUser->name }}
                                            @if ($isMe)
                                                <span class="badge bg-primary text-white fs-xxs ms-1">Anda</span>
                                            @elseif ($fStatus === 'friends')
                                                <span class="badge bg-success-subtle text-success fs-xxs ms-1" title="Sudah Berteman"><i class="ti ti-user-check me-0.5"></i>Teman</span>
                                            @elseif ($fStatus === 'pending_sent')
                                                <span class="badge bg-warning-subtle text-warning fs-xxs ms-1" title="Menunggu Respon Ajakan"><i class="ti ti-clock me-0.5"></i>Terkirim</span>
                                            @elseif ($fStatus === 'pending_received')
                                                <span class="badge bg-info-subtle text-info fs-xxs ms-1" title="Mengajak Anda Berteman"><i class="ti ti-user-plus me-0.5"></i>Ajakan Masuk</span>
                                            @endif
                                        </h5>
                                        <p class="text-muted fs-12 mb-2 text-truncate" title="{{ $cUser->email }}">
                                            <i class="ti ti-mail me-1"></i>{{ $cUser->email }}
                                        </p>

                                        <!-- Meta Info List -->
                                        <ul class="list-unstyled text-muted fs-12 text-start mb-3 mt-auto pt-2 border-top">
                                            <li class="d-flex align-items-center justify-content-between mb-1.5">
                                                <span class="text-muted"><i class="ti ti-briefcase me-1 text-primary"></i>Pekerjaan:</span>
                                                <strong class="text-dark text-truncate ps-2" style="max-width: 140px;">
                                                    {{ $cUser->detail->pekerjaan ?? 'Belum diisi' }}
                                                </strong>
                                            </li>
                                            <li class="d-flex align-items-center justify-content-between mb-1.5">
                                                <span class="text-muted"><i class="ti ti-brand-whatsapp me-1 text-success"></i>Telepon / WA:</span>
                                                @if (!empty($cUser->detail?->telepon))
                                                    <a href="{{ $cUser->detail->telepon_wa_url }}" target="_blank"
                                                        class="text-success fw-semibold text-truncate ps-2 text-decoration-none d-inline-flex align-items-center"
                                                        style="max-width: 140px;" title="Hubungi via WhatsApp ({{ $cUser->detail->telepon }})">
                                                        {{ $cUser->detail->telepon }} <i class="ti ti-external-link fs-10 ms-1"></i>
                                                    </a>
                                                @else
                                                    <span class="text-muted fw-normal fst-italic ps-2">Belum diisi</span>
                                                @endif
                                            </li>
                                            <li class="d-flex align-items-center justify-content-between mb-1.5">
                                                <span class="text-muted"><i class="ti ti-map-pin me-1 text-danger"></i>Domisili:</span>
                                                <strong class="text-dark text-truncate ps-2" style="max-width: 140px;">
                                                    {{ $cUser->detail->kabupaten_kota ?? 'Belum diisi' }}
                                                </strong>
                                            </li>
                                            <li class="d-flex align-items-center justify-content-between mb-1.5">
                                                <span class="text-muted"><i class="ti ti-award me-1 text-warning"></i>Poin Login:</span>
                                                @if ($cShowPoints)
                                                    <strong class="text-dark">{{ number_format($cUser->login_count ?? 0) }} Poin</strong>
                                                @else
                                                    <span class="text-muted fw-normal fst-italic ps-2" title="Pengguna ini menyembunyikan poin login dari publik">
                                                        <i class="ti ti-eye-off me-0.5 fs-11"></i> Privat
                                                    </span>
                                                @endif
                                            </li>
                                            <li class="d-flex align-items-center justify-content-between">
                                                <span class="text-muted"><i class="ti ti-calendar me-1 text-info"></i>Bergabung:</span>
                                                <span class="text-dark">{{ $cUser->created_at->format('d M Y') }}</span>
                                            </li>
                                        </ul>

                                        <!-- Smart Friendship & Chat Action Buttons -->
                                        <div class="d-flex gap-1.5 justify-content-center contact-action-wrapper" data-user-id="{{ $cUser->id }}">
                                            @if ($isMe)
                                                <a href="{{ route('admin.profil-pengguna.index', ['tab' => 'ktp']) }}"
                                                    class="btn btn-sm btn-light border text-primary w-100 fw-semibold d-flex align-items-center justify-content-center gap-1 btn-profile-my-link">
                                                    <i class="ti ti-user"></i> Profil Saya
                                                </a>
                                            @elseif ($fStatus === 'friends')
                                                <div class="d-flex gap-1.5 w-100">
                                                    <a href="{{ route('admin.profil-pengguna.messages.index', ['user_id' => $cUser->id]) }}"
                                                        class="btn btn-sm btn-primary bg-primary text-white flex-grow-1 fw-semibold d-flex align-items-center justify-content-center gap-1">
                                                        <i class="ti ti-messages"></i> Chat
                                                    </a>
                                                    <div class="dropdown">
                                                        <button type="button" class="btn btn-sm btn-success-subtle text-success border border-success-subtle dropdown-toggle fw-semibold px-2"
                                                            data-bs-toggle="dropdown" aria-expanded="false" title="Menu Pertemanan">
                                                            <i class="ti ti-user-check me-0.5"></i> Teman
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                            <li>
                                                                <button type="button" class="dropdown-item text-danger d-flex align-items-center gap-1.5 btn-unfriend-action"
                                                                    data-user-id="{{ $cUser->id }}" data-user-name="{{ $cUser->name }}">
                                                                    <i class="ti ti-user-x text-danger"></i> Hapus Pertemanan
                                                                </button>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            @elseif ($fStatus === 'pending_sent')
                                                <button type="button" class="btn btn-sm btn-warning-subtle text-warning border border-warning-subtle w-100 fw-semibold d-flex align-items-center justify-content-center gap-1 btn-cancel-friend-action"
                                                    data-user-id="{{ $cUser->id }}" data-user-name="{{ $cUser->name }}">
                                                    <i class="ti ti-clock-pause"></i> Menunggu Respon <span class="badge bg-warning text-dark fs-xxs ms-1">Batal</span>
                                                </button>
                                            @elseif ($fStatus === 'pending_received')
                                                <div class="d-flex gap-1.5 w-100">
                                                    <button type="button" class="btn btn-sm btn-success text-white flex-grow-1 fw-semibold d-flex align-items-center justify-content-center gap-1 btn-accept-friend-action"
                                                        data-friendship-id="{{ $fModel->id ?? '' }}" data-user-name="{{ $cUser->name }}">
                                                        <i class="ti ti-check"></i> Terima
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger px-2 fw-semibold btn-reject-friend-action"
                                                        data-friendship-id="{{ $fModel->id ?? '' }}" data-user-name="{{ $cUser->name }}" title="Tolak Ajakan">
                                                        <i class="ti ti-x"></i>
                                                    </button>
                                                </div>
                                            @else
                                                @php
                                                    $cAllowFriendReq = $cUser->getSetting('privacy.allow_friend_requests', 'everyone');
                                                    $cWhoCanMsg = $cUser->getSetting('chat.who_can_message', 'everyone');
                                                    $cCanMsg = $cWhoCanMsg === 'everyone';
                                                @endphp
                                                <div class="d-flex gap-1.5 w-100">
                                                    @if ($cAllowFriendReq !== 'none')
                                                        <button type="button" class="btn btn-sm btn-outline-primary flex-grow-1 fw-semibold d-inline-flex align-items-center justify-content-center gap-1 btn-add-friend-action"
                                                            data-user-id="{{ $cUser->id }}" data-user-name="{{ $cUser->name }}">
                                                            <i class="ti ti-user-plus"></i> Tambah Teman
                                                        </button>
                                                    @else
                                                        <span class="btn btn-sm btn-light border text-muted flex-grow-1 fs-12 disabled" title="Pengguna ini membatasi ajakan berteman">
                                                            <i class="ti ti-lock me-1"></i> Privat
                                                        </span>
                                                    @endif
                                                    @if ($cCanMsg)
                                                        <a href="{{ route('admin.profil-pengguna.messages.index', ['user_id' => $cUser->id]) }}"
                                                            class="btn btn-sm btn-light border text-muted px-2" title="Kirim Pesan Langsung">
                                                            <i class="ti ti-messages"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5 text-muted">
                                <i class="ti ti-users-minus fs-32 text-muted mb-2 d-block"></i>
                                <p class="fs-13 mb-0">Belum ada data pengguna aktif terdaftar.</p>
                            </div>
                        @endforelse
                    </div>

                    <div id="dashboard-contacts-empty" class="text-center py-5 text-muted d-none">
                        <i class="ti ti-search-off fs-32 text-muted mb-2 d-block"></i>
                        <p class="fs-13 mb-0">Tidak ada pengguna yang cocok dengan filter atau kriteria pencarian.</p>
                    </div>

                    <!-- Tombol Anak Panah Muat Lebih Banyak -->
                    <div class="text-center pt-4 pb-2" id="dashboard-contacts-loadmore-container">
                        <button type="button" id="dashboard-contacts-loadmore-btn" class="btn btn-sm btn-outline-primary rounded-pill px-4 py-1.5 shadow-sm fw-semibold d-inline-flex align-items-center gap-1.5">
                            <span>Tampilkan 12 Pengguna Berikutnya</span>
                            <i class="ti ti-chevron-down fs-16 animated-bounce-down"></i>
                        </button>
                        <div class="text-muted fs-12 mt-3" id="dashboard-contacts-loadmore-info">
                            Menampilkan <span id="contacts-visible-count" class="fw-semibold text-dark">{{ min(12, $contactUsers->count()) }}</span> dari <span id="contacts-total-count" class="fw-semibold text-dark">{{ $contactUsers->count() }}</span> pengguna
                        </div>
                    </div>

                    <!-- 2. TAMPILAN TERPADU SEMUA RIWAYAT -->
                    <div id="dashboard-unified-history-container" class="d-none">
                        <!-- History Header / Info Bar with Date Range Quick Filter -->
                        <div class="d-flex flex-column flex-md-row justify-content-center justify-content-md-between align-items-center text-center text-md-start gap-2.5 gap-md-3 py-2.5 mb-3.5 border-bottom">
                            <!-- Baris 1: Judul Linimasa Riwayat -->
                            <div class="d-flex align-items-center justify-content-center mb-1 mb-md-0 flex-shrink-0">
                                <span class="badge bg-primary-subtle text-primary fs-12 px-2.5 py-1.5 rounded-pill fw-semibold text-wrap text-md-nowrap">
                                    <i class="ti ti-history me-1"></i> Linimasa Riwayat Aktivitas &amp; Interaksi Terpadu
                                </span>
                            </div>

                            <!-- Baris 2 & 3 di Mobile / Sisi Kanan di Desktop -->
                            <div class="d-flex flex-column flex-md-row align-items-center justify-content-center justify-content-md-end gap-2 gap-md-3 w-100 w-md-auto">
                                <!-- Baris 2: Label Periode & Select Dropdown -->
                                <div class="d-flex align-items-center justify-content-center gap-1.5">
                                    <label for="dashboard-history-period" class="fs-12 text-muted mb-0 text-nowrap">
                                        <i class="ti ti-calendar me-1"></i> Periode:
                                    </label>
                                    <select id="dashboard-history-period" class="form-select form-select-sm py-1 ps-2 pe-4 fs-12 fw-medium border shadow-none" style="width: auto; min-width: 160px;">
                                        <option value="all" selected>Semua Waktu</option>
                                        <option value="today">Hari Ini</option>
                                        <option value="7days">7 Hari Terakhir</option>
                                        <option value="30days">30 Hari Terakhir</option>
                                    </select>
                                </div>

                                <!-- Baris 3: Total Riwayat -->
                                <div class="text-center text-md-end text-muted fs-12 text-nowrap flex-shrink-0">
                                    Total <span class="fw-bold text-dark" id="history-header-total-count">{{ $allActivityHistories->count() }}</span> riwayat
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive rounded border mt-2">
                            <table class="table table-hover align-middle mb-0 w-100" id="table-unified-history">
                                <thead class="table-light align-middle text-center text-nowrap">
                                    <tr>
                                        <th class="align-middle text-center text-nowrap" style="width: 45px;">#</th>
                                        <th class="align-middle text-center text-nowrap" style="width: 22%;">Pengguna / Pihak Terkait</th>
                                        <th class="align-middle text-center text-nowrap" style="width: 16%;">Jenis Riwayat</th>
                                        <th class="align-middle text-center" style="width: auto;">Keterangan &amp; Rincian Aktivitas</th>
                                        <th class="align-middle text-center text-nowrap" style="width: 120px;">Waktu (WIB)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($allActivityHistories as $idx => $act)
                                        @php
                                            $u = $act->user;
                                            $catTooltip = match($act->category) {
                                                'friendship' => 'Aktivitas pertemanan dan ajakan terhubung antar pengguna',
                                                'like' => 'Apresiasi suka pada profil pengguna',
                                                'chat' => 'Interaksi pesan obrolan langsung',
                                                'media' => 'Pembaruan foto profil avatar atau foto sampul akun',
                                                default => 'Catatan riwayat aktivitas pengguna'
                                            };
                                        @endphp
                                        <tr class="unified-history-row" data-history-category="{{ $act->category }}" data-history-time="{{ $act->time ? $act->time->timestamp : 0 }}" data-search-text="{{ $act->search_text }}">
                                            <td class="text-center fw-medium text-muted align-middle">{{ $idx + 1 }}</td>
                                            <td class="align-middle">
                                                <div class="d-flex align-items-center gap-2">
                                                    <img src="{{ $u?->avatar_url ?? asset('assets/images/users/user-default.jpg') }}" alt="{{ $u?->name ?? 'User' }}" class="rounded-circle border flex-shrink-0" style="width: 34px; height: 34px; object-fit: cover;">
                                                    <div class="min-w-0">
                                                        <div class="fw-semibold text-dark fs-13 text-truncate">
                                                            {{ $u?->name ?? 'Pengguna' }}
                                                            @if ($u?->id === auth()->id())
                                                                <span class="badge bg-primary-subtle text-primary fs-xxs ms-0.5">Anda</span>
                                                            @endif
                                                        </div>
                                                        <div class="text-muted fs-11 text-truncate">{{ $u?->email ?? '-' }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center align-middle">
                                                <span class="badge {{ $act->category_badge }} px-2.5 py-1 rounded-pill fw-semibold d-inline-flex align-items-center gap-1 text-nowrap"
                                                    title="{{ $catTooltip }}" data-bs-toggle="tooltip">
                                                    <i class="{{ $act->icon }}"></i> {{ $act->category_label }}
                                                </span>
                                            </td>
                                            <td class="align-middle">
                                                <div class="fw-semibold text-dark fs-13 d-flex flex-wrap align-items-center gap-1.5 mb-1">
                                                    <span>{{ $act->title }}</span>
                                                    <span class="badge {{ $act->status_badge }} fs-xxs rounded-pill">{{ $act->category === 'friendship' ? 'Status' : 'Log' }}</span>
                                                </div>
                                                <div class="text-muted fs-12 text-wrap lh-sm" style="word-break: break-word;">
                                                    {{ $act->description }}
                                                </div>
                                            </td>
                                            <td class="text-center text-nowrap align-middle">
                                                <div class="fw-semibold text-dark fs-12">{{ $act->time ? $act->time->format('d M Y') : '-' }}</div>
                                                <div class="text-muted fs-11">{{ $act->time ? $act->time->format('H:i') . ' WIB' : '-' }}</div>
                                                <div class="text-muted opacity-75 fs-xxs">{{ $act->time_diff }}</div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr id="unified-history-no-data-row">
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="ti ti-history-off fs-32 text-muted d-block mb-1.5"></i>
                                                <p class="fs-13 mb-0">Belum ada catatan riwayat aktivitas dan interaksi tercatat.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                    <tr id="unified-history-empty-filter-row" class="d-none">
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="ti ti-search-off fs-32 text-muted d-block mb-1.5"></i>
                                            <p class="fs-13 mb-0">Tidak ada riwayat aktivitas yang sesuai dengan filter atau kriteria pencarian.</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Tombol Muat Lebih Banyak Riwayat -->
                        <div class="text-center pt-4 mt-3 pb-2" id="dashboard-history-loadmore-container">
                            <button type="button" id="dashboard-history-loadmore-btn" class="btn btn-sm btn-outline-primary rounded-pill px-4 py-1.5 shadow-sm fw-semibold d-inline-flex align-items-center gap-1.5">
                                <span>Tampilkan 10 Riwayat Berikutnya</span>
                                <i class="ti ti-chevron-down fs-16 animated-bounce-down"></i>
                            </button>
                            <div class="text-muted fs-12 mt-2" id="dashboard-history-loadmore-info">
                                Menampilkan <span id="history-visible-count" class="fw-semibold text-dark">{{ min(10, $allActivityHistories->count()) }}</span> dari <span id="history-total-count" class="fw-semibold text-dark">{{ $allActivityHistories->count() }}</span> riwayat aktivitas
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- 👉 KOLOM KANAN: WIDGET-WIDGET SESUAI ROLE                                 -->
        <!-- ========================================================================= -->
        <div class="col-12 col-lg-5 col-xl-5 col-xxl-4">
            <div class="d-flex flex-column gap-3">
                @if (auth()->user()->hasAnyRole(['superadmin', 'admin']))
                    <!-- ================================================================= -->
                    <!-- 👑 WIDGET UNTUK ADMINISTRATOR (SUPERADMIN & ADMIN)                -->
                    <!-- ================================================================= -->

                    <!-- 1. Pusat Pintasan Cepat Admin (Manajemen Pengguna & Dukungan Aplikasi) -->
                    <div class="card shadow-sm border-0 mb-0">
                        <div class="card-header bg-white py-3 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start gap-2 gap-md-0">
                            <h5 class="card-title mb-0 fw-bold d-flex flex-column flex-md-row align-items-center">
                                <i class="ti ti-bolt text-warning me-0 me-md-1.5 fs-20 fs-md-16 mb-1 mb-md-0"></i>
                                <span>Pusat Akses Pintas Modul</span>
                            </h5>
                            <span class="badge bg-primary-subtle text-primary font-monospace">12 Modul Utama</span>
                        </div>
                        <div class="card-body p-0">
                            <ul class="nav nav-tabs nav-justified nav-bordered bg-light-subtle flex-nowrap" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button type="button" class="nav-link active py-2 fs-13 text-nowrap" id="tab-shortcut-users-btn" data-bs-toggle="tab" data-bs-target="#tab-shortcut-users" role="tab" aria-controls="tab-shortcut-users" aria-selected="true" title="Manajemen Pengguna (6 Modul)">
                                        <i class="ti ti-users me-0 me-md-1.5 text-primary"></i>
                                        <span class="d-none d-md-inline text-nowrap">Manajemen Pengguna</span>
                                        <span class="badge bg-primary-subtle text-primary ms-1 font-monospace">6</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button type="button" class="nav-link py-2 fs-13 text-nowrap" id="tab-shortcut-app-btn" data-bs-toggle="tab" data-bs-target="#tab-shortcut-app" role="tab" aria-controls="tab-shortcut-app" aria-selected="false" title="Dukungan Aplikasi (6 Modul)">
                                        <i class="ti ti-settings-cog me-0 me-md-1.5 text-info"></i>
                                        <span class="d-none d-md-inline text-nowrap">Dukungan Aplikasi</span>
                                        <span class="badge bg-info-subtle text-info ms-1 font-monospace">6</span>
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content p-3">
                                <!-- Tab 1: Manajemen Pengguna (6 Menu) -->
                                <div class="tab-pane show active" id="tab-shortcut-users">
                                    <div class="row g-2">
                                        <div class="col-6 col-sm-4">
                                            <a href="{{ route('admin.manajemenpengguna.users.index') }}" class="quick-action-tile">
                                                <div class="quick-action-icon bg-primary-subtle text-primary">
                                                    <i class="ti ti-users"></i>
                                                </div>
                                                <span class="fw-semibold fs-13 text-center text-truncate w-100">Data Pengguna</span>
                                                <span class="fs-xxs text-muted mt-0.5 text-truncate w-100 text-center">Kelola user</span>
                                            </a>
                                        </div>
                                        <div class="col-6 col-sm-4">
                                            <a href="{{ route('admin.manajemenpengguna.data-login.index') }}" class="quick-action-tile">
                                                <div class="quick-action-icon bg-success-subtle text-success">
                                                    <i class="ti ti-history"></i>
                                                </div>
                                                <span class="fw-semibold fs-13 text-center text-truncate w-100">Data Login</span>
                                                <span class="fs-xxs text-muted mt-0.5 text-truncate w-100 text-center">Log aktivitas</span>
                                            </a>
                                        </div>
                                        <div class="col-6 col-sm-4">
                                            <a href="{{ route('admin.manajemenpengguna.role.index') }}" class="quick-action-tile">
                                                <div class="quick-action-icon bg-info-subtle text-info">
                                                    <i class="ti ti-shield-lock"></i>
                                                </div>
                                                <span class="fw-semibold fs-13 text-center text-truncate w-100">Role Pengguna</span>
                                                <span class="fs-xxs text-muted mt-0.5 text-truncate w-100 text-center">Peran &amp; hirarki</span>
                                            </a>
                                        </div>
                                        <div class="col-6 col-sm-4">
                                            <a href="{{ route('admin.manajemenpengguna.permission.index') }}" class="quick-action-tile">
                                                <div class="quick-action-icon bg-warning-subtle text-warning">
                                                    <i class="ti ti-key"></i>
                                                </div>
                                                <span class="fw-semibold fs-13 text-center text-truncate w-100">Permission</span>
                                                <span class="fs-xxs text-muted mt-0.5 text-truncate w-100 text-center">Master hak izin</span>
                                            </a>
                                        </div>
                                        <div class="col-6 col-sm-4">
                                            <a href="{{ route('admin.manajemenpengguna.akses-role.index') }}" class="quick-action-tile">
                                                <div class="quick-action-icon bg-purple-subtle text-purple">
                                                    <i class="ti ti-lock-access"></i>
                                                </div>
                                                <span class="fw-semibold fs-13 text-center text-truncate w-100">Akses Role</span>
                                                <span class="fs-xxs text-muted mt-0.5 text-truncate w-100 text-center">Matriks izin</span>
                                            </a>
                                        </div>
                                        <div class="col-6 col-sm-4">
                                            <a href="{{ route('admin.manajemenpengguna.akses-user.index') }}" class="quick-action-tile">
                                                <div class="quick-action-icon bg-danger-subtle text-danger">
                                                    <i class="ti ti-user-shield"></i>
                                                </div>
                                                <span class="fw-semibold fs-13 text-center text-truncate w-100">Akses User</span>
                                                <span class="fs-xxs text-muted mt-0.5 text-truncate w-100 text-center">Izin langsung</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tab 2: Dukungan Aplikasi (6 Menu) -->
                                <div class="tab-pane" id="tab-shortcut-app">
                                    <div class="row g-2">
                                        <div class="col-6 col-sm-4">
                                            <a href="{{ route('admin.dukunganaplikasi.profil-aplikasi.index') }}" class="quick-action-tile">
                                                <div class="quick-action-icon bg-primary-subtle text-primary">
                                                    <i class="ti ti-id"></i>
                                                </div>
                                                <span class="fw-semibold fs-13 text-center text-truncate w-100">Profil Aplikasi</span>
                                                <span class="fs-xxs text-muted mt-0.5 text-truncate w-100 text-center">Identitas &amp; meta</span>
                                            </a>
                                        </div>
                                        <div class="col-6 col-sm-4">
                                            <a href="{{ route('admin.dukunganaplikasi.fitur-aplikasi.index') }}" class="quick-action-tile">
                                                <div class="quick-action-icon bg-danger-subtle text-danger">
                                                    <i class="ti ti-settings-cog"></i>
                                                </div>
                                                <span class="fw-semibold fs-13 text-center text-truncate w-100">Fitur Aplikasi</span>
                                                <span class="fs-xxs text-muted mt-0.5 text-truncate w-100 text-center">Pusat kontrol</span>
                                            </a>
                                        </div>
                                        <div class="col-6 col-sm-4">
                                            <a href="{{ route('admin.dukunganaplikasi.menu.index') }}" class="quick-action-tile">
                                                <div class="quick-action-icon bg-info-subtle text-info">
                                                    <i class="ti ti-layout-sidebar"></i>
                                                </div>
                                                <span class="fw-semibold fs-13 text-center text-truncate w-100">Manajemen Menu</span>
                                                <span class="fs-xxs text-muted mt-0.5 text-truncate w-100 text-center">Sidebar menu</span>
                                            </a>
                                        </div>
                                        <div class="col-6 col-sm-4">
                                            <a href="{{ route('admin.dukunganaplikasi.translation.index') }}" class="quick-action-tile">
                                                <div class="quick-action-icon bg-success-subtle text-success">
                                                    <i class="ti ti-language"></i>
                                                </div>
                                                <span class="fw-semibold fs-13 text-center text-truncate w-100">Kamus Bahasa</span>
                                                <span class="fs-xxs text-muted mt-0.5 text-truncate w-100 text-center">Bilingual i18n</span>
                                            </a>
                                        </div>
                                        <div class="col-6 col-sm-4">
                                            <a href="{{ route('admin.dukunganaplikasi.backup-db.index') }}" class="quick-action-tile">
                                                <div class="quick-action-icon bg-warning-subtle text-warning">
                                                    <i class="ti ti-database"></i>
                                                </div>
                                                <span class="fw-semibold fs-13 text-center text-truncate w-100">Backup Database</span>
                                                <span class="fs-xxs text-muted mt-0.5 text-truncate w-100 text-center">Cadangan SQL</span>
                                            </a>
                                        </div>
                                        <div class="col-6 col-sm-4">
                                            <a href="{{ route('admin.dukunganaplikasi.konfigurasi-website.index') }}" class="quick-action-tile">
                                                <div class="quick-action-icon bg-purple-subtle text-purple">
                                                    <i class="ti ti-world-www"></i>
                                                </div>
                                                <span class="fw-semibold fs-13 text-center text-truncate w-100">Konfigurasi Web</span>
                                                <span class="fs-xxs text-muted mt-0.5 text-truncate w-100 text-center">Tema &amp; landing</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Pusat Aksi Tertunda (Pending Approvals & Deactivations) -->
                    <div class="card shadow-sm border-0 mb-0">
                        <div class="card-header bg-primary text-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start gap-2 gap-md-0">
                            <h5 class="card-title text-white mb-0 fw-bold d-flex flex-column flex-md-row align-items-center">
                                <i class="ti ti-bell-ringing me-0 me-md-1.5 fs-20 fs-md-16 mb-1 mb-md-0"></i>
                                <span>Pusat Tindakan &amp; Permohonan Tertunda</span>
                            </h5>
                            <span class="badge bg-white text-primary fw-bold font-monospace">
                                {{ $userStats['pending'] + $userStats['pending_deactivations'] }} Menunggu
                            </span>
                        </div>
                        <div class="card-body p-0">
                            <ul class="nav nav-tabs nav-justified nav-bordered bg-light-subtle flex-nowrap" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button type="button" class="nav-link active py-2 fs-13 text-nowrap" id="tab-pending-approvals-btn" data-bs-toggle="tab" data-bs-target="#tab-pending-approvals" role="tab" aria-controls="tab-pending-approvals" aria-selected="true" title="Pendaftaran Baru ({{ $pendingApprovals->count() }})">
                                        <i class="ti ti-user-plus me-0 me-md-1.5"></i>
                                        <span class="d-none d-md-inline text-nowrap">Pendaftaran Baru</span>
                                        <span class="badge bg-primary-subtle text-primary ms-1 font-monospace">{{ $pendingApprovals->count() }}</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button type="button" class="nav-link py-2 fs-13 text-nowrap" id="tab-pending-deactivations-btn" data-bs-toggle="tab" data-bs-target="#tab-pending-deactivations" role="tab" aria-controls="tab-pending-deactivations" aria-selected="false" title="Permohonan Nonaktif ({{ $pendingDeactivations->count() }})">
                                        <i class="ti ti-user-x me-0 me-md-1.5"></i>
                                        <span class="d-none d-md-inline text-nowrap">Permohonan Nonaktif</span>
                                        <span class="badge bg-danger-subtle text-danger ms-1 font-monospace">{{ $pendingDeactivations->count() }}</span>
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content p-3">
                                <!-- Tab Pendaftaran Baru -->
                                <div class="tab-pane show active" id="tab-pending-approvals">
                                    @if ($pendingApprovals->isEmpty())
                                        <div class="text-center py-4 text-muted">
                                            <i class="ti ti-circle-check fs-24 text-success d-block mb-1.5"></i>
                                            <p class="fs-13 mb-0">Tidak ada pendaftaran pengguna baru yang menunggu persetujuan.</p>
                                        </div>
                                    @else
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle mb-0 dashboard-mini-table">
                                                <thead class="align-middle text-center text-nowrap">
                                                    <tr>
                                                        <th>Pengguna</th>
                                                        <th>Email</th>
                                                        <th>Waktu</th>
                                                        <th>Aksi Cepat</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($pendingApprovals as $pUser)
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <img src="{{ $pUser->avatar_url }}" alt="{{ $pUser->name }}" class="dashboard-user-avatar">
                                                                    <span class="fw-semibold text-dark">{{ $pUser->name }}</span>
                                                                </div>
                                                            </td>
                                                            <td class="text-muted fs-12">{{ $pUser->email }}</td>
                                                            <td class="text-center text-muted fs-12">{{ $pUser->created_at->diffForHumans() }}</td>
                                                            <td class="text-center text-nowrap">
                                                                <div class="d-inline-flex align-items-center gap-1">
                                                                    <form action="{{ route('admin.manajemenpengguna.users.approve', $pUser->id) }}" method="POST" class="d-inline">
                                                                        @csrf
                                                                        <button type="button" class="btn btn-xs btn-success text-white px-2 py-1 rounded btn-quick-approve-user" data-user-name="{{ $pUser->name }}" title="Setujui &amp; Aktifkan Akun">
                                                                            <i class="ti ti-check"></i>
                                                                        </button>
                                                                    </form>
                                                                    <a href="{{ route('admin.manajemenpengguna.users.index') }}" class="btn btn-xs btn-light border px-2 py-1 rounded" title="Lihat di Tabel Pengguna">
                                                                        <i class="ti ti-eye"></i>
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>

                                <!-- Tab Permohonan Nonaktif -->
                                <div class="tab-pane" id="tab-pending-deactivations">
                                    @if ($pendingDeactivations->isEmpty())
                                        <div class="text-center py-4 text-muted">
                                            <i class="ti ti-circle-check fs-24 text-success d-block mb-1.5"></i>
                                            <p class="fs-13 mb-0">Tidak ada permohonan penonaktifan akun yang menunggu tindakan.</p>
                                        </div>
                                    @else
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle mb-0 dashboard-mini-table">
                                                <thead class="align-middle text-center text-nowrap">
                                                    <tr>
                                                        <th>Pengguna</th>
                                                        <th>Alasan Permohonan</th>
                                                        <th>Diajukan</th>
                                                        <th>Aksi Cepat</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($pendingDeactivations as $dUser)
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <img src="{{ $dUser->avatar_url }}" alt="{{ $dUser->name }}" class="dashboard-user-avatar">
                                                                    <span class="fw-semibold text-dark">{{ $dUser->name }}</span>
                                                                </div>
                                                            </td>
                                                            <td class="text-muted fs-12 text-truncate" style="max-width: 140px;">
                                                                {{ $dUser->deactivation_reason ?? 'Tidak mencantumkan alasan' }}
                                                            </td>
                                                            <td class="text-center text-muted fs-12">{{ \Carbon\Carbon::parse($dUser->deactivation_requested_at)->diffForHumans() }}</td>
                                                            <td class="text-center text-nowrap">
                                                                <div class="d-inline-flex align-items-center gap-1">
                                                                    <form action="{{ route('admin.manajemenpengguna.users.deactivate', $dUser->id) }}" method="POST" class="d-inline">
                                                                        @csrf
                                                                        <button type="button" class="btn btn-xs btn-danger text-white px-2 py-1 rounded btn-quick-approve-deact" data-user-name="{{ $dUser->name }}" title="Setujui Penonaktifan Akun">
                                                                            <i class="ti ti-check"></i>
                                                                        </button>
                                                                    </form>
                                                                    <a href="{{ route('admin.manajemenpengguna.users.index') }}" class="btn btn-xs btn-light border px-2 py-1 rounded" title="Lihat di Tabel Pengguna">
                                                                        <i class="ti ti-eye"></i>
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Grafik Tren Aktivitas Login & Pendaftaran -->
                    <div class="card shadow-sm border-0 mb-0">
                        <div class="card-header bg-white py-3 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start gap-2 gap-md-0">
                            <h5 class="card-title mb-0 fw-bold d-flex flex-column flex-md-row align-items-center">
                                <i class="ti ti-chart-area-line text-primary me-0 me-md-1.5 fs-20 fs-md-16 mb-1 mb-md-0"></i>
                                <span>Tren Aktivitas Login (7 Hari Terakhir)</span>
                            </h5>
                            <span class="badge bg-primary-subtle text-primary fs-xs font-monospace">Real-Time Sync</span>
                        </div>
                        <div class="card-body p-3">
                            <div id="chart-logins-trend"></div>
                        </div>
                    </div>

                    <!-- 4. Grafik Donut Distribusi Role Spatie -->
                    <div class="card shadow-sm border-0 mb-0">
                        <div class="card-header bg-white py-3 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start gap-2 gap-md-0">
                            <h5 class="card-title mb-0 fw-bold d-flex flex-column flex-md-row align-items-center">
                                <i class="ti ti-chart-pie text-primary me-0 me-md-1.5 fs-20 fs-md-16 mb-1 mb-md-0"></i>
                                <span>Distribusi Peran Pengguna</span>
                            </h5>
                            <span class="badge bg-light text-dark border fs-xs">Spatie Roles</span>
                        </div>
                        <div class="card-body p-3">
                            <div id="chart-roles-donut"></div>
                        </div>
                    </div>

                    <!-- 5. Pesan & Obrolan Terkini -->
                    <div class="card shadow-sm border-0 mb-0">
                        <div class="card-header bg-white py-3 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start gap-2.5 gap-md-0">
                            <h5 class="card-title mb-0 fw-bold d-flex flex-column flex-md-row align-items-center">
                                <i class="ti ti-messages text-primary me-0 me-md-1.5 fs-20 fs-md-16 mb-1 mb-md-0"></i>
                                <span>Pesan &amp; Obrolan Terkini</span>
                            </h5>
                            <a href="{{ route('admin.profil-pengguna.messages.index') }}" class="btn btn-xs btn-primary bg-primary text-white px-2.5 py-1.5 rounded" title="Buka Chat Hub">
                                Buka Chat Hub
                            </a>
                        </div>
                        <div class="card-body p-3">
                            <div class="d-flex flex-column">
                                @forelse ($recentMessages as $msg)
                                    @php
                                        $isMe = $msg->sender_id === auth()->id();
                                        $partner = $isMe ? $msg->receiver : $msg->sender;
                                    @endphp
                                    <a href="{{ route('admin.profil-pengguna.messages.index', ['user_id' => $partner->id ?? '']) }}" class="chat-preview-item">
                                        <div class="chat-avatar-wrapper">
                                            <img src="{{ $partner?->avatar_url ?? asset('assets/images/users/user-default.jpg') }}" alt="{{ $partner->name ?? 'User' }}" class="chat-preview-avatar">
                                        </div>
                                        <div class="chat-content-box">
                                            <div class="chat-preview-header">
                                                <span class="chat-preview-name">{{ $partner->name ?? 'Pengguna' }}</span>
                                                <span class="chat-preview-time"><i class="ti ti-clock me-1"></i>{{ $msg->created_at->diffForHumans() }}</span>
                                            </div>
                                            <p class="chat-preview-body mb-0">
                                                @if ($isMe)
                                                    <span class="text-primary fw-semibold me-1">Anda:</span>
                                                @endif
                                                {{ $msg->body ?: ($msg->attachment_name ? 'Mengirim lampiran berkas' : ($msg->reason ? 'Alasan: ' . $msg->reason : 'Pesan')) }}
                                            </p>
                                        </div>
                                    </a>
                                @empty
                                    <div class="text-center py-4 text-muted">
                                        <i class="ti ti-message-off fs-24 text-muted d-block mb-1.5"></i>
                                        <p class="fs-13 mb-0">Belum ada obrolan terkini.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- 6. Tabel Aktivitas Login Terkini -->
                    <div class="card shadow-sm border-0 mb-0">
                        <div class="card-header bg-white py-3 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start gap-2.5 gap-md-0">
                            <h5 class="card-title mb-0 fw-bold d-flex flex-column flex-md-row align-items-center">
                                <i class="ti ti-history text-primary me-0 me-md-1.5 fs-20 fs-md-16 mb-1 mb-md-0"></i>
                                <span>Riwayat Aktivitas Login Pengguna Terkini</span>
                            </h5>
                            <a href="{{ route('admin.manajemenpengguna.data-login.index') }}" class="btn btn-xs btn-light border px-2.5 py-1.5 rounded" title="Lihat Semua Log">
                                Lihat Semua Log <i class="ti ti-arrow-right ms-1"></i>
                            </a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 dashboard-mini-table">
                                    <thead class="align-middle text-center text-nowrap">
                                        <tr>
                                            <th>Pengguna</th>
                                            <th>Peran</th>
                                            <th>Alamat IP</th>
                                            <th>Perangkat</th>
                                            <th>Waktu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($recentLogins as $lLog)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <img src="{{ $lLog->user?->avatar_url ?? asset('assets/images/users/user-default.jpg') }}" alt="{{ $lLog->user->name ?? 'User' }}" class="dashboard-user-avatar">
                                                        <div>
                                                            <span class="fw-semibold text-dark d-block">{{ $lLog->user->name ?? 'User #' . $lLog->user_id }}</span>
                                                            <span class="text-muted fs-xxs">{{ $lLog->user->email ?? '-' }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    @if ($lLog->user && $lLog->user->roles->isNotEmpty())
                                                        @foreach ($lLog->user->roles as $r)
                                                            <span class="badge bg-secondary-subtle text-dark fs-xxs">{{ strtoupper($r->name) }}</span>
                                                        @endforeach
                                                    @else
                                                        <span class="badge bg-light text-muted fs-xxs">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center font-monospace fs-12 text-muted">{{ $lLog->ip_address }}</td>
                                                <td class="text-center text-muted fs-12">
                                                    <i class="ti ti-device-desktop me-1"></i>{{ $lLog->user_agent ? Str::limit($lLog->user_agent, 18) : 'Web Client' }}
                                                </td>
                                                <td class="text-center text-muted fs-12">
                                                    {{ \Carbon\Carbon::parse($lLog->login_at)->diffForHumans() }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat aktivitas login tercatat.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                @else
                    <!-- ================================================================= -->
                    <!-- 👤 WIDGET UNTUK PENGGUNA UMUM (ROLE: USER)                         -->
                    <!-- ================================================================= -->

                    <!-- 1. Pusat Pintasan Pengguna -->
                    <div class="card shadow-sm border-0 mb-0">
                        <div class="card-header bg-white py-3 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start gap-2 gap-md-0">
                            <h5 class="card-title mb-0 fw-bold d-flex flex-column flex-md-row align-items-center">
                                <i class="ti ti-bolt text-warning me-0 me-md-1.5 fs-20 fs-md-16 mb-1 mb-md-0"></i>
                                <span>Pusat Akses Pintas Pengguna</span>
                            </h5>
                            <span class="badge bg-light text-dark border fs-xs">Shortcuts</span>
                        </div>
                        <div class="card-body p-3">
                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <a href="{{ route('admin.profil-pengguna.index') }}" class="quick-action-tile">
                                        <div class="quick-action-icon bg-primary-subtle text-primary">
                                            <i class="ti ti-user-edit"></i>
                                        </div>
                                        <span class="fw-semibold fs-13 text-center">Edit Profil &amp; Foto</span>
                                        <span class="fs-xxs text-muted mt-0.5">Perbarui biodata dan avatar</span>
                                    </a>
                                </div>
                                <div class="col-sm-6">
                                    <a href="{{ route('admin.profil-pengguna.messages.index') }}" class="quick-action-tile">
                                        <div class="quick-action-icon bg-info-subtle text-info">
                                            <i class="ti ti-messages"></i>
                                        </div>
                                        <span class="fw-semibold fs-13 text-center">Pesan &amp; Obrolan</span>
                                        <span class="fs-xxs text-muted mt-0.5">Komunikasi dengan rekan</span>
                                    </a>
                                </div>
                                <div class="col-sm-6">
                                    <a href="{{ route('admin.profil-pengguna.index', ['tab' => 'ktp']) }}" class="quick-action-tile btn-profile-my-link">
                                        <div class="quick-action-icon bg-success-subtle text-success">
                                            <i class="ti ti-id"></i>
                                        </div>
                                        <span class="fw-semibold fs-13 text-center">Kartu Profil Saya</span>
                                        <span class="fs-xxs text-muted mt-0.5">Lihat pratinjau publik</span>
                                    </a>
                                </div>
                                <div class="col-sm-6">
                                    <a href="{{ route('template.documentation.changelog') }}" class="quick-action-tile">
                                        <div class="quick-action-icon bg-secondary-subtle text-secondary">
                                            <i class="ti ti-git-branch"></i>
                                        </div>
                                        <span class="fw-semibold fs-13 text-center">Riwayat &amp; Rilis</span>
                                        <span class="fs-xxs text-muted mt-0.5">Changelog Sistem</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Status Akun & Keamanan -->
                    <div class="card shadow-sm border-0 mb-0">
                        <div class="card-header bg-white py-3 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start gap-2 gap-md-0">
                            <h5 class="card-title mb-0 fw-bold d-flex flex-column flex-md-row align-items-center">
                                <i class="ti ti-shield-check text-primary me-0 me-md-1.5 fs-20 fs-md-16 mb-1 mb-md-0"></i>
                                <span>Status Akun &amp; Keamanan</span>
                            </h5>
                            <span class="badge bg-success-subtle text-success">Aktif &amp; Terverifikasi</span>
                        </div>
                        <div class="card-body p-3.5">
                            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle border" style="width: 54px; height: 54px; object-fit: cover; object-position: top;">
                                <div>
                                    <h6 class="fw-bold mb-0.5 text-dark">{{ $user->name }}</h6>
                                    <span class="text-muted fs-12 d-block mb-1">{{ $user->email }}</span>
                                    <span class="badge bg-primary-subtle text-primary fs-xxs">Pengguna Terdaftar</span>
                                </div>
                            </div>
                            <div class="fs-13 text-muted">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Bergabung Sejak:</span>
                                    <strong class="text-dark">{{ $user->created_at->translatedFormat('d F Y') }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Total Sesi Masuk:</span>
                                    <strong class="text-dark">{{ $totalMyLogins }} Kali</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Status Keamanan:</span>
                                    <span class="text-success fw-semibold"><i class="ti ti-lock me-1"></i>Terkonfigurasi</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Obrolan & Pesan Saya -->
                    <div class="card shadow-sm border-0 mb-0">
                        <div class="card-header bg-white py-3 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start gap-2.5 gap-md-0">
                            <h5 class="card-title mb-0 fw-bold d-flex flex-column flex-md-row align-items-center">
                                <i class="ti ti-messages text-primary me-0 me-md-1.5 fs-20 fs-md-16 mb-1 mb-md-0"></i>
                                <span>Obrolan &amp; Pesan Saya</span>
                            </h5>
                            <a href="{{ route('admin.profil-pengguna.messages.index') }}" class="btn btn-xs btn-primary bg-primary text-white px-2.5 py-1.5 rounded" title="Buka Chat">
                                Buka Chat
                            </a>
                        </div>
                        <div class="card-body p-3">
                            <div class="d-flex flex-column">
                                @forelse ($myRecentMessages as $msg)
                                    @php
                                        $isMe = $msg->sender_id === auth()->id();
                                        $partner = $isMe ? $msg->receiver : $msg->sender;
                                    @endphp
                                    <a href="{{ route('admin.profil-pengguna.messages.index', ['user_id' => $partner->id ?? '']) }}" class="chat-preview-item">
                                        <div class="chat-avatar-wrapper">
                                            <img src="{{ $partner?->avatar_url ?? asset('assets/images/users/user-default.jpg') }}" alt="{{ $partner->name ?? 'User' }}" class="chat-preview-avatar">
                                        </div>
                                        <div class="chat-content-box">
                                            <div class="chat-preview-header">
                                                <span class="chat-preview-name">{{ $partner->name ?? 'Pengguna' }}</span>
                                                <span class="chat-preview-time"><i class="ti ti-clock me-1"></i>{{ $msg->created_at->diffForHumans() }}</span>
                                            </div>
                                            <p class="chat-preview-body mb-0">
                                                @if ($isMe)
                                                    <span class="text-primary fw-semibold me-1">Anda:</span>
                                                @endif
                                                {{ $msg->body ?: ($msg->attachment_name ? 'Mengirim lampiran berkas' : ($msg->reason ? 'Alasan: ' . $msg->reason : 'Pesan')) }}
                                            </p>
                                        </div>
                                    </a>
                                @empty
                                    <div class="text-center py-4 text-muted">
                                        <i class="ti ti-message-off fs-24 text-muted d-block mb-1.5"></i>
                                        <p class="fs-13 mb-0">Belum ada obrolan terkini.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- 4. Riwayat Aktivitas Masuk Akun Saya -->
                    <div class="card shadow-sm border-0 mb-0">
                        <div class="card-header bg-white py-3 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start gap-2 gap-md-0">
                            <h5 class="card-title mb-0 fw-bold d-flex flex-column flex-md-row align-items-center">
                                <i class="ti ti-history text-primary me-0 me-md-1.5 fs-20 fs-md-16 mb-1 mb-md-0"></i>
                                <span>Riwayat Aktivitas Masuk Akun Saya</span>
                            </h5>
                            <span class="badge bg-light text-dark border fs-xs">Recent Logins</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 dashboard-mini-table">
                                    <thead class="align-middle text-center text-nowrap">
                                        <tr>
                                            <th>Alamat IP</th>
                                            <th>Perangkat / Browser</th>
                                            <th>Waktu Masuk</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($myRecentLogins as $mLog)
                                            <tr>
                                                <td class="text-center font-monospace fs-12 text-dark fw-semibold">{{ $mLog->ip_address }}</td>
                                                <td class="text-center text-muted fs-12">
                                                    <i class="ti ti-device-desktop me-1"></i>{{ $mLog->user_agent ? Str::limit($mLog->user_agent, 28) : 'Web Client' }}
                                                </td>
                                                <td class="text-center text-muted fs-12">
                                                    {{ \Carbon\Carbon::parse($mLog->login_at)->translatedFormat('d M Y, H:i') }} WIB
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-success-subtle text-success fs-xxs"><i class="ti ti-check me-1"></i>Berhasil</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">Belum ada catatan aktivitas masuk.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

<!-- ApexCharts Plugin & Data Bridge (Rule 1 & Rule 15 Standard) -->
<script src="{{ asset('assets/plugins/apexcharts/apexcharts.min.js') }}"></script>
<script>
 window.DashboardConfig = {
     userId: {{ auth()->id() }},
     routes: {
         pollDashboard: "{{ route('admin.friendships.poll-dashboard') }}",
         userHistory: "{{ url('admin/friendships/user-history') }}",
         toggleLike: "{{ url('admin/friendships/toggle-like') }}",
         sendFriend: "{{ url('admin/friendships/send') }}",
         acceptFriend: "{{ url('admin/friendships/accept') }}",
         rejectFriend: "{{ url('admin/friendships/reject') }}",
         cancelFriend: "{{ url('admin/friendships/cancel') }}",
         unfriend: "{{ url('admin/friendships/unfriend') }}",
         messagesIndex: "{{ route('admin.profil-pengguna.messages.index') }}",
         profileIndex: "{{ route('admin.profil-pengguna.index', ['tab' => 'ktp']) }}"
     },
     @if (auth()->user()->hasAnyRole(['superadmin', 'admin']))
         chartDates: @json($chartDates ?? []),
         chartLogins: @json($chartLogins ?? []),
         chartRegistrations: @json($chartRegistrations ?? []),
         roleLabels: @json($rolesDistribution->pluck('name')->map(fn($n) => strtoupper($n))->values() ?? []),
         roleCounts: @json($rolesDistribution->pluck('users_count')->values() ?? [])
     @endif
 };
</script>
<script src="{{ asset('assets/js/admin/dashboard.js') }}?v={{ time() }}"></script>
@endsection
