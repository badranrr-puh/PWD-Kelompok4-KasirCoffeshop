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
