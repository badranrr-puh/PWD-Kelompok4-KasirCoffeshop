<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['id'])) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']);

    $query = mysqli_query($koneksi, "SELECT * FROM petugas WHERE username='$username' AND password='$password'");
    $data  = mysqli_fetch_assoc($query);

    if ($data) {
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
    <title>Login CoffeePOS</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

    <h2>Login CoffeePOS</h2>

    <?php if (isset($pesan)): ?>
        <p style="color: red;"><?= $pesan; ?></p>
    <?php endif; ?>

    <form method="POST" onsubmit="return validasiLogin()">
        <input type="text" name="username" id="username" placeholder="Username">
        <br><br>
        <input type="password" name="password" id="password" placeholder="Password">
        <br><br>
        <button type="submit" name="login">Login</button>
    </form>

    <script>
        function validasiLogin() {
            let user = document.getElementById("username").value.trim();
            let pass = document.getElementById("password").value.trim();

            if (user === "" || pass === "") {
                alert("Username dan password wajib diisi!");
                return false;
            }
            return true;
        }
    </script>

</body>
</html>