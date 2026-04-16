<?php
session_start();

// Cek apakah user sudah login
if (isset($_SESSION["user"]) && isset($_SESSION["role"])) {
    $user = $_SESSION["user"];
    $role = $_SESSION["role"];

    // Redirect berdasarkan role
    if ($role === 'admin') {
        // Redirect ke dashboard admin
        header("Location: admin_dashboard.php");
        exit;
    } elseif ($role === 'siswa') {
        // Redirect ke dashboard siswa
        header("Location: siswa_dashboard.php");
        exit;
    } else {
        // Jika role tidak dikenal, redirect ke halaman login
        header("Location: login.php");
        exit;
    }
} else {
    // Redirect ke halaman login jika tidak ada session
    header("Location: login.php");
    exit;
}
?>