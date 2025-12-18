<?php
// views/pengadaan/index.php
require_once '../../config/koneksi.php';

// Ambil data pengadaan join dengan Vendor
$sql = "SELECT p.*, v.nama_vendor 
        FROM pengadaan p 
        JOIN vendor v ON p.vendor_idvendor = v.idvendor 
        ORDER BY p.idpengadaan DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Pengadaan</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2; }
        .btn { padding: 5px 10px; text-decoration: none; color: white; border-radius: 3px; }
        .btn-blue { background-color: #007bff; }
        .badge { padding: 3px 7px; border-radius: 5px; font-size: 0.8em; color: white; }
        .bg-warning { background-color: orange; } /* Pending */
        .bg-success { background-color: green; }  /* Selesai */
    </style>
</head>
<body>
    <h2>Riwayat Pengadaan Barang</h2>
    <a href="../../index.php">Dashboard</a> | 
    <a href="create.php" class="btn btn-blue">+ Buat Pengadaan Baru</a>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Vendor</th>
                <th>Total Nilai (Inc. PPN)</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td>#<?= $row['idpengadaan'] ?></td>
                <td><?= $row['timestamp'] ?></td>
                <td><?= $row['nama_vendor'] ?></td>
                <td>Rp <?= number_format($row['total_nilai']) ?></td>
                <td>
                    <?php if($row['status'] == 'P'): ?>
                        <span class="badge bg-warning">Pending (Draft)</span>
                    <?php else: ?>
                        <span class="badge bg-success">Selesai (Approved)</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="detail.php?id=<?= $row['idpengadaan'] ?>" class="btn btn-blue">
                        <?= ($row['status'] == 'P') ? 'Input Barang' : 'Lihat Detail'; ?>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>