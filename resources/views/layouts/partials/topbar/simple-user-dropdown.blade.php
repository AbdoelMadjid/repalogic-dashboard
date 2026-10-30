<div id="simple-user-dropdown" class="topbar-item nav-user">
    @auth
        <div class="dropdown">
            <a class="topbar-link dropdown-toggle drop-arrow-none px-2" data-bs-toggle="dropdown" href="#!"
                aria-haspopup="false" aria-expanded="false">
                <img src="{{ auth()->user()->avatar_url }}" width="32" height="32" class="rounded-circle me-lg-2 d-flex object-fit-cover {{ session()->has('impersonator_id') ? 'border border-2 border-warning' : '' }}"
                    style="object-fit: cover; object-position: top;"
                    alt="{{ auth()->user()->name }}" />
                <div class="d-lg-flex align-items-center gap-1 d-none">
                    <h5 class="my-0">{{ auth()->user()->name }}</h5>
                    @if (session()->has('impersonator_id'))
                        <span class="badge bg-warning text-dark fs-10 px-1 py-0.5 ms-1" title="Mode Switch Akun Aktif">Switch</span>
                    @endif
                    <i class="ti ti-chevron-down align-middle"></i>
                </div>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
                <!-- Header -->
                <div class="dropdown-header noti-title">
                    <h6 class="text-overflow m-0" data-lang="topbar-user-welcome">Welcome back!</h6>
                </div>

                <!-- My Profile -->
                <a href="{{ route('admin.profil-pengguna.index', ['tab' => 'ktp']) }}" class="dropdown-item" data-action="nav-profile-ktp">
                    <i class="ti ti-user-circle me-1.5 fs-lg align-middle"></i>
                    <span class="align-middle" data-lang="topbar-user-profile">Profil Saya</span>
                </a>

                <!-- Notifications -->
                <a href="javascript:void(0);" class="dropdown-item" data-action="open-topbar-notifications">
                    <i class="ti ti-bell-ringing me-1.5 fs-lg align-middle"></i>
                    <span class="align-middle" data-lang="topbar-user-notifications">Notifikasi</span>
                </a>

                <!-- Account Settings -->
                <a href="{{ route('admin.profil-pengguna.index', ['tab' => 'konfigurasi']) }}" class="dropdown-item" data-action="nav-profile-konfigurasi">
                    <i class="ti ti-settings-2 me-1.5 fs-lg align-middle"></i>
                    <span class="align-middle" data-lang="topbar-user-settings">Pengaturan Akun</span>
                </a>

                <!-- Support Center (Sementara Dinonaktifkan) -->
                <a href="javascript:void(0);" class="dropdown-item disabled text-muted opacity-50 pe-none" tabindex="-1" aria-disabled="true" title="Pusat Bantuan (Sementara Dinonaktifkan)">
                    <i class="ti ti-headset me-1.5 fs-lg align-middle"></i>
                    <span class="align-middle" data-lang="topbar-user-support">Pusat Bantuan</span>
                </a>

                <!-- Divider -->
                <div class="dropdown-divider"></div>

                <!-- Lock Screen -->
                <a href="javascript:void(0);" class="dropdown-item" data-action="trigger-lock-screen">
                    <i class="ti ti-lock me-1 fs-lg align-middle"></i>
                    <span class="align-middle" data-lang="topbar-user-lock-screen">Lock Screen</span>
                </a>

                @if (session()->has('impersonator_id'))
                    <!-- Switch Back to Main Account -->
                    <a href="javascript:void(0);" class="dropdown-item bg-warning-subtle text-dark fw-bold"
                        onclick="event.preventDefault(); document.getElementById('switch-back-dropdown-form').submit();">
                        <i class="ti ti-arrow-back-up me-2 fs-17 align-middle text-warning-emphasis"></i>
                        <span class="align-middle">Kembali ke Akun Utama</span>
                    </a>
                    <form id="switch-back-dropdown-form" action="{{ route('admin.switch-back') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @endif

                <!-- Logout -->
                <a href="javascript:void(0);" class="dropdown-item text-danger fw-semibold"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="ti ti-logout-2 me-2 fs-17 align-middle"></i>
                    <span class="align-middle" data-lang="topbar-user-log-out">Log Out</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>

        <script>
        (function() {
            'use strict';

            function hideUserDropdown() {
                const userToggle = document.querySelector('#simple-user-dropdown [data-bs-toggle="dropdown"]');
                if (userToggle && typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
                    const userDropdown = bootstrap.Dropdown.getInstance(userToggle);
                    if (userDropdown) {
                        userDropdown.hide();
                    }
                }
            }

            document.addEventListener('click', function(e) {
                // 1. Buka dropdown Notifikasi di topbar navbar
                const notifTrigger = e.target.closest('[data-action="open-topbar-notifications"]');
                if (notifTrigger) {
                    e.preventDefault();
                    hideUserDropdown();

                    const notifToggleBtn = document.getElementById('topbar-notif-toggle-btn');
                    if (notifToggleBtn) {
                        setTimeout(function() {
                            if (typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
                                const notifDropdown = bootstrap.Dropdown.getOrCreateInstance(notifToggleBtn);
                                notifDropdown.show();
                            } else {
                                notifToggleBtn.click();
                            }
                            if (typeof window.fetchNotificationsSilently === 'function') {
                                window.fetchNotificationsSilently(true);
                            }
                        }, 50);
                    }
                    return;
                }

                // 2. Navigasi Cepat Profil Saya (Tab Identitas & KTP)
                const profileKtpTrigger = e.target.closest('[data-action="nav-profile-ktp"]');
                if (profileKtpTrigger) {
                    try {
                        localStorage.setItem('repalogic_active_profile_tab', '#tab-ktp');
                    } catch (err) {}

                    const ktpTabBtn = document.querySelector('#profileTabs button[data-bs-target="#tab-ktp"]');
                    if (ktpTabBtn) {
                        e.preventDefault();
                        hideUserDropdown();
                        ktpTabBtn.click();
                        if (window.history && window.history.replaceState) {
                            window.history.replaceState(null, '', window.location.pathname);
                        }
                    }
                    return;
                }

                // 3. Navigasi Cepat Pengaturan Akun (Tab Konfigurasi)
                const profileConfigTrigger = e.target.closest('[data-action="nav-profile-konfigurasi"]');
                if (profileConfigTrigger) {
                    try {
                        localStorage.setItem('repalogic_active_profile_tab', '#tab-konfigurasi');
                    } catch (err) {}

                    const configTabBtn = document.querySelector('#profileTabs button[data-bs-target="#tab-konfigurasi"]');
                    if (configTabBtn) {
                        e.preventDefault();
                        hideUserDropdown();
                        configTabBtn.click();
                        if (window.history && window.history.replaceState) {
                            window.history.replaceState(null, '', window.location.pathname);
                        }
                    }
                    return;
                }
            });
        })();
        </script>
    @endauth
</div>
