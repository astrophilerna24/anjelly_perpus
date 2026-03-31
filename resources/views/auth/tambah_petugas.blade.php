@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold m-0 text-dark">Manajemen Petugas</h4>
            <p class="text-muted small m-0">Kelola akun petugas perpustakaan di sini.</p>
        </div>
        <a href="/dashboard" class="btn btn-outline-secondary btn-sm d-flex align-items-center shadow-sm" style="border-radius: 10px; font-weight: 600;">
            <span class="me-2">🏠</span> Kembali ke Dashboard
        </a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-primary text-white fw-bold" style="border-radius: 15px 15px 0 0;">
                    Tambah Petugas Baru
                </div>
                <div class="card-body">
                    <form action="/admin/petugas" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="small fw-600">Username</label>
                            <input type="text" name="Username" class="form-control form-control-sm" placeholder="Contoh: petugas_rudi" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-600">Email</label>
                            <input type="email" name="Email" class="form-control form-control-sm" placeholder="email@perpus.com" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-600">Password</label>
                            <input type="password" name="Password" class="form-control form-control-sm" placeholder="Min. 5 karakter" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-600">Nama Lengkap</label>
                            <input type="text" name="NamaLengkap" class="form-control form-control-sm" placeholder="Nama asli petugas" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-600">Alamat</label>
                            <textarea name="Alamat" class="form-control form-control-sm" rows="2" placeholder="Alamat domisili petugas" required></textarea>
                        </div>
                        <button class="btn btn-primary btn-sm w-100 shadow-sm fw-bold">🚀 Simpan Petugas</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-dark text-white fw-bold" style="border-radius: 15px 15px 0 0;">
                    Daftar Petugas Aktif
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Username</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($petugas as $p)
                                <tr>
                                    <td class="ps-4 fw-600">{{ $p->Username }}</td>
                                    <td>{{ $p->NamaLengkap }}</td>
                                    <td><span class="text-muted">{{ $p->Email }}</span></td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="/admin/petugas/{{ $p->UserID }}/edit" class="btn btn-warning btn-sm text-white">
                                                Edit
                                            </a>
                                            
                                            <form action="/admin/petugas/{{ $p->UserID }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus petugas ini?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-danger btn-sm">Hapus</button>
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
        </div>
    </div>
</div>
@endsection