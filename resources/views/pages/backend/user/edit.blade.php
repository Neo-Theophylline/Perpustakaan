@extends('layouts.backend.app')

@section('content')
    <div class="page-heading">
        <!-- justify-content-between akan memisahkan teks (kiri) dan tombol (kanan) -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold">Edit Data User</h3>
                <p class="text-subtitle text-muted">Perbarui informasi untuk user: <strong>{{ $user->name }}</strong></p>
            </div>
            
            <!-- Bagian Tombol di Kanan -->
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('user.index') }}" class="btn btn-secondary shadow-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button type="submit" form="main-form" class="btn btn-primary shadow-sm">
                    <i class="bi bi-save"></i> Update User
                </button>
            </div>
        </div>
    </div>

    <div class="page-content">
        <section class="section">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form action="{{ route('user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            {{-- Preview Foto Saat Ini --}}
                            <div class="col-12 text-center mb-4">
                                <label class="form-label d-block fw-bold small">Foto Saat Ini</label>
                                <img src="{{ $user->foto ? asset('storage/' . $user->foto) : asset('assets/compiled/jpg/1.jpg') }}"
                                    class="rounded-circle shadow-sm border border-4 border-white"
                                    style="width: 120px; height: 120px; object-fit: cover;">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Nama Lengkap</label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Alamat Email</label>
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Role Akses</label>
                                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="member" {{ $user->role == 'member' ? 'selected' : '' }}>Member</option>
                                    <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas
                                    </option>
                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Ganti Foto Baru</label>
                                <input type="file" name="foto"
                                    class="form-control @error('foto') is-invalid @enderror">
                                <small class="text-muted small">Kosongkan jika tidak ingin ganti foto.</small>
                                @error('foto')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold small text-danger">Ganti Password</label>
                                <input type="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Isi jika ingin ganti password, kosongkan jika tidak...">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
