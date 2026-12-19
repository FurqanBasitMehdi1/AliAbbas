<?php
require 'inc/auth.php';
$pageTitle = 'Customer Bookings';
$adminPage = 'orders';

$statuses = ['Pending', 'Confirmed', 'Delivered', 'Cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $oid = (int)($_POST['order_id'] ?? 0);

    if (isset($_POST['delete'])) {
        $pdo->prepare("DELETE FROM orders WHERE id = ?")->execute([$oid]);
        flash('Booking delete ho gayi.');
    } elseif (in_array($_POST['status'] ?? '', $statuses, true)) {
        $new = $_POST['status'];
        $st  = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $st->execute([$oid]);
        $order = $st->fetch();

        if ($order && $order['status'] !== $new) {
            $pdo->beginTransaction();
            // Delivered hone par stock 1 kam, Delivered se wapas hatne par 1 wapas
            if ($order['car_id']) {
                if ($new === 'Delivered') {
                    $pdo->prepare("UPDATE cars SET stock = GREATEST(stock - 1, 0) WHERE id = ?")->execute([$order['car_id']]);
                } elseif ($order['status'] === 'Delivered') {
                    $pdo->prepare("UPDATE cars SET stock = stock + 1 WHERE id = ?")->execute([$order['car_id']]);
                }
            }
            $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$new, $oid]);
            $pdo->commit();
            flash('Booking status "' . $new . '" ho gaya.' . ($new === 'Delivered' ? ' Stock se 1 car kam kar di gayi.' : ''));
        }
    }
    header('Location: orders.php' . (isset($_GET['status']) ? '?status=' . urlencode($_GET['status']) : ''));
    exit;
}

$filter = $_GET['status'] ?? '';
if (in_array($filter, $statuses, true)) {
    $st = $pdo->prepare("SELECT * FROM orders WHERE status = ? ORDER BY created_at DESC, id DESC");
    $st->execute([$filter]);
} else {
    $filter = '';
    $st = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC, id DESC");
}
$orders = $st->fetchAll();

require 'inc/header.php';
?>
<div class="panel">
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="orders.php" class="btn btn-sm <?= $filter === '' ? 'btn-dark' : 'btn-outline-dark' ?>">All</a>
        <?php foreach ($statuses as $s): ?>
            <a href="orders.php?status=<?= $s ?>" class="btn btn-sm <?= $filter === $s ? 'btn-dark' : 'btn-outline-dark' ?>"><?= $s ?></a>
        <?php endforeach; ?>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Booking</th><th>Customer</th><th>Car</th><th>Payment</th><th>Message</th><th style="width:200px">Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td><b>AB-<?= str_pad($o['id'], 5, '0', STR_PAD_LEFT) ?></b><br><small class="text-muted"><?= e(date('d M Y, h:i A', strtotime($o['created_at']))) ?></small></td>
                    <td>
                        <?= e($o['name']) ?><br>
                        <small><a href="tel:<?= e($o['phone']) ?>"><?= e($o['phone']) ?></a></small>
                        <?php if ($o['email']): ?><br><small class="text-muted"><?= e($o['email']) ?></small><?php endif; ?>
                        <br><small class="text-muted"><i class="bi bi-geo-alt"></i> <?= e($o['city']) ?></small>
                    </td>
                    <td><?= e($o['car_name']) ?><br><small class="text-muted"><?= e(price($o['price'])) ?><?= $o['color'] ? ' &bull; ' . e($o['color']) : '' ?></small></td>
                    <td><?= e($o['payment_method']) ?></td>
                    <td class="small" style="max-width:220px"><?= nl2br(e($o['message'])) ?></td>
                    <td>
                        <form method="post" class="d-flex gap-1">
                            <?= csrf_field() ?>
                            <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <?php foreach ($statuses as $s): ?><option <?= $o['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
                            </select>
                        </form>
                        <div class="mt-1"><?= status_badge($o['status']) ?></div>
                    </td>
                    <td>
                        <form method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                            <button name="delete" value="1" class="btn btn-sm btn-outline-danger" data-confirm="Yeh booking delete karein?"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$orders): ?><tr><td colspan="7" class="text-center text-muted py-4">Koi booking nahi.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require 'inc/footer.php'; ?>
