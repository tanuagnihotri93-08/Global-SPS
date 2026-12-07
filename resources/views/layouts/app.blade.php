<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $publicSettings['meta_title'] ?? $publicSettings['company_name'] ?? 'GLOBAL SPS')</title>
    @if (!empty($publicSettings['meta_description']))
        <meta name="description" content="{{ $publicSettings['meta_description'] }}">
    @endif
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/premium-public.css') }}">
    @if (request()->routeIs('login', 'register', 'contact', 'corelink', 'spares'))
        <link rel="stylesheet" href="{{ asset('vendor/sweetalert2/sweetalert2.min.css') }}">
    @endif
</head>
<body>
    @include('components.navbar')
    @yield('content')
    @include('components.footer')
    @if (request()->routeIs('login', 'register', 'contact', 'corelink', 'spares'))
        <script>
            window.SiteFlash = { success: @js(session('status') ?? session('form_status')), errors: @js($errors->all()) };
        </script>
        <script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}" defer></script>
    @endif
    <script src="{{ asset('js/site.js') }}" defer></script>
    <script src="{{ asset('js/premium-public.js') }}" defer></script>
</body>
</html>
