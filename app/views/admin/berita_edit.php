<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Berita - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-lg-5">
                        
                        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                            <h4 class="mb-0 fw-bold">Edit Berita</h4>
                            <a href="index.php?page=admin&action=berita" class="btn btn-outline-secondary btn-sm">Kembali</a>
                        </div>

                        <form method="POST" action="" enctype="multipart/form-data" class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Judul Berita</label>
                                <input type="text" name="judul" class="form-control" value="<?= $data_berita['judul']; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Gambar <small class="text-muted fw-normal">(Opsional)</small></label>
                                <input type="file" name="gambar" class="form-control" accept="image/*">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Konten</label>
                                <textarea name="konten" class="form-control" rows="8" required><?= $data_berita['konten']; ?></textarea>
                            </div>
                            <div class="col-12 mt-2">
                                <button type="submit" class="btn btn-primary px-4 py-2">Simpan Perubahan</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>