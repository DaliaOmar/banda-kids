<?php
include 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
    
    // التحقق من البيانات
    if ($product_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'معرف المنتج غير صحيح']);
        exit;
    }
    
    if ($rating < 1 || $rating > 5) {
        echo json_encode(['success' => false, 'message' => 'التقييم يجب أن يكون بين 1 و 5']);
        exit;
    }
    
    if (empty($name) || strlen($name) < 2) {
        echo json_encode(['success' => false, 'message' => 'الرجاء إدخال الاسم']);
        exit;
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'الرجاء إدخال بريد إلكتروني صحيح']);
        exit;
    }
    
    if (empty($comment) || strlen($comment) < 10) {
        echo json_encode(['success' => false, 'message' => 'التعليق يجب أن يكون 10 أحرف على الأقل']);
        exit;
    }
    
    // تنظيف البيانات
    $name = $conn->real_escape_string($name);
    $email = $conn->real_escape_string($email);
    $comment = $conn->real_escape_string($comment);
    
    // إدراج التقييم في قاعدة البيانات (approved = 0 يعني في انتظار الموافقة)
    $sql = "INSERT INTO product_reviews (product_id, customer_name, customer_email, rating, comment, approved, created_at) 
            VALUES ($product_id, '$name', '$email', $rating, '$comment', 0, NOW())";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'تم إرسال تقييمك بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'حدث خطأ في قاعدة البيانات']);
    }
    
} else {
    echo json_encode(['success' => false, 'message' => 'طريقة الطلب غير صحيحة']);
}

$conn->close();
?>