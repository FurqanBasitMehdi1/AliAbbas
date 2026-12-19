/* =========================================================
   "Database" — data browser ki localStorage mein save hota hai
   (koi server / XAMPP nahi chahiye)
   ========================================================= */
var Store = {
    KEYS: { cars: 'ab_cars', orders: 'ab_orders', messages: 'ab_messages', pass: 'ab_admin_pass' },

    _get: function (key, fallback) {
        try {
            var v = localStorage.getItem(key);
            return v ? JSON.parse(v) : fallback;
        } catch (e) {
            return fallback;
        }
    },
    _set: function (key, value) {
        try {
            localStorage.setItem(key, JSON.stringify(value));
            return true;
        } catch (e) {
            alert('Data save nahi hua — browser storage full hai. Kuch purani photos/cars delete karein ya choti photo use karein.');
            return false;
        }
    },

    // ---- Cars ----
    cars: function () {
        var c = this._get(this.KEYS.cars, null);
        return c || JSON.parse(JSON.stringify(DEFAULT_CARS));
    },
    saveCars: function (list) { return this._set(this.KEYS.cars, list); },
    car: function (id) {
        id = parseInt(id, 10);
        return this.cars().filter(function (c) { return c.id === id; })[0] || null;
    },

    // ---- Bookings ----
    orders: function () { return this._get(this.KEYS.orders, []); },
    saveOrders: function (list) { return this._set(this.KEYS.orders, list); },

    // ---- Contact messages ----
    messages: function () { return this._get(this.KEYS.messages, []); },
    saveMessages: function (list) { return this._set(this.KEYS.messages, list); },

    // ---- Admin password ----
    adminPass: function () { return localStorage.getItem(this.KEYS.pass) || SITE.adminPass; },
    setAdminPass: function (p) { localStorage.setItem(this.KEYS.pass, p); },

    nextId: function (list) {
        return list.reduce(function (m, x) { return Math.max(m, x.id); }, 0) + 1;
    },

    // Backup (download) / restore
    exportAll: function () {
        return JSON.stringify({ cars: this.cars(), orders: this.orders(), messages: this.messages() }, null, 2);
    },
    importAll: function (json) {
        var d = JSON.parse(json);
        if (!d || !Array.isArray(d.cars)) throw new Error('Ghalat backup file');
        this.saveCars(d.cars);
        this.saveOrders(Array.isArray(d.orders) ? d.orders : []);
        this.saveMessages(Array.isArray(d.messages) ? d.messages : []);
    },
    resetAll: function () {
        localStorage.removeItem(this.KEYS.cars);
        localStorage.removeItem(this.KEYS.orders);
        localStorage.removeItem(this.KEYS.messages);
    }
};
