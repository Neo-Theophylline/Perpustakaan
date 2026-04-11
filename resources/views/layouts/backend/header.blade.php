<header class="mb-4" style="position: sticky; top: 0; z-index: 100;">
    <div class="card mb-0 shadow-sm"
        style="border-radius: 0 0 12px 12px; border: none; background-color: var(--bs-card-bg);">
        <div class="card-body py-2 px-4"
            style="height: 64px; display: flex; align-items: center; justify-content: space-between;">

            {{-- Kiri: Burger (mobile) --}}
            <div style="display: flex; align-items: center;">
                <a href="#" class="burger-btn d-block d-xl-none" style="color: var(--bs-secondary);">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </div>

            {{-- Kanan: Konten --}}
            <div style="display: flex; align-items: center; gap: 20px;">

                {{-- Jam live --}}
                <div id="header-clock" class="d-none d-md-block"
                    style="font-size: 13px; color: var(--bs-secondary); font-weight: 500;"></div>

                {{-- Notifikasi --}}
                <button class="btn btn-link p-2 position-relative"
                    style="color: var(--bs-secondary); border: none; text-decoration: none;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                        <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                    </svg>
                    <span class="position-absolute translate-middle badge rounded-pill bg-primary"
                        style="top: 10px; right: -2px; padding: 4px; border: 2px solid var(--bs-card-bg);"></span>
                </button>

                {{-- User Profil Section --}}
                <div style="display: flex; align-items: center; gap: 12px; padding-left: 12px; border-left: 1px solid var(--bs-border-color);">

                    {{-- Nama (Tanpa Tombol Logout) --}}
                    <div class="text-end d-none d-sm-flex flex-column">
                        <a href="{{ route('user.profile') }}" 
                           style="text-decoration: none; font-size: 13px; font-weight: 700; color: var(--bs-heading-color); line-height: 1.2;"
                           onmouseover="this.style.color='var(--bs-primary)'" 
                           onmouseout="this.style.color='var(--bs-heading-color)'">
                            {{ Auth::user()->name }}
                        </a>
                        <small class="text-muted" style="font-size: 11px; font-weight: 600;">
                            {{ ucfirst(Auth::user()->role) }}
                        </small>
                    </div>

                    {{-- Avatar Bulat Berborder --}}
                    <a href="{{ route('user.profile') }}" class="avatar avatar-md shadow-sm" 
                       style="width: 40px; height: 40px; text-decoration: none; transition: transform 0.2s; border: 2px solid var(--bs-primary); border-radius: 50%; padding: 2px;"
                       onmouseover="this.style.transform='scale(1.1)'"
                       onmouseout="this.style.transform='scale(1)'">
                        
                        @if (Auth::user()->foto)
                            <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Face"
                                style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                        @else
                            <div class="bg-primary"
                                style="width: 100%; height: 100%; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; color: white; font-size: 13px;">
                                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                            </div>
                        @endif
                    </a>

                </div>
            </div>
        </div>
    </div>
</header>
