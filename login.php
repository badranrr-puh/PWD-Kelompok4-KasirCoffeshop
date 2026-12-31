<?php
session_start();
require_once "koneksi.php";

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['id_petugas'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if (empty($username) || empty($password)) {
        $error = "Username dan password wajib diisi.";
    } else {
        // Menggunakan prepared statement sesuai Modul 10
        $sql  = "SELECT id_petugas, nama_petugas, password FROM petugas WHERE username = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            if ($password === $row['password']) {
                $_SESSION['id_petugas']   = $row['id_petugas'];
                $_SESSION['nama_petugas'] = $row['nama_petugas'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Password salah.";
            }
        } else {
            $error = "Username tidak ditemukan.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kasir - Coffee Shop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">
    <main class="login-card">
        <!-- Panel Kiri: Branding Coffee Shop -->
        <section class="login-brand">
            <div class="brand-icon">☕</div>
            <h1>KopiKipo</h1>
            <p>Sistem Kasir &amp; Manajemen Menu Coffee Shop KopiKipo</p>
        </section>
        
        <!-- Panel Kanan: Form Login -->
        <section class="login-form-area">
            <h2>Selamat Datang</h2>
            <p class="subjudul">Masuk menggunakan akun kasir untuk mulai bertugas.</p>

        <?php if ($error !== "") { ?>
            <div class="alert-gagal"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <form action="login.php" method="post" onsubmit="return validasiLogin()">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Masukkan username">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password">

            <button type="submit" class="btn-utama">Masuk</button>
        </form>
        <div class="login-hint">
            Akun: <strong>admin</strong> / <code>admin123</code> &bull; <strong>kasir1</strong> / <code>kasir123</code> &bull; <strong>kasir2</strong> / <code>kasir456</code>
            </div>
    </main>
    <script src="js/script.js"></script>
</body>
</html>