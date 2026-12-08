@extends('admin.layouts.app')

@section('title', 'Panel Admin')

@section('content')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="left-content">
            <h1 class="main-content-title mb-0 fs-20">Panel Admin Portal Wargawan</h1>
        </div>
        <div class="justify-content-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item fs-15 active" aria-current="page">Beranda</li>
            </ol>
        </div>
    </div>
    <!-- /breadcrumb -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body py-5 text-center">
                    <span class="avatar avatar-xl avatar-rounded bg-primary-transparent mb-3">
                        <i class="fe fe-grid fs-24 text-primary" aria-hidden="true"></i>
                    </span>
                    <h2 class="fs-18 fw-semibold mb-2">Selamat Datang di Panel Administrasi</h2>
                    <p class="text-muted mb-4">
                        Silakan pilih menu di sidebar untuk mengelola data warga atau memantau arus kas RW.
                    </p>
                    <div class="d-flex justify-content-center flex-wrap gap-2">
                        <a href="{{ route('admin.warga.index') }}" class="btn btn-primary">
                            <i class="fe fe-users me-1" aria-hidden="true"></i> Buka Data Warga
                        </a>
                        <a href="{{ route('admin.kas-rw.index') }}" class="btn btn-outline-primary">
                            <i class="fe fe-credit-card me-1" aria-hidden="true"></i> Buka Kas RW
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
