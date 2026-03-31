@extends('layouts.app')

@section('content')
<div class="container pb-5">
    <div class="row">
        {{-- FORM INPUT --}}
        @if(auth()->user()->role != 'peminjam')
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-primary text-white fw-bold py-3">
                    ✨ Input Buku Baru
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    
                    {{-- WAJIB: enctype="multipart/form-data" --}}
                    <form action="/buku" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <label class="small fw-bold">Judul Buku</label>
                            <input type="text" name="Judul" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold">Kategori</label>
                            <select name="KategoriID" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategori as $k)
                                    <option value="{{ $k->KategoriID }}">{{ $k->NamaKategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2 row">
                            <div class="col-6">
                                <label class="small fw-bold">Penulis</label>
                                <input type="text" name="Penulis" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label class="small fw-bold">Tahun</label>
                                <input type="number" name="TahunTerbit" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold">Penerbit</label>
                            <input type="text" name="Penerbit" class="form-control" required>
                        </div>
                        {{-- INPUT FILE --}}
                        <div class="mb-3">
                            <label class="small fw-bold">Cover Buku (JPG/PNG)</label>
                            <input type="file" name="Cover" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">🚀 Simpan Buku</button>
                    </form>
                </div>
            </div>
        </div>
        @endif

        {{-- DAFTAR BUKU --}}
        <div class="{{ auth()->user()->role == 'peminjam' ? 'col-md-12' : 'col-md-8' }}">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                    <span>📚 Daftar Koleksi Buku</span>
                    <span class="badge bg-primary">{{ count($buku) }} Koleksi</span>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">Cover</th>
                                <th>Info Buku</th>
                                <th>Penerbit</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($buku as $b)
                            <tr>
                                <td class="px-4">
                                    @if($b->Cover)
                                        <img src="{{ asset('storage/' . $b->Cover) }}" 
                                             style="width: 60px; height: 80px; object-fit: cover;" 
                                             class="rounded shadow-sm border">
                                    @else
                                        <div class="bg-light border rounded text-muted d-flex align-items-center justify-content-center" 
                                             style="width: 60px; height: 80px; font-size: 10px; text-align: center;">
                                            No<br>Cover
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $b->Judul }}</div>
                                    <small>{{ $b->Penulis }} ({{ $b->TahunTerbit }})</small><br>
                                    <span class="badge bg-info" style="font-size: 10px;">
                                        {{ $b->kategori->NamaKategori ?? 'Umum' }}
                                    </span>
                                </td>
                                <td>{{ $b->Penerbit }}</td>
                                <td class="text-center">
                                    @if(auth()->user()->role != 'peminjam')
                                        <div class="d-flex gap-1 justify-content-center">
                                            <a href="/buku/{{ $b->BukuID }}/edit" class="btn btn-sm btn-warning text-white">Edit</a>
                                            <form action="/buku/{{ $b->BukuID }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    @endif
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
@endsection