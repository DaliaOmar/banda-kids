<?php
header('Location: ../admin/admin-orders.php');
exit;
require_once __DIR__ . '/../config.php';
$connect = $conn;
$orders = $connect->query("SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إدارة الطلبات</title>
<style>
    body { font-family: Arial, sans-serif; background: #f7f7f7; padding: 30px; }
    h1 { margin-bottom: 20px; }
    table { width: 100%; background: #fff; border-collapse: collapse; border-radius: 10px; overflow: hidden; box-shadow: 0 0 10px #ddd; }
    th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: center; }
    th { background: #333; color: #fff; }
    tr:hover { background: #f1f1f1; }
    .btn { padding: 6px 12px; background: #3498db; color: #fff; text-decoration: none; border-radius: 5px; }
    .status { padding: 6px 12px; border-radius: 5px; font-weight: bold; }
    .new { background:#f1c40f; } .processing { background:#3498db; color:#fff; } .done { background:#2ecc71; color:#fff; } .cancelled { background:#e74c3c; color:#fff; }
</style>
</head>
<body>
<h1>لوحة إدارة الطلبات</h1>
<table><tr><th>ID</th><th>اسم العميل</th><th>الجوال</th><th>المدينة</th><th>الإجمالي</th><th>الحالة</th><th>عرض</th></tr>
<?php while($row = $orders->fetch_assoc()): ?>
<tr><td><?= $row['id'] ?></td><td><?= $row['full_name'] ?></td><td><?= $row['phone'] ?></td><td><?= $row['city'] ?></td><td><?= $row['total_price'] ?> EGP</td><td><span class="status <?= $row['status']=='new'?'new':'' ?> <?= $row['status']=='processing'?'processing':'' ?> <?= $row['status']=='done'?'done':'' ?> <?= $row['status']=='cancelled'?'cancelled':'' ?>"><?= $row['status'] ?></span></td><td><a class="btn" href="view_order.php?id=<?= $row['id'] ?>">تفاصيل</a></td></tr>
<?php endwhile; ?></table>
</body></html>
