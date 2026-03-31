@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Selamat Datang, {{ auth()->user()->NamaLengkap }}! 👋</h2>
            <p class="text-secondary">Ini ringkasan aktivitas perpustakaan hari ini.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-4">
                <div class="icon-box bg-blue">📚</div>
                <h6 class="text-secondary fw-600">Total Koleksi Buku</h6>
                <h3 class="fw-bold m-0">{{ $totalBuku }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-4">
                <div class="icon-box bg-green">📖</div>
                <h6 class="text-secondary fw-600">Buku Sedang Dipinjam</h6>
                <h3 class="fw-bold m-0">{{ $totalPinjam }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-4">
                <div class="icon-box bg-purple">👥</div>
                <h6 class="text-secondary fw-600">Total Member Aktif</h6>
                <h3 class="fw-bold m-0">{{ $totalUser }}</h3>
            </div>
        </div>
    </div>
</div>
@endsection