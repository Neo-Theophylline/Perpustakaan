<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpus-Hebat</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('backend/assets/compiled/svg/favicon.svg') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('backend/assets/compiled/png/favicon.png') }}" type="image/png">

    <!-- Core -->
    <link rel="stylesheet" href="{{ asset('backend/assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/compiled/css/iconly.css') }}">

    <!-- Extensions -->
    <link rel="stylesheet"
        href="{{ asset('backend/assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/extensions/choices.js/public/assets/styles/choices.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/extensions/filepond/filepond.css') }}">
    <link rel="stylesheet"
        href="{{ asset('backend/assets/extensions/filepond-plugin-image-preview/filepond-plugin-image-preview.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/extensions/toastify-js/src/toastify.css') }}">

    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('backend/assets/select2/select2.min.css') }}">

    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('backend/assets/select2/select2.min.css') }}">


</head>

<body>
    @include('layouts.backend.sidebar')

    <div id="main">

        {{-- Header Full Width dengan Sudut Soft (Sama dengan lebar konten Mazer) --}}
        <header class="mb-4" style="position: sticky; top: 0; z-index: 100;">
            <div class="card mb-0 shadow-sm"
                style="border-radius: 0 0 12px 12px; border: none; background-color: var(--bs-card-bg);">
                <div class="card-body py-2 px-4"
                    style="height: 64px; display: flex; align-items: center; justify-content: space-between;">

                    {{-- Kiri: Burger (mobile) --}}
                    <div style="display: flex; align-items: center;">
                        <a href="#" class="burger-btn d-block d-xl-none" style="color: var(--bs-secondary);">
                            <i class="bi bi-justify fs-3"></i>
                        </a>
                    </div>

                    {{-- Kanan: Konten --}}
                    <div style="display: flex; align-items: center; gap: 20px;">

                        {{-- Jam live --}}
                        <div id="header-clock" class="d-none d-md-block"
                            style="font-size: 13px; color: var(--bs-secondary); font-weight: 500;"></div>

                        {{-- Notifikasi --}}
                        <button class="btn btn-link p-2 position-relative"
                            style="color: var(--bs-secondary); border: none; text-decoration: none;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                                <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                            </svg>
                            <span class="position-absolute translate-middle badge rounded-pill bg-primary"
                                style="top: 10px; right: -2px; padding: 4px; border: 2px solid var(--bs-card-bg);"></span>
                        </button>

                        {{-- User Profil Section --}}
                        <div
                            style="display: flex; align-items: center; gap: 12px; padding-left: 12px; border-left: 1px solid var(--bs-border-color);">

                            {{-- Nama & Logout --}}
                            <div class="text-end d-none d-sm-flex flex-column">
                                <span
                                    style="font-size: 13px; font-weight: 700; color: var(--bs-heading-color); line-height: 1.2;">
                                    {{ Auth::user()->name }}
                                </span>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="p-0 border-0 bg-transparent text-danger"
                                        style="font-size: 11px; font-weight: 600; cursor: pointer;">
                                        Logout
                                    </button>
                                </form>
                            </div>

                            {{-- Avatar --}}
                            <div class="avatar avatar-md shadow-sm" style="width: 38px; height: 38px;">
                                @if (Auth::user()->foto)
                                    <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Face"
                                        style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">
                                @else
                                    <div class="bg-primary"
                                        style="width: 100%; height: 100%; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 700; color: white; font-size: 13px;">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </header>




        <script>
            function updateHeaderClock() {
                const now = new Date();
                const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September',
                    'Oktober', 'November', 'Desember'
                ];
                document.getElementById('header-clock').textContent =
                    `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()} • ${String(now.getHours()).padStart(2,'0')}:${String(now.getMinutes()).padStart(2,'0')}`;
            }
            updateHeaderClock();
            setInterval(updateHeaderClock, 1000);
        </script>

        {{-- Notifikasi Modal Float (Gaya Pembayaran Denda) --}}
        @if (session('success') || session('error'))
    {{-- Modal Notifikasi Standar Bootstrap (Tanpa display:block manual) --}}
    <div class="modal fade" id="modalNotify" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header {{ session('success') ? 'bg-success' : 'bg-danger' }} text-white border-0">
                    <h5 class="modal-title text-white">
                        <i class="bi {{ session('success') ? 'bi-check-circle' : 'bi-exclamation-triangle' }}"></i>
                        {{ session('success') ? 'Berhasil' : 'Peringatan Sistem' }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <div class="mb-3">
                        <i class="bi {{ session('success') ? 'bi-check-circle-fill text-success' : 'bi-exclamation-triangle-fill text-danger' }}"
                            style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="fw-bold">{{ session('success') ?? session('error') }}</h5>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn {{ session('success') ? 'btn-success' : 'btn-danger' }} px-4"
                        data-bs-dismiss="modal">Mengerti</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Gunakan library Bootstrap untuk memanggil modal secara resmi
            var myModal = new bootstrap.Modal(document.getElementById('modalNotify'));
            myModal.show();

            // Otomatis tutup setelah 4 detik secara resmi
            setTimeout(function() {
                if (document.getElementById('modalNotify')) {
                    myModal.hide();
                }
            }, 4000);
        });
    </script>
@endif




        @yield('content')

        @include('layouts.backend.footer')

    </div>

    <!-- 1. SEMUA PLUGIN FILEPOND (Wajib di atas) -->
    <script
        src="{{ asset('backend/assets/extensions/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js') }}">
    </script>
    <script
        src="{{ asset('backend/assets/extensions/filepond-plugin-file-validate-type/filepond-plugin-file-validate-type.min.js') }}">
    </script>
    <script
        src="{{ asset('backend/assets/extensions/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}">
    </script>
    <script
        src="{{ asset('backend/assets/extensions/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js') }}">
    </script>
    <script
        src="{{ asset('backend/assets/extensions/filepond-plugin-image-filter/filepond-plugin-image-filter.min.js') }}">
    </script>
    <script src="{{ asset('backend/assets/extensions/filepond-plugin-image-crop/filepond-plugin-image-crop.min.js') }}">
    </script>
    <script
        src="{{ asset('backend/assets/extensions/filepond-plugin-image-resize/filepond-plugin-image-resize.min.js') }}">
    </script>
    <!-- Transform dipindah ke sini (sebelum core) -->
    <script
        src="{{ asset('backend/assets/extensions/filepond-plugin-image-transform/filepond-plugin-image-transform.min.js') }}">
    </script>

    <!-- 2. CORE FILEPOND -->
    <script src="{{ asset('backend/assets/extensions/filepond/filepond.js') }}"></script>

    <!-- Core -->
    <script src="{{ asset('backend/assets/static/js/components/dark.js') }}"></script>
    <script src="{{ asset('backend/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('backend/assets/compiled/js/app.js') }}"></script>

    <!-- jQuery -->
    <script src="{{ asset('backend/assets/extensions/jquery/jquery.min.js') }}"></script>

    <!-- DataTables -->
    <script src="{{ asset('backend/assets/extensions/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('backend/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('backend/assets/static/js/pages/datatables.js') }}"></script>

    <!-- Choices (BIAR YANG LAIN GAK RUSAK) -->
    <script src="{{ asset('backend/assets/extensions/choices.js/public/assets/scripts/choices.js') }}"></script>
    <script src="{{ asset('backend/assets/static/js/pages/form-element-select.js') }}"></script>

    <!-- Toast -->
    <script src="{{ asset('backend/assets/extensions/toastify-js/src/toastify.js') }}"></script>

    <!-- ApexCharts -->
    <script src="{{ asset('backend/assets/extensions/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('backend/assets/static/js/pages/dashboard.js') }}"></script>

    <!-- Select2 -->
    <script src="{{ asset('backend/assets/select2/select2.min.js') }}"></script>

    <script src="{{ asset('backend/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>

    <script
        src="{{ asset('backend/assets/extensions/filepond-plugin-image-transform/filepond-plugin-image-transform.min.js') }}">
    </script>




</body>

</html>
