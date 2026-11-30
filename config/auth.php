<?php
// config/auth.php
if (session_status() === PHP_SESSION_NONE) session_start();

function is_logged_in() {
    return isset($_SESSION['user']);
}

function require_login($roles = []) {
    if (!is_logged_in()) {
        header('Location: /dprd-portal/login.php');
        exit;
    }
    if (!empty($roles) && !in_array($_SESSION['user']['role'], $roles)) {
        // unauthorized
        header('HTTP/1.1 403 Forbidden');
        echo "403 Forbidden - you don't have access to this page.";
        exit;
    }
}
?>
