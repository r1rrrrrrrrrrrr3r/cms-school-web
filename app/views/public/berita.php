<?php require_once 'app/views/templates/header.php'; ?>

<div class="container mt-5 mb-5">
    <h2 class="fw-bold mb-4">Berita & Pengumuman Sekolah</h2>
    <div class="row g-4">
        <?php while($row = $berita->fetch_assoc()): ?>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 d-flex flex-column">
                <img src="assets/uploads/<?= $row['gambar']; ?>" class="card-img-top" alt="berita" style="height: 200px; object-fit: cover;">
                
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold"><?= $row['judul']; ?></h5>
                    <p class="text-muted small mb-3">
                        <i class="bi bi-calendar3 me-1"></i> <?= date('d-m-Y', strtotime($row['tanggal'])); ?>
                    </p>
                    <p class="card-text text-muted mb-4"><?= substr($row['konten'], 0, 100); ?>...</p>
                    
                    <a href="index.php?page=detail_berita&id=<?= $row['id']; ?>" class="btn btn-outline-primary w-100 mt-auto">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php require_once 'app/views/templates/footer.php'; ?>