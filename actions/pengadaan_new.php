<?php
// actions/pengadaan_new.php
require_once '../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idvendor = $_POST['idvendor'];
    $iduser   = $_SESSION['user_id']; // Dari bypass login di koneksi.php

    // Insert Header Kosong (Status P)
    // Subtotal, PPN, Total di-set 0 dulu
    $sql = "INSERT INTO pengadaan (timestamp, user_iduser, status, vendor_idvendor, subtotal_nilai, ppn, total_nilai) 
            VALUES (NOW(), ?, 'P', ?, 0, 0, 0)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $iduser, $idvendor);
    
    if ($stmt->execute()) {
        // Ambil ID Pengadaan yang barusan dibuat
        $new_id = $conn->insert_id;
        // Lempar ke halaman Detail buat input barang
        header("Location: ../views/pengadaan/detail.php?id=" . $new_id);
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>