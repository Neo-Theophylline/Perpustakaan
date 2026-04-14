@extends('layouts.backend.app')

@section('content')
<div class="page-heading">
    <h3>Laporan Peminjaman</h3>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Filter Periode Laporan</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('laporan.peminjaman') }}" method="GET">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="from_date">Dari Tanggal</label>
                                <input type="date" name="from_date" value="{{ $from ?? request('from_date') }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label for="to_date">Sampai Tanggal</label>
                                <input type="date" name="to_date" value="{{ $to ?? request('to_date') }}" class="form-control">
                            </div>
                            <div class="col-md-4 d-flex align-items-end gap-2">
                                <button type="submit" name="action" value="filter" class="btn btn-primary w-100">
                                    <i class="bi bi-search"></i> Filter
                                </button>
                                <button type="submit" name="action" value="print" formtarget="_blank" class="btn btn-danger w-100">
                                    <i class="bi bi-file-pdf"></i> Cetak PDF
                                </button>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <span class="text-muted small fw-bold">PILIH CEPAT:</span>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="submit" name="quick_filter" value="1_day" class="btn btn-outline-secondary">1 Hari</button>
                                        <button type="submit" name="quick_filter" value="1_week" class="btn btn-outline-secondary">1 Minggu</button>
                                        <button type="submit" name="quick_filter" value="1_month" class="btn btn-outline-secondary">1 Bulan</button>
                                        <button type="submit" name="quick_filter" value="1_year" class="btn btn-outline-secondary">1 Tahun</button>
                                    </div>
                                    <a href="{{ route('laporan.peminjaman') }}" class="btn btn-sm btn-link text-decoration-none text-danger border-0">
                                        <i class="bi bi-arrow-clockwise"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Peminjam</th>
                                    <th>Buku</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($laporan as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $row->user->name ?? 'User Tidak Ditemukan' }}</strong></td>
                                        <td>{{ $row->book->judul ?? 'Buku Dihapus' }}</td>
                                        <td>{{ $row->borrow_date ? $row->borrow_date->format('d/m/Y') : '-' }}</td>
                                        <td>
                                            <span class="badge {{ $row->status == 'dipinjam' ? 'bg-warning text-dark' : 'bg-success' }}">
                                                {{ strtoupper($row->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="bi bi-folder-x" style="font-size: 3rem;"></i>
                                                <p class="mt-2">Tidak ada data peminjaman ditemukan untuk periode ini.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
