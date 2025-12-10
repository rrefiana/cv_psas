<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// --- Konfigurasi Database ---
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Ganti dengan username database Anda
define('DB_PASS', ''); // Ganti dengan password database Anda
define('DB_NAME', 'cv_refiana_db'); // Ganti dengan nama database Anda

// --- Membuat Koneksi ---
$koneksi = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// --- Cek Koneksi ---
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// --- Mulai Session ---
session_start();
?>
