@php
    $toastItems = [];

    if (session('success')) {
        $toastItems[] = [
            'bg' => 'bg-success',
            'icon' => 'fe fe-check-circle',
            'title' => 'Berhasil',
            'messages' => [session('success')],
            'delay' => 4500,
        ];
    }

    if (session('error')) {
        $toastItems[] = [
            'bg' => 'bg-danger',
            'icon' => 'fe fe-alert-circle',
            'title' => 'Gagal',
            'messages' => [session('error')],
            'delay' => 6000,
        ];
    }

    if (session('warning')) {
        $toastItems[] = [
            'bg' => 'bg-warning',
            'icon' => 'fe fe-alert-triangle',
            'title' => 'Peringatan',
            'messages' => [session('warning')],
            'delay' => 5000,
        ];
    }

    if (session('info')) {
        $toastItems[] = [
            'bg' => 'bg-info',
            'icon' => 'fe fe-info',
            'title' => 'Informasi',
            'messages' => [session('info')],
            'delay' => 4500,
        ];
    }

    if (isset($errors) && $errors->any()) {
        $toastItems[] = [
            'bg' => 'bg-danger',
            'icon' => 'fe fe-alert-circle',
            'title' => 'Periksa Kembali Data',
            'messages' => $errors->all(),
            'delay' => 7000,
        ];
    }
@endphp

@if (count($toastItems) > 0)
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090;">
        @foreach ($toastItems as $toast)
            <div class="toast colored-toast {{ $toast['bg'] }} text-fixed-white admin-flash-toast"
                role="alert"
                aria-live="assertive"
                aria-atomic="true"
                data-bs-delay="{{ $toast['delay'] }}">
                <div class="toast-header {{ $toast['bg'] }} text-fixed-white">
                    <i class="{{ $toast['icon'] }} me-2" aria-hidden="true"></i>
                    <strong class="me-auto">{{ $toast['title'] }}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Tutup notifikasi"></button>
                </div>
                <div class="toast-body">
                    @if (count($toast['messages']) === 1)
                        {{ $toast['messages'][0] }}
                    @else
                        <ul class="mb-0 ps-3">
                            @foreach ($toast['messages'] as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (!window.bootstrap || !window.bootstrap.Toast) return;
            document.querySelectorAll('.admin-flash-toast').forEach(function (toastEl) {
                window.bootstrap.Toast.getOrCreateInstance(toastEl).show();
            });
        });
    </script>
@endif
