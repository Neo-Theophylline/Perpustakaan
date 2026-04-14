@extends('layouts.backend.app')

@section('content')
    <div class="page-content">
        {{-- BARIS 1: STATISTIK UTAMA --}}
            <section class="row">
        <div class="col-12">
            <div class="row">
                <div class="col-6 col-lg-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted small">Total Koleksi</h6>
                            <h4 class="fw-bold">{{ $totalBooks }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted small">Dipinjam</h6>
                            <h4 class="fw-bold">{{ $activeBorrowings }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted small">Anggota</h6>
                            <h4 class="fw-bold">{{ $totalMembers }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted small">Kas Denda</h6>
                            <h4 class="fw-bold">Rp {{ number_format($totalFines, 0, ',', '.') }}</h4>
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
                                @foreach ($popularBooks as $book)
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
                                <img src="{{ asset('storage/' . $low->cover) }}" class="rounded shadow-sm"
                                    style="width: 50px; height: 75px; object-fit: cover;">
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
