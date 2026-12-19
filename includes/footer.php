<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <a class="brand mb-3 d-inline-flex" href="index.php">
                    <span class="brand-icon"><i class="bi bi-car-front-fill"></i></span>
                    <span>Ali &amp; Basit<small>Car Showroom</small></span>
                </a>
                <p class="text-white-50 small">Sirf brand new gaariyan — company warranty, original documents aur transparent pricing ke saath. Apni nayi car aaj hi online book karein.</p>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Quick Links</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="cars.php">New Cars</a></li>
                    <li><a href="index.php#how">How to Buy</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Body Types</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="cars.php?body=Sedan">Sedan</a></li>
                    <li><a href="cars.php?body=SUV">SUV</a></li>
                    <li><a href="cars.php?body=Hatchback">Hatchback</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6>Contact</h6>
                <ul class="list-unstyled text-white-50 small footer-contact">
                    <li><i class="bi bi-geo-alt"></i> <?= e(SITE_ADDRESS) ?></li>
                    <li><i class="bi bi-telephone"></i> <?= e(SITE_PHONE) ?></li>
                    <li><i class="bi bi-envelope"></i> <?= e(SITE_EMAIL) ?></li>
                    <li><i class="bi bi-clock"></i> <?= e(SITE_TIMING) ?></li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary">
        <div class="d-flex flex-column flex-md-row justify-content-between small text-white-50">
            <span>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</span>
            <span>New Cars Only &bull; Online Booking</span>
        </div>
    </div>
</footer>

<!-- WhatsApp floating button -->
<a href="<?= e(wa_link('Assalam o Alaikum, mujhe new car ke baare mein maloomat chahiye.')) ?>" class="wa-float" target="_blank" rel="noopener" title="WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
