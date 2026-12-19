<?php
require 'inc/auth.php';
$pageTitle = 'Contact Messages';
$adminPage = 'messages';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $mid = (int)($_POST['id'] ?? 0);
    if (isset($_POST['delete'])) {
        $pdo->prepare("DELETE FROM messages WHERE id = ?")->execute([$mid]);
        flash('Message delete ho gaya.');
    } elseif (isset($_POST['read'])) {
        $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ?")->execute([$mid]);
    }
    header('Location: messages.php');
    exit;
}

$messages = $pdo->query("SELECT * FROM messages ORDER BY is_read ASC, created_at DESC, id DESC")->fetchAll();
require 'inc/header.php';
?>
<div class="row g-3">
    <?php foreach ($messages as $m): ?>
        <div class="col-lg-6">
            <div class="panel h-100 <?= $m['is_read'] ? '' : 'border border-danger' ?>">
                <div class="d-flex justify-content-between">
                    <div>
                        <b><?= e($m['name']) ?></b> <?= $m['is_read'] ? '' : '<span class="badge bg-danger">New</span>' ?><br>
                        <small><a href="tel:<?= e($m['phone']) ?>"><?= e($m['phone']) ?></a><?= $m['email'] ? ' &bull; ' . e($m['email']) : '' ?></small>
                    </div>
                    <small class="text-muted"><?= e(date('d M Y, h:i A', strtotime($m['created_at']))) ?></small>
                </div>
                <div class="mt-2"><span class="badge text-bg-light"><?= e($m['subject']) ?></span></div>
                <p class="mt-2 mb-3 small"><?= nl2br(e($m['message'])) ?></p>
                <form method="post" class="d-flex gap-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                    <?php if (!$m['is_read']): ?><button name="read" value="1" class="btn btn-sm btn-outline-success"><i class="bi bi-check2"></i> Mark as read</button><?php endif; ?>
                    <a href="<?= e('https://wa.me/' . preg_replace('/^0/', '92', preg_replace('/[^0-9]/', '', $m['phone']))) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-success"><i class="bi bi-whatsapp"></i> Reply</a>
                    <button name="delete" value="1" class="btn btn-sm btn-outline-danger ms-auto" data-confirm="Yeh message delete karein?"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (!$messages): ?><div class="col-12"><div class="panel text-center text-muted py-5">Koi message nahi.</div></div><?php endif; ?>
</div>
<?php require 'inc/footer.php'; ?>
