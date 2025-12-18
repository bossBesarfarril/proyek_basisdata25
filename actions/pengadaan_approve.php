<?php
// actions/pengadaan_approve.php
require_once '../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Panggil Stored Procedure Approval
    $sql = "CALL sp_approve_pengadaan(?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Pengadaan Berhasil Disetujui!'); window.location.href='../views/pengadaan/index.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>