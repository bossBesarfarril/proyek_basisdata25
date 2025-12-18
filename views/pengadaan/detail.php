<?php
// views/pengadaan/detail.php
require_once '../../config/koneksi.php';

$idpengadaan = $_GET['id'];

// 1. Ambil Data Header Pengadaan
$sql_header = "SELECT p.*, v.nama_vendor 
               FROM pengadaan p 
               JOIN vendor v ON p.vendor_idvendor = v.idvendor 
               WHERE p.idpengadaan = ?";
$stmt = $conn->prepare($sql_header);
$stmt->bind_param("i", $idpengadaan);
$stmt->execute();
$header = $stmt->get_result()->fetch_assoc();

// 2. Ambil Data Detail Barang yang sudah diinput
$sql_detail = "SELECT d.*, b.nama as nama_barang 
               FROM detail_pengadaan d 
               JOIN barang b ON d.idbarang = b.idbarang 
               WHERE d.idpengadaan = ?";
$stmt2 = $conn->prepare($sql_detail);
$stmt2->bind_param("i", $idpengadaan);
$stmt2->execute();
$details = $stmt2->get_result();

// 3. Ambil List Barang buat Dropdown
$barangs = $conn->query("SELECT * FROM v_barang_aktif");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Pengadaan #<?= $idpengadaan ?></title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .box-header { background: #eee; padding: 15px; margin-bottom: 20px; border: 1px solid #ccc; }
        .box-input { background: #e3f2fd; padding: 15px; margin-bottom: 20px; border: 1px dashed #2196f3; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        .btn-approve { background-color: #28a745; color: white; padding: 10px 20px; text-decoration: none; font-size: 1.2em; display: inline-block; margin-top: 20px;}
        .disabled { background-color: grey; pointer-events: none; }
    </style>
</head>
<body>

    <a href="index.php">Kembali ke List</a>
    <h2>Transaksi Pengadaan #<?= $header['idpengadaan'] ?></h2>

    <div class="box-header">
        <b>Vendor:</b> <?= $header['nama_vendor'] ?> | 
        <b>Tanggal:</b> <?= $header['timestamp'] ?> | 
        <b>Status:</b> <?= ($header['status']=='P') ? 'PENDING' : 'SELESAI (Locked)'; ?>
        <br><br>
        <span style="font-size: 1.5em; font-weight: bold;">
            Total Tagihan: Rp <?= number_format($header['total_nilai']) ?>
        </span>
    </div>

    <?php if($header['status'] == 'P'): ?>
    <div class="box-input">
        <h4>⬇Input Barang Belanjaan</h4>
        <form action="../../actions/pengadaan_add_item.php" method="POST">
            <input type="hidden" name="idpengadaan" value="<?= $idpengadaan ?>">
            
            <label>Pilih Barang:</label>
            <select name="idbarang" required>
                <?php while($b = $barangs->fetch_assoc()): ?>
                    <option value="<?= $b['idbarang'] ?>">
                        <?= $b['nama'] ?> (Satuan: <?= $b['nama_satuan'] ?>)
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Jumlah:</label>
            <input type="number" name="jumlah" placeholder="Qty" required style="width: 80px;">

            <label>Harga Beli Satuan (Rp):</label>
            <input type="number" name="harga_satuan" placeholder="Harga" required>

            <button type="submit">Tambahkan</button>
        </form>
    </div>
    <?php endif; ?>

    <h3>Daftar Item:</h3>
    <table>
        <tr>
            <th>Barang</th>
            <th>Harga Satuan</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>
        <?php while($row = $details->fetch_assoc()): ?>
        <tr>
            <td><?= $row['nama_barang'] ?></td>
            <td>Rp <?= number_format($row['harga_satuan']) ?></td>
            <td><?= $row['jumlah'] ?></td>
            <td>Rp <?= number_format($row['sub_total']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <?php if($header['status'] == 'P' && $header['total_nilai'] > 0): ?>
        <br>
        <a href="../../actions/pengadaan_approve.php?id=<?= $idpengadaan ?>" 
           class="btn-approve"
           onclick="return confirm('Yakin ingin menyelesaikan pengadaan ini? Data akan dikunci.')">
           SELESAIKAN & APPROVE
        </a>
    <?php endif; ?>

</body>
</html>