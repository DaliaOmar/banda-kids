<?php
header('Location: ../admin/admin-orders.php');
exit;
require_once __DIR__ . '/../config.php';
$connect = $conn;

$order_id = $_GET['id'];

$order = $connect->query("SELECT * FROM orders WHERE id = $order_id")->fetch_assoc();
$items = $connect->query("SELECT * FROM order_items WHERE order_id = $order_id");

// تحديث الحالة
if(isset($_POST['status'])){
    $new_status = $_POST['status'];
    $connect->query("UPDATE orders SET status='$new_status' WHERE id=$order_id");
    header("Location: view_order.php?id=".$order_id);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تفاصيل الطلب</title>
<style>
    body{
        font-family: Arial;
        background:#f7f7f7;
        padding:20px;
    }
    .box{
        background:#fff;
        padding:20px;
        margin-bottom:20px;
        border-radius:10px;
        box-shadow:0 0 10px #ddd;
    }
    table{width:100%; border-collapse:collapse;}
    th,td{padding:10px; border-bottom:1px solid #eee; text-align:center;}
    th{background:#333; color:#fff;}
    img{width:70px; border-radius:6px;}
    select{padding:8px;}
    button{padding:10px 18px; background:#3498db; color:#fff; border:none; border-radius:5px; cursor:pointer;}
</style>
</head>
<body>

<h1>تفاصيل الطلب رقم #<?= $order_id ?></h1>

<div class="box">
<h2>بيانات العميل</h2>
<p><strong>الاسم:</strong> <?= $order['full_name'] ?></p>
<p><strong>الجوال:</strong> <?= $order['phone'] ?></p>
<p><strong>المدينة:</strong> <?= $order['city'] ?></p>
<p><strong>العنوان:</strong> <?= $order['address'] ?></p>
<p><strong>إجمالي الطلب:</strong> <?= $order['total_price'] ?> EGP</p>
</div>

<div class="box">
<h2>المنتجات</h2>
<table>
<tr>
    <th>الصورة</th>
    <th>الاسم</th>
    <th>الحجم</th>
    <th>الكمية</th>
    <th>السعر</th>
</tr>
<?php while($it = $items->fetch_assoc()): ?>
<tr>
    <td><img src="<?= $it['image'] ?>"></td>
    <td><?= $it['product_name'] ?></td>
    <td><?= $it['sizes'] ?></td>
    <td><?= $it['quantity'] ?></td>
    <td><?= $it['price'] ?> EGP</td>
</tr>
<?php endwhile; ?>
</table>
</div>

<div class="box">
<h2>تحديث حالة الطلب</h2>
<form method="POST">
    <select name="status">
        <option value="new" <?= $order['status']=='new'?'selected':'' ?>>جديد</option>
        <option value="processing" <?= $order['status']=='processing'?'selected':'' ?>>قيد التجهيز</option>
        <option value="done" <?= $order['status']=='done'?'selected':'' ?>>مكتمل</option>
        <option value="cancelled" <?= $order['status']=='cancelled'?'selected':'' ?>>ملغي</option>
    </select>
    <button type="submit">تحديث</button>
</form>
</div>

</body>
</html>
