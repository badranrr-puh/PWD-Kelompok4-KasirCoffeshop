<?php
include "authentication.php";
include "koneksi.php";

// Hitung ringkasan data
$q_kategori = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kategori");
$jml_kategori = mysqli_fetch_assoc($q_kategori)['total'];

$q_menu = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM menu");
$jml_menu = mysqli_fetch_assoc($q_menu)['total'];

$q_trx = mysqli_query($koneksi, "SELECT COUNT(*) AS total_trx, SUM(total) AS omzet FROM transaksi WHERE DATE(tanggal) = CURDATE()");
$data_trx = mysqli_fetch_assoc($q_trx);
$trx_hari_ini = $data_trx['total_trx'] ?? 0;
$omzet_hari_ini = $data_trx['omzet'] ?? 0;

// Ambil 5 transaksi terbaru (JOIN petugas & pembayaran)
$riwayat = mysqli_query($koneksi, "
    SELECT t.id, t.tanggal, t.total, p.nama, pb.metode
    FROM transaksi t
    JOIN petugas p ON t.petugas_id = p.id
    JOIN pembayaran pb ON t.id = pb.transaksi_id
    ORDER BY t.tanggal DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - CoffeeShop</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

    <h2>Dashboard CoffeeShop</h2>
    <p>Selamat datang, <b><?= $_SESSION['nama']; ?></b>!</p>

    <!-- Menu Navigasi -->
    <nav>
        <a href="dashboard.php">Dashboard</a> |
        <a href="kategori.php">Kategori</a> |
        <a href="menu.php">Menu</a> |
        <a href="stok.php">Stok</a> |
        <a href="transaksi.php">Transaksi</a> |
        <a href="riwayat_transaksi.php">Riwayat</a> |
        <a href="laporan.php">Laporan</a> |
        <a href="logout.php">Logout</a>
    </nav>
    <hr>

    <!-- Ringkasan Data -->
    <h3>Ringkasan Hari Ini</h3>
    <ul>
        <li>Total Kategori: <b><?= $jml_kategori; ?></b></li>
        <li>Total Menu: <b><?= $jml_menu; ?></b></li>
        <li>Transaksi Hari Ini: <b><?= $trx_hari_ini; ?></b></li>
        <li>Pendapatan Hari Ini: <b>Rp <?= number_format($omzet_hari_ini, 0, ',', '.'); ?></b></li>
    </ul>

    <!-- Tabel Transaksi Terbaru -->
    <h3>Transaksi Terbaru</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Kasir</th>
            <th>Metode</th>
            <th>Total</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($riwayat)): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['tanggal']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['metode']; ?></td>
            <td>Rp <?= number_format($row['total'], 0, ',', '.'); ?></td>
            <td><a href="detail_transaksi.php?id=<?= $row['id']; ?>">Detail</a></td>
        </tr>
        <?php endwhile; ?>
    </table>

</body>
</html>