<?php
include '../koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

$article = ['id' => '', 'title' => '', 'content' => '', 'image' => ''];
$page_title = "Add New Article";

if (isset($_GET['id'])) {
    $page_title = "Edit Article";
    $id = $_GET['id'];
    $query = "SELECT * FROM articles WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $article = mysqli_fetch_assoc($result);
    if (!$article) {
        header("Location: dashboard.php");
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image_name = $_POST['current_image'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    if (empty($id)) { // Insert
        $query = "INSERT INTO articles (title, content, image) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "sss", $title, $content, $image_name);
    } else { // Update
        $query = "UPDATE articles SET title = ?, content = ?, image = ? WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "sssi", $title, $content, $image_name, $id);
    }
    
    if(mysqli_stmt_execute($stmt)){
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.tiny.cloud/1/dbpy0lrkxw4erbo4cqbdeed3g5248htl7vk1rm457ga9kmcd/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
      tinymce.init({
        selector: 'textarea#content',
        plugins: 'lists link image media table code help wordcount',
        toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | indent outdent | bullist numlist | code | table',
        height: 400
      });
    </script>
    <style>
        .main-content { margin-left: 0; width: 100%; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #444; background: #333; color: white; }
        .btn { padding: 10px 15px; border-radius: 5px; color: white; text-decoration: none; border: none; cursor: pointer; }
        .btn-primary { background-color: var(--dark-purple); }
        .btn-secondary { background-color: #6c757d; }
    </style>
</head>
<body>
    <div class="main-content">
        <section class="content-section">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h1><?php echo $page_title; ?></h1>
                <a href="../" class="btn btn-secondary" title="Kembali ke Website">
                    <i class="fas fa-arrow-left"></i> Ke Website
                </a>
            </div>
            <a href="dashboard.php">&laquo; Back to Dashboard</a>
            <hr style="margin: 20px 0; border-color: var(--dark-purple);">

            <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $article['id']; ?>">
                <input type="hidden" name="current_image" value="<?php echo $article['image']; ?>">
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($article['title']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="content">Content</label>
                    <textarea id="content" name="content"><?php echo htmlspecialchars($article['content']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="image">Image</label>
                    <input type="file" id="image" name="image">
                    <?php if($article['image']): ?>
                        <p>Current image: <?php echo $article['image']; ?></p>
                        <img src="../uploads/<?php echo $article['image']; ?>" width="150">
                    <?php endif; ?>
                </div>
                <button type="submit" class="btn btn-primary">Save Article</button>
            </form>
        </section>
    </div>
</body>
</html>
