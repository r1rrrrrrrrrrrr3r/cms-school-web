<?php require_once 'app/views/templates/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <a href="index.php?page=berita" class="btn btn-outline-secondary btn-sm mb-4">
                Kembali ke Daftar Berita
            </a>

            <h2 class="fw-bold mb-3"><?= htmlspecialchars($detail_berita['judul']); ?></h2>
            <p class="text-muted mb-4">
                Dipublikasikan pada: <?= date('d F Y', strtotime($detail_berita['tanggal'])); ?>
            </p>

            <?php if(!empty($detail_berita['gambar'])): ?>
                <img src="assets/uploads/<?= $detail_berita['gambar']; ?>" class="img-fluid rounded shadow-sm mb-4 w-100" style="max-height: 450px; object-fit: cover;" alt="Gambar Berita">
            <?php endif; ?>

            <div class="berita-content" style="text-align: justify; line-height: 1.8;">
                <?= nl2br(htmlspecialchars($detail_berita['konten'])); ?>
            </div>

        </div>
    </div>
</div>

<?php require_once 'app/views/templates/footer.php'; ?>