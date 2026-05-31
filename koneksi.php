<?php
/**
 * File: koneksi.php
 * Fungsi: Menghubungkan aplikasi PHP ke database MySQL bawaan Laragon/XAMPP.
 */

$host = "localhost";
$user = "root"; // Default Laragon/XAMPP username
$pass = "";     // Default Laragon/XAMPP password (kosong)
$db   = "beasiswa_db"; // Nama database sesuai di file database.sql

// Membuat koneksi menggunakan ekstensi mysqli
$conn = mysqli_connect($host, $user, $pass, $db);

// Mengecek koneksi
if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error() . 
        "<br>Pastikan MySQL di Laragon sudah menyala dan database 'beasiswa_db' sudah dibuat.");
}
?>
