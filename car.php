<?php
require 'config.php';

$id   = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$id]);
$car = $stmt->fetch();

if (!$car) {
    http_response_code(404);
    $pageTitle = 'Car Not Found';
    require 'includes/header.php';
    echo '<section class="section"><div class="container"><div class="empty-box"><i class="bi bi-exclamation-circle"></i><h5>Yeh car nahi mili</h5><a href="cars.php" class="btn btn-accent">Back to Cars</a></div></div></section>';
    require 'includes/footer.php';
    exit;
}

// ---- Booking form submit ----
$errors  = [];
$success = false;
$old     = ['name' => '', 'phone' => '', 'email' => '', 'city' => '', 'payment' => 'Full Cash', 'color' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $v) {
        $old[$k] = trim($_POST[$k] ?? '');
    }
    if (!csrf_ok())                                        $errors[] = 'Form expire ho gaya, dobara try karein.';
    if (mb_strlen($old['name']) < 3)                       $errors[] = 'Apna poora naam likhein.';
    if (!preg_match('/^[0-9+\-\s]{10,15}$/', $old['phone'])) $errors[] = 'Sahi phone number likhein (e.g. 03001234567).';
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email sahi nahi hai.';
    if ($old['city'] === '')                               $errors[] = 'City likhein.';
    if (!in_array($old['payment'], ['Full Cash', 'Bank Leasing'], true)) $old['payment'] = 'Full Cash';
    if ((int)$car['stock'] <= 0)                           $errors[] = 'Yeh car abhi stock mein nahi hai. Contact page se inquiry bhejein.';

    if (!$errors) {
        $ins = $pdo->prepare("INSERT INTO orders (car_id, car_name, price, name, phone, email, city, color, payment_method, message)
                              VALUES (?,?,?,?,?,?,?,?,?,?)");
        $ins->execute([
            $car['id'], car_title($car), $car['price'],
            $old['name'], $old['phone'], $old['email'], $old['city'],
            $old['color'], $old['payment'], $old['message'],
        ]);
        $success  = true;
        $orderNo  = 'AB-' . str_pad($pdo->lastInsertId(), 5, '0', STR_PAD_LEFT);
        $old      = array_map(fn() => '', $old);
        $old['payment'] = 'Full Cash';
    }
}

$features = array_filter(array_map('trim', explode(',', (string)$car['features'])));
$colors   = array_filter(array_map('trim', explode(',', (string)$car['colors'])));

$rel = $pdo->prepare("SELECT * FROM cars WHERE id <> ? AND (body_type = ? OR brand = ?) ORDER BY RAND() LIMIT 3");
$rel->execute([$car['id'], $car['body_type'], $car['brand']]);
$related = $rel->fetchAll();

$pageTitle  = car_title($car) . ' ' . $car['year'];
$activePage = 'cars';
require 'includes/header.php';
?>

<section class="page-head small-head">
    <div class="container">
        <nav class="small"><a href="index.php">Home</a> / <a href="cars.php">New Cars</a> / <span><?= e(car_title($car)) ?></span></nav>
    </div>
</section>

<section class="section pt-4">
    <div class="container">
        <div class="row g-4">
            <!-- Left: image + details -->
            <div class="col-lg-8">
                <div class="detail-img">
                    <img src="<?= e(car_img($car)) ?>" alt="<?= e(car_title($car)) ?>">
                    <span class="badge-body"><?= e($car['body_type']) ?></span>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mt-4">
                    <div>
                        <div class="text-muted"><?= e($car['brand']) ?> &bull; <?= (int)$car['year'] ?> Model &bull; Brand New (0 KM)</div>
                        <h1 class="detail-title"><?= e($car['model'] . ' ' . $car['variant']) ?></h1>
                    </div>
                    <div class="text-lg-end">
                        <div class="detail-price"><?= e(price($car['price'])) ?></div>
                        <div class="text-muted small"><?= e(price_short($car['price'])) ?> &bull; Ex-showroom price</div>
                    </div>
                </div>

                <div class="row g-3 mt-2 spec-grid">
                    <div class="col-6 col-md-3"><div class="spec"><i class="bi bi-speedometer2"></i><small>Engine</small><b><?= (int)$car['engine_cc'] ?> cc</b></div></div>
                    <div class="col-6 col-md-3"><div class="spec"><i class="bi bi-gear"></i><small>Transmission</small><b><?= e($car['transmission']) ?></b></div></div>
                    <div class="col-6 col-md-3"><div class="spec"><i class="bi bi-fuel-pump"></i><small>Fuel</small><b><?= e($car['fuel']) ?></b></div></div>
                    <div class="col-6 col-md-3"><div class="spec"><i class="bi bi-people"></i><small>Seats</small><b><?= (int)$car['seats'] ?></b></div></div>
                </div>

                <div class="box mt-4">
                    <h5>Overview</h5>
                    <p class="mb-0 text-secondary"><?= nl2br(e($car['description'])) ?></p>
                </div>

                <div class="box mt-4">
                    <h5>Specifications</h5>
                    <table class="table spec-table mb-0">
                        <tr><th>Brand</th><td><?= e($car['brand']) ?></td><th>Model</th><td><?= e($car['model']) ?></td></tr>
                        <tr><th>Variant</th><td><?= e($car['variant']) ?></td><th>Model Year</th><td><?= (int)$car['year'] ?></td></tr>
                        <tr><th>Body Type</th><td><?= e($car['body_type']) ?></td><th>Engine</th><td><?= (int)$car['engine_cc'] ?> cc</td></tr>
                        <tr><th>Transmission</th><td><?= e($car['transmission']) ?></td><th>Fuel</th><td><?= e($car['fuel']) ?></td></tr>
                        <tr><th>Fuel Average</th><td><?= e($car['mileage'] ?: '-') ?></td><th>Seating</th><td><?= (int)$car['seats'] ?> persons</td></tr>
                        <tr><th>Condition</th><td>Brand New (0 KM)</td><th>Stock</th><td><?= (int)$car['stock'] > 0 ? (int)$car['stock'] . ' available' : '<span class="text-danger">Out of stock</span>' ?></td></tr>
                    </table>
                </div>

                <?php if ($colors): ?>
                <div class="box mt-4">
                    <h5>Available Colors</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($colors as $col): ?><span class="color-chip"><?= e($col) ?></span><?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($features): ?>
                <div class="box mt-4">
                    <h5>Key Features</h5>
                    <div class="row">
                        <?php foreach ($features as $f): ?>
                            <div class="col-sm-6 mb-2"><i class="bi bi-check-circle-fill text-success"></i> <?= e($f) ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- EMI calculator -->
                <div class="box mt-4" id="emi" data-price="<?= (float)$car['price'] ?>">
                    <h5><i class="bi bi-calculator"></i> Bank Leasing Calculator <small class="text-muted fw-normal">(andaza)</small></h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Down Payment: <b id="dpLabel">30%</b></label>
                            <input type="range" class="form-range" id="dp" min="20" max="80" step="5" value="30">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tenure</label>
                            <select class="form-select" id="years">
                                <option value="1">1 Year</option><option value="2">2 Years</option><option value="3" selected>3 Years</option>
                                <option value="4">4 Years</option><option value="5">5 Years</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Markup Rate (%/year)</label>
                            <input type="number" class="form-control" id="rate" value="16" min="0" max="50" step="0.5">
                        </div>
                    </div>
                    <div class="row g-3 mt-1 text-center emi-result">
                        <div class="col-4"><small>Down Payment</small><b id="dpAmt">-</b></div>
                        <div class="col-4"><small>Loan Amount</small><b id="loanAmt">-</b></div>
                        <div class="col-4"><small>Monthly Installment</small><b id="monthly" class="text-accent">-</b></div>
                    </div>
                    <p class="small text-muted mt-2 mb-0">* Yeh sirf andaza hai. Asal installment bank ki policy par depend karti hai.</p>
                </div>
            </div>

            <!-- Right: booking form -->
            <div class="col-lg-4">
                <div class="booking-box sticky-lg-top" id="book">
                    <h5 class="mb-1"><i class="bi bi-bag-check"></i> Book This Car</h5>
                    <p class="small text-muted">Form bharein — hamari sales team 24 ghante mein aap se rabta karegi.</p>

                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <b>Shukriya! Aap ki booking request mil gayi.</b><br>
                            Booking No: <b><?= e($orderNo) ?></b><br>
                            Hamari team jald aap ko call karegi.
                        </div>
                    <?php endif; ?>
                    <?php if ($errors): ?>
                        <div class="alert alert-danger small mb-3"><?= implode('<br>', array_map('e', $errors)) ?></div>
                    <?php endif; ?>

                    <?php if ((int)$car['stock'] > 0): ?>
                    <form method="post" action="car.php?id=<?= (int)$car['id'] ?>#book" novalidate>
                        <?= csrf_field() ?>
                        <div class="mb-2"><input class="form-control" name="name" placeholder="Full Name *" value="<?= e($old['name']) ?>" required></div>
                        <div class="mb-2"><input class="form-control" name="phone" placeholder="Phone * (03XX XXXXXXX)" value="<?= e($old['phone']) ?>" required></div>
                        <div class="mb-2"><input class="form-control" type="email" name="email" placeholder="Email (optional)" value="<?= e($old['email']) ?>"></div>
                        <div class="mb-2"><input class="form-control" name="city" placeholder="City *" value="<?= e($old['city']) ?>" required></div>
                        <?php if ($colors): ?>
                        <div class="mb-2">
                            <select class="form-select" name="color">
                                <option value="">Preferred Color</option>
                                <?php foreach ($colors as $col): ?><option <?= $old['color'] === $col ? 'selected' : '' ?>><?= e($col) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>
                        <div class="mb-2">
                            <label class="form-label small mb-1">Payment Method</label>
                            <div class="d-flex gap-3">
                                <label class="form-check"><input class="form-check-input" type="radio" name="payment" value="Full Cash" <?= $old['payment'] !== 'Bank Leasing' ? 'checked' : '' ?>> <span class="form-check-label">Full Cash</span></label>
                                <label class="form-check"><input class="form-check-input" type="radio" name="payment" value="Bank Leasing" <?= $old['payment'] === 'Bank Leasing' ? 'checked' : '' ?>> <span class="form-check-label">Bank Leasing</span></label>
                            </div>
                        </div>
                        <div class="mb-3"><textarea class="form-control" name="message" rows="3" placeholder="Koi sawal ya message (optional)"><?= e($old['message']) ?></textarea></div>
                        <button class="btn btn-accent w-100 btn-lg">Submit Booking</button>
                    </form>
                    <?php else: ?>
                        <div class="alert alert-warning">Yeh car abhi <b>out of stock</b> hai. Nayi shipment ke liye inquiry bhejein.</div>
                        <a href="contact.php" class="btn btn-dark w-100">Send Inquiry</a>
                    <?php endif; ?>

                    <a href="<?= e(wa_link('Assalam o Alaikum, mujhe ' . car_title($car) . ' ' . $car['year'] . ' ke baare mein maloomat chahiye.')) ?>" target="_blank" rel="noopener" class="btn btn-success w-100 mt-2"><i class="bi bi-whatsapp"></i> Ask on WhatsApp</a>
                    <a href="tel:<?= e(preg_replace('/\s+/', '', SITE_PHONE)) ?>" class="btn btn-outline-dark w-100 mt-2"><i class="bi bi-telephone"></i> <?= e(SITE_PHONE) ?></a>
                </div>
            </div>
        </div>

        <?php if ($related): ?>
        <div class="mt-5">
            <h3 class="section-title h4 mb-4">You May Also Like</h3>
            <div class="row g-4">
                <?php foreach ($related as $c): ?>
                    <div class="col-sm-6 col-lg-4"><?php include 'includes/car-card.php'; ?></div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
