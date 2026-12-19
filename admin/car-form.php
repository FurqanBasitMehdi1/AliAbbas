<?php
require 'inc/auth.php';

$id     = (int)($_GET['id'] ?? 0);
$isEdit = $id > 0;
$pageTitle = $isEdit ? 'Edit Car' : 'Add New Car';
$adminPage = $isEdit ? 'cars' : 'add';

$car = [
    'brand' => '', 'model' => '', 'variant' => '', 'year' => date('Y'), 'price' => '',
    'body_type' => 'Sedan', 'fuel' => 'Petrol', 'transmission' => 'Automatic', 'engine_cc' => '',
    'seats' => 5, 'mileage' => '', 'colors' => '', 'stock' => 1, 'image' => '',
    'description' => '', 'features' => '', 'featured' => 0,
];

if ($isEdit) {
    $st = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) {
        flash('Car nahi mili.', 'danger');
        header('Location: cars.php');
        exit;
    }
    $car = $row;
}

$bodyTypes = ['Sedan', 'SUV', 'Hatchback', 'Crossover', 'Pickup', 'Van'];
$fuelTypes = ['Petrol', 'Diesel', 'Hybrid', 'Electric'];
$transTypes = ['Automatic', 'Manual'];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = ['brand', 'model', 'variant', 'body_type', 'fuel', 'transmission', 'mileage', 'colors', 'description', 'features'];
    foreach ($text as $f) {
        $car[$f] = trim($_POST[$f] ?? '');
    }
    $car['year']      = (int)($_POST['year'] ?? 0);
    $car['price']     = (int)preg_replace('/[^0-9]/', '', $_POST['price'] ?? '');
    $car['engine_cc'] = (int)($_POST['engine_cc'] ?? 0);
    $car['seats']     = (int)($_POST['seats'] ?? 5);
    $car['stock']     = max(0, (int)($_POST['stock'] ?? 0));
    $car['featured']  = isset($_POST['featured']) ? 1 : 0;

    if (!csrf_ok())                    $errors[] = 'Form expire ho gaya, dobara try karein.';
    if ($car['brand'] === '')          $errors[] = 'Brand likhein.';
    if ($car['model'] === '')          $errors[] = 'Model likhein.';
    if ($car['year'] < 2000 || $car['year'] > (int)date('Y') + 2) $errors[] = 'Model year sahi likhein.';
    if ($car['price'] <= 0)            $errors[] = 'Price likhein.';
    if (!in_array($car['body_type'], $bodyTypes, true))  $car['body_type'] = 'Sedan';
    if (!in_array($car['fuel'], $fuelTypes, true))       $car['fuel'] = 'Petrol';
    if (!in_array($car['transmission'], $transTypes, true)) $car['transmission'] = 'Automatic';

    // ---- Image upload ----
    $newImage = null;
    if (!empty($_FILES['image']['name'])) {
        $file = $_FILES['image'];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Image upload nahi hui (shayad size zyada hai).';
        } elseif (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $errors[] = 'Sirf JPG, PNG ya WEBP image upload karein.';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Image 5MB se choti honi chahiye.';
        } elseif (@getimagesize($file['tmp_name']) === false) {
            $errors[] = 'Yeh sahi image file nahi hai.';
        } elseif (!$errors) {
            $name = 'car_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/' . $name)) {
                $newImage = 'uploads/' . $name;
            } else {
                $errors[] = 'Image save nahi hui. uploads folder ki permission check karein.';
            }
        }
    }

    if (!$errors) {
        if ($newImage) {
            // purani uploaded image delete
            if ($car['image'] && strpos($car['image'], 'uploads/') === 0 && is_file(__DIR__ . '/../' . $car['image'])) {
                unlink(__DIR__ . '/../' . $car['image']);
            }
            $car['image'] = $newImage;
        }

        $data = [
            $car['brand'], $car['model'], $car['variant'], $car['year'], $car['price'], $car['body_type'],
            $car['fuel'], $car['transmission'], $car['engine_cc'], $car['seats'], $car['mileage'], $car['colors'],
            $car['stock'], $car['image'], $car['description'], $car['features'], $car['featured'],
        ];

        if ($isEdit) {
            $data[] = $id;
            $pdo->prepare("UPDATE cars SET brand=?, model=?, variant=?, year=?, price=?, body_type=?, fuel=?, transmission=?,
                           engine_cc=?, seats=?, mileage=?, colors=?, stock=?, image=?, description=?, features=?, featured=?
                           WHERE id=?")->execute($data);
            flash('Car update ho gayi.');
        } else {
            $pdo->prepare("INSERT INTO cars (brand, model, variant, year, price, body_type, fuel, transmission,
                           engine_cc, seats, mileage, colors, stock, image, description, features, featured)
                           VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")->execute($data);
            flash('Nayi car add ho gayi.');
        }
        header('Location: cars.php');
        exit;
    }
}

function opt($list, $cur)
{
    $h = '';
    foreach ($list as $v) {
        $h .= '<option ' . ($v === $cur ? 'selected' : '') . '>' . e($v) . '</option>';
    }
    return $h;
}

require 'inc/header.php';
?>
<?php if ($errors): ?><div class="alert alert-danger"><?= implode('<br>', array_map('e', $errors)) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="panel">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Brand *</label><input class="form-control" name="brand" value="<?= e($car['brand']) ?>" placeholder="Toyota" required></div>
        <div class="col-md-4"><label class="form-label">Model *</label><input class="form-control" name="model" value="<?= e($car['model']) ?>" placeholder="Corolla" required></div>
        <div class="col-md-4"><label class="form-label">Variant</label><input class="form-control" name="variant" value="<?= e($car['variant']) ?>" placeholder="Altis X 1.6"></div>

        <div class="col-md-3"><label class="form-label">Model Year *</label><input type="number" class="form-control" name="year" value="<?= e($car['year']) ?>" required></div>
        <div class="col-md-3"><label class="form-label">Price (PKR) *</label><input class="form-control" name="price" value="<?= e($car['price']) ?>" placeholder="6999000" required></div>
        <div class="col-md-3"><label class="form-label">Stock (kitni cars) *</label><input type="number" min="0" class="form-control" name="stock" value="<?= e($car['stock']) ?>"></div>
        <div class="col-md-3"><label class="form-label">Engine (cc)</label><input type="number" class="form-control" name="engine_cc" value="<?= e($car['engine_cc']) ?>" placeholder="1600"></div>

        <div class="col-md-3"><label class="form-label">Body Type</label><select class="form-select" name="body_type"><?= opt($bodyTypes, $car['body_type']) ?></select></div>
        <div class="col-md-3"><label class="form-label">Fuel</label><select class="form-select" name="fuel"><?= opt($fuelTypes, $car['fuel']) ?></select></div>
        <div class="col-md-3"><label class="form-label">Transmission</label><select class="form-select" name="transmission"><?= opt($transTypes, $car['transmission']) ?></select></div>
        <div class="col-md-3"><label class="form-label">Seats</label><input type="number" class="form-control" name="seats" value="<?= e($car['seats']) ?>"></div>

        <div class="col-md-4"><label class="form-label">Fuel Average</label><input class="form-control" name="mileage" value="<?= e($car['mileage']) ?>" placeholder="12-14 km/l"></div>
        <div class="col-md-8"><label class="form-label">Available Colors <small class="text-muted">(comma se alag)</small></label><input class="form-control" name="colors" value="<?= e($car['colors']) ?>" placeholder="White, Black, Silver"></div>

        <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"><?= e($car['description']) ?></textarea></div>
        <div class="col-12"><label class="form-label">Features <small class="text-muted">(comma se alag, e.g. Sunroof, Push Start)</small></label><textarea class="form-control" name="features" rows="2"><?= e($car['features']) ?></textarea></div>

        <div class="col-md-8">
            <label class="form-label">Car Image <small class="text-muted">(JPG/PNG/WEBP, max 5MB<?= $isEdit ? ' — khaali chhorein to purani image rahegi' : '' ?>)</small></label>
            <input type="file" class="form-control" name="image" id="imageInput" accept=".jpg,.jpeg,.png,.webp">
        </div>
        <div class="col-md-4">
            <img id="imagePreview" src="<?= e(car_img($car, '../')) ?>" class="img-fluid rounded border <?= $car['image'] ? '' : 'd-none' ?>" style="max-height:120px" alt="">
        </div>

        <div class="col-12">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="featured" id="featured" <?= $car['featured'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="featured">Home page par "Featured" dikhayein</label>
            </div>
        </div>

        <div class="col-12 d-flex gap-2">
            <button class="btn btn-accent px-4"><i class="bi bi-save"></i> <?= $isEdit ? 'Update Car' : 'Save Car' ?></button>
            <a href="cars.php" class="btn btn-light">Cancel</a>
        </div>
    </div>
</form>
<?php require 'inc/footer.php'; ?>
