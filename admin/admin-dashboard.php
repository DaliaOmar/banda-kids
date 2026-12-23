<?php
session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}

// معالجة تسجيل الخروج
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header('Location: admin-login.php?msg=logged_out');
    exit;
}

$admin_name = $_SESSION['admin_name'] ?? 'المدير';
$admin_username = $_SESSION['admin_username'] ?? 'admin';

// استخدام إعداد الاتصال المركزي نفسه للموقع
require_once __DIR__ . '/../config.php';

// إحصائيات افتراضية
$total_products = 0;
$total_orders = 0;
$total_customers = 0;
$total_sales = 0;

if ($conn) {
    mysqli_set_charset($conn, "utf8mb4");
    
    // عدد المنتجات
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM products");
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $total_products = $row['count'];
    }
    
    // عدد الطلبات
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders");
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $total_orders = $row['count'];
    }
    
  
    
    
    // عدد العملاء الفريدين بحسب رقم الهاتف
    $result = mysqli_query($conn, "SELECT COUNT(DISTINCT phone) as count FROM orders WHERE phone IS NOT NULL AND phone != ''");
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $total_customers = $row['count'];
    }

    // إجمالي المبيعات
    $result = mysqli_query($conn, "SELECT SUM(total) as sum FROM orders WHERE status != 'cancelled'");
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $total_sales = $row['sum'] ?? 0;
    }
    
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - Banda Kids</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
            color: #2c3e50;
        }

        .sidebar {
            position: fixed;
            right: 0;
            top: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            box-shadow: -2px 0 10px rgba(0,0,0,0.1);
            overflow-y: auto;
            z-index: 1000;
        }

        .logo {
            text-align: center;
            padding: 20px 0;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 30px;
        }

        .logo h2 {
            color: white;
            font-size: 24px;
            margin-top: 10px;
        }

        .logo i {
            font-size: 50px;
            color: #ffd700;
        }

        .menu {
            list-style: none;
        }

        .menu li {
            margin-bottom: 5px;
        }

        .menu a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,0.15);
            color: white;
            transform: translateX(-5px);
        }

        .menu a i {
            margin-left: 12px;
            font-size: 18px;
            width: 25px;
        }

        .main-content {
            margin-right: 260px;
            padding: 30px;
        }

        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #2c3e50;
            font-size: 28px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .stat-info h3 {
            color: #7f8c8d;
            font-size: 14px;
            font-weight: normal;
            margin-bottom: 10px;
        }

        .stat-info p {
            color: #2c3e50;
            font-size: 32px;
            font-weight: bold;
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .stat-icon.blue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .stat-icon.green { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; }
        .stat-icon.orange { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; }
        .stat-icon.purple { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .main-content {
                margin-right: 0;
            }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="logo">
            <i class="fas fa-baby"></i>
            <h2>Banda Kids</h2>
        </div>
        
        <ul class="menu">
            <li><a href="admin-dashboard.php" class="active"><i class="fas fa-home"></i> الرئيسية</a></li>
            <li><a href="admin-products.php"><i class="fas fa-box"></i> المنتجات</a></li>
            <li><a href="admin-orders.php"><i class="fas fa-shopping-cart"></i> الطلبات</a></li>
            <li><a href="admin-customers.php"><i class="fas fa-users"></i> العملاء</a></li>
            <li><a href="admin-settings.php"><i class="fas fa-cog"></i> الإعدادات</a></li>
            <li><a href="?action=logout"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="header">
            <h1>مرحباً بك في لوحة التحكم</h1>
            <div class="user-info">
                <div>
                    <strong><?php echo htmlspecialchars($admin_name); ?></strong>
                    <p style="font-size: 12px; color: #7f8c8d;">@<?php echo htmlspecialchars($admin_username); ?></p>
                </div>
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>إجمالي المبيعات</h3>
                    <p>₪<?php echo number_format($total_sales, 2); ?></p>
                </div>
                <div class="stat-icon blue">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3>الطلبات</h3>
                    <p><?php echo $total_orders; ?></p>
                </div>
                <div class="stat-icon green">
                    <i class="fas fa-shopping-bag"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3>المنتجات</h3>
                    <p><?php echo $total_products; ?></p>
                </div>
                <div class="stat-icon orange">
                    <i class="fas fa-box"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3>العملاء</h3>
                    <p><?php echo $total_customers; ?></p>
                </div>
                <div class="stat-icon purple">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
