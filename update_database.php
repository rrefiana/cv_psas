<?php
include 'koneksi.php';

// SQL to create projects table
$sql = "CREATE TABLE IF NOT EXISTS projects (
    id INT(11) NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    project_link VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (mysqli_query($koneksi, $sql)) {
    echo "Table 'projects' created successfully or already exists!<br>";
    
    // Check if there are any projects in the table
    $result = mysqli_query($koneksi, "SELECT COUNT(*) as count FROM projects");
    $row = mysqli_fetch_assoc($result);
    echo "Number of projects in database: " . $row['count'];
} else {
    echo "Error creating table: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>