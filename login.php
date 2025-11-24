<?php
include 'fungsi.php';
 
if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
 
    $user = $koneksi->query("SELECT * FROM users WHERE username = '$username'")->fetch_assoc();
     
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        header("Location: index.php");
        exit();
    }
    $error = "Login gagal! Username atau password salah.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Inventaris</title>
    <link rel="stylesheet" href="assets/p.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <h2 class="login-title">LOGIN SISTEM INVENTARIS</h2>

            <?php if (isset($error)): ?>
                <div class="error-message"><?= $error ?></div>
            <?php endif; ?>

            <form method="post" class="login-form">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
                </div>
                
                <button type="submit" class="btn btn-block">Login</button>
            </form>
        </div>
    </div>
</body>
</html>