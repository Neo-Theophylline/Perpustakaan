@if ($allBooks->count() > 0)
    <div class="book-grid-layout">
        @foreach ($allBooks as $book)
            <div class="book-grid-item">
                <a href="{{ route('buku.detail', $book->id) }}" class="card-webtoon-wrapper">
                    <div class="card h-100 border-0 bg-transparent mazer-premium-card">
                        <div class="cover-wrapper shadow-sm">
                            <img src="{{ $book->cover ? asset('storage/' . $book->cover) : asset('init-images/1.jpg') }}"
                                class="cover-img">
                        </div>
                        <div class="card-body px-0 pt-2">
                            <h6 class="judul-text mb-0">{{ $book->title }}</h6>
                            <p class="author-text mb-0">{{ $book->author }}</p>
                            <div class="d-flex flex-wrap gap-1 mt-2">
                                @php $gs = is_array($book->genre) ? $book->genre : json_decode($book->genre, true); @endphp
                                @if ($gs)
                                    @foreach (array_slice($gs, 0, 2) as $g)
                                        <span class="badge-tag">{{ $g }}</span>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@else
    <div class="d-flex flex-column justify-content-center py-5 w-100 text-center" style="min-height: 400px;">

        <div style="width: 100%;">
            <i class="bi bi-box-seam text-muted" style="font-size: 5rem; opacity: 0.15;"></i>
            <h5 class="text-muted fw-bold mt-3">Koleksi Tidak Ditemukan</h5>
            <p class="text-muted small">Coba ganti filter atau cari dengan judul lain.</p>
        </div>

    </div>
@endif
