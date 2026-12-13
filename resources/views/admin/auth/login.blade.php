@extends('admin.layouts.auth')

@section('title', 'Masuk Admin')

@section('content')
    <div>
        <h1 class="fs-24 fw-semibold mb-1">Masuk ke Panel Admin</h1>
        <p class="text-muted fs-14 mb-4">Gunakan akun pengurus untuk mengelola data warga dan keuangan RW.</p>

        <form method="POST" action="{{ route('admin.login.submit') }}" id="form-admin-login" novalidate>
            @csrf

            <div class="mb-3">
                <label for="login-username" class="form-label">Username <span class="text-danger" aria-hidden="true">*</span></label>
                <input type="text"
                    id="login-username"
                    name="username"
                    class="form-control @error('username') is-invalid @enderror"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    autocomplete="username"
                    required
                    autofocus>
                <div class="invalid-feedback">
                    @error('username')
                        {{ $message }}
                    @else
                        Username wajib diisi.
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="login-password" class="form-label">Kata Sandi <span class="text-danger" aria-hidden="true">*</span></label>
                <div class="input-group">
                    <input type="password"
                        id="login-password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required>
                    <button class="btn btn-light border" type="button" id="toggle-login-password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <i class="fe fe-eye" aria-hidden="true"></i>
                    </button>
                    <div class="invalid-feedback">
                        @error('password')
                            {{ $message }}
                        @else
                            Kata sandi wajib diisi.
                        @enderror
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100" id="btn-submit-login">
                Masuk
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="mb-0 text-muted fs-14">
                Belum punya akun pengurus?
                <a href="{{ route('admin.register') }}" class="text-primary fw-semibold text-decoration-none">Daftar di sini</a>
            </p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('form-admin-login');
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
        if (!form.checkValidity()) {
            e.preventDefault();
            form.classList.add('was-validated');
            var firstInvalid = form.querySelector(':invalid');
            if (firstInvalid) firstInvalid.focus();
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Memproses...';
    });
});
</script>
@endpush
