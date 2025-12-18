<?php
// Pengaturan Koneksi Database
$host       = "localhost";
$username   = "root";      // Default XAMPP
$password   = "";          // Default XAMPP
$database   = "aplikasir_db"; // Ganti dengan nama database Anda

// Membuat koneksi menggunakan MySQLi (Object-Oriented)
$db = new mysqli($host, $username, $password, $database);

// Memeriksa koneksi
if ($db->connect_error) {
    die("Koneksi gagal: " . $db->connect_error);
}