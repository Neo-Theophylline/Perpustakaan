@extends('layouts.backend.app')

@section('content')
    <div class="page-heading">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Manajemen Pengguna</h3>
        </div>

        <section class="row">
            <div class="col-12">
                <div class="row">
                    <!-- Total Semua Pengguna -->
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon blue mb-2"><i class="iconly-boldShow"></i></div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Total User</h6>
                                        <h6 class="font-extrabold mb-0">{{ $totalAll }} Orang</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Admin -->
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon red mb-2"><i class="iconly-boldShield-Done"></i></div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Admin</h6>
                                        <h6 class="font-extrabold mb-0">{{ $totalAdmin }} User</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Petugas -->
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon purple mb-2"><i class="iconly-boldWork"></i></div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Petugas</h6>
                                        <h6 class="font-extrabold mb-0">{{ $totalPetugas }} Staf</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Member -->
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon green mb-2"><i class="iconly-boldUser"></i></div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Member</h6>
                                        <h6 class="font-extrabold mb-0">{{ $totalMember }} Orang</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- BARIS FILTER --}}
        <section class="mb-3">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('user.index') }}" method="GET">
                        <div class="row g-2">
                            <div class="col-md-6">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari nama atau email..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-4">
                                <select name="role" class="form-select" onchange="this.form.submit()">
                                    <option value="">Semua Role</option>
                                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="petugas" {{ request('role') == 'petugas' ? 'selected' : '' }}>Petugas
                                    </option>
                                    <option value="member" {{ request('role') == 'member' ? 'selected' : '' }}>Member
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <a href="{{ route('user.index') }}" class="btn btn-light-primary w-100">Reset</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="card-title mb-0">Daftar User</h5>
                        {{-- Ganti button modal tadi jadi link ini --}}
                        <a href="{{ route('user.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg"></i> Tambah User
                        </a>

                    </div>
                    <table class="table table-hover" id="table1">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No. Telp</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if ($user->foto)
                                            <img src="{{ asset('storage/' . $user->foto) }}"
                                                style="width: 40px; height: 40px; object-fit: cover; border-radius: 10px;">
                                        @else
                                            <div class="bg-primary text-white d-flex align-items-center justify-content-center"
                                                style="width: 40px; height: 40px; border-radius: 10px; font-size: 12px; font-weight: bold;">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone ?? '-' }}</td>
                                    <td>
                                        @if ($user->role == 'admin')
                                            <span class="text-primary">Admin</span>
                                        @elseif($user->role == 'petugas')
                                            <span class="text-warning">Petugas</span>
                                        @else
                                            <span class="text-success">Member</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{-- Tombol Edit Langsung Ke Halaman Edit --}}
                                        <a href="{{ route('user.edit', $user->id) }}"
                                            class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>

                                        <form action="{{ route('user.destroy', $user->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Yakin hapus user ini?')">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
    </div>
    </section>

    {{-- MODAL ADD --}}
    <div class="modal fade" id="modalAdd" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label>Nama</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="form-group mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="form-group mb-3">
                            <label>Role</label>
                            <select name="role" class="form-select">
                                <option value="member">Member</option>
                                <option value="petugas">Petugas</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
