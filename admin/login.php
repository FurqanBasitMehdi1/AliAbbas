<?php
require_once __DIR__ . '/../config.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    if (!csrf_ok()) {
        $error = 'Form expire ho gaya, dobara try karein.';
    } else {
        $st = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $st->execute([$user]);
        $admin = $st->fetch();
        if ($admin && password_verify($pass, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            header('Location: index.php');
            exit;
        }
        $error = 'Username ya password ghalat hai.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | <?= e(SITE_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="assets/admin.css" rel="stylesheet">
</head>
<body>
<div class="login-page">
    <form method="post" class="login-box">
        <div class="text-center mb-4">
            <span class="brand-icon mx-auto mb-2"><i class="bi bi-car-front-fill"></i></span>
            <h4 class="fw-bold mb-0">Ali &amp; Basit</h4>
            <small class="text-muted">Admin Panel Login</small>
        </div>
        <?php if ($error): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label small">Username</label>
            <input class="form-control" name="username" required autofocus>
        </div>
        <div class="mb-4">
            <label class="form-label small">Password</label>
            <input class="form-control" type="password" name="password" required>
        </div>
        <button class="btn btn-accent w-100 btn-lg">Login</button>
        <a href="../index.php" class="d-block text-center small text-muted mt-3">&larr; Back to website</a>
    </form>
</div>
</body>
</html>
