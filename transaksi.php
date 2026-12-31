<?php
//menghubungkan autentikasi dan koneksi ke database
require_once 'auth.php';
require_once 'koneksi.php';

$pesan_error = "";

//Proses simpan transaksi ke Database
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_petugas = $_SESSION['id_petugas'];
    $menu_ids = $_POST['menu_id'];
    $jumlahs = $_POST['jumlah'];
    $metode_bayar = trim($_POST['metode_bayar'] ?? "Tunai");
    $jumlah_uang =(int) ($_POST['jumlah_uang'] ?? 0);

    //Hitung ulang total bayar
    $total_bayar = 0;
    $item_valid = [];

    //Melakukan pengecekan menu yang di pesan agar harga dan stok sesuai dengan info pada server
    for ($i = 0; $i < count($menu_ids); $i++) {
        $id_men = (int) $menu_ids[$i];
        $jumlah = (int) $jumlahs[$i];

        if ($id_men > 0 && $jumlah > 0) {
            //Mengambil harga dan stok asli dari database
            $q = mysqli_query($koneksi, "SELECT * FROM menu WHERE id_menu = $id_men");
            if ($row =mysqli_fetch_assoc($q)) {
                //Melakukan reject atau penolakan jika memesan melibihi jumlah stok yang tersedia
                if ($jumlah > $row['stok']) {
                    $pesan_error = 
                    "Jumlah yang dibeli melebihi stok untuk menu: " . htmlspecialchars($row['nama_menu']);
                    break;
                }
                //Menghitung total item dan mengakumulasikan ke total belanja
                $subtotal = $row['harga'] * $jumlah;
                $total_bayar += $subtotal;
                $item_valid[] = [
                    'id_menu' => $id_men,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal
                ];
            }
        }
    }
    
    //Mevalidasi minimal 1 item yang di pesan dan uang mencukupi
    if ($pesan_error === "" && count($item_valid)  === 0) {
        $pesan_error = "Tidak ada item yang valid untuk transaksi."; //pilih 1 metde 
    } elseif ($pesan_error === "" && $jumlah_uang < $total_bayar) {
        $pesan_error = "Mohon maaf, uang pembayaran kurang untuk membuat produk ini.";
    }
    
    //Jika semua valid, simpan ke tabel transaksi, detail_transaksi, dan pembayaran
    if ($pesan_error === "") {
        $kembalian = $jumlah_uang - $total_bayar;

        //Menyimpan data nota ke tabel transaksi dan mengambil id nota yang baru dibuat
        $stmt1 = mysqli_prepare($koneksi, "INSERT INTO transaksi (id_petugas, tanggal, total_bayar) VALUES (?, NOW(), ?)");
        mysqli_stmt_bind_param($stmt1, "ii", $id_petugas, $total_bayar);
        mysqli_stmt_execute($stmt1);
        $id_transaksi_new = mysqli_insert_id($koneksi);
        mysqli_stmt_close($stmt1);

        //insert menu ke tabel detail_transaksi & mengurangi stok di tabel menu
        $stmt2 = mysqli_prepare($koneksi, "INSERT INTO detail_transaksi (id_transaksi, id_menu, jumlah, subtotal) VALUES (?, ?, ?, ?)");
        $stmt_stok = mysqli_prepare($koneksi, "UPDATE menu SET stok = stok - ? WHERE id_menu = ?");

        foreach ($item_valid as $item) {
            mysqli_stmt_bind_param($stmt2, "iiii", $id_transaksi_new, $item['id_menu'], $item['jumlah'], $item['subtotal']);
            mysqli_stmt_execute($stmt2);

            mysqli_stmt_bind_param($stmt_stok, "ii", $item['jumlah'], $item['id_menu']);
            mysqli_stmt_execute($stmt_stok);
        }
        mysqli_stmt_close($stmt2);
        mysqli_stmt_close($stmt_stok);

        //insert informasi metode pembayaran, uang di bayar, dan kembalian ke tabel pembayaran
        $stmt3 = mysqli_prepare($koneksi, "INSERT INTO pembayaran (id_transaksi, metode_bayar, jumlah_uang, kembalian) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt3, "issi", $id_transaksi_new, $metode_bayar, $jumlah_uang, $kembalian);
        mysqli_stmt_execute($stmt3);
        mysqli_stmt_close($stmt3);

        /*Mengarahkan langsung ke halaman detail transaksi pada nota
        dan data bersumber dari file laporan.php?detail*/
        header("Location: laporan.php?detail=" . $id_transaksi_new);
        exit();
    }
}

//Untuk menampilkan menu yang stoknya masih tersedia di pilihan kasir
$menu_query = mysqli_query($koneksi, "SELECT * FROM menu WHERE stok > 0 ORDER BY nama_menu ASC");
$daftar_menu = [];
while ($m = mysqli_fetch_assoc($menu_query)) {
    $daftar_menu[] = $m;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Kasir - Coffee Shop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!--Navigasi Utama-->
    <header class="navbar">
        <div class ="logo">KopiKipo</div>
        <nav>
            <ul class="menu">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="kategori.php">Kategori</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="stok.php">Stok</a></li>
                <li><a href="transaksi.php" class="aktif">Transaksi</a></li>
                <li><a href="laporan.php">Laporan</a></li>
                <li><a href="logout.php" class="btn-keluar">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h2>Input Transaksi Baru</h2>
        <!-- Menampilkan pesan kesalahan jika stok kurang atau pembayaran tidak valid-->
         <?php if ($pesan_error !== "") { echo "<div class='alert-gagal'>" . 
        htmlspecialchars($pesan_error) . "</div>"; } ?>
        <form action="transaksi.php" method="POST" onsubmit="return validasiTransaksi();">
            <article class="kartu">
                <h3>Daftar Pesanan</h3>
                <table id="tabel-pesanan">
                    <thead>
                        <tr>
                            <th>Nama Menu</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="body-pesanan">
                        <tr class="baris-item">
                            <td>
                                <!-- Atribut data-harga yang menyimpan harga menu agar bisa di baca oleh javascript-->
                                <select name="id_menu[]" class="pilih-menu" onchange="hitungOtomatis()">
                                    <option value="" data-harga="0"> Pilih Menu </option>
                                    <?php foreach($daftar_menu as $m) { ?>
                                    <option value="<?php echo $m['id_menu']; ?>" data-harga="<?php echo $m['harga']; ?>">
                                        <?php echo htmlspecialchars($m['nama_menu']) . "(Stok: " . $m['stok']. ")"; ?>
                                    </option>
                                    <?php } ?>
                                </select>
                            </td>
                            <td><input type="text" class="harga-satuan" value="0" readonly></td>
                            <td><input type="number" name="jumlah[]" class="jumlah-beli" value="1" min="1" oninput="hitungOtomatis()"></td>
                            <td><input type="text" class="subtotal-item" value="0" readonly></td>
                            <td><button type="button" class="btn-hapus" onclick="hapusBaris(this)">X</button></td>
                        </tr>
                    <tbody>
                </table>
                <button type="button" class="btn-sekunder" onclick="tambahBaris()">+ Tambah Item Pesanan</button>
            </article>

            <!-- Input metode pembayaran dan ringkasan total belanja-->
            <article class="kartu" style="margin-top: 20px;">
                <h3>Pembayaran</h3>
                <div class="grid-2">
                    <div>
                        <label for="metode_bayar">Metode Pembayaran</label>
                        <select id="metode_bayar" name="metode_bayar">
                            <option value="Tunai">Tunai (Cash)</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Debit">Kartu Debit</option>
                        </select>

                        <label for="jumlah_uang">Uang Dibayar (Rp)</label>
                        <input type="number" id="jumlah_uang" name="jumlah_uang" 
                        placeholder="Masukkan nominal uang" oninput="hitungOtomatis()">
                    </div>

                    <!-- Menampilkan total belanja dan kembalian-->
                    <div class="ringkasan-bayar">
                        <p>Total Belanja:</p>
                        <h2 id="tampil-total">Rp 0</h2>
                        <input type="hidden" id="total_bayar_input" value="0">

                        <p>Kembalian:</p>
                        <h3 id="tampil-kembalian">Rp 0</h3>
                    </div>
                </div>
                <button type="submit" class="btn-utama">Proses & Simpan Transaksi</button>
            </article>
        </form>
    </main>

    <footer>
        <p>&copy; 2026 Sistem Kasir Coffee Shop</p>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>