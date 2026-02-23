<?php
$host = "localhost";
$user = "root"; // Ganti dengan user database Anda
$password = ""; // Ganti dengan password database Anda
$dbname = "gereja_db";

$kon = mysqli_connect($host, $user, $password, $dbname);

if (!$kon) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
