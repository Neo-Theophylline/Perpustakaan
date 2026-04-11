@extends('layouts.frontend.app')

@section('content')
<div class="page-heading">
    <div class="page-title mb-4">
        <h3 class="fw-bold mb-1 text-heading">🏆 Top 30 Terpopuler</h3>
        <p class="text-muted small">Buku yang paling sering menemani pembaca kami</p>
    </div>

    <section class="section">
        <div class="book-grid-layout">
            @foreach ($populerBooks as $book)
            <div class="book-grid-item">
                    <a href="{{ route('buku.detail', $book->id) }}" class="card-link">
                    <div class="card h-100 border-0 bg-transparent mazer-premium-card">
                        
                        {{-- Image Container --}}
                        <div class="cover-wrapper shadow-sm">
                            <img src="{{ asset('storage/' . $book->cover) }}" class="cover-img" alt="{{ $book->title }}">
                            
                            {{-- ANGKA URUTAN 1-30 --}}
                            <div class="ranking-overlay-large">{{ $loop->iteration }}</div>
                        </div>

                        {{-- Content --}}
                        <div class="card-body px-0 pt-2 bg-transparent">
                            <h6 class="judul-text mb-0">{{ $book->title }}</h6>
                            <p class="author-text mb-0">{{ $book->author }}</p>
                            
                            {{-- Genre Tags --}}
                            <div class="d-flex flex-wrap gap-1 align-items-center mt-2">
                                @if($book->genre)
                                    @php
                                        $genres = is_array($book->genre) ? $book->genre : json_decode($book->genre, true);
                                    @endphp
                                    @foreach($genres as $g)
                                        <span class="badge-tag">{{ $g }}</span>
                                        @if($loop->iteration == 1) @break @endif {{-- Di halaman populer tampil 1 genre saja biar rapi --}}
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </section>
</div>

<style>
    /* Global Styling */
    .text-heading { color: var(--bs-heading-color) !important; }

    /* Grid Layout Premium (8 Kolom Desktop) */
    .book-grid-layout {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    @media (min-width: 768px) { .book-grid-layout { grid-template-columns: repeat(4, 1fr); } }
    @media (min-width: 992px) { .book-grid-layout { grid-template-columns: repeat(6, 1fr); } }
    @media (min-width: 1200px) { .book-grid-layout { grid-template-columns: repeat(8, 1fr); } }

    /* Card Styling */
    .card-webtoon-wrapper { text-decoration: none !important; display: block; }
    .mazer-premium-card { transition: all 0.3s ease; }
    .cover-wrapper { 
        position: relative; border-radius: 12px; overflow: hidden; 
        aspect-ratio: 2/3; background-color: #000; 
    }
    .cover-img { width: 100%; height: 100%; object-fit: cover; transition: all 0.4s ease; }

    /* ANGKA RANKING BESAR */
    .ranking-overlay-large {
        position: absolute;
        bottom: -10px;
        right: 4px;
        font-size: 3.5rem; /* Lebih besar untuk halaman populer */
        font-weight: 900;
        color: rgba(255, 255, 255, 0.25);
        font-style: italic;
        font-family: 'Arial Black', sans-serif;
        line-height: 1;
        pointer-events: none;
        z-index: 5;
        letter-spacing: -2px;
    }

    /* Typography Locked */
    .judul-text {
        color: var(--bs-heading-color) !important;
        font-size: 0.95rem !important;
        font-weight: 900 !important;
        line-height: 1.2 !important;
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

    /* Tag Genre Mungil */
    .badge-tag {
        font-size: 0.6rem;
        font-weight: 700;
        color: #435ebe;
        background-color: #eef2ff;
        height: 18px;
        padding: 0 8px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        white-space: nowrap;
    }

    /* Hover Effects */
    .card-webtoon-wrapper:hover .mazer-premium-card { transform: translateY(-5px); }
    .card-webtoon-wrapper:hover .cover-img { transform: scale(1.05); filter: brightness(0.8); }
    .card-webtoon-wrapper:hover .judul-text { color: var(--bs-primary) !important; }
    .card-webtoon-wrapper:hover .badge-tag { background-color: #435ebe !important; color: white !important; }
    .card-webtoon-wrapper:hover .ranking-overlay-large { color: rgba(255, 255, 255, 0.5); }

    /* Dark Mode Fixes */
    [data-bs-theme="dark"] .badge-tag { background: rgba(67, 94, 190, 0.25) !important; color: #a3b4f1 !important; }
</style>
@endsection
