<?php require_once 'app/views/templates/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">Galeri Kegiatan</h2>
        <p class="text-muted">Dokumentasi momen-momen terbaik di lingkungan sekolah</p>
    </div>
    
    <div class="row g-4">
        <?php while($row = $galeri->fetch_assoc()): ?>
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                <div style="overflow: hidden;">
                    <img src="assets/uploads/<?= $row['gambar']; ?>" class="card-img-top w-100" alt="<?= $row['judul']; ?>" 
                         style="height: 250px; object-fit: cover; transition: transform 0.4s ease;" 
                         onmouseover="this.style.transform='scale(1.1)'" 
                         onmouseout="this.style.transform='scale(1)'">
                </div>
                <div class="card-body text-center p-3 bg-white">
                    <h6 class="mb-0 fw-bold text-dark"><?= $row['judul']; ?></h6>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php require_once 'app/views/templates/footer.php'; ?>