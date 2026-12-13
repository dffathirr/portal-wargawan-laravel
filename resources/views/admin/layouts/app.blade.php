@include('admin.layouts.partials.head')

@stack('styles')

</head>

<body>

    @include('admin.layouts.partials.switcher')
    @include('admin.layouts.partials.loader')

    <div class="page">
        @include('admin.layouts.partials.header')
        @include('admin.layouts.partials.sidebar')

        <!-- Start::app-content -->
        <div class="main-content app-content">
            <div class="main-container container-fluid">
                @yield('content')
            </div>
        </div>
        <!-- End::app-content -->

        @include('admin.layouts.partials.footer')
        @include('admin.layouts.partials.rightsidebar')
    </div>

    @include('admin.layouts.partials.scripts')
    @include('admin.layouts.partials.toast')

    @stack('scripts')

    @include('admin.layouts.partials.switcher_scripts')

    <!-- Custom JS -->
    <script src="{{ asset('assets/admin/js/custom.js') }}"></script>

</body>

</html>
