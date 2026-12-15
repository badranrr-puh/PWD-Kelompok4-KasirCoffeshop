<?php
session_start();
include "koneksi.php";

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['id'])) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM petugas WHERE username='$username'");
    $data  = mysqli_fetch_assoc($query);

    // Jika di SQL pakai MD5('admin123'), gunakan: md5($password) === $data['password']
    // Jika di SQL pakai hash bcrypt ($2y$10$...), gunakan: password_verify($password, $data['password'])
    if ($data && md5($password) === $data['password']) {
        $_SESSION['id']   = $data['id'];
        $_SESSION['nama'] = $data['nama'];

        header("Location: dashboard.php");
        exit;
    } else {
        $pesan = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - CoffeeShop</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body class="login-body">

<div class="login-card">
    <h2>Login CoffeeShop</h2>
    <p class="subtitle">Silakan masuk untuk memulai transaksi</p>

    <?php if (isset($pesan)): ?>
        <div class="alert-danger"><?= $pesan; ?></div>
    <?php endif; ?>

    <form method="POST" onsubmit="return validasiLogin()">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" id="username" placeholder="Username">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" id="password" placeholder="Password">
        </div>
        <button type="submit" name="login" class="btn btn-primary btn-block">Login</button>
    </form>
</div>

<script>
function validasiLogin() {
    let user = document.getElementById("username").value.trim();
    let pass = document.getElementById("password").value.trim();

    if (user === "" || pass === "") {
        alert("Username dan Password tidak boleh kosong!");
        return false;
    }
    return true;
}
</script>

</body>
</html>