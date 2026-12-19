<?php
require 'inc/auth.php';
$pageTitle = 'New Cars Stock';
$adminPage = 'cars';

// ---- Delete car (POST) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (csrf_ok()) {
        $id = (int)$_POST['delete_id'];
        $st = $pdo->prepare("SELECT image FROM cars WHERE id = ?");
        $st->execute([$id]);
        $img = $st->fetchColumn();
        $pdo->prepare("DELETE FROM cars WHERE id = ?")->execute([$id]);
        // Sirf uploaded image delete karein (sample images nahi)
        if ($img && strpos($img, 'uploads/') === 0 && is_file(__DIR__ . '/../' . $img)) {
            unlink(__DIR__ . '/../' . $img);
        }
        flash('Car delete ho gayi.');
    }
    header('Location: cars.php');
    exit;
}

// ---- Quick stock update ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['stock_id'])) {
    if (csrf_ok()) {
        $pdo->prepare("UPDATE cars SET stock = ? WHERE id = ?")->execute([max(0, (int)$_POST['stock']), (int)$_POST['stock_id']]);
        flash('Stock update ho gaya.');
    }
    header('Location: cars.php');
    exit;
}

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $st = $pdo->prepare("SELECT * FROM cars WHERE brand LIKE ? OR model LIKE ? OR variant LIKE ? ORDER BY created_at DESC");
    $st->execute(["%$q%", "%$q%", "%$q%"]);
} else {
    $st = $pdo->query("SELECT * FROM cars ORDER BY created_at DESC, id DESC");
}
$cars = $st->fetchAll();

require 'inc/header.php';
?>
<div class="panel">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex gap-2" method="get">
            <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Search car...">
            <button class="btn btn-dark"><i class="bi bi-search"></i></button>
        </form>
        <a href="car-form.php" class="btn btn-accent"><i class="bi bi-plus-circle"></i> Add New Car</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Image</th><th>Car</th><th>Price</th><th>Type</th><th style="width:170px">Stock</th><th>Featured</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($cars as $c): ?>
                <tr>
                    <td><img src="<?= e(car_img($c, '../')) ?>" class="thumb" alt=""></td>
                    <td><b><?= e(car_title($c)) ?></b><br><small class="text-muted"><?= (int)$c['year'] ?> &bull; <?= (int)$c['engine_cc'] ?>cc &bull; <?= e($c['transmission']) ?></small></td>
                    <td><?= e(price($c['price'])) ?></td>
                    <td><?= e($c['body_type']) ?></td>
                    <td>
                        <form method="post" class="d-flex gap-1">
                            <?= csrf_field() ?>
                            <input type="hidden" name="stock_id" value="<?= (int)$c['id'] ?>">
                            <input type="number" name="stock" min="0" value="<?= (int)$c['stock'] ?>" class="form-control form-control-sm" style="width:70px">
                            <button class="btn btn-sm btn-outline-dark" title="Save"><i class="bi bi-check-lg"></i></button>
                        </form>
                    </td>
                    <td><?= $c['featured'] ? '<i class="bi bi-star-fill text-warning"></i>' : '<i class="bi bi-star text-muted"></i>' ?></td>
                    <td class="text-end text-nowrap">
                        <a href="../car.php?id=<?= (int)$c['id'] ?>" target="_blank" class="btn btn-sm btn-light" title="View"><i class="bi bi-eye"></i></a>
                        <a href="car-form.php?id=<?= (int)$c['id'] ?>" class="btn btn-sm btn-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="delete_id" value="<?= (int)$c['id'] ?>">
                            <button class="btn btn-sm btn-danger" title="Delete" data-confirm="Kya aap waqai yeh car delete karna chahte hain?"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$cars): ?><tr><td colspan="7" class="text-center text-muted py-4">Koi car nahi mili.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require 'inc/footer.php'; ?>
