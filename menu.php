<?php
require_once __DIR__ . '/authentication.php';
require_once __DIR__ . '/includes/layout.php';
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

<div class="grid-split">
    <!-- FORM TAMBAH DAN EDIT -->
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">
                <?= $edit_data ? 'Edit Menu' : 'Tambah Menu' ?>
            </h2>
        </div>
        <div class="card-body">
            <?php if (empty($kategori_list)): ?>
                <p>Tambahkan kategori terlebih dahulu.</p>
            <?php else: ?>
            <form method="POST" action="menu.php">
                <input type="hidden" name="csrf_token"
                       value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id_menu"
                       value="<?= (int) ($edit_data['id_menu'] ?? 0) ?>">
                <label>Kategori</label>
                <select name="id_kategori" required>
                    <?php foreach ($kategori_list as $kat): ?>
                        <option value="<?= $kat['id_kategori'] ?>"
                            <?= ($edit_data['id_kategori'] ?? '') == $kat['id_kategori'] ? 'selected' : '' ?>>
                            <?= e($kat['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label>Kode Menu</label>
                <input type="text" name="kode_menu"
                       value="<?= e($edit_data['kode_menu'] ?? '') ?>"
                       required>
                <label>Nama Menu</label>
                <input type="text" name="nama_menu"
                       value="<?= e($edit_data['nama_menu'] ?? '') ?>"
                       required>
                <label>Harga</label>
                <input type="number" name="harga"
                       value="<?= e($edit_data['harga'] ?? '') ?>"
                       min="1" required>
                <label>Stok</label>
                <input type="number" name="stok"
                       value="<?= e($edit_data['stok'] ?? 20) ?>"
                       min="0" required>
                <button type="submit" name="simpan" class="btn btn-primary">
                    <?= $edit_data ? 'Simpan Perubahan' : 'Tambah Menu' ?>
                </button>
                <?php if ($edit_data): ?>
                    <a href="menu.php" class="btn btn-secondary">Batal</a>
                <?php endif; ?>
            </form>
            <?php endif; ?>
        </div>
    </section>
    <!-- DAFTAR MENU -->
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Daftar Menu</h2>
            <form method="GET" action="menu.php">
                <select name="kategori">
                    <option value="0">Semua Kategori</option>
                    <?php foreach ($kategori_list as $kat): ?>
                        <option value="<?= $kat['id_kategori'] ?>"
                            <?= $filter == $kat['id_kategori'] ? 'selected' : '' ?>>
                            <?= e($kat['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="q"
                       placeholder="Cari menu..."
                       value="<?= e($cari) ?>">
                <button type="submit">Cari</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($menu_list)): ?>
                        <tr>
                            <td colspan="7">Belum ada data menu.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($menu_list as $m): ?>
                            <tr>
                                <td><?= e($m['kode_menu']) ?></td>
                                <td><?= e($m['nama_menu']) ?></td>
                                <td><?= e($m['nama_kategori']) ?></td>
                                <td><?= e(rupiah($m['harga'])) ?></td>
                                <td><?= (int) $m['stok'] ?></td>
                                <td>
                                    <?= $m['stok'] > 0 ? 'Tersedia' : 'Habis' ?>
                                </td>
                                <td>
                                    <a href="menu.php?edit=<?= $m['id_menu'] ?>">
                                        Edit
                                    </a>
                                    <form method="POST" action="menu.php"
                                          style="display:inline;"
                                          onsubmit="return confirm('Hapus menu ini?')">
                                        <input type="hidden" name="csrf_token"
                                               value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="id_menu"
                                               value="<?= $m['id_menu'] ?>">
                                        <button type="submit" name="hapus">
                                            Hapus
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