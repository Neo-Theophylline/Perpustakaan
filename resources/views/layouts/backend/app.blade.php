<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpus-Hebat | Backend</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/compiled/svg/favicon.svg') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('assets/compiled/png/favicon.png') }}" type="image/png">

    <!-- Core -->
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/iconly.css') }}">

    <!-- Extensions -->
    <link rel="stylesheet"
        href="{{ asset('assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/extensions/choices.js/public/assets/styles/choices.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/extensions/filepond/filepond.css') }}">
    <link rel="stylesheet"
        href="{{ asset('assets/extensions/filepond-plugin-image-preview/filepond-plugin-image-preview.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/extensions/toastify-js/src/toastify.css') }}">

    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('assets/select2/select2.min.css') }}">

    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('assets/select2/select2.min.css') }}">


</head>

<body>
    @include('layouts.backend.sidebar')

    <div id="main">

        @include('layouts.backend.header')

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
        src="{{ asset('assets/extensions/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js') }}">
    </script>
    <script
        src="{{ asset('assets/extensions/filepond-plugin-file-validate-type/filepond-plugin-file-validate-type.min.js') }}">
    </script>
    <script
        src="{{ asset('assets/extensions/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}">
    </script>
    <script
        src="{{ asset('assets/extensions/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js') }}">
    </script>
    <script
        src="{{ asset('assets/extensions/filepond-plugin-image-filter/filepond-plugin-image-filter.min.js') }}">
    </script>
    <script src="{{ asset('assets/extensions/filepond-plugin-image-crop/filepond-plugin-image-crop.min.js') }}">
    </script>
    <script
        src="{{ asset('assets/extensions/filepond-plugin-image-resize/filepond-plugin-image-resize.min.js') }}">
    </script>
    <!-- Transform dipindah ke sini (sebelum core) -->
    <script
        src="{{ asset('assets/extensions/filepond-plugin-image-transform/filepond-plugin-image-transform.min.js') }}">
    </script>

    <!-- 2. CORE FILEPOND -->
    <script src="{{ asset('assets/extensions/filepond/filepond.js') }}"></script>

    <!-- Core -->
    <script src="{{ asset('assets/static/js/components/dark.js') }}"></script>
    <script src="{{ asset('assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/compiled/js/app.js') }}"></script>

    <!-- jQuery -->
    <script src="{{ asset('assets/extensions/jquery/jquery.min.js') }}"></script>

    <!-- DataTables -->
    <script src="{{ asset('assets/extensions/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('assets/static/js/pages/datatables.js') }}"></script>

    <!-- Choices (BIAR YANG LAIN GAK RUSAK) -->
    <script src="{{ asset('assets/extensions/choices.js/public/assets/scripts/choices.js') }}"></script>
    <script src="{{ asset('assets/static/js/pages/form-element-select.js') }}"></script>

    <!-- Toast -->
    <script src="{{ asset('assets/extensions/toastify-js/src/toastify.js') }}"></script>

    <!-- ApexCharts -->
    <script src="{{ asset('assets/extensions/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/static/js/pages/dashboard.js') }}"></script>

    <!-- Select2 -->
    <script src="{{ asset('assets/select2/select2.min.js') }}"></script>

    <script src="{{ asset('assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>

    <script
        src="{{ asset('assets/extensions/filepond-plugin-image-transform/filepond-plugin-image-transform.min.js') }}">
    </script>




</body>

</html>
