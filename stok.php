<?php
require_once "auth.php";
require_once "koneksi.php";

$pesan = "";

// Update Tambah Stok
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_menu      = (int) ($_POST['id_menu'] ?? 0);
    $tambah_stok  = (int) ($_POST['tambah_stok'] ?? 0);

    if ($id_menu > 0 && $tambah_stok > 0) {
        $stmt = mysqli_prepare($koneksi, "UPDATE menu SET stok = stok + ? WHERE id_menu = ?");
        mysqli_stmt_bind_param($stmt, "ii", $tambah_stok, $id_menu);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $pesan = "Stok berhasil diperbarui.";
    }
}

$menu_list = mysqli_query($koneksi, "SELECT * FROM menu ORDER BY nama_menu ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Stok - Kasir Coffee Shop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">KopiSenja POS</div>
        <nav>
            <ul class="menu">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="kategori.php">Kategori</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="stok.php" class="aktif">Stok</a></li>
                <li><a href="transaksi.php">Transaksi</a></li>
                <li><a href="laporan.php">Laporan</a></li>
                <li><a href="logout.php" class="btn-keluar">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h2>Manajemen Stok Menu</h2>
        <?php if ($pesan !== "") { echo "<div class='alert-sukses'>$pesan</div>"; } ?>

        <section class="grid-2">
            <article class="kartu">
                <h3>Restock Menu</h3>
                <form action="stok.php" method="post" onsubmit="return validasiStok()">
                    <label for="id_menu">Pilih Menu</label>
                    <select id="id_menu" name="id_menu">
                        <option value="">-- Pilih Menu --</option>
                        <?php 
                        mysqli_data_seek($menu_list, 0);
                        while ($m = mysqli_fetch_assoc($menu_list)) { ?>
                            <option value="<?php echo $m['id_menu']; ?>">
                                <?php echo htmlspecialchars($m['nama_menu']) . " (Sisa: " . $m['stok'] . ")"; ?>
                            </option>
                        <?php } ?>
                    </select>

                    <label for="tambah_stok">Jumlah Tambah Stok</label>
                    <input type="number" id="tambah_stok" name="tambah_stok" placeholder="Minimal 1">

                    <button type="submit" class="btn-utama">Tambah Stok</button>
                </form>
            </article>

            <article class="kartu">
                <h3>Status Stok Saat Ini</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Nama Menu</th>
                            <th>Sisa Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        mysqli_data_seek($menu_list, 0);
                        while ($m = mysqli_fetch_assoc($menu_list)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($m['nama_menu']); ?></td>
                            <td><?php echo $m['stok']; ?></td>
                            <td>
                                <?php echo ($m['stok'] <= 5) ? "<span class='teks-merah'>Menipis</span>" : "Aman"; ?>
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