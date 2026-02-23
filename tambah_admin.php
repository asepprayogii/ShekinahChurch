<?php
require 'db.php';

$username = "asep";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$nama = "Administrator";

// Simpan ke database
$sql = "INSERT INTO users (username, password, nama) VALUES (?, ?, ?)";
$stmt = $kon->prepare($sql);
$stmt->bind_param("sss", $username, $password, $nama);

if ($stmt->execute()) {
    echo "Admin berhasil ditambahkan!";
} else {
    echo "Gagal menambahkan admin: " . $stmt->error;
}

$stmt->close();
?>
