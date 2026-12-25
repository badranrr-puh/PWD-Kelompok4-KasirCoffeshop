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