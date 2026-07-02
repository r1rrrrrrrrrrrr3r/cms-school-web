<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Web Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="?page=admin&action=index.php">Admin Sekolah</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="?page=admin&action=index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="?page=admin&action=data">Profil & Data</a></li>
                    <li class="nav-item"><a class="nav-link" href="?page=admin&action=berita">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="?page=admin&action=galeri">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="?page=admin&action=ekstrakurikuler">Ekskul</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="?page=admin&action=logout">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex align-items-center">
                    <div class="me-3 d-none d-md-block">
                        <i class="bi bi-person-circle text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-1">Selamat Datang, Admin! 👋</h2>
                        <p class="text-muted mb-0">Ini adalah pusat pengelolaan konten website sekolah. Pantau statistik dan kelola data dengan mudah melalui panel di bawah ini.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card border-0 bg-primary text-white shadow-sm h-100 rounded-3 position-relative overflow-hidden">
                    <div class="card-body p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase fw-semibold mb-2" style="opacity: 0.8;">Total Guru</h6>
                            <h2 class="card-text fw-bold mb-0 display-5"><?= $statistik['jumlah_guru']; ?></h2>
                        </div>
                        <i class="bi bi-person-video3 display-1" style="opacity: 0.2; position: absolute; right: 20px; top: 10px;"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 bg-success text-white shadow-sm h-100 rounded-3 position-relative overflow-hidden">
                    <div class="card-body p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase fw-semibold mb-2" style="opacity: 0.8;">Total Siswa</h6>
                            <h2 class="card-text fw-bold mb-0 display-5"><?= $statistik['jumlah_siswa']; ?></h2>
                        </div>
                        <i class="bi bi-people-fill display-1" style="opacity: 0.2; position: absolute; right: 20px; top: 10px;"></i>
                    </div>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mb-3">Akses Cepat</h5>
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <a href="?page=admin&action=data" class="btn btn-outline-primary w-100 py-4 shadow-sm d-flex flex-column align-items-center">
                    <i class="bi bi-building fs-1 mb-2"></i>
                    <span class="fw-semibold">Profil Sekolah</span>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="?page=admin&action=berita" class="btn btn-outline-success w-100 py-4 shadow-sm d-flex flex-column align-items-center">
                    <i class="bi bi-newspaper fs-1 mb-2"></i>
                    <span class="fw-semibold">Kelola Berita</span>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="?page=admin&action=galeri" class="btn btn-outline-warning w-100 py-4 shadow-sm d-flex flex-column align-items-center">
                    <i class="bi bi-images fs-1 mb-2"></i>
                    <span class="fw-semibold">Galeri Foto</span>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="?page=admin&action=ekstrakurikuler" class="btn btn-outline-info w-100 py-4 shadow-sm d-flex flex-column align-items-center">
                    <i class="bi bi-dribbble fs-1 mb-2"></i>
                    <span class="fw-semibold">Data Ekskul</span>
                </a>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>