@extends('admin.layouts.auth')

@section('title', 'Daftar Akun Admin')

@section('content')
    <div>
        <h1 class="fs-24 fw-semibold mb-1">Buat Akun Pengurus</h1>
        <p class="text-muted fs-14 mb-4">Lengkapi data berikut untuk mendaftarkan akun admin baru.</p>

        <form method="POST" action="{{ route('admin.register.submit') }}" id="form-admin-register" novalidate>
            @csrf

            <div class="mb-3">
                <label for="register-username" class="form-label">Username <span class="text-danger" aria-hidden="true">*</span></label>
                <input type="text"
                    id="register-username"
                    name="username"
                    class="form-control @error('username') is-invalid @enderror"
                    value="{{ old('username') }}"
                    placeholder="Contoh: pengurus_rw05"
                    maxlength="50"
                    autocomplete="username"
                    required
                    autofocus>
                <div class="invalid-feedback">
                    @error('username')
                        {{ $message }}
                    @else
                        Username wajib diisi (huruf, angka, garis bawah, atau tanda hubung).
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="register-password" class="form-label">Kata Sandi <span class="text-danger" aria-hidden="true">*</span></label>
                <div class="input-group">
                    <input type="password"
                        id="register-password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Minimal 6 karakter"
                        minlength="6"
                        autocomplete="new-password"
                        required>
                    <button class="btn btn-light border toggle-password" type="button" data-target="register-password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <i class="fe fe-eye" aria-hidden="true"></i>
                    </button>
                    <div class="invalid-feedback">
                        @error('password')
                            {{ $message }}
                        @else
                            Kata sandi minimal 6 karakter.
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label for="register-password-confirmation" class="form-label">Konfirmasi Kata Sandi <span class="text-danger" aria-hidden="true">*</span></label>
                <div class="input-group">
                    <input type="password"
                        id="register-password-confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi kata sandi"
                        autocomplete="new-password"
                        required>
                    <button class="btn btn-light border toggle-password" type="button" data-target="register-password-confirmation" aria-label="Tampilkan konfirmasi kata sandi" aria-pressed="false">
                        <i class="fe fe-eye" aria-hidden="true"></i>
                    </button>
                    <div class="invalid-feedback" id="confirm-password-feedback">Konfirmasi kata sandi harus sama dengan kata sandi.</div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100" id="btn-submit-register">
                Buat Akun Admin
            </button>
        </form>

        <div class="mt-4 text-center">
            <p class="mb-0 text-muted fs-14">
                Sudah punya akun pengurus?
                <a href="{{ route('admin.login') }}" class="text-primary fw-semibold text-decoration-none">Masuk di sini</a>
            </p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('form-admin-register');
    var passwordInput = document.getElementById('register-password');
    var confirmInput = document.getElementById('register-password-confirmation');
    var submitBtn = document.getElementById('btn-submit-register');

    document.querySelectorAll('.toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = document.getElementById(btn.dataset.target);
            if (!target) return;
            var isHidden = target.type === 'password';
            target.type = isHidden ? 'text' : 'password';
            btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            btn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            btn.querySelector('i').className = isHidden ? 'fe fe-eye-off' : 'fe fe-eye';
        });
    });

    function syncPasswordMatch() {
        if (confirmInput.value && confirmInput.value !== passwordInput.value) {
            confirmInput.setCustomValidity('Konfirmasi kata sandi tidak sama.');
        } else {
            confirmInput.setCustomValidity('');
        }
    }

    passwordInput.addEventListener('input', syncPasswordMatch);
    confirmInput.addEventListener('input', syncPasswordMatch);

    form.addEventListener('submit', function (e) {
        syncPasswordMatch();

        if (!form.checkValidity()) {
            e.preventDefault();
            form.classList.add('was-validated');
            var firstInvalid = form.querySelector(':invalid');
            if (firstInvalid) firstInvalid.focus();
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Mendaftarkan...';
    });
});
</script>
@endpush
