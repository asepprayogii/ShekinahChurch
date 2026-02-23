<?php
session_start();
require '../db.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

// Ambil data admin dari session
$admin_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$nama = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Selamat Datang, <?= htmlspecialchars($nama) ?>!</h2>
        <p>Anda telah berhasil masuk sebagai admin.</p>
        <a href="../logout.php" class="btn btn-danger">Logout</a>
    </div>
</body>
</html>
