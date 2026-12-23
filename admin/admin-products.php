<?php
session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}

// استخدام إعداد الاتصال المركزي نفسه للموقع
require_once __DIR__ . '/../config.php';

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات");
}

mysqli_set_charset($conn, "utf8mb4");

// معالجة الحذف
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    
    // حذف صور المنتج
    $query = "SELECT image FROM products WHERE id = $delete_id";
    $result = mysqli_query($conn, $query);
    
    if ($result && $product = mysqli_fetch_assoc($result)) {
        if (!empty($product['image']) && file_exists($product['image'])) {
            unlink($product['image']);
        }
    }
    
    // حذف الصور الإضافية
    $query = "SELECT image_url FROM product_images WHERE product_id = $delete_id";
    $result = mysqli_query($conn, $query);
    
    if ($result) {
        while ($img = mysqli_fetch_assoc($result)) {
            if (file_exists($img['image_url'])) {
                unlink($img['image_url']);
            }
        }
    }
    
    // حذف من قاعدة البيانات
    mysqli_query($conn, "DELETE FROM product_images WHERE product_id = $delete_id");
    mysqli_query($conn, "DELETE FROM products WHERE id = $delete_id");
    
    header('Location: admin-products.php?msg=deleted');
    exit;
}

// جلب المنتجات
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$category = isset($_GET['category']) ? mysqli_real_escape_string($conn, trim($_GET['category'])) : '';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$per_page = 20;
$offset = ($page - 1) * $per_page;

$where_conditions = [];

if (!empty($search)) {
    $where_conditions[] = "(name LIKE '%$search%' OR description LIKE '%$search%')";
}

if (!empty($category)) {
    $where_conditions[] = "category = '$category'";
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// عدد المنتجات
$count_query = "SELECT COUNT(*) as total FROM products $where_clause";
$result = mysqli_query($conn, $count_query);
$row = mysqli_fetch_assoc($result);
$total_products = $row['total'];
$total_pages = ceil($total_products / $per_page);

// جلب المنتجات
$query = "SELECT * FROM products $where_clause ORDER BY id DESC LIMIT $per_page OFFSET $offset";
$products_result = mysqli_query($conn, $query);
$products = [];
if ($products_result) {
    while ($row = mysqli_fetch_assoc($products_result)) {
        $products[] = $row;
    }
}

// جلب التصنيفات
$categories = [];
$result = mysqli_query($conn, "SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != ''");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row['category'];
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المنتجات - Banda Kids</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f6fa; color: #2c3e50; padding: 20px; }
        .container { max-width: 1400px; margin: 0 auto; }
        .header { background: white; padding: 20px 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .header h1 { color: #2c3e50; font-size: 28px; }
        .products-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px; }
        .search-filter { display: flex; gap: 10px; flex-wrap: wrap; }
        .search-box, .filter-select { padding: 10px 15px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        .search-box { min-width: 250px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.3s ease; }
        .btn-add { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .btn-primary { background: #667eea; color: white; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }
        .table-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .product-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: transform 0.3s ease; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .product-image { width: 100%; height: 200px; object-fit: cover; }
        .product-info { padding: 15px; }
        .product-name { font-weight: 600; margin-bottom: 10px; color: #2c3e50; }
        .product-price { font-size: 18px; color: #667eea; font-weight: bold; margin-bottom: 10px; }
        .product-actions { display: flex; gap: 10px; margin-top: 15px; }
        .btn-edit, .btn-delete { flex: 1; padding: 8px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; }
        .btn-edit { background: #3498db; color: white; }
        .btn-delete { background: #e74c3c; color: white; }
        .pagination { display: flex; justify-content: center; gap: 10px; margin-top: 30px; }
        .pagination a { padding: 8px 12px; background: white; border: 1px solid #ddd; border-radius: 5px; text-decoration: none; color: #2c3e50; }
        .pagination a.active { background: #667eea; color: white; border-color: #667eea; }
        .alert { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .back-btn { display: inline-block; padding: 10px 20px; background: #95a5a6; color: white; border-radius: 5px; text-decoration: none; margin-bottom: 20px; }
        .back-btn:hover { background: #7f8c8d; }
    </style>
</head>
<body>
    <div class="container">
        <a href="admin-dashboard.php" class="back-btn"><i class="fas fa-arrow-right"></i> العودة للوحة التحكم</a>
        
        <div class="header">
            <h1><i class="fas fa-box"></i> إدارة المنتجات</h1>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> تم حذف المنتج بنجاح
        </div>
        <?php endif; ?>

        <div class="table-card">
            <div class="products-header">
                <div class="search-filter">
                    <form method="GET" style="display: flex; gap: 10px;">
                        <input type="text" name="search" class="search-box" placeholder="ابحث عن منتج..." value="<?php echo htmlspecialchars($search); ?>">
                        <select name="category" class="filter-select">
                            <option value="">جميع التصنيفات</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $category == $cat ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> بحث</button>
                    </form>
                </div>
                <a href="admin-product-add.php" class="btn btn-add"><i class="fas fa-plus"></i> إضافة منتج جديد</a>
            </div>

            <div class="products-grid">
                <?php foreach ($products as $product): 
                    $image = !empty($product['image']) && file_exists($product['image']) ? $product['image'] : 'uploads/default.png';
                ?>
                <div class="product-card">
                    <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                    <div class="product-info">
                        <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                        <div class="product-price">₪<?php echo number_format($product['price'], 2); ?></div>
                        <?php if (!empty($product['old_price']) && $product['old_price'] > $product['price']): 
                            $discount = (($product['old_price'] - $product['price']) / $product['old_price']) * 100;
                        ?>
                        <div style="color: #e74c3c; font-size: 12px;">خصم <?php echo round($discount); ?>%</div>
                        <?php endif; ?>
                        <div style="color: #7f8c8d; font-size: 12px; margin-top: 5px;">التصنيف: <?php echo htmlspecialchars($product['category']); ?></div>
                        <div class="product-actions">
                            <a href="admin-product-edit.php?id=<?php echo $product['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i> تعديل</a>
                            <button onclick="deleteProduct(<?php echo $product['id']; ?>)" class="btn-delete"><i class="fas fa-trash"></i> حذف</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>" class="<?php echo $page == $i ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function deleteProduct(id) {
            if (confirm('هل أنت متأكد من حذف هذا المنتج؟')) {
                window.location.href = 'admin-products.php?delete=' + id;
            }
        }
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>
