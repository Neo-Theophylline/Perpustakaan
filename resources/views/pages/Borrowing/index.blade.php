@extends('layouts.backend.app')

@section('content')
    <div class="page-heading">
        <h3>Transaksi Peminjaman</h3>
    </div>

    <div class="page-content">
        {{-- 1. SECTION STATISTIK (Gaya Kamu) --}}
        <section class="row">
            <div class="col-12">
                <div class="row">
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon blue mb-2"><i class="iconly-boldProfile"></i></div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Member Aktif</h6>
                                        <h6 class="font-extrabold mb-0">{{ $users->count() }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon green mb-2"><i class="iconly-boldBookmark"></i></div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Buku Tersedia</h6>
                                        <h6 class="font-extrabold mb-0">{{ $books->count() }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. FORM TAMBAH (Gaya Halaman Create) --}}
        <section class="section">
            <form action="{{ route('borrowing.store') }}" method="POST">
                @csrf
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">Input Peminjaman Baru</h4>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-lg"></i> Simpan Transaksi
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Pilih Member -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Member (Peminjam)</label>
                                    <select name="user_id" class="choices form-select" required>
                                        <option value="" disabled selected>Cari nama member...</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Pilih Buku -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Judul Buku</label>
                                    <select name="book_id" class="choices form-select" required>
                                        <option value="" disabled selected>Cari judul buku...</option>
                                        @foreach ($books as $book)
                                            <option value="{{ $book->id }}">{{ $book->title }} (Stok:
                                                {{ $book->stock }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal Batas Kembali</label>
                                    <input type="date" name="return_date" class="form-control"
                                        value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                                    <input type="hidden" name="borrow_date" value="{{ date('Y-m-d') }}">
                                    <i>default ny 7 hri</i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>

        {{-- 3. TABEL DATA --}}
        <section class="section">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="card-title">Riwayat & Status Peminjaman</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="table1">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Member</th>
                                    <th>Judul Buku</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Batas Kembali</th>
                                    <th>Status</th>
                                    <th>Denda</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($borrowings as $item)
                                    <tr class="align-middle">
                                        <td>{{ $loop->iteration }}</td>
                                        <td><span class="fw-bold">{{ $item->user->name }}</span></td>
                                        <td>{{ $item->book->title }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->borrow_date)->format('d/m/Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->return_date)->format('d/m/Y') }}</td>

                                        {{-- KOLOM STATUS (Pakai Badge biar warna-warni) --}}
                                        <td>
                                            @if ($item->status == 'dipinjam')
                                                @if (\Carbon\Carbon::now()->gt($item->return_date))
                                                    <span class="text-danger">Terlambat</span>
                                                @else
                                                    <span class="text-warning">Dipinjam</span>
                                                @endif
                                            @else
                                                <span class="text-success">Dikembalikan</span>
                                            @endif
                                        </td>

                                        {{-- KOLOM DENDA --}}
                                        <td>
                                            @if ($item->fine_amount > 0)
                                                <span class="text-danger fw-bold">Rp
                                                    {{ number_format($item->fine_amount) }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>



                                        {{-- KOLOM AKSI (Khusus Tombol) --}}
                                        <td>
                                            @if ($item->status == 'dipinjam')
                                                <form action="{{ route('borrowing.return', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn btn-sm btn-outline-success"
                                                        onclick="return confirm('Konfirmasi pengembalian buku ini?')">
                                                        <i class="bi bi-arrow-repeat"></i> Kembalikan
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted small">
                                                    Selesai pada:
                                                    {{ \Carbon\Carbon::parse($item->actual_return_date)->format('d/m/Y') }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selects = document.querySelectorAll('.choices');
            selects.forEach(el => {
                new Choices(el, {
                    searchEnabled: true,
                    itemSelectText: '',
                    placeholder: true
                });
            });
        });
    </script>

    @if (session('pay_fine'))
        <div class="modal fade show" id="modalPay" style="display: block; background: rgba(0,0,0,0.5);" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-danger shadow-lg">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title"><i class="bi bi-cash-coin"></i> Pembayaran Denda</h5>
                    </div>
                    <form action="{{ route('borrowing.return', session('pay_fine')['id']) }}" method="POST">
                        @csrf @method('PUT')
                        <input type="hidden" name="confirm_payment" value="1">

                        <div class="modal-body text-center py-4">
                            <p class="mb-1">Buku ini terlambat dikembalikan.</p>
                            <h3 class="text-danger fw-bold mb-4">Total Denda: Rp
                                {{ number_format(session('pay_fine')['amount']) }}</h3>
                            <div class="alert alert-warning small">
                                <i class="bi bi-exclamation-triangle"></i> Pastikan Member sudah membayar denda secara tunai
                                sebelum melanjutkan.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('borrowing.index') }}" class="btn btn-light">Batal</a>
                            <button type="submit" class="btn btn-danger">Sudah Bayar & Kembalikan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection
