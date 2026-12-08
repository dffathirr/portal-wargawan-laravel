@extends('admin.layouts.auth')

@section('title', 'Masuk Admin')

@section('content')
    <div class="main-signup-header">
        <h1 class="fs-24 fw-semibold mb-1">Selamat Datang Kembali</h1>
        <p class="text-muted mb-4">Masuk dengan akun pengurus untuk mengakses panel admin.</p>

        <div id="login-alert" class="alert d-none" role="alert"></div>

        <form id="form-admin-login" novalidate>
            <div class="form-group mb-3">
                <label for="login-email" class="form-label">Email</label>
                <input type="email" id="login-email" name="email" class="form-control" placeholder="nama@contoh.id" autocomplete="email" required>
                <div class="invalid-feedback">Masukkan alamat email yang valid.</div>
            </div>

            <div class="form-group mb-3">
                <label for="login-password" class="form-label">Kata Sandi</label>
                <div class="input-group">
                    <input type="password" id="login-password" name="password" class="form-control" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                    <button class="btn btn-light border" type="button" id="toggle-login-password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <i class="fe fe-eye" aria-hidden="true"></i>
                    </button>
                    <div class="invalid-feedback">Kata sandi wajib diisi.</div>
                </div>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="login-remember" name="remember">
                <label class="form-check-label text-muted" for="login-remember">
                    Ingat sesi saya di perangkat ini
                </label>
            </div>

            <button type="submit" class="btn btn-primary w-100" id="btn-submit-login">
                Masuk ke Panel Admin
            </button>
        </form>

        <div class="main-signin-footer text-center mt-4">
            <p class="mb-0 text-muted">
                Belum punya akun pengurus?
                <a href="{{ route('admin.register') }}" class="text-primary fw-semibold">Daftar di sini</a>
            </p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('form-admin-login');
    var alertBox = document.getElementById('login-alert');
    var passwordInput = document.getElementById('login-password');
    var toggleBtn = document.getElementById('toggle-login-password');
    var submitBtn = document.getElementById('btn-submit-login');

    toggleBtn.addEventListener('click', function () {
        var isHidden = passwordInput.type === 'password';
        passwordInput.type = isHidden ? 'text' : 'password';
        toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
        toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        toggleBtn.querySelector('i').className = isHidden ? 'fe fe-eye-off' : 'fe fe-eye';
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        alertBox.className = 'alert d-none';

        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Memproses...';
        alertBox.className = 'alert alert-success';
        alertBox.textContent = 'Simulasi login berhasil. Mengalihkan ke Panel Admin...';

        setTimeout(function () {
            window.location.href = "{{ route('admin.dashboard') }}";
        }, 800);
    });
});
</script>
@endpush
