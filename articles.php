<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles - Refiana Enindya</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <section class="content-section">
            <h1>My Articles</h1>
            
            <div class="article-grid">
                <?php
                $query = "SELECT * FROM articles ORDER BY created_at DESC";
                $result = mysqli_query($koneksi, $query);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="article-card">';
                        if (!empty($row['image'])) {
                            echo '<img src="uploads/' . htmlspecialchars($row['image']) . '" alt="Article Image">';
                        }
                        echo '<div class="article-card-content">';
                        echo '<h3>' . htmlspecialchars($row['title']) . '</h3>';
                        echo '<p>' . substr(strip_tags($row['content']), 0, 100) . '...</p>';
                        echo '<a href="article_detail.php?id=' . $row['id'] . '" class="read-more">Read More</a>';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>Belum ada artikel yang dipublikasikan.</p>';
                }
                ?>
            </div>
        </section>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>
