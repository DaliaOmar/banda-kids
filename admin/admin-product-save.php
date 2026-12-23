<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'غير مصرح']);
    exit;
}

require_once __DIR__ . '/../config.php';

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    echo json_encode(['success' => false, 'message' => 'انتهت صلاحية النموذج، يرجى إعادة فتح الصفحة']);
    exit;
}

// دالة لتنظيف البيانات
function admin_clean_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

$uploaded_images = []; // لتجنب خطأ في catch إذا لم تُعرّف

try {
    // التحقق من البيانات المطلوبة
    if (empty($_POST['name']) || empty($_POST['price']) || empty($_POST['category'])) {
        throw new Exception('يرجى ملء جميع الحقول المطلوبة');
    }

    // التحقق من رفع صورة واحدة على الأقل
    if (empty($_FILES['images']['name'][0])) {
        throw new Exception('يرجى رفع صورة واحدة على الأقل');
    }

    // تنظيف البيانات
    $name = mysqli_real_escape_string($conn, admin_clean_input($_POST['name']));
    $price = floatval($_POST['price']);
    $old_price = !empty($_POST['old_price']) ? floatval($_POST['old_price']) : 0;
    $category = mysqli_real_escape_string($conn, admin_clean_input($_POST['category']));
    $description = mysqli_real_escape_string($conn, admin_clean_input($_POST['description'] ?? ''));
    $quantity = intval($_POST['quantity'] ?? 0);
    $sizes = mysqli_real_escape_string($conn, admin_clean_input($_POST['sizes'] ?? ''));

    // التحقق من السعر
    if ($price <= 0) {
        throw new Exception('السعر يجب أن يكون أكبر من صفر');
    }

    // إنشاء مجلد uploads إذا لم يكن موجوداً
    $upload_dir = 'uploads/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // رفع الصور
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 5 * 1024 * 1024; // 5MB

    foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
        if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
            $file_type = $_FILES['images']['type'][$key];
            if (!in_array($file_type, $allowed_types)) {
                throw new Exception('نوع الملف غير مدعوم. يرجى رفع صور فقط (JPG, PNG, GIF, WebP)');
            }

            $file_size = $_FILES['images']['size'][$key];
            if ($file_size > $max_size) {
                throw new Exception('حجم الصورة كبير جداً. الحد الأقصى 5MB');
            }

            $extension = pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION);
            $filename = 'product_' . time() . '_' . uniqid() . '.' . $extension;
            $filepath = $upload_dir . $filename;

            if (move_uploaded_file($tmp_name, $filepath)) {
                $uploaded_images[] = $filepath;
            } else {
                throw new Exception('فشل رفع الصورة');
            }
        }
    }

    if (empty($uploaded_images)) {
        throw new Exception('لم يتم رفع أي صورة بنجاح');
    }

    // بدء المعاملة
    mysqli_begin_transaction($conn);

    try {
        $main_image = mysqli_real_escape_string($conn, $uploaded_images[0]);
        $old_price_sql = $old_price > 0 ? $old_price : 'NULL';
        
        $query = "INSERT INTO products (name, price, old_price, category, description, image, sizes, quantity, created_at)
                  VALUES ('$name', $price, $old_price_sql, '$category', '$description', '$main_image', '$sizes', $quantity, NOW())";
        
        if (!mysqli_query($conn, $query)) {
            throw new Exception('فشل إضافة المنتج: ' . mysqli_error($conn));
        }

        $product_id = mysqli_insert_id($conn);

        // إدراج الصور الإضافية
        if (count($uploaded_images) > 1) {
            for ($i = 1; $i < count($uploaded_images); $i++) {
                $image_url = mysqli_real_escape_string($conn, $uploaded_images[$i]);
                $query = "INSERT INTO product_images (product_id, image_url, sort_order)
                          VALUES ($product_id, '$image_url', $i)";
                if (!mysqli_query($conn, $query)) {
                    throw new Exception('فشل إضافة الصور الإضافية: ' . mysqli_error($conn));
                }
            }
        }

        mysqli_commit($conn);

        echo json_encode([
            'success' => true,
            'message' => 'تم إضافة المنتج بنجاح',
            'product_id' => $product_id
        ]);

    } catch (Exception $e) {
        mysqli_rollback($conn);
        throw $e;
    }

} catch (Exception $e) {
    // حذف الصور المرفوعة في حالة الخطأ
    if (!empty($uploaded_images)) {
        foreach ($uploaded_images as $img) {
            if (file_exists($img)) unlink($img);
        }
    }

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>
