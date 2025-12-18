<?php
// index.php (ROUTER UTAMA)
session_start();

// 1. Cek: Apakah user punya tiket masuk (Session)?
if (!isset($_SESSION['user_id'])) {
    // Kalau TIDAK punya tiket -> TENDANG ke halaman Login
    header("Location: auth/login.php");
    exit; // Stop proses biar script bawahnya gak jalan
}

// 2. Kalau PUNYA tiket -> SILAKAN MASUK ke Dashboard Utama
header("Location: views/dashboard/index.php");
exit;
?>