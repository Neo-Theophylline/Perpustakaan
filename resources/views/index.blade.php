@extends('layouts.backend.app')

@section('content')
<div class="page-content">
    {{-- BARIS 1: STATISTIK UTAMA --}}
    <section class="row">
    <div class="col-12">
        <div class="row">

            <!-- Total Koleksi -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">

                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon blue mb-2 d-flex align-items-center justify-content-center">
                                    <i class="iconly-boldBookmark"></i> <!-- Isi Icon Sendiri -->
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

            <!-- Sedang Dipinjam -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">

                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon blue mb-2 d-flex align-items-center justify-content-center">
                                    <i class="iconly-boldBookmark"></i> <!-- Isi Icon Sendiri -->
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Dipinjam</h6>
                                <h6 class="font-extrabold mb-0">{{ $activeBorrowings }} Buku</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Anggota -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">

                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon blue mb-2 d-flex align-items-center justify-content-center">
                                    <i class="iconly-boldBookmark"></i> <!-- Isi Icon Sendiri -->
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Anggota</h6>
                                <h6 class="font-extrabold mb-0">{{ $totalMembers }} Org</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kas Denda -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body px-4 py-4-5">

                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon blue mb-2 d-flex align-items-center justify-content-center">
                                    <i class="iconly-boldBookmark"></i> <!-- Isi Icon Sendiri -->
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Kas Denda</h6>
                                <h6 class="font-extrabold mb-0">Rp {{ number_format($totalFines) }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


    {{-- BARIS 2: ANALISIS DATA --}}
    <div class="row">
        <!-- Buku Paling Laris -->
        <div class="col-12 col-xl-7">
            <div class="card shadow-sm">
                <div class="card-header border-bottom mb-3">
                    <h4 class="card-title">Buku Terpopuler</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-lg">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th class="text-center">Total Pinjam</th>
                                    <th>Sisa Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($popularBooks as $book)
                                <tr>
                                    <td>{{ $book->title }}</td>
                                    <td class="text-center">
                                        <span>{{ $book->borrowings_count }} Kali</span>
                                    </td>
                                    <td>{{ $book->stock }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stok Kritis -->
        <div class="col-12 col-xl-5">
            <div class="card shadow-sm">
                <div class="card-header border-bottom mb-3">
                    <h4 class="card-title">Stok Menipis</h4>
                </div>
                <div class="card-body">
                    @forelse($lowStockBooks as $low)
                    <div class="d-flex align-items-center mb-4">
                        <div class="avatar avatar-xl me-3">
                            <img src="{{ asset('storage/'.$low->cover) }}" class="rounded shadow-sm" style="width: 50px; height: 75px; object-fit: cover;">
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $low->title }}</h6>
                            <p class="text-muted mb-0 small">Penulis: {{ $low->author }}</p>
                            <span class="text-danger">Sisa: {{ $low->stock }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5">
                        <i class="bi bi-check-circle text-success fs-1"></i>
                        <p class="mt-2 text-muted">Semua stok buku aman.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
