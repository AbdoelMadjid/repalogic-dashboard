<!doctype html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <title>{{ $appProfil->app_name ?? 'REPALOGIC Dashboard' }} - Landing Page</title>
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description"
            content="{{ $appProfil->meta_description ?? 'Inspinia Admin Dashboard & Management System' }}" />
        <meta name="keywords" content="{{ $appProfil->meta_keywords ?? 'admin, dashboard, repalogic, php, laravel' }}" />
        <meta name="author" content="{{ $appProfil->meta_author ?? 'WebAppLayers' }}" />

        <!-- App Favicon -->
        @if ($appProfil && !empty($appProfil->favicon) && Storage::disk('public')->exists($appProfil->favicon))
            <link rel="shortcut icon" href="{{ asset('storage/' . $appProfil->favicon) }}" />
        @else
            <link rel="shortcut icon" href="{{ asset('assets_default/images/favicon.ico') }}" />
        @endif

        @include('website.default.partials._css')
    </head>

    <body class="bg-body-secondary" data-bs-spy="scroll" data-bs-target="#navbar-example">
        <!-- Header START -->
        @include('website.default.partials._header')
        <!-- Header END -->

        <!-- Static landing sections from the Inspinia template -->
        @include('website.default.section-hero')
        @include('website.default.section-service')
        @include('website.default.section-features')
        @include('website.default.section-plans')
        @include('website.default.section-cta')
        @include('website.default.section-reviews')
        @include('website.default.section-blog')
        @include('website.default.section-contact')

        <!-- Footer -->
        @include('website.default.partials._footer')

        @include('website.default.partials._js')
        @include('website.default.partials._back-to-top')
        @include('website.partials.mobile-bottom-nav', ['navStyle' => 'default'])
    </body>

</html>
