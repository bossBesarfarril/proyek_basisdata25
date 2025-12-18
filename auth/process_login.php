<?php
require_once '../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 1. Cek User di Database
    // (Password masih plain text '123' sesuai request awal, belum di-hash)
    $sql = "SELECT * FROM user WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // 2. Login Sukses -> Simpan data ke Session
        $row = $result->fetch_assoc();
        
        $_SESSION['user_id']  = $row['iduser'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role_id']  = $row['idrole'];
        
        // Lempar ke Halaman Utama
        header("Location: ../index.php");
    } else {
        // 3. Login Gagal
        $_SESSION['error'] = "Username atau Password salah!";
        header("Location: login.php");
    }
}
?>