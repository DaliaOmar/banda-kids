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

if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $res = $connect->query("SELECT image FROM products WHERE id=$id");
    if($res && $res->num_rows > 0){
        $row = $res->fetch_assoc();
        if(file_exists($row['image'])) unlink($row['image']);
    }
    $connect->query("DELETE FROM products WHERE id=$id");
    header("Location: products.php");
    exit;
}

$products = $connect->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إدارة المنتجات</title>
<style>
body{font-family:Arial;background:#f7f7f7;padding:20px;}
table{width:100%;background:#fff;border-collapse:collapse;border-radius:10px;overflow:hidden;}
th,td{padding:12px;border-bottom:1px solid #eee;text-align:center;}
th{background:#333;color:#fff;}
img{width:70px;border-radius:6px;}
a.btn{display:inline-block;padding:6px 12px;margin:2px;background:#3498db;color:#fff;text-decoration:none;border-radius:5px;}
a.delete{background:#e74c3c;}
</style>
</head>
<body>
<h1>إدارة المنتجات</h1>
<a href="add_product.php" class="btn">إضافة منتج جديد</a>
<table>
<tr><th>الصورة</th><th>الاسم</th><th>السعر</th><th>السعر قبل الخصم</th><th>الحجم</th><th>الوصف</th><th>نسبة الخصم %</th><th>الفئة</th><th>الكمية</th><th>خيارات</th></tr>
<?php while($p = $products->fetch_assoc()): ?>
<tr>
<td><img src="<?= $p['image'] ?>" alt=""></td><td><?= $p['name'] ?></td><td><?= $p['price'] ?> ILS </td><td><?= $p['old_price'] ?> ILS</td><td><?= $p['sizes'] ?></td><td><?= $p['description'] ?></td><td><?= $p['discount_percent'] ?></td><td><?= $p['category'] ?></td><td><?= $p['quantity'] ?></td>
<td><a href="edit_product.php?id=<?= $p['id'] ?>" class="btn">تعديل</a><a href="?delete=<?= $p['id'] ?>" class="btn delete" onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">حذف</a></td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
