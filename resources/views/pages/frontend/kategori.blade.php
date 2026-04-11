@extends('layouts.frontend.app')

@section('content')
    <div class="page-heading" style="min-height: 100vh; display: block; width: 100%;">
        <div class="page-title mb-4">
            <h3 class="fw-bold mb-3 text-heading">📚 Katalog Perpustakaan</h3>

            {{-- FILTER KATEGORI --}}
            <div class="mb-2">
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <button onclick="updateFilter('category', '')"
                        class="btn filter-cat-btn {{ !request('category') ? 'btn-primary shadow-sm' : 'btn-light-mazer text-muted' }} rounded-pill fw-bold btn-main-cat">
                        SEMUA
                    </button>
                    @foreach ($categories as $cat)
                        <button onclick="updateFilter('category', '{{ $cat->name }}')"
                            class="btn filter-cat-btn {{ request('category') == $cat->name ? 'btn-primary shadow-sm' : 'btn-light-mazer text-muted' }} rounded-pill fw-bold btn-main-cat">
                            {{ strtoupper($cat->name) }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- FILTER GENRE --}}
            <div class="d-flex align-items-center flex-wrap gap-2 border-top mt-3 pt-3"
                style="border-color: var(--bs-border-color) !important;">
                @foreach ($genres as $g)
                    <button onclick="updateFilter('genre', '{{ $g->name }}')"
                        class="btn filter-genre-btn {{ request('genre') == $g->name ? 'btn-primary shadow-sm' : 'btn-light-mazer text-muted' }} rounded-pill fw-bold btn-sub-genre">
                        {{ strtoupper($g->name) }}
                    </button>
                @endforeach
                <button onclick="resetAllFilters()"
                    class="btn btn-link text-danger btn-sm fw-bold text-decoration-none ms-2">✕ Reset</button>
            </div>


            {{-- SEARCH BAR (FIX NABRAK) --}}
            <div class="mt-3">
                <div class="input-group search-group-minimal border rounded-pill overflow-hidden bg-white shadow-sm"
                    style="max-width: 320px; border-color: #eee !important;">
                    <span class="input-group-text border-0 bg-transparent pe-0 ps-3">
                        <i class="bi bi-search text-muted" style="font-size: 0.8rem;"></i>
                    </span>
                    {{-- Tambah ps-3 agar teks tidak nabrak icon --}}
                    <input type="text" id="searchInput" class="form-control border-0 bg-transparent py-2 ps-3"
                        placeholder="Cari & tekan Enter..." value="{{ request('search') }}" style="font-size: 0.85rem;">
                </div>
            </div>
        </div>

        <section class="section" style="width: 100%; min-width: 100%;">
            <div id="catalog-content" style="width: 100%; min-height: 500px;">
                @include('pages.frontend.partials.book_list')
            </div>
        </section>
    </div>

    <style>
        html {
            overflow-y: scroll;
        }

        .text-heading {
            color: var(--bs-heading-color) !important;
        }

        .page-heading,
        .section,
        #catalog-content {
            width: 100% !important;
            min-width: 100% !important;
            display: block !important;
        }

        .book-grid-layout {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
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

        .btn-main-cat {
            font-size: 0.7rem !important;
            padding: 4px 16px !important;
            transition: 0.3s;
        }

        .btn-sub-genre {
            font-size: 0.6rem !important;
            padding: 3px 12px !important;
            transition: 0.3s;
        }

        .btn-light-mazer {
            background-color: var(--bs-secondary-bg) !important;
            border: none !important;
        }

        .card-webtoon-wrapper {
            text-decoration: none !important;
            display: block;
        }

        .mazer-premium-card {
            transition: 0.3s;
        }

        .cover-wrapper {
            position: relative;
            border-radius: 12px;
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
            font-size: 0.9rem !important;
            font-weight: 800 !important;
            line-height: 1.2 !important;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .author-text {
            font-size: 0.65rem !important;
            color: var(--bs-secondary-color) !important;
        }

        .badge-tag {
            font-size: 0.55rem;
            font-weight: 700;
            color: #435ebe;
            background-color: #eef2ff;
            padding: 2px 6px;
            border-radius: 4px;
            text-transform: uppercase;
        }

        [data-bs-theme="dark"] .bg-white {
            background-color: var(--bs-secondary-bg) !important;
        }

        [data-bs-theme="dark"] .badge-tag {
            background: rgba(67, 94, 190, 0.2) !important;
            color: #a3b4f1 !important;
        }

        /* Fokus style untuk input search */
        #searchInput:focus {
            outline: none;
            box-shadow: none;
        }
    </style>

    <script>
        let filters = {
            category: '{{ request('category') }}',
            genre: '{{ request('genre') }}',
            search: '{{ request('search') }}'
        };

        function updateFilter(key, value) {
            filters[key] = value;
            fetchCatalog();
        }

        function resetAllFilters() {
            filters = {
                category: '',
                genre: '',
                search: ''
            };
            document.getElementById('searchInput').value = '';
            fetchCatalog();
        }

        // Trigger search HANYA saat tekan Enter
        document.getElementById('searchInput').addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                filters.search = this.value;
                fetchCatalog();
            }
        });

        function fetchCatalog() {
            document.getElementById('catalog-content').style.opacity = '0.5';

            const params = new URLSearchParams(filters).toString();
            const url = `{{ route('kategori.buku') }}?${params}`;

            fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    document.getElementById('catalog-content').innerHTML = data.html;
                    document.getElementById('catalog-content').style.opacity = '1';
                    updateButtonStyles();
                    window.history.pushState({}, '', url);
                });
        }

        function updateButtonStyles() {
            document.querySelectorAll('.filter-cat-btn').forEach(btn => {
                const catName = btn.innerText.trim();
                if ((filters.category === '' && catName === 'SEMUA') || filters.category.toUpperCase() ===
                    catName) {
                    btn.classList.add('btn-primary', 'shadow-sm');
                    btn.classList.remove('btn-light-mazer', 'text-muted');
                } else {
                    btn.classList.remove('btn-primary', 'shadow-sm');
                    btn.classList.add('btn-light-mazer', 'text-muted');
                }
            });

            document.querySelectorAll('.filter-genre-btn').forEach(btn => {
                const genreName = btn.innerText.trim();
                if (filters.genre.toUpperCase() === genreName) {
                    btn.classList.add('btn-primary', 'shadow-sm');
                    btn.classList.remove('btn-light-mazer', 'text-muted');
                } else {
                    btn.classList.remove('btn-primary', 'shadow-sm');
                    btn.classList.add('btn-light-mazer', 'text-muted');
                }
            });
        }
    </script>
@endsection
