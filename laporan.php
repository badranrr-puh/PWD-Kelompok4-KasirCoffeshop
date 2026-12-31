<?php
//mengkoneksikan file dengan authenticate dan koneksi database
require_once "auth.php";
require_once "koneksi.php";

/* Menentukan tampilan halaman detail nota atau seluruh riwayat transaksi jika ada 
ambil nilainya dari parameter GET 'detail', jika tidak ada maka nilai 0 (default). */
$id_detail_transaksi = isset($_GET['detail']) ? (int) $_GET['detail'] : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi - Kasir Coffee Shop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">KopiKipo</div>
        <nav>
            <ul class="menu">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="kategori.php">Kategori</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="stok.php">Stok</a></li>
                <li><a href="transaksi.php">Transaksi</a></li>
                <li><a href="laporan.php" class="aktif">Laporan</a></li>
                <li><a href="logout.php" class="btn-keluar">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <?php if ($id_detail_transaksi > 0) {
            // mengambil data transaksi, kasir, dan pembayaran untuk informasi nota.
            $q_header = mysqli_query($koneksi, "
                SELECT t.id_transaksi, t.tanggal, t.total_bayar,
                       p.nama_petugas, pb.metode_bayar, pb.jumlah_uang, pb.kembalian
                FROM transaksi t
                JOIN petugas p ON t.id_petugas = p.id_petugas
                JOIN pembayaran pb ON t.id_transaksi = pb.id_transaksi
                WHERE t.id_transaksi = $id_detail_transaksi
            ");
            $header_nota = mysqli_fetch_assoc($q_header);

            // Mengambil rincian item menu yang dibeli pada transaksi.
            $q_items = mysqli_query($koneksi, "
                SELECT m.nama_menu, m.harga, d.jumlah, d.subtotal
                FROM detail_transaksi d
                JOIN menu m ON d.id_menu = m.id_menu
                WHERE d.id_transaksi = $id_detail_transaksi
            ");
        ?>
        <!--Tampilan Detail Nota Transaksi-->
            <article class="kartu">
                <div class="header-flex">
                    <h2>Detail Transaksi #<?php echo $id_detail_transaksi; ?></h2>
                    <a href="laporan.php" class="btn-sekunder">&larr; Kembali ke Riwayat</a>
                </div>

                <?php if ($header_nota) { ?>
                    <p><strong>Tanggal:</strong> <?php echo $header_nota['tanggal']; ?></p>
                    <p><strong>Kasir:</strong> <?php echo htmlspecialchars($header_nota['nama_petugas']); ?></p>
                    <p><strong>Metode Pembayaran:</strong> <?php echo htmlspecialchars($header_nota['metode_bayar']); ?></p>

                    <!--Tampilan daftar item, ringkasan total dan kembalian-->
                    <table style="margin-top: 15px;">
                        <thead>
                            <tr>
                                <th>Nama Menu</th>
                                <th>Harga Satuan</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = mysqli_fetch_assoc($q_items)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['nama_menu']); ?></td>
                                <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                                <td><?php echo $item['jumlah']; ?></td>
                                <td>Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" style="text-align:right;">Total Bayar:</th>
                                <th>Rp <?php echo number_format($header_nota['total_bayar'], 0, ',', '.'); ?></th>
                            </tr>
                            <tr>
                                <td colspan="3" style="text-align:right;">Uang Dibayar:</td>
                                <td>Rp <?php echo number_format($header_nota['jumlah_uang'], 0, ',', '.'); ?></td>
                            </tr>
                            <tr>
                                <td colspan="3" style="text-align:right;">Kembalian:</td>
                                <td>Rp <?php echo number_format($header_nota['kembalian'], 0, ',', '.'); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                <?php } else { ?>
                    <p>Data transaksi tidak ditemukan.</p>
                <?php } ?>
            </article>

        <?php } else {
            // memgambil seluruh riwayat transaksi terbaru untuk tabel utama.
            $q_riwayat = mysqli_query($koneksi, "
                SELECT t.id_transaksi, t.tanggal, t.total_bayar,
                       p.nama_petugas, pb.metode_bayar
                FROM transaksi t
                JOIN petugas p ON t.id_petugas = p.id_petugas
                JOIN pembayaran pb ON t.id_transaksi = pb.id_transaksi
                ORDER BY t.id_transaksi DESC
            ");
        ?>
            <!-- Tampilan daftar seluruh transaksi-->
            <article class="kartu">
                <h2>Riwayat Laporan Transaksi</h2>
                <table>
                    <thead>
                        <tr>
                            <th>No. Nota</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Metode</th>
                            <th>Total Belanja</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($r = mysqli_fetch_assoc($q_riwayat)) { ?>
                        <tr>
                            <td>#<?php echo $r['id_transaksi']; ?></td>
                            <td><?php echo $r['tanggal']; ?></td>
                            <td><?php echo htmlspecialchars($r['nama_petugas']); ?></td>
                            <td><?php echo htmlspecialchars($r['metode_bayar']); ?></td>
                            <td>Rp <?php echo number_format($r['total_bayar'], 0, ',', '.'); ?></td>
                            <td>
                                <a href="laporan.php?detail=<?php echo $r['id_transaksi']; ?>" class="btn-utama">Lihat Detail</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </article>
        <?php } ?>
    </main>

    <footer>
        <p>&copy; 2026 Sistem Kasir Coffee Shop</p>
    </footer>
</body>
</html>
