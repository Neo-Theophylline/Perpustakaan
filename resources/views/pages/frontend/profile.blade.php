@extends('layouts.frontend.app')

@section('content')
<div class="container py-5">
    <div class="row">
        {{-- KIRI: KARTU IDENTITAS --}}
        <div class="col-12 col-lg-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-5 text-center d-flex flex-column">
                    <div class="mb-4 mx-auto position-relative" style="width: 160px; height: 160px; border: 4px solid var(--bs-primary); border-radius: 50%; padding: 5px;">
                        <img src="{{ Auth::user()->foto ? asset('storage/' . Auth::user()->foto) : asset('assets/compiled/jpg/1.jpg') }}" 
                             class="rounded-circle w-100 h-100" 
                             style="object-fit: cover;">
                    </div>
                    
                    <h4 class="fw-bold mb-1">{{ Auth::user()->name }}</h4>
                    <p class="text-muted mb-3">{{ Auth::user()->email }}</p>
                    
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <span class="badge bg-primary px-4 py-2 rounded-pill fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">
                            <i class="bi bi-shield-lock me-1"></i> {{ Auth::user()->role }}
                        </span>
                    </div>

                    <hr class="my-4 opacity-10">
                    
                    <div class="text-start mb-4">
                        <label class="small text-muted text-uppercase fw-bold mb-2 d-block" style="letter-spacing: 1px;">Status Akun</label>
                        <div class="d-flex align-items-center">
                            <span class="status-indicator me-2"></span>
                            <span class="fw-bold text-success">Aktif & Terverifikasi</span>
                        </div>
                    </div>

                    <div class="mt-auto d-flex flex-column gap-2">
                        {{-- TOMBOL PINDAH KE BE (Hanya muncul di FE untuk Admin/Petugas) --}}
                        @if(in_array(Auth::user()->role, ['admin', 'petugas']))
                            <a href="{{ route('dashboard.index') }}" class="btn btn-dark w-100 rounded-pill fw-bold py-2 shadow-sm">
                                <i class="bi bi-speedometer2 me-2"></i> Panel Admin
                            </a>
                        @endif

                        {{-- TOMBOL LOGOUT --}}
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100 rounded-pill fw-bold py-2 shadow-sm transition-all">
                                <i class="bi bi-box-arrow-right me-2"></i> Keluar dari Akun
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- KANAN: DETAIL INFORMASI --}}
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Informasi Lengkap</h5>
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
                            <label class="form-label text-muted small fw-bold text-uppercase">Role / Member</label>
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
</div>

<style>
    .info-box {
        padding: 0.85rem 1.1rem;
        border-radius: 0.75rem;
        font-weight: 700;
        background-color: #f8f9fa;
        color: #333;
        border: 1px solid #e9ecef;
    }

    .status-indicator {
        width: 10px; height: 10px;
        background-color: #198754;
        border-radius: 50%;
        display: inline-block;
        position: relative;
    }

    .status-indicator::after {
        content: '';
        position: absolute; width: 100%; height: 100%;
        background-color: #198754; border-radius: 50%;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); opacity: 0.8; }
        100% { transform: scale(3); opacity: 0; }
    }

    .transition-all { transition: all 0.3s ease; }
    
    [data-bs-theme="dark"] .info-box {
        background-color: rgba(255, 255, 255, 0.05);
        color: #fff;
        border-color: rgba(255, 255, 255, 0.1);
    }
</style>
@endsection
