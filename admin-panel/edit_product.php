<?php
header('Location: ../admin/admin-products.php');
exit;
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../config.php';
$connect = $conn;

$msg = "";

if(!isset($_GET['id'])){
    header("Location: products.php");
    exit;
}

$id = intval($_GET['id']);

// جلب بيانات المنتج
$res = $connect->query("SELECT * FROM products WHERE id=$id");
if($res->num_rows == 0){
    die("المنتج غير موجود");
}
$product = $res->fetch_assoc();

// تحديث المنتج
if(isset($_POST['name'])){
    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $old_price = $_POST['old_price'];
    $sizes = trim($_POST['sizes']);
    $description = trim($_POST['description']);
    $discount_percent = !empty($_POST['discount_percent']) ? $_POST['discount_percent'] : 0;
    $category = trim($_POST['category']);
    $quantity = $_POST['quantity'];

    $file = $product['image'];
    if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if(in_array($_FILES['image']['type'], $allowedTypes)){
            $newFile = "../uploads/" . time() . "_" . basename($_FILES['image']['name']);
            if(move_uploaded_file($_FILES['image']['tmp_name'], $newFile)){
                if(file_exists($file)) unlink($file);
                $file = $newFile;
            } else {
                $msg = "خطأ أثناء رفع الصورة الجديدة";
            }
        } else {
            $msg = "صيغة الصورة غير مدعومة";
        }
    }

    if(empty($msg)){
        $stmt = $connect->prepare("
            UPDATE products SET name=?, price=?, old_price=?, sizes=?, description=?, discount_percent=?, category=?, quantity=?, image=? WHERE id=?
        ");
        $stmt->bind_param("sddsssissi", $name, $price, $old_price, $sizes, $description, $discount_percent, $category, $quantity, $file, $id);
        if($stmt->execute()){
            $msg = "تم تحديث المنتج بنجاح";
            $product = $connect->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
        } else {
            $msg = "خطأ في التحديث: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تعديل المنتج</title>
<style>
body{font-family:Arial;background:#f7f7f7;padding:20px;}
.box{background:#fff;padding:20px;border-radius:10px;width:500px;margin:auto;}
input, textarea, select{width:100%;padding:10px;margin:10px 0;border:1px solid #ddd;border-radius:6px;}
button{padding:12px;width:100%;background:#3498db;border:none;color:#fff;border-radius:6px;font-size:16px;}
p.msg{padding:10px;background:#dff0d8;border:1px solid #3c763d;color:#3c763d;border-radius:6px;}
p.error{padding:10px;background:#f2dede;border:1px solid #a94442;color:#a94442;border-radius:6px;}
img{width:100px;margin-bottom:10px;}
</style>
</head>
<body>

<h1>تعديل المنتج</h1>

<div class="box">
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" value="<?= $product['name'] ?>" placeholder="اسم المنتج" required>
    <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" placeholder="السعر" required>
    <input type="number" step="0.01" name="old_price" value="<?= $product['old_price'] ?>" placeholder="السعر قبل الخصم" required>
    <input type="text" name="sizes" value="<?= $product['sizes'] ?>" placeholder="الأحجام" required>
    <textarea name="description" placeholder="وصف المنتج" required><?= $product['description'] ?></textarea>
    <input type="number" name="discount_percent" value="<?= $product['discount_percent'] ?>" placeholder="نسبة الخصم %" min="0" max="100">
    <input type="text" name="category" value="<?= $product['category'] ?>" placeholder="الفئة" required>
    <input type="number" name="quantity" value="<?= $product['quantity'] ?>" placeholder="الكمية" min="1" required>
    <img src="<?= $product['image'] ?>" alt="صورة المنتج">
    <input type="file" name="image">
    <button>تحديث</button>
</form>
<?php 
if(!empty($msg)){
    echo "<p class='" . (strpos($msg, 'خطأ') !== false || strpos($msg, 'غير مدعومة') !== false ? "error" : "msg") . "'>$msg</p>";
}
?>
</div>

</body>
</html>
