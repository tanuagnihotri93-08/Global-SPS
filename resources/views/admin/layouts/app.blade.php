<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f9fb">
    <title>@yield('title', 'Admin Dashboard | GLOBAL SPS')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('vendor/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/premium-admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/premium-cms.css') }}">
    <link rel="stylesheet" href="{{ asset('css/premium-modules.css') }}">
    @if (request()->routeIs('admin.dashboard'))
        <link rel="stylesheet" href="{{ asset('css/premium-dashboard.css') }}">
    @endif
</head>
<body class="cms-admin-body @if(request()->routeIs('admin.dashboard')) gsp-dashboard-page @endif">
    <div class="cms-admin-shell">
        @include('admin.components.sidebar')

        <div class="cms-admin-main-column">
            @include('admin.components.navbar')
            <main class="cms-admin-content">
                @yield('admin-content')
            </main>
        </div>
    </div>
    <script>
        window.AdminFlash = { success: @js(session('status')), errors: @js($errors->all()) };
    </script>
    <script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}" defer></script>
    <script src="{{ asset('js/admin.js') }}" defer></script>
    <script src="{{ asset('js/premium-admin.js') }}" defer></script>
    <script src="{{ asset('js/premium-datatables.js') }}" defer></script>
</body>
</html>
