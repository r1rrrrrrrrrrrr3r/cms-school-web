<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Galeri - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-lg-5">
                        
                        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                            <h4 class="mb-0 fw-bold">Edit Foto Galeri</h4>
                            <a href="index.php?page=admin&action=galeri" class="btn btn-outline-secondary btn-sm">Kembali</a>
                        </div>

                        <form method="POST" action="" enctype="multipart/form-data">
                            
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Judul Foto</label>
                                    <input type="text" name="judul" class="form-control" value="<?= $data_galeri['judul']; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Ganti Gambar <small class="text-muted fw-normal">(Opsional)</small></label>
                                    <input type="file" name="gambar" class="form-control" accept="image/*">
                                </div>
                            </div>

                            <div class="row g-4 mb-4">
                                <div class="col-12 text-center">
                                    <p class="form-label fw-bold mb-3">Foto saat ini:</p>
                                    <div class="d-inline-block border rounded shadow-sm p-3 bg-light" style="width: 600px; max-width: 100%;">
                                        <img src="assets/uploads/<?= $data_galeri['gambar']; ?>" class="rounded" style="max-width: 100%; height: auto; object-fit: cover;" alt="foto saat ini">
                                    </div>
                                </div>
                            </div>

                            <div class="row g-4">
                                <div class="col-12 text-center mt-2">
                                    <button type="submit" class="btn btn-primary px-4 py-2">Simpan Perubahan</button>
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