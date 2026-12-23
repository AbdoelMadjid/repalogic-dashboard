@extends('layouts.vertical')

@section('content')
    <link href="{{ asset('assets/plugins/cropperjs/cropper.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/admin/profil-pengguna.css') }}?v={{ filemtime(public_path('assets/css/admin/profil-pengguna.css')) }}" rel="stylesheet" type="text/css" />
    <script>
        try {
            const urlParams = new URLSearchParams(window.location.search);
            const queryTab = urlParams.get('tab');
            const tabParamMap = {
                'ktp': '#tab-ktp',
                'identitas': '#tab-ktp',
                'quick-edit': '#tab-password',
                'password': '#tab-password',
                'cover-theme': '#tab-cover-theme',
                'motto': '#tab-motto',
                'konfigurasi': '#tab-konfigurasi',
                'activity-logs': '#tab-activity-logs'
            };
            if (queryTab && tabParamMap[queryTab]) {
                localStorage.setItem('repalogic_active_profile_tab', tabParamMap[queryTab]);
                if (window.history && window.history.replaceState) {
                    const cleanUrl = window.location.pathname;
                    window.history.replaceState(null, '', cleanUrl);
                }
            }
            if (['#tab-ktp', '#tab-password', '#tab-quick-edit', '#tab-cover-theme', '#tab-motto', '#tab-konfigurasi', '#tab-chat-settings', '#tab-notifications', '#tab-privacy-security', '#tab-activity-logs'].includes(localStorage.getItem('repalogic_active_profile_tab'))) {
                document.documentElement.classList.add('profile-tab-restore-pending');
            }
        } catch (error) {}
    </script>

    <!-- Header Page Title -->
    @include('layouts.partials.page-title', ['title' => 'Profil Pengguna', 'subtitle' => 'Master Data'])

    <div class="row">
        <!-- Sidebar Personal Info & Security Widgets -->
        <div class="col-xl-4 col-lg-5">
            @include('admin.profil-pengguna.partials.card-informasi-akun')
            @include('admin.profil-pengguna.partials.widget-kelengkapan-profil')
            @include('admin.profil-pengguna.partials.card-penonaktifan-akun')
        </div>

        <!-- Detail Profil & Self-Service Settings Tabs -->
        <div class="col-xl-8 col-lg-7">
            <!-- Anchor Bagian Atas Content Tabs (Khusus Mode Mobile/HP) -->
            <div id="profileTabsContentAnchor" class="profile-tabs-content-anchor" tabindex="-1" aria-hidden="true"></div>

            <!-- Tab Content Panels -->
            <div class="tab-content" id="profileTabsContent">
                @include('admin.profil-pengguna.partials.tab-identitas-dan-ktp')
                <div class="tab-pane fade" id="tab-password" role="tabpanel" aria-labelledby="tab-password-btn">
                    @include('admin.profil-pengguna.partials.card-edit-password')
                </div>
                @include('admin.profil-pengguna.partials.tab-sampul-dan-tema')
                <div class="tab-pane fade" id="tab-motto" role="tabpanel" aria-labelledby="tab-motto-btn">
                    @include('admin.profil-pengguna.partials.card-motto-hidup')
                </div>
                <div class="tab-pane fade" id="tab-konfigurasi" role="tabpanel" aria-labelledby="tab-konfigurasi-btn">
                    @include('admin.profil-pengguna.partials.tab-pesan-dan-chat')
                    @include('admin.profil-pengguna.partials.tab-notifikasi')
                    @include('admin.profil-pengguna.partials.tab-privasi-dan-sesi')
                    @include('admin.profil-pengguna.partials.card-keamanan-2fa')
                </div>
                @include('admin.profil-pengguna.partials.tab-aktivitas-saya')
            </div>
            <script>
                try {
                    const savedTarget = localStorage.getItem('repalogic_active_profile_tab');
                    const targetAliases = {
                        '#tab-chat-settings': '#tab-konfigurasi',
                        '#tab-notifications': '#tab-konfigurasi',
                        '#tab-privacy-security': '#tab-konfigurasi'
                    };
                    const activeTarget = targetAliases[savedTarget] || savedTarget;
                    const allowedTargets = ['#tab-ktp', '#tab-password', '#tab-quick-edit', '#tab-cover-theme', '#tab-motto', '#tab-konfigurasi', '#tab-activity-logs'];
                    const restoredTarget = activeTarget === '#tab-quick-edit' ? '#tab-password' : activeTarget;
                    if (allowedTargets.includes(restoredTarget)) {
                        const buttons = document.querySelectorAll('#profileTabs button[data-bs-toggle="tab"]');
                        const panes = document.querySelectorAll('#profileTabsContent .tab-pane');
                        const activeButton = Array.from(buttons).find(button => button.getAttribute('data-bs-target') === restoredTarget);
                        const activePane = document.querySelector(restoredTarget);

                        if (activeButton && activePane) {
                            buttons.forEach(button => {
                                const active = button === activeButton;
                                button.classList.toggle('active', active);
                                button.setAttribute('aria-selected', String(active));
                            });
                            panes.forEach(pane => {
                                const active = pane === activePane;
                                pane.classList.toggle('active', active);
                                pane.classList.toggle('show', active);
                            });
                            localStorage.setItem('repalogic_active_profile_tab', restoredTarget);
                        }
                    }
                } catch (error) {}
                document.documentElement.classList.remove('profile-tab-restore-pending');
            </script>
        </div>
    </div>

    <!-- Modals -->
    @include('admin.profil-pengguna.partials.modal-deactivation')
    @include('admin.profil-pengguna.partials.modal-preview-ktp')
    @include('admin.profil-pengguna.partials.modal-crop-avatar')
    @include('admin.profil-pengguna.partials.modal-2fa')

    {{-- Dynamic Backend Bridge & Page JS (Rule 1 & 15 Compliance) --}}
    <script>
        window.ProfilPenggunaConfig = {
            userId: {{ $user->id }},
            userEmail: @json($user->email),
            avatarOriginalUrl: @json($user->avatar_original_url),
            avatarCropData: @json($user->avatar_crop_data),
            avatarCurrentUrl: @json($user->avatar_url),
            twoFactorEnabled: {{ $user->hasEnabledTwoFactor() ? 'true' : 'false' }},
            settings: @json($settings),
            routes: {
                pollDashboard: "{{ route('admin.friendships.poll-dashboard') }}",
                twoFactorEnable: "{{ route('admin.profil-pengguna.two-factor.enable') }}",
                twoFactorConfirm: "{{ route('admin.profil-pengguna.two-factor.confirm') }}",
                twoFactorDisable: "{{ route('admin.profil-pengguna.two-factor.disable') }}",
                twoFactorRecoveryCodes: "{{ route('admin.profil-pengguna.two-factor.recovery-codes') }}",
                twoFactorRegenerateRecoveryCodes: "{{ route('admin.profil-pengguna.two-factor.regenerate-recovery-codes') }}",
                updateSettings: "{{ route('admin.profil-pengguna.update-settings') }}",
                updateAvatar: "{{ route('admin.profil-pengguna.update-avatar') }}",
            },
            csrfToken: "{{ csrf_token() }}"
        };
    </script>
    <script src="{{ asset('assets/plugins/cropperjs/cropper.min.js') }}"></script>
    <script src="{{ asset('assets/js/admin/profil-pengguna.js') }}?v={{ filemtime(public_path('assets/js/admin/profil-pengguna.js')) }}"></script>
@endsection
