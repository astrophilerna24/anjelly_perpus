<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Peminjaman | Perpus Digital</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .navbar { background: linear-gradient(45deg, #0dcaf0, #0d6efd); }
        .card { border: none; border-radius: 12px; transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
        .btn-primary { background-color: #0d6efd; border: none; border-radius: 8px; }
        .badge-star { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .list-group-item { border-left: none; border-right: none; padding: 1.2rem 0; }
        .book-title { color: #212529; font-weight: 700; height: 50px; overflow: hidden; }
        .img-cover { width: 100%; height: 180px; object-fit: cover; border-radius: 8px; }
        
        /* Custom Select2 Styling biar nyatu sama Bootstrap */
        .select2-container--default .select2-selection--single {
            height: 38px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px;
            padding-left: 12px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">📚 Perpus Digital</a>
            <div class="d-flex align-items-center">
                <a href="/dashboard" class="btn btn-link text-white text-decoration-none me-3 small">Dashboard</a>
                <a href="/koleksi-saya" class="btn btn-warning btn-sm fw-bold me-2 px-3 shadow-sm">❤ Koleksi Saya</a>
                <form action="/logout" method="POST">
                    @csrf
                    <button class="btn btn-danger btn-sm px-3 shadow-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0">Daftar Buku Tersedia</h4>
            <span class="badge bg-primary px-3 py-2 rounded-pill">{{ count($buku) }} Buku</span>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4 text-center">
                <strong>Berhasil!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4">
            @foreach($buku as $b)
            <div class="col-md-3">
                <div class="card h-100 shadow-sm p-2">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            @if($b->Cover)
                                <img src="{{ asset('storage/' . $b->Cover) }}" class="img-cover shadow-sm" alt="cover">
                            @else
                                <img src="https://via.placeholder.com/150x200?text=No+Cover" class="img-cover shadow-sm" alt="no-cover">
                            @endif
                        </div>
                        <h6 class="book-title mb-1">{{ $b->Judul }}</h6>
                        <p class="text-muted small mb-3">✍ {{ $b->Penulis }}</p>
                        
                        <div class="d-grid gap-2">
                            <a href="/pinjam/{{ $b->BukuID }}" class="btn btn-primary btn-sm fw-bold">Pinjam Sekarang</a>
                            <a href="/koleksi/{{ $b->BukuID }}" class="btn btn-outline-warning btn-sm w-100 fw-bold">⭐ Simpan</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="row mt-5">
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold text-dark">📖 Riwayat Pinjam Saya</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Judul Buku</th>
                                        <th>Tgl Pinjam</th>
                                        <th class="pe-4 text-end">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($peminjaman as $p)
                                    <tr>
                                        <td class="ps-4 fw-semibold">{{ $p->buku->Judul }}</td>
                                        <td><span class="text-muted small">{{ $p->TanggalPeminjaman }}</span></td>
                                        <td class="pe-4 text-end">
                                            <span class="badge {{ $p->StatusPeminjaman == 'Kembali' ? 'bg-success' : 'bg-warning text-dark' }} px-3">
                                                {{ $p->StatusPeminjaman }}
                                            </span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-5">Belum ada riwayat peminjaman.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">💬 Apa Kata Mereka?</h5>
                    </div>
                    <div class="card-body px-4">
                        <div class="list-group list-group-flush">
                            @php
                                $semuaUlasan = \App\Models\UlasanBuku::with(['user', 'buku'])->latest()->take(5)->get();
                            @endphp

                            @forelse($semuaUlasan as $u)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1 fw-bold text-primary">{{ $u->buku->Judul ?? 'Buku Dihapus' }}</h6>
                                            <p class="mb-1 text-dark">"{{ $u->Ulasan }}"</p>
                                            <small class="text-muted">
                                                Oleh: <strong>{{ $u->user->NamaLengkap ?? 'Anonim' }}</strong> • 
                                                {{ $u->created_at ? $u->created_at->diffForHumans() : 'Baru saja' }}
                                            </small>
                                        </div>
                                        <span class="badge badge-star">
                                            @for($i=0; $i<$u->Rating; $i++) ⭐ @endfor
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <p class="text-center text-muted py-4">Belum ada ulasan.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm sticky-top" style="top: 20px;">
                    <div class="card-header bg-secondary text-white py-3">
                        <h5 class="mb-0 fw-bold">Beri Ulasan</h5>
                    </div>
                    <div class="card-body">
                        <form action="/ulasan" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="small fw-bold mb-1">Pilih Buku</label>
                                <select name="BukuID" id="pilihBukuUlasan" class="form-select shadow-sm" style="width: 100%" required>
                                    <option value=""></option>
                                    @foreach($buku as $b)
                                        <option value="{{ $b->BukuID }}">{{ $b->Judul }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold mb-1">Rating</label>
                                <select name="Rating" class="form-select shadow-sm" required>
                                    <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                                    <option value="4">⭐⭐⭐⭐ (4)</option>
                                    <option value="3">⭐⭐⭐ (3)</option>
                                    <option value="2">⭐⭐ (2)</option>
                                    <option value="1">⭐ (1)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold mb-1">Komentar</label>
                                <textarea name="Ulasan" class="form-control shadow-sm" rows="4" placeholder="Apa pendapatmu tentang buku ini?" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100 fw-bold shadow">Kirim Ulasan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // Inisialisasi Select2 pada dropdown buku
            $('#pilihBukuUlasan').select2({
                placeholder: "Cari judul buku...",
                allowClear: true
            });
        });
    </script>
</body>
</html>