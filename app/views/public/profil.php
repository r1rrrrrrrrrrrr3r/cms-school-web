<?php require_once 'app/views/templates/header.php'; ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container mt-5 mb-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    <h2 class="fw-bold text-dark mb-4 pb-2 border-bottom">Profil SMK Strada Jakarta</h2>
                    
                    <div class="description-section mb-5">
                        <p class="text-muted lh-lg" style="text-align: justify;">
                            <?= nl2br(htmlspecialchars($statistik['deskripsi'] ?? 'Deskripsi belum tersedia.')); ?>
                        </p>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <h4 class="fw-bold mb-0">Visi</h4>
                                </div>
                                <p class="text-muted small mb-0">
                                    <?= nl2br(htmlspecialchars($statistik['visi'] ?? 'Visi belum tersedia.')); ?>
                                </p>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <h4 class="fw-bold mb-0">Misi</h4>
                                </div>
                                <p class="text-muted small mb-0">
                                    <?= nl2br(htmlspecialchars($statistik['misi'] ?? 'Misi belum tersedia.')); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm bg-primary text-white rounded-4 h-100">
                <div class="card-body text-center py-5 d-flex flex-column justify-content-center">
                    <h4 class="fw-bold mb-4">Data Sekolah</h4>
                    <hr class="w-25 mx-auto mb-4 border-white opacity-50">
                    
                    <div class="mb-4">
                        <h2 class="display-4 fw-bold mb-0"><?= $statistik['jumlah_guru'] ?? 0; ?></h2>
                        <p class="text-white-50 text-uppercase small fw-bold">Guru Profesional</p>
                    </div>
                    
                    <div>
                        <h2 class="display-4 fw-bold mb-0"><?= $statistik['jumlah_siswa'] ?? 0; ?></h2>
                        <p class="text-white-50 text-uppercase small fw-bold">Siswa Terdaftar</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'app/views/templates/footer.php'; ?>