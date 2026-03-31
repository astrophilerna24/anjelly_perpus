<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Perpus Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }
        .card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }
        .register-header {
            background: #ffffff;
            padding: 30px 30px 0 30px;
            text-align: center;
        }
        .register-header h3 {
            font-weight: 600;
            color: #4a4a4a;
            margin-bottom: 5px;
        }
        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
        }
        .form-control {
            border-radius: 10px;
            padding: 10px 15px;
            border: 1px solid #e1e1e1;
            font-size: 0.9rem;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(118, 75, 162, 0.15);
            border-color: #764ba2;
        }
        .btn-success {
            background: #28a745;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: 0.3s;
            margin-top: 10px;
        }
        .btn-success:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        .alert {
            border-radius: 12px;
            font-size: 0.85rem;
            border: none;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg">
                    <div class="register-header">
                        <span style="font-size: 40px;">📝</span>
                        <h3>Daftar Akun Baru</h3>
                        <p class="text-muted small">Silakan isi data diri kamu ya, bubb!</p>
                    </div>
                    <div class="card-body p-4">
                        
                        @if ($errors->any())
                            <div class="alert alert-danger shadow-sm">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="/register" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="Username" class="form-control" placeholder="joko_perpus" required value="{{ old('Username') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="Email" class="form-control" placeholder="email@contoh.com" required value="{{ old('Email') }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="NamaLengkap" class="form-control" placeholder="Nama asli kamu" required value="{{ old('NamaLengkap') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="Password" class="form-control" placeholder="Minimal 5 karakter" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Alamat</label>
                                <textarea name="Alamat" class="form-control" rows="2" placeholder="Alamat lengkap rumah" required>{{ old('Alamat') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-success w-100 shadow-sm text-white">Daftar Sekarang 🚀</button>
                        </form>
                    </div>
                    <div class="card-footer bg-light border-0 py-3 text-center">
                        <p class="mb-0 small text-muted">Sudah punya akun? <a href="/login" class="text-decoration-none fw-bold" style="color: #764ba2;">Login di sini</a></p>
                    </div>
                </div>
                <p class="text-center mt-4 text-white-50 small">© 2026 Perpustakaan Digital Nasional</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>