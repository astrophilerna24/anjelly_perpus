@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Laporan Peminjaman Buku</h5>
        <button onclick="window.print()" class="btn btn-success btn-sm">Cetak Laporan (PDF)</button>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($laporan as $key => $l)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $l->user->NamaLengkap }}</td>
                    <td>{{ $l->buku->Judul }}</td>
                    <td>{{ $l->TanggalPeminjaman }}</td>
                    <td>{{ $l->TanggalPengembalian ?? '-' }}</td>
                    <td>
                        <span class="badge {{ $l->StatusPeminjaman == 'Dipinjam' ? 'bg-warning' : 'bg-success' }}">
                            {{ $l->StatusPeminjaman }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
    @media print {
        .btn, nav { display: none !important; }
        .card { border: none !important; }
    }
</style>
@endsection