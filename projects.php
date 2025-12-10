<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects - Refiana Enindya</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <section class="content-section">
            <h1>My Projects</h1>
            
            <div class="project-grid">
                <?php
                $query = "SELECT * FROM projects ORDER BY created_at DESC";
                $result = mysqli_query($koneksi, $query);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="project-card">';
                        if (!empty($row['image'])) {
                            echo '<img src="uploads/' . htmlspecialchars($row['image']) . '" alt="Project Image">';
                        }
                        echo '<div class="project-card-content">';
                        echo '<h3>' . htmlspecialchars($row['title']) . '</h3>';
                        echo '<p>' . htmlspecialchars(substr(strip_tags($row['description']), 0, 150)) . '...</p>';
                        
                        if (!empty($row['project_link'])) {
                            echo '<a href="' . htmlspecialchars($row['project_link']) . '" target="_blank" class="project-link">View Project</a>';
                        }
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>Belum ada proyek yang dipublikasikan.</p>';
                }
                ?>
            </div>
        </section>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>