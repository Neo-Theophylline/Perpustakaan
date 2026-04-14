@extends('layouts.frontend.app')

@section('content')
    <div class="container py-5">
        {{-- Navigasi Minimalis --}}
        <nav aria-label="breadcrumb" class="mb-5">
            <ol class="breadcrumb bg-transparent p-0 m-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}" class="text-decoration-none opacity-50 breadcrumb-link">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('kategori.buku') }}" class="text-decoration-none opacity-50 breadcrumb-link">Katalog</a>
                </li>
                <li class="breadcrumb-item active fw-bold text-primary">{{ $book->title }}</li>
            </ol>
        </nav>

        <div class="row g-5">
            {{-- Sisi Kiri: Visual & Tombol Pinjam --}}
            <div class="col-lg-4">
                <div class="position-relative">
                    <img src="{{ $book->cover ? asset('storage/' . $book->cover) : asset('assets/static/images/no-cover.jpg') }}"
                        class="img-fluid rounded-4 shadow-sm w-100" alt="{{ $book->title }}"
                        style="aspect-ratio: 3/4; object-fit: cover; background-color: var(--bs-tertiary-bg);">
                </div>

                <div class="mt-4">
                    @auth
                        @php
                            $userId = auth()->id();

                            // 1. Cek keterlambatan
                            $isLate = \App\Models\Borrowing::where('user_id', $userId)
                                ->where('status', 'dipinjam')
                                ->where('return_date', '<', now()->toDateString())
                                ->exists();

                            // 2. Cek status aktif buku ini (Pending, Dipinjam, atau Verifikasi)
                            $activeBorrowing = \App\Models\Borrowing::where('user_id', $userId)
                                ->where('book_id', $book->id)
                                ->whereIn('status', ['pending', 'dipinjam', 'menunggu_verifikasi'])
                                ->first();

                            // 3. Cek riwayat pengembalian terbaru buku ini
                            $returnedBorrowing = \App\Models\Borrowing::where('user_id', $userId)
                                ->where('book_id', $book->id)
                                ->where('status', 'dikembalikan')
                                ->latest()
                                ->first();

                            $maxLimit = 5;
                            $activeBorrowCount = \App\Models\Borrowing::where('user_id', $userId)
                                ->whereIn('status', ['pending', 'dipinjam', 'menunggu_verifikasi'])
                                ->count();
                        @endphp

                        @if ($isLate)
                            <div class="alert alert-danger border-0 shadow-sm rounded-3 small mb-3">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i> Pinjam diblokir karena ada keterlambatan.
                            </div>
                            <button class="btn btn-secondary w-100 py-3 rounded-3 fw-bold opacity-50" disabled>Blokir
                                Peminjaman</button>
                        @elseif($activeBorrowing)
                            {{-- LOGIKA STATUS DAN STRUK PINJAM --}}
                            <div
                                class="alert alert-{{ $activeBorrowing->status == 'dipinjam' ? 'success' : 'warning' }} border-0 shadow-sm rounded-3 small mb-3 text-center">
                                Status: <strong>{{ strtoupper(str_replace('_', ' ', $activeBorrowing->status)) }}</strong>
                            </div>

                            @if ($activeBorrowing->status == 'dipinjam')
                                <a href="{{ route('struk.pinjam', $activeBorrowing->id) }}" target="_blank"
                                    class="btn btn-success w-100 py-3 rounded-3 fw-bold shadow-sm">
                                    <i class="bi bi-printer me-2"></i> Cetak Struk Pinjam
                                </a>
                            @else
                                <button class="btn btn-secondary w-100 py-3 rounded-3 fw-bold opacity-50" disabled>Menunggu
                                    Persetujuan</button>
                            @endif
                        @elseif($returnedBorrowing)
                            {{-- LOGIKA STATUS DAN STRUK KEMBALI --}}
                            <div class="alert alert-primary border-0 shadow-sm rounded-3 small mb-3 text-center">
                                Status: <strong>DIKEMBALIKAN</strong>
                            </div>
                            <a href="{{ route('struk.kembali', $returnedBorrowing->id) }}" target="_blank"
                                class="btn btn-outline-primary w-100 py-3 rounded-3 fw-bold mb-3">
                                <i class="bi bi-printer me-2"></i> Cetak Struk Kembali
                            </a>

                            {{-- Tombol pinjam lagi jika stok tersedia DAN belum limit --}}
                            @if ($book->stock > 0)
                                @if ($activeBorrowCount < $maxLimit)
                                    {{-- Tambahan pengecekan limit di sini --}}
                                    <form action="{{ route('buku.pinjam', $book->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-bold">Pinjam
                                            Lagi</button>
                                    </form>
                                @else
                                    <div class="alert alert-warning border-0 small mb-0 text-center">
                                        Limit peminjaman tercapai (Max 5)
                                    </div>
                                @endif
                            @endif
                        @elseif($activeBorrowCount >= $maxLimit)
                            <div class="alert alert-warning border-0 shadow-sm rounded-3 small mb-3">
                                <i class="bi bi-exclamation-circle-fill me-2"></i> Limit peminjaman tercapai (Max 5).
                            </div>
                            <button class="btn btn-secondary w-100 py-3 rounded-3 fw-bold opacity-50" disabled>Limit
                                Tercapai</button>
                        @elseif($book->stock > 0)
                            <form action="{{ route('buku.pinjam', $book->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="btn btn-primary w-100 py-3 rounded-3 fw-bold fs-5 shadow-sm">Ajukan
                                    Peminjaman</button>
                            </form>
                        @else
                            <button class="btn btn-secondary w-100 py-3 rounded-3 fw-bold" disabled>Stok Habis</button>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                            class="btn btn-warning w-100 py-3 rounded-3 fw-bold shadow-sm text-white">Login untuk Meminjam</a>
                    @endauth

                    <div class="text-center mt-3 p-2 rounded-3 bg-light-subtle">
                        <span class="text-muted small">Ketersediaan: <strong class="text-emphasis">{{ $book->stock }}
                                Buku</strong></span>
                    </div>
                </div>

            </div>

            {{-- Sisi Kanan: Detail --}}
            <div class="col-lg-8">
                <div class="ps-lg-2">
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge-tag">{{ $book->category->name ?? $book->category }}</span>
                            <span class="text-muted small">ISBN: {{ $book->isbn }}</span>
                        </div>
                        <h1 class="fw-black text-heading mb-2" style="font-size: 3rem; letter-spacing: -1px;">
                            {{ $book->title }}</h1>
                        <h4 class="text-primary fw-bold">Oleh {{ $book->author }}</h4>
                    </div>

                    <div class="row g-3 mb-5">
                        @foreach ([['Tahun', $book->year], ['Halaman', $book->pages], ['Penerbit', $book->publisher], ['Status', $book->status]] as $info)
                            <div class="col-6 col-md-3">
                                <div class="p-3 border-0 rounded-4 bg-info-card">
                                    <label class="text-muted d-block small fw-bold text-uppercase mb-1"
                                        style="font-size: 0.6rem;">{{ $info[0] }}</label>
                                    <span class="fw-bold text-heading"
                                        style="font-size: 0.9rem;">{{ $info[1] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mb-5">
                        <h5 class="fw-bold text-heading mb-3 border-start border-primary border-4 ps-3">Sinopsis</h5>
                        <div class="text-muted lh-lg" style="font-size: 1.1rem; text-align: justify;">
                            {{ $book->description }}</div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-heading mb-3">Genre</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @php $genres = is_array($book->genre) ? $book->genre : explode(',', $book->genre); @endphp
                            @foreach ($genres as $g)
                                <span
                                    class="px-3 py-1 bg-secondary-subtle rounded-pill text-muted small fw-bold">#{{ trim($g) }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- BAGIAN MUNGKIN KAMU SUKA (GRID ALA WEBTOON) --}}
        @if (isset($relatedBooks) && $relatedBooks->count() > 0)
            <div class="mt-5 pt-5 border-top border-light-subtle">
                <h4 class="fw-black text-heading mb-4">📚 Mungkin Kamu Suka</h4>
                <div class="book-grid-layout">
                    @foreach ($relatedBooks as $related)
                        <a href="{{ route('buku.detail', $related->id) }}" class="card-webtoon-wrapper">
                            <div class="mazer-premium-card">
                                <div class="cover-wrapper shadow-sm mb-2">
                                    <img src="{{ $related->cover ? asset('storage/' . $related->cover) : asset('assets/static/images/no-cover.jpg') }}"
                                        class="cover-img">
                                </div>
                                <div class="info-wrapper px-1">
                                    <div class="badge-tag mb-1" style="font-size: 0.45rem;">
                                        {{ $related->category->name ?? $related->category }}</div>
                                    <h6 class="judul-text mb-0">{{ $related->title }}</h6>
                                    <span class="author-text">{{ $related->author }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <style>
        .fw-black {
            font-weight: 900;
        }

        .text-heading {
            color: var(--bs-heading-color) !important;
        }

        .bg-info-card {
            background-color: var(--bs-tertiary-bg) !important;
        }

        /* Grid 8 Kolom Responsif */
        .book-grid-layout {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            width: 100%;
        }

        @media (min-width: 768px) {
            .book-grid-layout {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (min-width: 992px) {
            .book-grid-layout {
                grid-template-columns: repeat(6, 1fr);
            }
        }

        @media (min-width: 1200px) {
            .book-grid-layout {
                grid-template-columns: repeat(8, 1fr);
            }
        }

        .card-webtoon-wrapper {
            text-decoration: none !important;
            transition: 0.2s;
        }

        .card-webtoon-wrapper:hover {
            transform: translateY(-5px);
        }

        .cover-wrapper {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            aspect-ratio: 2/3;
            background-color: #eee;
        }

        .cover-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .judul-text {
            color: var(--bs-heading-color) !important;
            font-size: 0.8rem !important;
            font-weight: 800;
            line-height: 1.2;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .author-text {
            font-size: 0.6rem;
            color: var(--bs-secondary-color);
        }

        .badge-tag {
            font-size: 0.55rem;
            font-weight: 700;
            color: #435ebe;
            background-color: #eef2ff;
            padding: 2px 6px;
            border-radius: 4px;
            text-transform: uppercase;
            display: inline-block;
        }

        [data-bs-theme="dark"] .badge-tag {
            background: rgba(67, 94, 190, 0.2);
            color: #a3b4f1;
        }

        [data-bs-theme="dark"] .bg-light-subtle {
            background-color: rgba(255, 255, 255, 0.05);
        }
    </style>
@endsection
