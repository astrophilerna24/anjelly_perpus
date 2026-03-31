<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pinjam | Perpus Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            /* Gradasi Background Body */
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%); 
            min-height: 100vh;
        }
        .card { 
            border: none; 
            border-radius: 20px; 
            overflow: hidden;
        }
        .card-header-custom {
            /* PERUBAHAN: Biru Gradasi di Header */
            background: linear-gradient(45deg, #007bff, #00d2ff);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .book-preview {
            background-color: #f0f7ff;
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 25px;
            border: 1px dashed #007bff;
        }
        .form-label { font-weight: 600; color: #495057; }
        .form-control { 
            border-radius: 10px; 
            padding: 12px; 
            border: 1px solid #ced4da;
        }
        .form-control:focus {
            /* Efek Focus Biru */
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
            border-color: #007bff;
        }
        .btn-gas {
            /* Tombol Biru Solid ke Terang */
            background: linear-gradient(45deg, #0062cc, #0096ff);
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 700;
            color: white;
            transition: 0.3s;
        }
        .btn-gas:hover {
            background: linear-gradient(45deg, #004a9b, #007bff);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
            color: white;
        }
        .btn-batal {
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            color: #6c757d;
        }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg">
                    <div class="card-header-custom">
                        <h3 class="fw-bold mb-0">Konfirmasi Pinjam</h3>
                        <p class="small mb-0 opacity-75">Yuk, tentukan kapan bukunya balik!</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <form action="/proses-pinjam" method="POST">
                            @csrf
                            <input type="hidden" name="BukuID" value="{{ $buku->BukuID }}">
                            
                            <div class="book-preview d-flex align-items-center">
                                <div class="me-3">
                                    @if($buku->Cover) {{-- Pakai kolom Cover sesuai database --}}
                                        <img src="{{ asset('storage/' . $buku->Cover) }}" width="60" class="rounded shadow-sm" alt="cover">
                                    @else
                                        <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 80px; font-size: 10px;">No Cover</div>
                                    @endif
                                </div>
                                <div>
                                    <label class="small text-primary d-block fw-bold">Buku Pilihan:</label>
                                    <span class="fw-bold text-dark fs-5">{{ $buku->Judul }}</span>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small text-uppercase">📅 Tanggal Peminjaman</label>
                                <input type="date" name="TanggalPeminjaman" class="form-control bg-light" value="{{ date('Y-m-d') }}" required readonly>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small text-uppercase">🏁 Waktu Pengembalian</label>
                                <input type="date" name="TanggalPengembalian" class="form-control" 
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}" 
                                       value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                            </div>

                            <div class="row g-2">
                                <div class="col-4">
                                    <a href="/peminjaman" class="btn btn-light btn-batal w-100">Batal</a>
                                </div>
                                <div class="col-8">
                                    <button type="submit" class="btn btn-gas w-100">Gas Pinjam! 🚀</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>