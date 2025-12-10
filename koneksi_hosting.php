<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// --- Konfigurasi Database untuk Hosting ---
// Ganti nilai-nilai berikut dengan informasi dari hosting Anda
define('DB_HOST', 'NAMA_HOST_DATABASE_ANDA'); // Contoh: sql103.byethost.com
define('DB_USER', 'USERNAME_DATABASE_ANDA'); // Contoh: b22_40011387
define('DB_PASS', 'PASSWORD_DATABASE_ANDA'); // Ganti dengan password database Anda
define('DB_NAME', 'NAMA_DATABASE_ANDA'); // Contoh: b22_40011387_cv_refiana_db

// --- Membuat Koneksi ---
$koneksi = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// --- Cek Koneksi ---
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// --- Mulai Session ---
session_start();
?>