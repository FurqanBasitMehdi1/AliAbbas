<?php /* Ek car ka card - $c variable chahiye */ ?>
<div class="car-card h-100">
    <a href="car.php?id=<?= (int)$c['id'] ?>" class="car-card-img">
        <img src="<?= e(car_img($c)) ?>" alt="<?= e(car_title($c)) ?>" loading="lazy">
        <span class="badge-body"><?= e($c['body_type']) ?></span>
        <?php if ((int)$c['stock'] <= 0): ?>
            <span class="badge-stock out">Out of Stock</span>
        <?php elseif ((int)$c['stock'] <= 2): ?>
            <span class="badge-stock low">Only <?= (int)$c['stock'] ?> left</span>
        <?php else: ?>
            <span class="badge-stock">In Stock</span>
        <?php endif; ?>
    </a>
    <div class="car-card-body">
        <div class="small text-muted"><?= e($c['brand']) ?> &bull; <?= (int)$c['year'] ?> Model</div>
        <h5 class="car-card-title"><a href="car.php?id=<?= (int)$c['id'] ?>"><?= e($c['model'] . ' ' . $c['variant']) ?></a></h5>
        <ul class="car-specs">
            <li><i class="bi bi-fuel-pump"></i> <?= e($c['fuel']) ?></li>
            <li><i class="bi bi-gear"></i> <?= e($c['transmission']) ?></li>
            <li><i class="bi bi-speedometer2"></i> <?= (int)$c['engine_cc'] ?> cc</li>
        </ul>
        <div class="d-flex justify-content-between align-items-end mt-auto">
            <div>
                <div class="car-price"><?= e(price($c['price'])) ?></div>
                <div class="small text-muted"><?= e(price_short($c['price'])) ?></div>
            </div>
            <a href="car.php?id=<?= (int)$c['id'] ?>" class="btn btn-dark btn-sm">View <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</div>
