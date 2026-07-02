<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita - Admin Web Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php?page=admin&action=index">Admin Sekolah</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php?page=admin&action=index">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=admin&action=data">Profil & Data</a></li>
                    <li class="nav-item"><a class="nav-link active" href="index.php?page=admin&action=berita">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=admin&action=galeri">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=admin&action=ekstrakurikuler">Ekskul</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="index.php?page=admin&action=logout">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <h2 class="mb-4">Kelola Berita</h2>
        
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4 p-lg-5">
                <h5 class="card-title mb-4 fw-bold">Tambah Berita Baru</h5>
                <form method="POST" action="" enctype="multipart/form-data" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Judul Berita</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Gambar</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Konten</label>
                        <textarea name="konten" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary px-4 py-2">
                            Upload Berita
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Daftar Berita</h5>
                </div>
                
                <div class="table-responsive border rounded-3">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center text-secondary" width="5%">No</th>
                                <th class="text-secondary" width="15%">Gambar</th>
                                <th class="text-secondary">Judul</th>
                                <th class="text-secondary" width="15%">Tanggal</th>
                                <th class="text-center text-secondary" width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php $no = 1; while($row = $berita->fetch_assoc()): ?>
                            <tr>
                                <td class="text-center text-muted"><?= $no++; ?></td>
                                <td>
                                    <img src="assets/uploads/<?= $row['gambar']; ?>" class="rounded shadow-sm" width="80" height="55" style="object-fit: cover;" alt="gambar">
                                </td>
                                <td class="fw-semibold"><?= $row['judul']; ?></td>
                                <td class="text-muted">
                                    <i class="bi bi-calendar3 me-1"></i> <?= date('d-m-Y', strtotime($row['tanggal'])); ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm" role="group">
                                        <a href="index.php?page=admin&action=edit_berita&id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="index.php?page=admin&action=berita&delete=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus berita ini?')" title="Hapus">
                                            <i class="bi bi-trash3"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>