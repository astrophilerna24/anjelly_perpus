<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Saya | Perpus Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f8f9fa; 
        }
        .navbar-custom {
            background: linear-gradient(45deg, #007bff, #00d2ff);
            color: white;
            padding: 1.5rem 0;
            margin-bottom: 3rem;
            border-radius: 0 0 25px 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .card-koleksi {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s ease;
            overflow: hidden;
        }
        .card-koleksi:hover {
            transform: translateY(-10px);
        }
        .img-container {
            height: 200px;
            overflow: hidden;
            background-color: #e9ecef;
        }
        .img-koleksi {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .btn-back {
            border-radius: 10px;
            font-weight: 600;
            padding: 8px 20px;
        }
    </style>
</head>
<body>

    <div class="navbar-custom">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold mb-0">❤ Koleksi Pribadi</h3>
                <p class="small mb-0 opacity-75">Daftar buku yang kamu simpan, Bub!</p>
            </div>
            <a href="/peminjaman" class="btn btn-light btn-back text-primary shadow-sm">← Kembali</a>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row">
            @forelse($koleksi as $k)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm card-koleksi">
                        {{-- 1. Cek apakah relasi buku ada --}}
                        @if($k->buku)
                            <div class="img-container">
                                @if($k->buku->Cover)
                                    <img src="{{ asset('storage/' . $k->buku->Cover) }}" class="img-koleksi" alt="cover">
                                @else
                                    <div class="d-flex align-items-center justify-content-center h-100 text-muted small">
                                        No Cover
                                    </div>
                                @endif
                            </div>
                            <div class="card-body">
                                <h6 class="fw-bold text-dark mb-1">{{ $k->buku->Judul }}</h6>
                                <p class="text-muted small mb-2">✍ {{ $k->buku->Penulis }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="badge bg-light text-primary border border-primary-subtle">
                                        {{ $k->buku->TahunTerbit }}
                                    </span>
                                    <a href="/pinjam/{{ $k->buku->BukuID }}" class="btn btn-sm btn-primary rounded-pill px-3">Pinjam</a>
                                </div>
                            </div>
                        @else
                            {{-- 2. Tampilan kalau data buku di DB ternyata hilang --}}
                            <div class="card-body text-center d-flex align-items-center justify-content-center" style="min-height: 200px;">
                                <div>
                                    <p class="text-danger mb-0">⚠️</p>
                                    <small class="text-muted">Data buku sudah tidak tersedia.</small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                {{-- 3. Tampilan kalau koleksi masih kosong --}}
                <div class="col-12 text-center py-5">
                    <div class="mb-3" style="font-size: 50px;">📚</div>
                    <h5 class="text-muted">Belum ada buku di koleksi kamu, Bub.</h5>
                    <p class="small text-secondary">Cari buku menarik dan klik tombol bintang untuk simpan di sini!</p>
                    <a href="/peminjaman" class="btn btn-primary mt-3 px-4 rounded-pill">Cari Buku</a>
                </div>
            @endforelse
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>