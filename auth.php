<?php
require_once __DIR__ . '/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
function wajib_login(): void {
    $page = basename($_SERVER['SCRIPT_NAME'] ?? '');
    if (!in_array($page, ['login.php','setup_admin.php'], true) && empty($_SESSION['user_id'])) {
        header('Location: login.php'); exit;
    }
}
wajib_login();
