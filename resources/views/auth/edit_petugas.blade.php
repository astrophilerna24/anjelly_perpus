<!DOCTYPE html>
<html>
<head>
    <title>Edit Petugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container">
        <div class="card shadow-sm border-0 col-md-6 mx-auto">
            <div class="card-header bg-primary text-white fw-bold">Edit Akun Petugas</div>
            <div class="card-body">
                <form action="/admin/petugas/{{ $petugas->UserID }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-2">
                        <label>Username</label>
                        <input type="text" name="Username" class="form-control" value="{{ $petugas->Username }}" required>
                    </div>
                    <div class="mb-2">
                        <label>Email</label>
                        <input type="email" name="Email" class="form-control" value="{{ $petugas->Email }}" required>
                    </div>
                    <div class="mb-2">
                        <label>Nama Lengkap</label>
                        <input type="text" name="NamaLengkap" class="form-control" value="{{ $petugas->NamaLengkap }}" required>
                    </div>
                    <div class="mb-2">
                        <label>Alamat</label>
                        <textarea name="Alamat" class="form-control">{{ $petugas->Alamat }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label>Password (Kosongkan jika tidak diganti)</label>
                        <input type="password" name="Password" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="/admin/petugas" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>