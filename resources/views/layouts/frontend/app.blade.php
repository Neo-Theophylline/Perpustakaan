<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpus-Hebat | Frontend</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/compiled/svg/favicon.svg') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('assets/compiled/png/favicon.png') }}" type="image/png">

    <!-- Core Styles -->
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/iconly.css') }}">

    <!-- Extensions -->
    <link rel="stylesheet" href="{{ asset('assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/extensions/choices.js/public/assets/styles/choices.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/extensions/filepond/filepond.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/extensions/filepond-plugin-image-preview/filepond-plugin-image-preview.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/extensions/toastify-js/src/toastify.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/select2/select2.min.css') }}">

    <style>
        /* 1. KUNCI PROPORSI GLOBAL */
        :root {
            --bs-body-font-size: 14px !important;
        }

        body {
            font-size: 14px !important;
            line-height: 1.5 !important;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Reset Sidebar Mazer agar Konten Tengah & Full Width */
        #app {
            width: 100%;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        #main {
            margin-left: 0 !important;
            padding: 0 !important;
            flex: 1;
            display: flex;
            flex-direction: column;
            width: 100% !important;
            background-color: var(--bs-body-bg);
        }

        /* Container Frontend Paksa Lebar */
        .container-frontend {
            width: 100% !important;
            max-width: 1440px !important; /* Batas maksimal layar lebar */
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        /* AREA KONTEN (Mencegah Mengkerut) */
        .page-content-wrapper {
            flex: 1;
            width: 100% !important;
            display: block !important;
        }

        [data-bs-theme="dark"] .card {
            background-color: var(--bs-card-bg);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Grid Buku Custom (7 buku) */
        @media (min-width: 1200px) {
            .col-grid-custom {
                flex: 0 0 auto;
                width: 14.285714%;
            }
        }

        header { width: 100%; }

        body, .card, header, .dropdown-menu {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease !important;
        }
    </style>
</head>

<body>
    <div id="app">
        <div id="main">
            <div class="container-frontend">
                {{-- Header --}}
                @include('layouts.frontend.header')

                {{-- Alert Notifikasi --}}
                @if (session('success') || session('error'))
                    <div class="modal fade" id="modalNotify" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content shadow-lg border-0">
                                <div class="modal-header {{ session('success') ? 'bg-success' : 'bg-danger' }} text-white border-0">
                                    <h5 class="modal-title text-white">
                                        <i class="bi {{ session('success') ? 'bi-check-circle' : 'bi-exclamation-triangle' }}"></i>
                                        {{ session('success') ? 'Berhasil' : 'Peringatan' }}
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body text-center py-4">
                                    <i class="bi {{ session('success') ? 'bi-check-circle-fill text-success' : 'bi-exclamation-triangle-fill text-danger' }}" style="font-size: 3rem;"></i>
                                    <h5 class="fw-bold mt-3">{{ session('success') ?? session('error') }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var myModal = new bootstrap.Modal(document.getElementById('modalNotify'));
                            myModal.show();
                            setTimeout(() => { myModal.hide(); }, 3000);
                        });
                    </script>
                @endif

                {{-- AREA KONTEN --}}
                <div class="page-content-wrapper">
                    @yield('content')
                </div>

                {{-- Footer --}}
                @include('layouts.backend.footer')
            </div>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script src="{{ asset('assets/extensions/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/static/js/components/dark.js') }}"></script>
    <script src="{{ asset('assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/compiled/js/app.js') }}"></script>
    <script src="{{ asset('assets/extensions/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('assets/extensions/choices.js/public/assets/scripts/choices.js') }}"></script>

    <script>
        // Jam Header
        function updateHeaderClock() {
            const now = new Date();
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            const clockEl = document.getElementById('header-clock');
            if (clockEl) {
                clockEl.textContent = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()} • ${String(now.getHours()).padStart(2,'0')}:${String(now.getMinutes()).padStart(2,'0')}`;
            }
        }
        setInterval(updateHeaderClock, 1000);
        updateHeaderClock();
    </script>
</body>
</html>
