<?php
// Har admin page ke shuru mein yeh file include hoti hai
require_once __DIR__ . '/../../config.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

function flash($msg = null, $type = 'success')
{
    if ($msg !== null) {
        $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
        return '';
    }
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return '<div class="alert alert-' . e($f['type']) . ' alert-dismissible fade show">' . e($f['msg']) .
               '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    return '';
}

function status_badge($s)
{
    $map = ['Pending' => 'warning', 'Confirmed' => 'primary', 'Delivered' => 'success', 'Cancelled' => 'secondary'];
    return '<span class="badge text-bg-' . ($map[$s] ?? 'light') . '">' . e($s) . '</span>';
}
