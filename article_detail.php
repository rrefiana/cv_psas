<?php include 'koneksi.php'; 
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: articles.php");
    exit();
}
$id = $_GET['id'];
$query = "SELECT * FROM articles WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$article = mysqli_fetch_assoc($result);

if (!$article) {
    header("Location: articles.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($article['title']); ?> - Refiana Enindya</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .article-full-content img { max-width: 100%; height: auto; border-radius: 10px; margin: 20px 0; }
        .article-full-content { color: var(--text-grey); line-height: 1.8; }
        .article-full-content h1, .article-full-content h2, .article-full-content h3 { color: var(--light-purple); }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <section class="content-section">
            <h1><?php echo htmlspecialchars($article['title']); ?></h1>
            <small>Dipublikasikan pada: <?php echo date('d F Y', strtotime($article['created_at'])); ?></small>
            <hr style="margin: 20px 0; border-color: var(--dark-purple);">
            
            <?php if (!empty($article['image'])): ?>
                <img src="uploads/<?php echo htmlspecialchars($article['image']); ?>" alt="Article Image" style="max-width: 50%; margin-bottom: 20px; border-radius: 10px;">
            <?php endif; ?>

            <div class="article-full-content">
                <?php echo $article['content']; ?>
            </div>

            <br><br>
            <a href="articles.php" style="color: var(--dusty-purple);"> &laquo; Kembali ke Daftar Artikel</a>
        </section>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>
