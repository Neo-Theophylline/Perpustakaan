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
        {{-- Sisi Kiri: Visual --}}
        <div class="col-lg-4">
            <div class="position-relative">
                <img src="{{ $book->cover ? asset('storage/' . $book->cover) : asset('assets/static/images/no-cover.jpg') }}" 
                     class="img-fluid rounded-4 shadow-sm w-100" alt="{{ $book->title }}" 
                     style="aspect-ratio: 3/4; object-fit: cover; background-color: var(--bs-tertiary-bg);">
            </div>
            
            <div class="mt-4">
                @auth
                    @php
                        // Cek apakah user ada keterlambatan pengembalian
                        $isLate = \App\Models\Borrowing::where('user_id', auth()->id())
                                    ->where('status', 'borrowed')
                                    ->where('return_date', '<', now()->toDateString())
                                    ->exists();
                    @endphp

                    @if($isLate)
                        <div class="alert alert-danger border-0 shadow-sm rounded-3 small mb-3">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Peminjaman diblokir karena ada keterlambatan pengembalian buku.
                        </div>
                        <button class="btn btn-secondary w-100 py-3 rounded-3 fw-bold fs-5 opacity-50" disabled>
                            Pinjam Diblokir
                        </button>
                    @elseif($book->stock > 0)
                        <form action="{{ route('buku.pinjam', $book->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 fw-bold fs-5 shadow-sm">
                                Ajukan Peminjaman
                            </button>
                        </form>
                    @else
                        <button class="btn btn-secondary w-100 py-3 rounded-3 fw-bold fs-5" disabled>
                            Stok Habis
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-warning w-100 py-3 rounded-3 fw-bold fs-5 shadow-sm text-white">
                        Login untuk Meminjam
                    </a>
                @endauth

                <div class="text-center mt-3 p-2 rounded-3 bg-light-subtle">
                    <span class="text-muted small">Ketersediaan: <strong class="text-emphasis">{{ $book->stock }} Buku</strong></span>
                </div>
            </div>
        </div>

        {{-- Sisi Kanan: Detail Informasi --}}
        <div class="col-lg-8">
            <div class="ps-lg-2">
                <div class="mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-primary-subtle text-primary border-0 px-3 py-2 rounded-pill fw-bold text-uppercase" style="font-size: 0.65rem;">
                            {{ $book->category }}
                        </span>
                        <span class="text-muted small">ISBN: {{ $book->isbn }}</span>
                    </div>
                    <h1 class="fw-black text-heading mb-2" style="font-size: 3rem; letter-spacing: -1px;">{{ $book->title }}</h1>
                    <h4 class="text-primary fw-bold">Oleh {{ $book->author }}</h4>
                </div>

                {{-- Grid Informasi --}}
                <div class="row g-3 mb-5">
                    @php
                        $info = [
                            ['label' => 'Tahun Terbit', 'value' => $book->year],
                            ['label' => 'Jumlah Halaman', 'value' => $book->pages . ' hlm'],
                            ['label' => 'Penerbit', 'value' => $book->publisher],
                            ['label' => 'Status', 'value' => $book->status],
                        ];
                    @endphp
                    @foreach($info as $item)
                    <div class="col-6 col-md-3">
                        <div class="p-3 border-0 rounded-4 bg-info-card text-center text-md-start">
                            <label class="text-muted d-block small fw-bold text-uppercase mb-1" style="letter-spacing: 0.5px; font-size: 0.6rem;">{{ $item['label'] }}</label>
                            <span class="fw-bold text-heading" style="font-size: 0.9rem;">{{ $item['value'] }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Sinopsis --}}
                <div class="mb-5">
                    <h5 class="fw-bold text-heading mb-3 border-start border-primary border-4 ps-3">Sinopsis</h5>
                    <div class="text-muted lh-lg" style="font-size: 1.15rem; text-align: justify;">
                        {{ $book->description }}
                    </div>
                </div>

                {{-- Genre --}}
                <div class="mb-4">
                    <h6 class="fw-bold text-heading mb-3">Genre Terkait</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($book->genre as $g)
                            <span class="px-4 py-2 border-0 bg-secondary-subtle rounded-pill text-muted small fw-bold">#{{ $g }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Buku Terkait --}}
    @if($relatedBooks->count() > 0)
    <div class="mt-5 pt-5 border-top border-light-subtle">
        <h4 class="fw-black text-heading mb-4">Buku Serupa</h4>
        <div class="row g-4">
            @foreach($relatedBooks as $related)
            <div class="col-6 col-md-3">
                <a href="{{ route('buku.detail', $related->id) }}" class="text-decoration-none">
                    <div class="card border-0 bg-transparent h-100">
                        <img src="{{ $related->cover ? asset('storage/' . $related->cover) : asset('assets/static/images/no-cover.jpg') }}" 
                             class="rounded-4 mb-3 w-100 shadow-sm" style="aspect-ratio: 3/4; object-fit: cover;">
                        <h6 class="fw-bold text-heading text-truncate mb-1">{{ $related->title }}</h6>
                        <small class="text-muted">{{ $related->author }}</small>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<style>
    .fw-black { font-weight: 900; }
    .text-heading { color: var(--bs-heading-color) !important; }
    .breadcrumb-link { color: var(--bs-body-color) !important; }
    .text-emphasis { color: var(--bs-heading-color) !important; }
    .bg-info-card { background-color: var(--bs-tertiary-bg) !important; }

    [data-bs-theme="dark"] .bg-primary-subtle { background-color: rgba(67, 94, 190, 0.2) !important; }
    [data-bs-theme="dark"] .bg-secondary-subtle { background-color: rgba(255, 255, 255, 0.05) !important; }
    [data-bs-theme="dark"] .bg-light-subtle { background-color: rgba(255, 255, 255, 0.05) !important; }
    .breadcrumb-item + .breadcrumb-item::before { color: var(--bs-secondary-color) !important; }
</style>
@endsection
