@extends('layouts.backend.app')

@section('content')
<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center">
        <h3 class="fw-bold">👤 Detail Profil</h3>
    </div>
</div>

<div class="page-content">
    <section class="section">
        <div class="row">
            {{-- KIRI: KARTU IDENTITAS --}}
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-5 text-center d-flex flex-column">
                        <div class="mb-4">
                            <img src="{{ Auth::user()->foto ? asset('storage/' . Auth::user()->foto) : asset('assets/compiled/jpg/1.jpg') }}" 
                                 class="rounded-circle shadow-lg border border-4 border-white" 
                                 style="width: 160px; height: 160px; object-fit: cover;">
                        </div>
                        
                        <h4 class="fw-bold mb-1 text-heading">{{ Auth::user()->name }}</h4>
                        <p class="text-muted mb-3">{{ Auth::user()->email }}</p>
                        
                        <div class="d-flex justify-content-center gap-2 mb-4">
                            <span class="badge bg-light-primary text-primary px-4 py-2 rounded-pill fw-bold text-uppercase">
                                <i class="bi bi-shield-lock me-1"></i> {{ Auth::user()->role }}
                            </span>
                        </div>

                        <hr class="my-4 opacity-10">
                        
                        <div class="text-start mb-4">
                            <label class="small text-muted text-uppercase fw-bold mb-2 d-block" style="letter-spacing: 1px;">Status Akun</label>
                            <div class="d-flex align-items-center">
                                <span class="status-indicator me-2"></span>
                                <span class="fw-bold text-success">Aktif</span>
                            </div>
                        </div>

                        {{-- TOMBOL NAVIGASI & LOGOUT --}}
                        <div class="mt-auto d-flex flex-column gap-2">
                            {{-- Tombol ke Frontend (Hanya Admin/Petugas) --}}
                            @if(in_array(Auth::user()->role, ['admin', 'petugas']))
                                <a href="{{ route('home') }}" class="btn btn-primary w-100 rounded-pill fw-bold py-2 shadow-sm">
                                    <i class="bi bi-house-door me-2"></i> Lihat Frontend
                                </a>
                            @endif

                            {{-- Tombol Logout --}}
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger w-100 rounded-pill fw-bold py-2 shadow-sm">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar Akun
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KANAN: DETAIL INFORMASI (READONLY) --}}
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-transparent border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0 text-heading">Informasi Lengkap</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-muted small fw-bold text-uppercase">Nama Lengkap</label>
                                <div class="info-box">{{ Auth::user()->name }}</div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-muted small fw-bold text-uppercase">Alamat Email</label>
                                <div class="info-box">{{ Auth::user()->email }}</div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-muted small fw-bold text-uppercase">Nomor Telepon</label>
                                <div class="info-box">{{ Auth::user()->phone ?? 'Belum diatur' }}</div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-muted small fw-bold text-uppercase">Role / Jabatan</label>
                                <div class="info-box text-capitalize">{{ Auth::user()->role }}</div>
                            </div>
                            <div class="col-12 mb-4">
                                <label class="form-label text-muted small fw-bold text-uppercase">Alamat Tinggal</label>
                                <div class="info-box">{{ Auth::user()->address ?? 'Alamat belum dilengkapi.' }}</div>
                            </div>
                            <div class="col-12 mb-0">
                                <label class="form-label text-muted small fw-bold text-uppercase">Bergabung Sejak</label>
                                <div class="info-box">
                                    {{ Auth::user()->created_at->format('d F Y') }} 
                                    <small class="text-muted fw-normal ms-2">({{ Auth::user()->created_at->diffForHumans() }})</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    .text-heading { color: var(--bs-heading-color) !important; }

    .info-box {
        padding: 1rem;
        border-radius: 0.75rem;
        font-weight: 700;
        background-color: var(--bs-secondary-bg) !important;
        color: var(--bs-heading-color) !important;
        border: 1px solid var(--bs-border-color) !important;
    }
    
    /* Status Pulse */
    .status-indicator {
        width: 10px; height: 10px;
        background-color: #198754; border-radius: 50%;
        display: inline-block; position: relative;
    }
    .status-indicator::after {
        content: ''; position: absolute; width: 100%; height: 100%;
        background-color: #198754; border-radius: 50%;
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { transform: scale(1); opacity: 0.8; }
        100% { transform: scale(3); opacity: 0; }
    }

    [data-bs-theme="dark"] .info-box {
        background-color: rgba(255, 255, 255, 0.05) !important;
    }
</style>
@endsection
