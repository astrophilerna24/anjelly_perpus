<!DOCTYPE html>
<html>
<head>
    <title>Ulasan Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Perpus Digital | Ulasan</a>
            <a href="/dashboard" class="btn btn-outline-light btn-sm">Kembali</a>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white fw-bold d-flex justify-content-between">
                        <span>Semua Ulasan Pembaca</span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($ulasan as $u)
                            <div class="col-md-4 mb-3">
                                <div class="card h-100 border-start border-primary border-4 shadow-sm">
                                    <div class="card-body">
                                        <h6 class="fw-bold mb-1">{{ $u->buku->Judul }}</h6>
                                        <p class="text-muted small mb-2">Oleh: {{ $u->user->NamaLengkap }}</p>
                                        
                                        <div class="mb-2 text-warning">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fa{{ $i <= $u->Rating ? 's' : 'r' }} fa-star"></i>
                                            @endfor
                                            <span class="text-dark">({{ $u->Rating }}/5)</span>
                                        </div>

                                        <p class="card-text italic">"{{ $u->Ulasan }}"</p>
                                    </div>
                                    <div class="card-footer bg-transparent border-0">
                                        <small class="text-muted">{{ $u->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        @if($ulasan->isEmpty())
                            <div class="text-center py-5">
                                <p class="text-muted">Belum ada ulasan nih, bubb. Jadilah yang pertama!</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>