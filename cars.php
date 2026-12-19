<?php
require 'config.php';
$pageTitle  = 'All New Cars';
$activePage = 'cars';

// ---- Filters ----
$q     = trim($_GET['q'] ?? '');
$brand = trim($_GET['brand'] ?? '');
$body  = trim($_GET['body'] ?? '');
$trans = trim($_GET['trans'] ?? '');
$fuel  = trim($_GET['fuel'] ?? '');
$max   = (int)($_GET['max'] ?? 0);
$sort  = $_GET['sort'] ?? 'new';

$where  = [];
$params = [];
if ($q !== '') {
    $where[] = "(brand LIKE ? OR model LIKE ? OR variant LIKE ?)";
    $like = "%$q%";
    array_push($params, $like, $like, $like);
}
if ($brand !== '') { $where[] = "brand = ?";        $params[] = $brand; }
if ($body  !== '') { $where[] = "body_type = ?";    $params[] = $body; }
if ($trans !== '') { $where[] = "transmission = ?"; $params[] = $trans; }
if ($fuel  !== '') { $where[] = "fuel = ?";         $params[] = $fuel; }
if ($max > 0)      { $where[] = "price <= ?";       $params[] = $max; }

$orderBy = [
    'new'        => 'created_at DESC',
    'price_low'  => 'price ASC',
    'price_high' => 'price DESC',
    'name'       => 'brand ASC, model ASC',
][$sort] ?? 'created_at DESC';

$sql = "SELECT * FROM cars" . ($where ? " WHERE " . implode(' AND ', $where) : '') . " ORDER BY $orderBy";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll();

$brands = $pdo->query("SELECT DISTINCT brand FROM cars ORDER BY brand")->fetchAll(PDO::FETCH_COLUMN);
$bodies = $pdo->query("SELECT DISTINCT body_type FROM cars ORDER BY body_type")->fetchAll(PDO::FETCH_COLUMN);
$fuels  = $pdo->query("SELECT DISTINCT fuel FROM cars ORDER BY fuel")->fetchAll(PDO::FETCH_COLUMN);

function sel($a, $b) { return (string)$a === (string)$b ? 'selected' : ''; }

require 'includes/header.php';
?>

<section class="page-head">
    <div class="container">
        <h1>New Cars Stock</h1>
        <p class="mb-0">Brand new gaariyan — dekhein, compare karein aur online book karein.</p>
    </div>
</section>

<section class="section pt-4">
    <div class="container">
        <div class="row g-4">
            <!-- Filters -->
            <div class="col-lg-3">
                <form method="get" class="filter-box">
                    <h6 class="mb-3"><i class="bi bi-funnel"></i> Filter Cars</h6>
                    <div class="mb-3">
                        <input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Search e.g. Corolla">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Brand</label>
                        <select name="brand" class="form-select">
                            <option value="">All Brands</option>
                            <?php foreach ($brands as $b): ?><option <?= sel($b, $brand) ?>><?= e($b) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Body Type</label>
                        <select name="body" class="form-select">
                            <option value="">Any</option>
                            <?php foreach ($bodies as $b): ?><option <?= sel($b, $body) ?>><?= e($b) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Transmission</label>
                        <select name="trans" class="form-select">
                            <option value="">Any</option>
                            <option <?= sel('Automatic', $trans) ?>>Automatic</option>
                            <option <?= sel('Manual', $trans) ?>>Manual</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fuel</label>
                        <select name="fuel" class="form-select">
                            <option value="">Any</option>
                            <?php foreach ($fuels as $f): ?><option <?= sel($f, $fuel) ?>><?= e($f) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Max Budget</label>
                        <select name="max" class="form-select">
                            <option value="">No Limit</option>
                            <?php foreach ([3500000, 5000000, 7500000, 10000000, 15000000, 20000000, 30000000] as $m): ?>
                                <option value="<?= $m ?>" <?= sel($m, $max) ?>><?= e(price_short($m)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <input type="hidden" name="sort" value="<?= e($sort) ?>">
                    <button class="btn btn-accent w-100">Apply Filters</button>
                    <a href="cars.php" class="btn btn-link w-100 mt-1 text-muted">Reset</a>
                </form>
            </div>

            <!-- Results -->
            <div class="col-lg-9">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <div class="text-muted"><b class="text-dark"><?= count($cars) ?></b> new cars found</div>
                    <form method="get" class="d-flex align-items-center gap-2">
                        <?php foreach (['q' => $q, 'brand' => $brand, 'body' => $body, 'trans' => $trans, 'fuel' => $fuel, 'max' => $max ?: ''] as $k => $v): ?>
                            <input type="hidden" name="<?= $k ?>" value="<?= e($v) ?>">
                        <?php endforeach; ?>
                        <label class="small text-muted text-nowrap">Sort by</label>
                        <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="new" <?= sel('new', $sort) ?>>Newest</option>
                            <option value="price_low" <?= sel('price_low', $sort) ?>>Price: Low to High</option>
                            <option value="price_high" <?= sel('price_high', $sort) ?>>Price: High to Low</option>
                            <option value="name" <?= sel('name', $sort) ?>>Name (A-Z)</option>
                        </select>
                    </form>
                </div>

                <div class="row g-4">
                    <?php foreach ($cars as $c): ?>
                        <div class="col-sm-6 col-xl-4"><?php include 'includes/car-card.php'; ?></div>
                    <?php endforeach; ?>
                </div>

                <?php if (!$cars): ?>
                    <div class="empty-box">
                        <i class="bi bi-car-front"></i>
                        <h5>Koi car nahi mili</h5>
                        <p class="text-muted">Filters change karein ya humein inquiry bhejein — hum aap ke liye car mangwa denge.</p>
                        <a href="contact.php" class="btn btn-accent">Send Inquiry</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
