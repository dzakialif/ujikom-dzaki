<?php
/**
 * File: index.php
 * Fungsi: Sebagai halaman utama (wrapper) yang memuat layout Navbar
 *         dan mengatur halaman mana yang dimuat (Routing sederhana).
 */

// Mematikan/Clear Cache PHP (OPcache) agar perubahan kode langsung terlihat
if (function_exists('opcache_reset')) {
    opcache_reset();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pendaftaran Beasiswa</title>
    <!-- Menggunakan Bootstrap 5 dari CDN untuk UI sederhana dan rapi -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .nav-link.active { font-weight: bold; border-bottom: 2px solid #0d6efd; color: #0d6efd !important; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="index.php">🎓 Portal Beasiswa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <?php 
                    // Menangkap parameter halaman, default ke 'pilihan'
                    $page = isset($_GET['page']) ? $_GET['page'] : 'pilihan'; 
                ?>
                <ul class="navbar-nav ms-auto gap-2">
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'pilihan') ? 'active' : '' ?>" href="index.php?page=pilihan">Pilihan Beasiswa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'daftar') ? 'active' : '' ?>" href="index.php?page=daftar">Daftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'hasil') ? 'active' : '' ?>" href="index.php?page=hasil">Hasil</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="container py-5">
        <?php
        // Routing sederhana menggunakan fungsi include()
        if ($page == 'pilihan') {
            include 'pilihan.php';
        } elseif ($page == 'daftar') {
            include 'daftar.php';
        } elseif ($page == 'hasil') {
            include 'hasil.php';
        } else {
            echo "<div class='alert alert-danger'>Halaman tidak ditemukan.</div>";
        }
        ?>
    </main>

    <!-- Bootstrap Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
