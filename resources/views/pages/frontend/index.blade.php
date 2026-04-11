@extends('layouts.frontend.app')

@section('content')
    {{-- 1. HERO SECTION --}}
    <section class="hero-section mb-5">
        <div class="card border-0 shadow-lg overflow-hidden position-relative hero-card-bg" style="border-radius: 20px;">
            <div class="card-body p-5 d-flex align-items-center" style="min-height: 350px;">
                <div class="row w-100 align-items-center">
                    <div class="col-lg-7 text-white z-index-2">
                        <h1 class="display-4 fw-black mb-3 text-white">Temukan Dunia Baru di <span
                                class="text-warning">Perpus-Hebat</span></h1>
                        <p class="lead opacity-80 mb-4 text-white">Ribuan koleksi webtoon, novel, dan buku pendidikan siap
                            menemani hari-harimu.</p>
                        <div class="d-flex gap-3">
                            <a href="{{ route('kategori.buku') }}"
                                class="btn btn-warning rounded-pill px-4 py-2 fw-bold shadow">Mulai Membaca</a>
                        </div>
                    </div>
                    <div class="col-lg-5 d-none d-lg-block text-end">
                        <img src="{{ asset('pp-image/1.jpg') }}" class="img-fluid rounded-4 shadow-lg floating-img"
                            style="max-height: 280px; object-fit: cover; width: 80%;" alt="Hero">
                    </div>
                </div>
                <div class="decoration-circle-1"></div>
                <div class="decoration-circle-2"></div>
            </div>
        </div>
    </section>

    {{-- 2. TRENDING SECTION (URUT SESUAI PEMINJAMAN TERBANYAK) --}}
    <div class="page-heading d-flex justify-content-between align-items-end mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-heading">🔥 Paling Banyak Dipinjam</h3>
            <p class="text-muted small">Buku terpopuler di perpustakaan kami</p>
        </div>
        <a href="{{ route('populer.buku') }}" class="text-decoration-none fw-bold text-primary small">Lihat Semua <i
                class="bi bi-arrow-right"></i></a>
    </div>

    <section class="section mb-5">
        <div class="book-grid-layout">
            @forelse ($trendingBooks as $book)
                <div class="book-grid-item">
                    {{-- LINK KE DETAIL BUKU --}}
                    <a href="{{ route('buku.detail', $book->id) }}" class="card-webtoon-wrapper">
                        <div class="card h-100 border-0 bg-transparent mazer-premium-card">
                            <div class="cover-wrapper shadow-sm">
                                <img src="{{ asset('storage/' . $book->cover) }}" class="cover-img"
                                    alt="{{ $book->title }}">

                                {{-- Angka Urutan berdasarkan popularitas asli --}}
                                <div class="ranking-overlay">{{ $loop->iteration }}</div>

                                {{-- Badge HOT Dihapus sesuai permintaan --}}
                            </div>
                            <div class="card-body px-0 pt-2 bg-transparent">
                                <h6 class="judul-text mb-0">{{ $book->title }}</h6>
                                <p class="author-text mb-0">{{ $book->author }}</p>

                                <div class="d-flex flex-wrap gap-1 align-items-center mt-2">
                                    @if ($book->genre)
                                        @php
                                            $genres = is_array($book->genre)
                                                ? $book->genre
                                                : json_decode($book->genre, true);
                                        @endphp
                                        @foreach ($genres as $g)
                                            <span class="badge-tag">{{ $g }}</span>
                                            @if ($loop->iteration == 2)
                                                @break
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Belum ada data koleksi.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- 3. CATEGORY TEASER --}}
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4" style="background-color: var(--bs-card-bg);">
                <div class="card-body d-flex align-items-center p-4">
                    <div class="p-3 rounded-4 shadow-sm me-4" style="background-color: var(--bs-tertiary-bg);">
                        <i class="bi bi-book text-primary fs-1"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-heading">Koleksi Novel</h5>
                        <p class="text-muted small mb-2">Ribuan kisah romansa menanti.</p>
                        <a href="{{ route('kategori.buku', ['category' => 'Novel']) }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold">Jelajahi</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4" style="background-color: var(--bs-card-bg);">
                <div class="card-body d-flex align-items-center p-4">
                    <div class="p-3 rounded-4 shadow-sm me-4" style="background-color: var(--bs-tertiary-bg);">
                        <i class="bi bi-mortarboard text-warning fs-1"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-heading">Pendidikan</h5>
                        <p class="text-muted small mb-2">Upgrade skill pengetahuanmu.</p>
                        <a href="{{ route('kategori.buku', ['category' => 'Pendidikan']) }}" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark">Jelajahi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hero-card-bg {
            background: linear-gradient(45deg, #435ebe, #6c8ef2);
            transition: 0.5s;
        }

        [data-bs-theme="dark"] .hero-card-bg {
            background: linear-gradient(45deg, #1a237e, #4a148c);
        }

        .text-heading {
            color: var(--bs-heading-color) !important;
        }

        .judul-text {
            font-size: 0.95rem !important;
            font-weight: 900 !important;
            line-height: 1.2;
            color: var(--bs-heading-color) !important;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            letter-spacing: -0.01rem;
        }

        .author-text {
            font-size: 0.65rem !important;
            color: var(--bs-secondary-color) !important;
            line-height: 1.4;
            font-weight: 500;
        }

        .badge-tag {
            font-size: 0.6rem;
            font-weight: 700;
            color: #435ebe;
            background: #eef2ff;
            height: 18px;
            padding: 0 8px;
            display: inline-flex;
            align-items: center;
            border-radius: 4px;
            line-height: 1;
        }

        [data-bs-theme="dark"] .badge-tag {
            background: rgba(67, 94, 190, 0.25) !important;
            color: #a3b4f1 !important;
        }

        .ranking-overlay {
            position: absolute;
            bottom: -8px;
            right: 2px;
            font-size: 3.2rem;
            font-weight: 900;
            color: rgba(255, 255, 255, 0.3);
            font-style: italic;
            font-family: 'Arial Black', sans-serif;
            line-height: 1;
            pointer-events: none;
        }

        .book-grid-layout {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        @media (min-width: 768px) {
            .book-grid-layout {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (min-width: 1200px) {
            .book-grid-layout {
                grid-template-columns: repeat(8, 1fr);
            }
        }

        .cover-wrapper {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            aspect-ratio: 2/3;
            background-color: #000;
        }

        .cover-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.4s ease;
        }

        .card-webtoon-wrapper:hover .mazer-premium-card {
            transform: translateY(-5px);
        }

        .card-webtoon-wrapper:hover .cover-img {
            transform: scale(1.05);
            filter: brightness(0.8);
        }

        .decoration-circle-1 {
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .decoration-circle-2 {
            position: absolute;
            bottom: -30px;
            left: 10%;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .floating-img {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }
    </style>
@endsection
