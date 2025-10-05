<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ $namaTahfiz ?? 'Rumah Tahfidz SJAM' }}</title>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css?family=Nunito+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://demo.getstisla.com/assets/modules/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('ladun/dashboard/stisla/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('ladun/dashboard/stisla/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('ladun/dashboard/stisla/css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('ladun/iziToast/iziToast.min.css') }}">
    @stack('styles')

</head>
<body style="font-family: 'Nunito Sans';">
    <div id="app">
        <div class="main-wrapper">

            {{-- Header Navbar --}}
            @include('auth.layouts.headerApp')

            {{-- Sidebar --}}
            @include('auth.layouts.sideMenu')

            {{-- Main Content --}}
            <div class="main-content">
                @yield('content')
            </div>

            {{-- Footer --}}
            @include('auth.layouts.footerApp')
        </div>
    </div>

    <!-- JS Libraries -->
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="{{ asset('ladun/dashboard/stisla/js/popper.js') }}"></script>
    <script src="{{ asset('ladun/dashboard/stisla/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('ladun/dashboard/stisla/js/jquery.nicescroll.min.js') }}"></script>
    <script src="{{ asset('ladun/dashboard/stisla/js/moment.min.js') }}"></script>
    <script src="{{ asset('ladun/dashboard/stisla/js/stisla.js') }}"></script>
    <script src="{{ asset('ladun/dashboard/stisla/js/datatables.min.js') }}"></script>
    <script src="{{ asset('ladun/dashboard/stisla/js/iziToast.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
    <script src="https://www.gstatic.com/charts/loader.js"></script>
    <script src="{{ asset('ladun/base/js/mainApp.js') }}"></script>

    @stack('scripts')
</body>
</html>
