<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Strada Jakarta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="bg-blue text-white py-2" style="font-size: 0.85rem;">
    <div class="container d-flex justify-content-between">
        <div>
            <span class="me-3"><i class="fas fa-phone"></i> (021) 1234567</span>
            <span><i class="fas fa-envelope"></i> smkstradajakarta@gmail.com</span>
        </div>
        <div class="d-none d-md-block">
            <span><i class="fas fa-clock"></i> Senin–Jumat: 07.00–15.30 WIB</span>
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-blue" href="index.php">SMK STRADA JAKARTA</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $page=='home'?'active fw-bold text-blue':''; ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $page=='profil'?'active fw-bold text-blue':''; ?>" href="index.php?page=profil">Profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($page == 'berita' || $page == 'detail_berita') ? 'active fw-bold text-blue' : ''; ?>" href="index.php?page=berita">Berita</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $page=='galeri'?'active fw-bold text-blue':''; ?>" href="index.php?page=galeri">Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $page=='ekstrakurikuler'?'active fw-bold text-blue':''; ?>" href="index.php?page=ekstrakurikuler">Ekstrakurikuler</a>
                </li>
            </ul>
        </div>
    </div>
</nav>