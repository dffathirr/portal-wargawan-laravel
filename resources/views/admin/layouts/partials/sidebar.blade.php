<!-- Start::app-sidebar -->
<aside class="app-sidebar sticky" id="sidebar">

    <!-- Start::main-sidebar-header -->
    <div class="main-sidebar-header">
        <a href="{{ route('admin.dashboard') }}" class="header-logo">
            <img src="{{ asset('/assets/img/wargawan-icon-2.png') }}" alt="Logo Admin Portal Wargawan" class="desktop-logo">
            <img src="{{ asset('assets/admin/images/brand-logos/toggle-logo.png') }}" alt="Logo Admin Portal Wargawan" class="toggle-logo">
            <img src="{{ asset('assets/admin/images/brand-logos/desktop-dark.png') }}" alt="Logo Admin Portal Wargawan" class="desktop-dark">
            <img src="{{ asset('assets/admin/images/brand-logos/toggle-dark.png') }}" alt="Logo Admin Portal Wargawan" class="toggle-dark">
            <img src="{{ asset('assets/admin/images/brand-logos/desktop-white.png') }}" alt="Logo Admin Portal Wargawan" class="desktop-white">
            <img src="{{ asset('assets/admin/images/brand-logos/toggle-white.png') }}" alt="Logo Admin Portal Wargawan" class="toggle-white">
        </a>
    </div>
    <!-- End::main-sidebar-header -->

    <!-- Start::main-sidebar -->
    <div class="main-sidebar" id="sidebar-scroll">

        <!-- Start::nav -->
        <nav class="main-menu-container nav nav-pills flex-column sub-open" aria-label="Navigasi Admin">
            <div class="slide-left" id="slide-left">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                </svg>
            </div>
            <ul class="main-menu">
                <!-- Start::slide__category -->
                {{-- <li class="slide__category"><span class="category-name">Menu Utama</span></li> --}}
                <!-- End::slide__category -->

                <!-- Start::slide -->
                <li class="slide {{ request()->routeIs('admin.warga.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.warga.index') }}" class="side-menu__item {{ request()->routeIs('admin.warga.*') ? 'active' : '' }}">
                        <i class="fe fe-users side-menu__icon" aria-hidden="true"></i>
                        <span class="side-menu__label">Data Warga</span>
                    </a>
                </li>
                <!-- End::slide -->

                <!-- Start::slide -->
                @php($isKeuanganActive = request()->routeIs('admin.keuangan.*') || request()->routeIs('admin.kas-rw.*'))
                <li class="slide has-sub {{ $isKeuanganActive ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="side-menu__item {{ $isKeuanganActive ? 'active' : '' }}">
                        <i class="fe fe-credit-card side-menu__icon" aria-hidden="true"></i>
                        <span class="side-menu__label">Keuangan</span>
                        <i class="fe fe-chevron-right side-menu__angle" aria-hidden="true"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0);">Keuangan</a>
                        </li>
                        <li class="slide {{ request()->routeIs('admin.keuangan.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.keuangan.index') }}" class="side-menu__item {{ request()->routeIs('admin.keuangan.*') ? 'active' : '' }}">
                                Dashboard Keuangan
                            </a>
                        </li>
                        <li class="slide {{ request()->routeIs('admin.kas-rw.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.kas-rw.index') }}" class="side-menu__item {{ request()->routeIs('admin.kas-rw.*') ? 'active' : '' }}">
                                Kas RW
                            </a>
                        </li>
                    </ul>
                </li>
                <!-- End::slide -->
            </ul>
            <div class="slide-right" id="slide-right">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
                </svg>
            </div>
        </nav>
        <!-- End::nav -->

    </div>
    <!-- End::main-sidebar -->

</aside>
<!-- End::app-sidebar -->
