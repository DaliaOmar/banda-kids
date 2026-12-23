<?php
/**
 * ملف الإعدادات الرئيسي - Banda Kids
 * config.php
 */

// عرض الأخطاء
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);


// ===================================
// إعدادات قاعدة البيانات
// ===================================
$servername = getenv('BANDA_DB_HOST') ?: "localhost";
$username = getenv('BANDA_DB_USER') ?: "root";
$password = getenv('BANDA_DB_PASSWORD') ?: "";
$dbname = getenv('BANDA_DB_NAME') ?: "banda_kids";
$port = (int) (getenv('BANDA_DB_PORT') ?: 3307);

// الاتصال بقاعدة البيانات
$conn = mysqli_connect($servername, $username, $password, $dbname, $port);

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

// تعيين الترميز
mysqli_set_charset($conn, "utf8mb4");

// ===================================
// إعدادات الموقع
// ===================================
define('SITE_NAME', 'Banda Kids');
define('SITE_URL', rtrim(getenv('BANDA_SITE_URL') ?: 'http://localhost/banda-kids', '/'));
define('ADMIN_URL', SITE_URL . '/admin');

// ===================================
// إعدادات الجلسات
// ===================================
define('SESSION_LIFETIME', 7200); // ساعتين
define('COOKIE_HTTPONLY', true);
define('COOKIE_SECURE', (getenv('BANDA_COOKIE_SECURE') ?: '0') === '1'); // فعّلها مع HTTPS في الإنتاج

// ===================================
// إعدادات الأمان
// ===================================
define('ENCRYPTION_KEY', getenv('BANDA_ENCRYPTION_KEY') ?: 'change-this-in-production');
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 15); // بالدقائق

// ===================================
// إعدادات الرفع
// ===================================
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// ===================================
// دوال مساعدة عامة
// ===================================

/**
 * تنظيف المدخلات
 */
function clean_input($data) {
    global $conn;
    if (is_array($data)) {
        return array_map('clean_input', $data);
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return mysqli_real_escape_string($conn, $data);
}

/**
 * التحقق من تسجيل دخول الإدارة
 */
function is_admin_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * التحقق من الصلاحيات
 */
function check_admin_permission($required_role = 'admin') {
    if (!is_admin_logged_in()) {
        header('Location: admin-login.php');
        exit;
    }
    
    $user_role = $_SESSION['admin_role'] ?? '';
    
    $roles_hierarchy = [
        'superadmin' => 3,
        'admin' => 2,
        'editor' => 1
    ];
    
    $required_level = $roles_hierarchy[$required_role] ?? 0;
    $user_level = $roles_hierarchy[$user_role] ?? 0;
    
    if ($user_level < $required_level) {
        die('غير مصرح لك بالوصول إلى هذه الصفحة');
    }
}

/**
 * توليد رمز CSRF
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * التحقق من رمز CSRF
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * إعادة التوجيه
 */
function redirect($url, $status_code = 302) {
    header('Location: ' . $url, true, $status_code);
    exit;
}

/**
 * عرض رسالة فلاش
 */
function set_flash_message($message, $type = 'success') {
    $_SESSION['flash_message'] = [
        'message' => $message,
        'type' => $type
    ];
}

/**
 * الحصول على رسالة فلاش
 */
function get_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

/**
 * تنسيق التاريخ
 */
function format_date($date, $format = 'Y-m-d H:i:s') {
    if (empty($date)) return '';
    $timestamp = is_numeric($date) ? $date : strtotime($date);
    return date($format, $timestamp);
}

/**
 * تنسيق السعر
 */
function format_price($price, $currency = '₪') {
    return $currency . number_format($price, 2);
}

/**
 * رفع صورة
 */
function upload_image($file, $directory = 'uploads/') {
    // التحقق من وجود مجلد الرفع
    if (!file_exists($directory)) {
        mkdir($directory, 0755, true);
    }
    
    // التحقق من نوع الملف
    $allowed_types = ALLOWED_IMAGE_TYPES;
    if (!in_array($file['type'], $allowed_types)) {
        throw new Exception('نوع الملف غير مدعوم');
    }
    
    // التحقق من حجم الملف
    if ($file['size'] > MAX_FILE_SIZE) {
        throw new Exception('حجم الملف كبير جداً');
    }
    
    // توليد اسم فريد
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = $directory . $filename;
    
    // رفع الملف
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return $filepath;
    }
    
    throw new Exception('فشل رفع الملف');
}

/**
 * حذف ملف
 */
function delete_file($filepath) {
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return false;
}

/**
 * تنفيذ استعلام آمن
 */
function db_query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    if (!$result) {
        error_log("Database query error: " . mysqli_error($conn));
        return false;
    }
    return $result;
}

/**
 * جلب صف واحد
 */
function db_fetch($query) {
    $result = db_query($query);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

/**
 * جلب جميع الصفوف
 */
function db_fetch_all($query) {
    $result = db_query($query);
    if ($result) {
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    return [];
}

/**
 * إدراج بيانات
 */
function db_insert($table, $data) {
    global $conn;
    
    $columns = array_keys($data);
    $values = array_values($data);
    
    $columns_str = '`' . implode('`, `', $columns) . '`';
    $placeholders = "'" . implode("', '", array_map(function($val) use ($conn) {
        return mysqli_real_escape_string($conn, $val);
    }, $values)) . "'";
    
    $query = "INSERT INTO `$table` ($columns_str) VALUES ($placeholders)";
    
    if (db_query($query)) {
        return mysqli_insert_id($conn);
    }
    
    return false;
}

/**
 * تحديث بيانات
 */
function db_update($table, $data, $where) {
    global $conn;
    
    $set = [];
    foreach ($data as $key => $value) {
        $value = mysqli_real_escape_string($conn, $value);
        $set[] = "`$key` = '$value'";
    }
    $set_str = implode(', ', $set);
    
    $query = "UPDATE `$table` SET $set_str WHERE $where";
    
    return db_query($query);
}

/**
 * حذف بيانات
 */
function db_delete($table, $where) {
    $query = "DELETE FROM `$table` WHERE $where";
    return db_query($query);
}

/**
 * عدد الصفوف
 */
function db_count($query) {
    $result = db_query($query);
    if ($result) {
        $row = mysqli_fetch_row($result);
        return (int)$row[0];
    }
    return 0;
}

// ===================================
// بدء الجلسة
// ===================================
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_lifetime', SESSION_LIFETIME);
    ini_set('session.cookie_httponly', COOKIE_HTTPONLY);
    ini_set('session.cookie_secure', COOKIE_SECURE);
    session_start();
}

// ===================================
// إعداد المنطقة الزمنية
// ===================================
date_default_timezone_set('Asia/Jerusalem');

// ===================================
// إعداد معالجة الأخطاء
// ===================================
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/logs/php_errors.log');
?>
