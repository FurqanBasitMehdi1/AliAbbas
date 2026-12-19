/* =========================================================
   Common helpers + header / footer / car card
   ========================================================= */

// HTML safe text
function e(s) {
    return String(s == null ? '' : s)
        .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
}

function price(n) {
    return 'PKR ' + Math.round(Number(n) || 0).toLocaleString('en-US');
}

function priceShort(n) {
    n = Number(n) || 0;
    function trim(x) { return String(parseFloat(x.toFixed(2))); }
    if (n >= 10000000) return trim(n / 10000000) + ' Crore';
    return trim(n / 100000) + ' Lac';
}

function carTitle(c) {
    return (c.brand + ' ' + c.model + ' ' + (c.variant || '')).trim();
}

function carImg(c) {
    return c.image ? c.image : 'assets/img/cars/placeholder.svg';
}

function waLink(text) {
    return 'https://wa.me/' + SITE.whatsapp + (text ? '?text=' + encodeURIComponent(text) : '');
}

function telLink() {
    return 'tel:' + SITE.phone.replace(/\s+/g, '');
}

function getParam(name) {
    return new URLSearchParams(window.location.search).get(name) || '';
}

function splitList(s) {
    return String(s || '').split(',').map(function (x) { return x.trim(); }).filter(Boolean);
}

function bookingNo(id) {
    return 'AB-' + String(id).padStart(5, '0');
}

function stockBadge(c) {
    var s = Number(c.stock) || 0;
    if (s <= 0) return '<span class="badge-stock out">Out of Stock</span>';
    if (s <= 2) return '<span class="badge-stock low">Only ' + s + ' left</span>';
    return '<span class="badge-stock">In Stock</span>';
}

// Ek car ka card
function carCard(c) {
    var url = 'car.html?id=' + c.id;
    return '' +
        '<div class="car-card h-100">' +
        '  <a href="' + url + '" class="car-card-img">' +
        '    <img src="' + e(carImg(c)) + '" alt="' + e(carTitle(c)) + '" loading="lazy">' +
        '    <span class="badge-body">' + e(c.body_type) + '</span>' + stockBadge(c) +
        '  </a>' +
        '  <div class="car-card-body">' +
        '    <div class="small text-muted">' + e(c.brand) + ' &bull; ' + e(c.year) + ' Model</div>' +
        '    <h5 class="car-card-title"><a href="' + url + '">' + e(c.model + ' ' + (c.variant || '')) + '</a></h5>' +
        '    <ul class="car-specs">' +
        '      <li><i class="bi bi-fuel-pump"></i> ' + e(c.fuel) + '</li>' +
        '      <li><i class="bi bi-gear"></i> ' + e(c.transmission) + '</li>' +
        '      <li><i class="bi bi-speedometer2"></i> ' + e(c.engine_cc) + ' cc</li>' +
        '    </ul>' +
        '    <div class="d-flex justify-content-between align-items-end mt-auto">' +
        '      <div><div class="car-price">' + price(c.price) + '</div><div class="small text-muted">' + priceShort(c.price) + '</div></div>' +
        '      <a href="' + url + '" class="btn btn-dark btn-sm">View <i class="bi bi-arrow-right"></i></a>' +
        '    </div>' +
        '  </div>' +
        '</div>';
}

// ---- Header ----
function renderHeader(active) {
    var el = document.getElementById('site-header');
    if (!el) return;
    function act(p) { return active === p ? ' active' : ''; }
    el.innerHTML = '' +
        '<div class="topbar d-none d-md-block"><div class="container d-flex justify-content-between">' +
        '  <span><i class="bi bi-geo-alt-fill"></i> ' + e(SITE.address) + '</span>' +
        '  <span><i class="bi bi-clock-fill"></i> ' + e(SITE.timing) + '<span class="mx-2">|</span><i class="bi bi-telephone-fill"></i> ' + e(SITE.phone) + '</span>' +
        '</div></div>' +
        '<nav class="navbar navbar-expand-lg navbar-dark sticky-top main-nav"><div class="container">' +
        '  <a class="navbar-brand brand" href="index.html"><span class="brand-icon"><i class="bi bi-car-front-fill"></i></span><span>Ali &amp; Basit<small>Car Showroom</small></span></a>' +
        '  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>' +
        '  <div class="collapse navbar-collapse" id="mainNav"><ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">' +
        '    <li class="nav-item"><a class="nav-link' + act('home') + '" href="index.html">Home</a></li>' +
        '    <li class="nav-item"><a class="nav-link' + act('cars') + '" href="cars.html">New Cars</a></li>' +
        '    <li class="nav-item"><a class="nav-link" href="index.html#how">How to Buy</a></li>' +
        '    <li class="nav-item"><a class="nav-link" href="index.html#about">About</a></li>' +
        '    <li class="nav-item"><a class="nav-link' + act('contact') + '" href="contact.html">Contact</a></li>' +
        '    <li class="nav-item ms-lg-2"><a class="btn btn-accent btn-sm px-3" href="cars.html"><i class="bi bi-bag-check"></i> Book a Car</a></li>' +
        '  </ul></div>' +
        '</div></nav>';
}

// ---- Footer ----
function renderFooter() {
    var el = document.getElementById('site-footer');
    if (!el) return;
    el.innerHTML = '' +
        '<footer class="site-footer"><div class="container">' +
        '  <div class="row g-4">' +
        '    <div class="col-lg-4">' +
        '      <a class="brand mb-3 d-inline-flex" href="index.html"><span class="brand-icon"><i class="bi bi-car-front-fill"></i></span><span>Ali &amp; Basit<small>Car Showroom</small></span></a>' +
        '      <p class="text-white-50 small">Sirf brand new gaariyan — company warranty, original documents aur transparent pricing ke saath. Apni nayi car aaj hi online book karein.</p>' +
        '    </div>' +
        '    <div class="col-6 col-lg-2"><h6>Quick Links</h6><ul class="list-unstyled footer-links">' +
        '      <li><a href="index.html">Home</a></li><li><a href="cars.html">New Cars</a></li><li><a href="index.html#how">How to Buy</a></li><li><a href="contact.html">Contact</a></li>' +
        '    </ul></div>' +
        '    <div class="col-6 col-lg-2"><h6>Body Types</h6><ul class="list-unstyled footer-links">' +
        '      <li><a href="cars.html?body=Sedan">Sedan</a></li><li><a href="cars.html?body=SUV">SUV</a></li><li><a href="cars.html?body=Hatchback">Hatchback</a></li>' +
        '    </ul></div>' +
        '    <div class="col-lg-4"><h6>Contact</h6><ul class="list-unstyled text-white-50 small footer-contact">' +
        '      <li><i class="bi bi-geo-alt"></i> ' + e(SITE.address) + '</li>' +
        '      <li><i class="bi bi-telephone"></i> ' + e(SITE.phone) + '</li>' +
        '      <li><i class="bi bi-envelope"></i> ' + e(SITE.email) + '</li>' +
        '      <li><i class="bi bi-clock"></i> ' + e(SITE.timing) + '</li>' +
        '    </ul></div>' +
        '  </div>' +
        '  <hr class="border-secondary">' +
        '  <div class="d-flex flex-column flex-md-row justify-content-between small text-white-50">' +
        '    <span>&copy; ' + new Date().getFullYear() + ' ' + e(SITE.name) + '. All rights reserved.</span>' +
        '    <span>New Cars Only &bull; <a href="admin.html" class="text-white-50">Admin</a></span>' +
        '  </div>' +
        '</div></footer>' +
        '<a href="' + e(waLink('Assalam o Alaikum, mujhe new car ke baare mein maloomat chahiye.')) + '" class="wa-float" target="_blank" rel="noopener" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>';
}
