<?php
// actions/pengadaan_add_item.php
require_once '../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idpengadaan  = $_POST['idpengadaan'];
    $idbarang     = $_POST['idbarang'];
    $jumlah       = $_POST['jumlah'];
    $harga_satuan = $_POST['harga_satuan'];
    
    // Hitung Subtotal (Wajib, karena kolom sub_total NOT NULL)
    $sub_total = $jumlah * $harga_satuan;

    // Insert ke Detail
    // NANTI TRIGGER DI DATABASE YANG AKAN UPDATE HEADER OTOMATIS
    $sql = "INSERT INTO detail_pengadaan (idpengadaan, idbarang, jumlah, harga_satuan, sub_total) 
            VALUES (?, ?, ?, ?, ?)";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiiii", $idpengadaan, $idbarang, $jumlah, $harga_satuan, $sub_total);

    if ($stmt->execute()) {
        // Balik lagi ke halaman detail biar bisa nambah barang lain
        header("Location: ../views/pengadaan/detail.php?id=" . $idpengadaan);
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>