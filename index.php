<?php
session_start();
include_once 'koneksi.php';

// Pastikan semua model di-include di sini
if (file_exists('models/Level.php')) include_once 'models/Level.php';
if (file_exists('models/Studies.php')) include_once 'models/Studies.php';
if (file_exists('models/Jenis.php')) include_once 'models/Jenis.php';
if (file_exists('models/Produk.php')) include_once 'models/Produk.php';

// 2. LOGIKA HALAMAN DEFAULT
// Jika $_GET['hal'] kosong, arahkan ke 'main'. Pastikan ada file main.php.
$hal = $_GET['hal'] ?? 'main';

// 3. DAFTAR HALAMAN PROTEKSI
$private_pages = [
    'jenis_list', 'produk_list', 'jenis_form', 
    'produk_form', 'produk_detail', 'jenis_detail'
];

// PROTEKSI LOGIN
if (in_array($hal, $private_pages) && !isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Praktik Web - Muhamad Rayhan</title>

    <!-- 4. PERBAIKAN PATH CSS (Penyebab tampilan acak-acakan di image_62afbd.jpg) -->
    <!-- Pastikan file bootstrap.min.css ada di folder yang sama dengan index.php -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.8/dist/lux/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 12px; border: none; shadow: 0 4px 6px rgba(0,0,0,0.1); }
        /* Perbaikan untuk gambar header yang terlalu besar di image_62afbd.jpg */
        img { max-width: 100%; height: auto; display: block; }
        .sidebar-sticky { position: sticky; top: 20px; }
    </style>
</head>
<body>

    <div class="container mt-3">
        <!-- HEADER -->
        <header class="row mb-3">
            <div class="col-12">
                <?php include_once "header.php" ?>
            </div>
        </header>

        <!-- MENU NAVIGATION -->
        <nav class="row mb-4">
            <div class="col-12">
                <?php include_once "menu.php" ?>
            </div>
        </nav>

        <div class="row">
            <!-- SIDEBAR -->
            <aside class="col-md-3">
                <div class="sidebar-sticky">
                    <?php include_once "sidebar.php" ?>
                </div>
            </aside>

            <!-- MAIN CONTENT AREA -->
            <main class="col-md-9">
                <div class="card p-4 bg-white">
                    <?php
                    // Pastikan file halaman tujuan benar-benar ada
                    if (file_exists($hal . '.php')) {
                        include_once $hal . '.php';
                    } else {
                        // Perbaikan untuk pesan "Halaman tidak ditemukan" di image_62afbd.jpg
                        echo "<div class='alert alert-warning'>
                                <h5><i class='bi bi-exclamation-triangle'></i> Oops!</h5>
                                Halaman <b>{$hal}.php</b> belum dibuat atau tidak ditemukan.
                              </div>";
                    }
                    ?>
                </div>
            </main>
        </div>

        <!-- FOOTER -->
        <footer class="row mt-5">
            <div class="col-12">
                <?php include_once "footer.php" ?>
            </div>
        </footer>
    </div>

    <!-- JS Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>