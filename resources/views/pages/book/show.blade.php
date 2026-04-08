@extends('layouts.backend.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Detail Buku</h3>
        <div class="d-flex gap-2">
            <a href="{{ route('book.index') }}" class="btn btn-secondary shadow-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('book.edit', $book->id) }}" class="btn btn-warning shadow-sm text-white">
                <i class="bi bi-pencil-square"></i> Edit Buku
            </a>
        </div>
    </div>

    <section class="section">
        <div class="row">
            <!-- Kolom Kiri: Foto Sampul -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $book->cover) }}" class="rounded shadow"
                                style="width: 100%; aspect-ratio: 2/3; object-fit: cover;" alt="Cover Buku">

                        </div>
                        <h5 class="mt-3">{{ $book->title }}</h5>
                        <p class="text-muted">{{ $book->author }}</p>
                        <span class="badge {{ $book->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                            {{ strtoupper($book->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Informasi Detail -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Informasi Lengkap</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <tr>
                                <th width="30%">ISBN</th>
                                <td>: {{ $book->isbn ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td>: {{ $book->category }}</td>
                            </tr>
                            <tr>
                                <th>Genre</th>
                                <td>:
                                    @if (is_array($book->genre))
                                        {{ implode(', ', $book->genre) }}
                                    @else
                                        {{ $book->genre }}
                                    @endif
                                </td>

                            </tr>
                            <tr>
                                <th>Penerbit</th>
                                <td>: {{ $book->publisher ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Tahun Terbit</th>
                                <td>: {{ $book->year ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Jumlah Halaman</th>
                                <td>: {{ $book->pages ?? '-' }} Halaman</td>
                            </tr>
                            <tr>
                                <th>Stok Tersedia</th>
                                <td>: <strong class="text-primary">{{ $book->stock }} Eksemplar</strong></td>
                            </tr>
                        </table>

                        <div class="mt-4">
                            <h5>Sinopsis / Deskripsi</h5>
                            <p class="text-justify" style="line-height: 1.6;">
                                {{ $book->description ?? 'Tidak ada deskripsi untuk buku ini.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
