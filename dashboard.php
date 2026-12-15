<?php
require_once "auth.php";
require_once "koneksi.php";

// Mengambil ringkasan data dari database
$jml_menu      = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM menu"))['total'];
$jml_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM transaksi"))['total'];
$pendapatan    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_bayar) AS total FROM transaksi"))['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Kasir Coffee Shop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">KopiSenja POS</div>
        <nav>
            <ul class="menu">
                <li><a href="index.php" class="aktif">Dashboard</a></li>
                <li><a href="kategori.php">Kategori</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="stok.php">Stok</a></li>
                <li><a href="transaksi.php">Transaksi</a></li>
                <li><a href="laporan.php">Laporan</a></li>
                <li><a href="logout.php" class="btn-keluar">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <section class="hero">
            <h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama_petugas']); ?>!</h1>
            <p>Sistem Kasir & Manajemen Inventaris Coffee Shop</p>
        </section>

        <!-- Grid 3 Kolom untuk Statistik (Modul 4) -->
        <section class="grid-3">
            <article class="kartu">
                <h3>Total Menu</h3>
                <p class="angka-besar"><?php echo $jml_menu; ?> Item</p>
            </article>
            <article class="kartu">
                <h3>Total Transaksi</h3>
                <p class="angka-besar"><?php echo $jml_transaksi; ?> Nota</p>
            </article>
            <article class="kartu">
                <h3>Total Pendapatan</h3>
                <p class="angka-besar">Rp <?php echo number_format($pendapatan, 0, ',', '.'); ?></p>
            </article>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Sistem Kasir Coffee Shop - Pemrograman Web</p>
    </footer>
</body>
</html>