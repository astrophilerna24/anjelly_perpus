<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Dashboard | Perpus Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f0f2f5; color: #1a202c; }
        .navbar { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(0,0,0,0.05); }
        .navbar-brand { font-weight: 700; color: #0d6efd !important; }
        .nav-link { color: #4a5568 !important; font-weight: 600; margin: 0 5px; border-radius: 8px; }
        .nav-link:hover, .nav-link.active { background: #eef2ff; color: #4338ca !important; }
        .btn-logout { background: #fee2e2; color: #b91c1c; font-weight: 600; border: none; padding: 8px 20px; border-radius: 10px; }
        .stat-card { border: none; border-radius: 20px; transition: all 0.3s ease; background: #fff; }
        .icon-box { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 15px; }
        .bg-blue { background: #e0e7ff; color: #4338ca; }
        .bg-green { background: #dcfce7; color: #15803d; }
        .bg-purple { background: #f3e8ff; color: #7e22ce; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top mb-5 py-3">
        <div class="container">
            <a class="navbar-brand" href="/dashboard">✨ PERPUS <span class="text-dark">PRO</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto me-4">
                    <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="/dashboard">Dashboard</a>
                    @if(auth()->user()->role != 'peminjam')
                        <a class="nav-link" href="/buku">Master Buku</a>
                        <a class="nav-link" href="/laporan">Laporan</a>
                        @if(auth()->user()->role == 'administrator')
                            <a class="nav-link {{ Request::is('admin/petugas*') ? 'active' : '' }}" href="/admin/petugas">Kelola Petugas</a>
                        @endif
                    @else
                        <a class="nav-link" href="/peminjaman">Cari Buku</a>
                        <a class="nav-link" href="/koleksi-saya">Koleksi</a>
                    @endif
                </ul>
                <form action="/logout" method="POST" class="m-0">
                    @csrf
                    <button class="btn-logout shadow-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>