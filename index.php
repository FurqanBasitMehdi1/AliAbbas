<?php
require 'config.php';
$pageTitle  = 'New Cars for Sale';
$activePage = 'home';

$featured = $pdo->query("SELECT * FROM cars WHERE featured = 1 ORDER BY created_at DESC LIMIT 6")->fetchAll();
if (!$featured) {
    $featured = $pdo->query("SELECT * FROM cars ORDER BY created_at DESC LIMIT 6")->fetchAll();
}
$brands     = $pdo->query("SELECT brand, COUNT(*) AS total FROM cars GROUP BY brand ORDER BY brand")->fetchAll();
$totalCars  = (int)$pdo->query("SELECT COALESCE(SUM(stock),0) FROM cars")->fetchColumn();
$totalModel = (int)$pdo->query("SELECT COUNT(*) FROM cars")->fetchColumn();
$happy      = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Delivered'")->fetchColumn();

require 'includes/header.php';
?>

<!-- HERO -->
<section class="hero">
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="hero-tag"><i class="bi bi-stars"></i> 100% Brand New Cars</span>
                <h1 class="hero-title">Apni <span>Nayi Gaari</span> Ab Online Book Karein</h1>
                <p class="hero-text">Ali &amp; Basit Car Showroom par har nayi car company warranty, original documents aur best market price ke saath. Ghar baithe car pasand karein, book karein, aur showroom se delivery lein.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="cars.php" class="btn btn-accent btn-lg"><i class="bi bi-car-front"></i> Browse New Cars</a>
                    <a href="<?= e(wa_link('Assalam o Alaikum, mujhe new car book karni hai.')) ?>" target="_blank" rel="noopener" class="btn btn-outline-light btn-lg"><i class="bi bi-whatsapp"></i> WhatsApp</a>
                </div>
            </div>
            <div class="col-lg-6">
                <!-- Quick search -->
                <form action="cars.php" method="get" class="search-box">
                    <h5 class="mb-3"><i class="bi bi-search"></i> Find Your New Car</h5>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label">Brand</label>
                            <select name="brand" class="form-select">
                                <option value="">All Brands</option>
                                <?php foreach ($brands as $b): ?>
                                    <option value="<?= e($b['brand']) ?>"><?= e($b['brand']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Body Type</label>
                            <select name="body" class="form-select">
                                <option value="">Any</option>
                                <option>Sedan</option>
                                <option>SUV</option>
                                <option>Hatchback</option>
                                <option>Crossover</option>
                                <option>Pickup</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Max Budget</label>
                            <select name="max" class="form-select">
                                <option value="">No Limit</option>
                                <option value="3500000">35 Lac</option>
                                <option value="5000000">50 Lac</option>
                                <option value="7500000">75 Lac</option>
                                <option value="10000000">1 Crore</option>
                                <option value="20000000">2 Crore</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Transmission</label>
                            <select name="trans" class="form-select">
                                <option value="">Any</option>
                                <option>Automatic</option>
                                <option>Manual</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-accent w-100 btn-lg">Search Cars</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="stats">
    <div class="container">
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3"><div class="stat"><b><?= $totalModel ?></b><span>Models Available</span></div></div>
            <div class="col-6 col-md-3"><div class="stat"><b><?= $totalCars ?></b><span>Cars in Stock</span></div></div>
            <div class="col-6 col-md-3"><div class="stat"><b><?= count($brands) ?></b><span>Top Brands</span></div></div>
            <div class="col-6 col-md-3"><div class="stat"><b><?= $happy ?>+</b><span>Cars Delivered</span></div></div>
        </div>
    </div>
</section>

<!-- FEATURED CARS -->
<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
            <div>
                <span class="section-tag">Latest Stock</span>
                <h2 class="section-title mb-0">Featured New Cars</h2>
            </div>
            <a href="cars.php" class="btn btn-outline-dark">View All Cars <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            <?php foreach ($featured as $c): ?>
                <div class="col-sm-6 col-lg-4"><?php include 'includes/car-card.php'; ?></div>
            <?php endforeach; ?>
            <?php if (!$featured): ?>
                <div class="col-12"><div class="alert alert-info">Abhi koi car stock mein nahi hai. Jald nayi gaariyan aa rahi hain!</div></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- BRANDS -->
<?php if ($brands): ?>
<section class="section bg-soft">
    <div class="container">
        <div class="text-center mb-4">
            <span class="section-tag">Shop by Brand</span>
            <h2 class="section-title">Our Brands</h2>
        </div>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <?php foreach ($brands as $b): ?>
                <a class="brand-pill" href="cars.php?brand=<?= urlencode($b['brand']) ?>">
                    <?= e($b['brand']) ?> <small>(<?= (int)$b['total'] ?>)</small>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- HOW TO BUY -->
<section class="section" id="how">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-tag">Easy Process</span>
            <h2 class="section-title">Nayi Car Kaise Khareedein?</h2>
        </div>
        <div class="row g-4">
            <div class="col-sm-6 col-lg-3"><div class="step"><span>1</span><i class="bi bi-search"></i><h5>Car Pasand Karein</h5><p>Hamare new stock mein se apni pasand ki car aur variant select karein.</p></div></div>
            <div class="col-sm-6 col-lg-3"><div class="step"><span>2</span><i class="bi bi-pencil-square"></i><h5>Online Booking</h5><p>Car page par booking form bharein. Hamari team aap ko call karegi.</p></div></div>
            <div class="col-sm-6 col-lg-3"><div class="step"><span>3</span><i class="bi bi-cash-coin"></i><h5>Payment</h5><p>Full cash ya bank leasing — jo aap ke liye asaan ho.</p></div></div>
            <div class="col-sm-6 col-lg-3"><div class="step"><span>4</span><i class="bi bi-key"></i><h5>Delivery</h5><p>Documents complete hone par showroom se nayi car ki chabi lein.</p></div></div>
        </div>
    </div>
</section>

<!-- ABOUT / WHY US -->
<section class="section bg-dark-blue text-white" id="about">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <span class="section-tag light">About Us</span>
                <h2 class="section-title text-white">Kyun Ali &amp; Basit Car Showroom?</h2>
                <p class="text-white-50">Hum sirf aur sirf <b class="text-white">brand new cars</b> sell karte hain. Na used cars, na rent — sirf nayi gaariyan, seedha company se, poori imaandari aur transparent pricing ke saath.</p>
                <a href="contact.php" class="btn btn-accent mt-2">Contact Us</a>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-sm-6"><div class="why"><i class="bi bi-patch-check-fill"></i><h6>0 KM Brand New</h6><p>Har car bilkul nayi, zero meter.</p></div></div>
                    <div class="col-sm-6"><div class="why"><i class="bi bi-shield-check"></i><h6>Company Warranty</h6><p>Official manufacturer warranty ke saath.</p></div></div>
                    <div class="col-sm-6"><div class="why"><i class="bi bi-file-earmark-text"></i><h6>Original Documents</h6><p>Invoice, registration aur file — sab clear.</p></div></div>
                    <div class="col-sm-6"><div class="why"><i class="bi bi-bank"></i><h6>Bank Leasing Help</h6><p>Leasing ki documentation mein poori madad.</p></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section">
    <div class="container">
        <div class="cta">
            <div>
                <h3>Apni pasand ki car nahi mili?</h3>
                <p class="mb-0">Humein batayein — hum aap ke liye order par nayi car mangwa denge.</p>
            </div>
            <a href="contact.php" class="btn btn-light btn-lg"><i class="bi bi-chat-dots"></i> Inquiry Bhejein</a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
