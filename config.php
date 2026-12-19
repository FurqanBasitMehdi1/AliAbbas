<?php
/* =========================================================
   Ali & Basit Car Showroom - Main Settings
   Apni details yahan change karein
   ========================================================= */

// ---- Database (XAMPP ki default settings) ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'ali_basit_showroom');
define('DB_USER', 'root');
define('DB_PASS', '');

// ---- Showroom ki details ----
define('SITE_NAME',     'Ali & Basit Car Showroom');
define('SITE_PHONE',    '+92 300 0000000');
define('SITE_WHATSAPP', '923000000000');          // bina + aur space ke
define('SITE_EMAIL',    'info@example.com');
define('SITE_ADDRESS',  'Main GT Road, Your City, Pakistan');
define('SITE_TIMING',   'Mon - Sat: 10:00 AM - 8:00 PM');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $ex) {
    http_response_code(500);
    die('<div style="font-family:sans-serif;max-width:600px;margin:60px auto;padding:20px;border:1px solid #e33;border-radius:8px">
        <h3>Database connect nahi hua</h3>
        <p>XAMPP mein <b>MySQL</b> start karein aur phpMyAdmin mein <b>database.sql</b> import karein.
        Phir <b>config.php</b> mein DB settings check karein.</p></div>');
}

/* ---------------- Helper functions ---------------- */

// HTML safe output
function e($s)
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// PKR 7,000,000
function price($n)
{
    return 'PKR ' . number_format((float)$n);
}

// 70 Lac / 1.95 Crore
function price_short($n)
{
    $n = (float)$n;
    if ($n >= 10000000) {
        return rtrim(rtrim(number_format($n / 10000000, 2), '0'), '.') . ' Crore';
    }
    return rtrim(rtrim(number_format($n / 100000, 2), '0'), '.') . ' Lac';
}

function car_title($c)
{
    return trim($c['brand'] . ' ' . $c['model'] . ' ' . $c['variant']);
}

// Car image path ($base = '../' admin folder ke liye)
function car_img($c, $base = '')
{
    if (!empty($c['image']) && file_exists(__DIR__ . '/' . $c['image'])) {
        return $base . $c['image'];
    }
    return $base . 'assets/img/cars/placeholder.svg';
}

// Simple CSRF protection for forms
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_ok()
{
    return isset($_POST['csrf']) && hash_equals(csrf_token(), $_POST['csrf']);
}

function wa_link($text = '')
{
    return 'https://wa.me/' . SITE_WHATSAPP . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}
