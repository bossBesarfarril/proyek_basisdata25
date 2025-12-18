<?php
// views/barang/index.php
// Panggil koneksi (mundur 2 folder karena posisi kita ada di dalam views/barang)
require_once '../../config/koneksi.php';

// Query "Prodigy Style"
// Kita ambil data barang + Mengambil stok terakhir dari kartu_stok dalam satu tarikan napas (Subquery)
$sql = "SELECT v.*, 
        COALESCE(
            (SELECT stock FROM kartu_stok k WHERE k.idbarang = v.idbarang ORDER BY idkartu_stok DESC LIMIT 1), 
            0
        ) as stok_sekarang
        FROM v_barang_aktif v";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Barang</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 4px; color: white; }
        .btn-add { background-color: #28a745; } /* Hijau */
        .btn-edit { background-color: #ffc107; color: black; } /* Kuning */
        .btn-del { background-color: #dc3545; } /* Merah */
        .badge { padding: 3px 7px; background-color: #17a2b8; color: white; border-radius: 10px; font-size: 0.8em; }
    </style>
</head>
<body>

    <h2>Master Data Barang</h2>
    
    <div style="margin-bottom: 15px;">
        <a href="../../index.php" style="margin-right: 20px;">Kembali ke Dashboard</a>
        <a href="create.php" class="btn btn-add">+ Tambah Barang Baru</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Jenis</th>
                <th>Harga Satuan</th>
                <th>Satuan</th>
                <th>Stok Gudang</th> <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <b><?= $row['nama']; ?></b><br>
                            <small style="color: grey;">ID: <?= $row['idbarang']; ?></small>
                        </td>
                        <td><?= $row['jenis']; ?></td>
                        <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><?= $row['nama_satuan']; ?></td>
                        <td>
                            <span class="badge"><?= $row['stok_sekarang']; ?></span>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $row['idbarang']; ?>" class="btn btn-edit">Edit</a>
                            <a href="../../actions/barang_delete.php?id=<?= $row['idbarang']; ?>" 
                               class="btn btn-del" 
                               onclick="return confirm('Yakin mau menghapus barang ini?');">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Belum ada data barang aktif.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>