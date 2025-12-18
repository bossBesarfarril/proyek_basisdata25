<?php
// actions/barang_store.php
require_once '../config/koneksi.php';

// Cek apakah ada kiriman form (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Tangkap data dari form
    $nama     = $_POST['nama'];
    $jenis    = $_POST['jenis'];
    $harga    = $_POST['harga'];
    $idsatuan = $_POST['idsatuan'];
    $status   = 1; // Default aktif saat dibuat

    // 2. Siapkan Query Insert
    $sql = "INSERT INTO barang (jenis, nama, idsatuan, status, harga) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    // 3. Binding Parameter
    $stmt->bind_param("ssiii", $jenis, $nama, $idsatuan, $status, $harga);

    // 4. Eksekusi
    if ($stmt->execute()) {
        // Berhasil -> Kembali ke halaman Index Barang
        echo "<script>alert('Barang berhasil ditambahkan!'); window.location.href='../views/barang/index.php';</script>";
    } else {
        // Gagal
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../views/barang/index.php");
}
?>