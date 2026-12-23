<?php
require_once __DIR__ . '/../config.php';
if (!is_admin_logged_in()) { header('Location: admin-login.php'); exit; }
if (($_GET['action'] ?? '') === 'logout') { session_unset(); session_destroy(); header('Location: admin-login.php?msg=logged_out'); exit; }

$statuses = [
    'pending' => 'قيد الانتظار',
    'processing' => 'قيد التجهيز',
    'shipped' => 'تم الشحن',
    'completed' => 'مكتمل',
    'cancelled' => 'ملغى'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { http_response_code(400); exit('طلب غير صالح'); }
    $orderId = (int)($_POST['order_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if ($orderId > 0 && isset($statuses[$status])) {
        $stmt = $conn->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->bind_param('si', $status, $orderId);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: admin-orders.php?updated=1'); exit;
}

$orders = db_fetch_all('SELECT id, order_number, user_name, phone, city, total, status, created_at FROM orders ORDER BY id DESC LIMIT 200');
$csrf = generate_csrf_token();
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>إدارة الطلبات | Banda Kids</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root{--ink:#26354a;--pink:#f16f91;--bg:#f7f9fc;--line:#e8edf3}*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font-family:Segoe UI,Tahoma,Arial,sans-serif}.shell{max-width:1440px;margin:auto;padding:28px}.top{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:22px}.top h1{margin:0;font-size:28px}.nav{display:flex;gap:8px;flex-wrap:wrap}.nav a,.btn{border:0;border-radius:12px;padding:11px 15px;text-decoration:none;font:inherit;cursor:pointer}.nav a{background:#fff;color:var(--ink);border:1px solid var(--line)}.nav a.primary,.btn{background:var(--pink);color:#fff}.card{background:#fff;border:1px solid var(--line);border-radius:20px;box-shadow:0 12px 32px #26354a0c;overflow:auto}.notice{padding:13px 16px;background:#eaf8ef;color:#287345;border-radius:12px;margin-bottom:16px}table{width:100%;border-collapse:collapse;min-width:900px}th,td{padding:15px 14px;text-align:right;border-bottom:1px solid var(--line);vertical-align:middle}th{background:#fbfcfe;color:#64748b;font-size:13px}tr:last-child td{border-bottom:0}.muted{color:#78879a;font-size:13px}.status{border:1px solid var(--line);border-radius:9px;padding:8px;background:#fff;color:var(--ink)}.inline{display:flex;gap:7px;align-items:center}.empty{text-align:center;padding:45px;color:#78879a}@media(max-width:700px){.shell{padding:16px}.top{align-items:flex-start;flex-direction:column}.top h1{font-size:23px}}
</style></head>
<body><main class="shell">
<div class="top"><div><h1><i class="fa fa-bag-shopping"></i> إدارة الطلبات</h1><div class="muted">متابعة الطلبات وتحديث حالتها من مكان واحد</div></div><nav class="nav"><a href="admin-dashboard.php">الرئيسية</a><a href="admin-products.php">المنتجات</a><a href="admin-customers.php">العملاء</a><a href="?action=logout">خروج</a></nav></div>
<?php if (isset($_GET['updated'])): ?><div class="notice">تم تحديث حالة الطلب بنجاح.</div><?php endif; ?>
<section class="card"><?php if (!$orders): ?><div class="empty">لا توجد طلبات حتى الآن.</div><?php else: ?><table><thead><tr><th>رقم الطلب</th><th>العميل</th><th>التواصل</th><th>المدينة</th><th>الإجمالي</th><th>التاريخ</th><th>الحالة</th></tr></thead><tbody>
<?php foreach($orders as $order): ?><tr><td><strong>#<?= htmlspecialchars($order['order_number']) ?></strong></td><td><?= htmlspecialchars($order['user_name']) ?></td><td><?= htmlspecialchars($order['phone']) ?></td><td><?= htmlspecialchars($order['city']) ?></td><td><strong>₪<?= number_format((float)$order['total'],2) ?></strong></td><td class="muted"><?= htmlspecialchars(format_date($order['created_at'],'Y-m-d H:i')) ?></td><td><form class="inline" method="post"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>"><input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>"><select class="status" name="status" onchange="this.form.submit()"><option value="">تغيير الحالة</option><?php foreach($statuses as $key=>$label): ?><option value="<?= $key ?>" <?= $order['status']===$key?'selected':'' ?>><?= $label ?></option><?php endforeach; ?></select></form></td></tr><?php endforeach; ?>
</tbody></table><?php endif; ?></section></main></body></html>
