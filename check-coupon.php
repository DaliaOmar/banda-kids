<?php
include 'config.php';

header('Content-Type: application/json');

// التحقق من وجود الكود
if (!isset($_POST['code']) || !isset($_POST['subtotal'])) {
    echo json_encode([
        'success' => false,
        'message' => 'بيانات غير كاملة'
    ]);
    exit;
}

$code = $conn->real_escape_string($_POST['code']);
$subtotal = floatval($_POST['subtotal']);

// البحث عن الكود
$sql = "SELECT * FROM coupons WHERE code = '$code' AND status = 'active'";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'كود الخصم غير صحيح أو منتهي الصلاحية'
    ]);
    exit;
}

$coupon = $result->fetch_assoc();

// التحقق من تاريخ الصلاحية
$now = date('Y-m-d H:i:s');
if ($coupon['start_date'] && $coupon['start_date'] > $now) {
    echo json_encode([
        'success' => false,
        'message' => 'كود الخصم لم يبدأ بعد'
    ]);
    exit;
}

if ($coupon['end_date'] && $coupon['end_date'] < $now) {
    echo json_encode([
        'success' => false,
        'message' => 'كود الخصم منتهي الصلاحية'
    ]);
    exit;
}

// التحقق من الحد الأدنى للطلب
if ($subtotal < $coupon['min_order_amount']) {
    echo json_encode([
        'success' => false,
        'message' => 'الحد الأدنى للطلب هو ₪' . number_format($coupon['min_order_amount'], 2)
    ]);
    exit;
}

// التحقق من عدد مرات الاستخدام
if ($coupon['usage_limit'] && $coupon['used_count'] >= $coupon['usage_limit']) {
    echo json_encode([
        'success' => false,
        'message' => 'كود الخصم وصل للحد الأقصى من الاستخدام'
    ]);
    exit;
}

// حساب الخصم
$discount = 0;
if ($coupon['discount_type'] === 'percentage') {
    $discount = $subtotal * ($coupon['discount_value'] / 100);
    
    // التحقق من الحد الأقصى للخصم
    if ($coupon['max_discount_amount'] && $discount > $coupon['max_discount_amount']) {
        $discount = $coupon['max_discount_amount'];
    }
} else {
    // خصم ثابت
    $discount = $coupon['discount_value'];
}

// التأكد من أن الخصم لا يتجاوز المجموع الفرعي
if ($discount > $subtotal) {
    $discount = $subtotal;
}

echo json_encode([
    'success' => true,
    'message' => 'تم تطبيق كود الخصم بنجاح',
    'discount' => number_format($discount, 2),
    'coupon_code' => $code,
    'discount_type' => $coupon['discount_type'],
    'discount_value' => $coupon['discount_value']
]);

$conn->close();
?>