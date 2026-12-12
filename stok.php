<?php
require_once __DIR__ . '/authentication.php';
require_once __DIR__ . '/includes/layout.php';

// 1. PROSES UPDATE STOK
if (isset($_POST['simpan'])) {
    verify_csrf();
    $id_menu = (int) $_POST['id_menu'];
    $jumlah = (int) $_POST['jumlah'];
    $mode = $_POST['mode'];

    if ($mode == 'tambah') {
        // Menambahkan stok lama dengan jumlah baru
        if ($jumlah <= 0) {
            set_flash('danger', 'Jumlah stok harus lebih dari 0.');
        } else {
            $stmt = $koneksi->prepare(
                "UPDATE menu SET stok = stok + ?, status_menu = 'tersedia'
                 WHERE id_menu = ?"
            );

            $stmt->bind_param("ii", $jumlah, $id_menu);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Stok berhasil ditambahkan.');
        }

    } elseif ($mode == 'set') {
        // Mengganti stok dengan jumlah yang baru
        if ($jumlah < 0) {
            set_flash('danger', 'Stok tidak boleh negatif.');
        } else {
            $status = $jumlah > 0 ? 'tersedia' : 'habis';
            $stmt = $koneksi->prepare(
                "UPDATE menu SET stok = ?, status_menu = ?
                 WHERE id_menu = ?"
            );

            $stmt->bind_param("isi", $jumlah, $status, $id_menu);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Stok berhasil diperbarui.');
        }
    }

    header("Location: stok.php");
    exit;
}
// 2. FILTER STOK
$filter = $_GET['filter'] ?? 'semua';
$where = "";
if ($filter == 'menipis') {
    $where = "WHERE menu.stok > 0 AND menu.stok <= 10";
} elseif ($filter == 'habis') {
    $where = "WHERE menu.stok <= 0";
}
// 3. MENGAMBIL DATA STOK MENU
$sql = "SELECT menu.*, kategori.nama_kategori
        FROM menu
        JOIN kategori ON menu.id_kategori = kategori.id_kategori
        $where
        ORDER BY menu.stok ASC";
$stok_list = $koneksi->query($sql)->fetch_all(MYSQLI_ASSOC);
// 4. MENGAMBIL SEMUA MENU UNTUK PILIHAN FORM
$all_menus = $koneksi->query(
    "SELECT id_menu, kode_menu, nama_menu, stok FROM menu"
)->fetch_all(MYSQLI_ASSOC);
render_header('Kelola Stok Menu', 'stok');
?>
<div class="grid-split">
    <!-- FORM UPDATE STOK -->
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Update Stok</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="stok.php">
                <input type="hidden" name="csrf_token"
                       value="<?= e(csrf_token()) ?>">
                <div class="form-group">
                    <label>Pilih Menu</label>
                    <select name="id_menu" class="form-control" required>
                        <option value="">-- Pilih Menu --</option>
                        <?php foreach ($all_menus as $menu): ?>
                            <option value="<?= $menu['id_menu'] ?>">
                                <?= e($menu['nama_menu']) ?>
                                (Stok: <?= (int) $menu['stok'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Metode Pembaruan</label>
                    <select name="mode" class="form-control">
                        <option value="tambah">Tambah Stok</option>
                        <option value="set">Atur Ulang Stok</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jumlah Stok</label>
                    <input type="number" name="jumlah"
                           class="form-control" min="0" required>
                </div>
                <button type="submit" name="simpan"
                        class="btn btn-primary btn-block">
                    Perbarui Stok
                </button>
            </form>
        </div>
    </section>
    <!-- TABEL MONITORING STOK -->
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">
                Monitoring Stok (<?= count($stok_list) ?> Menu)
            </h2>
            <div class="category-pills">
                <a href="stok.php?filter=semua">Semua</a>
                <a href="stok.php?filter=menipis">Menipis</a>
                <a href="stok.php?filter=habis">Habis</a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Tambah Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($stok_list)): ?>
                        <tr>
                            <td colspan="6">Tidak ada data stok.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($stok_list as $item): ?>
                            <tr>
                                <td><?= e($item['kode_menu']) ?></td>
                                <td><?= e($item['nama_menu']) ?></td>
                                <td><?= e($item['nama_kategori']) ?></td>
                                <td><?= (int) $item['stok'] ?></td>
                                <td>
                                    <?php if ($item['stok'] <= 0): ?>
                                        <span class="badge badge-danger">Habis</span>
                                    <?php elseif ($item['stok'] <= 10): ?>
                                        <span class="badge badge-warning">Menipis</span>
                                    <?php else: ?>
                                        <span class="badge badge-success">Aman</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="POST" action="stok.php">
                                        <input type="hidden" name="csrf_token"
                                               value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="id_menu"
                                               value="<?= $item['id_menu'] ?>">
                                        <input type="hidden" name="mode"
                                               value="tambah">
                                        <input type="number" name="jumlah"
                                               min="1" placeholder="Jumlah"
                                               required>
                                        <button type="submit" name="simpan">
                                            Tambah
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php render_footer(); ?>