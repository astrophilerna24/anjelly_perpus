<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Perpus Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .preview-cover {
            width: 120px;
            height: 160px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Perpus Digital</a>
    </div>
</nav>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold py-3">
                    <i class="bi bi-pencil-square"></i> Edit Data Buku: {{ $buku->Judul }}
                </div>
                <div class="card-body p-4">
                    <form action="/buku/{{ $buku->BukuID }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') 

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Judul Buku</label>
                            <input type="text" name="Judul" class="form-control" value="{{ $buku->Judul }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label fw-semibold">Penulis</label>
                                <input type="text" name="Penulis" class="form-control" value="{{ $buku->Penulis }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Tahun</label>
                                <input type="number" name="TahunTerbit" class="form-control" value="{{ $buku->TahunTerbit }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Penerbit</label>
                            <input type="text" name="Penerbit" class="form-control" value="{{ $buku->Penerbit }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="KategoriID" class="form-select" required>
                                @foreach($kategori as $k)
                                    <option value="{{ $k->KategoriID }}" {{ $buku->KategoriID == $k->KategoriID ? 'selected' : '' }}>
                                        {{ $k->NamaKategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Cover Buku (JPG/PNG)</label>
                            <div class="mb-2">
                                @if($buku->Cover)
                                    <p class="small text-muted mb-1">Cover saat ini:</p>
                                    <img src="{{ asset('storage/' . $buku->Cover) }}" alt="Cover" class="preview-cover mb-2">
                                @else
                                    <div class="p-3 bg-light border rounded text-center mb-2" style="width: 120px;">
                                        <span class="text-muted small">No Cover</span>
                                    </div>
                                @endif
                            </div>
                            <input type="file" name="Cover" class="form-control" accept="image/*">
                            <div class="form-text text-danger">*Kosongkan jika tidak ingin mengubah cover.</div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/buku" class="btn btn-light px-4">Batal</a>
                            <button type="submit" class="btn btn-primary px-4">Update Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>