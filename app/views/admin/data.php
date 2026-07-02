<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil & Data - Admin Web Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php?page=admin&action=index">Admin Sekolah</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php?page=admin&action=index">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="index.php?page=admin&action=data">Profil & Data</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=admin&action=berita">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=admin&action=galeri">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=admin&action=ekstrakurikuler">Ekskul</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="index.php?page=admin&action=logout">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="mb-4">Kelola Profil & Data Statistik</h2>
        
        <div class="card shadow-sm border-0 mb-5">
            <div class="card-body p-4 p-lg-5">
                
                <form method="POST" action="" class="row g-3">
                    
                    <div class="col-12">
                        <label class="form-label fw-bold">Deskripsi Sekolah</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required><?= isset($statistik['deskripsi']) ? $statistik['deskripsi'] : ''; ?></textarea>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Visi</label>
                        <textarea name="visi" class="form-control" rows="4" required><?= isset($statistik['visi']) ? $statistik['visi'] : ''; ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Misi</label>
                        <textarea name="misi" class="form-control" rows="4" required><?= isset($statistik['misi']) ? $statistik['misi'] : ''; ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Jumlah Guru</label>
                        <input type="number" name="jumlah_guru" class="form-control" value="<?= $statistik['jumlah_guru']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Jumlah Siswa</label>
                        <input type="number" name="jumlah_siswa" class="form-control" value="<?= $statistik['jumlah_siswa']; ?>" required>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary px-4 py-2">Simpan Perubahan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

</body>
</html>