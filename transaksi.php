<?php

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

    for ($i = 0; $i < count($menu_ids); $i++) {
        $id_men = (int) $menu_ids[$i];
        $jumlah = (int) $jumlahs[$i];

        if ($id_men > 0 && $jumlah > 0) {
            $q = mysqli_query($koneksi, "SELECT * FROM menu WHERE id_menu = $id_men");
            if ($row =mysqli_fetch_assoc($q)) {
                if ($jumlah > $row['stok']) {
                    $pesan_error = 
                    "Jumlah yang dibeli melebihi stok untuk menu: " . htmlspecialchars($row['nama_menu']);
                    break;
                }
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
    
    if ($pesan_error === "" && count($item_valid)  === 0) {
        $pesan_error = "Tidak ada item yang valid untuk transaksi."; //pilih 1 metde 
    } elseif ($pesan_error === "" && $jumlah_uang < $total_bayar) {
        $pesan_error = "Mohon maaf, uang pembayaran kurang untuk membuat produk ini.";
    }
    
    //Jika semua valid, simpan ke tabel transaksi, detail_transaksi, dan pembayaran
    if ($pesan_error === "") {}
    if (pesan_error === "") {
        $kembalian = $jumlah_uang - $total_bayar;

        //insert menu ke tabel transaksi
        $stmt1 = mysqli_prepare($koneksi, "INSERT INTO transaksi (id_petugas, tanggal, total_bayar) VALUES (?, NOW(), ?)");
        mysqli_stmt_bind_param($stmt1, "ii", $id_petugas, $total_bayar);
        mysqli_stmt_execute($stmt1);
        $id_transaksi_new = mysqli_insert_id($koneksi);
        mysqli_stmt_close($stmt1);

        //insert menu ke tabel detail_transaksi & kurangi stok menu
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

        //insert menu ke tabel pembayaran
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
    <title>Document</title>
</head>
<body>
    
</body>
</html>