<!DOCTYPE html>
<html lang="id" dir="ltr" data-nav-layout="vertical" data-vertical-style="overlay" data-theme-mode="light" data-header-styles="light" data-menu-styles="light" data-toggled="close">

<head>
    <!-- Meta Data -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'Masuk') - Admin Portal Wargawan</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/img/wargawan-icon-1.png') }}" type="image/png">

    <!-- Main Theme Js -->
    <script src="{{ asset('assets/admin/js/authentication-main.js') }}"></script>

    <!-- Bootstrap Css -->
    <link id="style" href="{{ asset('assets/admin/libs/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Style Css -->
    <link href="{{ asset('assets/admin/css/styles.min.css') }}" rel="stylesheet">

    <!-- Icons Css -->
    <link href="{{ asset('assets/admin/css/icons.css') }}" rel="stylesheet">

    <style>
        .auth-portal-body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: var(--default-body-bg-color, #f6f7fb);
            background-image: linear-gradient(180deg, rgba(var(--primary-rgb), 0.08) 0%, transparent 240px);
        }

        .auth-portal-card {
            border: 1px solid var(--default-border, #e9edf4);
            border-top: 3px solid rgb(var(--primary-rgb));
            border-radius: 8px;
        }

        .auth-logo-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        [data-theme-mode="dark"] .auth-logo-wrap {
            background-color: #ffffff;
            padding: 0.4rem 0.75rem;
            border-radius: 6px;
        }

        .auth-portal-card .btn,
        .auth-portal-card a,
        .auth-portal-card .form-check-input,
        .auth-portal-card .form-check-label,
        footer a {
            cursor: pointer;
        }

        .auth-portal-card .btn:disabled {
            cursor: not-allowed;
        }

        .auth-portal-card .btn:focus-visible,
        .auth-portal-card a:focus-visible,
        .auth-portal-card .form-control:focus-visible,
        .auth-portal-card .form-check-input:focus-visible,
        footer a:focus-visible {
            outline: 2px solid rgb(var(--primary-rgb));
            outline-offset: 2px;
        }

        .auth-portal-card .form-label {
            font-size: 0.95rem;
            font-weight: 500;
        }

        .auth-portal-card .btn,
        .auth-portal-card .form-control {
            min-height: 48px;
            font-size: 1rem;
        }

        @media (prefers-reduced-motion: reduce) {
            .auth-portal-card *,
            .toast {
                transition: none !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="auth-portal-body">

    <main class="flex-grow-1 d-flex align-items-center py-4 py-sm-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-11 col-md-10 col-lg-8 col-xl-7 mx-auto" style="max-width: 640px;">
                    <div class="card auth-portal-card mb-0">
                        <div class="card-body p-4 p-sm-5">
                            <div class="text-center">
                                <a href="{{ route('admin.dashboard') }}" class="auth-logo-wrap text-decoration-none">
                                    <img src="{{ asset('assets/img/wargawan-icon-2.png') }}"
                                        width="269"
                                        height="56"
                                        fetchpriority="high"
                                        alt="Logo Portal Wargawan"
                                        class="img-fluid"
                                        style="height: 56px; width: auto;">
                                </a>
                                <p class="text-muted fs-14 mb-0 mt-2">Panel Administrasi Portal Wargawan</p>
                            </div>

                            <hr class="my-4">

                            @yield('content')
                        </div>
                    </div>

                    <footer class="text-center mt-3">
                        <p class="text-muted fs-12 mb-0">&copy; {{ date('Y') }} Portal Wargawan</p>
                    </footer>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    @include('admin.layouts.partials.toast')

    <div id="auth-toast-container" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090;"></div>

    <script>
        window.showAuthToast = function (variant, title, message) {
            var container = document.getElementById('auth-toast-container');
            if (!container || !window.bootstrap || !window.bootstrap.Toast) return;

            var bgClass = variant === 'danger' ? 'bg-danger' : 'bg-success';
            var iconClass = variant === 'danger' ? 'fe fe-alert-circle' : 'fe fe-check-circle';

            var toastEl = document.createElement('div');
            toastEl.className = 'toast colored-toast ' + bgClass + ' text-fixed-white';
            toastEl.setAttribute('role', 'alert');
            toastEl.setAttribute('aria-live', 'assertive');
            toastEl.setAttribute('aria-atomic', 'true');
            toastEl.setAttribute('data-bs-delay', '4500');

            var header = document.createElement('div');
            header.className = 'toast-header ' + bgClass + ' text-fixed-white';

            var icon = document.createElement('i');
            icon.className = iconClass + ' me-2';
            icon.setAttribute('aria-hidden', 'true');

            var titleEl = document.createElement('strong');
            titleEl.className = 'me-auto';
            titleEl.textContent = title;

            var closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'btn-close';
            closeBtn.setAttribute('data-bs-dismiss', 'toast');
            closeBtn.setAttribute('aria-label', 'Tutup notifikasi');

            header.appendChild(icon);
            header.appendChild(titleEl);
            header.appendChild(closeBtn);

            var body = document.createElement('div');
            body.className = 'toast-body';
            body.textContent = message;

            toastEl.appendChild(header);
            toastEl.appendChild(body);
            container.appendChild(toastEl);

            toastEl.addEventListener('hidden.bs.toast', function () {
                toastEl.remove();
            });

            window.bootstrap.Toast.getOrCreateInstance(toastEl).show();
        };
    </script>

    @stack('scripts')

</body>

</html>
