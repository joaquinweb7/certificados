<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'SIEM - Sistema de Información de Estudiantes Matriculados')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('main-1/logo.png') }}"/>
    @Vite('resources/layouts/semi-dark-menu/css/light/loader.css')
    @Vite('resources/layouts/semi-dark-menu/css/dark/loader.css')
    <script src="{{ asset('main-1/loader.js') }}"></script>
    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('plugins/src/bootstrap/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    @Vite('resources/layouts/semi-dark-menu/css/light/plugins.css')
    @Vite('resources/layouts/semi-dark-menu/css/dark/plugins.css')
    <!-- END GLOBAL MANDATORY STYLES -->

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM STYLES -->
    <link href="{{ asset('plugins/src/apex/apexcharts.css') }}" rel="stylesheet" type="text/css" />
    @Vite('resources/src/assets/css/light/dashboard/dash_1.css')
    @Vite('resources/src/assets/css/dark/dashboard/dash_1.css')
    @Vite('resources/css/user-card.css')
    <link href="{{ asset('css/modern-theme.css') }}" rel="stylesheet" type="text/css" />
    @stack('styles')
    <!-- END PAGE LEVEL PLUGINS/CUSTOM STYLES -->

</head>
<body class="layout-boxed">
    <!-- BEGIN LOADER -->
    @include('main-1.layouts.loader')
    <!--  END LOADER -->

    <!--  BEGIN NAVBAR  -->
    @include('main-1.layouts.navbar')
    <!--  END NAVBAR  -->

    <!--  BEGIN MAIN CONTAINER  -->
    <div class="main-container" id="container">

        <div class="overlay"></div>
        <div class="search-overlay"></div>

        <!--  BEGIN SIDEBAR  -->
        @include('main-1.layouts.sidebar')
        <!--  END SIDEBAR  -->

        <!--  BEGIN CONTENT AREA  -->
        <div id="content" class="main-content">
            <div class="layout-px-spacing">

                <div class="middle-content container-xxl p-0">
                    <div class="row layout-top-spacing">
                      @yield('content')
                    </div>
                </div>

            </div>
            <!--  BEGIN FOOTER  -->
            @include('main-1.layouts.footer')
            <!--  END FOOTER  -->
        </div>
        <!--  END CONTENT AREA  -->

    </div>
    <!-- END MAIN CONTAINER -->
    
    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    <script src="{{ asset('plugins/src/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('plugins/src/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('plugins/src/mousetrap/mousetrap.min.js') }}"></script>
    <script src="{{ asset('plugins/src/waves/waves.min.js') }}"></script>
    <script src="{{ asset('main-1/app.js') }}"></script>
    <!-- END GLOBAL MANDATORY SCRIPTS -->

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM STYLES -->
    <script src="{{ asset('plugins/src/highlight/highlight.pack.js') }}"></script>
    <script>
        window.logo = '{{ asset("main-1/logo.png") }}'
    </script>
    @stack('scripts')
    <!-- END PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->

</body>
</html>