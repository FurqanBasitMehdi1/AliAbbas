<?php
require 'inc/auth.php';
$pageTitle = 'Dashboard';
$adminPage = 'dash';

$models    = (int)$pdo->query("SELECT COUNT(*) FROM cars")->fetchColumn();
$stock     = (int)$pdo->query("SELECT COALESCE(SUM(stock),0) FROM cars")->fetchColumn();
$pending   = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Pending'")->fetchColumn();
$delivered = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Delivered'")->fetchColumn();
$sales     = (int)$pdo->query("SELECT COALESCE(SUM(price),0) FROM orders WHERE status = 'Delivered'")->fetchColumn();
$latest    = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC, id DESC LIMIT 6")->fetchAll();
$lowStock  = $pdo->query("SELECT * FROM cars WHERE stock <= 2 ORDER BY stock ASC LIMIT 6")->fetchAll();

require 'inc/header.php';
?>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3"><div class="dash-card"><i class="bi bi-car-front" style="background:#0f1b2d"></i><div><b><?= $models ?></b><span>Car Models</span></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="dash-card"><i class="bi bi-box-seam" style="background:#2563eb"></i><div><b><?= $stock ?></b><span>Cars in Stock</span></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="dash-card"><i class="bi bi-hourglass-split" style="background:#f59e0b"></i><div><b><?= $pending ?></b><span>Pending Bookings</span></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="dash-card"><i class="bi bi-cash-stack" style="background:#16a34a"></i><div><b><?= $delivered ?></b><span>Sold &bull; <?= e(price_short($sales)) ?></span></div></div></div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="panel">
            <div class="d-flex justify-content-between mb-3"><h6 class="fw-semibold mb-0">Latest Bookings</h6><a href="orders.php" class="small">View all</a></div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>#</th><th>Customer</th><th>Car</th><th>Payment</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($latest as $o): ?>
                        <tr>
                            <td>AB-<?= str_pad($o['id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td><?= e($o['name']) ?><br><small class="text-muted"><?= e($o['phone']) ?></small></td>
                            <td><?= e($o['car_name']) ?></td>
                            <td><?= e($o['payment_method']) ?></td>
                            <td><?= status_badge($o['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$latest): ?><tr><td colspan="5" class="text-muted text-center py-4">Abhi koi booking nahi.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="panel">
            <h6 class="fw-semibold mb-3">Low Stock Alert</h6>
            <?php foreach ($lowStock as $c): ?>
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <span class="small"><?= e(car_title($c)) ?></span>
                    <span class="badge <?= $c['stock'] <= 0 ? 'text-bg-secondary' : 'text-bg-warning' ?>"><?= (int)$c['stock'] ?> left</span>
                </div>
            <?php endforeach; ?>
            <?php if (!$lowStock): ?><p class="text-muted small mb-0">Sab cars ka stock theek hai.</p><?php endif; ?>
            <a href="car-form.php" class="btn btn-accent w-100 mt-3"><i class="bi bi-plus-circle"></i> Add New Car</a>
        </div>
    </div>
</div>
<?php require 'inc/footer.php'; ?>
