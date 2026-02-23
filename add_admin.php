<?php
require 'db.php';

$username = "admin";
$email = "admin@email.com";
$password = password_hash("admin123", PASSWORD_DEFAULT); 

$query = "INSERT INTO admin (username, password, email) VALUES ('$username', '$password', '$email')";
if (mysqli_query($kon, $query)) {
    echo "Admin berhasil ditambahkan!";
} else {
    echo "Error: " . mysqli_error($kon);
}
?>
