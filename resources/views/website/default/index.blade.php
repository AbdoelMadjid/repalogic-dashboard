<!doctype html>
<html lang="{{ $welcomeSettings->language ?? 'id' }}">

    <head>
        <meta charset="utf-8" />
        <title>{{ $welcomeSettings->page_title ?: (($appProfil->app_name ?? 'REPALOGIC Dashboard') . ' - Landing Page') }}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description"
            content="{{ $welcomeSettings->meta_description ?: ($appProfil->meta_description ?? 'Inspinia Admin Dashboard & Management System') }}" />
        <meta name="keywords" content="{{ $welcomeSettings->meta_keywords ?: ($appProfil->meta_keywords ?? 'admin, dashboard, repalogic, php, laravel') }}" />
        <meta name="author" content="{{ $welcomeSettings->meta_author ?: ($appProfil->meta_author ?? 'WebAppLayers') }}" />

        <!-- App Favicon -->
        <link rel="shortcut icon" href="{{ $welcomeSettings?->assetUrl('welcome_favicon', 'assets_default/images/favicon.ico') ?? asset('assets_default/images/favicon.ico') }}" />

        @include('website.default.partials._css')
    </head>

    <body class="bg-body-secondary" data-bs-spy="scroll" data-bs-target="#navbar-example">
        <!-- Header START -->
        @include('website.default.partials._header')
        <!-- Header END -->

        <!-- Configurable order and visibility, using only built-in Inspinia sections -->
        @foreach (($welcomeSections ?? collect()) as $welcomeSection)
            @if ($welcomeSection->is_active && $welcomeSection->show_in_nav && view()->exists('website.default.' . $welcomeSection->section_file))
                @include('website.default.' . $welcomeSection->section_file)
            @endif
        @endforeach

        <!-- Footer -->
        @include('website.default.partials._footer')

        @include('website.default.partials._js')
        @include('website.default.partials._back-to-top')
        @include('website.partials.mobile-bottom-nav', ['navStyle' => 'default', 'welcomeSections' => $welcomeSections ?? collect()])
        <script src="{{ asset('assets_default/js/welcome-preview.js') }}"></script>
        <script src="{{ asset('assets_default/js/welcome-i18n.js') }}?v={{ config('app.version') }}"></script>
    </body>

</html>
