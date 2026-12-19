/* =========================================================
   Admin Panel - Ali & Basit Car Showroom
   ========================================================= */
var STATUSES = ['Pending', 'Confirmed', 'Delivered', 'Cancelled'];
var BODY_TYPES = ['Sedan', 'SUV', 'Hatchback', 'Crossover', 'Pickup', 'Van'];
var FUEL_TYPES = ['Petrol', 'Diesel', 'Hybrid', 'Electric'];
var TRANS_TYPES = ['Automatic', 'Manual'];

var $view = document.getElementById('view');
var $title = document.getElementById('viewTitle');

/* ---------------- Login ---------------- */
function isLogged() { return sessionStorage.getItem('ab_admin') === '1'; }

function showApp() {
    var logged = isLogged();
    document.getElementById('loginView').classList.toggle('d-none', logged);
    document.getElementById('appView').classList.toggle('d-none', !logged);
    if (logged) route();
}

document.getElementById('loginForm').addEventListener('submit', function (ev) {
    ev.preventDefault();
    var u = document.getElementById('loginUser').value.trim();
    var p = document.getElementById('loginPass').value;
    if (u === SITE.adminUser && p === Store.adminPass()) {
        sessionStorage.setItem('ab_admin', '1');
        if (!location.hash) location.hash = '#dash';
        showApp();
    } else {
        document.getElementById('loginMsg').innerHTML = '<div class="alert alert-danger small">Username ya password ghalat hai.</div>';
    }
});

document.getElementById('logoutBtn').addEventListener('click', function (ev) {
    ev.preventDefault();
    sessionStorage.removeItem('ab_admin');
    showApp();
});

/* ---------------- Helpers ---------------- */
function flash(msg, type) {
    document.getElementById('flash').innerHTML =
        '<div class="alert alert-' + (type || 'success') + ' alert-dismissible fade show">' + e(msg) +
        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

function statusBadge(s) {
    var map = { Pending: 'warning', Confirmed: 'primary', Delivered: 'success', Cancelled: 'secondary' };
    return '<span class="badge text-bg-' + (map[s] || 'light') + '">' + e(s) + '</span>';
}

function fmtDate(iso) {
    var d = new Date(iso);
    if (isNaN(d)) return '';
    return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) + ', ' +
        d.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
}

function options(list, cur) {
    return list.map(function (v) { return '<option' + (v === cur ? ' selected' : '') + '>' + e(v) + '</option>'; }).join('');
}

function waNumber(phone) {
    return String(phone).replace(/[^0-9]/g, '').replace(/^0/, '92');
}

function updateBadges() {
    var p = Store.orders().filter(function (o) { return o.status === 'Pending'; }).length;
    var m = Store.messages().filter(function (x) { return !x.is_read; }).length;
    var a = document.getElementById('navOrders'), b = document.getElementById('navMsgs');
    a.textContent = p; a.classList.toggle('d-none', !p);
    b.textContent = m; b.classList.toggle('d-none', !m);
}

/* ---------------- Router (#dash, #cars, #add, #edit-3, #orders, #messages, #settings) ---------------- */
function route() {
    if (!isLogged()) return;
    var h = (location.hash || '#dash').slice(1);
    var parts = h.split('-');
    var name = parts[0], arg = parts.slice(1).join('-');

    document.querySelectorAll('[data-nav]').forEach(function (a) {
        a.classList.toggle('active', a.getAttribute('data-nav') === (name === 'edit' ? 'cars' : name));
    });
    var sb = bootstrap.Offcanvas.getInstance(document.getElementById('sidebar'));
    if (sb) sb.hide();

    window.scrollTo(0, 0);
    if (name === 'cars') viewCars();
    else if (name === 'add') viewForm(null);
    else if (name === 'edit') viewForm(parseInt(arg, 10));
    else if (name === 'orders') viewOrders(arg);
    else if (name === 'messages') viewMessages();
    else if (name === 'settings') viewSettings();
    else viewDash();
    updateBadges();
}
var pendingFlash = null;
window.addEventListener('hashchange', function () {
    document.getElementById('flash').innerHTML = '';
    route();
    if (pendingFlash) { flash(pendingFlash); pendingFlash = null; }
});

/* ---------------- Dashboard ---------------- */
function viewDash() {
    $title.textContent = 'Dashboard';
    var cars = Store.cars(), orders = Store.orders();
    var stock = cars.reduce(function (s, c) { return s + (Number(c.stock) || 0); }, 0);
    var pending = orders.filter(function (o) { return o.status === 'Pending'; }).length;
    var delivered = orders.filter(function (o) { return o.status === 'Delivered'; });
    var sales = delivered.reduce(function (s, o) { return s + (Number(o.price) || 0); }, 0);
    var latest = orders.slice().reverse().slice(0, 6);
    var low = cars.filter(function (c) { return Number(c.stock) <= 2; }).sort(function (a, b) { return a.stock - b.stock; }).slice(0, 6);

    function card(icon, color, val, label) {
        return '<div class="col-sm-6 col-xl-3"><div class="dash-card"><i class="bi ' + icon + '" style="background:' + color + '"></i><div><b>' + val + '</b><span>' + label + '</span></div></div></div>';
    }

    $view.innerHTML =
        '<div class="row g-3 mb-4">' +
        card('bi-car-front', '#0f1b2d', cars.length, 'Car Models') +
        card('bi-box-seam', '#2563eb', stock, 'Cars in Stock') +
        card('bi-hourglass-split', '#f59e0b', pending, 'Pending Bookings') +
        card('bi-cash-stack', '#16a34a', delivered.length, 'Sold &bull; ' + priceShort(sales)) +
        '</div>' +
        '<div class="row g-4">' +
        '  <div class="col-xl-8"><div class="panel">' +
        '    <div class="d-flex justify-content-between mb-3"><h6 class="fw-semibold mb-0">Latest Bookings</h6><a href="#orders" class="small">View all</a></div>' +
        '    <div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>#</th><th>Customer</th><th>Car</th><th>Payment</th><th>Status</th></tr></thead><tbody>' +
        (latest.length ? latest.map(function (o) {
            return '<tr><td>' + bookingNo(o.id) + '</td><td>' + e(o.name) + '<br><small class="text-muted">' + e(o.phone) + '</small></td><td>' + e(o.car_name) + '</td><td>' + e(o.payment_method) + '</td><td>' + statusBadge(o.status) + '</td></tr>';
        }).join('') : '<tr><td colspan="5" class="text-muted text-center py-4">Abhi koi booking nahi.</td></tr>') +
        '    </tbody></table></div>' +
        '  </div></div>' +
        '  <div class="col-xl-4"><div class="panel"><h6 class="fw-semibold mb-3">Low Stock Alert</h6>' +
        (low.length ? low.map(function (c) {
            return '<div class="d-flex justify-content-between align-items-center border-bottom py-2"><span class="small">' + e(carTitle(c)) + '</span><span class="badge ' + (c.stock <= 0 ? 'text-bg-secondary' : 'text-bg-warning') + '">' + e(c.stock) + ' left</span></div>';
        }).join('') : '<p class="text-muted small mb-0">Sab cars ka stock theek hai.</p>') +
        '    <a href="#add" class="btn btn-accent w-100 mt-3"><i class="bi bi-plus-circle"></i> Add New Car</a>' +
        '  </div></div>' +
        '</div>';
}

/* ---------------- Cars list ---------------- */
function viewCars() {
    $title.textContent = 'New Cars Stock';
    var cars = Store.cars().slice().reverse();

    $view.innerHTML =
        '<div class="panel">' +
        '  <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">' +
        '    <input class="form-control" id="carSearch" placeholder="Search car..." style="max-width:280px">' +
        '    <a href="#add" class="btn btn-accent"><i class="bi bi-plus-circle"></i> Add New Car</a>' +
        '  </div>' +
        '  <div class="table-responsive"><table class="table align-middle">' +
        '    <thead><tr><th>Image</th><th>Car</th><th>Price</th><th>Type</th><th style="width:150px">Stock</th><th>Featured</th><th class="text-end">Actions</th></tr></thead>' +
        '    <tbody id="carRows"></tbody>' +
        '  </table></div>' +
        '</div>';

    function rows(q) {
        q = (q || '').toLowerCase();
        var list = cars.filter(function (c) { return !q || carTitle(c).toLowerCase().indexOf(q) > -1; });
        document.getElementById('carRows').innerHTML = list.length ? list.map(function (c) {
            return '<tr>' +
                '<td><img src="' + e(carImg(c)) + '" class="thumb" alt=""></td>' +
                '<td><b>' + e(carTitle(c)) + '</b><br><small class="text-muted">' + e(c.year) + ' &bull; ' + e(c.engine_cc) + 'cc &bull; ' + e(c.transmission) + '</small></td>' +
                '<td class="text-nowrap">' + price(c.price) + '</td>' +
                '<td>' + e(c.body_type) + '</td>' +
                '<td><div class="d-flex gap-1"><input type="number" min="0" value="' + e(c.stock) + '" class="form-control form-control-sm" style="width:70px" id="stock-' + c.id + '">' +
                '  <button class="btn btn-sm btn-outline-dark" data-act="stock" data-id="' + c.id + '" title="Save stock"><i class="bi bi-check-lg"></i></button></div></td>' +
                '<td><button class="btn btn-sm btn-link p-0" data-act="feature" data-id="' + c.id + '" title="Featured on/off">' +
                (c.featured ? '<i class="bi bi-star-fill text-warning fs-5"></i>' : '<i class="bi bi-star text-muted fs-5"></i>') + '</button></td>' +
                '<td class="text-end text-nowrap">' +
                '  <a href="car.html?id=' + c.id + '" target="_blank" class="btn btn-sm btn-light" title="View"><i class="bi bi-eye"></i></a> ' +
                '  <a href="#edit-' + c.id + '" class="btn btn-sm btn-primary" title="Edit"><i class="bi bi-pencil"></i></a> ' +
                '  <button class="btn btn-sm btn-danger" data-act="delete" data-id="' + c.id + '" title="Delete"><i class="bi bi-trash"></i></button>' +
                '</td></tr>';
        }).join('') : '<tr><td colspan="7" class="text-center text-muted py-4">Koi car nahi mili.</td></tr>';
    }
    rows();
    document.getElementById('carSearch').addEventListener('input', function () { rows(this.value); });

    document.getElementById('carRows').addEventListener('click', function (ev) {
        var btn = ev.target.closest('[data-act]');
        if (!btn) return;
        var id = parseInt(btn.getAttribute('data-id'), 10);
        var all = Store.cars();
        var car = all.filter(function (c) { return c.id === id; })[0];
        if (!car) return;
        var act = btn.getAttribute('data-act');

        if (act === 'delete') {
            if (!confirm('Kya aap waqai "' + carTitle(car) + '" delete karna chahte hain?')) return;
            all = all.filter(function (c) { return c.id !== id; });
            Store.saveCars(all);
            viewCars();
            flash('Car delete ho gayi.');
            return;
        }
        if (act === 'stock') {
            car.stock = Math.max(0, parseInt(document.getElementById('stock-' + id).value, 10) || 0);
            Store.saveCars(all);
            flash('"' + carTitle(car) + '" ka stock ' + car.stock + ' ho gaya.');
        }
        if (act === 'feature') {
            car.featured = !car.featured;
            Store.saveCars(all);
        }
        var q = document.getElementById('carSearch').value;
        cars = Store.cars().slice().reverse();
        rows(q);
    });
}

/* ---------------- Add / Edit car ---------------- */
function viewForm(id) {
    var isEdit = !!id;
    var car = isEdit ? Store.car(id) : null;
    if (isEdit && !car) { location.hash = '#cars'; return; }
    car = car || {
        brand: '', model: '', variant: '', year: new Date().getFullYear(), price: '', body_type: 'Sedan',
        fuel: 'Petrol', transmission: 'Automatic', engine_cc: '', seats: 5, mileage: '', colors: '',
        stock: 1, image: '', description: '', features: '', featured: false
    };
    var newImage = null;
    $title.textContent = isEdit ? 'Edit Car' : 'Add New Car';

    function input(name, label, val, extra) {
        return '<label class="form-label">' + label + '</label><input class="form-control" name="' + name + '" value="' + e(val) + '"' + (extra || '') + '>';
    }

    $view.innerHTML =
        '<div id="formErr"></div>' +
        '<form class="panel" id="carForm" novalidate><div class="row g-3">' +
        '  <div class="col-md-4">' + input('brand', 'Brand *', car.brand, ' placeholder="Toyota"') + '</div>' +
        '  <div class="col-md-4">' + input('model', 'Model *', car.model, ' placeholder="Corolla"') + '</div>' +
        '  <div class="col-md-4">' + input('variant', 'Variant', car.variant, ' placeholder="Altis X 1.6"') + '</div>' +
        '  <div class="col-md-3">' + input('year', 'Model Year *', car.year, ' type="number"') + '</div>' +
        '  <div class="col-md-3">' + input('price', 'Price (PKR) *', car.price, ' placeholder="6999000"') + '</div>' +
        '  <div class="col-md-3">' + input('stock', 'Stock (kitni cars) *', car.stock, ' type="number" min="0"') + '</div>' +
        '  <div class="col-md-3">' + input('engine_cc', 'Engine (cc)', car.engine_cc, ' type="number" placeholder="1600"') + '</div>' +
        '  <div class="col-md-3"><label class="form-label">Body Type</label><select class="form-select" name="body_type">' + options(BODY_TYPES, car.body_type) + '</select></div>' +
        '  <div class="col-md-3"><label class="form-label">Fuel</label><select class="form-select" name="fuel">' + options(FUEL_TYPES, car.fuel) + '</select></div>' +
        '  <div class="col-md-3"><label class="form-label">Transmission</label><select class="form-select" name="transmission">' + options(TRANS_TYPES, car.transmission) + '</select></div>' +
        '  <div class="col-md-3">' + input('seats', 'Seats', car.seats, ' type="number"') + '</div>' +
        '  <div class="col-md-4">' + input('mileage', 'Fuel Average', car.mileage, ' placeholder="12-14 km/l"') + '</div>' +
        '  <div class="col-md-8">' + input('colors', 'Available Colors <small class="text-muted">(comma se alag)</small>', car.colors, ' placeholder="White, Black, Silver"') + '</div>' +
        '  <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3">' + e(car.description) + '</textarea></div>' +
        '  <div class="col-12"><label class="form-label">Features <small class="text-muted">(comma se alag, e.g. Sunroof, Push Start)</small></label><textarea class="form-control" name="features" rows="2">' + e(car.features) + '</textarea></div>' +
        '  <div class="col-md-8"><label class="form-label">Car Photo <small class="text-muted">(JPG/PNG/WEBP' + (isEdit ? ' — khaali chhorein to purani photo rahegi' : '') + ')</small></label>' +
        '    <input type="file" class="form-control" id="imageInput" accept="image/jpeg,image/png,image/webp"></div>' +
        '  <div class="col-md-4"><img id="imagePreview" src="' + e(carImg(car)) + '" class="img-fluid rounded border" style="max-height:120px" alt=""></div>' +
        '  <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="featured" id="featured"' + (car.featured ? ' checked' : '') + '>' +
        '    <label class="form-check-label" for="featured">Home page par "Featured" dikhayein</label></div></div>' +
        '  <div class="col-12 d-flex gap-2"><button class="btn btn-accent px-4"><i class="bi bi-save"></i> ' + (isEdit ? 'Update Car' : 'Save Car') + '</button><a href="#cars" class="btn btn-light">Cancel</a></div>' +
        '</div></form>';

    // Photo choti karke (resize) save hoti hai taake browser storage full na ho
    document.getElementById('imageInput').addEventListener('change', function () {
        var file = this.files && this.files[0];
        if (!file) return;
        if (!/^image\/(jpeg|png|webp)$/.test(file.type)) {
            alert('Sirf JPG, PNG ya WEBP photo select karein.');
            this.value = '';
            return;
        }
        var reader = new FileReader();
        reader.onload = function () {
            var img = new Image();
            img.onload = function () {
                var maxW = 900, scale = Math.min(1, maxW / img.width);
                var canvas = document.createElement('canvas');
                canvas.width = Math.round(img.width * scale);
                canvas.height = Math.round(img.height * scale);
                var ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                newImage = canvas.toDataURL('image/jpeg', 0.78);
                document.getElementById('imagePreview').src = newImage;
            };
            img.onerror = function () { alert('Yeh sahi image file nahi hai.'); };
            img.src = reader.result;
        };
        reader.readAsDataURL(file);
    });

    document.getElementById('carForm').addEventListener('submit', function (ev) {
        ev.preventDefault();
        var d = {};
        new FormData(this).forEach(function (v, k) { d[k] = String(v).trim(); });

        var data = {
            brand: d.brand, model: d.model, variant: d.variant,
            year: parseInt(d.year, 10) || 0,
            price: parseInt(String(d.price).replace(/[^0-9]/g, ''), 10) || 0,
            body_type: BODY_TYPES.indexOf(d.body_type) > -1 ? d.body_type : 'Sedan',
            fuel: FUEL_TYPES.indexOf(d.fuel) > -1 ? d.fuel : 'Petrol',
            transmission: TRANS_TYPES.indexOf(d.transmission) > -1 ? d.transmission : 'Automatic',
            engine_cc: parseInt(d.engine_cc, 10) || 0,
            seats: parseInt(d.seats, 10) || 5,
            mileage: d.mileage, colors: d.colors,
            stock: Math.max(0, parseInt(d.stock, 10) || 0),
            description: d.description, features: d.features,
            featured: document.getElementById('featured').checked
        };

        var errors = [];
        var thisYear = new Date().getFullYear();
        if (!data.brand) errors.push('Brand likhein.');
        if (!data.model) errors.push('Model likhein.');
        if (data.year < 2000 || data.year > thisYear + 2) errors.push('Model year sahi likhein.');
        if (data.price <= 0) errors.push('Price likhein.');
        if (errors.length) {
            document.getElementById('formErr').innerHTML = '<div class="alert alert-danger">' + errors.map(e).join('<br>') + '</div>';
            window.scrollTo(0, 0);
            return;
        }

        var all = Store.cars();
        if (isEdit) {
            var existing = all.filter(function (c) { return c.id === id; })[0];
            Object.keys(data).forEach(function (k) { existing[k] = data[k]; });
            if (newImage) existing.image = newImage;
        } else {
            data.id = Store.nextId(all);
            data.image = newImage || '';
            all.push(data);
        }
        if (!Store.saveCars(all)) return;
        pendingFlash = isEdit ? 'Car update ho gayi.' : 'Nayi car add ho gayi.';
        location.hash = '#cars';
    });
}

/* ---------------- Bookings ---------------- */
function viewOrders(filter) {
    $title.textContent = 'Customer Bookings';
    if (STATUSES.indexOf(filter) === -1) filter = '';
    var orders = Store.orders().slice().reverse().filter(function (o) { return !filter || o.status === filter; });

    $view.innerHTML =
        '<div class="panel">' +
        '  <div class="d-flex flex-wrap gap-2 mb-3">' +
        '    <a href="#orders" class="btn btn-sm ' + (!filter ? 'btn-dark' : 'btn-outline-dark') + '">All</a>' +
        STATUSES.map(function (s) { return '<a href="#orders-' + s + '" class="btn btn-sm ' + (filter === s ? 'btn-dark' : 'btn-outline-dark') + '">' + s + '</a>'; }).join('') +
        '  </div>' +
        '  <div class="table-responsive"><table class="table align-middle">' +
        '    <thead><tr><th>Booking</th><th>Customer</th><th>Car</th><th>Payment</th><th>Message</th><th style="width:170px">Status</th><th></th></tr></thead><tbody id="orderRows">' +
        (orders.length ? orders.map(function (o) {
            return '<tr>' +
                '<td><b>' + bookingNo(o.id) + '</b><br><small class="text-muted">' + fmtDate(o.created_at) + '</small></td>' +
                '<td>' + e(o.name) + '<br><small><a href="tel:' + e(o.phone) + '">' + e(o.phone) + '</a></small>' +
                (o.email ? '<br><small class="text-muted">' + e(o.email) + '</small>' : '') +
                '<br><small class="text-muted"><i class="bi bi-geo-alt"></i> ' + e(o.city) + '</small></td>' +
                '<td>' + e(o.car_name) + '<br><small class="text-muted">' + price(o.price) + (o.color ? ' &bull; ' + e(o.color) : '') + '</small></td>' +
                '<td>' + e(o.payment_method) + '</td>' +
                '<td class="small" style="max-width:220px;white-space:pre-line">' + e(o.message) + '</td>' +
                '<td><select class="form-select form-select-sm" data-status="' + o.id + '">' + options(STATUSES, o.status) + '</select><div class="mt-1">' + statusBadge(o.status) + '</div></td>' +
                '<td class="text-nowrap"><a class="btn btn-sm btn-success" target="_blank" rel="noopener" href="https://wa.me/' + waNumber(o.phone) + '" title="WhatsApp"><i class="bi bi-whatsapp"></i></a> ' +
                '<button class="btn btn-sm btn-outline-danger" data-del="' + o.id + '" title="Delete"><i class="bi bi-trash"></i></button></td>' +
                '</tr>';
        }).join('') : '<tr><td colspan="7" class="text-center text-muted py-4">Koi booking nahi.</td></tr>') +
        '    </tbody></table></div>' +
        '</div>';

    var tbody = document.getElementById('orderRows');
    tbody.addEventListener('change', function (ev) {
        var sel = ev.target.closest('[data-status]');
        if (!sel) return;
        var id = parseInt(sel.getAttribute('data-status'), 10);
        var all = Store.orders();
        var o = all.filter(function (x) { return x.id === id; })[0];
        var newStatus = sel.value;
        if (!o || o.status === newStatus) return;

        // Delivered hone par stock 1 kam, Delivered se wapas hatne par 1 wapas
        var cars = Store.cars();
        var car = cars.filter(function (c) { return c.id === o.car_id; })[0];
        var note = '';
        if (car) {
            if (newStatus === 'Delivered') { car.stock = Math.max(0, (Number(car.stock) || 0) - 1); note = ' Stock se 1 car kam kar di gayi.'; }
            else if (o.status === 'Delivered') { car.stock = (Number(car.stock) || 0) + 1; note = ' Stock mein 1 car wapas add ho gayi.'; }
            Store.saveCars(cars);
        }
        o.status = newStatus;
        Store.saveOrders(all);
        viewOrders(filter);
        updateBadges();
        flash('Booking ' + bookingNo(id) + ' ka status "' + newStatus + '" ho gaya.' + note);
    });
    tbody.addEventListener('click', function (ev) {
        var btn = ev.target.closest('[data-del]');
        if (!btn || !confirm('Yeh booking delete karein?')) return;
        var id = parseInt(btn.getAttribute('data-del'), 10);
        Store.saveOrders(Store.orders().filter(function (o) { return o.id !== id; }));
        viewOrders(filter);
        updateBadges();
        flash('Booking delete ho gayi.');
    });
}

/* ---------------- Messages ---------------- */
function viewMessages() {
    $title.textContent = 'Contact Messages';
    var list = Store.messages().slice().sort(function (a, b) {
        if (a.is_read !== b.is_read) return a.is_read ? 1 : -1;
        return b.id - a.id;
    });

    $view.innerHTML = '<div class="row g-3" id="msgList">' + (list.length ? list.map(function (m) {
        return '<div class="col-lg-6"><div class="panel h-100' + (m.is_read ? '' : ' border border-danger') + '">' +
            '<div class="d-flex justify-content-between"><div><b>' + e(m.name) + '</b> ' + (m.is_read ? '' : '<span class="badge bg-danger">New</span>') +
            '<br><small><a href="tel:' + e(m.phone) + '">' + e(m.phone) + '</a>' + (m.email ? ' &bull; ' + e(m.email) : '') + '</small></div>' +
            '<small class="text-muted">' + fmtDate(m.created_at) + '</small></div>' +
            '<div class="mt-2"><span class="badge text-bg-light">' + e(m.subject) + '</span></div>' +
            '<p class="mt-2 mb-3 small" style="white-space:pre-line">' + e(m.message) + '</p>' +
            '<div class="d-flex gap-2">' +
            (m.is_read ? '' : '<button class="btn btn-sm btn-outline-success" data-read="' + m.id + '"><i class="bi bi-check2"></i> Mark as read</button>') +
            '<a href="https://wa.me/' + waNumber(m.phone) + '" target="_blank" rel="noopener" class="btn btn-sm btn-success"><i class="bi bi-whatsapp"></i> Reply</a>' +
            '<button class="btn btn-sm btn-outline-danger ms-auto" data-del="' + m.id + '"><i class="bi bi-trash"></i></button>' +
            '</div></div></div>';
    }).join('') : '<div class="col-12"><div class="panel text-center text-muted py-5">Koi message nahi.</div></div>') + '</div>';

    document.getElementById('msgList').addEventListener('click', function (ev) {
        var r = ev.target.closest('[data-read]'), d = ev.target.closest('[data-del]');
        var all = Store.messages();
        if (r) {
            var id = parseInt(r.getAttribute('data-read'), 10);
            all.forEach(function (m) { if (m.id === id) m.is_read = true; });
            Store.saveMessages(all);
        } else if (d) {
            if (!confirm('Yeh message delete karein?')) return;
            var did = parseInt(d.getAttribute('data-del'), 10);
            Store.saveMessages(all.filter(function (m) { return m.id !== did; }));
        } else {
            return;
        }
        viewMessages();
        updateBadges();
    });
}

/* ---------------- Settings & Backup ---------------- */
function viewSettings() {
    $title.textContent = 'Settings & Backup';
    $view.innerHTML =
        '<div class="row g-4">' +
        '  <div class="col-lg-6"><form class="panel" id="passForm">' +
        '    <h6 class="fw-semibold mb-3"><i class="bi bi-key"></i> Change Password</h6>' +
        '    <div id="passMsg"></div>' +
        '    <div class="mb-3"><label class="form-label">Current Password</label><input type="password" id="pCur" class="form-control"></div>' +
        '    <div class="mb-3"><label class="form-label">New Password</label><input type="password" id="pNew" class="form-control"></div>' +
        '    <div class="mb-4"><label class="form-label">Confirm New Password</label><input type="password" id="pConf" class="form-control"></div>' +
        '    <button class="btn btn-accent">Update Password</button>' +
        '  </form></div>' +
        '  <div class="col-lg-6"><div class="panel">' +
        '    <h6 class="fw-semibold mb-2"><i class="bi bi-cloud-arrow-down"></i> Backup</h6>' +
        '    <p class="small text-muted">Saara data (cars, bookings, messages) is browser mein save hota hai. Backup file download kar ke rakhein, ya doosre computer/browser mein "Restore" karein.</p>' +
        '    <button class="btn btn-dark mb-2" id="exportBtn"><i class="bi bi-download"></i> Download Backup</button>' +
        '    <div class="mb-3"><label class="form-label small">Restore Backup (.json)</label><input type="file" class="form-control" id="importFile" accept=".json,application/json"></div>' +
        '    <hr>' +
        '    <h6 class="fw-semibold mb-2 text-danger"><i class="bi bi-arrow-counterclockwise"></i> Reset</h6>' +
        '    <p class="small text-muted">Saari cars, bookings aur messages mita kar shuru wali sample cars wapas le aata hai.</p>' +
        '    <button class="btn btn-outline-danger" id="resetBtn">Reset All Data</button>' +
        '  </div></div>' +
        '</div>';

    document.getElementById('passForm').addEventListener('submit', function (ev) {
        ev.preventDefault();
        var cur = document.getElementById('pCur').value, nw = document.getElementById('pNew').value, cf = document.getElementById('pConf').value;
        var errors = [];
        if (cur !== Store.adminPass()) errors.push('Purana password ghalat hai.');
        if (nw.length < 6) errors.push('Naya password kam az kam 6 characters ka ho.');
        if (nw !== cf) errors.push('Naya password aur confirm password match nahi karte.');
        var box = document.getElementById('passMsg');
        if (errors.length) { box.innerHTML = '<div class="alert alert-danger small">' + errors.map(e).join('<br>') + '</div>'; return; }
        Store.setAdminPass(nw);
        this.reset();
        box.innerHTML = '<div class="alert alert-success small">Password change ho gaya.</div>';
    });

    document.getElementById('exportBtn').addEventListener('click', function () {
        var blob = new Blob([Store.exportAll()], { type: 'application/json' });
        var a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'ali-basit-backup-' + new Date().toISOString().slice(0, 10) + '.json';
        document.body.appendChild(a);
        a.click();
        a.remove();
    });

    document.getElementById('importFile').addEventListener('change', function () {
        var file = this.files && this.files[0];
        if (!file) return;
        if (!confirm('Backup restore karne se abhi wala data replace ho jayega. Continue?')) { this.value = ''; return; }
        var reader = new FileReader();
        reader.onload = function () {
            try {
                Store.importAll(reader.result);
                flash('Backup restore ho gaya.');
                updateBadges();
            } catch (err) {
                flash('Backup file sahi nahi hai.', 'danger');
            }
        };
        reader.readAsText(file);
    });

    document.getElementById('resetBtn').addEventListener('click', function () {
        if (!confirm('Kya aap waqai saara data mita kar sample data wapas lana chahte hain?')) return;
        Store.resetAll();
        updateBadges();
        flash('Data reset ho gaya.');
    });
}

showApp();
