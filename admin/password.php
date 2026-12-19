<?php
require 'inc/auth.php';
$pageTitle = 'Change Password';
$adminPage = 'password';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cur  = $_POST['current'] ?? '';
    $new  = $_POST['new'] ?? '';
    $conf = $_POST['confirm'] ?? '';

    $st = $pdo->prepare("SELECT password FROM admins WHERE id = ?");
    $st->execute([$_SESSION['admin_id']]);
    $hash = $st->fetchColumn();

    if (!csrf_ok())                         $errors[] = 'Form expire ho gaya, dobara try karein.';
    if (!$hash || !password_verify($cur, $hash)) $errors[] = 'Purana password ghalat hai.';
    if (strlen($new) < 6)                   $errors[] = 'Naya password kam az kam 6 characters ka ho.';
    if ($new !== $conf)                     $errors[] = 'Naya password aur confirm password match nahi karte.';

    if (!$errors) {
        $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?")->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
        flash('Password change ho gaya.');
        header('Location: password.php');
        exit;
    }
}
require 'inc/header.php';
?>
<?php if ($errors): ?><div class="alert alert-danger"><?= implode('<br>', array_map('e', $errors)) ?></div><?php endif; ?>
<form method="post" class="panel" style="max-width:480px">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Current Password</label><input type="password" name="current" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">New Password</label><input type="password" name="new" class="form-control" required></div>
    <div class="mb-4"><label class="form-label">Confirm New Password</label><input type="password" name="confirm" class="form-control" required></div>
    <button class="btn btn-accent">Update Password</button>
</form>
<?php require 'inc/footer.php'; ?>
