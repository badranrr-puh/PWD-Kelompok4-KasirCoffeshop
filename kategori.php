<?php
session_start();
include "koneksi.php";
// Mengecek login
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
// PROSES TAMBAH KATEGORI
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_kategori'];
    $deskripsi = $_POST['deskripsi'];
    $query = mysqli_query($koneksi, "
        INSERT INTO kategori (nama_kategori, deskripsi)
        VALUES ('$nama', '$deskripsi')
    ");
    if ($query) {
        header("Location: kategori.php");
        exit;
    }
}
// PROSES EDIT KATEGORI
if (isset($_POST['edit'])) {
    $id = $_POST['id_kategori'];
    $nama = $_POST['nama_kategori'];
    $deskripsi = $_POST['deskripsi'];
    $query = mysqli_query($koneksi, "
        UPDATE kategori
        SET nama_kategori='$nama',
            deskripsi='$deskripsi'
        WHERE id_kategori='$id'
    ");
    if ($query) {
        header("Location: kategori.php");
        exit;
    }
}
// PROSES HAPUS KATEGORI
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $query = mysqli_query($koneksi, "
        DELETE FROM kategori
        WHERE id_kategori='$id'
    ");
    if ($query) {
        header("Location: kategori.php");
        exit;
    } else {
        echo "Kategori tidak dapat dihapus karena masih digunakan.";
    }
}
// MENGAMBIL DATA KATEGORI
$data = mysqli_query($koneksi, "
    SELECT kategori.*,
    COUNT(menu.id_menu) AS jumlah_menu
    FROM kategori
    LEFT JOIN menu
    ON kategori.id_kategori = menu.id_kategori
    GROUP BY kategori.id_kategori
");
// DATA UNTUK EDIT
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $hasil = mysqli_query($koneksi, "
        SELECT * FROM kategori
        WHERE id_kategori='$id'
    ");
    $edit_data = mysqli_fetch_assoc($hasil);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kategori</title>
</head>
<body>
<h2>Manajemen Kategori Coffee Shop</h2>
<a href="dashboard.php">Kembali ke Dashboard</a>
<hr>
<h3>
    <?= $edit_data ? "Edit Kategori" : "Tambah Kategori" ?>
</h3>
<form method="POST">
    <input type="hidden" name="id_kategori"
        value="<?= $edit_data['id_kategori'] ?? '' ?>">
    <label>Nama Kategori</label><br>
    <input type="text" name="nama_kategori"
        value="<?= htmlspecialchars($edit_data['nama_kategori'] ?? '') ?>"
        required>
    <br><br>
    <label>Deskripsi</label><br>
    <textarea name="deskripsi"><?= htmlspecialchars($edit_data['deskripsi'] ?? '') ?></textarea>
    <br><br>
    <?php if ($edit_data): ?>
        <button type="submit" name="edit">
            Simpan Perubahan
        </button>
        <a href="kategori.php">Batal</a>
    <?php else: ?>
        <button type="submit" name="tambah">
            Tambah Kategori
        </button>
    <?php endif; ?>
</form>
<hr>
<h3>Daftar Kategori</h3>
<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Deskripsi</th>
        <th>Jumlah Menu</th>
        <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    while ($row = mysqli_fetch_assoc($data)):
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
        <td><?= htmlspecialchars($row['deskripsi'] ?? '') ?></td>
        <td><?= $row['jumlah_menu'] ?></td>
        <td>
            <a href="kategori.php?edit=<?= $row['id_kategori'] ?>">
                Edit
            </a>
            <a href="kategori.php?hapus=<?= $row['id_kategori'] ?>"
               onclick="return confirm('Yakin ingin menghapus kategori?')">
                Hapus
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>