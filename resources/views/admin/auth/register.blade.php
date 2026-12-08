@extends('admin.layouts.auth')

@section('title', 'Daftar Akun Admin')

@section('content')
    <div class="main-signup-header">
        <h1 class="fs-24 fw-semibold mb-1 text-dark">Buat Akun Pengurus</h1>
        <p class="text-muted mb-4">Lengkapi data di bawah ini untuk mendaftarkan akun admin baru.</p>

        <div id="register-alert" class="alert d-none" role="alert"></div>

        <form id="form-admin-register" novalidate>
            <div class="form-group mb-3">
                <label for="register-name" class="form-label">Nama Lengkap</label>
                <input type="text" id="register-name" name="name" class="form-control" placeholder="Masukkan nama lengkap" autocomplete="name" required>
                <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
            </div>

            <div class="form-group mb-3">
                <label for="register-email" class="form-label">Email</label>
                <input type="email" id="register-email" name="email" class="form-control" placeholder="nama@contoh.id" autocomplete="email" required>
                <div class="invalid-feedback">Masukkan alamat email yang valid.</div>
            </div>

            <div class="form-group mb-3">
                <label for="register-password" class="form-label">Kata Sandi</label>
                <div class="input-group">
                    <input type="password" id="register-password" name="password" class="form-control" placeholder="Minimal 6 karakter" minlength="6" autocomplete="new-password" required>
                    <button class="btn btn-light border toggle-password" type="button" data-target="register-password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <i class="fe fe-eye" aria-hidden="true"></i>
                    </button>
                    <div class="invalid-feedback">Kata sandi minimal 6 karakter.</div>
                </div>
            </div>

            <div class="form-group mb-4">
                <label for="register-password-confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                <div class="input-group">
                    <input type="password" id="register-password-confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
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

        <div class="main-signup-footer mt-4 text-center">
            <p class="mb-0 text-muted">
                Sudah punya akun pengurus?
                <a href="{{ route('admin.login') }}" class="text-primary fw-semibold">Masuk di sini</a>
            </p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('form-admin-register');
    var alertBox = document.getElementById('register-alert');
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
        e.preventDefault();
        alertBox.className = 'alert d-none';
        syncPasswordMatch();

        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Mendaftarkan...';
        alertBox.className = 'alert alert-success';
        alertBox.textContent = 'Simulasi pendaftaran berhasil. Mengalihkan ke halaman masuk...';

        setTimeout(function () {
            window.location.href = "{{ route('admin.login') }}";
        }, 900);
    });
});
</script>
@endpush
