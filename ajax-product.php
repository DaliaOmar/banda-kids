<?php
include 'config.php';

header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        
        // معالجة الأحجام - تقسيمها إلى array
        $sizes = [];
        if (!empty($product['sizes'])) {
            // تقسيم النص حسب الفاصلة وتنظيف المسافات
            $sizes = array_map('trim', explode(',', $product['sizes']));
            // إزالة القيم الفارغة
            $sizes = array_filter($sizes);
        }
        
        // معالجة الصورة - الصور مخزنة مع المسار الكامل
        $image = $product['image'];
        if (!empty($image)) {
            // إذا كانت هناك صور متعددة، خذ الأولى
            $image = trim(explode(',', $image)[0]);
        } else {
            $image = "uploads/default.png";
        }
        
        echo json_encode([
            'status' => 1,
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'old_price' => $product['old_price'],
            'description' => $product['description'],
            'image' => $image,
            'category' => $product['category'],
            'sizes' => $sizes // إرسال كـ array
        ]);
    } else {
        echo json_encode(['status' => 0, 'message' => 'المنتج غير موجود']);
    }
} else {
    echo json_encode(['status' => 0, 'message' => 'لم يتم تحديد معرف المنتج']);
}

$conn->close();
?>