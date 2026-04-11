@extends('layouts.backend.app')

@section('content')
    <form action="{{ route('book.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <h3>Tambah Buku</h3>
        <div class="d-flex justify-content-end align-items-center gap-2 mb-4">
            <a href="{{ route('book.index') }}" class="btn btn-secondary shadow-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
            <button type="submit" class="btn btn-primary shadow-sm">
                <i class="bi bi-save"></i> Save Book
            </button>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Data Buku</h4>
                    <span>Data Informasi Buku</span>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Judul Buku</label>
                                <input type="text" name="title" class="form-control"
                                    placeholder="Masukan judul buku...">
                            </div>
                            <div class="form-group">
                                <label>Penulis</label>
                                <input type="text" name="author" class="form-control" placeholder="Nama Penulis">
                            </div>
                            <div class="form-group">
                                <label>ISBN</label>
                                <input type="text" name="isbn" id="isbnInput" class="form-control"
                                    placeholder="978-xxx-xx-xxxx-x" maxlength="17" oninput="formatISBN(this)">

                            </div>
                            <fieldset class="form-group">
                                <label>Kategori Buku</label>
                                <select name="category" class="form-select">
                                    <option value="" disabled selected hidden>Pilih Kategori</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </fieldset>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Penerbit</label>
                                <input type="text" name="publisher" class="form-control" placeholder="Nama penerbit">
                            </div>
                            <div class="form-group">
                                <label>Tahun Terbit</label>
                                <input type="number" name="year" class="form-control" placeholder="Tahun terbit">
                            </div>
                            <div class="form-group">
                                <label>Jumlah Halaman</label>
                                <input type="number" name="pages" class="form-control" placeholder="Jumlah halaman">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="multiple-choices">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Genre</h4>
                            <span>Pilih satu atau lebih genre</span>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group">
                                    <select name="genre[]" class="choices form-select" multiple="multiple">
                                        <option value="" disabled hidden>Tambahkan genre buku...</option>
                            @foreach($genres as $genre)
                                <option value="{{ $genre->name }}"
                                    {{ (isset($book) && is_array($book->genre) && in_array($genre->name, $book->genre)) ? 'selected' : '' }}>
                                    {{ $genre->name }}
                                </option>
                            @endforeach
                        </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Stok & Ketersediaan</h4>
                    <p class="text-subtitle text-muted">Kelola jumlah stok buku yang tersedia</p>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label class="mb-2">Jumlah Stok</label>
                                <div class="input-group shadow-sm" style="width: 180px;">
                                    <button class="btn btn-primary btn-minus" type="button">
                                        <i class="bi bi-dash-lg"></i>
                                    </button>

                                    <input type="number" name="stock"
                                        class="form-control text-center input-stock border-primary" value="0"
                                        min="0" style="font-weight: bold;">

                                    <button class="btn btn-primary btn-plus" type="button">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Upload -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Foto Sampul</h5>
                        <span>Upload foto sampul</span>
                    </div>
                    <div class="card-body">
                        <input type="file" name="cover" class="image-crop-filepond" image-crop-aspect-ratio="2:3">
                    </div>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-header">
                            <h4>Deskripsi</h4>
                            <span>Sinopsis atau ringkasan</span>
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <textarea name="description" class="form-control" rows="3" placeholder="Ringkasan atau sinopsis buku"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Register Plugin (Urutan Sangat Penting)

            FilePond.registerPlugin(
                FilePondPluginImagePreview,
                FilePondPluginImageExifOrientation,
                FilePondPluginImageCrop,
                FilePondPluginImageResize,
                FilePondPluginImageTransform,
                FilePondPluginFileValidateType
            );

            // 2. Inisialisasi Cover
            const coverInput = document.querySelector('.image-crop-filepond');
            const pondCover = FilePond.create(coverInput, {
                storeAsFile: true,
                allowImagePreview: true,
                imagePreviewHeight: 300,
                allowImageCrop: true,
                imageCropAspectRatio: '2:3',
                allowImageTransform: true,
                credits: false,
            });

            // 4. Mencegah NULL: Tunggu FilePond Selesai Proses sebelum Submit
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                // Jika FilePond masih sibuk memproses (transforming) gambar
                if (pondCover.getFile() && pondCover.getFile().status !== 2) {
                    e.preventDefault();
                    alert('Tunggu sebentar, gambar sedang diproses...');
                }
            });

            // 5. Logika Stok
            const btnMinus = document.querySelector('.btn-minus');
            const btnPlus = document.querySelector('.btn-plus');
            const inputStock = document.querySelector('.input-stock');
            if (btnPlus) btnPlus.onclick = (e) => {
                e.preventDefault();
                inputStock.value = (parseInt(inputStock.value) || 0) + 1;
            };
            if (btnMinus) btnMinus.onclick = (e) => {
                e.preventDefault();
                let val = parseInt(inputStock.value) || 0;
                if (val > 0) inputStock.value = val - 1;
            };

            const genreInput = document.querySelector('.choices');
            // Cek dulu apakah elemennya benar-benar ada di halaman ini
            if (genreInput instanceof HTMLSelectElement) {
                new Choices(genreInput, {
                    removeItemButton: true,
                    allowHTML: true, // Tambahkan ini untuk menghilangkan warning kuning
                    placeholder: true,
                    placeholderValue: 'Pilih genre buku...',
                    searchPlaceholderValue: 'Cari genre...',
                    shouldSort: false,
                });
            }


        });
    </script>

    <script>
        function formatISBN(el) {
            // 1. Ambil hanya angka
            let val = el.value.replace(/\D/g, '');

            // 2. Batasi 13 digit
            if (val.length > 13) val = val.slice(0, 13);

            // 3. Pasang strip otomatis (Format 3-3-2-4-1)
            let res = "";
            if (val.length > 0) res += val.substring(0, 3);
            if (val.length > 3) res += '-' + val.substring(3, 6);
            if (val.length > 6) res += '-' + val.substring(6, 8);
            if (val.length > 8) res += '-' + val.substring(8, 12);
            if (val.length > 12) res += '-' + val.substring(12, 13);

            // 4. Masukkan kembali ke input
            el.value = res;
        }
    </script>


    <style>
        /* Mengubah warna latar belakang label genre yang dipilih menjadi biru Mazer */
        .choices__inner .choices__item {
            background-color: #435ebe !important;
            /* Biru khas Mazer */
            border: 1px solid #435ebe !important;
            border-radius: 5px !important;
            color: #fff !important;
            padding: 2px 10px !important;
        }

        /* Mengubah warna tombol silang (x) agar tetap putih */
        .choices__inner .choices__button {
            border-left: 1px solid rgba(255, 255, 255, 0.3) !important;
            color: #fff !important;
            opacity: 0.8;
        }

        /* Efek hover pada label agar lebih interaktif */
        .choices__inner .choices__item:hover {
            background-color: #394ea0 !important;
        }
    </style>
@endsection
