<?php
$pageTitle  = $pageTitle ?? 'New Cars for Sale';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>
    <meta name="description" content="<?= e(SITE_NAME) ?> - Brand new cars at the best prices. Book your new car online.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- Top bar -->
<div class="topbar d-none d-md-block">
    <div class="container d-flex justify-content-between">
        <span><i class="bi bi-geo-alt-fill"></i> <?= e(SITE_ADDRESS) ?></span>
        <span>
            <i class="bi bi-clock-fill"></i> <?= e(SITE_TIMING) ?>
            <span class="mx-2">|</span>
            <i class="bi bi-telephone-fill"></i> <?= e(SITE_PHONE) ?>
        </span>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top main-nav">
    <div class="container">
        <a class="navbar-brand brand" href="index.php">
            <span class="brand-icon"><i class="bi bi-car-front-fill"></i></span>
            <span>Ali &amp; Basit<small>Car Showroom</small></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link <?= $activePage === 'cars' ? 'active' : '' ?>" href="cars.php">New Cars</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#how">How to Buy</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#about">About</a></li>
                <li class="nav-item"><a class="nav-link <?= $activePage === 'contact' ? 'active' : '' ?>" href="contact.php">Contact</a></li>
                <li class="nav-item ms-lg-2"><a class="btn btn-accent btn-sm px-3" href="cars.php"><i class="bi bi-bag-check"></i> Book a Car</a></li>
            </ul>
        </div>
    </div>
</nav>
