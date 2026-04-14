<header class="mb-4" style="position: sticky; top: 0; z-index: 1000;">
    <div class="card mb-0 shadow-sm border-0" style="border-radius: 0 0 15px 15px; background-color: var(--bs-card-bg);">
        <div class="card-body py-2 px-4 d-flex align-items-center justify-content-between" style="height: 70px;">

            {{-- KIRI: Logo & Nav --}}
            <div class="d-flex align-items-center gap-4">
                <a href="{{ route('home') }}" class="fw-black text-primary text-decoration-none fs-4 me-2">Perpus-Hebat</a>

                <div class="d-none d-lg-flex align-items-center gap-3">
                    <a href="{{ route('home') }}"
                        class="nav-link-header {{ Route::is('home') ? 'active' : '' }}">DASHBOARD</a>
                    <a href="{{ route('populer.buku') }}"
                        class="nav-link-header {{ Route::is('populer.buku') ? 'active' : '' }}">POPULER</a>
                    <a href="{{ route('kategori.buku') }}"
                        class="nav-link-header {{ Route::is('kategori.buku') ? 'active' : '' }}">KATALOG</a>
                    <a href="{{ route('fe.history') }}"
                        class="nav-link-header {{ Route::is('fe.history') ? 'active' : '' }}">PEMINJAMAN</a>
                </div>
            </div>

            {{-- KANAN: Konten --}}
            <div class="d-flex align-items-center gap-3">

                {{-- 1. THEME TOGGLE --}}
                <div class="theme-toggle d-flex gap-2 align-items-center me-2">
                    <svg xmlns="http://w3.org" width="18" height="18" viewBox="0 0 21 21" class="text-warning">
                        <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10.5 14.5c2.219 0 4-1.763 4-3.982a4.003 4.003 0 0 0-4-4.018c-2.219 0-4 1.781-4 4c0 2.219 1.781 4 4 4zM4.136 4.136L5.55 5.55m9.9 9.9l1.414 1.414M1.5 10.5h2m14 0h2M4.135 16.863L5.55 15.45m9.899-9.9l1.414-1.415M10.5 19.5v-2m0-14v-2"></path>
                        </g>
                    </svg>
                    <div class="form-check form-switch fs-6 mb-0">
                        <input class="form-check-input me-0" type="checkbox" id="toggle-dark" style="cursor: pointer">
                    </div>
                    <svg xmlns="http://w3.org" width="18" height="18" viewBox="0 0 24 24" class="text-primary">
                        <path fill="currentColor" d="m17.75 4.09c.83-.08 1.72 1.1 1.19 1.85c-.32.45-.66.87-1.08 1.27C15.17 23 8.84 23 4.94 19.07c-3.91-3.9-3.91-10.24 0-14.14c.4-.4.82-.76 1.27-1.08c.75-.53 1.93.36 1.85 1.19c-.27 2.86.69 5.83 2.89 8.02a9.96 9.96 0 0 0 8.02 2.89m-1.64 2.02a12.08 12.08 0 0 1-7.8-3.47c-2.17-2.19-3.33-5-3.49-7.82c-2.81 3.14-2.7 7.96.31 10.98c3.02 3.01 7.84 3.12 10.98.31Z"></path>
                    </svg>
                </div>

                {{-- 2. USER SECTION --}}
                <div class="ps-3 border-start border-color-adaptive d-flex align-items-center gap-3">
                    @auth
                        <a href="{{ route('fe.profile') }}" class="d-flex align-items-center gap-3 text-decoration-none">
                            <div class="d-none d-md-block text-end">
                                <h6 class="mb-0 text-theme-adaptive fw-bold" style="font-size: 0.85rem;">
                                    {{ Auth::user()->name }}</h6>
                                <small class="text-muted d-block"
                                    style="font-size: 0.65rem; font-weight: 600;">{{ Auth::user()->role ?? 'Member' }}</small>
                            </div>
                            <div class="avatar shadow-sm border border-2 border-primary"
                                style="width: 38px; height: 38px; border-radius: 50%; overflow: hidden;">
                                <img src="{{ Auth::user()->foto ? asset('storage/' . Auth::user()->foto) : asset('assets/static/images/faces/1.jpg') }}"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="btn btn-primary rounded-pill px-4 btn-sm fw-bold shadow-sm">Masuk</a>
                    @endauth
                </div>

            </div>
        </div>
    </div>
</header>

<style>
    .fw-black { font-weight: 900 !important; }
    .nav-link-header { text-decoration: none; color: var(--bs-secondary-color); font-weight: 800; font-size: 0.85rem !important; transition: 0.3s; }
    .nav-link-header:hover, .nav-link-header.active { color: var(--bs-primary); }
    .border-color-adaptive { border-color: var(--bs-border-color) !important; }
</style>
