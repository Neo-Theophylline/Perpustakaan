@extends('layouts.backend.app')

@section('content')
    <div class="page-heading">
        <div class="d-flex justify-content-between align-items-center">
            <h3> Manajemen Peminjaman</h3>
        </div>
    </div>

    <div class="page-content">
        {{-- 1. SECTION STATISTIK --}}
        <section class="row">
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon blue mb-2"><i class="iconly-boldProfile"></i></div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold small">Member Aktif</h6>
                                <h6 class="font-extrabold mb-0">{{ $users->count() }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon green mb-2"><i class="iconly-boldBookmark"></i></div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold small">Buku Tersedia</h6>
                                <h6 class="font-extrabold mb-0">{{ $books->count() }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. TABEL DATA PEMINJAMAN --}}
        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-transparent border-0 py-3">
                    <h4 class="card-title">Riwayat Transaksi</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="table1">
                            <thead>
                                <tr class="text-uppercase text-muted small">
                                    <th>#</th>
                                    <th>Peminjam</th>
                                    <th>Judul Buku</th>
                                    <th>Batas Kembali</th>
                                    <th>Status</th>
                                    <th class="text-center">Denda</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($borrowings as $item)
                                    <tr class="align-middle">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-md me-2">
                                                    <img src="{{ $item->user->foto ? asset('storage/'.$item->user->foto) : asset('assets/static/images/faces/1.jpg') }}">
                                                </div>
                                                <span class="fw-bold">{{ $item->user->name }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $item->book->title }}</td>
                                        <td class="small">{{ $item->return_date ? $item->return_date->format('d M Y') : '-' }}</td>
                                        <td>
                                            @if($item->status == 'pending')
                                                <span class="badge bg-warning">MENUNGGU</span>
                                            @elseif($item->status == 'dipinjam')
                                                @if($item->fine_amount > 0)
                                                    <span class="badge bg-danger">TERLAMBAT</span>
                                                @else
                                                    <span class="badge bg-info">DIPINJAM</span>
                                                @endif
                                            @elseif($item->status == 'menunggu_verifikasi')
                                                <span class="badge bg-primary animate-pulse">VERIFIKASI BAYAR</span>
                                            @elseif($item->status == 'dikembalikan')
                                                <span class="badge bg-success">KEMBALI</span>
                                            @else
                                                <span class="badge bg-secondary">{{ strtoupper($item->status) }}</span>
                                            @endif
                                        </td>

                                        <td class="text-center font-bold">
                                            @if($item->fine_amount > 0)
                                                <span class="text-danger fw-bold">Rp{{ number_format($item->fine_amount, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                {{-- CASE 1: PENDING --}}
                                                @if($item->status == 'pending')
                                                    <form action="{{ route('borrowing.approve', $item->id) }}" method="POST">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="btn btn-sm btn-success fw-bold">SETUJUI</button>
                                                    </form>
                                                    <form action="{{ route('borrowing.reject', $item->id) }}" method="POST">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">TOLAK</button>
                                                    </form>

                                                {{-- CASE 2: MENUNGGU VERIFIKASI PEMBAYARAN --}}
                                                @elseif($item->status == 'menunggu_verifikasi')
                                                    <button class="btn btn-sm btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#verifyModal{{ $item->id }}">
                                                        CEK BUKTI
                                                    </button>

                                                {{-- CASE 3: DIPINJAM --}}
                                                @elseif($item->status == 'dipinjam')
                                                    <a href="{{ route('struk.pinjam', $item->id) }}" target="_blank" class="btn btn-sm btn-light-secondary shadow-sm">
                                                        <i class="bi bi-printer"></i>
                                                    </a>
                                                    <span class="text-muted small italic">Menunggu Balik</span>
                                                @else
                                                    <span class="text-muted small">-</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>

                                    {{-- MODAL VERIFIKASI PEMBAYARAN --}}
                                    @if($item->status == 'menunggu_verifikasi')
                                    <div class="modal fade" id="verifyModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg">
                                                <div class="modal-header border-0">
                                                    <h5 class="modal-title fw-bold">Verifikasi Pembayaran Denda</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body text-center p-4">
                                                    <p class="mb-1 text-muted">Bukti Transfer dari <strong>{{ $item->user->name }}</strong></p>
                                                    <h4 class="fw-bold text-danger mb-3">Rp{{ number_format($item->fine_amount) }}</h4>

                                                    <div class="rounded-4 overflow-hidden border mb-3 shadow-sm">
                                                        <img src="{{ asset('storage/' . $item->proof_payment) }}" class="img-fluid" style="max-height: 400px; width: 100%; object-fit: contain;">
                                                    </div>

                                                    <p class="small text-muted italic">Pastikan nominal dan tanggal transfer sesuai.</p>
                                                </div>
                                                <div class="modal-footer border-0 p-3 flex-column gap-2">
                                                    {{-- Form Setujui --}}
                                                    <form action="{{ route('borrowing.verify-payment', $item->id) }}" method="POST" class="w-100">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold rounded-pill">TERIMA PEMBAYARAN</button>
                                                    </form>

                                                    {{-- Form Tolak --}}
                                                    <form action="{{ route('borrowing.reject-payment', $item->id) }}" method="POST" class="w-100">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="btn btn-outline-danger w-100 py-2 fw-bold rounded-pill" onclick="return confirm('Tolak bukti pembayaran ini?')">TOLAK BUKTI</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<style>
    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: .5; }
    }
    .avatar-md img {
        width: 35px;
        height: 35px;
        object-fit: cover;
    }
</style>
@endsection
