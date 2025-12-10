<?php
include '../koneksi.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM admins WHERE username = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($admin = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Username atau password salah.';
        }
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-container { background: #222; padding: 40px; border-radius: 10px; width: 350px; text-align: center; position: relative; }
        .login-container h1 { margin-bottom: 20px; color: var(--light-purple); }
        .login-container input { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid var(--dark-purple); background: #333; color: white; }
        .login-container button { width: 100%; padding: 10px; border: none; border-radius: 5px; background: var(--dark-purple); color: white; cursor: pointer; }
        .login-container .error { color: #ff8a8a; margin-top: 15px; }
        .back-to-site { 
            position: absolute; 
            top: 15px; 
            left: 15px; 
            color: var(--dusty-purple); 
            font-size: 1.2rem; 
            text-decoration: none; 
        }
        .back-to-site:hover { color: var(--light-purple); }
    </style>
</head>
<body>
    <div class="login-container">
        <a href="../" class="back-to-site" title="Kembali ke Website">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1>Admin Login</h1>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
            <?php if($error): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>
