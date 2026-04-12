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
                    <!-- Form Filter & Cetak -->
                    <form action="{{ route('laporan.peminjaman') }}" method="GET">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="from_date">Dari Tanggal</label>
                                <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label for="to_date">Sampai Tanggal</label>
                                <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control" required>
                            </div>
                            <div class="col-md-4 d-flex align-items-end gap-2">
                                <button type="submit" name="action" value="filter" class="btn btn-primary w-100">
                                    <i class="bi bi-search"></i> Filter
                                </button>
                                <!-- Tombol Print PDF -->
                                <button type="submit" name="action" value="print" formtarget="_blank" class="btn btn-danger w-100">
                                    <i class="bi bi-file-pdf"></i> Cetak PDF
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabel Preview (Akan muncul jika ada data) -->
            <div class="card">
                <div class="card-body">
                    <table class="table table-striped">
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
        {{-- BAGIAN INI AMAN (Data Ada) --}}
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $row->user->name ?? 'User Tidak Ditemukan' }}</td>
            <td>{{ $row->book->judul ?? 'Buku Dihapus' }}</td>
            <td>{{ $row->borrow_date ? $row->borrow_date->format('d/m/Y') : '-' }}</td>
            <td>
                <span class="badge {{ $row->status == 'dipinjam' ? 'bg-warning text-dark' : 'bg-success' }}">
                    {{ strtoupper($row->status) }}
                </span>
            </td>
        </tr>
    @empty
        {{-- BAGIAN INI UNTUK DATA KOSONG (JANGAN panggil $loop atau $row) --}}
        <tr>
            <td colspan="5" class="text-center py-5">
                <div class="text-muted">
                    <i class="bi bi-folder-x" style="font-size: 3rem;"></i>
                    <p class="mt-2">Tidak ada data peminjaman ditemukan.</p>
                </div>
            </td>
        </tr>
    @endforelse
</tbody>


                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
