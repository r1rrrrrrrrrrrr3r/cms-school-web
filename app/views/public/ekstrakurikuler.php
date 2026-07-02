<?php require_once 'app/views/templates/header.php'; ?>

<div class="container mt-5 mb-5">
    <h2 class="fw-bold mb-4 text-center">Ekstrakurikuler SMK Strada Jakarta</h2>
    <p class="text-center mb-5">Kami menyediakan berbagai kegiatan ekstrakurikuler untuk mengembangkan minat dan bakat siswa di luar jam pelajaran akademik.</p>
    
    <div class="row justify-content-center">
        <?php if ($ekskul && $ekskul->num_rows > 0): ?>
            <?php while($row = $ekskul->fetch_assoc()): ?>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm text-center h-100 py-4">
                    <div class="card-body">
                        <h4 class="fw-bold text-blue"><?= htmlspecialchars($row['nama']); ?></h4>
                        <p class="text-muted"><?= nl2br(htmlspecialchars($row['deskripsi'])); ?></p>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada data ekstrakurikuler. Silakan tambahkan dari panel Admin.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'app/views/templates/footer.php'; ?>