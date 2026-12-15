<?php
session_start();

// Jika session id_petugas belum ada, paksa pindah ke halaman login
if (!isset($_SESSION['id_petugas'])) {
    header("Location: login.php");
    exit;
}