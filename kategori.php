<?php
require_once "auth.php";
require_once "koneksi.php";

$pesan = "";

// Tambah Kategori
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['tambah'])) {
    $nama_kategori = trim($_POST['nama_kategori'] ?? "");
    if (!empty($nama_kategori)) {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO kategori (nama_kategori) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $nama_kategori);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $pesan = "Kategori berhasil ditambahkan.";
    }
}

// Hapus Kategori
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM kategori WHERE id_kategori = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: kategori.php");
    exit;
}

$data_kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY id_kategori DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kategori - Kasir Coffee Shop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">KopiSenja POS</div>
        <nav>
            <ul class="menu">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="kategori.php" class="aktif">Kategori</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="stok.php">Stok</a></li>
                <li><a href="transaksi.php">Transaksi</a></li>
                <li><a href="laporan.php">Laporan</a></li>
                <li><a href="logout.php" class="btn-keluar">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h2>Kelola Kategori Menu</h2>
        <?php if ($pesan !== "") { echo "<div class='alert-sukses'>$pesan</div>"; } ?>

        <section class="grid-2">
            <!-- Form Tambah -->
            <article class="kartu">
                <h3>Tambah Kategori</h3>
                <form action="kategori.php" method="post" onsubmit="return validasiWajib('nama_kategori', 'Nama kategori wajib diisi!')">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input type="text" id="nama_kategori" name="nama_kategori" placeholder="Contoh: Kopi Susu">
                    <button type="submit" name="tambah" class="btn-utama">Simpan</button>
                </form>
            </article>

            <!-- Tabel Data -->
            <article class="kartu">
                <h3>Daftar Kategori</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($data_kategori)) { ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                            <td>
                                <a href="kategori.php?hapus=<?php echo $row['id_kategori']; ?>" 
                                   class="btn-hapus" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </article>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Sistem Kasir Coffee Shop</p>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>