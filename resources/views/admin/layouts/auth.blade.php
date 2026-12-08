<!DOCTYPE html>
<html lang="id" dir="ltr" data-nav-layout="vertical" data-vertical-style="overlay" data-theme-mode="light" data-header-styles="light" data-menu-styles="light" data-toggled="close">

<head>
    <!-- Meta Data -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'Masuk') - Admin Portal Wargawan</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/admin/images/brand-logos/favicon.ico') }}" type="image/x-icon">

    <!-- Main Theme Js -->
    <script src="{{ asset('assets/admin/js/authentication-main.js') }}"></script>

    <!-- Bootstrap Css -->
    <link id="style" href="{{ asset('assets/admin/libs/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Style Css -->
    <link href="{{ asset('assets/admin/css/styles.min.css') }}" rel="stylesheet">

    <!-- Icons Css -->
    <link href="{{ asset('assets/admin/css/icons.css') }}" rel="stylesheet">

    @stack('styles')
</head>

<body class="error-page1 bg-primary">

    <div class="square-box" aria-hidden="true">
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
    </div>

    <main class="container">
        <div class="row justify-content-center align-items-center authentication authentication-basic h-100">
            <div class="col-xl-5 col-lg-6 col-md-8 col-sm-10 card-sigin-main mx-auto my-auto py-4 justify-content-center">
                <div class="card-sigin">
                    <div class="main-card-signin d-md-flex">
                        <div class="wd-100p">
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <a href="{{ route('admin.dashboard') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none">
                                    <img src="{{ asset('assets/admin/images/brand-logos/toggle-logo.png') }}" width="40" height="40" class="sign-favicon ht-40" alt="Logo Portal Wargawan">
                                    <span class="fw-semibold fs-16 text-dark">Admin Portal Wargawan</span>
                                </a>
                            </div>

                            @yield('content')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    @stack('scripts')

</body>

</html>
