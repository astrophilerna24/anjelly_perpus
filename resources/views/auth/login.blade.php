<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            margin: 0;
        }
        .card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }
        .login-header {
            background: #ffffff;
            padding: 30px 30px 10px 30px;
            text-align: center;
        }
        .login-header h3 {
            font-weight: 600;
            color: #4a4a4a;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #e1e1e1;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(118, 75, 162, 0.25);
            border-color: #764ba2;
        }
        .btn-primary {
            background: #764ba2;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background: #5a397a;
            transform: translateY(-2px);
        }
        .brand-icon {
            font-size: 50px;
            margin-bottom: 10px;
            display: block;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-lg">
                    <div class="login-header">
                        <span class="brand-icon">📚</span>
                        <h3>Selamat Datang</h3>
                        <p class="text-muted small">Silakan login ke akun Perpus kamu</p>
                    </div>
                    <div class="card-body p-4">
                        <form action="/login" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Username</label>
                                <input type="text" name="Username" class="form-control" placeholder="Contoh: enjel_kece" required autofocus>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-secondary">Password</label>
                                <input type="password" name="Password" class="form-control" placeholder="••••••••" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 shadow">Masuk, Bubb! 🚀</button>
                        </form>
                    </div>
                    <div class="card-footer bg-light border-0 py-3 text-center">
                        <p class="mb-0 small text-muted">Belum punya akun? <a href="/register" class="text-decoration-none fw-bold" style="color: #764ba2;">Daftar Sekarang</a></p>
                    </div>
                </div>
                <p class="text-center mt-4 text-white-50 small">© 2026 Perpustakaan Digital Nasional</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Kita simpan pesan dari session ke variabel JS supaya VS Code tidak bingung
        const pesanError = "{{ session('error') }}";
        const pesanSukses = "{{ session('success') }}";

        if (pesanError) {
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal!',
                text: pesanError,
                confirmButtonColor: '#764ba2',
                timer: 3000,
                timerProgressBar: true
            });
        }

        if (pesanSukses) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: pesanSukses,
                confirmButtonColor: '#764ba2',
                timer: 3000,
                timerProgressBar: true
            });
        }
    </script>
</body>
</html>