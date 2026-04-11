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
    <link rel="stylesheet"
        href="{{ asset('assets/extensions/filepond-plugin-image-preview/filepond-plugin-image-preview.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/extensions/toastify-js/src/toastify.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/select2/select2.min.css') }}">

    <style>
        /* 1. KUNCI PROPORSI GLOBAL (Anti-Loncat) */
        :root {
            --bs-body-font-size: 14px !important;
            /* Kunci ukuran font utama */
        }

        body {
            font-size: 14px !important;
            line-height: 1.5 !important;
        }

        /* Memastikan judul tidak membesar saat dark mode */
        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-weight: 800 !important;
            margin-top: 0;
        }

        /* Reset Sidebar Mazer agar Konten Tengah */
        #main {
            margin-left: 0 !important;
            padding: 0 !important;
            min-height: 100vh;
            background-color: var(--bs-body-bg);
            /* Adaptif warna background */
        }

        /* Container Custom */
        .container-frontend {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* 2. CUSTOM THEME HITAM (Biar Sama Cantiknya dengan Putih) */
        [data-bs-theme="dark"] .card {
            background-color: var(--bs-card-bg);
            border: 1px solid rgba(255, 255, 255, 0.05);
            /* Border sangat tipis biar elegan */
        }

        /* Grid Buku Custom (7 buku) */
        @media (min-width: 1200px) {
            .col-grid-custom {
                flex: 0 0 auto;
                width: 14.285714%;
            }
        }

        header {
            width: 100%;
        }

        /* Smooth Transition hanya untuk warna */
        body,
        .card,
        header,
        .dropdown-menu {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease !important;
        }

        .page-content {
            display: block !important;
        }

        #catalog-content {
            display: block !important;
            width: 100% !important;
        }

        #catalog-content>* {
            width: 100% !important;
        }
    </style>
</head>
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show container mt-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show container mt-3" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<body>
    <div id="app">
        <div id="main">
            <div class="container-frontend">
                {{-- Header --}}
                @include('layouts.frontend.header')

                {{-- Jam & Notifikasi --}}
                <script>
                    function updateHeaderClock() {
                        const now = new Date();
                        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September',
                            'Oktober', 'November', 'Desember'
                        ];
                        const clockEl = document.getElementById('header-clock');
                        if (clockEl) {
                            clockEl.textContent =
                                `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()} • ${String(now.getHours()).padStart(2,'0')}:${String(now.getMinutes()).padStart(2,'0')}`;
                        }
                    }
                    updateHeaderClock();
                    setInterval(updateHeaderClock, 1000);
                </script>

                @if (session('success') || session('error'))
                    <div class="modal fade" id="modalNotify" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content shadow-lg border-0">
                                <div
                                    class="modal-header {{ session('success') ? 'bg-success' : 'bg-danger' }} text-white border-0">
                                    <h5 class="modal-title text-white">
                                        <i
                                            class="bi {{ session('success') ? 'bi-check-circle' : 'bi-exclamation-triangle' }}"></i>
                                        {{ session('success') ? 'Berhasil' : 'Peringatan' }}
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center py-4">
                                    <i class="bi {{ session('success') ? 'bi-check-circle-fill text-success' : 'bi-exclamation-triangle-fill text-danger' }}"
                                        style="font-size: 3rem;"></i>
                                    <h5 class="fw-bold mt-3">{{ session('success') ?? session('error') }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var myModal = new bootstrap.Modal(document.getElementById('modalNotify'));
                            myModal.show();
                            setTimeout(function() {
                                myModal.hide();
                            }, 4000);
                        });
                    </script>
                @endif

                {{-- AREA KONTEN --}}
                <div class="container-fluid px-0">
                    @yield('content')
                </div>

                @include('layouts.backend.footer')
            </div>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script src="{{ asset('assets/extensions/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/static/js/components/dark.js') }}"></script>
    <script src="{{ asset('assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/compiled/js/app.js') }}"></script>

    <!-- Plugin Scripts -->
    <script src="{{ asset('assets/extensions/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('assets/extensions/choices.js/public/assets/scripts/choices.js') }}"></script>
    <script src="{{ asset('assets/extensions/filepond/filepond.js') }}"></script>
    <script src="{{ asset('assets/extensions/toastify-js/src/toastify.js') }}"></script>
    <script src="{{ asset('assets/select2/select2.min.js') }}"></script>
</body>

</html>
