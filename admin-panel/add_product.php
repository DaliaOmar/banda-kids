<?php
header('Location: ../admin/admin-product-add.php');
exit;
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

// استخدام إعداد الاتصال المركزي نفسه للموقع
require_once __DIR__ . '/../config.php';
$connect = $conn;

// التأكد من وجود مجلد uploads
$uploadDir = "../uploads/";
if(!is_dir($uploadDir)){
    mkdir($uploadDir, 0755, true);
}

$msg = "";

if(isset($_POST['name'])){
    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $old_price = $_POST['old_price'];
    $sizes = trim($_POST['sizes']); // مثال: "3-6 أشهر,6-9 أشهر,9-12 أشهر"
    $description = trim($_POST['description']);
    $discount_percent = !empty($_POST['discount_percent']) ? $_POST['discount_percent'] : 0;
    $category = trim($_POST['category']);
    $quantity = $_POST['quantity'];

    // التحقق من وجود صورة
    if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if(!in_array($_FILES['image']['type'], $allowedTypes)){
            $msg = "صيغة الصورة غير مدعومة. استخدم JPEG أو PNG أو GIF.";
        } else {
            // اسم فريد للصورة
            $fileName   = time() . "_" . basename($_FILES['image']['name']);
            $uploadPath = $uploadDir . $fileName;   // ../uploads/xxx.jpg
            $dbPath     = "uploads/" . $fileName;   // uploads/xxx.jpg
            
            if(move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)){
            
                $stmt = $connect->prepare("
                    INSERT INTO products
                    (name, price, old_price, sizes, description, discount_percent, category, quantity, image)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->bind_param("sddsssiss", $name, $price, $old_price, $sizes, $description, $discount_percent, $category, $quantity, $dbPath
            );

                if($stmt->execute()){
                    $msg = "تم إضافة المنتج بنجاح";
                } else {
                    $msg = "خطأ في إضافة المنتج: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $msg = "حدث خطأ أثناء رفع الصورة";
            }
        }
    } else {
        $msg = "يرجى اختيار صورة للمنتج";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إضافة منتج</title>
<style>
body{font-family:Arial;background:#f7f7f7;padding:20px;}
.box{background:#fff;padding:20px;border-radius:10px;width:500px;margin:auto;}
input, textarea, select{width:100%;padding:10px;margin:10px 0;border:1px solid #ddd;border-radius:6px;}
button{padding:12px;width:100%;background:#3498db;border:none;color:#fff;border-radius:6px;font-size:16px;}
p.msg{padding:10px;background:#dff0d8;border:1px solid #3c763d;color:#3c763d;border-radius:6px;}
p.error{padding:10px;background:#f2dede;border:1px solid #a94442;color:#a94442;border-radius:6px;}
</style>
</head>
<body>

<h1>إضافة منتج جديد</h1>

<div class="box">
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="اسم المنتج" required>
    <input type="number" step="0.01" name="price" placeholder="السعر" required>
    <input type="number" step="0.01" name="old_price" placeholder="السعر قبل الخصم" required>
    <input type="text" name="sizes" placeholder="الأحجام (افصل بين الأحجام بفواصل، مثال: 3-6 أشهر,6-9 أشهر)" required>
    <textarea name="description" placeholder="وصف المنتج" required></textarea>
    <input type="number" name="discount_percent" placeholder="نسبة الخصم %" min="0" max="100">
    <input type="text" name="category" placeholder="الفئة (بناتي, ولادي, أكسسوارات…)" required>
    <input type="number" name="quantity" placeholder="الكمية المتوفرة" min="1" required>
    <input type="file" name="image" required>
    <button>إضافة</button>
</form>
<?php 
if(!empty($msg)){
    echo "<p class='" . (strpos($msg, 'خطأ') !== false || strpos($msg, 'غير مدعومة') !== false ? "error" : "msg") . "'>$msg</p>";
}
?>
</div>

</body>
</html>
