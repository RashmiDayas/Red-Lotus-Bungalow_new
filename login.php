<?php
session_start();
require_once '../config/database.php';

 $error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Red Lotus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #0F0F0F; color: #D4AF37; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Montserrat', sans-serif; }
        .login-card { background: #1A1A1A; padding: 40px; border-radius: 10px; border: 1px solid #D4AF37; width: 100%; max-width: 400px; box-shadow: 0 0 20px rgba(212, 175, 55, 0.2); }
        .form-control { background: #2D2D2D; border: 1px solid #444; color: white; }
        .form-control:focus { background: #2D2D2D; color: white; border-color: #D4AF37; box-shadow: none; }
        .btn-gold { background: #D4AF37; color: #000; font-weight: bold; }
        .btn-gold:hover { background: #AA8C2C; color: #000; }
    </style>
</head>
<body>
    <div class="login-card">
        <h3 class="text-center mb-4 font-serif" style="font-size: 2rem;">Red Lotus Admin</h3>
        <?php if($error): ?>
            <div class="alert alert-danger bg-danger text-white border-0"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-gold w-100 py-2">LOGIN</button>
        </form>
        <p class="text-center mt-3 text-muted small">Default: admin / admin123</p>
    </div>
</body>
</html>