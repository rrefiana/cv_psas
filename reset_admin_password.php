<?php
include 'koneksi.php';

// Hash untuk password "password"
$default_password_hash = '$2y$10$gL.oA/i1.y.oZ0C6z3eN5uG3vjV2a.Fq2s.x5sA.YgS2eC4oB6e';

// Periksa apakah tabel admins ada
$table_check = mysqli_query($koneksi, "SHOW TABLES LIKE 'admins'");
if (mysqli_num_rows($table_check) == 0) {
    echo "Error: Tabel 'admins' tidak ditemukan di database!<br>";
    echo "Silakan pastikan database.sql telah diimpor ke database 'cv_refiana_db'.";
    exit;
}

// Cek apakah user 'admin' sudah ada
$check_query = "SELECT * FROM admins WHERE username = 'admin'";
$check_result = mysqli_query($koneksi, $check_query);

if (mysqli_num_rows($check_result) > 0) {
    // Update password jika user sudah ada
    $query = "UPDATE admins SET password = ? WHERE username = 'admin'";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "s", $default_password_hash);

    if (mysqli_stmt_execute($stmt)) {
        echo "Password admin berhasil diupdate ke default.<br>";
        echo "Username: admin<br>";
        echo "Password: password";
    } else {
        echo "Error: Gagal mengupdate password admin - " . mysqli_error($koneksi);
    }
    mysqli_stmt_close($stmt);
} else {
    // Buat user admin baru jika belum ada
    $query = "INSERT INTO admins (username, password) VALUES ('admin', ?)";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "s", $default_password_hash);

    if (mysqli_stmt_execute($stmt)) {
        echo "Akun admin berhasil dibuat dengan default credentials.<br>";
        echo "Username: admin<br>";
        echo "Password: password";
    } else {
        echo "Error: Gagal membuat akun admin - " . mysqli_error($koneksi);
    }
    mysqli_stmt_close($stmt);
}

// Tampilkan semua username di tabel admins (untuk debugging)
echo "<br><br>Daftar semua username di tabel admins:<br>";
$result = mysqli_query($koneksi, "SELECT username FROM admins");
while ($row = mysqli_fetch_assoc($result)) {
    echo "- " . $row['username'] . "<br>";
}
?>