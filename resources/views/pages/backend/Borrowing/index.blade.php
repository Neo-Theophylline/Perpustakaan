@extends('layouts.backend.app')

@section('content')
    <div class="page-heading">
        <div class="d-flex justify-content-between align-items-center">
            <h3>📊 Manajemen Peminjaman</h3>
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
                                                <span class="badge bg-primary">VERIFIKASI BAYAR</span>
                                            @elseif($item->status == 'dikembalikan')
                                                <span class="badge bg-success">KEMBALI</span>
                                            @else
                                                <span class="badge bg-secondary">{{ strtoupper($item->status) }}</span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            @if($item->fine_amount > 0)
                                                <span class="text-danger fw-bold">Rp{{ number_format($item->fine_amount, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <div class="btn-group gap-1">
                                                @if($item->status == 'pending')
                                                    <form action="{{ route('borrowing.approve', $item->id) }}" method="POST">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="btn btn-sm btn-success">SETUJUI</button>
                                                    </form>
                                                    <form action="{{ route('borrowing.reject', $item->id) }}" method="POST">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">TOLAK</button>
                                                    </form>

                                                @elseif($item->status == 'dipinjam')
                                                    @if($item->fine_amount > 0)
                                                        {{-- JIKA TERLAMBAT: Tombol Kembalikan Dihilangkan --}}
                                                        <span class="text-muted small italic">Menunggu Bayar</span>
                                                    @else
                                                        {{-- JIKA TIDAK TERLAMBAT: Bisa Langsung Kembalikan --}}
                                                        <form action="{{ route('borrowing.return', $item->id) }}" method="POST">
                                                            @csrf @method('PUT')
                                                            <button type="submit" class="btn btn-sm btn-primary">KEMBALIKAN</button>
                                                        </form>
                                                    @endif

                                                @elseif($item->status == 'menunggu_verifikasi')
                                                    <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#modalBukti{{ $item->id }}">BUKTI</button>
                                                    <form action="{{ route('borrowing.verify', $item->id) }}" method="POST">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="btn btn-sm btn-success">SAH</button>
                                                    </form>
                                                @else
                                                    <i class="bi bi-check-all text-success"></i>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>

                                    {{-- MODAL BUKTI TRANSFER --}}
                                    @if($item->proof_payment)
                                    <div class="modal fade" id="modalBukti{{ $item->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Cek Bukti Denda</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body text-center bg-light">
                                                    <img src="{{ asset('storage/'.$item->proof_payment) }}" class="img-fluid rounded shadow-sm">
                                                    <div class="mt-3">
                                                        <h4 class="text-danger fw-bold">Rp{{ number_format($item->fine, 0, ',', '.') }}</h4>
                                                    </div>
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
@endsection
