<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../../auth/login.php"); exit; }
?>

<?php require_once '../../layouts/header.php'; ?>

<div class="p-10">
    <h1 class="text-3xl font-bold text-blue-600">Login Berhasil!</h1>
    <p class="mt-4 text-lg">Halo, <b><?= $_SESSION['username']; ?></b> (Role ID: <?= $_SESSION['role_id']; ?>)</p>
    
    <a href="../../auth/logout.php" class="mt-6 inline-block bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
        Keluar / Logout
    </a>
</div>

</body>
</html>