@extends('layouts.backend.app')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Koleksi Buku</h3>
                    <p class="text-subtitle text-muted">Data Buku</p>
                </div>
            </div>
        </div>
<section class="row">
    <div class="col-12">
        <div class="row">

            <!-- Total Judul Koleksi -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon blue mb-2">
                                    <i class="iconly-boldBookmark"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Total Koleksi</h6>
                                <h6 class="font-extrabold mb-0">{{ $totalBooks }} Judul</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Stok Fisik -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon purple mb-2">
                                    <i class="iconly-boldBookmark"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Total Stok</h6>
                                <h6 class="font-extrabold mb-0">{{ $totalStock }} Buku</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buku Status Active -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon green mb-2">
                                    <i class="iconly-boldBookmark"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Status Active</h6>
                                <h6 class="font-extrabold mb-0">{{ $activeBooks }} Judul</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stok Menipis -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon red mb-2">
                                    <i class="iconly-boldBookmark"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Hampir Habis</h6>
                                <h6 class="font-extrabold mb-0">{{ $lowStock }} Judul</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


        <section>
            <div class="card">
                <div class="card-body">
                    <div class="row g-2">

                        <!-- Search -->
                        <div class="col-md-4">
                            <input type="text" id="searchInput" class="form-control"
                                placeholder="Cari judul, ISBN, Pengarang....">
                        </div>

                        <!-- Filter Status -->
                        <div class="col-md-3">
                            <select id="filterStatus" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>

                        <!-- Filter Tahun -->
                        <div class="col-md-3">
                            <select id="filterYear" class="form-select">
                                <option value="">Semua Tahun</option>
                                <option value="2024">2024</option>
                                <option value="2022">2022</option>
                            </select>
                        </div>

                        <!-- Button Reset -->
                            <div class="col-md-2">
                                <a href="{{ route('book.index') }}" class="btn btn-light-primary w-100">Reset</a>
                            </div>

                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div></div>
                        <a href="{{ route('book.create') }}" class=" bi-plus-lg btn btn-primary">Tambah Buku</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table" id="table1">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Cover</th>
                                    <th>Judul</th>
                                    <th>Pengarang</th>
                                    <th>ISBN</th>
                                    <th>Kategori buku</th>
                                    <th>Genre</th>
                                    <th>Rilis</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($books as $book)
                                    <tr class="align-middle">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <img src="{{ asset('storage/' . $book->cover) }}" width="50">
                                        </td>
                                        <td>{{ $book->title }}</td>
                                        <td>{{ $book->author }}</td>
                                        <td>{{ $book->isbn }}</td>
                                        <td>{{ $book->category }}</td>
                                        <td style="max-width: 150px; white-space: normal; word-break: break-word;">
                                            @if (is_array($book->genre))
                                                {{ implode(', ', $book->genre) }}
                                            @else
                                                {{ $book->genre }}
                                            @endif
                                        </td>
                                        <td>{{ $book->year }}</td>
                                        <td>
                                            <span class="badge bg-success">{{ $book->status }}</span>
                                        </td>
                                        <td class="text-nowrap align-middle">
                                            <div class="d-inline-flex gap-2 align-items-center">
                                                <a href="{{ route('book.show', $book->id) }}"
                                                    class="btn btn-sm btn-outline-primary" title="Detail">
                                                    <i class="bi bi-eye-fill"></i>
                                                </a>


                                                <a href="{{ route('book.edit', $book->id) }}"
                                                    class="btn btn-sm btn-outline-warning" title="Edit">
                                                    <i class="bi bi-pencil-fill"></i>
                                                </a>

                                                <form action="{{ route('book.destroy', $book->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Yakin ingin menghapus buku ini?')"
                                                        title="Hapus">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </button>
                                                </form>

                                            </div>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById("searchInput");
            const filterStatus = document.getElementById("filterStatus");
            const filterYear = document.getElementById("filterYear");
            const resetBtn = document.getElementById("resetFilter");
            const rows = document.querySelectorAll("#table1 tbody tr");

            function applyFilter() {
                let keyword = searchInput.value.toLowerCase();
                let statusVal = filterStatus.value.toLowerCase();
                let yearVal = filterYear.value;

                rows.forEach(row => {
                    // Ambil teks dari kolom terkait (sesuaikan index 4 dan 5)
                    let rowText = row.innerText.toLowerCase();
                    let rowYear = row.children[4].innerText.trim();
                    let rowStatus = row.children[5].innerText.toLowerCase();

                    // Cek apakah baris memenuhi semua kriteria
                    let matchSearch = rowText.includes(keyword);
                    let matchStatus = (statusVal === "" || rowStatus.includes(statusVal));
                    let matchYear = (yearVal === "" || rowYear === yearVal);

                    // Tampilkan hanya jika semua kriteria terpenuhi
                    row.style.display = (matchSearch && matchStatus && matchYear) ? "" : "none";
                });
            }

            // Jalankan fungsi setiap kali input berubah
            searchInput.addEventListener("keyup", applyFilter);
            filterStatus.addEventListener("change", applyFilter);
            filterYear.addEventListener("change", applyFilter);

            // Tombol Reset
            resetBtn.addEventListener("click", function() {
                searchInput.value = "";
                filterStatus.value = "";
                filterYear.value = "";

                // Tampilkan kembali semua baris
                rows.forEach(row => row.style.display = "");
            });
        });
    </script>
@endsection
