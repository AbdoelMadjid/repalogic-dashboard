<header>
    <!-- Nav START -->
    <nav class="navbar navbar-expand-lg py-3 sticky-top" id="landing-navbar">
        <div class="container">
            <div class="auth-brand mb-0">
                <a href="/" class="logo-dark">
                    <img src="{{ $welcomeSettings?->assetUrl('header_logo_dark', 'assets_default/images/logo-black.png') ?? asset('assets_default/images/logo-black.png') }}" alt="{{ $appProfil->app_name ?? config('app.name') }}" height="32" style="object-fit: contain;" />
                </a>
                <a href="/" class="logo-light">
                    <img src="{{ $welcomeSettings?->assetUrl('header_logo_light', 'assets_default/images/logo.png') ?? asset('assets_default/images/logo.png') }}" alt="{{ $appProfil->app_name ?? config('app.name') }}" height="32" style="object-fit: contain;" />
                </a>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav fw-medium gap-2 fs-sm mx-auto mt-2 mt-lg-0" id="navbar-example">
                    @foreach (($welcomeSections ?? collect())->where('is_active', true)->where('show_in_nav', true)->sortBy('orders') as $welcomeNavSection)
                        <li class="nav-item">
                            <a class="nav-link {{ $loop->first ? 'active' : '' }}" href="#{{ $welcomeNavSection->section_key }}">
                                {{ $welcomeNavSection->nav_title ?: $welcomeNavSection->section_name }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div>
                    <button class="btn btn-link btn-icon fw-semibold text-body" type="button" id="theme-toggle"><i
                            class="ti ti-contrast fs-22"></i></button>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-link fw-semibold text-body ps-2">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-link fw-semibold text-body ps-2">
                                Log in
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-sm btn-primary">
                                    Register
                                </a>
                            @endif
                        @endauth
                    @endif
                    {{-- <a href="{{ asset('auth-sign-in.html') }}" class="btn btn-link fw-semibold text-body ps-2">SIGN IN</a>
                        <a href="{{ asset('auth-sign-up.html') }}" class="btn btn-sm btn-primary">Sign Up</a> --}}
                </div>
            </div>
            <!-- end .navbar-collapse-->
        </div>
        <!-- end container-->
    </nav>
    <!-- Nav END -->
</header>
