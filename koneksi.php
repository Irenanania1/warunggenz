<?php
// File: koneksi.php

$host       = "localhost";
$dbname     = "warung_genz";
$user       = "root";
$pass       = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    // Set mode error supaya lebih jelas
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Koneksi berhasil!";
} catch(PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
    die();
}
?>