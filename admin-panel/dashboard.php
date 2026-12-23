<?php
header('Location: ../admin/admin-dashboard.php');
exit;
session_start();
if(!isset($_SESSION['admin'])){ header("Location: login.php"); }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم</title>
<style>
    body{font-family:Arial;background:#f7f7f7;padding:30px;}
    .menu a{
        display:block;
        width:250px;
        padding:15px;
        margin:10px 0;
        background:#3498db;
        color:#fff;
        text-decoration:none;
        border-radius:8px;
        font-size:18px;
        text-align:center;
    }
</style>
</head>
<body>

<h1>مرحباً داليا – لوحة التحكم</h1>

<div class="menu">
    <a href="products.php">إدارة المنتجات</a>
    <a href="add_product.php">إضافة منتج جديد</a>
    <a href="admin_orders.php">إدارة الطلبات</a>
    <a href="logout.php" style="background:#e74c3c;">تسجيل خروج</a>
</div>

</body>
</html>
