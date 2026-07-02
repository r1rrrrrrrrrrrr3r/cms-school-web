<?php require_once 'app/views/templates/header.php'; ?>

<style>
    /* Menetapkan tinggi tetap agar tidak melompat saat ganti slide */
    #heroSlideSplit {
        height: 500px;
        overflow: hidden;
    }

    /* Memperbaiki efek fade agar tidak terjadi tumpukan teks (Ghosting) */
    .carousel-fade .carousel-item {
        opacity: 0;
        transition-duration: 0.6s;
        transition-property: opacity;
        background-color: #0d6efd; /* Warna dasar biru agar transisi mulus */
    }

    .carousel-fade .carousel-item.active {
        opacity: 1;
    }

    /* Memastikan gambar selalu memenuhi area tanpa gepeng */
    .carousel-split-img {
        width: 100%;
        height: 500px;
        object-fit: cover;
    }

    /* Memberikan warna solid pada kolom teks agar menutup slide di bawahnya */
    .carousel-split-text {
        background-color: #0d6efd; 
        height: 500px;
    }
</style>

<section id="heroSlideSplit" class="carousel slide carousel-fade shadow-sm mb-5" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-inner h-100">
        <?php $i = 0; while($row = $berita->fetch_assoc()): if($i >= 3) break; ?>
        <div class="carousel-item h-100 <?= $i == 0 ? 'active' : ''; ?>">
            <div class="container-fluid p-0 h-100">
                <div class="row g-0 h-100 align-items-center">
                    
                    <div class="col-md-7 h-100">
                        <img src="assets/uploads/<?= $row['gambar']; ?>" class="carousel-split-img" alt="Slide">
                    </div>

                    <div class="col-md-5 h-100 carousel-split-text p-4 p-lg-5 text-white d-flex flex-column justify-content-center">
                        <div class="mb-2">
                            <span class="badge bg-white text-primary rounded-pill px-3">Berita Terbaru</span>
                        </div>
                        <small class="opacity-75 mb-2"><i class="bi bi-calendar3"></i> <?= date('d M Y', strtotime($row['tanggal'])); ?></small>
                        
                        <h2 class="display-6 fw-bold mb-3"><?= htmlspecialchars($row['judul']); ?></h2>
                        
                        <div class="opacity-75 mb-4 d-none d-lg-block">
                            <p><?= substr(strip_tags($row['konten']), 0, 150); ?>...</p>
                        </div>

                        <a href="index.php?page=detail_berita&id=<?= $row['id']; ?>" class="btn btn-light px-4 py-2 rounded-pill fw-bold text-primary shadow-sm align-self-start">
                            Baca Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php $i++; endwhile; $berita->data_seek(0); ?>
    </div>
    
</section>

<div class="container">
    
    <div class="row g-5 align-items-center mb-5 pb-5 border-bottom">
        <div class="col-lg-6">
            <h6 class="text-primary fw-bold text-uppercase mb-2">Profil Sekolah</h6>
            <h2 class="fw-bold mb-4">Membangun Kompetensi di SMK Strada Jakarta</h2>
            <p class="text-muted lh-lg mb-4" style="text-align: justify;">
                <?= substr(strip_tags($statistik['deskripsi']), 0, 350); ?>...
            </p>
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="card border-0 bg-light p-3 rounded-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-person-workspace fs-2 text-primary me-3"></i>
                            <div>
                                <h4 class="fw-bold mb-0"><?= $statistik['jumlah_guru']; ?></h4>
                                <small class="text-muted">Tenaga Pendidik</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="card border-0 bg-light p-3 rounded-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-people fs-2 text-primary me-3"></i>
                            <div>
                                <h4 class="fw-bold mb-0"><?= $statistik['jumlah_siswa']; ?></h4>
                                <small class="text-muted">Siswa Aktif</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <a href="index.php?page=profil" class="btn btn-primary mt-4 px-4 py-2 rounded-pill">Selengkapnya tentang Kami</a>
        </div>
        <div class="col-lg-6">
            <div class="position-relative">
                <img src="assets/uploads/berita1.jpg" class="img-fluid rounded-4 shadow" alt="Sekolah">
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Kegiatan & Berita</h3>
        <a href="index.php?page=berita" class="text-decoration-none fw-bold">Lihat Semua <i class="bi bi-arrow-right"></i></a>
    </div>

    <div class="row g-4 mb-5 pb-5 border-bottom">
        <?php $count = 0; while($row = $berita->fetch_assoc()): if($count >= 3) break; ?>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                <img src="assets/uploads/<?= $row['gambar']; ?>" class="card-img-top" alt="berita" style="height: 200px; object-fit: cover;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="text-muted small mb-2"><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($row['tanggal'])); ?></div>
                    <h5 class="card-title fw-bold text-dark mb-3"><?= htmlspecialchars($row['judul']); ?></h5>
                    <p class="card-text text-muted small mb-4">
                        <?= substr(strip_tags($row['konten']), 0, 90); ?>...
                    </p>
                    <a href="index.php?page=detail_berita&id=<?= $row['id']; ?>" class="btn btn-outline-primary btn-sm rounded-pill mt-auto">Baca Detail</a>
                </div>
            </div>
        </div>
        <?php $count++; endwhile; ?>
    </div>

    <div class="text-center mb-5">
        <h6 class="text-primary fw-bold text-uppercase mb-2">Galeri Foto</h6>
        <h3 class="fw-bold mb-4">Dokumentasi Sekolah</h3>
        <div class="row g-3">
            <?php $gCount = 0; while($gRow = $galeri->fetch_assoc()): if($gCount >= 4) break; ?>
            <div class="col-6 col-md-3">
                <div class="rounded-4 overflow-hidden shadow-sm" style="height: 180px;">
                    <img src="assets/uploads/<?= $gRow['gambar']; ?>" class="w-100 h-100" style="object-fit: cover;" alt="Galeri">
                </div>
            </div>
            <?php $gCount++; endwhile; ?>
        </div>
        <a href="index.php?page=galeri" class="btn btn-link text-decoration-none fw-bold mt-3">Kunjungi Galeri Lengkap <i class="bi bi-chevron-right"></i></a>
    </div>

</div>

<?php require_once 'app/views/templates/footer.php'; ?>