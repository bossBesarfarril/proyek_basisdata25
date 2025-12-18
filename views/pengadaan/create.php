<?php
// views/pengadaan/create.php
require_once '../../config/koneksi.php';
$vendors = $conn->query("SELECT * FROM v_vendor_aktif");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buat Pengadaan Baru</title>
    <style>body { font-family: sans-serif; padding: 20px; }</style>
</head>
<body>
    <h3>Langkah 1: Pilih Vendor</h3>
    <form action="../../actions/pengadaan_new.php" method="POST">
        <label>Vendor Supplier:</label><br>
        <select name="idvendor" required style="padding: 8px; margin: 10px 0;">
            <option value="">-- Pilih Vendor --</option>
            <?php while($v = $vendors->fetch_assoc()): ?>
                <option value="<?= $v['idvendor'] ?>"><?= $v['nama_vendor'] ?></option>
            <?php endwhile; ?>
        </select>
        <br>
        <button type="submit" style="padding: 10px 20px;">Buat Nota & Lanjut Belanja</button>
    </form>
</body>
</html>