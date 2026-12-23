@auth
    <script>
        window.PasswordChangeGuardConfig = {
            required: {{ auth()->user()->must_change_password ? 'true' : 'false' }},
            passwordUrl: @json(route('admin.profil-pengguna.index', ['tab' => 'password'])),
            logoutUrl: @json(route('logout'))
        };
    </script>
    <script src="{{ asset('assets/js/admin/password-change-guard.js') }}?v={{ filemtime(public_path('assets/js/admin/password-change-guard.js')) }}"></script>
@endauth
