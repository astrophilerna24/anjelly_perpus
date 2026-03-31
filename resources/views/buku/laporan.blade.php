<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Perpustakaan | Digital Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8f9fa; 
            color: #2d3436;
        }
        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e9ecef;
        }
        .navbar-brand { color: #0d6efd !important; }
        .nav-link { color: #636e72 !important; font-weight: 500; }
        .nav-link.active { color: #0d6efd !important; font-weight: 700; }

        .card-laporan {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            background: #fff;
        }
        .header-gradient {
            background: linear-gradient(135deg, #0d6efd 0%, #0099ff 100%);
            border-radius: 20px 20px 0 0;
            padding: 30px;
            color: white;
        }
        .table {
            margin-bottom: 0;
        }
        .table thead th {
            background-color: #f8fafc;
            border-bottom: 2px solid #edf2f7;
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 15px;
        }
        .table tbody td {
            padding: 18px 15px;
            border-bottom: 1px solid #f1f5f9;
        }
        .user-name { font-weight: 700; color: #1e293b; margin-bottom: 0; }
        .book-title { font-weight: 600; color: #0d6efd; }
        
        /* Badge UI */
        .status-badge {
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
        }
        .bg-status-pinjam { background-color: #fff3cd; color: #856404; }
        .bg-status-kembali { background-color: #d1e7dd; color: #0f5132; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top mb-5">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">📚 Perpus Digital</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/buku">Master Buku</a></li>
                    <li class="nav-item"><a class="nav-link active" href="/laporan">Laporan</a></li>
                </ul>
                <form action="/logout" method="POST" class="ms-lg-4">
                    @csrf
                    <button class="btn btn-danger btn-sm rounded-pill px-4">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card-laporan">
            <div class="header-gradient text-center">
                <h4 class="fw-bold mb-1">Rekapitulasi Peminjaman</h4>
                <p class="mb-0 opacity-75 small">Data laporan perpustakaan real-time</p>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th class="text-start">Peminjam</th>
                            <th class="text-start">Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjaman as $p)
                        <tr class="text-center">
                            <td class="text-muted fw-bold">{{ $loop->iteration }}</td>
                            <td class="text-start">
                                <p class="user-name">{{ $p->user->NamaLengkap }}</p>
                                <span class="text-muted small">{{ $p->user->Email }}</span>
                            </td>
                            <td class="text-start book-title">{{ $p->buku->Judul }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->TanggalPeminjaman)->format('d/m/Y') }}</td>
                            <td class="text-muted">
                                {{ $p->TanggalPengembalian ? \Carbon\Carbon::parse($p->TanggalPengembalian)->format('d/m/Y') : '-' }}
                            </td>
                            <td>
                                @if($p->StatusPeminjaman == 'Dipinjam')
                                    <span class="status-badge bg-status-pinjam">⚠️ Dipinjam</span>
                                @else
                                    <span class="status-badge bg-status-kembali">✔ Kembali</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <p class="mb-0">Tidak ada riwayat peminjaman buku.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <p class="text-muted small">© 2026 Sistem Informasi Perpustakaan Digital</p>
        </div>
    </div>

</body>
</html>