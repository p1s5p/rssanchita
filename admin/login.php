<?php
session_start();
require_once '../config/db.php';
require_once '../config/security.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die('Security breach detected (CSRF). Session terminated.');
    }

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_user'] = $user['username'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid intelligence credentials.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sanchita — OS | Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background: #05070a;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 3rem;
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 32px;
            backdrop-filter: blur(20px);
        }
        .form-control {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.1);
            color: #fff;
            border-radius: 12px;
            padding: 0.8rem 1.2rem;
        }
        .form-control:focus {
            background: rgba(255,255,255,0.05);
            border-color: #00f5ff;
            color: #fff;
            box-shadow: 0 0 20px rgba(0,245,255,0.1);
        }
    </style>
</head>
<body>
    <div class="login-card fade-in">
        <div class="text-center mb-5">
            <h5 class="fw-bold tracking-widest text-uppercase" style="color: #00f5ff;">Sanchita — OS</h5>
            <p class="small text-muted">Authentication Required</p>
        </div>
        
        <?php if($error): ?>
            <div class="alert alert-danger bg-danger bg-opacity-10 border-0 small text-danger mb-4"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <?php csrf_input(); ?>
            <div class="mb-4">
                <label class="small text-muted text-uppercase fw-bold mb-2">Identifier</label>
                <input type="text" name="username" class="form-control" required autofocus>
            </div>
            <div class="mb-5">
                <label class="small text-muted text-uppercase fw-bold mb-2">Access Key</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-premium w-100">Initialize Session</button>
        </form>
    </div>
</body>
</html>
