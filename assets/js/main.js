// Ali & Basit Car Showroom - small helper scripts

// ---- Bank leasing (EMI) calculator on car detail page ----
(function () {
    var box = document.getElementById('emi');
    if (!box) return;

    var price = parseFloat(box.dataset.price) || 0;
    var dp = document.getElementById('dp');
    var years = document.getElementById('years');
    var rate = document.getElementById('rate');

    function pkr(n) {
        return 'PKR ' + Math.round(n).toLocaleString('en-US');
    }

    function calc() {
        var dpPercent = parseFloat(dp.value);
        var down = price * dpPercent / 100;
        var loan = price - down;
        var months = parseInt(years.value, 10) * 12;
        var r = (parseFloat(rate.value) || 0) / 100 / 12;
        var monthly = r === 0 ? loan / months : loan * r / (1 - Math.pow(1 + r, -months));

        document.getElementById('dpLabel').textContent = dpPercent + '%';
        document.getElementById('dpAmt').textContent = pkr(down);
        document.getElementById('loanAmt').textContent = pkr(loan);
        document.getElementById('monthly').textContent = pkr(monthly);
    }

    [dp, years, rate].forEach(function (el) { el.addEventListener('input', calc); });
    calc();
})();

// ---- Admin: image preview before upload ----
(function () {
    var input = document.getElementById('imageInput');
    var preview = document.getElementById('imagePreview');
    if (!input || !preview) return;
    input.addEventListener('change', function () {
        if (input.files && input.files[0]) {
            preview.src = URL.createObjectURL(input.files[0]);
            preview.classList.remove('d-none');
        }
    });
})();

// ---- Admin: confirm before delete ----
document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
        if (!confirm(el.getAttribute('data-confirm'))) e.preventDefault();
    });
});
