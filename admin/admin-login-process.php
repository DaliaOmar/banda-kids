<?php
require_once __DIR__ . '/../config.php';

// ========================================
// بيانات الدخول يجب أن تُعرّف خارج المستودع عبر متغيرات البيئة
// ========================================
$configuredAdminUsername = getenv('BANDA_ADMIN_USERNAME') ?: '';
$configuredAdminPassword = getenv('BANDA_ADMIN_PASSWORD') ?: '';
$configuredAdminPasswordHash = getenv('BANDA_ADMIN_PASSWORD_HASH') ?: '';

// التحقق من الطلب
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin-login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// التحقق من بيانات الدخول، ويفضل استخدام BANDA_ADMIN_PASSWORD_HASH على السيرفر
$validPassword = $configuredAdminPasswordHash !== ''
    ? password_verify($password, $configuredAdminPasswordHash)
    : ($configuredAdminPassword !== '' && hash_equals($configuredAdminPassword, $password));

if (hash_equals($configuredAdminUsername, $username) && $validPassword) {
    // تسجيل دخول ناجح
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_username'] = $username;
    $_SESSION['admin_name'] = 'المدير';
    $_SESSION['admin_role'] = 'superadmin';
    $_SESSION['admin_id'] = 1;
    session_regenerate_id(true);
    $_SESSION['login_time'] = time();
    
    // إعادة توجيه إلى لوحة التحكم
    header('Location: admin-dashboard.php');
    exit;
} else {
    // فشل تسجيل الدخول
    header('Location: admin-login.php?error=1');
    exit;
}
?>
