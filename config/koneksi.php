<?php
// config/koneksi.php

$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "proyek_basisdata25";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}

// Start Session Wajib Ada!
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>