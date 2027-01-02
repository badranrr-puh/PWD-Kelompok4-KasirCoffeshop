<?php
require_once "auth.php";
require_once "koneksi.php";

$pesan = "";

// Tambah Menu Baru
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['tambah'])) {
    $id_kategori = (int) ($_POST['id_kategori'] ?? 0);
    $nama_menu   = trim($_POST['nama_menu'] ?? "");
    $harga       = (int) ($_POST['harga'] ?? 0);
    $stok        = (int) ($_POST['stok'] ?? 0);

    if (!empty($nama_menu) && $id_kategori > 0 && $harga > 0) {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO menu (id_kategori, nama_menu, harga, stok) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isii", $id_kategori, $nama_menu, $harga, $stok);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $pesan = "Menu baru berhasil ditambahkan.";
    }
}

// Hapus Menu
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM menu WHERE id_menu = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: menu.php");
    exit;
}

// ===================================================
// PANGGIL GAMBAR SATU PER SATU DI SINI
// Format: 'Nama Menu di Database' => 'nama_file.jpg'
// ===================================================
$daftar_gambar = [
    'Espresso'   => 'espresso.jpeg',
    'Cafe Latte' => 'cafe-latte.jpeg',
    'Latte'      => 'latte.jpg',
    'Jasmin Tea'  => 'jasmin-tea.jpeg',
    'Jus Jeruk'  => 'Jus-Jeruk.jpeg',
    'Croissant'  => 'croissant-butter.jpeg',
    'Donat'      => 'donuts.jpeg',
];

$kategori_list = mysqli_query($koneksi, "SELECT * FROM kategori");
$menu_list     = mysqli_query($koneksi, "SELECT menu.*, kategori.nama_kategori FROM menu JOIN kategori ON menu.id_kategori = kategori.id_kategori ORDER BY menu.id_menu DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - Kasir Coffee Shop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">Kasir Coffee Shop</div>
        <nav>
            <ul class="menu">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="kategori.php">Kategori</a></li>
                <li><a href="menu.php" class="aktif">Menu</a></li>
                <li><a href="stok.php">Stok</a></li>
                <li><a href="transaksi.php">Transaksi</a></li>
                <li><a href="laporan.php">Laporan</a></li>
                <li><a href="logout.php" class="btn-keluar">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h2>Kelola Daftar Menu</h2>
        <?php if ($pesan !== "") { echo "<div class='alert-sukses'>$pesan</div>"; } ?>

        <section class="grid-2">
            <article class="kartu">
                <h3>Tambah Menu Baru</h3>
                <form action="menu.php" method="post" onsubmit="return validasiMenu()">
                    <label for="id_kategori">Kategori</label>
                    <select id="id_kategori" name="id_kategori">
                        <option value="">-- Pilih Kategori --</option>
                        <?php while ($kat = mysqli_fetch_assoc($kategori_list)) { ?>
                            <option value="<?php echo $kat['id_kategori']; ?>">
                                <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                            </option>
                        <?php } ?>
                    </select>

                    <label for="nama_menu">Nama Menu</label>
                    <input type="text" id="nama_menu" name="nama_menu" placeholder="Contoh: Americano">

                    <label for="harga">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" placeholder="Contoh: 18000">

                    <label for="stok">Stok Awal</label>
                    <input type="number" id="stok" name="stok" value="10">

                    <button type="submit" name="tambah" class="btn-utama">Simpan Menu</button>
                </form>
            </article>

            <article class="kartu">
                <h3>Daftar Menu Tersedia</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($m = mysqli_fetch_assoc($menu_list)) {
                            $nama        = $m['nama_menu'];
                            $file_gambar = $daftar_gambar[$nama] ?? '';
                            $path_gambar = "img/" . $file_gambar;
                        ?>
                        <tr>
                            <td>
                                <?php if ($file_gambar !== '' && file_exists($path_gambar)) { ?>
                                    <img src="<?php echo htmlspecialchars($path_gambar); ?>" alt="<?php echo htmlspecialchars($nama); ?>" class="gambar-menu">
                                <?php } else { ?>
                                    <span class="info-kecil">No Image</span>
                                <?php } ?>
                            </td>
                            <td><?php echo htmlspecialchars($nama); ?></td>
                            <td><?php echo htmlspecialchars($m['nama_kategori']); ?></td>
                            <td>Rp <?php echo number_format($m['harga'], 0, ',', '.'); ?></td>
                            <td><?php echo $m['stok']; ?></td>
                            <td>
                                <a href="menu.php?hapus=<?php echo $m['id_menu']; ?>" 
                                   class="btn-hapus" onclick="return confirm('Hapus menu ini?')">Hapus</a>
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