<?php
include 'config.php';

// التحقق من أن الطلب POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: shoping-cart.php');
    exit;
}

// استقبال البيانات
$user_name = $conn->real_escape_string($_POST['user_name']);
$phone = $conn->real_escape_string($_POST['phone']);
$city = $conn->real_escape_string($_POST['city']);
$address = $conn->real_escape_string($_POST['address']);
$cart_data = $_POST['cart_data'];
$subtotal = floatval($_POST['subtotal']);
$shipping = 0.0;
$discount = floatval($_POST['discount']);
$total = $subtotal - $discount;

// التحقق من البيانات
if (empty($user_name) || empty($phone) || empty($city) || empty($address) || empty($cart_data)) {
    header('Location: shoping-cart.php?error=missing_data');
    exit;
}

// فك تشفير بيانات السلة
$cart = json_decode($cart_data, true);

if (empty($cart)) {
    header('Location: shoping-cart.php?error=empty_cart');
    exit;
}

// التحقق من كود الخصم إذا تم تطبيقه
$coupon_code = '';
if ($discount > 0 && isset($_POST['coupon_code'])) {
    $coupon_code = $conn->real_escape_string($_POST['coupon_code']);
    
    // تحديث عدد الاستخدامات للكوبون
    $sql_coupon = "UPDATE coupons SET used_count = used_count + 1 WHERE code = '$coupon_code' AND status = 'active'";
    $conn->query($sql_coupon);
}

// إنشاء رقم طلب فريد
$order_number = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);

// إدخال الطلب في قاعدة البيانات
$sql = "INSERT INTO orders (
    order_number,
    user_name,
    phone,
    city,
    address,
    subtotal,
    shipping_cost,
    discount,
    total,
    status,
    created_at
) VALUES (
    '$order_number',
    '$user_name',
    '$phone',
    '$city',
    '$address',
    $subtotal,
    $shipping,
    $discount,
    $total,
    'pending',
    NOW()
)";

if ($conn->query($sql)) {
    $order_id = $conn->insert_id;
    
    // إدخال تفاصيل الطلب (المنتجات)
    foreach ($cart as $item) {
        $product_id = intval($item['id']);
        $product_name = $conn->real_escape_string($item['name']);
        $product_price = floatval($item['price']);
        $product_size = $conn->real_escape_string($item['size']);
        $product_quantity = intval($item['quantity']);
        $item_total = $product_price * $product_quantity;
        
        $sql_item = "INSERT INTO order_items (
            order_id,
            product_id,
            product_name,
            product_price,
            product_size,
            quantity,
            item_total
        ) VALUES (
            $order_id,
            $product_id,
            '$product_name',
            $product_price,
            '$product_size',
            $product_quantity,
            $item_total
        )";
        
        $conn->query($sql_item);
    }
    
    // إعادة توجيه إلى صفحة تأكيد الطلب
    header('Location: order-confirmation.php?order=' . $order_number);
    exit;
    
} else {
    header('Location: shoping-cart.php?error=database_error');
    exit;
}

$conn->close();
?>
