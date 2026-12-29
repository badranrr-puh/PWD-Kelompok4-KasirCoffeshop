<?php
require_once _DIR_ . '/authentication.php';
require_once _DIR_ . '/includes/layout.php';
// 1. PROSES HAPUS MENU
if (isset($_POST['hapus'])) {
    verify_csrf();
    $id_menu = (int) $_POST['id_menu'];
    $stmt = $koneksi->prepare("DELETE FROM menu WHERE id_menu = ?");
    $stmt->bind_param("i", $id_menu);
    $stmt->execute();
    $stmt->close();
    set_flash('success', 'Menu berhasil dihapus.');
    header("Location: menu.php");
    exit;
}
// 2. PROSES TAMBAH DAN EDIT MENU
if (isset($_POST['simpan'])) {
    verify_csrf();
    $id_menu = (int) $_POST['id_menu'];
    $id_kategori = (int) $_POST['id_kategori'];
    $kode_menu = strtoupper(trim($_POST['kode_menu']));
    $nama_menu = trim($_POST['nama_menu']);
    $harga = (float) $_POST['harga'];
    $stok = (int) $_POST['stok'];
    // Menentukan status menu
    $status = $stok > 0 ? 'tersedia' : 'habis';
    if ($id_menu > 0) {
        // UPDATE MENU
        $stmt = $koneksi->prepare(
            "UPDATE menu SET id_kategori=?, kode_menu=?, nama_menu=?, harga=?, stok=?, status_menu=? WHERE id_menu=?"
        );
        $stmt->bind_param(
            "issdisi",
            $id_kategori,
            $kode_menu,
            $nama_menu,
            $harga,
            $stok,
            $status,
            $id_menu
        );
        $pesan = "Menu berhasil diperbarui.";
    } else {
        // INSERT MENU
        $stmt = $koneksi->prepare(
            "INSERT INTO menu (id_kategori, kode_menu, nama_menu, harga, stok, status_menu)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "issdis",
            $id_kategori,
            $kode_menu,
            $nama_menu,
            $harga,
            $stok,
            $status
        );
        $pesan = "Menu berhasil ditambahkan.";
    }
    $stmt->execute();
    $stmt->close();
    set_flash('success', $pesan);
    header("Location: menu.php");
    exit;
}
// 3. MENGAMBIL DATA KATEGORI
$kategori_list = $koneksi->query(
    "SELECT * FROM kategori ORDER BY nama_kategori ASC"
)->fetch_all(MYSQLI_ASSOC);
// 4. MENGAMBIL DATA MENU YANG AKAN DIEDIT
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = $koneksi->prepare(
        "SELECT * FROM menu WHERE id_menu = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit_data = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
// 5. FILTER KATEGORI DAN PENCARIAN
$filter = (int) ($_GET['kategori'] ?? 0);
$cari = trim($_GET['q'] ?? '');
$sql = "SELECT menu.*, kategori.nama_kategori
        FROM menu
        JOIN kategori ON menu.id_kategori = kategori.id_kategori
        WHERE 1=1";
if ($filter > 0) {
    $sql .= " AND menu.id_kategori = $filter";
}
if ($cari !== '') {
    $cari = $koneksi->real_escape_string($cari);
    $sql .= " AND (menu.nama_menu LIKE '%$cari%'
              OR menu.kode_menu LIKE '%$cari%')";
}
$sql .= " ORDER BY menu.nama_menu ASC";
$menu_list = $koneksi->query($sql)->fetch_all(MYSQLI_ASSOC);
render_header('Daftar Menu', 'menu');
?>