@extends('layouts.frontend.app')

@section('content')
<div class="container py-5" style="min-height: 80vh; max-width: 1400px;">
    {{-- Header Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-black text-heading mb-1">📚 Riwayat Peminjaman</h2>
            <p class="text-muted">Klik pada buku untuk detail. Bayar denda tepat waktu ya!</p>
        </div>
        <a href="{{ route('kategori.buku') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
            <i class="bi bi-plus-lg me-2"></i> Pinjam Buku Lagi
        </a>
    </div>

    @if($borrowings->isEmpty())
        {{-- Tampilan Jika Kosong --}}
        <div class="text-center py-5">
            <img src="{{ asset('assets/static/images/empty-history.svg') }}" style="width: 250px; opacity: 0.5;" class="mb-4">
            <h4 class="text-muted fw-bold">Belum ada riwayat peminjaman</h4>
            <p class="text-muted">Yuk, cari buku menarik di katalog kami!</p>
        </div>
    @else
        {{-- Grid Riwayat --}}
        <div class="row g-4">
            @foreach($borrowings as $item)
            <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                <div class="position-relative h-100">
                    {{-- Link Pembungkus ke Detail Buku --}}
                    <a href="{{ route('buku.detail', $item->book->id) }}" class="card-webtoon-wrapper h-100">
                        <div class="card border-0 shadow-sm rounded-4 h-100 bg-info-card overflow-hidden">
                            <div class="p-3 d-flex flex-column h-100">
                                {{-- Cover Buku --}}
                                <div class="text-center mb-3">
                                    <img src="{{ $item->book->cover ? asset('storage/' . $item->book->cover) : asset('assets/static/images/no-cover.jpg') }}" 
                                         class="rounded-3 shadow-sm w-100" style="aspect-ratio: 2/3; object-fit: cover;">
                                </div>
                                
                                {{-- Informasi Status --}}
                                <div class="flex-grow-1">
                                    <h6 class="judul-text mb-2">{{ $item->book->title }}</h6>
                                    
                                    <div class="mb-3">
                                        @if($item->status == 'pending')
                                            <span class="badge bg-warning-subtle text-warning w-100 py-2">🕒 PENDING</span>
                                        @elseif($item->status == 'dipinjam')
                                            {{-- CEK DENDA DARI MODEL (Injeksi CSS Merah jika telat) --}}
                                            @if($item->fine_amount > 0)
                                                <span class="badge bg-danger-subtle text-danger w-100 py-2">⚠️ TERLAMBAT</span>
                                            @else
                                                <span class="badge bg-info-subtle text-info w-100 py-2">📖 DIPINJAM</span>
                                            @endif
                                        @elseif($item->status == 'menunggu_verifikasi')
                                            <span class="badge bg-primary-subtle text-primary w-100 py-2">🔎 VERIFIKASI</span>
                                        @elseif($item->status == 'dikembalikan')
                                            <span class="badge bg-success-subtle text-success w-100 py-2">✅ KEMBALI</span>
                                        @elseif($item->status == 'ditolak')
                                            <span class="badge bg-danger-subtle text-danger w-100 py-2">❌ DITOLAK</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Footer & Tombol Bayar --}}
                                <div class="mt-auto pt-2 border-top border-light-subtle">
                                    {{-- Hanya muncul jika status masih dipinjam tapi sudah ada denda --}}
                                    @if($item->status == 'dipinjam' && $item->fine_amount > 0)
                                        <button type="button" class="btn btn-danger btn-sm w-100 rounded-pill fw-bold" 
                                                onclick="event.preventDefault(); event.stopPropagation();"
                                                data-bs-toggle="modal" data-bs-target="#payModal{{ $item->id }}">
                                            Bayar Rp{{ number_format($item->fine_amount) }}
                                        </button>
                                    @else
                                        <div class="text-center">
                                            <small class="text-muted" style="font-size: 0.65rem;">
                                                <i class="bi bi-clock"></i> {{ $item->updated_at->diffForHumans() }}
                                            </small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            {{-- Modal Upload Pembayaran --}}
            <div class="modal fade" id="payModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 rounded-4 shadow-lg">
                        <form action="{{ route('borrowing.upload-payment', $item->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header border-0">
                                <h5 class="modal-title fw-bold">Upload Bukti Denda</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center">
                                <h2 class="fw-bold text-danger mb-0">Rp{{ number_format($item->fine_amount) }}</h2>
                                <p class="text-muted small mt-2">Silakan transfer ke rekening perpus dan upload fotonya.</p>
                                <div class="text-start mt-3">
                                    <label class="form-label small fw-bold">Pilih Foto Bukti</label>
                                    <input type="file" name="proof_payment" class="form-control rounded-3" required accept="image/*">
                                </div>
                            </div>
                            <div class="modal-footer border-0 p-3">
                                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold py-2">Kirim Bukti Pembayaran</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

<style>
    .fw-black { font-weight: 900; }
    .text-heading { color: var(--bs-heading-color) !important; }
    .card-webtoon-wrapper { text-decoration: none !important; display: block; height: 100%; transition: 0.3s; }
    .bg-info-card { background-color: var(--bs-tertiary-bg) !important; border: 1px solid transparent !important; height: 100%; }
    .card-webtoon-wrapper:hover { transform: translateY(-5px); }
    .card-webtoon-wrapper:hover .bg-info-card { border-color: var(--bs-primary) !important; box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
    .judul-text { color: var(--bs-heading-color) !important; font-size: 0.85rem !important; font-weight: 700; line-height: 1.2; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.1em; }
    .badge { font-weight: 800; font-size: 0.6rem; letter-spacing: 0.5px; border-radius: 6px; }

    [data-bs-theme="dark"] .bg-warning-subtle { background: rgba(255, 193, 7, 0.15) !important; }
    [data-bs-theme="dark"] .bg-info-subtle { background: rgba(13, 202, 240, 0.15) !important; }
    [data-bs-theme="dark"] .bg-primary-subtle { background: rgba(67, 94, 190, 0.15) !important; }
    [data-bs-theme="dark"] .bg-success-subtle { background: rgba(25, 135, 84, 0.15) !important; }
    [data-bs-theme="dark"] .bg-danger-subtle { background: rgba(220, 53, 69, 0.15) !important; }
</style>
@endsection
