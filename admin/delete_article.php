<?php
include '../koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Optional: Delete image file from server
    $query_select = "SELECT image FROM articles WHERE id = ?";
    $stmt_select = mysqli_prepare($koneksi, $query_select);
    mysqli_stmt_bind_param($stmt_select, "i", $id);
    mysqli_stmt_execute($stmt_select);
    $result = mysqli_stmt_get_result($stmt_select);
    if ($row = mysqli_fetch_assoc($result)) {
        if (!empty($row['image']) && file_exists('../uploads/' . $row['image'])) {
            unlink('../uploads/' . $row['image']);
        }
    }

    // Delete from database
    $query_delete = "DELETE FROM articles WHERE id = ?";
    $stmt_delete = mysqli_prepare($koneksi, $query_delete);
    mysqli_stmt_bind_param($stmt_delete, "i", $id);
    mysqli_stmt_execute($stmt_delete);
}

header("Location: dashboard.php");
exit();
?>
