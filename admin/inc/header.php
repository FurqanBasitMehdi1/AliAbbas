<?php
$adminPage   = $adminPage ?? '';
$newOrders   = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Pending'")->fetchColumn();
$newMessages = (int)$pdo->query("SELECT COUNT(*) FROM messages WHERE is_read = 0")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Admin') ?> | Admin - <?= e(SITE_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="assets/admin.css" rel="stylesheet">
</head>
<body class="admin-body">

<nav class="navbar navbar-dark main-nav d-lg-none">
    <div class="container-fluid">
        <span class="brand"><span class="brand-icon"><i class="bi bi-car-front-fill"></i></span> Admin</span>
        <button class="navbar-toggler" data-bs-toggle="offcanvas" data-bs-target="#sidebar"><span class="navbar-toggler-icon"></span></button>
    </div>
</nav>

<div class="admin-wrap">
    <aside class="offcanvas-lg offcanvas-start admin-sidebar" id="sidebar" tabindex="-1">
        <div class="p-3">
            <a class="brand mb-4" href="index.php">
                <span class="brand-icon"><i class="bi bi-car-front-fill"></i></span>
                <span>Ali &amp; Basit<small>Admin Panel</small></span>
            </a>
            <ul class="nav flex-column admin-menu">
                <li><a class="<?= $adminPage === 'dash' ? 'active' : '' ?>" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li><a class="<?= $adminPage === 'cars' ? 'active' : '' ?>" href="cars.php"><i class="bi bi-car-front"></i> New Cars Stock</a></li>
                <li><a class="<?= $adminPage === 'add' ? 'active' : '' ?>" href="car-form.php"><i class="bi bi-plus-circle"></i> Add New Car</a></li>
                <li><a class="<?= $adminPage === 'orders' ? 'active' : '' ?>" href="orders.php"><i class="bi bi-bag-check"></i> Bookings <?php if ($newOrders): ?><span class="badge bg-danger ms-auto"><?= $newOrders ?></span><?php endif; ?></a></li>
                <li><a class="<?= $adminPage === 'messages' ? 'active' : '' ?>" href="messages.php"><i class="bi bi-envelope"></i> Messages <?php if ($newMessages): ?><span class="badge bg-danger ms-auto"><?= $newMessages ?></span><?php endif; ?></a></li>
                <li><a class="<?= $adminPage === 'password' ? 'active' : '' ?>" href="password.php"><i class="bi bi-key"></i> Change Password</a></li>
                <li><a href="../index.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i> View Website</a></li>
                <li><a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
        </div>
    </aside>

    <main class="admin-main">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0 fw-semibold"><?= e($pageTitle ?? '') ?></h4>
            <span class="small text-muted"><i class="bi bi-person-circle"></i> <?= e($_SESSION['admin_name'] ?? '') ?></span>
        </div>
        <?= flash() ?>
