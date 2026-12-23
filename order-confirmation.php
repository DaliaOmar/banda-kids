<?php
include 'config.php';

// التحقق من وجود رقم الطلب
if (!isset($_GET['order'])) {
    header('Location: index.php');
    exit;
}

$order_number = $conn->real_escape_string($_GET['order']);

// جلب بيانات الطلب
$sql = "SELECT * FROM orders WHERE order_number = '$order_number'";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    header('Location: index.php');
    exit;
}

$order = $result->fetch_assoc();

// جلب تفاصيل المنتجات
$sql_items = "SELECT * FROM order_items WHERE order_id = " . $order['id'];
$items_result = $conn->query($sql_items);

include 'header.php';
?>

<style>
.order-confirmation {
    min-height: 60vh;
}

.success-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    animation: scaleIn 0.5s ease;
}

.success-icon i {
    font-size: 40px;
    color: white;
}

@keyframes scaleIn {
    from {
        transform: scale(0);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

.order-details-box {
    background: #f9f9f9;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
}

.order-info-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #e6e6e6;
}

.order-info-row:last-child {
    border-bottom: none;
}

.order-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    background: white;
    border-radius: 8px;
    margin-bottom: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.order-item-img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 5px;
}

.order-item-details {
    flex: 1;
    text-align: right;
}

.order-summary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 10px;
    margin-top: 20px;
}

.order-summary-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
}

.order-summary-total {
    border-top: 2px solid rgba(255,255,255,0.3);
    margin-top: 10px;
    padding-top: 10px;
    font-size: 20px;
    font-weight: bold;
}
</style>

<div class="container order-confirmation">
    <div class="row p-t-80 p-b-80">
        <div class="col-md-8 m-auto">
            
            <!-- أيقونة النجاح -->
            <div class="text-center p-b-30">
                <div class="success-icon">
                    <i class="fa fa-check"></i>
                </div>
                <h2 class="mtext-109 cl2 p-b-10">تم استلام طلبك بنجاح!</h2>
                <p class="stext-113 cl6">شكراً لك على الطلب، سنتواصل معك قريباً</p>
            </div>

            <!-- تفاصيل الطلب -->
            <div class="order-details-box">
                <h4 class="mtext-106 cl2 p-b-20">
                    <i class="fa fa-file-text-o m-l-10"></i>
                    تفاصيل الطلب
                </h4>

                <div class="order-info-row">
                    <span class="stext-110 cl6">رقم الطلب:</span>
                    <strong class="stext-110 cl2"><?php echo $order['order_number']; ?></strong>
                </div>

                <div class="order-info-row">
                    <span class="stext-110 cl6">تاريخ الطلب:</span>
                    <strong class="stext-110 cl2"><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></strong>
                </div>

                <div class="order-info-row">
                    <span class="stext-110 cl6">حالة الطلب:</span>
                    <strong class="stext-110 cl2">قيد المعالجة</strong>
                </div>
            </div>

            <!-- بيانات العميل -->
            <div class="order-details-box">
                <h4 class="mtext-106 cl2 p-b-20">
                    <i class="fa fa-user m-l-10"></i>
                    بيانات العميل
                </h4>

                <div class="order-info-row">
                    <span class="stext-110 cl6">الاسم:</span>
                    <strong class="stext-110 cl2"><?php echo htmlspecialchars($order['user_name']); ?></strong>
                </div>

                <div class="order-info-row">
                    <span class="stext-110 cl6">رقم الجوال:</span>
                    <strong class="stext-110 cl2"><?php echo htmlspecialchars($order['phone']); ?></strong>
                </div>

                <div class="order-info-row">
                    <span class="stext-110 cl6">المدينة:</span>
                    <strong class="stext-110 cl2"><?php echo htmlspecialchars($order['city']); ?></strong>
                </div>

                <div class="order-info-row">
                    <span class="stext-110 cl6">العنوان:</span>
                    <strong class="stext-110 cl2"><?php echo htmlspecialchars($order['address']); ?></strong>
                </div>
            </div>

            <!-- المنتجات المطلوبة -->
            <div class="order-details-box">
                <h4 class="mtext-106 cl2 p-b-20">
                    <i class="fa fa-shopping-bag m-l-10"></i>
                    المنتجات المطلوبة
                </h4>

                <?php while ($item = $items_result->fetch_assoc()): ?>
                <div class="order-item">
                    <div class="order-item-details">
                        <div class="stext-110 cl2 p-b-5">
                            <strong><?php echo htmlspecialchars($item['product_name']); ?></strong>
                        </div>
                        <div class="stext-111 cl6">
                            <?php if (!empty($item['product_size'])): ?>
                                الحجم: <?php echo htmlspecialchars($item['product_size']); ?> | 
                            <?php endif; ?>
                            الكمية: <?php echo $item['quantity']; ?> × 
                            ₪<?php echo number_format($item['product_price'], 2); ?>
                        </div>
                    </div>
                    <div class="stext-110 cl2">
                        <strong>₪<?php echo number_format($item['item_total'], 2); ?></strong>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>

            <!-- ملخص الطلب -->
            <div class="order-summary">
                <h4 class="p-b-15" style="color: white; opacity: 0.9;">ملخص الطلب</h4>

                <div class="order-summary-row">
                    <span>المجموع الفرعي:</span>
                    <strong>₪<?php echo number_format($order['subtotal'], 2); ?></strong>
                </div>

                <div class="order-summary-row">
                    <span>الشحن:</span>
                    <strong><?php echo ((float)$order['shipping_cost'] > 0) ? '₪' . number_format($order['shipping_cost'], 2) : 'حسب شركة التوصيل'; ?></strong>
                </div>

                <?php if ($order['discount'] > 0): ?>
                <div class="order-summary-row">
                    <span>الخصم:</span>
                    <strong>-₪<?php echo number_format($order['discount'], 2); ?></strong>
                </div>
                <?php endif; ?>

                <div class="order-summary-row order-summary-total">
                    <span>الإجمالي:</span>
                    <strong>₪<?php echo number_format($order['total'], 2); ?></strong>
                </div>
            </div>

            <!-- الأزرار -->
            <div class="text-center p-t-30">
                <a href="index.php" class="flex-c-m stext-101 cl0 size-116 bg3 bor14 hov-btn3 p-lr-15 trans-04 pointer m-b-10">
                    العودة للصفحة الرئيسية
                </a>
            </div>

        </div>
    </div>
</div>

<script>
// تفريغ السلة بعد إتمام الطلب
localStorage.removeItem('shopping_cart');
if (window.cart) {
    window.cart.updateUI();
}
</script>

<?php 
include 'footer.php';
$conn->close();
?>
