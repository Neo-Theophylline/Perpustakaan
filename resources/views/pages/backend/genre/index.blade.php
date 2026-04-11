@extends('layouts.backend.app')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Manajemen Genre</h3>
                <p class="text-subtitle text-muted">Kelola jenis/aliran buku</p>
            </div>
        </div>
    </div>

    <!-- Statistik Ringkas -->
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
                                    <h6 class="text-muted font-semibold">Total Genre</h6>
                                    <h6 class="font-extrabold mb-0">{{ $genres->count() }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Card statistik lainnya tetap sama seperti index kamu -->
            </div>
        </div>
    </section>

    <!-- Tabel Data -->
    <section class="section">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title mb-0">Daftar Genre</h5>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
                        <i class="bi bi-plus-lg"></i> Tambah Genre
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover" id="table1">
                        <thead>
                            <tr>
                                <th width="8%">#</th>
                                <th>Nama Genre</th>
                                <th>Slug (URL)</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($genres as $genre)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="fw-bold">{{ $genre->name }}</span></td>
                                    <td><code>{{ $genre->slug }}</code></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            {{-- Tombol Edit --}}
                                            <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal"
                                                data-bs-target="#modalEdit{{ $genre->id }}" title="Edit">
                                                <i class="bi bi-pencil-fill"></i>
                                            </button>

                                            {{-- Tombol Hapus --}}
                                            <form action="{{ route('genre.destroy', $genre->id) }}" method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Yakin ingin menghapus genre ini?')" title="Hapus">
                                                    <i class="bi bi-trash-fill"></i>
                                                </button>
                                            </form>
                                        </div>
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

<!-- ================= MODAL SECTION (DI LUAR TABEL) ================= -->

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalAdd" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('genre.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Genre Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="mb-2">Nama Genre</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Horror, Sci-Fi..." required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Genre</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT (Looping lagi di luar tabel) -->
@foreach ($genres as $genre)
    <div class="modal fade" id="modalEdit{{ $genre->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('genre.update', $genre->id) }}" method="POST" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Genre</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="mb-2">Nama Genre</label>
                        <input type="text" name="name" class="form-control" value="{{ $genre->name }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

@endsection
